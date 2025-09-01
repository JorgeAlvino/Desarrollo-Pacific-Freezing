<?php

	class Exportaciones_Ds_ExportacionesCNTR extends Fw_Ds_Ds
	{
		private $tableName = TBL_EXPORTACIONES_CNTR;
		private $tableId = 'exp_cntr_id';
		private $tableEstado = 'exp_cntr__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'exp_cntr_descripcion_r' => '_ec.exp_cntr_descripcion',
				'exp_cntr_descripcion_i' => '_ec.exp_cntr_descripcion',
				'exp_cntr_descripcion' => '_ec.exp_cntr_descripcion',
				'exp_cntr__edo_id' => '_ec.exp_cntr__edo_id'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->fromNuevo(['_ec' => $this->tableName], ['*','exp_cntr_id_i' => 'exp_cntr_id', 'exp_cntr_descripcion_i' => 'exp_cntr_descripcion', 'exp_cntr_id_r' => 'exp_cntr_id', 'exp_cntr_descripcion_r' => 'exp_cntr_descripcion']);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _ec.exp_cntr__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_ec.exp_cntr_id = :id', ['id' => $datos['id']], true) : '';

			return $this->paramsNuevo('_ec.exp_cntr_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

	}