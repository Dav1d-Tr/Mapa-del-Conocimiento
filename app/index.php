<?php
session_start();

// ================= controllerES =================
require_once __DIR__ . '/controller/ControlProyecto.php';
require_once __DIR__ . '/controller/ControlAreaConocimiento.php';
require_once __DIR__ . '/controller/ControlODS.php';
require_once __DIR__ . '/controller/ControlAreaAplicacion.php';
require_once __DIR__ . '/controller/ControlTerminoClave.php';
require_once __DIR__ . '/controller/ControlLineaInvestigacion.php';
require_once __DIR__ . '/controller/ControlAliado.php';
require_once __DIR__ . '/controller/ControlTipoProducto.php';

// ================= PARAMETROS =================
$ruta   = $_GET['ruta'] ?? 'home';
$accion = $_GET['accion'] ?? 'listar';
$id     = $_GET['id'] ?? null;

// ================= RENDER =================
function renderizar($views, $datos = []) {
    global $ruta;
    extract($datos);
    ob_start();
    require __DIR__ . "/views/pages/{$views}.php";
    $contenido = ob_get_clean();
    require __DIR__ . '/views/layout/base.php';
}

// ================= REDIRECCION =================
function redireccionar($ruta, $mensaje = null) {
    if ($mensaje) {
        $_SESSION['mensaje'] = $mensaje;
    }
    header("Location: index.php?ruta={$ruta}");
    exit();
}

