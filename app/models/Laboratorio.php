<?php
class Laboratorio {
    
    // Obtener todos los laboratorios
    public static function obtenerTodos($conexion) {
        $sql = "SELECT id_laboratorio, codigo_lab, nombre_lab, capacidad, software_instalado, facultad_prioridad FROM laboratorios ORDER BY codigo_lab ASC";
        $resultado = $conexion->query($sql);
        $laboratorios = [];
        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $laboratorios[] = $fila;
            }
        }
        return $laboratorios;
    }

    // Obtener un laboratorio específico por ID
    public static function obtenerPorId($conexion, $id_laboratorio) {
        $sql = "SELECT * FROM laboratorios WHERE id_laboratorio = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_laboratorio);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $lab = $resultado->fetch_assoc();
        $stmt->close();
        return $lab;
    }

    // CREAR NUEVO LABORATORIO (¡Ahora con software y facultad!)
    public static function crear($conexion, $codigo, $nombre, $capacidad, $software, $facultad) {
        $sql = "INSERT INTO laboratorios (codigo_lab, nombre_lab, capacidad, software_instalado, facultad_prioridad) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        // Las letras "ssiss" significan: String, String, Integer, String, String
        $stmt->bind_param("ssiss", $codigo, $nombre, $capacidad, $software, $facultad);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    // ACTUALIZAR LABORATORIO EXISTENTE
    public static function actualizar($conexion, $id, $codigo, $nombre, $capacidad, $software, $facultad) {
        $sql = "UPDATE laboratorios SET codigo_lab=?, nombre_lab=?, capacidad=?, software_instalado=?, facultad_prioridad=? WHERE id_laboratorio=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssissi", $codigo, $nombre, $capacidad, $software, $facultad, $id);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }

    // ELIMINAR LABORATORIO (Borrado físico por ahora)
    public static function eliminar($conexion, $id_laboratorio) {
        $sql = "DELETE FROM laboratorios WHERE id_laboratorio = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("i", $id_laboratorio);
        $exito = $stmt->execute();
        $stmt->close();
        return $exito;
    }
}
?>