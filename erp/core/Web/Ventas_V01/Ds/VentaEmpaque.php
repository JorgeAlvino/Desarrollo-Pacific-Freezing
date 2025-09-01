<?php

	class Ventas_Ds_VentaEmpaque extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_EMPAQUE;
		private $tableId = 'ven_epq_id';
		private $tableEstado = 'ven_epq_estado';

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
				->from(['_vepq' => $this->tableName])
				->where('_vepq.ven_epq_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_vepq.ven_epq_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_vepq.ven_epq_descripcion like "%'. $q .'%"', [], false);

			}
			
			return $this->params('_vepq.ven_epq_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}