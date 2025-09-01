<?php
	
	class Transportes_Ds_TransporteAbastecimiento extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_ABASTECIMIENTO;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getListadoAbastecimientos($params = ''){
			
			$listaCampos = [
				'tran_abas_id'		=> '_abas.tran_abas_id',
				'tran_uni_placa'	=> '_uni.tran_uni_placa'
				];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_abas' => $this->tableName])
				->joinLeft(['_uni' => TBL_TRANSPORTE_UNIDAD], '_uni.tran_uni_id = _abas.tran_abas__tran_uni_id', ['tran_uni_id', 'tran_uni_placa'])
				->where('tran_abas_eliminado = :eliminado', ['eliminado' => 0], true);
				
			return $this->params('_abas.tran_abas_id DESC', $sql , $params , $listaCampos);
		}
	}