<?php

	class Transportes_Ds_TransporteConductor extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_CONDUCTOR;

		function __construct()
		{
			$this->table = $this->tableName;
			
		}
		
		
		public function getListadoConductores($params = ''){
			
			$listaCampos = [
				'tran_con_id'				=> '_con.tran_con_id',
				'tran_con_nombres'			=> '_con.tran_con_nombres',
				'tran_con_apellido_paterno'	=> '_con.tran_con_apellido_paterno',
				'tran_con_apellido_materno'	=> '_con.tran_con_apellido_materno',
				'tran_con_dni'				=> '_con.tran_con_dni',
				'tran_con_num_licencia'		=> '_con.tran_con_num_licencia'
			]; 
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_con' => $this->tableName], ['tran_con_id', 'tran_con_nombres','tran_con_apellido_paterno','tran_con_apellido_materno','tran_con_dni', 'tran_con_num_licencia', 'tran_con_revalidacion_licencia_estado' => 'IF(_con.tran_con_revalidacion_licencia >= DATE(NOW()), "Vigente", "Vencido")','tran_con_estado'])
				->where('tran_con_eliminado = :eliminado', ['eliminado' => 0], true);
				
			return $this->params('_con.tran_con_id DESC', $sql , $params , $listaCampos);  // ( Orden de la consulta "Order", la consulta sql , los parametros que trae $params , la lista de campos de la tabla)
		
		}
	}