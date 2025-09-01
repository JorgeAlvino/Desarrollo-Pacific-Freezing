<?php

	class Transportes_Ds_TransporteActividad extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_ACTIVIDAD;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getListadoActividades($params = ''){
			
			$listaCampos = [
				'tran_act_id'	=> '_act.tran_act_id',
				'tran_act_name'	=> '_act.tran_act_name'
				];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_act' => $this->tableName])
				->where('tran_act_eliminado = :eliminado', ['eliminado' => 0], true);
				
			return $this->params('_act.tran_act_id DESC', $sql , $params , $listaCampos);
		}
	}