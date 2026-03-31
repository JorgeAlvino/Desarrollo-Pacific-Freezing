<?php

class Ventas_Ds_VentaOrdenProduccionComentario extends Fw_Ds_Ds
{
    private $tableName = TBL_VENTA_ORDEN_PRODUCCION_COMENTARIO;
    private $tableId = 'ven_ord_prod_com_id';
    private $tableEstado = 'ven_ord_prod_com__edo_id';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }

    function __construct()
    {
        $this->table = $this->tableName;
    }
    
    public function Listado($datos){
        
        $listaCampos = [
            'ven_ord_prod_com_id' => '_vopc.ven_ord_prod_com_id',
            'ven_ord_prod_com__edo_id' => '_vopc.ven_ord_prod_com__edo_id',
            'ven_ord_prod_com__ven_ord_prod_id' => '_vopc.ven_ord_prod_com__ven_ord_prod_id'

        ];

        $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

        $joins = [
            'comentario' => $jsonJoin->comentario ?? false,
            'orden_produccion' => $jsonJoin->orden_produccion ?? false,
            'estado' => $jsonJoin->estado ?? true
        ];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_vopc' => $this->tableName]);

        if($joins['orden_produccion']){ $sql->joinLeft(['_vop' => TBL_VENTA_ORDEN_PRODUCCION], '_vop.ven_ord_prod_id = _vopc.ven_ord_prod_com__ven_ord_prod_id'); }

        if($joins['comentario']){ $sql->joinLeft(['_com' => TBL_VENTA_COMENTARIO], '_com.ven_com_id = _vopc.ven_ord_prod_com__ven_com_id'); }

        if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vopc.ven_ord_prod_com__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

        //($datos['ordenProduccion']) ? $sql->where('_vopc.ven_ord_prod_com__ven_ord_prod_id = :ordenProduccion', ['ordenProduccion' => $datos['ordenProduccion']], true) : '';
        ($datos['id']) ? $sql->where('_vopc.ven_ord_prod_com_id = :id', ['id' => $datos['id']], true) : '';
        
        return $this->paramsNuevo('_vopc.ven_ord_prod_com_orden asc, _vopc.ven_ord_prod_com_id asc', $sql , json_decode($datos['params']) , $listaCampos);
    }

    public function ListadoNuevo($datos){
        
        $listaCampos = [
            'ven_ord_prod_com_id' => '_vopc.ven_ord_prod_com_id',
            'ven_ord_prod_com__edo_id' => '_vopc.ven_ord_prod_com__edo_id',
            'ven_ord_prod_com__ven_ord_prod_id' => '_vopc.ven_ord_prod_com__ven_ord_prod_id'

        ];

        $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

        $joins = [
            'comentario' => $jsonJoin->comentario ?? false,
            'orden_produccion' => $jsonJoin->orden_produccion ?? false,
            'estado' => $jsonJoin->estado ?? true
        ];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()->from(['_vopc' => $this->tableName]);
        
        return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);
    }

}