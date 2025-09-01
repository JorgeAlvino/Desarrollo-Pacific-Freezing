<?php

//Entidad de DB:Webapp Table:ws_orden_pago

class Documentos_Ds_DcnDocumentoOrdenPagoTemporal extends Fw_Ds_Ds
{
    private $tableName = 'ws_orden_pago_temporal';

    function __construct()
    {
        $this->table = $this->tableName;
    }
}
