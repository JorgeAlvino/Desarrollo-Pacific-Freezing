<?php

use Illuminate\Database\Capsule\Manager as Db;

ini_set('display_errors', 0);
error_reporting(E_ALL & ~E_DEPRECATED & ~E_WARNING & ~E_STRICT & ~E_NOTICE);
// error_reporting(0);

use WebSocket\Client;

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


//include_once('/home/www/tools/core/vendor/autoload.php');
//include_once(LIB_ROOT . DS . 'vendor' . DS . 'autoload.php');
//include_once(LIB_ROOT . DS . 'greenter' . DS . 'vendor' . DS . 'autoload.php');
//include_once(DOC_ROOT . DS . 'vendor' . DS . 'autoload.php');





/*
include_once(APP_ROOT . DS . 'lib.config.php');
include_once(APP_ROOT . DS . 'lib.defines.php');
include_once(APP_ROOT . DS . 'lib.functions.php');
*/

include_once(DOC_ROOT.'/third/vendor/autoload.php');

define('WEBSOCKET_SERVER_ADDRESS','0.0.0.0');
define('WEBSOCKET_SERVER_PORT',6789);
// Define('WS_URL_PORT', 'ws://172.16.1.6:9501');
define('WS_URL_PORT', 'wss://sistemaerp.pacificfreezing.pe:6789');

define('WEBSOCKET_KEY_SERVER_MSG','f5fa65c88cbb4678a849b1c2421a3707');


setlocale(LC_ALL, 'es-ES');


$Db = new Db;

$Db->addConnection([
    'driver' => 'mysql',
    'host' => '172.16.1.6',
    'database' => 'DESARROLLO',
    'username' => 'root',
    'password' => 'YV@y2eofTrP8',
    'charset' => 'utf8',
    'collation' => 'utf8_unicode_ci',
    'prefix' => '',
]);

$Db->setAsGlobal();

$Db->bootEloquent();



$codes = [
'127219466776',
'577474224246',
'874717242850',
'9667294662',
'200888392156',
'9336136568',
'919944661417',
'949673663692',
'9904884022',
'193755394345',
'909938016769',
'181122997337',
'1191131734',
'190595394608',
'1066279561',
'121016628522',
'173473565848',
'1185944103',
'1151432699',
'1123213476',
'9076774785',
'146616372269',
'9992797351',
'9253395963',
'183846003741',
'1134242727',
'9211130960',
'135854852278',
'110225302421',
'1148667761',
'9186258064',
'9546883639',
'165762004269',
'1038609509',
'1073405632',
'857510796974',
'1114525416',
'1176740922',
'9933289005',
'9975944028',
'9237918666',
'9465788598',
'9964044358',
'159906207565',
'1062101246',
'1118292000',
'9615944122',
'9738387274',
'176159268920',
'1165803160',
'1143485939',
'198677495718',
'1100318888',
'9537574454',
'1119564975',
'1199176054',
'1016642854',
'1182131178',
'1040437972',
'288154214874',
'1144842994',
'1050632342',
'1041213963',
'9577442830',
'118285278236',
'1051909193',
'137589602161',
'9925007644',
'9264046939',
'422978613882',
'111872145018',
'521783737423',
'1095976020',
'468224424403'
];


foreach($codes as $code)
{
	$rsCode = Db::table('ws_tarjeta_asistencia')->where('taa_codigo',$code)->first();

	if($rsCode)
	{
		if($rsCode->taa_eliminado==1)
		{
			$deleted[] = $code;
			
			//Db::table('ws_tarjeta_asistencia')->where('taa_codigo',$code)->update(['taa_eliminado'=>0]);
		}else{
		
			switch($rsCode->taa_estado){
			
				case 0: 
					break;
				case 1: 
					$activos[] = $code;
					break;
				case 2:
					$bloqueados[] = $code;
				
			}
				
				
		}
	}
}

echo 'Eliminados'.PHP_EOL;
print_r($deleted);

echo 'Activos'.PHP_EOL;
print_r($activos);

echo 'Bloqueados'.PHP_EOL;
print_r($bloqueados);


exit();




/*
$dbConfig = array(
        "host"     => "localhost",
        "username" => "root",
        "password" => "{VcQ1i2/Lqd*gj",
        "dbname"   => "erpproduccion",
        "options" => array(
            PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8'
          )
        );

$db = new \Phalcon\Db\Adapter\Pdo\Mysql($dbConfig );
*/





