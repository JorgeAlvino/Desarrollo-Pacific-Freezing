<?php

	class Exportaciones_Ds_ExportacionesNave extends Fw_Ds_Ds
	{
		private $tableName = TBL_EXPORTACIONES_NAVE;
		private $tableId = 'exp_nav_id';
		private $tableEstado = 'exp_nav__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'exp_nav_numero' => '_en.exp_nav_numero',
				'exp_nav__edo_id' => '_en.exp_nav__edo_id',
				'exp_nav_empresa' => '_en.exp_nav_empresa',
				'exp_nav_barco' => '_en.exp_nav_barco',
				'exp_nav_numero' => '_en.exp_nav_numero'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_en' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _en.exp_nav__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_en.exp_nav_id = :id', ['id' => $datos['id']], true) : '';

			return $this->paramsNuevo('_en.exp_nav_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

	}