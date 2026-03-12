<?php

	class Ventas_Ds_VentaDetalle extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_DETALLE;
		private $tableId = 'ven_det_id';
		private $tableEstado = 'ven_det__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'ven_det_id' => '_vd.ven_det_id',
				'ven_det__edo_id' => '_vd.ven_det__edo_id',
				'ven_det_descripcion' => '_vd.ven_det_descripcion',
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vd' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vd.ven_det__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_vd.ven_det_id = :id', ['id' => $datos['id']], true) : '';
			
			return $this->paramsNuevo('_vd.ven_det_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}