<?php

//Entidad de DB:Webapp Table:ws_dcn_complemento

class Documentos_Ds_DcnComplemento extends Fw_Ds_Ds
{
    private $tableName = 'ws_dcn_complemento';

    function __construct()
    {
        $this->table = $this->tableName;
    }
}
