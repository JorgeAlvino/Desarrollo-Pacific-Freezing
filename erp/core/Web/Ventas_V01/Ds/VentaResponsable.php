<?php

	class Ventas_Ds_VentaResponsable extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_RESPONSABLE;
		private $tableId = 'ven_resp_id';
		private $tableEstado = 'ven_resp_estado';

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
				->from(['_va' => $this->tableName], ['ven_resp_id', 'ven_resp__phe_id', 'ven_resp_nombre_completo' => 'CONCAT_WS(" ", _va.ven_resp_nombre, _va.ven_resp_apellido_paterno, _va.ven_resp_apellido_materno)', 'ven_resp_nombre', 'ven_resp_apellido_paterno', 'ven_resp_apellido_materno', 'ven_resp_area', 'ven_resp_estado', 'ven_resp_descripcion'])
				->where('_va.ven_resp_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_va.ven_resp_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_va.ven_resp_nombre like "%'. $q .'%" or _va.ven_resp_apellido_paterno like "%'. $q .'%" or _va.ven_resp_apellido_materno like "%'. $q .'%" or _va.ven_resp_area like "%'. $q .'%"', [], false);

			}
			
			return $this->params('_va.ven_resp_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}