<?php
// ============================================================
// PLANTILLA BASE (LAYOUT)
// ============================================================
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'Mapa del conocimiento' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --bg-dark: #0b0b0f;
            --bg-panel: #11131a;
            --bg-card: #161922;
            --border-soft: rgba(255, 255, 255, 0.08);
            --text-soft: rgba(255, 255, 255, 0.68);
            --accent: #67e8f9;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background:
                radial-gradient(circle at top, rgba(103, 232, 249, 0.08), transparent 24%),
                linear-gradient(180deg, #08090c 0%, #111317 100%);
            color: #fff;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            padding: 22px 18px;
            background: linear-gradient(180deg, rgba(10, 10, 14, 0.98) 0%, rgba(16, 18, 24, 0.98) 100%);
            border-right: 1px solid var(--border-soft);
            overflow: hidden;
            z-index: 1030;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 14px 18px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-soft);
            margin-bottom: 18px;
        }

        .brand-badge {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: rgba(103, 232, 249, 0.12);
            border: 1px solid rgba(103, 232, 249, 0.18);
            color: var(--accent);
            font-weight: 800;
        }

        .brand-badge-logo {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            color: var(--accent);
            font-weight: 800;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.74);
            border: 1px solid transparent;
            border-radius: 14px;
            padding: 11px 14px;
            margin-bottom: 8px;
            transition: all .25s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(103, 232, 249, 0.16);
            transform: translateX(2px);
        }

        .sidebar .nav-link i {
            width: 22px;
            color: var(--accent);
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 22px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 16px 20px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-soft);
            backdrop-filter: blur(16px);
            box-shadow: 0 18px 50px rgba(0, 0, 0, 0.18);
            margin-bottom: 22px;
        }

        .topbar-title {
            margin: 0;
            font-weight: 700;
            letter-spacing: .2px;
        }

        .topbar-subtitle {
            margin: 0;
            color: var(--text-soft);
            font-size: .9rem;
        }

        .search-box {
            min-width: 320px;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-soft);
            color: #fff;
            border-radius: 14px;
            padding: 10px 14px;
            outline: none;
        }

        .search-box::placeholder {
            color: rgba(255, 255, 255, 0.35);
        }

        .panel-card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.06), rgba(255, 255, 255, 0.03));
            border: 1px solid var(--border-soft);
            border-radius: 22px;
            box-shadow: 0 18px 50px rgba(0, 0, 0, 0.18);
        }

        .panel-card .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border-soft);
            font-weight: 700;
            color: #fff;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            min-height: 175px;
        }

        .stat-card::before {
            content: "";
            position: absolute;
            inset: -40% auto auto 70%;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(103, 232, 249, 0.14), transparent 68%);
            pointer-events: none;
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            margin-bottom: 14px;
            background: rgba(103, 232, 249, 0.12);
            border: 1px solid rgba(103, 232, 249, 0.18);
            color: var(--accent);
            font-size: 1.35rem;
        }

        .stat-number {
            font-size: 2.35rem;
            line-height: 1;
            font-weight: 800;
            color: #fff;
            margin: 0;
        }

        .stat-label {
            color: var(--text-soft);
            margin: 6px 0 14px;
        }

        .btn-soft {
            border-radius: 999px;
            padding: 8px 14px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            transition: .25s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-soft:hover {
            background: rgba(103, 232, 249, 0.12);
            border-color: rgba(103, 232, 249, 0.18);
            color: #fff;
        }

        .table-dark-custom {
            --bs-table-bg: transparent;
            --bs-table-color: #fff;
            --bs-table-border-color: rgba(255, 255, 255, 0.08);
        }

        .badge-soft {
            background: rgba(103, 232, 249, 0.14);
            color: #bff7ff;
            border: 1px solid rgba(103, 232, 249, 0.18);
            border-radius: 999px;
            padding: 6px 10px;
            font-size: .75rem;
        }

        .flash {
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
        }

        .flex {
            display: flex;
            flex-direction: column;
        }

        @media (max-width: 992px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                margin-bottom: 18px;
            }

            .main-content {
                margin-left: 0;
                padding: 14px;
            }

            .topbar {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                width: 100%;
                min-width: 0;
                max-width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-badge-logo">
                <svg
                    viewBox="0 0 24 24"
                    class="w-5 h-5 shrink-0"
                    fill="currentColor"
                    aria-hidden="true">
                    <path
                        d="M19.056 23.992c-4.018-2.966-10.695-8.022-19-9.125l3.55-3.472c10.19 3.935 15.45 12.597 15.45 12.597zM.48 18.437l2.77-2.217C11.334 18.208 18.19 24 18.19 24 15.303 22.37 7.113 18.36.48 18.437zm2.543-8.042l9.25-8.23 1.992 1.153L9.78 8.41c4.83 3.983 10.19 8.22 9.71 15.127C14.734 16.799 9.127 11.98 3.024 10.395zm7.907-2.131L18.035 0c3.791 3.1 5.91 7.913 5.91 10.513-.309 3.322-3.558 11.35-3.858 12.236-.225-2.007 1.434-5.56-9.157-14.485z" />
                </svg>
            </div>
            <div class="flex">
                <span class="mb-0 fw-bold">Mapa del conocimiento</span>
                <small class="text-white-50">Panel administrativo</small>
            </div>
        </div>

        <nav class="nav flex-column mt-3">
            <a class="nav-link <?= ($ruta ?? '') === 'home' ? 'active' : '' ?>" href="index.php?ruta=home">
                <i class="bi bi-house-door"></i> Inicio
            </a>

            <div class="px-3 mt-3 mb-1">
                <small class="text-uppercase text-white-50">Tablas</small>
            </div>

            <a class="nav-link <?= ($ruta ?? '') === 'proyecto' ? 'active' : '' ?>" href="index.php?ruta=proyecto">
                <i class="bi bi-kanban"></i> Proyectos
            </a>
            <a class="nav-link <?= ($ruta ?? '') === 'area' ? 'active' : '' ?>" href="index.php?ruta=area">
                <i class="bi bi-diagram-3"></i> Área conocimiento
            </a>
            <a class="nav-link <?= ($ruta ?? '') === 'ods' ? 'active' : '' ?>" href="index.php?ruta=ods">
                <i class="bi bi-globe-americas"></i> ODS
            </a>
            <a class="nav-link <?= ($ruta ?? '') === 'area_aplicacion' ? 'active' : '' ?>" href="index.php?ruta=area_aplicacion">
                <i class="bi bi-grid-3x3-gap"></i> Área aplicación
            </a>
            <a class="nav-link <?= ($ruta ?? '') === 'termino_clave' ? 'active' : '' ?>" href="index.php?ruta=termino_clave">
                <i class="bi bi-hash"></i> Términos clave
            </a>
            <a class="nav-link <?= ($ruta ?? '') === 'linea_investigacion' ? 'active' : '' ?>" href="index.php?ruta=linea_investigacion">
                <i class="bi bi-bezier2"></i> Líneas de investigación
            </a>
            <a class="nav-link <?= ($ruta ?? '') === 'aliado' ? 'active' : '' ?>" href="index.php?ruta=aliado">
                <i class="bi bi-building"></i> Aliados
            </a>
            <a class="nav-link <?= ($ruta ?? '') === 'tipo_producto' ? 'active' : '' ?>" href="index.php?ruta=tipo_producto">
                <i class="bi bi-box-seam"></i> Tipo de producto
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div>
                <h5 class="topbar-title"><?= $titulo ?? 'Panel' ?></h5>
                <p class="topbar-subtitle">Gestión académica e investigación</p>
            </div>
        </div>

        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="alert alert-<?= $_SESSION['mensaje']['tipo'] ?? 'info' ?> alert-dismissible fade show flash" role="alert">
                <?= $_SESSION['mensaje']['texto'] ?? '' ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['mensaje']); ?>
        <?php endif; ?>

        <?= $contenido ?? '' ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>