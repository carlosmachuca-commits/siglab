<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../../public/index.php");
    exit();
}

require_once '../../config/database.php';
require_once '../models/Laboratorio.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    
    // Recolectamos los datos que viajan desde el formulario HTML
    $codigo = trim(strtoupper($_POST['codigo_lab']));
    $nombre = trim($_POST['nombre_lab']);
    $capacidad = (int)$_POST['capacidad'];
    
    // Capturamos los campos nuevos (si están vacíos, les ponemos un valor por defecto)
    $software = !empty($_POST['software_instalado']) ? trim($_POST['software_instalado']) : 'Uso General';
    $facultad = isset($_POST['facultad_prioridad']) ? $_POST['facultad_prioridad'] : 'Todas';

    if ($_POST['accion'] === 'guardar') {
        if (Laboratorio::crear($conexion, $codigo, $nombre, $capacidad, $software, $facultad)) {
            header("Location: laboratorios_controller.php?msg=exito");
            exit();
        } else {
            $error_msg = "Error al guardar el laboratorio.";
        }
    } 
    
    elseif ($_POST['accion'] === 'actualizar') {
        $id = (int)$_POST['id_laboratorio'];
        if (Laboratorio::actualizar($conexion, $id, $codigo, $nombre, $capacidad, $software, $facultad)) {
            header("Location: laboratorios_controller.php?msg=actualizado");
            exit();
        } else {
            $error_msg = "Error al actualizar el laboratorio.";
        }
    } 
    
    elseif ($_POST['accion'] === 'eliminar') {
        $id = (int)$_POST['id_laboratorio'];
        if (Laboratorio::eliminar($conexion, $id)) {
            header("Location: laboratorios_controller.php?msg=eliminado");
            exit();
        }
    }
}

// Lógica para mostrar la vista (Cargar la lista o cargar los datos para editar)
$laboratorio_editar = null;
if (isset($_GET['editar'])) {
    $id_editar = (int)$_GET['editar'];
    $laboratorio_editar = Laboratorio::obtenerPorId($conexion, $id_editar);
}

$lista_laboratorios = Laboratorio::obtenerTodos($conexion);
require_once '../views/laboratorios_view.php';
?>