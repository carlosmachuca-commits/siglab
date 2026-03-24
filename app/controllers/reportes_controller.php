<?php
session_start();
date_default_timezone_set('America/El_Salvador');

// Validación de seguridad
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../../public/index.php");
    exit();
}

require_once '../../config/database.php';
require_once '../models/Reserva.php';
require_once '../models/Laboratorio.php'; // Necesario para llenar el select de filtros

// 1. Recibir Filtros de Búsqueda (Método GET)
$f_lab = isset($_GET['f_lab']) ? $_GET['f_lab'] : '';
$f_tipo = isset($_GET['f_tipo']) ? $_GET['f_tipo'] : '';
$f_dia = isset($_GET['f_dia']) ? $_GET['f_dia'] : '';
$f_fecha = isset($_GET['f_fecha']) ? $_GET['f_fecha'] : '';

// 2. Extraer lista de laboratorios para que la doctora pueda elegir en el menú
$lista_laboratorios = Laboratorio::obtenerTodos($conexion);

// 3. Extraemos las reservas usando el Super Modelo que construimos ayer (ahora con filtros)
$lista_reservas = Reserva::obtenerTodas($conexion, $f_lab, $f_tipo, $f_dia, $f_fecha);

// 4. Renderizamos la vista
require_once '../views/reportes_view.php';
?>