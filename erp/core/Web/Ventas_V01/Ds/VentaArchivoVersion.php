<?php

	class Ventas_Ds_VentaArchivoVersion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_ARCHIVO_VERSION;
		private $tableId = 'ven_arc_v_id';
		private $tableEstado = 'ven_arc_v_estado';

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
				->from(['_vav' => $this->tableName])
				->joinLeft(['_va' => TBL_VENTA_ARCHIVO], '_vav.ven_arc_v__ven_arc_id = _va.ven_arc_id', ['ven_arc_comprador_nombre', 'ven_arc_numero'])
				->where('_vav.ven_arc_v_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['archivo']) ? $sql->where('_vav.ven_arc_v__ven_arc_id = :archivo', ['archivo' => $datos['archivo']], true) : '';
			($datos['id']) ? $sql->where('_vav.ven_arc_v_id = :id', ['id' =>  $datos['id']], true) : '';
			
			return $this->params('_vav.ven_arc_v_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}