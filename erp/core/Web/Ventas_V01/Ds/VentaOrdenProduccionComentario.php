<?php

class Ventas_Ds_VentaOrdenProduccionComentario extends Fw_Ds_Ds
{
    private $tableName = TBL_VENTA_ORDEN_PRODUCCION_COMENTARIO;
    private $tableId = 'ven_ord_prod_com_id';
    private $tableEstado = 'ven_ord_prod_com_estado';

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
            ->from(['_vopc' => $this->tableName])
            ->joinLeft(['_com' => TBL_VENTA_COMENTARIO], '_vopc.ven_ord_prod_com__ven_com_id = _com.ven_com_id')
            ->where('_vopc.ven_ord_prod_com_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

        ($datos['ordenProduccion']) ? $sql->where('_vopc.ven_ord_prod_com__ven_ord_prod_id = :ordenProduccion', ['ordenProduccion' => $datos['ordenProduccion']], true) : '';
        ($datos['id']) ? $sql->where('_vopc.ven_ord_prod_com_id = :id', ['id' => $datos['id']], true) : '';

        if($q){

            $sql->where('_vopc.ven_ord_prod_com_descripcion "%'. $q .'%"', [], false);
        }
        
        return $this->params('_vopc.ven_ord_prod_com_orden asc, _vopc.ven_ord_prod_com_id asc', $sql , json_decode($datos['params']) , $listaCampos);
    }
}