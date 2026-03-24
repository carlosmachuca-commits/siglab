<?php
class Reserva {

    public static function obtenerTodas($conexion, $id_lab = '', $tipo = '', $dia = '', $fecha = '') {
        $sql = "SELECT r.id_reserva, r.id_laboratorio, r.id_ciclo, r.tipo_reserva, r.dia_semana, r.fecha_evento, r.hora_inicio, r.hora_fin, r.inscritos, r.seccion,
                       c.nombre_ciclo, l.codigo_lab, l.nombre_lab, d.nombre_docente, m.codigo_materia, m.nombre_materia
                FROM reservas r
                INNER JOIN laboratorios l ON r.id_laboratorio = l.id_laboratorio
                INNER JOIN docentes d ON r.id_docente = d.id_docente
                INNER JOIN materias m ON r.id_materia = m.id_materia
                INNER JOIN ciclos c ON r.id_ciclo = c.id_ciclo
                WHERE r.estado = 'activa'";

        if (!empty($id_lab)) $sql .= " AND r.id_laboratorio = " . (int)$id_lab;
        if (!empty($tipo)) $sql .= " AND r.tipo_reserva = '" . $conexion->real_escape_string($tipo) . "'";
        if (!empty($dia) && $tipo === 'semestral') $sql .= " AND r.dia_semana = '" . $conexion->real_escape_string($dia) . "'";
        if (!empty($fecha) && $tipo === 'eventual') $sql .= " AND r.fecha_evento = '" . $conexion->real_escape_string($fecha) . "'";

        $sql .= " ORDER BY r.fecha_evento ASC, r.dia_semana ASC, r.hora_inicio ASC";
        
        $resultado = $conexion->query($sql);
        $reservas = [];
        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $reservas[] = $fila;
            }
        }
        return $reservas;
    }

    private static function verificarColisionSemestral($conexion, $id_lab, $id_ciclo, $dia, $h_inicio, $h_fin, $id_ignorar = 0) {
        $sql = "SELECT id_reserva FROM reservas 
                WHERE id_laboratorio = ? AND estado = 'activa' AND id_reserva != ? 
                AND (hora_inicio < ? AND hora_fin > ?)
                AND (
                    (tipo_reserva = 'semestral' AND dia_semana = ?)
                    OR
                    (tipo_reserva = 'eventual' AND (
                        CASE DAYOFWEEK(fecha_evento)
                            WHEN 1 THEN 'Domingo' WHEN 2 THEN 'Lunes' WHEN 3 THEN 'Martes' 
                            WHEN 4 THEN 'Miercoles' WHEN 5 THEN 'Jueves' WHEN 6 THEN 'Viernes' WHEN 7 THEN 'Sabado'
                        END
                    ) = ?)
                )";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("iissss", $id_lab, $id_ignorar, $h_fin, $h_inicio, $dia, $dia);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $existe = $resultado->num_rows > 0;
        $stmt->close();
        return $existe;
    }

    private static function verificarColisionEventual($conexion, $id_lab, $fecha, $h_inicio, $h_fin, $id_ignorar = 0) {
        $dias_en = ['Sunday'=>'Domingo', 'Monday'=>'Lunes', 'Tuesday'=>'Martes', 'Wednesday'=>'Miercoles', 'Thursday'=>'Jueves', 'Friday'=>'Viernes', 'Saturday'=>'Sabado'];
        $dia_semana_fecha = $dias_en[date('l', strtotime($fecha))];

        $sql = "SELECT id_reserva FROM reservas 
                WHERE id_laboratorio = ? AND estado = 'activa' AND id_reserva != ?
                AND (hora_inicio < ? AND hora_fin > ?)
                AND (
                    (tipo_reserva = 'eventual' AND fecha_evento = ?)
                    OR
                    (tipo_reserva = 'semestral' AND dia_semana = ?)
                )";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("iissss", $id_lab, $id_ignorar, $h_fin, $h_inicio, $fecha, $dia_semana_fecha);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $existe = $resultado->num_rows > 0;
        $stmt->close();
        return $existe;
    }

    public static function crearReserva($conexion, $id_lab, $id_docente, $id_materia, $id_ciclo, $seccion, $tipo, $dia, $fecha, $h_inicio, $h_fin, $inscritos) {
        $sql = "INSERT INTO reservas (id_laboratorio, id_docente, id_materia, id_ciclo, seccion, tipo_reserva, dia_semana, fecha_evento, hora_inicio, hora_fin, inscritos) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("iiiissssssi", $id_lab, $id_docente, $id_materia, $id_ciclo, $seccion, $tipo, $dia, $fecha, $h_inicio, $h_fin, $inscritos);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    public static function eliminarReserva($conexion, $id_reserva) {
        $sql = "UPDATE reservas SET estado = 'inactiva' WHERE id_reserva = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_reserva);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    public static function procesarAsignacion($conexion, $datos, $id_reserva = 0) {
        if ($datos['tipo_reserva'] === 'eventual' && strtotime($datos['fecha_evento']) < strtotime(date('Y-m-d'))) {
            return ['exito' => false, 'error' => "Error: No puede realizar reservas eventuales en fechas pasadas."];
        } 
        if (strtotime($datos['hora_inicio']) >= strtotime($datos['hora_fin'])) {
            return ['exito' => false, 'error' => "Error: La hora de inicio debe ser anterior a la hora de fin."];
        }

        $hay_choque = false;
        if ($datos['tipo_reserva'] === 'semestral') {
            $hay_choque = self::verificarColisionSemestral($conexion, $datos['id_laboratorio'], $datos['id_ciclo'], $datos['dia_semana'], $datos['hora_inicio'], $datos['hora_fin'], $id_reserva);
        } else {
            $hay_choque = self::verificarColisionEventual($conexion, $datos['id_laboratorio'], $datos['fecha_evento'], $datos['hora_inicio'], $datos['hora_fin'], $id_reserva);
        }

        if ($hay_choque) {
            return ['exito' => false, 'error' => "¡Choque de Horario! El laboratorio ya está ocupado."];
        }

        if ($id_reserva == 0) {
            $insercion = self::crearReserva($conexion, $datos['id_laboratorio'], $datos['id_docente'], $datos['id_materia'], $datos['id_ciclo'], $datos['seccion'], $datos['tipo_reserva'], $datos['dia_semana'], $datos['fecha_evento'], $datos['hora_inicio'], $datos['hora_fin'], $datos['inscritos']);
        } else {
            $sql = "UPDATE reservas SET id_laboratorio=?, hora_inicio=?, hora_fin=?, dia_semana=?, fecha_evento=? WHERE id_reserva=?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("issssi", $datos['id_laboratorio'], $datos['hora_inicio'], $datos['hora_fin'], $datos['dia_semana'], $datos['fecha_evento'], $id_reserva);
            $insercion = $stmt->execute();
            $stmt->close();
        }

        if ($insercion) {
            return ['exito' => true];
        } else {
            return ['exito' => false, 'error' => "Error MySQL: " . $conexion->error];
        }
    }

    // =================================================================
    // MOTOR DE SUGERENCIAS INTELIGENTES
    // =================================================================
    public static function buscarAlternativasLibres($conexion, $tipo_reserva, $dia_semana, $fecha, $h_inicio, $h_fin, $inscritos) {
        $sql = "SELECT id_laboratorio, codigo_lab, capacidad, software_instalado 
                FROM laboratorios WHERE capacidad >= ? ORDER BY capacidad ASC";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $inscritos);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        $sugerencias = [];

        while ($lab = $resultado->fetch_assoc()) {
            $id_lab = $lab['id_laboratorio'];
            $hay_choque = false;

            if ($tipo_reserva === 'semestral') {
                $hay_choque = self::verificarColisionSemestral($conexion, $id_lab, 0, $dia_semana, $h_inicio, $h_fin, 0); 
            } else {
                $hay_choque = self::verificarColisionEventual($conexion, $id_lab, $fecha, $h_inicio, $h_fin, 0);
            }

            if (!$hay_choque) {
                $sugerencias[] = "<b>" . $lab['codigo_lab'] . "</b> (Cap: " . $lab['capacidad'] . " | Uso: " . $lab['software_instalado'] . ")";
            }
            if (count($sugerencias) >= 3) break; 
        }
        $stmt->close();
        return $sugerencias;
    }
}
?>