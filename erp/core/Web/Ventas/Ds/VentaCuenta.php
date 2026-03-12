<?php

	class Ventas_Ds_VentaCuenta extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_CUENTA;
		private $tableId = 'ven_cuent_id';
		private $tableEstado = 'ven_cuent__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){
			
			$listaCampos = [
				'ven_cuent_id' => '_vc.ven_cuent_id',
				'ven_cuent__edo_id' => '_vc.ven_cuent__edo_id',
				'ven_cuent_nombre' => '_vc.ven_cuent_nombre',
				'ven_cuent_numero' => '_vc.ven_cuent_numero',
				'ven_cuent_code_swift' => '_vc.ven_cuent_code_swift',
				'ven_cuent_banco_nombre' => '_vc.ven_cuent_banco_nombre',
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vc' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vc.ven_cuent__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_vc.ven_cuent_id = :id', ['id' => $datos['id']], true) : '';
			
			return $this->paramsNuevo('_vc.ven_cuent_id desc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}