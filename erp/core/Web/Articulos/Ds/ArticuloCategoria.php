<?php

//Entidad de DB:Webapp Table:ws_articulo_categoria

class Articulos_Ds_ArticuloCategoria extends Fw_Ds_Ds
{
    private $tableName = TBL_ARTICULO_CATEGORIA;

    function __construct()
    {
        $this->table = $this->tableName;
    }
}
