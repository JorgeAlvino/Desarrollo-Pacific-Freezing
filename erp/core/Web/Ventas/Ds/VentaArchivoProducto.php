<?php

	class Ventas_Ds_VentaArchivoProducto extends Fw_Ds_Ds
	{
		protected $tableName = TBL_VENTA_ARCHIVO_PRODUCTO;
        protected $tableId = 'ven_arc_prod_id';
        protected $tableEstado = 'ven_arc_prod__edo_id';

		protected $alias = '_vap';
		protected $columnasFiltro = ['ven_arc_prod_id', 'ven_arc_prod__edo_id', 'ven_arc_prod__ven_arc_id', 'ven_arc_prod__ven_prod_id'];
		protected $columnasSelect = ['ven_arc_prod_id', 'ven_arc_prod_titulo', 'ven_arc_prod_nombre', 'ven_arc_prod_precio', 'ven_arc_prod_cantidad'];

        public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){
			
			$listaCampos = [
				'ven_arc_prod_id' => '_vap.ven_arc_prod_id',
				'ven_arc_prod__edo_id' => '_vap.ven_arc_prod__edo_id',
				'ven_arc_prod__ven_arc_id' => '_vap.ven_arc_prod__ven_arc_id',
				//'ven_prod_titulo' => 'concat_ws(" ", _vap.ven_arc_prod_titulo, _vp.ven_prod_titulo, _art.art_codigo)',
				'ven_prod_titulo_op' => 'concat_ws(" ", _vp.ven_prod_titulo_op, _art.art_codigo)',
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'archivo' => $jsonJoin->archivo ?? false,
				'orden_produccion' => $jsonJoin->orden_produccion ?? false,
				'producto' => $jsonJoin->producto ?? false,
				'articulo' => $jsonJoin->articulo ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vap' => $this->tableName]);

			if($joins['archivo']){ $sql->joinLeft(['_va' => TBL_VENTA_ARCHIVO], '_va.ven_arc_id = _vap.ven_arc_prod__ven_arc_id'); }

			if($joins['orden_produccion']){ $sql->joinLeft(['_vop' => TBL_VENTA_ORDEN_PRODUCCION], '_vop.ven_ord_prod__ven_arc_id = _va.ven_arc_id AND _vop.ven_ord_prod__edo_id != '.ESTADO_ELIMINADO, ['ven_ord_prod_id', 'ven_ord_prod__edo_id']); }

			if($joins['producto']){ $sql->joinLeft(['_vp' => TBL_VENTA_PRODUCTO], '_vp.ven_prod_id = _vap.ven_arc_prod__ven_prod_id'); }

			if($joins['articulo']){ $sql->joinLeft(['_art' => TBL_ARTICULO], '_art.art_id = _vp.ven_prod__art_id', ['art_id', 'art_codigo']); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vap.ven_arc_prod__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }
			
			//($datos['archivo']) ? $sql->where('_vap.ven_arc_prod__ven_arc_id = :archivo', ['archivo' =>  $datos['archivo']], true) : '';
			($datos['id']) ? $sql->where('_vap.ven_arc_prod_id = :id', ['id' =>  $datos['id']], true) : '';
			
			return $this->paramsNuevo('_vap.ven_arc_prod_orden asc, _vap.ven_arc_prod_id asc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}