<?php
// LÓGICA DINÁMICA DE FONDOS
$pagina = basename($_SERVER['PHP_SELF']);
$fondo_actual = 'fondopanel.jpg'; 

if ($pagina == 'reservas_controller.php') {
    $fondo_actual = 'fondoreservas.jpg'; 
} elseif ($pagina == 'reportes_controller.php') {
    $fondo_actual = 'fondoreportes.jpg';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGLAB - Sistema de Gestión de Laboratorios</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <<link rel="stylesheet" href="/siglab/assets/css/main.css">

    <style>
        body { 
            background: linear-gradient(rgba(0, 0, 0, 0.30), rgba(0, 0, 0, 0.50)), url('/siglab/assets/img/<?php echo $fondo_actual; ?>') no-repeat center center fixed !important;
            background-size: cover !important;
        }
    </style>
</head>
</head>
<body>

<div class="container pb-5">
    <nav class="navbar navbar-expand-lg navbar-custom mb-5">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="../controllers/panel_controller.php">
                <img src="../../assets/img/logo.png" alt="UTEC" style="height: 35px; margin-right: 12px;">
                <span style="font-weight: 800; font-size: 1.4rem; letter-spacing: -0.5px;">SIGLAB</span>
            </a>
            
            <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list fs-2"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link px-3" href="../controllers/reservas_controller.php"><i class="bi bi-calendar-grid-3x3 me-2"></i>Itinerarios</a></li>
                    
                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link px-3" href="../controllers/laboratorios_controller.php"><i class="bi bi-pc-display-horizontal me-2"></i>Labs</a></li>
                        <li class="nav-item"><a class="nav-link px-3" href="../controllers/docentes_controller.php"><i class="bi bi-person-lines-fill me-2"></i>Docentes</a></li>
                        <li class="nav-item"><a class="nav-link px-3" href="../controllers/materias_controller.php"><i class="bi bi-book-half me-2"></i>Materias</a></li>
                    <?php endif; ?>
                    
                    <li class="nav-item ms-3 ps-3 border-start border-light border-opacity-25">
                        <a class="nav-link btn-logout fw-bold" href="../controllers/logout_controller.php"><i class="bi bi-box-arrow-right me-2"></i>Salir</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>