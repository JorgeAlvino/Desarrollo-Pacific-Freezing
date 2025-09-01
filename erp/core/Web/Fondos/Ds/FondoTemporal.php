<?php

// Entidad de DB:Webapp Table: ws_fondo_temporal

class Fondos_Ds_FondoTemporal extends Fw_Ds_Ds
{
    private $tableName = TBL_FONDO_TEMPORAL;

    function __construct()
    {
        $this->table = $this->tableName;
    }
    
}
