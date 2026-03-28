<?php
$titulo = ($accion === 'crear') ? 'Crear ODS' : 'Editar ODS';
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
                        <div class="col-md-3">
                            <label class="form-label text-white">ID</label>
                            <input type="number" class="form-control" name="id" value="<?= $item ? $item->getId() : '' ?>" <?= $accion === 'editar' ? 'readonly' : 'required' ?>>
                        </div>

                        <div class="col-md-9">
                            <label class="form-label text-white">Nombre</label>
                            <input type="text" class="form-control" name="nombre" value="<?= $item ? $item->getNombre() : '' ?>" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-white">Categoría</label>
                            <input type="text" class="form-control" name="categoria" value="<?= $item ? $item->getCategoria() : '' ?>" required>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="index.php?ruta=ods" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>