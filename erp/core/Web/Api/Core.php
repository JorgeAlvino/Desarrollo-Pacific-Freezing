<?php

use WebSocket\Client;

class Api_Core
{
    public function sendNotificacion($tipo, $accion)
    {
        if ($tipo != '' && $accion != '') {
            $context = stream_context_create();
            stream_context_set_option($context, 'ssl', 'verify_peer', false);
            stream_context_set_option($context, 'ssl', 'verify_peer_name', false);

            //Desarrollo
            //$url = WS_URL_PORT . ':' . WEBSOCKET_SERVER_PORT . '/?' . WEBSOCKET_KEY_SERVER_MSG;

            //Producción
            $url = WS_URL_PORT . '/?' . WEBSOCKET_KEY_SERVER_MSG;

            try {
                $client = new Client(
                    $url,
                    [
                        'context' => $context,
                        'filter' => ['text', 'binary', 'ping'],
                        'return_obj' => true,
                        'timeout' => 10
                    ]
                );

                $data = ['tipo' => (int)$tipo, 'accion' => (int)$accion];

                $pack = json_encode($data);

                $client->send($pack);
            } catch (\Throwable $e) {
                //echo "ERROR: {$e->getMessage()} [{$e->getCode()}]\n";
            }
        }
    }
}
