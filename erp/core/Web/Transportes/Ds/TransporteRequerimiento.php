<?php

	class Transportes_Ds_TransporteRequerimiento extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_REQUERIMIENTO;

		function __construct()
		{
			$this->table = $this->tableName;
			
		}
		
		
		public function getListadoRequerimientos($datos = ''){
		    
			$listaCampos = [
			]; 
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_req' => $this->tableName])
				->joinLeft(['_uni' => TBL_TRANSPORTE_UNIDAD],'_uni.tran_uni_id = _req.tran_req__tran_uni_id')
				->where('_req.tran_req_estado != :estado', ['estado' => 'Eliminado'], true);
				
			return $this->params('_req.tran_req_id DESC', $sql , json_decode($datos['params']) , $listaCampos);  // ( Orden de la consulta "Order", la consulta sql , los parametros que trae $params , la lista de campos de la tabla)
		
		}
	}