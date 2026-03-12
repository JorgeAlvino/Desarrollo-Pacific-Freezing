<?php

	class Produccion_Ds_ProduccionProgramacionOrdenProduccionGuia extends Fw_Ds_Ds
	{
		private $tableName = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA;
		private $tableId = 'prod_prog_ord_prod_gui_id';
		private $tableEstado = 'prod_prog_ord_prod_gui__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'prod_prog_ord_prod_gui_id' => '_ppopg.prod_prog_ord_prod_gui_id', //id
				'prod_prog_ord_prod_gui_numero_xml' => '_ppopg.prod_prog_ord_prod_gui_numero_xml', // numero guia
				'prod_prog_ord_prod_gui_nombre_pdf' => '_ppopg.prod_prog_ord_prod_gui_nombre_pdf', // nombre archivo pdf
				'prod_prog_ord_prod_gui__edo_id' => '_ppopg.prod_prog_ord_prod_gui__edo_id', // estado
				'prod_prog_ord_prod_gui__ven_prog_ord_prod_id' => '_ppopg.prod_prog_ord_prod_gui__ven_prog_ord_prod_id' // programacion orden produccion
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'programacion_orden_produccion' => $jsonJoin->programacion_orden_produccion ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_ppopg' => $this->tableName]);

			if($joins['programacion_orden_produccion']){ $sql->joinLeft(['_vpop' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION], '_vpop.ven_prog_ord_prod_id = _ppopg.prod_prog_ord_prod_gui__ven_prog_ord_prod_id'); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _ppopg.prod_prog_ord_prod_gui__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_ppopg.prod_prog_ord_prod_gui_id = :id', ['id' =>  $datos['id']], true) : '';

			return $this->paramsNuevo('_ppopg.prod_prog_ord_prod_gui_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
