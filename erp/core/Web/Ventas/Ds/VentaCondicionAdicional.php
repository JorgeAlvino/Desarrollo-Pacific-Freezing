<?php

	class Ventas_Ds_VentaCondicionAdicional extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_CONDICION_ADICIONAL;
		private $tableId = 'ven_cond_adc_id';
		private $tableEstado = 'ven_cond_adc__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'ven_cond_adc_id' => '_vc.ven_cond_adc_id',
				'ven_cond_adc__edo_id' => '_vc.ven_cond_adc__edo_id',
				'ven_cond_adc_descripcion' => '_vc.ven_cond_adc_descripcion',
				'ven_cond_adc_descripcion_truncado' => '_vc.ven_cond_adc_descripcion'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vc' => $this->tableName],['ven_cond_adc_id', 'ven_cond_adc__edo_id', 'ven_cond_adc_descripcion', 'ven_cond_adc_descripcion_truncado' => 'LEFT(_vc.ven_cond_adc_descripcion, 100)']);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vc.ven_cond_adc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_vc.ven_cond_adc_id = :id', ['id' => $datos['id']], true) : '';
			
			return $this->paramsNuevo('_vc.ven_cond_adc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}