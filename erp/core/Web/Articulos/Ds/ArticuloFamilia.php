<?php

//Entidad de DB:Webapp Table:ws_articulo_familia

class Articulos_Ds_ArticuloFamilia extends Fw_Ds_Ds
{
    private $tableName = TBL_ARTICULO_FAMILIA;

    function __construct()
    {
        $this->table = $this->tableName;
    }
}
