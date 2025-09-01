<?php

class Api_Ruc
{
    public function get($ruc, $mongoClient = null)
    {
        if (is_null($mongoClient)) {
            //Desarrollo
            //$database = (new MongoDB\Client('mongodb://' . SUNAT_MONGODB_SERVER_HOST))->sunat;

            //Producción
            $database = (new MongoDB\Client)->sunat;
        } else {
            $database = $mongoClient;
        }

        $collection = $database->bruc;

        $ruc = $collection->findOne(['ruc' => $ruc]);

        if ($ruc) {
            if ($ruc->ubigeo != '') {
                $ubigeo = $database->ubigeo->findOne(['ubigeo' => $ruc->ubigeo]);

                if ($ubigeo) {
                    $ruc->ubi_departamento = mb_strtoupper($ubigeo->departamento);
                    $ruc->ubi_provincia = mb_strtoupper($ubigeo->provincia);
                    $ruc->ubi_distrito = mb_strtoupper($ubigeo->distrito);
                }


                if ($ruc->tipo_via != '-' and $ruc->tipo_via != '----') {
                    $direccion .= $ruc->tipo_via . ' ';
                }

                if ($ruc->nombre_via != '-') {
                    $direccion .= $ruc->nombre_via . ' ';
                }

                if ($ruc->kilometro != '-') {
                    $direccion .= 'KM. ' . $ruc->kilometro . ' ';
                }

                if ($ruc->numero != '-') {
                    $direccion .= 'NRO. ' . $ruc->numero . ' ';
                }

                if ($ruc->interior != '-') {
                    $direccion .= 'INT. ' . $ruc->interior . ' ';
                }

                if ($ruc->departamento != '-') {
                    $direccion .= 'DPTO. ' . $ruc->departamento . ' ';
                }

                if ($ruc->manzana != '-') {
                    $direccion .= 'MZA. ' . $ruc->manzana . ' ';
                }

                if ($ruc->lote != '-') {
                    $direccion .= 'LOTE. ' . $ruc->lote . ' ';
                }

                if ($ruc->zona != '-') {
                    $direccion .= $ruc->zona . ' ';
                }


                if ($ruc->tipo_zona != '-') {
                    $direccion .= $ruc->tipo_zona . ' ';
                }

                $ruc->direccion = trim($direccion) . ' ' . $ruc->ubi_departamento . ' - ' .
                    $ruc->ubi_provincia . ' - ' .
                    $ruc->ubi_distrito;

                return $ruc;
            }
        }
    }
}
