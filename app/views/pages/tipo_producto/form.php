<?php
$titulo = ($accion === 'crear') ? 'Crear Tipo de Producto' : 'Editar Tipo de Producto';
$item = $item ?? null;
?>

<div class="row">
    <div class="col-lg-9 mx-auto">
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
                            <label class="form-label text-white">Categoría</label>
                            <input type="text" class="form-control" name="categoria" value="<?= $item ? $item->getCategoria() : '' ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white">Clase</label>
                            <input type="text" class="form-control" name="clase" value="<?= $item ? $item->getClase() : '' ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white">Nombre</label>
                            <input type="text" class="form-control" name="nombre" value="<?= $item ? $item->getNombre() : '' ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-white">Tipología</label>
                            <input type="text" class="form-control" name="tipologia" value="<?= $item ? $item->getTipologia() : '' ?>" required>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="index.php?ruta=tipo_producto" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>