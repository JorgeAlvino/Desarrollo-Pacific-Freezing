<?php
	
	class Transportes_Ds_TransporteUnidad extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_UNIDAD;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getListadoUnidades($datos = ''){
			
			$listaCampos = [
				'tran_uni_id'		=> '_uni.tran_uni_id',
				'tran_uni_placa'	=> '_uni.tran_uni_placa',
				'tran_marc_name'	=> '_marc.tran_marc_id',
				'tran_tip_name'		=> '_tip.tran_tip_id',
				'tran_uni_modelo'	=> '_uni.tran_uni_modelo',
				'tran_uni_vto_seguro_vehicular' => "DATE_FORMAT( CONVERT_TZ(_uni.tran_uni_vto_seguro_vehicular, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
				'tran_uni_vto_seguro_vehicular_estado' => 'IF(_uni.tran_uni_vto_seguro_vehicular >= DATE(NOW()), "Vigente", "Vencido")',
				'tran_uni_vto_soat' => "DATE_FORMAT( CONVERT_TZ(_uni.tran_uni_vto_soat, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
				'tran_uni_vto_soat_estado' => 'IF(_uni.tran_uni_vto_soat >= DATE(NOW()), "Vigente", "Vencido")',
				'tran_uni_vto_revision_tecnica' => "DATE_FORMAT( CONVERT_TZ(_uni.tran_uni_vto_revision_tecnica, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
				'tran_uni_vto_revision_tecnica_estado' => 'IF(_uni.tran_uni_vto_revision_tecnica >= DATE(NOW()), "Vigente", "Vencido")'
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_uni' => $this->tableName], ['tran_uni_id', 'tran_uni_placa', 'tran_uni_estado', 'tran_uni_modelo', 'tran_uni_vto_seguro_vehicular' , 'tran_uni_vto_seguro_vehicular_estado' => 'IF(_uni.tran_uni_vto_seguro_vehicular >= Date(NOW()), "Vigente", "Vencido")' , 
													  'tran_uni_vto_revision_tecnica', 'tran_uni_vto_revision_tecnica_estado' => 'IF(_uni.tran_uni_vto_revision_tecnica >= DATE(NOW()), "Vigente", "Vencido")', 
													  'tran_uni_vto_soat', 'tran_uni_vto_soat_estado' => 'IF(_uni.tran_uni_vto_soat >= DATE(NOW()), "Vigente", "Vencido")'])
				->joinLeft(['_marc' => TBL_TRANSPORTE_MARCA], '_marc.tran_marc_id = _uni.tran_uni_marca_id', ['tran_marc_id', 'tran_marc_name'])
				->joinLeft(['_tip' => TBL_TRANSPORTE_TIPO], '_tip.tran_tip_id = _uni.tran_uni_tipo_id', ['tran_tip_id', 'tran_tip_name'])
				->where('tran_uni_emp_id = :empresa', ['empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true)
				->where('tran_uni_loc_id = :localidad', ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']], true)
				->where('tran_uni_eliminado = :eliminado', ['eliminado' => 0], true);
				
			if($datos['valid']){
				
				$sql->where('_uni.tran_uni_vto_seguro_vehicular > DATE(NOW())', [], false);
				$sql->where('_uni.tran_uni_vto_revision_tecnica > DATE(NOW())', [], false);
				$sql->where('_uni.tran_uni_vto_soat > DATE(NOW())', [], false);
				$sql->where('_uni.tran_uni_estado = :estado', ['estado' => 1], true);
				
			}
			
			return $this->params('_uni.tran_uni_id DESC', $sql , json_decode($datos['params']) , $listaCampos);
			
		}
	}