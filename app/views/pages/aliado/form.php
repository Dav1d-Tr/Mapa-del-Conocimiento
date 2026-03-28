<?php
$titulo = ($accion === 'crear') ? 'Crear Aliado' : 'Editar Aliado';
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
                        <div class="col-md-4">
                            <label class="form-label text-white">NIT</label>
                            <input type="number" class="form-control" name="nit" value="<?= $item ? $item->getNit() : '' ?>" <?= $accion === 'editar' ? 'readonly' : 'required' ?>>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label text-white">Razón social</label>
                            <input type="text" class="form-control" name="razon_social" value="<?= $item ? $item->getRazonSocial() : '' ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white">Nombre contacto</label>
                            <input type="text" class="form-control" name="nombre_contacto" value="<?= $item ? $item->getNombreContacto() : '' ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white">Correo</label>
                            <input type="email" class="form-control" name="correo" value="<?= $item ? $item->getCorreo() : '' ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white">Teléfono</label>
                            <input type="text" class="form-control" name="telefono" value="<?= $item ? $item->getTelefono() : '' ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-white">Ciudad</label>
                            <input type="text" class="form-control" name="ciudad" value="<?= $item ? $item->getCiudad() : '' ?>" required>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="index.php?ruta=aliado" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>