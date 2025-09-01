<?php

class Documentos_Ds_PadronSunatPercepcionVentaInterna extends Fw_Ds_Ds
{
    private $tableName = TBL_PADRON_SUNAT_PERCEPCION_VENTA_INTERNA;
    
    function __construct()
    {
        $this->table = $this->tableName;
    }
    
    public function getListado($params = ''){
        
        $listaCampos = [
            'pad_sunt_pvi_id' => '_pvi.pad_sunt_pvi_id',
            'pad_sunt_pvi_ruc' => '_pvi.pad_sunt_pvi_ruc',
            'pad_sunt_pvi_nombre' => '_pvi.pad_sunt_pvi_nombre',
            'pad_sunt_pvi_fecha_inicio' => "DATE_FORMAT( CONVERT_TZ(_pvi.pad_sunt_pvi_fecha_inicio, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
            'pad_sunt_pvi_resolucion' => '_pvi.pad_sunt_pvi_resolucion',
            'pad_sunt_pvi_estado' => '_pvi.pad_sunt_pvi_estado'
        ];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
        ->from(['_pvi' => $this->tableName])
        ->where('pad_sunt_pvi_estado = :estado', ['estado' => 'Activo'], true);
        
        return $this->params('_pvi.pad_sunt_pvi_fecha_updated DESC', $sql , $params, $listaCampos);
        
    }
    
}