<?php
$titulo = 'Líneas de investigación';
?>

<div class="card panel-card">
    <div class="card-header d-flex justify-content-between align-items-center px-4 py-3">
        <span><i class="bi bi-bezier2"></i> Listado de Líneas de Investigación</span>
        <a href="index.php?ruta=linea_investigacion&accion=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nueva
        </a>
    </div>

    <div class="card-body p-0">
        <?php if (empty($items)): ?>
            <p class="text-white-50 text-center py-4 mb-0">No hay líneas de investigación registradas.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0 table-dark-custom">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $l): ?>
                            <tr>
                                <td><?= $l->getId() ?></td>
                                <td><?= $l->getNombre() ?></td>
                                <td class="text-break"><?= $l->getDescripcion() ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="index.php?ruta=linea_investigacion&accion=editar&id=<?= $l->getId() ?>" class="btn btn-warning btn-sm">Editar</a>
                                        <a href="index.php?ruta=linea_investigacion&accion=eliminar&id=<?= $l->getId() ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta línea?')">Eliminar</a>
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