<?php

	class Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaProducto extends Fw_Ds_Ds
	{
		private $tableName = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRODUCTO;
		private $tableId = 'prod_prog_ord_prod_gui_prodc_id';
		private $tableEstado = 'prod_prog_ord_prod_gui_prodc__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'prod_prog_ord_prod_gui_prodc_id' => '_ppopgp.prod_prog_ord_prod_gui_prodc_id', //id
				'prod_prog_ord_prod_gui_prodc__edo_id' => '_ppopgp.prod_prog_ord_prod_gui_prodc__edo_id', // estado
				'prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id' => '_ppopgp.prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id', // programacion orden produccion guia
                'prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id' => '_ppopgp.prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id', // programacion orden produccion producto

				'prod_prog_ord_prod_gui__ven_prog_ord_prod_id' => '_ppopg.prod_prog_ord_prod_gui__ven_prog_ord_prod_id', // programacion orden produccion guia -> programacion orden produccion
				'prod_prog_ord_prod_gui__edo_id' => '_ppopg.prod_prog_ord_prod_gui__edo_id' // estado programacion orden produccion guia

			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'programacion_orden_produccion_guia' => $jsonJoin->programacion_orden_produccion_guia ?? false,
				'programacion_orden_produccion' => $jsonJoin->programacion_orden_produccion ?? false,
				'programacion_orden_produccion_producto' => $jsonJoin->programacion_orden_produccion_producto ?? false,
				'orden_produccion_producto' => $jsonJoin->orden_produccion_producto ?? false,
				'archivo_producto' => $jsonJoin->archivo_producto ?? false,
				'producto' => $jsonJoin->producto ?? false,
				'articulo' => $jsonJoin->articulo ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_ppopgp' => $this->tableName]);

			if($joins['programacion_orden_produccion_guia']){ $sql->joinLeft(['_ppopg' => TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA], '_ppopg.prod_prog_ord_prod_gui_id = _ppopgp.prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id'); }

			if($joins['programacion_orden_produccion']){ $sql->joinLeft(['_vpop' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION], '_vpop.ven_prog_ord_prod_id = _ppopg.prod_prog_ord_prod_gui__ven_prog_ord_prod_id'); }

			if($joins['programacion_orden_produccion_producto']){ $sql->joinLeft(['_vpopp' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION_PRODUCTO], '_vpopp.ven_prog_ord_prod_prodc_id = _ppopgp.prod_prog_ord_prog_gui_prodc__ven_prog_ord_prod_prodc_id', ['ven_prog_ord_prod_prodc_id','ven_prog_ord_prod_prodc_cantidad', 'ven_prog_ord_prod_prodc_bulto', 'ven_prog_ord_prod_prodc_divider']); }

			if($joins['orden_produccion_producto']){ $sql->joinLeft(['_vopp' => TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO], '_vopp.ven_ord_prod_prodc_id = _vpopp.ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id'); }

			if($joins['archivo_producto']){ $sql->joinLeft(['_vap' => TBL_VENTA_ARCHIVO_PRODUCTO], '_vap.ven_arc_prod_id = _vopp.ven_ord_prod_prodc__ven_arc_prod_id'); }

			if($joins['producto']){ $sql->joinLeft(['_vp' => TBL_VENTA_PRODUCTO], '_vp.ven_prod_id = _vpopp.ven_prog_ord_prod_prodc__ven_prod_id'); }

			if($joins['articulo']){ $sql->joinLeft(['_a' => TBL_ARTICULO], '_a.art_id = _vp.ven_prod__art_id'); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _ppopgp.prod_prog_ord_prod_gui_prodc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_ppopgp.prod_prog_ord_prod_gui_prodc_id = :id', ['id' =>  $datos['id']], true) : '';

			return $this->paramsNuevo('_ppopgp.prod_prog_ord_prod_gui_prodc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
