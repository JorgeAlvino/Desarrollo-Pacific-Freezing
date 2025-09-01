<?php

	class Ventas_Ds_VentaEmpresaSelloImagen extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_EMPRESA_SELLO_IMAGEN;
		private $tableId = 'ven_emp_sell_img_id';
		private $tableEstado = 'ven_emp_sell_img_estado';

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
				->from(['_vesi' => $this->tableName])
				->where('_vesi.ven_emp_sell_img_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			$sql->where('_vesi.ven_emp_sell_img__ven_emp_id = :empresa', ['empresa' => ($datos['empresa']) ? $datos['empresa'] : 0], true);
			
			return $this->params('_vesi.ven_emp_sell_img_id desc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}