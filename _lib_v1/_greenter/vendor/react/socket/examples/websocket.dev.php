<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('America/Lima');

define('WEBSOCKET_SERVER_ADDRESS', '0.0.0.0');
define('WEBSOCKET_SERVER_PORT', 7777);
define('WEBSOCKET_KEY_SERVER_MSG','f5fa65c88cbb4678a849b1c2421a3707');

require __DIR__ . '/../vendor/autoload.php';

$server = new swoole_websocket_server(
    WEBSOCKET_SERVER_ADDRESS,
    WEBSOCKET_SERVER_PORT,
    SWOOLE_PROCESS,
    SWOOLE_SOCK_TCP // SIN SSL en desarrollo
);

$server->set([
    'worker_num' => 1,
    'daemonize' => false,
    'max_connection' => 1000,
    'heartbeat_idle_time' => 60,
    'heartbeat_check_interval' => 30,
]);

$connections = [];

$server->on('open', function (swoole_websocket_server $server, $request) use (&$connections) {
    $jwt = current(explode('&', $request->server['query_string']));

    // Validación básica de token
    if ($jwt !== WEBSOCKET_KEY_SERVER_MSG) {
        echo "Token inválido: $jwt\n";
        $server->close($request->fd);
        return;
    }

    echo "Conexión abierta: {$request->fd}\n";
    $connections[$request->fd] = $request->fd;
});

$server->on('message', function (swoole_websocket_server $server, $frame) use (&$connections) {
    echo "Mensaje recibido de {$frame->fd}: {$frame->data}\n";

    $data = json_decode($frame->data);
    if (!$data || !isset($data->tipo)) {
        return;
    }

    // Solo reenviamos si es tipo de notificación válido
    if (in_array($data->tipo, [1000, 2000])) {
        $mensaje = json_encode([
            'tipo' => $data->tipo,
            'accion' => $data->accion ?? null
        ], JSON_UNESCAPED_UNICODE);

        foreach ($connections as $fd) {
            if ($server->isEstablished($fd)) {
                $server->push($fd, $mensaje);
            }
        }
    }
});

$server->on('close', function (swoole_websocket_server $server, $fd) use (&$connections) {
    echo "Conexión cerrada: {$fd}\n";
    unset($connections[$fd]);
});

echo "WebSocket de desarrollo escuchando en ws://localhost:" . WEBSOCKET_SERVER_PORT . "\n";
$server->start();