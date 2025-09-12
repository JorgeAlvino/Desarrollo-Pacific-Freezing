<?php

ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED & ~E_WARNING & ~E_STRICT & ~E_NOTICE);

date_default_timezone_set('America/Lima');

define('DS', DIRECTORY_SEPARATOR);
define('DOC_ROOT', dirname(dirname(__FILE__)));
define('LIB_ROOT', dirname(DOC_ROOT) . DS . '_lib');

define('CORE_ROOT', DOC_ROOT . DS . 'core');
define('CRUD_ROOT', DOC_ROOT . DS . 'crud');
define('APP_NAME', 'Web');
define('APP_ROOT', CORE_ROOT . DS . APP_NAME);
define('CACHE_DIR', dirname(DOC_ROOT) . DS . '_cache');
define('DATA_DIR', DOC_ROOT . DS . 'data');
define('DATA_REMOTE_DIR', dirname(DOC_ROOT) . DS . 'erp' . DS . 'data');

// define('APP_TITLE', 'Web-ERP');
define('APP_TITLE', 'Desarrollo Erp');
define('APP_TITLE_HEADER', 'Web-ERP');

// Constantes de imagenes
define('FRONT_CACHE', PUBLIC_DIR . DS . 'cache');
define('APP_EXT_IMAGEN', 'png');

// Constantes de URL
//define('BASE_WEB_ROOT', 'https://sistemaerp.pacificfreezing.pe');
//define('BASE_WEB_ROOT', 'http://www.erp.snx:7777');
define('BASE_WEB_ROOT', 'http://127.0.0.1:5501');

define('STATIC_ROOT', BASE_WEB_ROOT);
define('BMG_STATIC', BASE_WEB_ROOT);
define('BEUI_STATIC', BASE_WEB_ROOT);

// Datos de mensajeria
define('WEBSOCKET_SERVER_ADDRESS', '0.0.0.0');
define('WEBSOCKET_SERVER_PORT', 6789);
// Define('WS_URL_PORT', 'ws://172.16.1.6:9501');
define('WS_URL_PORT', 'wss://sistemaerp.pacificfreezing.pe:6789');
//define('WS_URL_PORT', 'wss://www.erp.snx:6789');

define('WEBSOCKET_KEY_SERVER_MSG', 'f5fa65c88cbb4678a849b1c2421a3707');

$uri = urldecode(mb_strtolower($_SERVER['REQUEST_URI']));
$split = explode('?', $uri);

$uri = $split[0];

if (substr($uri, 0, 1) == '/') {
    $uri = substr($uri, 1);
}

$prmuri = explode('/', $uri);

if (count($prmuri) == 1) {
    if ($prmuri[0] == 'admin') {
        if (substr($uri, -1) != '/') {
            header('Location: ' . BASE_WEB_ROOT . '/' . $uri . '/');
        }
    }
}

define('DEBUG_MODE', false);

include_once(LIB_ROOT . DS . 'vendor' . DS . 'autoload.php');
include_once(LIB_ROOT . '/cpereader/vendor/autoload.php');
include_once(LIB_ROOT . DS . 'greenter' . DS . 'vendor' . DS . 'autoload.php');
include_once(APP_ROOT . DS . 'lib.config.php');
include_once(APP_ROOT . DS . 'lib.functions.php');

include_once(DOC_ROOT . DS . 'vendor' . DS . 'autoload.php');

setlocale(LC_ALL, 'es-ES');

/* Database Connection Settings */

//Desarrollo
/* "password" => "t3yQYQ/W@^1}7V",
"dbname"   => "DESARROLLO", */

//Producción
/* "password" => "{VcQ1i2/Lqd*gj",
"dbname"   => "erpproduccion", */


// Db Desarrollo

$serverConfig = array(
    "host"     => "172.16.1.6",
    "username" => "desarrollo",
    "password" => "t3yQYQ/W@^1}7V",
    "dbname"   => "DESARROLLO",
    "options" => array(
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'
    )
);

$db = new \Phalcon\Db\Adapter\Pdo\Mysql($serverConfig);

/* Database Connection Settings CDN*/

/*
$serverCNDConfig = array(
    "host"     => "localhost",
    "username" => "root",
    "password" => "{VcQ1i2/Lqd*gj",
    "dbname"   => "cdndb",
    "options" => array(
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'
    )
);

$dbCDN = new \Phalcon\Db\Adapter\Pdo\Mysql($serverCNDConfig);

$serverConfigMsSql = array(
    'server' => '172.16.1.3',
    'port' => 1433,
    'username' => 'SOPORTE',
    'password' => 'SOPORTE',
    'dbname' => '_PIVOT'
);
*/

$engine->start();
