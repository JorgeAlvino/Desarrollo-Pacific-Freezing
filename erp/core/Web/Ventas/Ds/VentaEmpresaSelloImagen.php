<?php

	class Ventas_Ds_VentaEmpresaSelloImagen extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_EMPRESA_SELLO_IMAGEN;
		private $tableId = 'ven_emp_sell_img_id';
		private $tableEstado = 'ven_emp_sell_img__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){
			
			$listaCampos = [];
			
			$sql = new Fw_Ds_Select();

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql->select()
				->from(['_ves' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _ves.ven_emp_sell_img__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			$sql->where('_ves.ven_emp_sell_img__ven_emp_id = :empresa', ['empresa' => ($datos['empresa']) ? $datos['empresa'] : 0], true);
			
			return $this->params('_ves.ven_emp_sell_img_id desc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}