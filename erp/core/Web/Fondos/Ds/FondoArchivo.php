<?php

//Entidad de DB:Webapp Table: ws_fondo_archivo

class Fondos_Ds_FondoArchivo extends Fw_Ds_Ds
{
    private $tableName = TBL_FONDO_ARCHIVO;

    function __construct()
    {
        $this->table = $this->tableName;
    }
}
