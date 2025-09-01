<?php

class Documentos_Ds_PadronSunatContribuyente extends Fw_Ds_Ds
{
    private $tableName = TBL_PADRON_SUNAT_CONTRIBUYENTE;
    
    function __construct()
    {
        $this->table = $this->tableName;
        
    }
    
    public function getListado($params = ''){
        
        $listaCampos = [
            'pad_sunt_cont_id' => '_cont.pad_sunt_cont_id',
            'pad_sunt_cont_ruc' => '_cont.pad_sunt_cont_ruc',
            'pad_sunt_cont_nombre' => '_cont.pad_sunt_cont_nombre',
            'pad_sunt_cont_fecha_inicio' => "DATE_FORMAT( CONVERT_TZ(_cont.pad_sunt_cont_fecha_inicio, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
            'pad_sunt_cont_resolucion' => '_cont.pad_sunt_cont_resolucion',
            'pad_sunt_cont_estado' => '_cont.pad_sunt_cont_estado'
        ];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
        ->from(['_cont' => $this->tableName])
        ->where('pad_sunt_cont_estado = :estado', ['estado' => 'Activo'], true);
        
        return $this->params('_cont.pad_sunt_cont_fecha_updated_ DESC', $sql , $params, $listaCampos);
        
    }
    
}