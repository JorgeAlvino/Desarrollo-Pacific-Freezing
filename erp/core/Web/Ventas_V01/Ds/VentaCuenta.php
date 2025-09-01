<?php

	class Ventas_Ds_VentaCuenta extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_CUENTA;
		private $tableId = 'ven_cuent_id';
		private $tableEstado = 'ven_cuent_estado';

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
				->from(['_vc' => $this->tableName])
				->where('_vc.ven_cuent_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_vc.ven_cuent_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_vc.ven_cuent_nombre like "%'. $q .'%" or _vc.ven_cuent_numero like "%'. $q .'%" or _vc.ven_cuent_banco_nombre like "%'. $q .'%"', [], false);
			}
			
			return $this->params('_vc.ven_cuent_id desc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}