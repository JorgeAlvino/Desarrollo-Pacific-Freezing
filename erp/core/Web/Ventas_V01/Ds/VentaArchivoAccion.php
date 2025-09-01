<?php

	class Ventas_Ds_VentaArchivoAccion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_ARCHIVO_ACCION;
		private $tableId = 'ven_arc_acc_id';
		private $tableEstado = 'ven_arc_acc_estado';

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
				->from(['_vaa' => $this->tableName])
				->where('_vaa.ven_arc_acc_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_vaa.ven_arc_acc_id = :id', ['id' =>  $datos['id']], true) : '';
			
			return $this->params('_vaa.ven_arc_acc_id asc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}