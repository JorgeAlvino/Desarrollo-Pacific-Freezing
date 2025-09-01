<?php

	class Transportes_Ds_TransporteMarca extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_MARCA;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getListadoMarcas($params = ''){
			
			$listaCampos = [
				'tran_marc_id'		=> '_marc.tran_marc_id',
				'tran_marc_name'	=> '_marc.tran_marc_name'
				];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_marc' => $this->tableName])
				->where('tran_marc_eliminado = :eliminado', ['eliminado' => 0], true);
				
			return $this->params('_marc.tran_marc_id DESC', $sql , $params, $listaCampos);
		}
	}