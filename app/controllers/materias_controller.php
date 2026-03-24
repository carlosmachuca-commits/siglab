<?php
session_start();

 if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') {
     header("Location: panel_controller.php?msg=acceso_denegado");
     exit();
 }

require_once '../../config/database.php';
require_once '../models/Materia.php';

$materia_editar = null;

if (isset($_GET['editar'])) {
    $id_editar = (int)$_GET['editar'];
    $materia_editar = Materia::obtenerPorId($conexion, $id_editar);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    
    if ($_POST['accion'] === 'guardar') {
        $codigo_materia = trim(htmlspecialchars($_POST['codigo_materia']));
        $nombre_materia = trim(htmlspecialchars($_POST['nombre_materia']));
        
        if (!empty($codigo_materia) && !empty($nombre_materia)) {
            $resultado = Materia::crearMateria($conexion, $codigo_materia, $nombre_materia);
            if ($resultado) {
                header("Location: materias_controller.php?msg=exito");
                exit();
            } else {
                $error_msg = "Error interno o el código de materia ya existe.";
            }
        } else {
            $error_msg = "Todos los campos son obligatorios.";
        }
    }
    
    if ($_POST['accion'] === 'actualizar') {
        $id_materia = (int)$_POST['id_materia'];
        $codigo_materia = trim(htmlspecialchars($_POST['codigo_materia']));
        $nombre_materia = trim(htmlspecialchars($_POST['nombre_materia']));
        
        if (!empty($codigo_materia) && !empty($nombre_materia)) {
            $resultado = Materia::actualizarMateria($conexion, $id_materia, $codigo_materia, $nombre_materia);
            if ($resultado) {
                header("Location: materias_controller.php?msg=actualizado");
                exit();
            } else {
                $error_msg = "Error al actualizar o el código ya existe.";
            }
        } else {
            $error_msg = "Todos los campos son obligatorios.";
        }
    }

    if ($_POST['accion'] === 'eliminar') {
        $id_materia = (int)$_POST['id_materia'];
        $resultado_borrado = Materia::eliminarMateria($conexion, $id_materia);
        if ($resultado_borrado === 'exito') {
            header("Location: materias_controller.php?msg=eliminado");
            exit();
        } else if ($resultado_borrado === 'integridad') {
            $error_msg = "Bloqueo: No se puede eliminar esta materia porque ya tiene reservas asignadas.";
        } else {
            $error_msg = "Error interno al intentar eliminar.";
        }
    }
}

$lista_materias = Materia::obtenerTodas($conexion);
require_once '../views/materias_view.php';
?>