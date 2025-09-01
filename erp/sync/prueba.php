#! /bin/php -c /etc/php.ini 
<?php
	
	date_default_timezone_set('America/Lima');	
	setlocale(LC_ALL, 'es_ES');

	$filename = '/home/www/erp/log.txt';

	// open file
	$fd = fopen($filename, "a");

	$fechaRegistro = new DateTime();

	$str = "[" . $fechaRegistro->format('Y-m-d'). ' a las ' . $fechaRegistro->format('H:i:s') . "] ha sido editado";
 
	// write string
	fwrite($fd, $str . "\n");
	// close file
	fclose($fd); 