/*
$startSemana = 37;

$fecha = new DateTime('2023-09-11');

for($sem=37;$sem<=52;$sem++)
{
	
	$strFechaInicio = $fecha->format('Y-m-d');

	$fecha->modify('+6 day');
	
	$strFechaFin = $fecha->format('Y-m-d');
	
	$data=[
	  'pdi_prd_id'=>8,
	  'pdi_numero'=>$sem,
	  'pdi_fecha_inicio'=>$strFechaInicio,
	  'pdi_fecha_fin'=>$strFechaFin,
	  'pdi_estado'=>1,
  	];
  	
  	$fecha->modify('+1 day');
  	
  	$success = $db->insertAsDict( "ws_periodo_semana_iso",$data	);

		
	
}
*/


exit();


/*

$micarpeta1 = DATA_DIR.DS.'documentos'.DS.'39';
		$micarpeta2 = DATA_DIR.DS.'facturacion'.DS.'39';
		$micarpeta3 = DATA_DIR.DS.'pagos'.DS.'39';
		$micarpeta4 = DATA_DIR.DS.'rendiciones'.DS.'39';
		if (!file_exists($micarpeta1) && !file_exists($micarpeta2) && !file_exists($micarpeta3) && !file_exists($micarpeta4)) {

		    // ++ --- SECCION DOCUMENTOS --- ++
		    //creando carpeta de documentos con privilegios
		    mkdir($micarpeta1, 0777, true);
		    //creando carpeta de adjunto con privilegios
		    mkdir($micarpeta1.DS.'adjunto', 0777, true);
		    //creando carpeta de files con privilegios
		    mkdir($micarpeta1.DS.'files', 0777, true);

		    // ++ --- SECCION FACTURACION --- ++
		    //creando carpeta de facturacion con privilegios
		    mkdir($micarpeta2, 0777, true);
		    //creando carpeta de send con privilegios
		    mkdir($micarpeta2.DS.'send', 0777, true);
		    //creando carpeta de resp con privilegios
		    mkdir($micarpeta2.DS.'resp', 0777, true);

		    // ++ --- SECCION PAGOS --- ++
		    //creando carpeta de pagos con privilegios
		    mkdir($micarpeta3, 0777, true);
		    //creando carpeta de txt con privilegios
		    mkdir($micarpeta3.DS.'txt', 0777, true);
		    //creando carpeta de comprobantes con privilegios
		    mkdir($micarpeta3.DS.'comprobantes', 0777, true);
		    //creando carpeta de vouchers con privilegios
		    mkdir($micarpeta3.DS.'vouchers', 0777, true);

		    // ++ --- SECCION RENDICIONES --- ++
		    //creando carpeta de rendiciones con privilegios
		    mkdir($micarpeta4, 0777, true);
		    //creando carpeta de rendiciones con privilegios
		    mkdir($micarpeta4.DS.'adjunto', 0777, true);

		}else{
			echo 'ya existe';
		}

*/

/*
$tblArticuloStock = new Articulos_Ds_ArticuloStock();

  $rsArticulo = (new Select())->from(['det'=>TBL_ARTICULO_EMPRESA])
  ->joinLeft(array('td' => TBL_ARTICULO), 'det.are_art_id = td.art_id', array('art_codigo'))
  ->where('det.are_emp_id = 39')
  ->fetchAll();

  //echo $rsArticulo[1]->are_art_id;

foreach ($rsArticulo as $item)
{
	$data = [	'ars_emp_id' 					=> 39,
				'ars_art_id' 					=> $item->are_art_id,
				'ars_emo_id' 					=> 206,
				'ars_art_codigo' 				=> $item->art_codigo,
				'ars_disponible' 				=> 0,
				'ars_ultimo'					=> 0,
			];
	echo 'Insertando...' . $item->art_codigo.PHP_EOL;
	//$tblArticuloStock->insert($data);


}
*/



/*
$row = $db->fetchAll('select * from '. TBL_USUARIO_WS_CONEXION, \Phalcon\Db::FETCH_OBJ);
//var_dump($row);


$tipo = 1000;
$accion = 1001;

Api_Core::sendNotificacion($tipo,$accion);
*/
