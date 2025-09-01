<?php

	class Ventas_Ds_VentaProgramacionAccion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_PROGRAMACION_ACCION;
		private $tableId = 'ven_prog_acc_id';
		private $tableEstado = 'ven_prog_acc_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos, $q){

			$listaCampos = [];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vpa' => $this->tableName])
				->where('_vpa.ven_prog_acc_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_vpa.ven_prog_acc_id = :id', ['id' => $datos['id']], true) : '';

			return $this->params('_vpa.ven_prog_acc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
