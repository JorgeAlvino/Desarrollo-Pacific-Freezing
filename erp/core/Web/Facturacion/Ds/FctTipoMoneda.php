<?php

//Entidad de DB:Webapp Table:ws_fct_tipo_moneda

class Facturacion_Ds_FctTipoMoneda extends Fw_Ds_Ds
{
    private $tableName = TBL_FCT_TIPO_MONEDA;
    private $tableId = 'tim_id';
    private $tableEstado = 'tim_estado';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function Listado($datos){

        $params = json_decode($datos['params']);

        $listaCampos = [
            'tim_id' => '_tim.tim_id',
            'tim_codigo' => '_tim.tim_codigo',
            'tim_descripcion' => '_tim.tim_descripcion',
            'tim_simbolo' => '_tim.tim_simbolo',
            'tim_terminacion' => '_tim.tim_terminacion',
            'tim_estado' => '_tim.tim_estado',
        ];

        $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

        $joins = [];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_tim' => $this->tableName]);
        
        return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);

    }
}
