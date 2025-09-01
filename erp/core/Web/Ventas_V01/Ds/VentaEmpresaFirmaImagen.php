<?php

	class Ventas_Ds_VentaEmpresaFirmaImagen extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_EMPRESA_FIRMA_IMAGEN;
		private $tableId = 'ven_emp_firm_img_id';
		private $tableEstado = 'ven_emp_firm_img_estado';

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
				->from(['_vef' => $this->tableName])
				->where('_vef.ven_emp_firm_img_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			$sql->where('_vef.ven_emp_firm_img__ven_emp_id = :empresa', ['empresa' => ($datos['empresa']) ? $datos['empresa'] : 0], true);
			
			return $this->params('_vef.ven_emp_firm_img_id desc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}