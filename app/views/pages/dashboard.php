<?php
$titulo = 'Inicio';

$stats = $stats ?? [];

$proyectos = (int)($stats['proyectos'] ?? 0);
$areas     = (int)($stats['areas'] ?? 0);
$ods       = (int)($stats['ods'] ?? 0);
$aliados   = (int)($stats['aliados'] ?? 0);
?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card panel-card stat-card p-4 h-100">
            <div class="stat-icon"><i class="bi bi-kanban"></i></div>
            <h3 class="stat-number"><?= $proyectos ?></h3>
            <p class="stat-label">Proyectos registrados</p>
            <a href="index.php?ruta=proyecto" class="btn-soft">
                <i class="bi bi-eye"></i> Ver listado
            </a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card panel-card stat-card p-4 h-100">
            <div class="stat-icon"><i class="bi bi-diagram-3"></i></div>
            <h3 class="stat-number"><?= $areas ?></h3>
            <p class="stat-label">Áreas de conocimiento</p>
            <a href="index.php?ruta=area" class="btn-soft">
                <i class="bi bi-eye"></i> Ver listado
            </a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card panel-card stat-card p-4 h-100">
            <div class="stat-icon"><i class="bi bi-globe-americas"></i></div>
            <h3 class="stat-number"><?= $ods ?></h3>
            <p class="stat-label">Objetivos de desarrollo sostenible</p>
            <a href="index.php?ruta=ods" class="btn-soft">
                <i class="bi bi-eye"></i> Ver listado
            </a>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card panel-card stat-card p-4 h-100">
            <div class="stat-icon"><i class="bi bi-building"></i></div>
            <h3 class="stat-number"><?= $aliados ?></h3>
            <p class="stat-label">Aliados registrados</p>
            <a href="index.php?ruta=aliado" class="btn-soft">
                <i class="bi bi-eye"></i> Ver listado
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card panel-card">
            <div class="card-header px-4 py-3">
                Resumen general del módulo
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-black bg-opacity-25 border border-white border-opacity-10">
                            <p class="text-white-50 mb-1">Líneas de investigación</p>
                            <h4 class="mb-0 text-white">Gestión académica y trazabilidad</h4>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-black bg-opacity-25 border border-white border-opacity-10">
                            <p class="text-white-50 mb-1">Área de aplicación</p>
                            <h4 class="mb-0 text-white">Impacto y sector productivo</h4>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-black bg-opacity-25 border border-white border-opacity-10">
                            <p class="text-white-50 mb-1">Tipo de producto</p>
                            <h4 class="mb-0 text-white">Producción científica y tecnológica</h4>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-black bg-opacity-25 border border-white border-opacity-10">
                            <p class="text-white-50 mb-1">Términos clave</p>
                            <h4 class="mb-0 text-white">Búsqueda semántica y clasificación</h4>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex flex-wrap gap-2">
                    <span class="badge-soft">Consultas multitabla</span>
                    <span class="badge-soft">Dashboard ejecutivo</span>
                    <span class="badge-soft">Gestión académica</span>
                    <span class="badge-soft">Trazabilidad</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card panel-card h-100">
            <div class="card-header px-4 py-3">
                Accesos rápidos
            </div>
            <div class="card-body p-4 d-grid gap-3">
                <a href="index.php?ruta=proyecto&accion=crear" class="btn-soft justify-content-center">
                    <i class="bi bi-plus-circle"></i> Nuevo proyecto
                </a>
                <a href="index.php?ruta=area&accion=crear" class="btn-soft justify-content-center">
                    <i class="bi bi-plus-circle"></i> Nueva área
                </a>
                <a href="index.php?ruta=ods&accion=crear" class="btn-soft justify-content-center">
                    <i class="bi bi-plus-circle"></i> Nuevo ODS
                </a>
                <a href="index.php?ruta=aliado&accion=crear" class="btn-soft justify-content-center">
                    <i class="bi bi-plus-circle"></i> Nuevo aliado
                </a>
            </div>
        </div>
    </div>
</div>