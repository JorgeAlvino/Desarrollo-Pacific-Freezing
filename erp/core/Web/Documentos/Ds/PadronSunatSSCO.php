<?php

class Documentos_Ds_PadronSunatSSCO extends Fw_Ds_Ds
{
    private $tableName = TBL_PADRON_SUNAT_SSCO_RESOLUCIONES;
    private $tableId = 'pad_sunt_ssco_id';
    private $tableEstado = 'pad_sunt_ssco__edo_id';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }
    
    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function Listado($datos){

        $listaCampos = [
            'pad_sunt_ssco_id' => '_ssco.pad_sunt_ssco_id',
            'pad_sunt_ssco_ruc' => '_ssco.pad_sunt_ssco_ruc',
            'pad_sunt_ssco_razon_social' => '_ssco.pad_sunt_ssco_razon_social',
            'pad_sunt_ssco_domicilio_fiscal' => '_ssco.pad_sunt_ssco_domicilio_fiscal',
            'pad_sunt_ssco_resolucion_SSCO' => '_ssco.pad_sunt_ssco_resolucion_SSCO',
            'pad_sunt_ssco_fecha_emision' => "DATE_FORMAT( CONVERT_TZ(_ssco.pad_sunt_ssco_fecha_emision, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
            'pad_sunt_ssco_fecha_firme' => "DATE_FORMAT( CONVERT_TZ(_ssco.pad_sunt_ssco_fecha_firme, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
            'pad_sunt_ssco_identidad_representante' => '_ssco.pad_sunt_ssco_identidad_representante',
            'pad_sunt_ssco_nombres_representante' => '_ssco.pad_sunt_ssco_nombres_representante',
            'pad_sunt_ssco_fecha_publicacion' => "DATE_FORMAT( CONVERT_TZ(_ssco.pad_sunt_ssco_fecha_publicacion, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
        ];

        $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

		$joins = [

		];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_ssco' => $this->tableName]);
        
        return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);

    }
    
}