<?php

	class Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionVersion extends Fw_Ds_Ds
	{
		private $tableName = TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_VERSION;
		private $tableId = 'exp_prog_ord_prod_v_id';
		private $tableEstado = 'exp_prog_ord_prod_v__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_epopv' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _epopv.exp_prog_ord_prod_v__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_epopv.exp_prog_ord_prod_v_id = :id', ['id' => $datos['id']], true) : '';
			($datos['programacionOrdenProduccion']) ? $sql->where('_epopv.exp_prog_ord_prod_v__ven_prog_ord_prod_id = :programacionOrdenProduccion', ['programacionOrdenProduccion' => $datos['programacionOrdenProduccion']], true) : '';

			return $this->paramsNuevo('_epopv.exp_prog_ord_prod_v_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

	}