<?php

	class Ventas_Ds_VentaEmpresaFirmaImagen extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_EMPRESA_FIRMA_IMAGEN;
		private $tableId = 'ven_emp_firm_img_id';
		private $tableEstado = 'ven_emp_firm_img__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){
			
			$listaCampos = [];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vef' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vef.ven_emp_firm_img__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['empresa']) ? $sql->where('_vef.ven_emp_firm_img__ven_emp_id = :empresa', ['empresa' => $datos['empresa']], true) : '';
			
			return $this->paramsNuevo('_vef.ven_emp_firm_img_id desc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}