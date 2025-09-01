<?php
	
	class Transportes_Ds_TransporteAsistencia extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_ASISTENCIA;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getListadoAsistencias($params = ''){
			
			$listaCampos = [
				'tran_asis_id'	=> '_asis.tran_asis_id',
				'tran_con_nombres'	=> 'CONCAT_WS(" ", _con.tran_con_nombres, _con.tran_con_apellido_paterno, _con.tran_con_apellido_materno)',
				'tran_uni_placa'	=> '_uni.tran_uni_placa',
				'tran_rut_name_origen'	=> '_rut_o.tran_rut_name',
				'tran_rut_name_destino'	=> '_rut_d.tran_rut_name'
				];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_asis' => $this->tableName])
				->joinLeft(['_gest' => TBL_TRANSPORTE_GESTION], '_gest.tran_gest_id = _asis.tran_asis__tran_gest_id', ['tran_gest_id'])
				->joinLeft(['_con' => TBL_TRANSPORTE_CONDUCTOR], '_con.tran_con_id = _gest.tran_gest__tran_con_id', ['tran_con_id', 'tran_con_nombres' => 'CONCAT_WS(" ", _con.tran_con_nombres, _con.tran_con_apellido_paterno, _con.tran_con_apellido_materno)'])
				->joinLeft(['_uni' => TBL_TRANSPORTE_UNIDAD], '_uni.tran_uni_id = _gest.tran_gest__tran_uni_id', ['tran_uni_id', 'tran_uni_placa'])
				->joinLeft(['_rut_o' => TBL_TRANSPORTE_RUTA], '_rut_o.tran_rut_id = _asis.tran_asis__tran_rut_id__origen', ['tran_rut_id_origen' => '_rut_o.tran_rut_id', 'tran_rut_name_origen' => '_rut_o.tran_rut_name', 'tran_rut_localizacion_origen' => '_rut_o.tran_rut_localizacion'])
				->joinLeft(['_rut_d' => TBL_TRANSPORTE_RUTA], '_rut_d.tran_rut_id = _asis.tran_asis__tran_rut_id__destino', ['tran_rut_id_destino' => '_rut_d.tran_rut_id', 'tran_rut_name_destino' => '_rut_d.tran_rut_name', 'tran_rut_localizacion_destino' => '_rut_d.tran_rut_localizacion'])
				->where('tran_asis_estado = :proceso', ['proceso' => 1], true);
				
			if($params[0]->tran_asis_id){
				
				$sql->where('_asis.tran_asis_id = :id', ['id' => $params[0]->tran_asis_id], true);
				
			}
				
			return $this->params('_asis.tran_asis_fecha_created_ DESC', $sql , $params , $listaCampos);
			
		}
	}