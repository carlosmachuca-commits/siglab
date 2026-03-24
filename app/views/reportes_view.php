<?php require_once 'layouts/header.php'; ?>

<style>
    @media print {
        body { background-color: white !important; background-image: none !important; }
        .no-print { display: none !important; } 
        .card { border: none !important; box-shadow: none !important; background-color: transparent !important; }
        .table { border-collapse: collapse !important; width: 100% !important; }
        .table th, .table td { border: 1px solid #000 !important; color: black !important; }
        .badge { color: black !important; border: 1px solid black !important; background-color: transparent !important; }
        
        .table-light th { 
            background-color: #f8f9fa !important; 
            print-color-adjust: exact; 
            -webkit-print-color-adjust: exact; 
        }
    }
    
    .firma-box {
        margin-top: 80px;
        border-top: 1px solid #000;
        width: 300px;
        text-align: center;
        padding-top: 10px;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <h3 class="text-white fw-bold" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.8);">
        <i class="bi bi-printer me-2 text-info"></i>Centro de Reportes
    </h3>
    <div>
        <button onclick="window.print()" class="btn btn-danger shadow-sm fw-bold border-light">
            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Generar PDF Oficial
        </button>
        <a href="../controllers/panel_controller.php" class="btn btn-warning shadow-sm ms-2 fw-bold">Regresar</a>
    </div>
</div>

<div class="card shadow-sm mb-4 border-danger no-print">
    <div class="card-header bg-danger text-white fw-bold py-2">
        <i class="bi bi-funnel-fill me-1"></i> Personalizar Documento
    </div>
    <div class="card-body p-3 bg-light">
        <form method="GET" action="reportes_controller.php" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary mb-1">Laboratorio</label>
                <select name="f_lab" class="form-select form-select-sm">
                    <option value="">Todos los Labs</option>
                    <?php foreach($lista_laboratorios as $l): ?>
                        <option value="<?= $l['id_laboratorio'] ?>" <?= ($f_lab == $l['id_laboratorio']) ? 'selected' : '' ?>><?= htmlspecialchars($l['codigo_lab']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-secondary mb-1">Tipo de Reserva</label>
                <select name="f_tipo" id="f_tipo_filtro" class="form-select form-select-sm" onchange="toggleFiltroFila()">
                    <option value="">Cualquier Tipo</option>
                    <option value="semestral" <?= ($f_tipo == 'semestral') ? 'selected' : '' ?>>Semestral Fija</option>
                    <option value="eventual" <?= ($f_tipo == 'eventual') ? 'selected' : '' ?>>Eventual (Día exacto)</option>
                </select>
            </div>
            <div class="col-md-3" id="filtro_dia" style="display: <?= ($f_tipo == 'eventual') ? 'none' : 'block' ?>;">
                <label class="form-label small fw-bold text-secondary mb-1">Día (Solo Semestral)</label>
                <select name="f_dia" class="form-select form-select-sm">
                    <option value="">Todos los Días</option>
                    <option value="Lunes" <?= ($f_dia == 'Lunes') ? 'selected' : '' ?>>Lunes</option>
                    <option value="Martes" <?= ($f_dia == 'Martes') ? 'selected' : '' ?>>Martes</option>
                    <option value="Miercoles" <?= ($f_dia == 'Miercoles') ? 'selected' : '' ?>>Miércoles</option>
                    <option value="Jueves" <?= ($f_dia == 'Jueves') ? 'selected' : '' ?>>Jueves</option>
                    <option value="Viernes" <?= ($f_dia == 'Viernes') ? 'selected' : '' ?>>Viernes</option>
                    <option value="Sabado" <?= ($f_dia == 'Sabado') ? 'selected' : '' ?>>Sábado</option>
                </select>
            </div>
            <div class="col-md-3" id="filtro_fecha" style="display: <?= ($f_tipo == 'eventual') ? 'block' : 'none' ?>;">
                <label class="form-label small fw-bold text-secondary mb-1">Fecha Exacta</label>
                <input type="date" name="f_fecha" class="form-control form-control-sm" value="<?= htmlspecialchars($f_fecha) ?>">
            </div>
            <div class="col-md-2 d-flex mt-3">
                <button type="submit" class="btn btn-sm btn-dark w-100 me-1">Aplicar Filtro</button>
                <a href="reportes_controller.php" class="btn btn-sm btn-outline-danger" title="Limpiar"><i class="bi bi-eraser"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm p-4 mb-5 bg-white" id="documento-pdf">
    
    <div class="text-center mb-4">
        <h2 style="color: #5e2e3a; font-weight: bold; text-transform: uppercase;">Universidad - Facultad de Ingeniería</h2>
        <h4 class="text-secondary">Sistema de Gestión de Laboratorios (SIGLAB)</h4>
        <p class="mb-0 text-muted"><strong>Reporte Oficial de Itinerarios y Reservas Activas</strong></p>
        <p class="text-muted small">Fecha de emisión: <?php echo date('d/m/Y h:i A'); ?></p>
        
        <?php if($f_lab != ''): ?>
            <span class="badge bg-danger mt-2 fs-6">Documento Filtrado por Laboratorio Específico</span>
        <?php endif; ?>
    </div>

    <hr class="mb-4" style="border-top: 2px solid #5e2e3a;">

    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center" style="font-size: 0.95rem;">
            <thead class="table-light">
                <tr>
                    <th style="width: 15%;">Día / Fecha</th>
                    <th style="width: 20%;">Horario</th>
                    <th style="width: 15%;">Laboratorio</th>
                    <th style="width: 30%;">Docente / Materia</th>
                    <th style="width: 10%;">Alumnos</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lista_reservas as $res): ?>
                <tr>
                    <td class="fw-bold">
                        <?php if ($res['tipo_reserva'] === 'semestral'): ?>
                            <?php echo htmlspecialchars($res['dia_semana']); ?>
                            <br><small class="text-muted fw-normal">Semestral</small>
                        <?php else: ?>
                            <?php echo date("d/m/Y", strtotime($res['fecha_evento'])); ?>
                            <br><small class="text-muted fw-normal">Eventual</small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php echo date("h:i A", strtotime($res['hora_inicio'])) . " - " . date("h:i A", strtotime($res['hora_fin'])); ?>
                    </td>
                    <td class="fw-bold" style="color: #5e2e3a;">
                        <?php echo htmlspecialchars($res['codigo_lab']); ?>
                    </td>
                    <td class="text-start">
                        <strong><?php echo htmlspecialchars($res['nombre_docente']); ?></strong><br>
                        <span class="text-muted small"><?php echo htmlspecialchars($res['codigo_materia']); ?> (Sec: <?php echo htmlspecialchars($res['seccion']); ?>)</span>
                    </td>
                    <td><?php echo (int)$res['inscritos']; ?></td>
                </tr>
                <?php endforeach; ?>
                
                <?php if (empty($lista_reservas)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No hay información para los filtros seleccionados.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-around mt-5 pt-5">
        <div class="firma-box">
            <p class="mb-0 fw-bold">Firma del Coordinador</p>
            <small class="text-muted">Administración de Laboratorios</small>
        </div>
        <div class="firma-box">
            <p class="mb-0 fw-bold">Sello de Facultad</p>
            <small class="text-muted">Autorización Oficial</small>
        </div>
    </div>

</div>

<?php require_once 'layouts/footer.php'; ?>