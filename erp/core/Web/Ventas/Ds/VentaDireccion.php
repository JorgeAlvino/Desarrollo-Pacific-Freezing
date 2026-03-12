<?php

	class Ventas_Ds_VentaDireccion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_DIRECCION;
		private $tableId = 'ven_dir_id';
		private $tableEstado = 'ven_dir__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'ven_dir_id' => '_vdir.ven_dir_id',
				'ven_dir__edo_id' => '_vdir.ven_dir__edo_id',
				'ven_dir_descripcion' => '_vdir.ven_dir_descripcion'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vdir' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vdir.ven_dir__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_vdir.ven_dir_id = :id', ['id' => $datos['id']], true) : '';

			return $this->paramsNuevo('_vdir.ven_dir_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}