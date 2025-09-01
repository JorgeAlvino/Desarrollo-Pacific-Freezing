<?php

	class Transportes_Ds_TransporteTipo extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_TIPO;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getListadoTipos($params = ''){
			
			$listaCampos = [
				'tran_tip_id'	=> '_tip.tran_tip_id',
				'tran_tip_name'	=> '_tip.tran_tip_name'
				];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_tip' => $this->tableName])
				->where('tran_tip_eliminado = :eliminado', ['eliminado' => 0], true);
				
			return $this->params('_tip.tran_tip_id DESC', $sql , $params , $listaCampos);
		}
	}