<?php
$titulo = 'Áreas de conocimiento';
?>

<div class="card panel-card">
    <div class="card-header d-flex justify-content-between align-items-center px-4 py-3">
        <span><i class="bi bi-diagram-3"></i> Listado de Áreas de Conocimiento</span>
        <a href="index.php?ruta=area&accion=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nueva
        </a>
    </div>

    <div class="card-body p-0">
        <?php if (empty($items)): ?>
            <p class="text-white-50 text-center py-4 mb-0">No hay áreas registradas.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0 table-dark-custom">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Gran área</th>
                            <th>Área</th>
                            <th>Disciplina</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $a): ?>
                            <tr>
                                <td><?= $a->getId() ?></td>
                                <td><?= $a->getGranArea() ?></td>
                                <td><?= $a->getArea() ?></td>
                                <td><?= $a->getDisciplina() ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="index.php?ruta=area&accion=editar&id=<?= $a->getId() ?>" class="btn btn-warning btn-sm">Editar</a>
                                        <a href="index.php?ruta=area&accion=eliminar&id=<?= $a->getId() ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta área?')">Eliminar</a>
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