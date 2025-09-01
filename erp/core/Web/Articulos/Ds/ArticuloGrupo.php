<?php

//Entidad de DB:Webapp Table:ws_articulo_grupo

class Articulos_Ds_ArticuloGrupo extends Fw_Ds_Ds
{
    private $tableName = TBL_ARTICULO_GRUPO;

    function __construct()
    {
        $this->table = $this->tableName;
    }
}
