<?php

//Entidad de DB:Webapp Table:ws_articulo_tipo

class Articulos_Ds_ArticuloTipo extends Fw_Ds_Ds
{
    private $tableName = TBL_ARTICULO_TIPO;

    function __construct()
    {
        $this->table = $this->tableName;
    }
}
