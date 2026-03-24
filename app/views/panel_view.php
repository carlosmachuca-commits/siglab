<?php require_once 'layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm" style="border-left: 5px solid #5e2e3a;">
            <div class="card-body">
                <h3 class="text-secondary mb-0">
                    <i class="bi bi-person-badge me-2"></i>Bienvenido, 
                    <span class="fw-bold" style="color: #5e2e3a;"><?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
                    <span class="badge bg-secondary ms-2" style="font-size: 0.8rem;"><?php echo strtoupper($_SESSION['rol']); ?></span>
                </h3>
                <p class="text-muted mt-2 mb-0">Seleccione el módulo que desea consultar o administrar.</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-5">
    <div class="col-md-3 col-6">
        <div class="card bg-primary text-white shadow-sm h-100 border-0" style="background: linear-gradient(45deg, #0d6efd, #0dcaf0);">
            <div class="card-body text-center p-3">
                <i class="bi bi-calendar-check opacity-50" style="font-size: 2rem; position: absolute; right: 15px; top: 10px;"></i>
                <h2 class="mb-0 fw-bold display-5"><?php echo $stats['reservas']; ?></h2>
                <span class="small fw-bold text-uppercase">Reservas Activas</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card text-white shadow-sm h-100 border-0" style="background: linear-gradient(45deg, #5e2e3a, #9c4d61);">
            <div class="card-body text-center p-3">
                <i class="bi bi-pc-display-horizontal opacity-50" style="font-size: 2rem; position: absolute; right: 15px; top: 10px;"></i>
                <h2 class="mb-0 fw-bold display-5"><?php echo $stats['laboratorios']; ?></h2>
                <span class="small fw-bold text-uppercase">Laboratorios</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card bg-success text-white shadow-sm h-100 border-0" style="background: linear-gradient(45deg, #198754, #20c997);">
            <div class="card-body text-center p-3">
                <i class="bi bi-person-lines-fill opacity-50" style="font-size: 2rem; position: absolute; right: 15px; top: 10px;"></i>
                <h2 class="mb-0 fw-bold display-5"><?php echo $stats['docentes']; ?></h2>
                <span class="small fw-bold text-uppercase">Docentes</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card bg-warning text-dark shadow-sm h-100 border-0" style="background: linear-gradient(45deg, #ffc107, #ffcd39);">
            <div class="card-body text-center p-3">
                <i class="bi bi-book-half opacity-50" style="font-size: 2rem; position: absolute; right: 15px; top: 10px;"></i>
                <h2 class="mb-0 fw-bold display-5"><?php echo $stats['materias']; ?></h2>
                <span class="small fw-bold text-uppercase">Materias</span>
            </div>
        </div>
    </div>
</div>
<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm h-100 border-success">
            <div class="card-body text-center p-4">
                <i class="bi bi-calendar-check text-success" style="font-size: 3rem;"></i>
                <h4 class="mt-3 fw-bold">Gestión de Reservas</h4>
                <p class="text-muted">Consulte la disponibilidad o asigne laboratorios (según sus permisos).</p>
                <a href="reservas_controller.php" class="btn btn-success mt-2 px-4">Ir a Reservas</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100 border-danger">
            <div class="card-body text-center p-4">
                <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 3rem;"></i>
                <h4 class="mt-3 fw-bold">Reportes y Exportación</h4>
                <p class="text-muted">Genere documentos formales en PDF con los horarios oficiales.</p>
                <a href="reportes_controller.php" class="btn btn-outline-danger mt-2 px-4">Generar Reportes</a>
            </div>
        </div>
    </div>

    <?php if ($_SESSION['rol'] === 'admin'): ?>
        
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <i class="bi bi-person-lines-fill text-secondary" style="font-size: 3rem;"></i>
                    <h4 class="mt-3 fw-bold">Docentes</h4>
                    <a href="docentes_controller.php" class="btn btn-outline-secondary mt-2 w-100">Administrar</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <i class="bi bi-book-half text-secondary" style="font-size: 3rem;"></i>
                    <h4 class="mt-3 fw-bold">Materias</h4>
                    <a href="materias_controller.php" class="btn btn-outline-secondary mt-2 w-100">Administrar</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <i class="bi bi-pc-display-horizontal text-secondary" style="font-size: 3rem;"></i>
                    <h4 class="mt-3 fw-bold">Laboratorios</h4>
                    <a href="laboratorios_controller.php" class="btn btn-outline-secondary mt-2 w-100">Administrar</a>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>

<?php require_once 'layouts/footer.php'; ?>