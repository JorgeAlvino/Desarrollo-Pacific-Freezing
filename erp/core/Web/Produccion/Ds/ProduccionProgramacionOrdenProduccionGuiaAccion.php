<?php

	class Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaAccion extends Fw_Ds_Ds
	{
		private $tableName = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_ACCION;
		private $tableId = 'prog_ord_prod_gui_acc_id';
		private $tableEstado = 'prog_ord_prod_gui_acc__edo_id';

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
				->from(['_ppopga' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _ppopga.prog_ord_prod_gui_acc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			return $this->paramsNuevo('_ppopga.prod_prog_ord_prod_gui_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
