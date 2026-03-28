<?php
$titulo = ($accion === 'crear') ? 'Crear Área de Conocimiento' : 'Editar Área de Conocimiento';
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
                            <label class="form-label text-white">Gran área</label>
                            <input type="text" class="form-control" name="gran_area" value="<?= $item ? $item->getGranArea() : '' ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white">Área</label>
                            <input type="text" class="form-control" name="area" value="<?= $item ? $item->getArea() : '' ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white">Disciplina</label>
                            <input type="text" class="form-control" name="disciplina" value="<?= $item ? $item->getDisciplina() : '' ?>" required>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="index.php?ruta=area" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>