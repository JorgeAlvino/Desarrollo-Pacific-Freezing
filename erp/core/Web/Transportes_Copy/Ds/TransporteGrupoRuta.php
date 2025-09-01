<?php
	
	class Transportes_Ds_TransporteGrupoRuta extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_GRUPO_RUTA;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getListadoGrupoRutas($params = ''){
			
			$listaCampos = [
				'tran_grup_id'		=> '_grup.tran_grup_id',
				'tran_grup_name'	=> '_grup.tran_grup_name'
				];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_grup' => $this->tableName])
				->where('tran_grup_eliminado = :eliminado', ['eliminado' => 0], true);
				
			if($params[0]->tran_grup_id){
				
				$sql->where('_grup.tran_grup_id = :id', ['id' => $params[0]->tran_grup_id], true);
			}
				
			return $this->params('_grup.tran_grup_id DESC', $sql , $params , $listaCampos);
		}
	}