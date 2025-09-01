<?php

	class Ventas_Ds_VentaDocumento extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_DOCUMENTO;
		private $tableId = 'ven_doc_id';
		private $tableEstado = 'ven_doc_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos, $q){

			$listaCampos = [
				'ven_doc_descripcion' => '_va.ven_doc_descripcion'
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_va' => $this->tableName])
				->where('_va.ven_doc_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_va.ven_doc_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_va.ven_doc_descripcion like "%'. $q .'%"', [], false);

			}
			
			return $this->params('_va.ven_doc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}