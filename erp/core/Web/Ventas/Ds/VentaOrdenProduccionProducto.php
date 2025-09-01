<?php

	class Ventas_Ds_VentaOrdenProduccionProducto extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO;
		private $tableId = 'ven_ord_prod_prodc_id';
        private $tableEstado = 'ven_ord_prod_prodc__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){
			
			$listaCampos = [
				'ven_ord_prod_prodc_id' => '_vopp.ven_ord_prod_prodc_id',
				'ven_prog_ord_prod_prodc_id' => '_vopp.ven_ord_prod_prodc_id',
				'ven_ord_prod_prodc__edo_id' => '_vopp.ven_ord_prod_prodc__edo_id',
				'ven_ord_prod_prodc__ven_ord_prod_id' => '_vopp.ven_ord_prod_prodc__ven_ord_prod_id',
				
				'ven_arc_prod_nombre' => '_vap.ven_arc_prod_nombre',
				'ven_arc_prod_titulo' => '_vap.ven_arc_prod_titulo',
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'orden_produccion' => $jsonJoin->orden_produccion ?? false,
				'archivo_producto' => $jsonJoin->archivo_producto ?? false,
				'producto' => $jsonJoin->producto ?? false,
				'articulo' => $jsonJoin->articulo ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vopp' => $this->tableName]);

			if($joins['orden_produccion']){ $sql->joinLeft(['_vop' => TBL_VENTA_ORDEN_PRODUCCION], '_vop.ven_ord_prod_id = _vopp.ven_ord_prod_prodc__ven_ord_prod_id'); }

			if($joins['archivo_producto']){ $sql->joinLeft(['_vap' => TBL_VENTA_ARCHIVO_PRODUCTO], '_vap.ven_arc_prod_id = _vopp.ven_ord_prod_prodc__ven_arc_prod_id'); }

			if($joins['producto']){ $sql->joinLeft(['_vp' => TBL_VENTA_PRODUCTO], '_vp.ven_prod_id = _vap.ven_arc_prod__ven_prod_id'); }

			if($joins['articulo']){ $sql->joinLeft(['_art' => TBL_ARTICULO], '_art.art_id = _vp.ven_prod__art_id', ['art_id', 'art_codigo', 'art_nombre']); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vopp.ven_ord_prod_prodc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }
			
			($datos['ordenProduccion']) ? $sql->where('_vopp.ven_ord_prod_prodc__ven_ord_prod_id = :ordenProduccion', ['ordenProduccion' => $datos['ordenProduccion']], true) : '';
			($datos['id']) ? $sql->where('_vopp.ven_ord_prod_prodc_id = :id', ['id' => $datos['id']], true) : '';

			($datos['ordenesProducciones']) ? $sql->where('_vopp.ven_ord_prod_prodc__ven_ord_prod_id in ('.$datos['ordenesProducciones'].')', [], false) : '';
			
			return $this->paramsNuevo('_vopp.ven_ord_prod_prodc_orden asc, _vopp.ven_ord_prod_prodc_id asc ', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}