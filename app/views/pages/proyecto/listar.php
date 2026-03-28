<?php
$titulo = 'Proyectos';
?>

<div class="card panel-card">
    <div class="card-header d-flex justify-content-between align-items-center px-4 py-3">
        <span><i class="bi bi-kanban"></i> Listado de Proyectos</span>
        <a href="index.php?ruta=proyecto&accion=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nuevo
        </a>
    </div>

    <div class="card-body p-0">
        <?php if (empty($items)): ?>
            <p class="text-white-50 text-center py-4 mb-0">No hay proyectos registrados.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0 table-dark-custom">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Presupuesto</th>
                            <th>Financiación</th>
                            <th>Fondos</th>
                            <th>Inicio</th>
                            <th>Fin</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $p): ?>
                            <tr>
                                <td><?= $p->getId() ?></td>
                                <td class="text-break"><?= $p->getTitulo() ?></td>
                                <td>$<?= number_format($p->getPresupuesto(), 0, ',', '.') ?></td>
                                <td><?= $p->getTipoFinanciacion() ?></td>
                                <td><?= $p->getTipoFondos() ?></td>
                                <td><?= $p->getFechaInicio() ?></td>
                                <td><?= $p->getFechaFin() ?: '—' ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="index.php?ruta=proyecto&accion=editar&id=<?= $p->getId() ?>" class="btn btn-warning btn-sm">
                                            Editar
                                        </a>
                                        <a href="index.php?ruta=proyecto&accion=eliminar&id=<?= $p->getId() ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este proyecto?')">
                                            Eliminar
                                        </a>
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