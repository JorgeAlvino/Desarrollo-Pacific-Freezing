<?php

	class Ventas_Ds_VentaIdentificacion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_IDENTIFICACION;
		private $tableId = 'ven_ide_id';
		private $tableEstado = 'ven_ide_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos, $q){

			$listaCampos = [];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vi' => $this->tableName])
				->where('_vi.ven_ide_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_vi.ven_ide_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_vi.ven_ide_descripcion like "%'. $q .'%"', [], false);

			}
			
			return $this->params('_vi.ven_ide_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}