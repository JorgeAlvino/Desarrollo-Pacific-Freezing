<?php

	class Ventas_Ds_VentaComentario extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_COMENTARIO;
		private $tableId = 'ven_com_id';
		private $tableEstado = 'ven_com__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'ven_com_id' => '_vc.ven_com_id',
				'ven_com__edo_id' => '_vc.ven_com__edo_id',
				'ven_com_descripcion' => '_vc.ven_com_descripcion'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vc' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vc.ven_com__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_vc.ven_com_id = :id', ['id' => $datos['id']], true) : '';
			
			return $this->paramsNuevo('_vc.ven_com_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}