<?php

	class Ventas_Ds_VentaCondicionEspecial extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_CONDICION_ESPECIAL;
		private $tableId = 'ven_cond_esp_id';
		private $tableEstado = 'ven_cond_esp_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos, $q){

			$listaCampos = [
				'ven_cond_esp_descripcion' => '_ve.ven_cond_esp_descripcion',
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_ve' => $this->tableName],['ven_cond_esp_id', 'ven_cond_esp_descripcion', 'ven_cond_esp_descripcion_truncado' => 'LEFT(_ve.ven_cond_esp_descripcion, 100)'])
				->where('_ve.ven_cond_esp_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_ve.ven_cond_esp_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_ve.ven_cond_esp_descripcion like "%'. $q .'%"', [], false);

			}
			
			return $this->params('_ve.ven_cond_esp_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}