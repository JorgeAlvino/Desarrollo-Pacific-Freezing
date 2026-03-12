<?php

	class Ventas_Ds_VentaProgramacionVersion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_PROGRAMACION_VERSION;
		private $tableId = 'ven_prog_v_id';
		private $tableEstado = 'ven_prog_v__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'ven_prog_v_id' => '_vpv.ven_prog_v_id', // id
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'programacion' => $jsonJoin->programacion ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vpv' => $this->tableName]);

			if($joins['programacion']){ $sql->joinLeft(['_vp' => TBL_VENTA_PROGRAMACION], '_vp.ven_prog_id = _vpv.ven_prog_v__ven_prog_id'); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vpv.ven_prog_v__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_vpv.ven_prog_v_id = :id', ['id' => $datos['id']], true) : '';
			($datos['programacion']) ? $sql->where('_vpv.ven_prog_v__ven_prog_id = :programacion', ['programacion' => $datos['programacion']], true) : '';

			return $this->paramsNuevo('_vpv.ven_prog_v_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
