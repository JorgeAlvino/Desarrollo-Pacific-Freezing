<?php
class Api_Cpe
{
    public function consultaValidezCpe($ruc, $tipoDoc, $serie, $correlativo, $fechaEmision, $importe)
    {
        if (strlen($ruc) != 11) {
            return false;
        }

        if (!in_array($tipoDoc, [SUNAT_COD_FACTURA, SUNAT_COD_BOLETA, SUNAT_COD_NOTA_CREDITO, SUNAT_COD_NOTA_DEBITO, SUNAT_COD_RECIBO_X_HONORARIO])) {
            return false;
        }

        if (strlen($serie) != 4) {
            return false;
        }
        /*if (strlen($correlativo) != 8) {
            return false;
        }*/

        $apiData = new Api_Data();
        //Original
        //$token = $apiData->getTokenConsultaValidezCpe();
        //Temporal hasta solucionar los errores de servidor
        $token = $apiData->getToken();

        $query = [
            'numRuc'        =>  $ruc,
            'codComp'       =>  $tipoDoc,
            'numeroSerie'   =>  $serie,
            'numero'        =>  $correlativo,
            'fechaEmision'  =>  $fechaEmision,
            'monto'         =>  $importe
        ];
        

        $client = new GuzzleHttp\Client([
            'timeout'  => 60
        ]);

        try {
            $response = $client->request(
                'POST',
                'https://api.sunat.gob.pe/v1/contribuyente/contribuyentes/' . RUC_EMP_20 . '/validarcomprobante',
                [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token
                    ],
                    'json' => $query
                ]
            );
        } catch (Exception $e) {
            return false;
        }
        
        

        if ($response->getStatusCode() == 200) {

            $json = json_decode($response->getBody());

            if ($json->success == true) {
                $statusCpe = [
                    '0' => 'NO EXISTE',
                    '1' => 'ACEPTADO',
                    '2' => 'ANULADO',
                    '3' => 'AUTORIZADO',
                    '4' => 'NO AUTORIZADO'
                ];

                $statusRuc = [
                    "00" => "ACTIVO",
                    "01" => "BAJA PROVISIONAL",
                    "02" => "BAJA PROV. POR OFICIO",
                    "03" => "SUSPENSION TEMPORAL",
                    "10" => "BAJA DEFINITIVA",
                    "11" => "BAJA DE OFICIO",
                    "22" => "INHABILITADO-VENT.UNICA"
                ];

                $statusDom = [
                    "00" => "HABIDO",
                    "09" => "PENDIENTE",
                    "11" => "POR VERIFICAR",
                    "12" => "NO HABIDO",
                    "20" => "NO HALLADO"
                ];

                $result = (object)[
                    'cpe' => $json->data->estadoCp,
                    'ruc' => $json->data->estadoRuc,
                    'dom' => $json->data->condDomiRuc,
                    'str' => (object)[
                        'cpe' => $statusCpe[$json->data->estadoCp],
                        'ruc' => $statusRuc[$json->data->estadoRuc],
                        'dom' => $statusDom[$json->data->condDomiRuc]
                    ]
                ];

                if ($statusRuc[$json->data->estadoRuc] == '') {
                    unset($result->ruc);
                    unset($result->str->ruc);
                }

                if ($statusDom[$json->data->condDomiRuc] == '') {
                    unset($result->dom);
                    unset($result->str->dom);
                }

                return $result;
            }
        }
        return false;
    }
}
