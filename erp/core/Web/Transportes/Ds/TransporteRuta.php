<?php
	
	class Transportes_Ds_TransporteRuta extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_RUTA;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getListadoRutas($params = ''){
			
			$listaCampos = [
				'tran_rut_id'	=> '_rut.tran_rut_id',
				'tran_rut_name'	=> '_rut.tran_rut_name'
				];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_rut' => $this->tableName])
				->where('tran_rut_eliminado = :eliminado', ['eliminado' => 0], true);
				
			if($params[0]->tran_rut_id){
				
				$sql->where('_rut.tran_rut_id = :id', ['id' => $params[0]->tran_rut_id], true);
			}
				
			return $this->params('_rut.tran_rut_id DESC', $sql , $params, $listaCampos);
		}
	}