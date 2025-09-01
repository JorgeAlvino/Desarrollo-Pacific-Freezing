<?php

	class Ventas_Ds_VentaCondicionAdicional extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_CONDICION_ADICIONAL;
		private $tableId = 'ven_cond_adc_id';
		private $tableEstado = 'ven_cond_adc_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos, $q){

			$listaCampos = [
				'ven_cond_adc_descripcion' => '_vc.ven_cond_adc_descripcion',
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vc' => $this->tableName],['ven_cond_adc_id','ven_cond_adc_descripcion', 'ven_cond_adc_descripcion_truncado' => 'LEFT(_vc.ven_cond_adc_descripcion, 100)'])
				->where('_vc.ven_cond_adc_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_vc.ven_cond_adc_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_vc.ven_cond_adc_descripion like "%'. $q .'%"', [], false);

			}
			
			return $this->params('_vc.ven_cond_adc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}