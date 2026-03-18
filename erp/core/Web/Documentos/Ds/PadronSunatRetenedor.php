<?php

class Documentos_Ds_PadronSunatRetenedor extends Fw_Ds_Ds
{
    private $tableName = TBL_PADRON_SUNAT_RETENEDOR;
    private $tableId = 'pad_sunt_ret_id';
    private $tableEstado = 'pad_sunt_ret_estado';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }
    
    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function Listado($datos){

        $listaCampos = [
            'pad_sunt_ret_id' => '_ret.pad_sunt_ret_id',
            'pad_sunt_ret_ruc' => '_ret.pad_sunt_ret_ruc',
            'pad_sunt_ret_nombre' => '_ret.pad_sunt_ret_nombre',
            'pad_sunt_ret_fecha_inicio' => "DATE_FORMAT( CONVERT_TZ(_ret.pad_sunt_ret_fecha_inicio, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
            'pad_sunt_ret_resolucion' => '_ret.pad_sunt_ret_resolucion',
            'pad_sunt_ret_estado' => '_ret.pad_sunt_ret_estado'
        ];

        $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

		$joins = [

		];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_ret' => $this->tableName]);
        
        return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);

    }
    
}