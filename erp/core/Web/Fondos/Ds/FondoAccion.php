<?php

class Fondos_Ds_FondoAccion extends Fw_Ds_Ds
{
    private $tableName = TBL_FONDO_ACCION;

    function __construct()
    {
        $this->table = $this->tableName;
    }
}
