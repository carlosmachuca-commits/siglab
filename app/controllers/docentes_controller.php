<?php
// Inicialización estricta de sesión
session_start();

 //Validación de control de acceso por rol (Temporalmente desactivado para pruebas)
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'admin') {
     header("Location: panel_controller.php?msg=acceso_denegado");
     exit();
 }

// Inclusión de dependencias
require_once '../../config/database.php';
require_once '../models/Docente.php';

// Variables para el formulario de edición
$docente_editar = null;

// Capturar si el usuario dio clic en "Editar" (GET)
if (isset($_GET['editar'])) {
    $id_editar = (int)$_GET['editar'];
    $docente_editar = Docente::obtenerPorId($conexion, $id_editar);
}

// Procesamiento de peticiones POST (Crear, Actualizar y Eliminar)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    
    // ACCIÓN: Crear nuevo registro
    if ($_POST['accion'] === 'guardar') {
        $nombre_docente = trim(htmlspecialchars($_POST['nombre_docente']));
        if (!empty($nombre_docente)) {
            $resultado = Docente::crearDocente($conexion, $nombre_docente);
            if ($resultado) {
                header("Location: docentes_controller.php?msg=exito");
                exit();
            } else {
                $error_msg = "Error interno al registrar el docente.";
            }
        } else {
            $error_msg = "El campo de nombre no puede estar vacío.";
        }
    }
    
    // ACCIÓN: Actualizar registro existente
    if ($_POST['accion'] === 'actualizar') {
        $id_docente = (int)$_POST['id_docente'];
        $nombre_docente = trim(htmlspecialchars($_POST['nombre_docente']));
        if (!empty($nombre_docente)) {
            $resultado = Docente::actualizarDocente($conexion, $id_docente, $nombre_docente);
            if ($resultado) {
                header("Location: docentes_controller.php?msg=actualizado");
                exit();
            } else {
                $error_msg = "Error interno al actualizar el docente.";
            }
        } else {
            $error_msg = "El campo de nombre no puede estar vacío.";
        }
    }

    // ACCIÓN: Eliminar registro existente
    if ($_POST['accion'] === 'eliminar') {
        $id_docente = (int)$_POST['id_docente'];
        $resultado_borrado = Docente::eliminarDocente($conexion, $id_docente);
        if ($resultado_borrado === 'exito') {
            header("Location: docentes_controller.php?msg=eliminado");
            exit();
        } else if ($resultado_borrado === 'integridad') {
            $error_msg = "Bloqueo de seguridad: No se puede eliminar este docente porque ya tiene asignada una reserva de laboratorio.";
        } else {
            $error_msg = "Error interno al intentar eliminar el registro.";
        }
    }
}

// Extracción de datos para popular la tabla
$lista_docentes = Docente::obtenerTodos($conexion);

// Renderizado de la vista
require_once '../views/docentes_view.php';
?>