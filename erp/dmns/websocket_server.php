<?php

ini_set('display_errors', 1);

error_reporting(E_ALL & ~E_DEPRECATED & ~E_WARNING & ~E_STRICT & ~E_NOTICE);
//error_reporting(E_ALL);

date_default_timezone_set('America/Lima');

define('DS', DIRECTORY_SEPARATOR);
define('DOC_ROOT', dirname(dirname(__FILE__)));
define('LIB_ROOT', dirname(DOC_ROOT) . DS . '_lib');

define('CORE_ROOT', DOC_ROOT . DS . 'core');
define('CRUD_ROOT', DOC_ROOT . DS . 'crud');
define('APP_NAME', 'Web');
define('APP_ROOT', CORE_ROOT . DS . APP_NAME);


define('STATIC_ROOT', BASE_WEB_ROOT);
define('BMG_STATIC', BASE_WEB_ROOT);
define('BEUI_STATIC', BASE_WEB_ROOT);

//data server
define('WEBSOCKET_SERVER_ADDRESS', '0.0.0.0');
define('WEBSOCKET_SERVER_PORT', 6789);

define('WEBSOCKET_KEY_SERVER_MSG','f5fa65c88cbb4678a849b1c2421a3707');

define('DEBUG_MODE', false);

include_once(LIB_ROOT . DS . 'vendor' . DS . 'autoload.php');
include_once(APP_ROOT . DS . 'lib.defines.php');

setlocale(LC_ALL, 'es_ES');

include_once(DOC_ROOT . '/vendor/autoload.php');

include_once(LIB_ROOT.'/mysqlpool.php');
include_once(APP_ROOT.'/lib.functions.php');

use EasySwoole\Mysqli\QueryBuilder;

//Swoole\Process::daemon();

\Swoole\Runtime::enableCoroutine(SWOOLE_HOOK_ALL);

Swoole\Coroutine::set(
    [
    'max_coroutine' => 100000,
  ]
);


$config = new \EasySwoole\Pool\Config([
  'maxObjectNum'  =>20,
  'minObjectNum'  =>1
]);

$mysqlConfig = new \EasySwoole\Mysqli\Config([
    'host'          => "localhost",
    'port'          => 3306,
    'user'          => "root",
    'password'      => "{VcQ1i2/Lqd*gj",
    'database'      => "erpproduccion",
    'timeout'       => 5,
    'charset'       => 'utf8mb4',
]);

\EasySwoole\Pool\Manager::getInstance()->register(new \App\Pool\MysqlPool($config, $mysqlConfig), 'mysql');

$server = new swoole_websocket_server(WEBSOCKET_SERVER_ADDRESS, WEBSOCKET_SERVER_PORT, SWOOLE_PROCESS, SWOOLE_SOCK_TCP | SWOOLE_SSL);

$server->set(array(
    'worker_num' => swoole_cpu_num(),
    'max_connection' => 1000000,
    'max_request'=>10000,
    'heartbeat_idle_time' => 600,
    'heartbeat_check_interval' => 60,
    'package_max_length'=>1024*1024*100,
    'pid_file' => '/opt/erpws.pid',
    'ssl_cert_file' => "/etc/letsencrypt/live/sistemaerp.pacificfreezing.pe/fullchain.pem",
    'ssl_key_file'  => "/etc/letsencrypt/live/sistemaerp.pacificfreezing.pe/privkey.pem"

));

$server->on('open', function (swoole_websocket_server $server, $request) use ($dbConfig) {

    //validar el token del usuario que se conecta
    $jwt = current(explode('&', $request->server['query_string']));

    if ($jwt != WEBSOCKET_KEY_SERVER_MSG) {
        if ($jwt != '') {
            //$tblUsuario = new Usuarios_Ds_Usuario();
            //$idUsuario = $tblUsuario->validateToken($jwt);

            $jsn = ftnDecrypt($jwt, APP_ENCRYPT_KEY_TOKEN);

      			$infoToken = json_decode($jsn);

      			if(is_object($infoToken))
      			{

      					$idUsuario = $infoToken->id;

            }

            if ($idUsuario !== false) {

              $mysqli=\EasySwoole\Pool\Manager::getInstance()->get('mysql')->getObj();

              $result = $mysqli->rawQuery('Select * from ' . TBL_USUARIO_WS_CONEXION.' where uws_usu_id=' . $idUsuario);

              $datos = ['uws_usu_id' => $idUsuario, 'uws_fd' => $request->fd, 'uws_token' => $jwt];

              if (is_array($result) && isset($result[0])) {

                  $mysqli->queryBuilder()->where('uws_usu_id', $idUsuario);
                  $mysqli->queryBuilder()->update(TBL_USUARIO_WS_CONEXION, $datos);
                  $mysqli->execBuilder();

              }else{

                $mysqli->queryBuilder()->insert(TBL_USUARIO_WS_CONEXION, $datos);
                $mysqli->execBuilder();

              }

              \EasySwoole\Pool\Manager::getInstance()->get('mysql')->recycleObj($mysqli);

            } else {
                $server->close($request->fd);
            }
        } else {
            $server->close($request->fd);
        }
    }
});

$server->on('message', function (swoole_websocket_server $server, $frame) use ($dbConfig) {

    try {
        $decodeData = json_decode($frame->data);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return;
        }

        if ($decodeData->tipo == 1000 || $decodeData->tipo == 2000) { //cuando es notificación
            $data = ['tipo' => $decodeData->tipo, 'accion' => $decodeData->accion];

            $pack = json_encode($data, JSON_UNESCAPED_UNICODE);

            $mysqli=\EasySwoole\Pool\Manager::getInstance()->get('mysql')->getObj();

            $rsWsConexiones = $mysqli->rawQuery('select * from ' . TBL_USUARIO_WS_CONEXION);


            if (count($rsWsConexiones) > 0) {
                foreach ($rsWsConexiones as $item) {
                    $server->push($item['uws_fd'], $pack);

                }
            }

            \EasySwoole\Pool\Manager::getInstance()->get('mysql')->recycleObj($mysqli);

        }
    } catch (Exception $e) {
    }
});

$server->on('close', function ($ser, $fd) use ($dbConfig) {


    $mysqli=\EasySwoole\Pool\Manager::getInstance()->get('mysql')->getObj();

    $mysqli->queryBuilder()->where('uws_fd', $fd);
    $mysqli->queryBuilder()->delete(TBL_USUARIO_WS_CONEXION);
    $mysqli->execBuilder();

    \EasySwoole\Pool\Manager::getInstance()->get('mysql')->recycleObj($mysqli);


});

$server->start();
