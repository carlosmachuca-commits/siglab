<?php require_once 'layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="text-secondary"><i class="bi bi-person-lines-fill me-2"></i>Gestión de Docentes</h3>
    <a href="../controllers/panel_controller.php" class="btn btn-outline-secondary btn-sm">Regresar al Panel</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'eliminado'): ?>
    <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle me-1"></i> El docente fue eliminado del sistema.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'exito'): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        Docente registrado exitosamente en el catálogo.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'actualizado'): ?>
    <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
        Los datos del docente fueron actualizados correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (isset($error_msg)): ?>
    <div class="alert alert-danger shadow-sm"><?php echo htmlspecialchars($error_msg); ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm <?php echo $docente_editar ? 'border-primary' : ''; ?>">
            <div class="card-header fw-bold <?php echo $docente_editar ? 'bg-primary text-white' : 'bg-light text-secondary'; ?>">
                <?php echo $docente_editar ? 'Editar Registro' : 'Nuevo Registro'; ?>
            </div>
            <div class="card-body">
                <form action="docentes_controller.php" method="POST" autocomplete="off">
                    
                    <?php if ($docente_editar): ?>
                        <input type="hidden" name="accion" value="actualizar">
                        <input type="hidden" name="id_docente" value="<?php echo $docente_editar['id_docente']; ?>">
                    <?php else: ?>
                        <input type="hidden" name="accion" value="guardar">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Nombre Completo del Docente</label>
                        <input type="text" class="form-control" name="nombre_docente" required style="text-transform: uppercase;"
                               value="<?php echo $docente_editar ? htmlspecialchars($docente_editar['nombre_docente']) : ''; ?>">
                        <div class="form-text">Ingrese los nombres y apellidos según registro.</div>
                    </div>
                    
                    <button type="submit" class="btn w-100 <?php echo $docente_editar ? 'btn-primary' : 'btn-success'; ?>">
                        <i class="bi <?php echo $docente_editar ? 'bi-arrow-clockwise' : 'bi-save'; ?> me-1"></i> 
                        <?php echo $docente_editar ? 'Actualizar Docente' : 'Guardar Docente'; ?>
                    </button>

                    <?php if ($docente_editar): ?>
                        <a href="docentes_controller.php" class="btn btn-outline-secondary w-100 mt-2">Cancelar</a>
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
                            <th>ID</th>
                            <th>Nombre del Docente</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista_docentes as $doc): ?>
                        <tr>
                            <td class="text-muted">#<?php echo (int)$doc['id_docente']; ?></td>
                            <td class="fw-bold"><?php echo htmlspecialchars($doc['nombre_docente']); ?></td>
                            <td class="text-center">
                                
                                <a href="docentes_controller.php?editar=<?php echo $doc['id_docente']; ?>" class="btn btn-sm btn-outline-primary me-1" title="Editar Docente">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="docentes_controller.php" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de que desea eliminar este docente?');">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id_docente" value="<?php echo $doc['id_docente']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar Docente">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($lista_docentes)): ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">No existen docentes registrados.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'layouts/footer.php'; ?>