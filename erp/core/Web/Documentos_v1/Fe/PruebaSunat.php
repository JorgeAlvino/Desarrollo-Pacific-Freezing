<?php

//error_reporting(E_ALL);
//ini_set('display_errors',1);
//require_once(dirname(dirname(__FILE__)).'/Api/Cpe.php');
//require_once(dirname(dirname(__FILE__)).'/Api/Data.php');
//require_once(dirname(dirname(__FILE__)).'/Api/Redis.php');
//require_once('/home/www/erp/core/Web/Api/Cpe.php');

class Documentos_Fe_PruebaSunat
{
	public function render()
	{
		$ruc 					= '20441954965';
		$tipoDoc 			= '01';
		$serie 				= 'F001';
		$correlativo 	= '00000015';
		$fecha				= '25/09/2019';
		$monto				= 12437.10;

		//print_r('hola');
		
		$responseSunat = Api_Cpe::consultaValidezCpe($ruc, $tipoDoc, $serie, $correlativo, $fecha, $monto);

		var_dump($responseSunat);
	}
}
