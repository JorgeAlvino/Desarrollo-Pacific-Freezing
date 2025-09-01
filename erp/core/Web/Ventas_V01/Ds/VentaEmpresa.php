<?php

	class Ventas_Ds_VentaEmpresa extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_EMPRESA;
		private $tableId = 'ven_emp_id';
		private $tableEstado = 'ven_emp_estado';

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
				->from(['_ve' => $this->tableName])
				->where('_ve.ven_emp_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_ve.ven_emp_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_ve.ven_emp_nombre like "%'. $q .'%" or _ve.ven_emp_numero_identificacion like "%'. $q .'%"', [], false);
			}
			
			return $this->params('_ve.ven_emp_id desc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}