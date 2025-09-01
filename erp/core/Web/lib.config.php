<?php

include_once('lib.defines.php');

include_once(LIB_ROOT . DS . 'Engine.php');

$engine = new Engine();

$engine->addModule('Fw');
$engine->addModule('Usuarios');
$engine->addModule('Pedidos');
$engine->addModule('Requerimientos');
$engine->addModule('Personas');
$engine->addModule('Facturacion');
$engine->addModule('Asistencia');
$engine->addModule('Retenciones');
$engine->addModule('Helpdesk');
$engine->addModule('Documentos');
$engine->addModule('Programacion');
$engine->addModule('Fondos');
$engine->addModule('Encuestas');
$engine->addModule('Noticias');
$engine->addModule('Sandbox');
$engine->addModule('Tareas');
$engine->addModule('Verify');
$engine->addModule('Transportes');
$engine->addModule('Ventas');
$engine->addModule('Exportaciones');
$engine->addModule('Produccion');

$engine->addReserved('test');
$engine->addReserved('preview-avatar');

$engine->freeProcess('encuestas');
$engine->freeProcess('verify');

$engine->setAutoLoad();

$engine->enablePublicAuth('Main_Fe_Login');

$engine->addLanguage('es', 'es', 'es', 1, 'es_PE');

$engine->setStartLanguage('es');

$engine->loadLanguage();

include_once('lib.audit.php');

function sendJson($data)
{
    if (bmgLogged(FE_USER_SESSION)) {
        $rsUsuario = (new Usuarios_Ds_Usuario())->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

            if ($tblUsuarioModulo->persimoModulo()) {
                $ret = array('status' => DB_TRUE, 'html' => $data);
            } else {
                $view = new Rain\View();
                $ret = array('status' => DB_TRUE, 'html' => $view->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'permiso_denegado.tpl'));
            }
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            if ((new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->persimoModulo()) {
                $ret = array('status' => DB_TRUE, 'html' => $data);
            } else {
                $view = new Rain\View();
                $ret = array('status' => DB_TRUE, 'html' => $view->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'permiso_denegado.tpl'));
            }
        }
    } else {
        $view = new Rain\View();
        $ret = array('status' => ISLOGOUT, 'html' => $view->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'sesion_cerrada.tpl'));
    }

    header('Content-Type: application/json');
    echo json_encode($ret, JSON_UNESCAPED_UNICODE);
}
