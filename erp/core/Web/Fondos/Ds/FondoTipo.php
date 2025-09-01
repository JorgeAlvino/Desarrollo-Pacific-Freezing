<?php

class Fondos_Ds_FondoTipo extends Fw_Ds_Ds
{
    private $tableName = TBL_FONDO_TIPO;

    function __construct()
    {
        $this->table = $this->tableName;
    }
}
