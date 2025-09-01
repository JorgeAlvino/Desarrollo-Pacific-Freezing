<?php
	
	class Transportes_Ds_TarjetaTransporte extends Fw_Ds_Ds
	{
		private $tableName = TBL_TARJETA_TRANSPORTE;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getListadoTarjetas($params = ''){
			
			$listaCampos = [
				'tar_tan_id'		=> '_tan.tar_tan_id',
				'tar_tan_codigo'	=> '_tan.tar_tan_codigo',
				'loc_nombre'		=> '_loc.loc_nombre'
				];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_tan' => $this->tableName])
				->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _tan.tar_tan__loc_id', ['loc_id', 'loc_nombre'])
				->where('tar_tan_eliminado = :eliminado', ['eliminado' => 0], true);
				
			return $this->params('_tan.tar_tan_id DESC', $sql , $params, $listaCampos);
		}
	}