<?php

class Documentos_Ds_PadronSunatContribuyente extends Fw_Ds_Ds
{
    private $tableName = TBL_PADRON_SUNAT_CONTRIBUYENTE;
    private $tableId = 'pad_sunt_cont_id';
    private $tableEstado = 'pad_sunt_cont_estado';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }
    
    function __construct()
    {
        $this->table = $this->tableName;
        
    }

    public function Listado($datos){

        $listaCampos = [
            'pad_sunt_cont_id' => '_cont.pad_sunt_cont_id',
            'pad_sunt_cont_ruc' => '_cont.pad_sunt_cont_ruc',
            'pad_sunt_cont_nombre' => '_cont.pad_sunt_cont_nombre',
            'pad_sunt_cont_fecha_inicio' => "DATE_FORMAT( CONVERT_TZ(_cont.pad_sunt_cont_fecha_inicio, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
            'pad_sunt_cont_resolucion' => '_cont.pad_sunt_cont_resolucion',
            'pad_sunt_cont_estado' => '_cont.pad_sunt_cont_estado'

        ];

        $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

		$joins = [

		];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_cont' => $this->tableName]);
        
        return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);

    }
    
}