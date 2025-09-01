<?php

	class Ventas_Ds_VentaIndicacion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_INDICACION;
		private $tableId = 'ven_ind_id';
		private $tableEstado = 'ven_ind_estado';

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
				->from(['_vic' => $this->tableName])
				->where('_vic.ven_ind_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_vic.ven_ind_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_vic.ve_ind_codigo like "%'. $q .'%"', [], false);

			}
			
			return $this->params('_vic.ven_ind_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}