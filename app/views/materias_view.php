<?php require_once 'layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="text-secondary"><i class="bi bi-book-half me-2"></i>Gestión de Asignaturas</h3>
    <a href="../controllers/panel_controller.php" class="btn btn-outline-secondary btn-sm">Regresar al Panel</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'eliminado'): ?>
    <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle me-1"></i> La materia fue eliminada del sistema.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'exito'): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        Materia registrada exitosamente en el catálogo.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'actualizado'): ?>
    <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
        Los datos de la asignatura fueron actualizados correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (isset($error_msg)): ?>
    <div class="alert alert-danger shadow-sm"><?php echo htmlspecialchars($error_msg); ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm <?php echo $materia_editar ? 'border-primary' : ''; ?>">
            <div class="card-header fw-bold <?php echo $materia_editar ? 'bg-primary text-white' : 'bg-light text-secondary'; ?>">
                <?php echo $materia_editar ? 'Editar Asignatura' : 'Nueva Asignatura'; ?>
            </div>
            <div class="card-body">
                <form action="materias_controller.php" method="POST" autocomplete="off">
                    
                    <?php if ($materia_editar): ?>
                        <input type="hidden" name="accion" value="actualizar">
                        <input type="hidden" name="id_materia" value="<?php echo $materia_editar['id_materia']; ?>">
                    <?php else: ?>
                        <input type="hidden" name="accion" value="guardar">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Código de Materia</label>
                        <input type="text" class="form-control" name="codigo_materia" required style="text-transform: uppercase;"
                               value="<?php echo $materia_editar ? htmlspecialchars($materia_editar['codigo_materia']) : ''; ?>"
                               placeholder="Ej: ALG1-E">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre de la Asignatura</label>
                        <input type="text" class="form-control" name="nombre_materia" required style="text-transform: uppercase;"
                               value="<?php echo $materia_editar ? htmlspecialchars($materia_editar['nombre_materia']) : ''; ?>">
                    </div>
                    
                    <button type="submit" class="btn w-100 <?php echo $materia_editar ? 'btn-primary' : 'btn-success'; ?>">
                        <i class="bi <?php echo $materia_editar ? 'bi-arrow-clockwise' : 'bi-save'; ?> me-1"></i> 
                        <?php echo $materia_editar ? 'Actualizar Materia' : 'Guardar Materia'; ?>
                    </button>

                    <?php if ($materia_editar): ?>
                        <a href="materias_controller.php" class="btn btn-outline-secondary w-100 mt-2">Cancelar</a>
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
                            <th>Nombre de la Asignatura</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista_materias as $mat): ?>
                        <tr>
                            <td class="text-muted fw-bold"><?php echo htmlspecialchars($mat['codigo_materia']); ?></td>
                            <td><?php echo htmlspecialchars($mat['nombre_materia']); ?></td>
                            <td class="text-center">
                                
                                <a href="materias_controller.php?editar=<?php echo $mat['id_materia']; ?>" class="btn btn-sm btn-outline-primary me-1" title="Editar Materia">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="materias_controller.php" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de que desea eliminar esta materia?');">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id_materia" value="<?php echo $mat['id_materia']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar Materia">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($lista_materias)): ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">No existen materias registradas.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'layouts/footer.php'; ?>