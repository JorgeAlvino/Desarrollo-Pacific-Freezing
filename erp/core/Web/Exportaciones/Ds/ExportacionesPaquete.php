<?php

	class Exportaciones_Ds_ExportacionesPaquete extends Fw_Ds_Ds
	{
		private $tableName = TBL_EXPORTACIONES_PAQUETE;
		private $tableId = 'exp_pqt_id';
		private $tableEstado = 'exp_pqt__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'exp_pqt_descripcion' => '_ep.exp_pqt_descripcion',
				'exp_pqt__edo_id' => '_ep.exp_pqt__edo_id'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_ep' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _ep.exp_pqt__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_ep.exp_pqt_id = :id', ['id' => $datos['id']], true) : '';

			return $this->paramsNuevo('_ep.exp_pqt_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

	}