<?php

	class Ventas_Ds_VentaIdentificacion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_IDENTIFICACION;
		private $tableId = 'ven_ide_id';
		private $tableEstado = 'ven_ide__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'ven_ide_id' => '_vi.ven_ide_id',
				'ven_ide__edo_id' => '_vi.ven_ide__edo_id',
				'ven_ide_descripcion' => '_vi.ven_ide_descripcion',
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vi' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vi.ven_ide__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_vi.ven_ide_id = :id', ['id' => $datos['id']], true) : '';

			return $this->paramsNuevo('_vi.ven_ide_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}