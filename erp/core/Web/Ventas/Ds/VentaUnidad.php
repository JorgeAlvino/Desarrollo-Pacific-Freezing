<?php

	class Ventas_Ds_VentaUnidad extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_UNIDAD;
		private $tableId = 'ven_uni_id';
		private $tableEstado = 'ven_uni__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'ven_uni_id' => '_vu.ven_uni_id',
				'ven_uni__edo_id' => '_vu.ven_uni__edo_id',
				'ven_uni_descripcion' => '_vu.ven_uni_descripcion',
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vu' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vu.ven_uni__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_vu.ven_uni_id = :id', ['id' => $datos['id']], true) : '';
			
			return $this->paramsNuevo('_vu.ven_uni_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}