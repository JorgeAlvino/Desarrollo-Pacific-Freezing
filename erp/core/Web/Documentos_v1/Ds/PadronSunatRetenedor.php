<?php

class Documentos_Ds_PadronSunatRetenedor extends Fw_Ds_Ds
{
    private $tableName = TBL_PADRON_SUNAT_RETENEDOR;
    
    function __construct()
    {
        $this->table = $this->tableName;
    }
    
    public function getListado($params = ''){
        
        $listaCampos = [
            'pad_sunt_ret_id' => '_ret.pad_sunt_ret_id',
            'pad_sunt_ret_ruc' => '_ret.pad_sunt_ret_ruc',
            'pad_sunt_ret_nombre' => '_ret.pad_sunt_ret_nombre',
            'pad_sunt_ret_fecha_inicio' => "DATE_FORMAT( CONVERT_TZ(_ret.pad_sunt_ret_fecha_inicio, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
            'pad_sunt_ret_resolucion' => '_ret.pad_sunt_ret_resolucion',
            'pad_sunt_ret_estado' => '_ret.pad_sunt_ret_estado'
        ];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
        ->from(['_ret' => $this->tableName])
        ->where('pad_sunt_ret_estado = :estado', ['estado' => 'Activo'], true);
        
        return $this->params('_ret.pad_sunt_ret_fecha_updated_ DESC', $sql , $params, $listaCampos);
        
    }
    
}