// ================= ROUTER =================
switch ($ruta) {

    // ================= DASHBOARD =================
    case 'home':
        $stats = [
            'proyectos' => (new ControlProyecto())->contar(),
            'areas'     => (new ControlAreaConocimiento())->contar(),
            'ods'       => (new ControlODS())->contar(),
            'aliados'   => (new ControlAliado())->contar(),
        ];
        renderizar('dashboard', ['stats' => $stats]);
        break;

    // ================= PROYECTOS =================
    case 'proyecto':
        $ctrl = new ControlProyecto();

        switch ($accion) {
            case 'listar':
                renderizar('proyecto/listar', ['items' => $ctrl->listar()]);
                break;

            case 'crear':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $p = new Proyecto(
                        $_POST['id'],
                        $_POST['titulo'],
                        $_POST['resumen'],
                        $_POST['presupuesto'],
                        $_POST['tipo_financiacion'],
                        $_POST['tipo_fondos'],
                        $_POST['fecha_inicio'],
                        $_POST['fecha_fin']
                    );
                    $ctrl->guardar($p);
                    redireccionar('proyecto', ['tipo'=>'success','texto'=>'Proyecto creado']);
                }
                renderizar('proyecto/form', ['accion'=>'crear']);
                break;

            case 'editar':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $p = new Proyecto(
                        $id,
                        $_POST['titulo'],
                        $_POST['resumen'],
                        $_POST['presupuesto'],
                        $_POST['tipo_financiacion'],
                        $_POST['tipo_fondos'],
                        $_POST['fecha_inicio'],
                        $_POST['fecha_fin']
                    );
                    $ctrl->modificar($id, $p);
                    redireccionar('proyecto',['tipo'=>'success','texto'=>'Actualizado']);
                }
                renderizar('proyecto/form', [
                    'item'=>$ctrl->buscarPorId($id),
                    'accion'=>'editar'
                ]);
                break;

            case 'eliminar':
                $ctrl->borrar($id);
                redireccionar('proyecto',['tipo'=>'success','texto'=>'Eliminado']);
                break;
        }
        break;

    // ================= AREA CONOCIMIENTO =================
    case 'area':
        $ctrl = new ControlAreaConocimiento();

        switch ($accion) {
            case 'listar':
                renderizar('area/listar', ['items'=>$ctrl->listar()]);
                break;

            case 'crear':
                if ($_POST) {
                    $ctrl->guardar(new AreaConocimiento(
                        $_POST['id'],
                        $_POST['gran_area'],
                        $_POST['area'],
                        $_POST['disciplina']
                    ));
                    redireccionar('area');
                }
                renderizar('area/form',['accion'=>'crear']);
                break;

            case 'editar':
                if ($_POST) {
                    $ctrl->modificar($id, new AreaConocimiento(
                        $id,
                        $_POST['gran_area'],
                        $_POST['area'],
                        $_POST['disciplina']
                    ));
                    redireccionar('area');
                }
                renderizar('area/form',[
                    'item'=>$ctrl->buscarPorId($id),
                    'accion'=>'editar'
                ]);
                break;

            case 'eliminar':
                $ctrl->borrar($id);
                redireccionar('area');
                break;
        }
        break;

    // ================= ODS =================
    case 'ods':
        $ctrl = new ControlODS();

        switch ($accion) {
            case 'listar':
                renderizar('ods/listar',['items'=>$ctrl->listar()]);
                break;

            case 'crear':
                if ($_POST) {
                    $ctrl->guardar(new ODS($_POST['id'], $_POST['nombre'], $_POST['categoria']));
                    redireccionar('ods');
                }
                renderizar('ods/form',['accion'=>'crear']);
                break;

            case 'editar':
                if ($_POST) {
                    $ctrl->modificar($id, new ODS($id,$_POST['nombre'],$_POST['categoria']));
                    redireccionar('ods');
                }
                renderizar('ods/form',['item'=>$ctrl->buscarPorId($id),'accion'=>'editar']);
                break;

            case 'eliminar':
                $ctrl->borrar($id);
                redireccionar('ods');
                break;
        }
        break;

    // ================= ALIADO =================
    case 'aliado':
        $ctrl = new ControlAliado();

        switch ($accion) {
            case 'listar':
                renderizar('aliado/listar',['items'=>$ctrl->listar()]);
                break;

            case 'crear':
                if ($_POST) {
                    $ctrl->guardar(new Aliado(
                        $_POST['nit'],
                        $_POST['razon_social'],
                        $_POST['nombre_contacto'],
                        $_POST['correo'],
                        $_POST['telefono'],
                        $_POST['ciudad']
                    ));
                    redireccionar('aliado');
                }
                renderizar('aliado/form',['accion'=>'crear']);
                break;

            case 'editar':
                if ($_POST) {
                    $ctrl->modificar($id, new Aliado(
                        $id,
                        $_POST['razon_social'],
                        $_POST['nombre_contacto'],
                        $_POST['correo'],
                        $_POST['telefono'],
                        $_POST['ciudad']
                    ));
                    redireccionar('aliado');
                }
                renderizar('aliado/form',['item'=>$ctrl->buscarPorId($id),'accion'=>'editar']);
                break;

            case 'eliminar':
                $ctrl->borrar($id);
                redireccionar('aliado');
                break;
        }
        break;

    case 'area_aplicacion':
    $ctrl = new ControlAreaAplicacion();

    switch ($accion) {
        case 'listar':
            renderizar('area_aplicacion/listar', ['items'=>$ctrl->listar()]);
            break;

        case 'crear':
            if ($_POST) {
                $ctrl->guardar(new AreaAplicacion(
                    $_POST['id'],
                    $_POST['nombre']
                ));
                redireccionar('area_aplicacion');
            }
            renderizar('area_aplicacion/form',['accion'=>'crear']);
            break;

        case 'editar':
            if ($_POST) {
                $ctrl->modificar($id, new AreaAplicacion(
                    $id,
                    $_POST['nombre']
                ));
                redireccionar('area_aplicacion');
            }
            renderizar('area_aplicacion/form',[
                'item'=>$ctrl->buscarPorId($id),
                'accion'=>'editar'
            ]);
            break;

        case 'eliminar':
            $ctrl->borrar($id);
            redireccionar('area_aplicacion');
            break;
    }
    break;


    case 'termino_clave':
    $ctrl = new ControlTerminoClave();

    switch ($accion) {
        case 'listar':
            renderizar('termino_clave/listar',['items'=>$ctrl->listar()]);
            break;

        case 'crear':
            if ($_POST) {
                $ctrl->guardar(new TerminoClave(
                    $_POST['termino'],
                    $_POST['termino_ingles']
                ));
                redireccionar('termino_clave');
            }
            renderizar('termino_clave/form',['accion'=>'crear']);
            break;

        case 'editar':
            if ($_POST) {
                $ctrl->modificar($id, new TerminoClave(
                    $id,
                    $_POST['termino_ingles']
                ));
                redireccionar('termino_clave');
            }
            renderizar('termino_clave/form',[
                'item'=>$ctrl->buscarPorId($id),
                'accion'=>'editar'
            ]);
            break;

        case 'eliminar':
            $ctrl->borrar($id);
            redireccionar('termino_clave');
            break;
    }
    break;

    case 'linea_investigacion':
    $ctrl = new ControlLineaInvestigacion();

    switch ($accion) {
        case 'listar':
            renderizar('linea_investigacion/listar',['items'=>$ctrl->listar()]);
            break;

        case 'crear':
            if ($_POST) {
                $ctrl->guardar(new LineaInvestigacion(
                    null,
                    $_POST['nombre'],
                    $_POST['descripcion']
                ));
                redireccionar('linea_investigacion');
            }
            renderizar('linea_investigacion/form',['accion'=>'crear']);
            break;

        case 'editar':
            if ($_POST) {
                $ctrl->modificar($id, new LineaInvestigacion(
                    $id,
                    $_POST['nombre'],
                    $_POST['descripcion']
                ));
                redireccionar('linea_investigacion');
            }
            renderizar('linea_investigacion/form',[
                'item'=>$ctrl->buscarPorId($id),
                'accion'=>'editar'
            ]);
            break;

        case 'eliminar':
            $ctrl->borrar($id);
            redireccionar('linea_investigacion');
            break;
    }
    break;

    case 'tipo_producto':
    $ctrl = new ControlTipoProducto();

    switch ($accion) {
        case 'listar':
            renderizar('tipo_producto/listar',['items'=>$ctrl->listar()]);
            break;

        case 'crear':
            if ($_POST) {
                $ctrl->guardar(new TipoProducto(
                    $_POST['id'],
                    $_POST['categoria'],
                    $_POST['clase'],
                    $_POST['nombre'],
                    $_POST['tipologia']
                ));
                redireccionar('tipo_producto');
            }
            renderizar('tipo_producto/form',['accion'=>'crear']);
            break;

        case 'editar':
            if ($_POST) {
                $ctrl->modificar($id, new TipoProducto(
                    $id,
                    $_POST['categoria'],
                    $_POST['clase'],
                    $_POST['nombre'],
                    $_POST['tipologia']
                ));
                redireccionar('tipo_producto');
            }
            renderizar('tipo_producto/form',[
                'item'=>$ctrl->buscarPorId($id),
                'accion'=>'editar'
            ]);
            break;

        case 'eliminar':
            $ctrl->borrar($id);
            redireccionar('tipo_producto');
            break;
    }
    break;
    
    // ================= DEFAULT =================
    default:
        renderizar('dashboard', ['stats'=>[]]);
        break;
}
?>