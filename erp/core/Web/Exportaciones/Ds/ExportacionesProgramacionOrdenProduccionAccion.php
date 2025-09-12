<?php

	class Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionAccion extends Fw_Ds_Ds
	{
		private $tableName = TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_ACCION;
		private $tableId = 'exp_prog_ord_prod_acc_id';
		private $tableEstado = 'exp_prog_ord_prod_acc__edo_id';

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
				->from(['_epopa' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _epopa.exp_prog_ord_prod_acc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			return $this->paramsNuevo('_epopa.exp_prog_ord_prod_acc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

	}