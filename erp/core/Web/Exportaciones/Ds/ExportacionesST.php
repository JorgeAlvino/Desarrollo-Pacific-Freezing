<?php

	class Exportaciones_Ds_ExportacionesST extends Fw_Ds_Ds
	{
		private $tableName = TBL_EXPORTACIONES_ST;
		private $tableId = 'exp_st_id';
		private $tableEstado = 'exp_st__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'exp_st_descripcion' => '_es.exp_st_descripcion',
				'exp_st__edo_id' => '_es.exp_st__edo_id'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_es' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _es.exp_st__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_es.exp_st_id = :id', ['id' => $datos['id']], true) : '';

			return $this->paramsNuevo('_es.exp_st_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

	}