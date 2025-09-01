<?php

//Entidad de DB:Webapp Table:ws_unidad_medida

class Articulos_Ds_UnidadMedida extends Fw_Ds_Ds
{
    private $tableName = TBL_UNIDAD_MEDIDA;

    function __construct()
    {
        $this->table = $this->tableName;
    }
}
