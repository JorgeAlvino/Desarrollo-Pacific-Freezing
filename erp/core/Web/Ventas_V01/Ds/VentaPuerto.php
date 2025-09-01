<?php

	class Ventas_Ds_VentaPuerto extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_PUERTO;
		private $tableId = 'ven_prt_id';
		private $tableEstado = 'ven_prt_estado';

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
				->from(['_vp' => $this->tableName])
				->where('_vp.ven_prt_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_vp.ven_prt_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_vp.ven_prt_nombre like "%'. $q .'%" or _vp.ven_prt_pais like "%'. $q .'%"', [], false);
			}
			
			return $this->params('_vp.ven_prt_id desc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}