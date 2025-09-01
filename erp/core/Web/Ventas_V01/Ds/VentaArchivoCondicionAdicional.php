<?php

	class Ventas_Ds_VentaArchivoCondicionAdicional extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_ARCHIVO_CONDICION_ADICIONAL;
        private $tableId = 'ven_arc_cond_adc_id';
		private $tableEstado = 'ven_arc_cond_adc_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos, $q){
			
			$listaCampos = [];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vaca' => $this->tableName])
				->where('_vaca.ven_arc_cond_adc_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			//$sql->where('_vaca.ven_arc_cond_adc__ven_arc_id = :archivo', ['archivo' => ($datos['archivo']) ? $datos['archivo'] : 0], true);

			($datos['archivo']) ? $sql->where('_vaca.ven_arc_cond_adc__ven_arc_id = :archivo', ['archivo' =>  $datos['archivo']], true) : '';

			($datos['id']) ? $sql->where('_vaca.ven_arc_cond_adc_id = :id', ['id' =>  $datos['id']], true) : '';

			if($q){

				$sql->where('_vaca.ven_arc_cond_adc_descripcion "%'. $q .'%"', [], false);
			}
			
			return $this->params('_vaca.ven_arc_cond_adc_id asc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}