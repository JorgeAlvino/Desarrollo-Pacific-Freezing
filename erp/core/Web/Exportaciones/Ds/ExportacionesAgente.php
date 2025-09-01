<?php

	class Exportaciones_Ds_ExportacionesAgente extends Fw_Ds_Ds
	{
		private $tableName = TBL_EXPORTACIONES_AGENTE;
		private $tableId = 'exp_agn_id';
		private $tableEstado = 'exp_agn__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'exp_agn_nombre' => '_ea.exp_agn_nombre',
				'exp_agn_descripcion' => '_ea.exp_agn_descripcion',
				'exp_agn__edo_id' => '_ea.exp_agn__edo_id'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_ea' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _ea.exp_agn__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_ea.exp_agn_id = :id', ['id' => $datos['id']], true) : '';

			return $this->paramsNuevo('_ea.exp_agn_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

	}