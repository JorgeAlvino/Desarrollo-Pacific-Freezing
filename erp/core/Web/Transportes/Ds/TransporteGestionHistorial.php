<?php
	
	class Transportes_Ds_TransporteGestionHistorial extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_GESTION_HISTORIAL;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getListadoGestionesHistorial($datos = ''){
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_gest_hist' => $this->tableName])
				->joinLeft(['_prs' => TBL_PERSONA], '_prs.prs_id = _gest_hist.tran_gest_hist__prs_id', ['prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno'])
				->where('_gest_hist.tran_gest_hist_estado = :estado', ['estado' => 1], true);
				
			if($datos['id']){
				
				$sql->where('_gest_hist.tran_gest_hist_id = :id', ['id' => $datos['id']], true);
			}
			
			if($datos['gest']){
				
				$sql->where('_gest_hist.tran_gest_hist__tran_gest_id = :gest', ['gest' => $datos['gest']], true);
			}
				
			
			$sql->prepare();
			
			
			//$this->params('_gest_hist.tran_gest_hist_id DESC', $sql , $params, $listaCampos);
			
			return $sql->fetchAll();
		}
	}