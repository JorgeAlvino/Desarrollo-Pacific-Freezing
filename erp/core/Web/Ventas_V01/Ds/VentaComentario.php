<?php

	class Ventas_Ds_VentaComentario extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_COMENTARIO;
		private $tableId = 'ven_com_id';
		private $tableEstado = 'ven_com_estado';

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
				->from(['_vc' => $this->tableName])
				->where('_vc.ven_com_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_vc.ven_com_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_vc.ven_com_codigo like "%'. $q .'%"', [], false);

			}
			
			return $this->params('_vc.ven_com_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}