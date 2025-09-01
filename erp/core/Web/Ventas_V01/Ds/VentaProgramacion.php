<?php

	class Ventas_Ds_VentaProgramacion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_PROGRAMACION;
		private $tableId = 'ven_prog_id';
		private $tableEstado = 'ven_prog_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos, $q){

			$listaCampos = [
				''
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vp' => $this->tableName])
				->joinLeft(['_emp' => TBL_EMPRESA], '_emp.emp_id = _vp.ven_prog__emp_id', ['emp_abreviatura', 'emp_nombre'])
				->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _vp.ven_prog__loc_id', ['loc_nombre'])
				->joinLeft(['_vpv' => TBL_VENTA_PROGRAMACION_VERSION], '_vpv.ven_prog_v__ven_prog_id = _vp.ven_prog_id and _vpv.ven_prog_v_estado != "Eliminado"', ['ven_prog_v_id' => 'GROUP_CONCAT(_vpv.ven_prog_v_id ORDER BY _vpv.ven_prog_v_id ASC)', 'ven_prog_v_orden' => 'GROUP_CONCAT(_vpv.ven_prog_v_orden ORDER BY _vpv.ven_prog_v_id ASC)'])
				->where('_vp.ven_prog_estado != :eliminado', ['eliminado' => 'Eliminado'], true)
				->group('_vp.ven_prog_id');

			($datos['id']) ? $sql->where('_vp.ven_prog_id = :id', ['id' => $datos['id']], true) : '';

			return $this->params('_vp.ven_prog_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
