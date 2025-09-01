<?php

	class Ventas_Ds_VentaDetalle extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_DETALLE;
		private $tableId = 'ven_det_id';
		private $tableEstado = 'ven_det_estado';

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
				->from(['_vd' => $this->tableName])
				->where('_vd.ven_det_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_vd.ven_det_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_vd.ven_det_descripcion like "%'. $q .'%"', [], false);

			}
			
			return $this->params('_vd.ven_det_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}