<?php

	class Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMainProducto extends Fw_Ds_Ds
	{
		private $tableName = TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_MAIN_PRODUCTO;
		private $tableId = 'exp_prog_ord_prod_m_prodc_id';
		private $tableEstado = 'exp_prog_ord_prod_m_prodc__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'exp_prog_ord_prod_m_prodc_id' => '_epopmp.exp_prog_ord_prod_m_prodc_id', // id
				'exp_prog_ord_prod_m_prodc__edo_id' => '_epopmp.exp_prog_ord_prod_m_prodc__edo_id', // estado
				'exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id' => '_epopmp.exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id', // programacion orden produccion main
                'exp_prog_ord_prod_m_prodc__ven_prog_ord_prod_prodc_id' => '_epopmp.exp_prog_ord_prod_m_prodc__ven_prog_ord_prod_prodc_id', // programacion orden produccion main producto

				'ven_prog_ord_prod_prodc__edo_id' => '_vpopp.ven_prog_ord_prod_prodc__edo_id', // programacion orden produccion producto estado
				'ven_prog_ord_prod_prodc__ven_prog_ord_prod_id' => '_vpopp.ven_prog_ord_prod_prodc__ven_prog_ord_prod_id' // programacion orden produccion producto -> programacion orden produccion
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'programacion_orden_produccion_main' => $jsonJoin->programacion_orden_produccion_main ?? false,
				'programacion_orden_produccion_producto' => $jsonJoin->programacion_orden_produccion_producto ?? false,
				'orden_produccion_producto' => $jsonJoin->orden_produccion_producto ?? false,
				'archivo_producto' => $jsonJoin->archivo_producto ?? false,
				'producto' => $jsonJoin->producto ?? false,
				'articulo' => $jsonJoin->articulo ?? false,
				'programacion_orden_produccion_guia_producto' => $jsonJoin->programacion_orden_produccion_guia_producto ?? false,
				'programacion_orden_produccion_guia' => $jsonJoin->programacion_orden_produccion_guia ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_epopmp' => $this->tableName]);

			if($joins['programacion_orden_produccion_main']){ $sql->joinLeft(['_epopm' => TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_MAIN], '_epopm.exp_prog_ord_prod_m_id = _epopmp.exp_prog_ord_prod_m_prodc__exp_prog_ord_prod_m_id'); }

			if($joins['programacion_orden_produccion_producto']){ $sql->joinLeft(['_vpopp' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION_PRODUCTO], '_vpopp.ven_prog_ord_prod_prodc_id = _epopmp.exp_prog_ord_prod_m_prodc__ven_prog_ord_prod_prodc_id'); }

			if($joins['orden_produccion_producto']){ $sql->joinLeft(['_vopp' => TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO], '_vopp.ven_ord_prod_prodc_id = _vpopp.ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id'); }

			if($joins['archivo_producto']){ $sql->joinLeft(['_vap' => TBL_VENTA_ARCHIVO_PRODUCTO], '_vap.ven_arc_prod_id = _vopp.ven_ord_prod_prodc__ven_arc_prod_id'); }

			if($joins['producto']){ $sql->joinLeft(['_vp' => TBL_VENTA_PRODUCTO], '_vp.ven_prod_id = _vpopp.ven_prog_ord_prod_prodc__ven_prod_id'); }

			if($joins['articulo']){ $sql->joinLeft(['_a' => TBL_ARTICULO], '_a.art_id = _vp.ven_prod__art_id'); }

			if($joins['programacion_orden_produccion_guia_producto']){ $sql->joinLeft(['_ppopgp' => TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO], '_ppopgp.prod_prog_ord_prod_gui_prodc_id = _epopmp.exp_prog_ord_prod_m_prodc__prod_prog_ord_prod_gui_prodc_id'); }

			if($joins['programacion_orden_produccion_guia']){ $sql->joinLeft(['_ppopg' => TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA], '_ppopg.prod_prog_ord_prod_gui_id = _ppopgp.prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id'); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _epopmp.exp_prog_ord_prod_m_prodc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			return $this->paramsNuevo('_epopmp.exp_prog_ord_prod_m_prodc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

	}