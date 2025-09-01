<?php

//Entidad de DB:Webapp Table:ws_articulo_linea

class Articulos_Ds_ArticuloLinea extends Fw_Ds_Ds
{
    private $tableName = TBL_ARTICULO_LINEA;

    function __construct()
    {
        $this->table = $this->tableName;
    }
}
