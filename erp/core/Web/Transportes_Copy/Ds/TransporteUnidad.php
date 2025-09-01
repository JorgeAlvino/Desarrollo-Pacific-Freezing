<?php
	
	class Transportes_Ds_TransporteUnidad extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_UNIDAD;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getListadoUnidades($params = ''){
			
			$listaCampos = [
				'tran_uni_id'		=> '_uni.tran_uni_id',
				'tran_marc_name'	=> '_marc.tran_marc_name',
				'tran_tip_name'		=> '_tip.tran_tip_name',
				'tran_uni_placa'	=> '_uni.tran_uni_placa',
				'tran_uni_modelo'	=> '_uni.tran_uni_modelo'
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_uni' => $this->tableName], ['tran_uni_id', 'tran_uni_placa', 'tran_uni_estado', 'tran_uni_vto_seguro_vehicular' , 'tran_uni_vto_seguro_vehicular_estado' => 'IF(_uni.tran_uni_vto_seguro_vehicular < Date(NOW()), "Vigente", "Vencido")' , 
													  'tran_uni_vto_revision_tecnica', 'tran_uni_vto_revision_tecnica_estado' => 'IF(_uni.tran_uni_vto_revision_tecnica >= DATE(NOW()), "Vigente", "Vencido")', 
													  'tran_uni_vto_soat', 'tran_uni_vto_soat_estado' => 'IF(_uni.tran_uni_vto_soat >= DATE(NOW()), "Vigente", "Vencido")'])
				->joinLeft(['_marc' => TBL_TRANSPORTE_MARCA], '_marc.tran_marc_id = _uni.tran_uni_marca_id', ['tran_marc_id', 'tran_marc_name'])
				->joinLeft(['_tip' => TBL_TRANSPORTE_TIPO], '_tip.tran_tip_id = _uni.tran_uni_tipo_id', ['tran_tip_id', 'tran_tip_name'])
				->where('tran_uni_eliminado = :eliminado', ['eliminado' => 0], true);
			
			return $this->params('_uni.tran_uni_id DESC', $sql , $params , $listaCampos);
			
		}
	}