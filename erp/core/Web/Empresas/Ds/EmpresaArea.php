<?php

//Entidad de DB:Webapp Table:ws_empresa_area

class Empresas_Ds_EmpresaArea extends Fw_Ds_Ds
{
    private $tableName = TBL_EMPRESA_AREA;
    private $tableId = 'ema_id';
    private $tableEstado = 'ema_estado';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function Listado($datos){

        $listaCampos = [
            'ema_area' => '_ema.ema_area',
        ];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_ema' => $this->tableName], ['ema_cod_interno' => 'DISTINCT(_ema.ema_cod_interno)', 'ema_id', 'ema_area'])
            ->where('_ema.ema_estado = :estado', ['estado' => '1'], true)
            ->group('_ema.ema_cod_interno');
        
        return $this->paramsNuevo('_ema.ema_id asc', $sql , json_decode($datos['params']) , $listaCampos);

    }

    public function getLista()
    {
        $rsAreas = $this->getAll(/*array('emp_estado' => 1)*/);

        $rsFormated = array();

        if ($rsAreas !== FALSE) {
            foreach ($rsAreas as $item) {
                $rsFormated[] = array('id' => $item['ema_id'], 'nombre' => ucwords(mb_strtolower($item['ema_area'])));
            }
        }

        return $rsFormated;
    }
}
