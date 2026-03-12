<?php

	class Ventas_Ds_VentaCondicionEspecial extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_CONDICION_ESPECIAL;
		private $tableId = 'ven_cond_esp_id';
		private $tableEstado = 'ven_cond_esp__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'ven_cond_esp_id' => '_ve.ven_cond_esp_id',
				'ven_cond_esp__edo_id' => '_ve.ven_cond_esp__edo_id',
				'ven_cond_esp_descripcion' => '_ve.ven_cond_esp_descripcion',
				'ven_cond_esp_descripcion_truncado' => '_ve.ven_cond_esp_descripcion'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_ve' => $this->tableName],['ven_cond_esp_id', 'ven_cond_esp__edo_id', 'ven_cond_esp_descripcion', 'ven_cond_esp_descripcion_truncado' => 'LEFT(_ve.ven_cond_esp_descripcion, 100)']);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _ve.ven_cond_esp__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_ve.ven_cond_esp_id = :id', ['id' => $datos['id']], true) : '';
			
			return $this->paramsNuevo('_ve.ven_cond_esp_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}