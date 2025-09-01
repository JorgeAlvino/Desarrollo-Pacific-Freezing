<?php

	class Produccion_Ds_ProduccionProgramacionOrdenProduccionVersion extends Fw_Ds_Ds
	{
		private $tableName = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_VERSION;
		private $tableId = 'prod_prog_ord_prodc_v_id';
		private $tableEstado = 'prod_prog_ord_prodc_v__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'prod_prog_ord_prodc_v_id' => '_ppopv.prod_prog_ord_prodc_v_id',
				'prod_prog_ord_prodc_v__ven_prog_ord_prodc_id' => '_ppopv.prod_prog_ord_prodc_v__ven_prog_ord_prodc_id',
				'prod_prog_ord_prodc_v__edo_id' => '_ppopv.prod_prog_ord_prodc_v__edo_id'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'programacion' => $jsonJoin->programacion ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_ppopv' => $this->tableName]);

			//if($joins['programacion']){ $sql->joinLeft(['_vp' => TBL_VENTA_PROGRAMACION], '_vp.ven_prog_id = _ppopv.prod_prog_ord_prodc_v__ven_prog_ord_prodc_id'); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _ppopv.prod_prog_ord_prodc_v__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			//($datos['id']) ? $sql->where('_ppopv.prod_prog_ord_prodc_v_id = :id', ['id' => $datos['id']], true) : '';
			//($datos['programacionOrdenProdu']) ? $sql->where('_ppopv.prod_prog_v__ven_prog_id = :programacion', ['programacion' => $datos['programacion']], true) : '';

			return $this->paramsNuevo('_ppopv.prod_prog_ord_prodc_v_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
