<?php require_once 'layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-white fw-bolder" style="text-shadow: 2px 2px 6px rgba(0,0,0,0.9); font-size: 2.2rem;">
        <i class="bi bi-calendar-week me-3 text-success"></i>Gestión de Itinerarios
    </h2>
    <a href="../controllers/panel_controller.php" class="btn btn-success btn-lg fw-bold shadow-lg border-2 border-white">
        <i class="bi bi-arrow-left-circle me-1"></i>Regresar
    </a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'eliminado'): ?>
    <div class="alert alert-warning shadow-sm"><i class="bi bi-info-circle me-1"></i> Reserva cancelada y archivada.</div>
<?php endif; ?>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'exito'): ?>
    <div class="alert alert-success shadow-sm"><i class="bi bi-check-circle me-1"></i> Reserva asignada correctamente.</div>
<?php endif; ?>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'editado'): ?>
    <div class="alert alert-success shadow-sm"><i class="bi bi-pencil-square me-1"></i> Horario reprogramado con éxito.</div>
<?php endif; ?>

<?php if (isset($error_msg)): ?>
    <div class="alert alert-danger shadow-sm fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($error_msg); ?></div>
<?php endif; ?>

<div class="row">
    
    <?php if ($_SESSION['rol'] === 'admin'): ?>
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-primary">
            <div class="card-header bg-primary text-white fw-bold"><i class="bi bi-plus-circle me-1"></i> Nueva Asignación</div>
            <div class="card-body bg-light">
                <form action="reservas_controller.php" method="POST">
                    <input type="hidden" name="accion" value="guardar">
                  <div class="row mb-2">
                       <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Ciclo</label>
                            <select class="form-select form-select-sm" name="id_ciclo" required>
                                <?php 
                                $anio_actual = date('Y'); 
                                foreach ($lista_ciclos as $ciclo): 
                                    // Truco Arquitecto: Cortamos el nombre por si ya trae un año en la BD
                                    $partes = explode('-', $ciclo['nombre_ciclo']);
                                    $nombre_limpio = trim($partes[0]); // Extrae solo "Ciclo 01" o "Interciclo"
                                    $nombre_dinamico = htmlspecialchars($nombre_limpio) . ' - ' . $anio_actual;
                                ?>
                                    <option value="<?php echo $ciclo['id_ciclo']; ?>"><?php echo $nombre_dinamico; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Sección</label>
                            <input type="text" class="form-control form-control-sm" name="seccion" required placeholder="Ej: 01">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-secondary">Laboratorio</label>
                        <select class="form-select form-select-sm" name="id_laboratorio" id="id_laboratorio" onchange="verificarCapacidad()" required>
                            <option value="" data-capacidad="0">-- Seleccionar --</option>
                            <?php foreach ($lista_laboratorios as $lab): ?>
                                <option value="<?php echo $lab['id_laboratorio']; ?>" data-capacidad="<?php echo isset($lab['capacidad']) ? $lab['capacidad'] : 40; ?>">
                                    <?php echo htmlspecialchars($lab['codigo_lab']); ?> (Cap: <?php echo isset($lab['capacidad']) ? $lab['capacidad'] : 40; ?> | <?php echo isset($lab['software_instalado']) ? htmlspecialchars($lab['software_instalado']) : 'General'; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-secondary">Docente</label>
                        <select class="form-select form-select-sm" name="id_docente" required>
                            <option value="">-- Seleccionar --</option>
                            <?php foreach ($lista_docentes as $doc): ?>
                                <option value="<?php echo $doc['id_docente']; ?>"><?php echo htmlspecialchars($doc['nombre_docente']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-secondary">Materia</label>
                        <select class="form-select form-select-sm" name="id_materia" required>
                            <option value="">-- Seleccionar --</option>
                            <?php foreach ($lista_materias as $mat): ?>
                                <option value="<?php echo $mat['id_materia']; ?>"><?php echo htmlspecialchars($mat['codigo_materia']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-primary">Tipo de Reserva</label>
                        <select class="form-select" name="tipo_reserva" id="tipo_reserva" onchange="toggleFechas()" required>
                            <option value="semestral">Clase Semestral (Todo el ciclo)</option>
                            <option value="eventual">Reserva Eventual </option>
                        </select>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6" id="div_dia">
                            <label class="form-label small fw-bold text-secondary">Día</label>
                            <select class="form-select form-select-sm" name="dia_semana" id="input_dia">
                                <option value="Lunes">Lunes</option><option value="Martes">Martes</option>
                                <option value="Miercoles">Miércoles</option><option value="Jueves">Jueves</option>
                                <option value="Viernes">Viernes</option><option value="Sabado">Sábado</option>
                            </select>
                        </div>
                        <div class="col-12" id="div_fecha" style="display: none;">
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label small fw-bold text-secondary">Fecha Inicio</label>
                                    <input type="date" class="form-control form-control-sm" name="fecha_inicio" id="input_fecha_inicio">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold text-secondary">Fecha Fin</label>
                                    <input type="date" class="form-control form-control-sm" name="fecha_fin" id="input_fecha_fin">
                                </div>
                            </div>
                            <div class="form-text mt-1 text-primary" style="font-size: 0.75rem;"><i class="bi bi-info-circle"></i> Para un solo día, coloca la misma fecha en ambos.</div>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Inscritos</label>
                            <input type="number" class="form-control form-control-sm" name="inscritos" id="inscritos" min="1" required placeholder="Ej: 35" oninput="verificarCapacidad()">
                            <div id="alerta_capacidad" class="text-danger small fw-bold mt-1 bg-warning bg-opacity-25 p-1 rounded border border-warning" style="display: none; line-height: 1.2;">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Hora Inicio</label>
                            <input type="time" class="form-control form-control-sm" name="hora_inicio" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Hora Fin</label>
                            <input type="time" class="form-control form-control-sm" name="hora_fin" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-calendar-plus me-1"></i> Confirmar Asignación</button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="col-md-<?php echo ($_SESSION['rol'] === 'admin') ? '8' : '12'; ?>">
        
        <div class="card shadow-sm mb-3 border-0">
            <div class="card-body p-3 bg-light rounded">
                <form method="GET" action="reservas_controller.php" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary mb-1">Laboratorio</label>
                        <select name="f_lab" class="form-select form-select-sm">
                            <option value="">Todos los Labs</option>
                            <?php foreach($lista_laboratorios as $l): ?>
                                <option value="<?= $l['id_laboratorio'] ?>" <?= (isset($f_lab) && $f_lab == $l['id_laboratorio']) ? 'selected' : '' ?>><?= htmlspecialchars($l['codigo_lab']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary mb-1">Tipo</label>
                        <select name="f_tipo" id="f_tipo_filtro" class="form-select form-select-sm" onchange="toggleFiltroFila()">
                            <option value="">Cualquier Tipo</option>
                            <option value="semestral" <?= (isset($f_tipo) && $f_tipo == 'semestral') ? 'selected' : '' ?>>Semestral</option>
                            <option value="eventual" <?= (isset($f_tipo) && $f_tipo == 'eventual') ? 'selected' : '' ?>>Eventual</option>
                        </select>
                    </div>
                    <div class="col-md-3" id="filtro_dia" style="display: <?= (isset($f_tipo) && $f_tipo == 'eventual') ? 'none' : 'block' ?>;">
                        <label class="form-label small fw-bold text-secondary mb-1">Día de la Semana</label>
                        <select name="f_dia" class="form-select form-select-sm">
                            <option value="">Todos los Días</option>
                            <option value="Lunes" <?= (isset($f_dia) && $f_dia == 'Lunes') ? 'selected' : '' ?>>Lunes</option>
                            <option value="Martes" <?= (isset($f_dia) && $f_dia == 'Martes') ? 'selected' : '' ?>>Martes</option>
                            <option value="Miercoles" <?= (isset($f_dia) && $f_dia == 'Miercoles') ? 'selected' : '' ?>>Miércoles</option>
                            <option value="Jueves" <?= (isset($f_dia) && $f_dia == 'Jueves') ? 'selected' : '' ?>>Jueves</option>
                            <option value="Viernes" <?= (isset($f_dia) && $f_dia == 'Viernes') ? 'selected' : '' ?>>Viernes</option>
                            <option value="Sabado" <?= (isset($f_dia) && $f_dia == 'Sabado') ? 'selected' : '' ?>>Sábado</option>
                        </select>
                    </div>
                    <div class="col-md-3" id="filtro_fecha" style="display: <?= (isset($f_tipo) && $f_tipo == 'eventual') ? 'block' : 'none' ?>;">
                        <label class="form-label small fw-bold text-secondary mb-1">Fecha Exacta</label>
                        <input type="date" name="f_fecha" class="form-control form-control-sm" value="<?= htmlspecialchars($f_fecha ?? '') ?>">
                    </div>
                    <div class="col-md-2 d-flex">
                        <button type="submit" class="btn btn-sm btn-secondary w-100 me-1"><i class="bi bi-search"></i> Filtrar</button>
                        <a href="reservas_controller.php" class="btn btn-sm btn-outline-danger" title="Borrar Filtros"><i class="bi bi-eraser"></i></a>
                    </div>
                </form>
            </div>
        </div>

        <ul class="nav nav-tabs mb-3 nav-tabs-custom" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-bold fs-5 px-4" id="grafica-tab" data-bs-toggle="tab" data-bs-target="#grafica" type="button" role="tab"><i class="bi bi-calendar-grid-3x3 me-2"></i> Horario Semanal</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-bold fs-5 px-4" id="lista-tab" data-bs-toggle="tab" data-bs-target="#lista" type="button" role="tab"><i class="bi bi-list-task me-2"></i> Vista de Lista</button>
            </li>
        </ul>

        <div class="tab-content" id="myTabContent">
            
            <div class="tab-pane fade show active" id="grafica" role="tabpanel">
                <?php
                $dias_semana = ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'];
                $calendario = ['Lunes'=>[], 'Martes'=>[], 'Miercoles'=>[], 'Jueves'=>[], 'Viernes'=>[], 'Sabado'=>[]];
                
                foreach($lista_reservas as $res) {
                    $dia = $res['dia_semana'];
                    if($res['tipo_reserva'] == 'eventual') {
                        $dias_es = ['Sunday'=>'Domingo', 'Monday'=>'Lunes', 'Tuesday'=>'Martes', 'Wednesday'=>'Miercoles', 'Thursday'=>'Jueves', 'Friday'=>'Viernes', 'Saturday'=>'Sabado'];
                        $dia = $dias_es[date('l', strtotime($res['fecha_evento']))];
                    }
                    if (isset($calendario[$dia])) {
                        $calendario[$dia][] = $res;
                    }
                }
                ?>
                <div class="d-flex overflow-auto pb-3" style="gap: 15px;">
                    <?php foreach($dias_semana as $dia): ?>
                    <div class="flex-shrink-0" style="width: 260px;">
                        <div class="card shadow-sm border-0 bg-light">
                            <div class="card-header text-center fw-bold text-white text-uppercase" style="background-color: #5e2e3a;">
                                <?= $dia ?>
                            </div>
                            <div class="card-body p-2" style="min-height: 200px;">
                                <?php if(empty($calendario[$dia])): ?>
                                    <div class="text-center text-muted small py-4"><i class="bi bi-cup-hot mb-2 d-block fs-3"></i> Sin clases</div>
                                <?php else: ?>
                                    <?php foreach($calendario[$dia] as $c): ?>
                                        <div class="card mb-2 border-0 shadow-sm" style="border-left: 5px solid <?= ($c['tipo_reserva']=='semestral') ? '#0d6efd' : '#ffc107' ?> !important;">
                                            <div class="card-body p-2 position-relative">
                                                <small class="fw-bold text-secondary d-block mb-1">
                                                    <i class="bi bi-clock"></i> <?= date("h:i A", strtotime($c['hora_inicio'])) ?> - <?= date("h:i A", strtotime($c['hora_fin'])) ?>
                                                </small>
                                                <h6 class="mb-0 fw-bold" style="color: #5e2e3a;"><?= htmlspecialchars($c['codigo_lab']) ?></h6>
                                                <small class="text-muted d-block"><?= htmlspecialchars($c['codigo_materia']) ?> (<?= htmlspecialchars($c['seccion']) ?>)</small>
                                                <small class="text-muted d-block" style="font-size: 0.75rem;"><?= htmlspecialchars($c['nombre_docente']) ?></small>
                                                
                                                <?php if($c['tipo_reserva']=='eventual'): ?>
                                                    <span class="badge bg-warning text-dark position-absolute top-0 end-0 mt-1 me-1 shadow-sm" style="font-size: 0.65rem;">
                                                        <?= date("d/m", strtotime($c['fecha_evento'])) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="tab-pane fade" id="lista" role="tabpanel">
                <div class="card shadow-sm border-0">
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="table-dark">
                                <tr>
                                    <th class="ps-3">Tipo / Día</th>
                                    <th>Laboratorio</th>
                                    <th>Materia y Docente</th>
                                    <th class="text-center">Horario</th>
                                    <th class="text-center pe-3">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lista_reservas as $res): ?>
                                <tr>
                                    <td class="ps-3">
                                        <?php if ($res['tipo_reserva'] === 'semestral'): ?>
                                            <span class="badge bg-primary mb-1">Semestral</span><br>
                                            <span class="text-muted fw-bold"><i class="bi bi-arrow-repeat"></i> <?php echo htmlspecialchars($res['dia_semana']); ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark mb-1">Eventual</span><br>
                                            <span class="text-danger fw-bold"><i class="bi bi-calendar-event"></i> <?php echo date("d/m/Y", strtotime($res['fecha_evento'])); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold" style="color: #5e2e3a; font-size: 1rem;">
                                        <?php echo htmlspecialchars($res['codigo_lab']); ?>
                                    </td>
                                    <td>
                                        <b><?php echo htmlspecialchars($res['codigo_materia']); ?> (Sec: <?php echo htmlspecialchars($res['seccion']); ?>)</b><br>
                                        <span class="text-muted"><?php echo htmlspecialchars($res['nombre_docente']); ?></span>
                                    </td>
                                    <td class="text-center fw-bold">
                                        <?php echo date("h:i A", strtotime($res['hora_inicio'])) . " a " . date("h:i A", strtotime($res['hora_fin'])); ?>
                                        <br><span class="badge bg-secondary mt-1"><?php echo (int)$res['inscritos']; ?> alumnos</span>
                                    </td>
                                    <td class="text-center pe-3">
                                        <?php if ($_SESSION['rol'] === 'admin'): ?>
                                            <div class="d-flex justify-content-center" style="gap: 5px;">
                                                <button type="button" class="btn btn-sm btn-outline-primary" title="Reprogramar Horario" 
                                                    onclick="abrirModalEditar(<?= $res['id_reserva'] ?>, <?= $res['id_laboratorio'] ?>, <?= $res['id_ciclo'] ?>, '<?= $res['tipo_reserva'] ?>', '<?= $res['dia_semana'] ?>', '<?= $res['fecha_evento'] ?>', '<?= $res['hora_inicio'] ?>', '<?= $res['hora_fin'] ?>')">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                
                                                <form action="reservas_controller.php" method="POST" onsubmit="return confirm('¿Archivar y cancelar esta reserva?');">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id_reserva" value="<?php echo $res['id_reserva']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancelar Reserva"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span class="badge bg-light text-secondary border"><i class="bi bi-lock-fill"></i> Bloqueado</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($lista_reservas)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">
                                        <i class="bi bi-search fs-1 d-block mb-2 text-light"></i>
                                        No se encontraron reservas con los filtros aplicados.
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div> 
    </div>
</div>

<div class="modal fade" id="modalEditarReserva" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header bg-primary text-white" style="border-radius: 20px 20px 0 0;">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Reprogramar Clase</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="reservas_controller.php" method="POST">
                <div class="modal-body bg-light">
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="id_reserva" id="edit_id_reserva">
                    <input type="hidden" name="id_ciclo_oculto" id="edit_id_ciclo">

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Cambiar Laboratorio</label>
                        <select class="form-select" name="id_laboratorio_edit" id="edit_id_laboratorio" required>
                            <?php foreach ($lista_laboratorios as $lab): ?>
                                <option value="<?= $lab['id_laboratorio']; ?>"><?= htmlspecialchars($lab['codigo_lab']); ?> (Cap: <?= isset($lab['capacidad']) ? $lab['capacidad'] : 40; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Tipo de Reserva</label>
                        <select class="form-select" name="tipo_reserva_edit" id="edit_tipo_reserva" onchange="toggleFechasEdit()" required>
                            <option value="semestral">Semestral (Todo el ciclo)</option>
                            <option value="eventual">Eventual (Un solo día)</option>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12" id="edit_div_dia">
                            <label class="form-label small fw-bold text-secondary">Cambiar Día</label>
                            <select class="form-select" name="dia_semana_edit" id="edit_dia">
                                <option value="Lunes">Lunes</option><option value="Martes">Martes</option>
                                <option value="Miercoles">Miércoles</option><option value="Jueves">Jueves</option>
                                <option value="Viernes">Viernes</option><option value="Sabado">Sábado</option>
                            </select>
                        </div>
                        <div class="col-12" id="edit_div_fecha" style="display: none;">
                            <label class="form-label small fw-bold text-secondary">Cambiar Fecha</label>
                            <input type="date" class="form-control" name="fecha_evento_edit" id="edit_fecha">
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Nueva Hora Inicio</label>
                            <input type="time" class="form-control" name="hora_inicio_edit" id="edit_hora_inicio" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Nueva Hora Fin</label>
                            <input type="time" class="form-control" name="hora_fin_edit" id="edit_hora_fin" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white" style="border-radius: 0 0 20px 20px;">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary fw-bold"><i class="bi bi-save me-1"></i> Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'layouts/footer.php'; ?>