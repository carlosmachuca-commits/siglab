<?php require_once 'layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="text-secondary"><i class="bi bi-pc-display-horizontal me-2"></i>Gestión de Laboratorios</h3>
    <a href="../controllers/panel_controller.php" class="btn btn-outline-secondary btn-sm">Regresar al Panel</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'eliminado'): ?>
    <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle me-1"></i> El laboratorio fue eliminado del sistema.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'exito'): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        Laboratorio registrado exitosamente en el catálogo.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'actualizado'): ?>
    <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
        Los datos del laboratorio fueron actualizados correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (isset($error_msg)): ?>
    <div class="alert alert-danger shadow-sm"><?php echo htmlspecialchars($error_msg); ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm <?php echo $laboratorio_editar ? 'border-primary' : ''; ?>">
            <div class="card-header fw-bold <?php echo $laboratorio_editar ? 'bg-primary text-white' : 'bg-light text-secondary'; ?>">
                <?php echo $laboratorio_editar ? 'Editar Laboratorio' : 'Nuevo Laboratorio'; ?>
            </div>
            <div class="card-body">
                <form action="laboratorios_controller.php" method="POST" autocomplete="off">
                    
                    <?php if ($laboratorio_editar): ?>
                        <input type="hidden" name="accion" value="actualizar">
                        <input type="hidden" name="id_laboratorio" value="<?php echo $laboratorio_editar['id_laboratorio']; ?>">
                    <?php else: ?>
                        <input type="hidden" name="accion" value="guardar">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Código del Laboratorio</label>
                        <input type="text" class="form-control" name="codigo_lab" required style="text-transform: uppercase;"
                               value="<?php echo $laboratorio_editar ? htmlspecialchars($laboratorio_editar['codigo_lab']) : ''; ?>"
                               placeholder="Ej: FM-LAB.1">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre Descriptivo</label>
                        <input type="text" class="form-control" name="nombre_lab" required 
                               value="<?php echo $laboratorio_editar ? htmlspecialchars($laboratorio_editar['nombre_lab']) : ''; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Capacidad de Alumnos</label>
                        <input type="number" class="form-control" name="capacidad" required min="1" max="500"
                               value="<?php echo $laboratorio_editar ? (int)$laboratorio_editar['capacidad'] : '40'; ?>">
                        <div class="form-text">Cantidad máxima de estudiantes permitidos.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Software / Programas</label>
                        <input type="text" class="form-control" name="software_instalado" placeholder="Ej: AutoCAD, Cisco, Redes, General..."
                               value="<?php echo ($laboratorio_editar && isset($laboratorio_editar['software_instalado'])) ? htmlspecialchars($laboratorio_editar['software_instalado']) : 'Uso General'; ?>">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Facultad Prioritaria</label>
                        <select class="form-select" name="facultad_prioridad">
                            <option value="Todas" <?php echo ($laboratorio_editar && isset($laboratorio_editar['facultad_prioridad']) && $laboratorio_editar['facultad_prioridad'] === 'Todas') ? 'selected' : ''; ?>>Uso General (Todas)</option>
                            <option value="Informatica" <?php echo ($laboratorio_editar && isset($laboratorio_editar['facultad_prioridad']) && $laboratorio_editar['facultad_prioridad'] === 'Informatica') ? 'selected' : ''; ?>>Informática y Ciencias</option>
                            <option value="Diseno" <?php echo ($laboratorio_editar && isset($laboratorio_editar['facultad_prioridad']) && $laboratorio_editar['facultad_prioridad'] === 'Diseno') ? 'selected' : ''; ?>>Diseño Gráfico</option>
                        </select>
                    </div>
                    <button type="submit" class="btn w-100 <?php echo $laboratorio_editar ? 'btn-primary' : 'btn-success'; ?>">
                        <i class="bi <?php echo $laboratorio_editar ? 'bi-arrow-clockwise' : 'bi-save'; ?> me-1"></i> 
                        <?php echo $laboratorio_editar ? 'Actualizar Laboratorio' : 'Guardar Laboratorio'; ?>
                    </button>

                    <?php if ($laboratorio_editar): ?>
                        <a href="laboratorios_controller.php" class="btn btn-outline-secondary w-100 mt-2">Cancelar</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th class="text-center">Aforo</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista_laboratorios as $lab): ?>
                        <tr>
                            <td class="text-muted fw-bold"><?php echo htmlspecialchars($lab['codigo_lab']); ?></td>
                            <td>
                                <?php echo htmlspecialchars($lab['nombre_lab']); ?>
                                <br><small class="text-primary" style="font-size: 0.75rem;"><i class="bi bi-cpu"></i> <?php echo isset($lab['software_instalado']) ? htmlspecialchars($lab['software_instalado']) : 'Uso General'; ?></small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary"><?php echo (int)$lab['capacidad']; ?> alumnos</span>
                            </td>
                            <td class="text-center">
                                
                                <a href="laboratorios_controller.php?editar=<?php echo $lab['id_laboratorio']; ?>" class="btn btn-sm btn-outline-primary me-1" title="Editar Laboratorio">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="laboratorios_controller.php" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de que desea eliminar este laboratorio?');">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id_laboratorio" value="<?php echo $lab['id_laboratorio']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar Laboratorio">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($lista_laboratorios)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">No existen laboratorios registrados.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'layouts/footer.php'; ?>