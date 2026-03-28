<?php
$titulo = 'Tipos de producto';
?>

<div class="card panel-card">
    <div class="card-header d-flex justify-content-between align-items-center px-4 py-3">
        <span><i class="bi bi-box-seam"></i> Listado de Tipos de Producto</span>
        <a href="index.php?ruta=tipo_producto&accion=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nuevo
        </a>
    </div>

    <div class="card-body p-0">
        <?php if (empty($items)): ?>
            <p class="text-white-50 text-center py-4 mb-0">No hay tipos de producto registrados.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0 table-dark-custom">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Categoría</th>
                            <th>Clase</th>
                            <th>Nombre</th>
                            <th>Tipología</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $t): ?>
                            <tr>
                                <td><?= $t->getId() ?></td>
                                <td><?= $t->getCategoria() ?></td>
                                <td><?= $t->getClase() ?></td>
                                <td><?= $t->getNombre() ?></td>
                                <td><?= $t->getTipologia() ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="index.php?ruta=tipo_producto&accion=editar&id=<?= $t->getId() ?>" class="btn btn-warning btn-sm">Editar</a>
                                        <a href="index.php?ruta=tipo_producto&accion=eliminar&id=<?= $t->getId() ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este tipo?')">Eliminar</a>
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