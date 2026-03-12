<?php

	class Ventas_Ds_VentaIndicacion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_INDICACION;
		private $tableId = 'ven_ind_id';
		private $tableEstado = 'ven_ind__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'ven_ind_id' => '_vic.ven_ind_id',
				'ven_ind__edo_id' => '_vic.ven_ind__edo_id',
				'ven_ind_descripcion' => '_vic.ven_ind_descripcion'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vic' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vic.ven_ind__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_vic.ven_ind_id = :id', ['id' => $datos['id']], true) : '';
			
			return $this->paramsNuevo('_vic.ven_ind_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}