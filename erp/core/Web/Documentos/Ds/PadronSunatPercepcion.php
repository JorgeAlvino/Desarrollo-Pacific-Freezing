<?php

class Documentos_Ds_PadronSunatPercepcion extends Fw_Ds_Ds
{
    private $tableName = TBL_PADRON_SUNAT_PERCEPCION;
    private $tableId = 'pad_sunt_per_id';
    private $tableEstado = 'pad_sunt_per_estado';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }
    
    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function Listado($datos){

        $listaCampos = [
            'pad_sunt_per_id' => '_ret.pad_sunt_per_id',
            'pad_sunt_per_ruc' => '_ret.pad_sunt_per_ruc',
            'pad_sunt_per_nombre' => '_ret.pad_sunt_per_nombre',
            'pad_sunt_per_fecha_inicio' => "DATE_FORMAT( CONVERT_TZ(_per.pad_sunt_per_fecha_inicio, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
            'pad_sunt_per_resolucion' => '_ret.pad_sunt_per_resolucion',
            'pad_sunt_per_estado' => '_ret.pad_sunt_per_estado'
        ];

        $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

		$joins = [

		];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_per' => $this->tableName]);
        
        return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);

    }
    
}