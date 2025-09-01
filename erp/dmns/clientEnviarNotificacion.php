#! /bin/php -c /etc/php.ini 

<?php

require_once(dirname(dirname(__FILE__)).'/core/mysql_webapp.php');

//$token = $argv[1];

$tipo = $argv[1];
$accion = $argv[2];
$token = $argv[3];

if($tipo != '' && $accion != '' && $token != '')
{
	$client = new WebSocketClient(WEBSOCKET_SERVER_ADDRESS, WEBSOCKET_SERVER_PORT,'/?'. $token);
	
	$client->connect();

	$data = ['tipo' => (int)$tipo, 'accion' => (int)$accion];

	$pack = json_encode($data);

	$client->send($pack);

	$client->disconnect();
}