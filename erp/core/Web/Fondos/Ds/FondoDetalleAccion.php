<?php

class Fondos_Ds_FondoDetalleAccion extends Fw_Ds_Ds
{
    private $tableName = TBL_FONDO_DETALLE_ACCION;

    function __construct()
    {
        $this->table = $this->tableName;
    }
}
