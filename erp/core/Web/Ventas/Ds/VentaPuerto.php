<?php

	class Ventas_Ds_VentaPuerto extends Fw_Ds_Ds
	{
		protected $tableName = TBL_VENTA_PUERTO;
		protected $tableId = 'ven_prt_id';
		protected $tableEstado = 'ven_prt__edo_id';
		protected $alias = '_vp';
		protected $columnasFiltro = ['ven_prt_id', 'ven_prt__edo_id'];
		protected $columnasSelect = ['ven_prt_id', 'ven_prt_nombre', 'ven_prt_pais'];


		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){
			
			$listaCampos = [
				'ven_prt_id' => '_vp.ven_prt_id',
				'ven_prt__edo_id' => '_vp.ven_prt__edo_id',
				'ven_prt__edo_id_o' => '_vp.ven_prt__edo_id',
				'ven_prt__edo_id_d' => '_vp.ven_prt__edo_id',
				'ven_prt_nombre' => '_vp.ven_prt_nombre',
				'ven_prt_pais' => '_vp.ven_prt_pais',
				'ven_prt_nombre_o' => '_vp.ven_prt_nombre',
				'ven_prt_pais_o' => '_vp.ven_prt_pais',
				'ven_prt_nombre_d' => '_vp.ven_prt_nombre',
				'ven_prt_pais_d' => '_vp.ven_prt_pais',
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vp' => $this->tableName], [
					'ven_prt_id', 
					'ven_prt_nombre', 
					'ven_prt_pais', 
					'ven_prt__edo_id', 
					'ven_prt_id_o' => '_vp.ven_prt_id', 
					'ven_prt_nombre_o' => '_vp.ven_prt_nombre', 
					'ven_prt_pais_o' => '_vp.ven_prt_pais', 
					'ven_prt__edo_id_o' => '_vp.ven_prt__edo_id',
					'ven_prt_id_d' => '_vp.ven_prt_id', 
					'ven_prt_nombre_d' => '_vp.ven_prt_nombre', 
					'ven_prt_pais_d' => '_vp.ven_prt_pais',
					'ven_prt__edo_id_d' => '_vp.ven_prt__edo_id'
				]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vp.ven_prt__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_vp.ven_prt_id = :id', ['id' => $datos['id']], true) : '';
			
			return $this->paramsNuevo('_vp.ven_prt_id desc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}