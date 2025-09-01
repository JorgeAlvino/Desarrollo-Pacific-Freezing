<?php

ini_set('display_errors', 1);
ini_set("session.cookie_lifetime","86400");
ini_set("session.gc_maxlifetime","86400");

error_reporting(E_ALL & ~E_DEPRECATED & ~E_WARNING & ~E_STRICT & ~E_NOTICE);
//error_reporting(E_ALL);

date_default_timezone_set('America/Lima');

define('DS', DIRECTORY_SEPARATOR);
define('DOC_ROOT', dirname(dirname(__FILE__)));
define('LIB_ROOT', dirname(DOC_ROOT) . DS . '_lib');

define('CORE_ROOT', DOC_ROOT . DS . 'core');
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
define('BASE_WEB_ROOT', 'http://www.asistencia.web:8888');
define('LOGOUT_WEB_ROOT', 'http://www.asistencia.web:8888/main/new-main');
//define('BASE_WEB_ROOT', 'http://www.asistencia.cxn');
define('PRINCIPAL_WEB_ROOT', 'https://sistemaerp.pacificfreezing.pe');
//define('PRINCIPAL_WEB_ROOT', 'http://www.erpprd.cxn');

define('STATIC_ROOT', BASE_WEB_ROOT);
define('BMG_STATIC', BASE_WEB_ROOT);
define('BEUI_STATIC', BASE_WEB_ROOT);

//datos de conexion mensajeria
//server
define('SERVER_TCP', 'tcp://200.37.39.122:5222');
define('SERVER_USER', 'admin');
define('SERVER_PSS', 'YG5Y9nxxq2r8FuYnDc5VL9D1577cou1zgPhdhcEYF4M='); // O_O encriptado
//cliente
define('SERVER_JBBRD', '200.37.39.122');
define('BOSH_SERVICE', 'http://200.37.39.122:8888/http-bind/');

define('JBBRD_USER_FROM', 'noreply_from');
define('JBBRD_USER_FROM_PSS', '4EY5y6KX6QAD/IteL1/sjLw1WWdi0Gtq9ZG9ADGUZl8='); //encriptado

//define('JBBRD_USER_TO', 'noreply_to');
//define('JBBRD_USER_TO_PSS', 'DNB0SyeajXBK3lrU4aV79JClwA+kwXUxydvOJe4VctQ='); //encriptado
define('JBBRD_USER_TO', 'test');
define('JBBRD_USER_TO_PSS', 'y0EHXvbxfG9GF3i3l/00pHiqAlsvI5Hp8szWrSW/TpU=');

$uri = urldecode(mb_strtolower($_SERVER['REQUEST_URI']));
$split=explode('?',$uri);

$uri=$split[0];

if (substr($uri,0,1)=='/')
{
  $uri=substr($uri,1);
}

$prmuri=explode('/',$uri);

if(count($prmuri)==1)
{
	if($prmuri[0]=='admin')
	{
		if(substr($uri,-1)!='/')
		{
			header('Location: '.BASE_WEB_ROOT . '/' . $uri . '/');
		}
	}
}

define('DEBUG_MODE', false);

include_once(LIB_ROOT . DS . 'vendor' . DS . 'autoload.php');

include_once(APP_ROOT . DS . 'lib.config.php');
include_once(APP_ROOT . DS . 'lib.functions.php');

setlocale(LC_ALL, 'es_ES');

$serverConfigDesarrollo = array(
    "host"     => "172.16.1.6",
    "username" => "desarrollo",
    "password" => "t3yQYQ/W@^1}7V",
    "dbname"   => "DESARROLLO",
    "options" => array(
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'
    )
);

/* Database Connection Settings */

$serverConfig = array(
				"host"     => "localhost",
        "username" => "root",
        "password" => "{VcQ1i2/Lqd*gj",
        "dbname"   => "erpproduccion",
        "options" => array(
            PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'
        	)
        );

$db = new \Phalcon\Db\Adapter\Pdo\Mysql($serverConfigDesarrollo);

$engine->start();
