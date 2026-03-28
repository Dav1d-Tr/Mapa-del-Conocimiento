<?php
$titulo = ($accion === 'crear') ? 'Crear Término Clave' : 'Editar Término Clave';
$item = $item ?? null;
?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card panel-card">
            <div class="card-header px-4 py-3">
                <?= $titulo ?>
            </div>

            <div class="card-body p-4">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-white">Término</label>
                            <input type="text" class="form-control" name="termino" value="<?= $item ? $item->getTermino() : '' ?>" <?= $accion === 'editar' ? 'readonly' : 'required' ?>>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white">Término inglés</label>
                            <input type="text" class="form-control" name="termino_ingles" value="<?= $item ? $item->getTerminoIngles() : '' ?>">
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="index.php?ruta=termino_clave" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>