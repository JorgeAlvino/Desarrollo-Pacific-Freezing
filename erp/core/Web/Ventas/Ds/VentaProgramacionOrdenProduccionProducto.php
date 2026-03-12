<?php

	class Ventas_Ds_VentaProgramacionOrdenProduccionProducto extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION_PRODUCTO;
		private $tableId = 'ven_prog_ord_prod_prodc_id';
		private $tableEstado = 'ven_prog_ord_prod_prodc__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'ven_prog_ord_prod_prodc_id' => '_vpopp.ven_prog_ord_prod_prodc_id', // id
				'ven_prog_ord_prod_prodc__edo_id' => '_vpopp.ven_prog_ord_prod_prodc__edo_id', // estado
				'ven_prog_ord_prod_prodc__ven_prog_ord_prod_id' => '_vpopp.ven_prog_ord_prod_prodc__ven_prog_ord_prod_id', // programacion orden produccion
				'prod_prog_ord_prod_gui_prodc_id' => '_ppopgp.prod_prog_ord_prod_gui_prodc_id', // programacion orden produccion producto guia
				'prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id' => '_ppopgp.prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id', // programacion orden produccion producto aliado a la guia producto
				'prod_prog_ord_prod_gui_prodc__edo_id' => '_ppopgp.prod_prog_ord_prod_gui_prodc__edo_id', // estado programacion orden produccion producto guia
				'prod_prog_ord_prod_gui_id' => '_ppopg.prod_prog_ord_prod_gui_id', // id programacion orden produccion guia
				'prod_prog_ord_prod_gui__ven_prog_ord_prod_id' => '_ppopg.prod_prog_ord_prod_gui__ven_prog_ord_prod_id', // programacion orden produccion aliado a la guia

				'ven_arc_numero' => '_va.ven_arc_numero', // archivo

				'ven_ord_prod_prodc_titulo' => 'COALESCE(NULLIF(_vopp.ven_ord_prod_prodc_titulo, ""), NULLIF(_vap.ven_arc_prod_titulo, ""), _vp.ven_prod_titulo)',
				'art_codigo' => '_a.art_codigo',
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'programacion_orden_produccion' => $jsonJoin->programacion_orden_produccion ?? false,
				'programacion' => $jsonJoin->programacion ?? false,
				'programacion_orden_produccion_guia' => $jsonJoin->programacion_orden_produccion_guia ?? false,
				'programacion_orden_produccion_producto_guia' => $jsonJoin->programacion_orden_produccion_producto_guia ?? false,
				'orden_produccion' => $jsonJoin->orden_produccion ?? false,
				'orden_produccion_producto' => $jsonJoin->orden_produccion_producto ?? false,
				'archivo' => $jsonJoin->archivo ?? false,
				'archivo_producto' => $jsonJoin->archivo_producto ?? false,
				'producto' => $jsonJoin->producto ?? false,
				'articulo' => $jsonJoin->articulo ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->fromNuevo(['_vpopp' => $this->tableName], ['*', 'cantidad_disponible' => 'ven_prog_ord_prod_prodc_cantidad', 'HasEmployees' => true]);

			if($joins['programacion_orden_produccion']){ $sql->joinLeft(['_vpop' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION], '_vpop.ven_prog_ord_prod_id = _vpopp.ven_prog_ord_prod_prodc__ven_prog_ord_prod_id'); }

			if($joins['programacion']){ $sql->joinLeft(['_vpro' => TBL_VENTA_PROGRAMACION], '_vpro.ven_prog_id = _vpop.ven_prog_ord_prod__ven_prog_id'); }

			if($joins['programacion_orden_produccion_producto_guia']){ $sql->joinLeft(['_ppopgp' => TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO], '_ppopgp.prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id = _vpopp.ven_prog_ord_prod_prodc_id'); }

			if($joins['programacion_orden_produccion_guia']){ $sql->joinLeft(['_ppopg' => TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA], '_ppopg.prod_prog_ord_prod_gui_id = _ppopgp.prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id AND _ppopg.prod_prog_ord_prod_gui__ven_prog_ord_prod_id = _vpopp.ven_prog_ord_prod_prodc__ven_prog_ord_prod_id'); }

			if($joins['orden_produccion']){ $sql->joinLeft(['_vop' => TBL_VENTA_ORDEN_PRODUCCION], '_vop.ven_ord_prod_id = _vpop.ven_prog_ord_prod__ven_ord_prod_id'); }

			if($joins['archivo']){ $sql->joinLeft(['_va' => TBL_VENTA_ARCHIVO], '_va.ven_arc_id = _vop.ven_ord_prod__ven_arc_id'); }

			if($joins['orden_produccion_producto']){ $sql->joinLeft(['_vopp' => TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO], '_vopp.ven_ord_prod_prodc_id = _vpopp.ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id'); }

			if($joins['archivo_producto']){ $sql->joinLeft(['_vap' => TBL_VENTA_ARCHIVO_PRODUCTO], '_vap.ven_arc_prod_id = _vopp.ven_ord_prod_prodc__ven_arc_prod_id'); }

			if($joins['producto']){ $sql->joinLeft(['_vp' => TBL_VENTA_PRODUCTO], '_vp.ven_prod_id = _vpopp.ven_prog_ord_prod_prodc__ven_prod_id'); }

			if($joins['articulo']){ $sql->joinLeft(['_a' => TBL_ARTICULO], '_a.art_id = _vp.ven_prod__art_id'); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vpopp.ven_prog_ord_prod_prodc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }
		

			($datos['id']) ? $sql->where('_vpopp.ven_prog_ord_prod_prodc_id = :id', ['id' => $datos['id']], true) : '';
			($datos['programacion']) ? $sql->where('_vpop.ven_prog_ord_prod__ven_prog_id = :programacion', ['programacion' => $datos['programacion']], true) : '';
			($datos['programacionOrdenProduccion']) ? $sql->where('_vpopp.ven_prog_ord_prod_prodc__ven_prog_ord_prod_id = :programacionOrdenProduccion', ['programacionOrdenProduccion' => $datos['programacionOrdenProduccion']], true) : '';
			($datos['programacionOrdenProducciones']) ? $sql->where('_vpopp.ven_prog_ord_prod_prodc__ven_prog_ord_prod_id in ('.$datos['programacionOrdenProducciones'].')', [], false) : '';
			($datos['ordenProduccion']) ? $sql->where('_vpop.ven_prog_ord_prod__ven_ord_prod_id = :ordenProduccion', ['ordenProduccion' => $datos['ordenProduccion']], true) : '';
			($datos['ordenProducciones']) ? $sql->where('_vpop.ven_prog_ord_prod__ven_ord_prod_id in ('.$datos['ordenProducciones'].')', [], false) : '';
			($datos['excel']) ? $sql->where('_vpopp.ven_prog_ord_prod_prodc_excel = :excel', ['excel' => $datos['excel']], true) : '';

			return $this->paramsNuevo('_vpopp.ven_prog_ord_prod_prodc_id asc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
