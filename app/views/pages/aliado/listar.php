<?php
$titulo = 'Aliados';
?>

<div class="card panel-card">
    <div class="card-header d-flex justify-content-between align-items-center px-4 py-3">
        <span><i class="bi bi-building"></i> Listado de Aliados</span>
        <a href="index.php?ruta=aliado&accion=crear" class="btn btn-light btn-sm">
            <i class="bi bi-plus-circle"></i> Nuevo
        </a>
    </div>

    <div class="card-body p-0">
        <?php if (empty($items)): ?>
            <p class="text-white-50 text-center py-4 mb-0">No hay aliados registrados.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0 table-dark-custom">
                    <thead>
                        <tr>
                            <th>NIT</th>
                            <th>Razón social</th>
                            <th>Contacto</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Ciudad</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $a): ?>
                            <tr>
                                <td><?= $a->getNit() ?></td>
                                <td><?= $a->getRazonSocial() ?></td>
                                <td><?= $a->getNombreContacto() ?></td>
                                <td><?= $a->getCorreo() ?></td>
                                <td><?= $a->getTelefono() ?></td>
                                <td><?= $a->getCiudad() ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="index.php?ruta=aliado&accion=editar&id=<?= $a->getNit() ?>" class="btn btn-warning btn-sm">Editar</a>
                                        <a href="index.php?ruta=aliado&accion=eliminar&id=<?= $a->getNit() ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este aliado?')">Eliminar</a>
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