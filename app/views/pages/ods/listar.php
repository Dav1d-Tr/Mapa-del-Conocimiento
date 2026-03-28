<?php
$titulo = 'ODS';
?>

<div class="card panel-card">
    <div class="card-header d-flex justify-content-between align-items-center px-4 py-3">
        <span><i class="bi bi-globe-americas"></i> Listado de ODS</span>
        <a href="index.php?ruta=ods&accion=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nuevo
        </a>
    </div>

    <div class="card-body p-0">
        <?php if (empty($items)): ?>
            <p class="text-white-50 text-center py-4 mb-0">No hay ODS registrados.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0 table-dark-custom">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $o): ?>
                            <tr>
                                <td><?= $o->getId() ?></td>
                                <td><?= $o->getNombre() ?></td>
                                <td><?= $o->getCategoria() ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="index.php?ruta=ods&accion=editar&id=<?= $o->getId() ?>" class="btn btn-warning btn-sm">Editar</a>
                                        <a href="index.php?ruta=ods&accion=eliminar&id=<?= $o->getId() ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este ODS?')">Eliminar</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>