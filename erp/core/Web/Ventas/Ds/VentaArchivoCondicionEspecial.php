<?php

	class Ventas_Ds_VentaArchivoCondicionEspecial extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_ARCHIVO_CONDICION_ESPECIAL;
        private $tableId = 'ven_arc_cond_esp_id';
		private $tableEstado = 'ven_arc_cond_esp__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){
			
			$listaCampos = [
				'ven_arc_cond_esp_id' => '_vace.ven_arc_cond_esp_id',
				'ven_arc_cond_esp__edo_id' => '_vace.ven_arc_cond_esp__edo_id',
				'ven_arc_cond_esp__ven_arc_id' => '_vace.ven_arc_cond_esp__ven_arc_id',
				'ven_arc_cond_esp_descripcion' => '_vace.ven_arc_cond_esp_descripcion'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'archivo' => $jsonJoin->archivo ?? false,
				'condicion_especial' => $jsonJoin->condicion_especial ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vace' => $this->tableName]);

			if($joins['archivo']){ $sql->joinLeft(['_va' => TBL_VENTA_ARCHIVO], '_va.ven_arc_id = _vace.ven_arc_cond_esp__ven_arc_id'); }

			if($joins['condicion_especial']){ $sql->joinLeft(['_vce' => TBL_VENTA_CONDICION_ESPECIAL], '_vce.ven_cond_esp_id = _vace.ven_arc_cond_esp__ven_cond_esp_id'); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vace.ven_arc_cond_esp__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }


			//($datos['archivo']) ? $sql->where('_vace.ven_arc_cond_esp__ven_arc_id = :archivo', ['archivo' =>  $datos['archivo']], true) : '';

			($datos['id']) ? $sql->where('_vace.ven_arc_cond_esp_id = :id', ['id' =>  $datos['id']], true) : '';
			
			return $this->params('_vace.ven_arc_cond_esp_id asc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}