<?php

	class Ventas_Ds_VentaEmpaque extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_EMPAQUE;
		private $tableId = 'ven_epq_id';
		private $tableEstado = 'ven_epq__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'ven_epq_id' => '_vepq.ven_epq_id',
				'ven_epq__edo_id' => '_vepq.ven_epq__edo_id',
				'ven_epq_descripcion' => '_vepq.ven_epq_descripcion'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vepq' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vepq.ven_epq__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_vepq.ven_epq_id = :id', ['id' => $datos['id']], true) : '';
			
			return $this->paramsNuevo('_vepq.ven_epq_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}