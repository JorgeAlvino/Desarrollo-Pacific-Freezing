<?php

	class Ventas_Ds_VentaDireccion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_DIRECCION;
		private $tableId = 'ven_dir_id';
		private $tableEstado = 'ven_dir_estado';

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
				->from(['_vdir' => $this->tableName])
				->where('_vdir.ven_dir_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_vdir.ven_dir_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_vdir.ven_dir_descripcion like "%'. $q .'%"', [], false);

			}
			
			return $this->params('_vdir.ven_dir_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}