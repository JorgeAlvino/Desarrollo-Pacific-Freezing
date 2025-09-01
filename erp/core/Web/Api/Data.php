<?php
class Api_Data
{
    public function getTokenConsultaValidezCpe()
    {
        $apiRedis = new Api_Redis();
        $token = $apiRedis->get('APP_CONSULTA_VALIDEZ_CPE_TOKEN');

        if ($token !== false) {
            return $token;
        } else {
            $client = new GuzzleHttp\Client([
                'timeout'  => 60
            ]);

            try {
                $response = $client->request(
                    'POST',
                    'https://api-seguridad.sunat.gob.pe/v1/clientesextranet/' . APP_CONSULTA_VALIDEZ_CPE_CLIENT_ID . '/oauth2/token/',
                    [
                        'form_params' => [
                            'grant_type' => 'client_credentials',
                            'scope' => 'https://api.sunat.gob.pe/v1/contribuyente/contribuyentes',
                            'client_id' => APP_CONSULTA_VALIDEZ_CPE_CLIENT_ID,
                            'client_secret' => APP_CONSULTA_VALIDEZ_CPE_CLIENT_SECRET
                        ]
                    ]
                );
            } catch (Exception $e) {
                return false;
            }

            if ($response->getStatusCode() == 200) {
                $json = json_decode($response->getBody());

                $token = $json->access_token;
                $expire = ($json->expires_in - 30);

                Api_Redis::set('APP_CONSULTA_VALIDEZ_CPE_TOKEN', $token, $expire);
            }

            return $token;
        }
    }

    /* Agregado por Carlos Rivera */
    public function getToken()
    {
        $datos_post = http_build_query(
            array(
                'grant_type' => 'client_credentials',
                'scope' => 'https://api.sunat.gob.pe/v1/contribuyente/contribuyentes',
                'client_id' => APP_CONSULTA_VALIDEZ_CPE_CLIENT_ID,
                'client_secret' => APP_CONSULTA_VALIDEZ_CPE_CLIENT_SECRET
            )
        );

        $opciones = array(
            'http' => array(
                'method'  => 'POST',
                'header'  => 'Content-type: application/x-www-form-urlencoded',
                'content' => $datos_post
            )
        );

        $contexto = stream_context_create($opciones);

        $resultado = file_get_contents('https://api-seguridad.sunat.gob.pe/v1/clientesextranet/' . APP_CONSULTA_VALIDEZ_CPE_CLIENT_ID . '/oauth2/token/', false, $contexto);
        $json = str_replace('},]', "}]", $resultado);
        $data = json_decode($json);
        if ($data->access_token) {
            return $data->access_token;
        }
    }
}
