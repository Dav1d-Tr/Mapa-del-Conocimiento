<?php
$titulo = 'Áreas de aplicación';
?>

<div class="card panel-card">
    <div class="card-header d-flex justify-content-between align-items-center px-4 py-3">
        <span><i class="bi bi-grid-3x3-gap"></i> Listado de Áreas de Aplicación</span>
        <a href="index.php?ruta=area_aplicacion&accion=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nueva
        </a>
    </div>

    <div class="card-body p-0">
        <?php if (empty($items)): ?>
            <p class="text-white-50 text-center py-4 mb-0">No hay áreas de aplicación registradas.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0 table-dark-custom">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $a): ?>
                            <tr>
                                <td><?= $a->getId() ?></td>
                                <td><?= $a->getNombre() ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="index.php?ruta=area_aplicacion&accion=editar&id=<?= $a->getId() ?>" class="btn btn-warning btn-sm">Editar</a>
                                        <a href="index.php?ruta=area_aplicacion&accion=eliminar&id=<?= $a->getId() ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta área?')">Eliminar</a>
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