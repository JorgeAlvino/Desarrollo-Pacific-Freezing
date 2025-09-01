<?php

class Documentos_Ds_PadronSunatPercepcion extends Fw_Ds_Ds
{
    private $tableName = TBL_PADRON_SUNAT_PERCEPCION;
    
    function __construct()
    {
        $this->table = $this->tableName;
    }
    
    public function getListado($params = ''){
        
        $listaCampos = [
            'pad_sunt_per_id' => '_ret.pad_sunt_per_id',
            'pad_sunt_per_ruc' => '_ret.pad_sunt_per_ruc',
            'pad_sunt_per_nombre' => '_ret.pad_sunt_per_nombre',
            'pad_sunt_per_fecha_inicio' => "DATE_FORMAT( CONVERT_TZ(_per.pad_sunt_per_fecha_inicio, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
            'pad_sunt_per_resolucion' => '_ret.pad_sunt_per_resolucion',
            'pad_sunt_per_estado' => '_ret.pad_sunt_per_estado'
        ];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
        ->from(['_per' => $this->tableName])
        ->where('pad_sunt_per_estado = :estado', ['estado' => 'Activo'], true);
        
        return $this->params('_per.pad_sunt_per_fecha_updated_ DESC', $sql , $params, $listaCampos);
        
    }
    
}