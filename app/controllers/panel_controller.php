<?php
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../../public/index.php");
    exit();
}

require_once '../../config/database.php';

// --- NUEVO: Extraer Estadísticas Dinámicas ---
$stats = [
    'reservas' => 0,
    'laboratorios' => 0,
    'docentes' => 0,
    'materias' => 0
];

// Contar reservas activas
$res = $conexion->query("SELECT COUNT(*) as total FROM reservas WHERE estado = 'activa'");
if($res) $stats['reservas'] = $res->fetch_assoc()['total'];

// Contar laboratorios
$res = $conexion->query("SELECT COUNT(*) as total FROM laboratorios");
if($res) $stats['laboratorios'] = $res->fetch_assoc()['total'];

// Contar docentes
$res = $conexion->query("SELECT COUNT(*) as total FROM docentes");
if($res) $stats['docentes'] = $res->fetch_assoc()['total'];

// Contar materias
$res = $conexion->query("SELECT COUNT(*) as total FROM materias");
if($res) $stats['materias'] = $res->fetch_assoc()['total'];

require_once '../views/panel_view.php';
?>