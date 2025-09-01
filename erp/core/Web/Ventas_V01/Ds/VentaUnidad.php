<?php

	class Ventas_Ds_VentaUnidad extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_UNIDAD;
		private $tableId = 'ven_uni_id';
		private $tableEstado = 'ven_uni_estado';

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
				->from(['_vu' => $this->tableName])
				->where('_vu.ven_uni_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_vu.ven_uni_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_vu.ven_uni_descripcion like "%'. $q .'%"', [], false);

			}
			
			return $this->params('_vu.ven_uni_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}