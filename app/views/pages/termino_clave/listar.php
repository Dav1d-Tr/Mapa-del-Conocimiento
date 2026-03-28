<?php
$titulo = 'Términos clave';
?>

<div class="card panel-card">
    <div class="card-header d-flex justify-content-between align-items-center px-4 py-3">
        <span><i class="bi bi-hash"></i> Listado de Términos Clave</span>
        <a href="index.php?ruta=termino_clave&accion=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nuevo
        </a>
    </div>

    <div class="card-body p-0">
        <?php if (empty($items)): ?>
            <p class="text-white-50 text-center py-4 mb-0">No hay términos clave registrados.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0 table-dark-custom">
                    <thead>
                        <tr>
                            <th>Término</th>
                            <th>Término inglés</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $t): ?>
                            <tr>
                                <td><?= $t->getTermino() ?></td>
                                <td><?= $t->getTerminoIngles() ?: '—' ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="index.php?ruta=termino_clave&accion=editar&id=<?= urlencode($t->getTermino()) ?>" class="btn btn-warning btn-sm">Editar</a>
                                        <a href="index.php?ruta=termino_clave&accion=eliminar&id=<?= urlencode($t->getTermino()) ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este término?')">Eliminar</a>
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