<?php

class Documentos_Ds_PadronSunatPercepcionVentaInterna extends Fw_Ds_Ds
{
    private $tableName = TBL_PADRON_SUNAT_PERCEPCION_VENTA_INTERNA;
    private $tableId = 'pad_sunt_pvi_id';
    private $tableEstado = 'pad_sunt_pvi_estado';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }
    
    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function Listado($datos){

        $listaCampos = [
            'pad_sunt_pvi_id' => '_pvi.pad_sunt_pvi_id',
            'pad_sunt_pvi_ruc' => '_pvi.pad_sunt_pvi_ruc',
            'pad_sunt_pvi_nombre' => '_pvi.pad_sunt_pvi_nombre',
            'pad_sunt_pvi_fecha_inicio' => "DATE_FORMAT( CONVERT_TZ(_pvi.pad_sunt_pvi_fecha_inicio, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
            'pad_sunt_pvi_resolucion' => '_pvi.pad_sunt_pvi_resolucion',
            'pad_sunt_pvi_estado' => '_pvi.pad_sunt_pvi_estado'
        ];

        $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

		$joins = [

		];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_pvi' => $this->tableName]);
        
        return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);

    }
    
}