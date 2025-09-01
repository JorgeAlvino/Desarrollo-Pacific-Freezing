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
define('CACHE_DIR', dirname(DOC_ROOT) . DS . '_cache');
define('DATA_DIR', DOC_ROOT . DS . 'data');

//define('APP_TITLE', 'Web-ERP');
define('APP_TITLE', 'Sistema integrado de gestión - PACIFIC FREEZING COMPANY S.A.C.');
define('APP_TITLE_HEADER', 'Web-ERP');


// constantes de imagenes
define('FRONT_CACHE', PUBLIC_DIR . DS . 'cache');
define('APP_EXT_IMAGEN', 'png');

// constantes de URL
define('BASE_WEB_ROOT', 'https://sistemaerp.pacificfreezing.pe');

define('STATIC_ROOT', BASE_WEB_ROOT);
define('BMG_STATIC', BASE_WEB_ROOT);
define('BEUI_STATIC', BASE_WEB_ROOT);

//data server
define('WEBSOCKET_SERVER_ADDRESS', '0.0.0.0');
define('WEBSOCKET_SERVER_PORT', 6789);

define('WEBSOCKET_KEY_SERVER_MSG','f5fa65c88cbb4678a849b1c2421a3707');

define('DEBUG_MODE', false);

include_once(LIB_ROOT . DS . 'vendor' . DS . 'autoload.php');

include_once(LIB_ROOT . DS . 'greenter21' . DS . 'vendor' . DS . 'autoload.php');

include_once(APP_ROOT . DS . 'lib.defines.php');

include_once(APP_ROOT . DS . 'lib.functions.php');

include_once(LIB_ROOT . DS . 'Engine.php');

set_include_path(LIB_ROOT);
spl_autoload_register('engineLoad');

setlocale(LC_ALL, 'es_ES');

include_once(APP_ROOT . DS . 'lib.audit.php');



/* Database Connection Settings */

$serverConfig = array(
        "host"     => "localhost",
        "username" => "root",
        "password" => "{VcQ1i2/Lqd*gj",
        "dbname"   => "erpproduccion",
        "persistent"=> true,
        "options" => array(
            PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'
          )
        );

$db = new \Phalcon\Db\Adapter\Pdo\Mysql($serverConfig );

/* Database Connection Settings */

$serverCNDConfig = array(
				"host"     => "localhost",
        "username" => "root",
        "password" => "{VcQ1i2/Lqd*gj",
        "dbname"   => "cdndb",
        "options" => array(
            PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'
        	)
        );

$dbCDN = new \Phalcon\Db\Adapter\Pdo\Mysql($serverCNDConfig	);

function regCronLog($tipoIniFin = '', $accionSync = '')
{
  $filename = DOC_ROOT . DS . 'cron.log';

  // open file
  $fd = fopen($filename, "a");

  $fechaRegistro = new DateTime();

  $str = "[" . $fechaRegistro->format('Y-m-d'). ' - ' . $fechaRegistro->format('H:i:s') . "] " . $tipoIniFin . " :: " .$accionSync;

  // write string
  fwrite($fd, $str . "\n");
  // close file
  fclose($fd);
}
