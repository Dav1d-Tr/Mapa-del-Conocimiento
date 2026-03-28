<?php
$titulo = ($accion === 'crear') ? 'Crear Proyecto' : 'Editar Proyecto';
$item = $item ?? null;
?>

<div class="row">
    <div class="col-lg-10 col-xl-8 mx-auto">
        <div class="card panel-card">
            <div class="card-header px-4 py-3">
                <?= $titulo ?>
            </div>

            <div class="card-body p-4">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label text-white">ID</label>
                            <input
                                type="number"
                                class="form-control"
                                name="id"
                                value="<?= $item ? $item->getId() : '' ?>"
                                <?= $accion === 'editar' ? 'readonly' : 'required' ?>>
                        </div>

                        <div class="col-md-9">
                            <label class="form-label text-white"">Título</label>
                            <input
                                type="text"
                                class="form-control"
                                name="titulo"
                                value="<?= $item ? $item->getTitulo() : '' ?>"
                                required>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-white"">Resumen</label>
                            <textarea class="form-control" name="resumen" rows="4" required><?= $item ? $item->getResumen() : '' ?></textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white">Presupuesto</label>
                            <input
                                type="number"
                                step="0.01"
                                class="form-control"
                                name="presupuesto"
                                value="<?= $item ? $item->getPresupuesto() : '' ?>"
                                required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white"">Tipo financiación</label>
                            <input
                                type="text"
                                class="form-control"
                                name="tipo_financiacion"
                                value="<?= $item ? $item->getTipoFinanciacion() : '' ?>"
                                required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white"">Tipo fondos</label>
                            <input
                                type="text"
                                class="form-control"
                                name="tipo_fondos"
                                value="<?= $item ? $item->getTipoFondos() : '' ?>"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white"">Fecha inicio</label>
                            <input
                                type="date"
                                class="form-control"
                                name="fecha_inicio"
                                value="<?= $item ? $item->getFechaInicio() : '' ?>"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white"">Fecha fin</label>
                            <input
                                type="date"
                                class="form-control"
                                name="fecha_fin"
                                value="<?= $item ? $item->getFechaFin() : '' ?>">
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="index.php?ruta=proyecto" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>