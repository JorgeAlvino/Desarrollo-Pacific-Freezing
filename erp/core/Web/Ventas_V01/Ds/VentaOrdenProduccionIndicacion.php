<?php

class Ventas_Ds_VentaOrdenProduccionIndicacion extends Fw_Ds_Ds
{
    private $tableName = TBL_VENTA_ORDEN_PRODUCCION_INDICACION;
    private $tableId = 'ven_ord_prod_ind_id';
    private $tableEstado = 'ven_ord_prod_ind_estado';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }

    function __construct()
    {
        $this->table = $this->tableName;
    }
    
    public function Listado($datos, $q){
        
        $listaCampos = [];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_vopi' => $this->tableName])
            ->joinLeft(['_ind' => TBL_VENTA_INDICACION], '_vopi.ven_ord_prod_ind__ven_ind_id = _ind.ven_ind_id')
            ->where('_vopi.ven_ord_prod_ind_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

        ($datos['ordenProduccion']) ? $sql->where('_vopi.ven_ord_prod_ind__ven_ord_prod_id = :ordenProduccion', ['ordenProduccion' => $datos['ordenProduccion']], true) : '';
        ($datos['id']) ? $sql->where('_vopi.ven_ord_prod_ind_id = :id', ['id' => $datos['id']], true) : '';

        if($q){

            $sql->where('_vopi.ven_ord_prod_ind_descripcion "%'. $q .'%"', [], false);
        }
        
        return $this->params('_vopi.ven_ord_prod_ind_orden asc, _vopi.ven_ord_prod_ind_id asc', $sql , json_decode($datos['params']) , $listaCampos);
    }
}