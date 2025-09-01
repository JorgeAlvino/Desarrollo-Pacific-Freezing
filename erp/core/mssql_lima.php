<?php

ini_set('display_errors', 1);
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


define('DEBUG_MODE', false);

include_once(APP_ROOT . DS . 'lib.defines.php');
//include_once(APP_ROOT . DS . 'lib.config.php');
include_once(LIB_ROOT . DS . 'Engine.php');

set_include_path(LIB_ROOT);
spl_autoload_register('engineLoad');

setlocale(LC_ALL, 'es_ES');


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

$db = new \Phalcon\Db\Adapter\Pdo\Mysql($serverConfig);

$serverConfigMsSql = array(
    'server' => '172.16.1.3',
    'port' => 1433,
    'username' => 'SOPORTE',
    'password' => 'SOPORTE',
    'dbname' => '_PIVOT'
);

$dbMsSql = new MinMssql($serverConfigMsSql);

// obtención de datos general desde MSSQL
function mainGetAll($procedure = '', $db = '', $table = '')
{
    if ($db == '' && $procedure == '' && $table == '') {
        throw new Exception("No esta asignado la DB y Table");
    } else {
        global $serverConfigMsSql;
        $dbMsSql = new MinMssql($serverConfigMsSql);

        $rsRecords = array();

        try {
            $sql = "EXEC dbo." . $procedure . " @DB = '" . $db . "', @TBL = '" . $table . "'";

            $rsRecords = $dbMsSql->query($sql);
        } catch (Exception $e) {
            echo $e->getMessage();
        }

        return $rsRecords;
    }
}

function getWhereIn($procedure = '', $db = '', $table = '', $column = '', $wheres = '')
{
    if ($db == '' && $procedure == '' && $table == '' && $column == '' && $wheres == '') {
        throw new Exception("No esta asignado la DB y Table");
    } else {
        global $serverConfigMsSql;
        $dbMsSql = new MinMssql($serverConfigMsSql);

        $rsRecords = array();

        try {
            $sql = "EXEC dbo." . $procedure . " @DB = '" . $db . "', @TBL = '" . $table . "', @COLUMN = '" . $column . "', @WHEREIN = '" . $wheres . "'";
            //echo $sql;
            $rsRecords = $dbMsSql->query($sql);
        } catch (Exception $e) {
            echo $e->getMessage();
        }

        return $rsRecords;
    }
}

function getMainSelectWhere($procedure = '', $db = '', $table = '', $column = '', $value = '')
{
    if ($db == '' && $procedure == '' && $table == '' && $column == '' && $value == '') {
        throw new Exception("No esta asignado la Conexión, DB y/o Table");
    } else {
        global $serverConfigMsSql;
        $dbMsSql = new MinMssql($serverConfigMsSql);

        $rsRecords = array();

        try {
            $sql = "EXEC dbo." . $procedure . " @DB = '" . $db . "', @TBL = '" . $table . "', @COLUMN = '" . $column . "', @VALUE = '" . $value . "'";
            //echo $sql;
            $rsRecords = $dbMsSql->query($sql);
        } catch (Exception $e) {
            echo $e->getMessage();
        }

        return $rsRecords;
    }
}

function deleteWheres($db = '', $table = '', $wheres = '')
{
    if ($db == '' && $table == '' && $wheres) {
        throw new Exception('No esta asingando la DB y Table');
    } else {
        global $serverConfigMsSql;
        $dbMsSql = new MinMssql($serverConfigMsSql);

        $count = 0;

        try {
            $sql = 'DELETE FROM [' . $db . '].[dbo].[' . $table . '] WHERE ' . $wheres;

            $count = $dbMsSql->execute($sql);
        } catch (Exception $e) {
            echo $e->getMessage();
        }

        return $count;
    }
}

function regCronLog($tipoIniFin = '', $accionSync = '')
{
    $filename = DOC_ROOT . DS . 'cron.log';

    // open file
    $fd = fopen($filename, "a");

    $fechaRegistro = new DateTime();

    $str = "[" . $fechaRegistro->format('Y-m-d') . ' - ' . $fechaRegistro->format('H:i:s') . "] " . $tipoIniFin . " :: " . $accionSync;

    // write string
    fwrite($fd, $str . "\n");
    // close file
    fclose($fd);
}
