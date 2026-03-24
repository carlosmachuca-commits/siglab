<?php
session_start();
date_default_timezone_set('America/El_Salvador');

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../../public/index.php");
    exit();
}

require_once '../../config/database.php';
require_once '../models/Reserva.php';
require_once '../models/Laboratorio.php';
require_once '../models/Docente.php';
require_once '../models/Materia.php';
require_once '../models/Ciclo.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    
    if ($_SESSION['rol'] === 'admin') {
        
        // ==========================================
        // ACCIÓN 1: GUARDAR NUEVA RESERVA (Multi-Días)
        // ==========================================
        if ($_POST['accion'] === 'guardar') {
            $tipo_reserva = $_POST['tipo_reserva'];
            
            $datos_base = [
                'id_laboratorio' => (int)$_POST['id_laboratorio'],
                'id_docente' => (int)$_POST['id_docente'],
                'id_materia' => (int)$_POST['id_materia'],
                'id_ciclo' => (int)$_POST['id_ciclo'],
                'seccion' => trim(htmlspecialchars($_POST['seccion'])),
                'tipo_reserva' => $tipo_reserva,
                'hora_inicio' => $_POST['hora_inicio'],
                'hora_fin' => $_POST['hora_fin'],
                'inscritos' => (int)$_POST['inscritos'],
                'dia_semana' => ($tipo_reserva === 'semestral') ? $_POST['dia_semana'] : null
            ];

            $errores = []; 

            if ($tipo_reserva === 'semestral') {
                $datos_base['fecha_evento'] = null;
                $resultado = Reserva::procesarAsignacion($conexion, $datos_base);
                
                if (!$resultado['exito']) {
                    $alternativas = Reserva::buscarAlternativasLibres($conexion, 'semestral', $datos_base['dia_semana'], null, $datos_base['hora_inicio'], $datos_base['hora_fin'], $datos_base['inscritos']);
                    $texto_sug = count($alternativas) > 0 ? "<br><span class='text-success'><i class='bi bi-lightbulb-fill'></i> <b>Sugerencias libres:</b> " . implode(", ", $alternativas) . "</span>" : "<br><span class='text-danger'>No hay laboratorios disponibles.</span>";
                    $errores[] = "Choque detectado: " . $texto_sug;
                }
            } else {
                $fecha_inicio = $_POST['fecha_inicio'];
                $fecha_fin = $_POST['fecha_fin'];

                if (strtotime($fecha_inicio) > strtotime($fecha_fin)) {
                    $errores[] = "Error: La fecha de inicio no puede ser mayor a la fecha de fin.";
                } else {
                    $fecha_actual = strtotime($fecha_inicio);
                    $fecha_limite = strtotime($fecha_fin);

                    while ($fecha_actual <= $fecha_limite) {
                        $fecha_formateada = date('Y-m-d', $fecha_actual);
                        
                        $datos_clon = $datos_base; 
                        $datos_clon['fecha_evento'] = $fecha_formateada; 

                        $resultado = Reserva::procesarAsignacion($conexion, $datos_clon);
                        
                        if (!$resultado['exito']) {
                            $alternativas = Reserva::buscarAlternativasLibres($conexion, 'eventual', null, $fecha_formateada, $datos_clon['hora_inicio'], $datos_clon['hora_fin'], $datos_clon['inscritos']);
                            $texto_sug = count($alternativas) > 0 ? "<br><span class='text-success'><i class='bi bi-lightbulb-fill'></i> <b>Sugerencias libres:</b> " . implode("<br> ", $alternativas) . "</span>" : "<br><span class='text-danger'>No hay laboratorios libres para esa capacidad.</span>";
                            $errores[] = "<b>Choque el " . date('d/m/Y', $fecha_actual) . ":</b> " . $texto_sug;
                        }
                        
                        $fecha_actual = strtotime('+1 day', $fecha_actual);
                    }
                }
            }

            if (empty($errores)) {
                header("Location: reservas_controller.php?msg=exito");
                exit();
            } else {
                $error_msg = "Revisa tu solicitud: <br>" . implode("<br><hr>", $errores);
            }
        }

        // ==========================================
        // ACCIÓN 2: EDITAR / REPROGRAMAR RESERVA
        // ==========================================
        elseif ($_POST['accion'] === 'editar') {
            $id_reserva_editar = (int)$_POST['id_reserva'];
            
            $datos_edit = [
                'id_laboratorio' => (int)$_POST['id_laboratorio_edit'],
                'tipo_reserva' => $_POST['tipo_reserva_edit'],
                'hora_inicio' => $_POST['hora_inicio_edit'],
                'hora_fin' => $_POST['hora_fin_edit'],
                'dia_semana' => ($_POST['tipo_reserva_edit'] === 'semestral') ? $_POST['dia_semana_edit'] : null,
                'fecha_evento' => ($_POST['tipo_reserva_edit'] === 'eventual') ? $_POST['fecha_evento_edit'] : null,
                'id_ciclo' => (int)$_POST['id_ciclo_oculto'] 
            ];

            $resultado = Reserva::procesarAsignacion($conexion, $datos_edit, $id_reserva_editar);

            if ($resultado['exito']) {
                header("Location: reservas_controller.php?msg=editado");
                exit();
            } else {
                $error_msg = "Error al editar: " . $resultado['error'];
            }
        }

        // ==========================================
        // ACCIÓN 3: ELIMINAR RESERVA
        // ==========================================
        elseif ($_POST['accion'] === 'eliminar') {
            $id_reserva = (int)$_POST['id_reserva'];
            if (Reserva::eliminarReserva($conexion, $id_reserva)) {
                header("Location: reservas_controller.php?msg=eliminado");
                exit();
            }
        }
    }
}

// Recibir Filtros de Búsqueda para la Vista
$f_lab = isset($_GET['f_lab']) ? $_GET['f_lab'] : '';
$f_tipo = isset($_GET['f_tipo']) ? $_GET['f_tipo'] : '';
$f_dia = isset($_GET['f_dia']) ? $_GET['f_dia'] : '';
$f_fecha = isset($_GET['f_fecha']) ? $_GET['f_fecha'] : '';

$lista_laboratorios = Laboratorio::obtenerTodos($conexion);
$lista_docentes = Docente::obtenerTodos($conexion);
$lista_materias = Materia::obtenerTodas($conexion);
$lista_ciclos = Ciclo::obtenerActivos($conexion);
$lista_reservas = Reserva::obtenerTodas($conexion, $f_lab, $f_tipo, $f_dia, $f_fecha);

require_once '../views/reservas_view.php';
?>