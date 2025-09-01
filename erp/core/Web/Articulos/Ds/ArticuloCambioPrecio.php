<?php

//Entidad de DB:Webapp Table:ws_articulo_categoria

class Articulos_Ds_ArticuloCambioPrecio extends Fw_Ds_Ds
{
    private $tableName = TBL_ARTICULO_CAMBIO_PRECIO;

    function __construct()
    {
        $this->table = $this->tableName;
    }
}
