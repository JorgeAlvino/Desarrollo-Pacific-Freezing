<?php

	class Ventas_Ds_VentaArchivoCondicionAdicional extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_ARCHIVO_CONDICION_ADICIONAL;
        private $tableId = 'ven_arc_cond_adc_id';
		private $tableEstado = 'ven_arc_cond_adc__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){
			
			$listaCampos = [
				'ven_arc_cond_adc_id' => '_vaca.ven_arc_cond_adc_id',
				'ven_arc_cond_adc__edo_id' => '_vaca.ven_arc_cond_adc__edo_id',
				'ven_arc_cond_adc__ven_arc_id' => '_vaca.ven_arc_cond_adc__ven_arc_id',
				'ven_cond_adc_descripcion' => '_vaca.ven_cond_adc_descripcion',
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'archivo' => $jsonJoin->archivo ?? false,
				'condicion_adicional' => $jsonJoin->condicion_adicional ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vaca' => $this->tableName]);

			if($joins['archivo']){ $sql->joinLeft(['_va' => TBL_VENTA_ARCHIVO], '_va.ven_arc_id = _vaca.ven_arc_cond_adc__ven_arc_id'); }

			if($joins['condicion_adicional']){ $sql->joinLeft(['_vca' => TBL_VENTA_CONDICION_ADICIONAL], '_vca.ven_cond_adc_id = _vaca.ven_arc_cond_adc__ven_cond_adc_id'); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vaca.ven_arc_cond_adc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }
			

			//($datos['archivo']) ? $sql->where('_vaca.ven_arc_cond_adc__ven_arc_id = :archivo', ['archivo' =>  $datos['archivo']], true) : '';

			($datos['id']) ? $sql->where('_vaca.ven_arc_cond_adc_id = :id', ['id' =>  $datos['id']], true) : '';

			return $this->paramsNuevo('_vaca.ven_arc_cond_adc_id asc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}