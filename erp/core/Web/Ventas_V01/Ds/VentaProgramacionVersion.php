<?php

	class Ventas_Ds_VentaProgramacionVersion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_PROGRAMACION_VERSION;
		private $tableId = 'ven_prog_v_id';
		private $tableEstado = 'ven_prog_v_estado';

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
				->from(['_vpv' => $this->tableName])
				->where('_vpv.ven_prog_v_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_vpv.ven_prog_v_id = :id', ['id' => $datos['id']], true) : '';
			($datos['programacion']) ? $sql->where('_vpv.ven_prog_v__ven_prog_id = :programacion', ['programacion' => $datos['programacion']], true) : '';

			return $this->params('_vpv.ven_prog_v_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
