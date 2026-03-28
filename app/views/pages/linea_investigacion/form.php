<?php
$titulo = ($accion === 'crear') ? 'Crear Línea de Investigación' : 'Editar Línea de Investigación';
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
                        <div class="col-md-12">
                            <label class="form-label text-white">Nombre</label>
                            <input type="text" class="form-control" name="nombre" value="<?= $item ? $item->getNombre() : '' ?>" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-white">Descripción</label>
                            <textarea class="form-control" name="descripcion" rows="4" required><?= $item ? $item->getDescripcion() : '' ?></textarea>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2 text-white">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="index.php?ruta=linea_investigacion" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>