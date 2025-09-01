<?php
	
	class Transportes_Ds_TransporteGestion extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_GESTION;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getListadoGestiones($params = ''){
			
			$listaCampos = [
				'tran_gest_id'		=> '_gest.tran_gest_id',
				'tran_uni_placa'	=> '_uni.tran_uni_placa',
				'tran_con_nombres'	=> '_con.tran_con_nombres',
				'tran_act_name'		=> '_act.tran_act_name',
				'tran_gest__tar_tan_codigo' => '_gest.tran_gest__tar_tan_codigo',
				'tran_gest_estado'	=> '_gest.tran_gest_estado'
			]; 
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_gest' => $this->tableName], ['tran_gest_id','tran_gest_estado', 'tran_gest_eliminado' ,'tran_gest_fecha_origen' => 'IFNULL(DATE_FORMAT(_gest.tran_gest_fecha_origen, "%d/%m/%Y %r"),"...")', 'tran_gest_fecha_destino' => 'IFNULL(DATE_FORMAT(_gest.tran_gest_fecha_destino, "%d/%m/%Y %r"),"...")', 'tran_gest__tar_tan_codigo'])
				->joinLeft(['_uni' => TBL_TRANSPORTE_UNIDAD], '_uni.tran_uni_id = _gest.tran_gest__tran_uni_id', ['tran_uni_id', 'tran_uni_placa'])
				->joinLeft(['_con' => TBL_TRANSPORTE_CONDUCTOR], '_con.tran_con_id = _gest.tran_gest__tran_con_id', ['tran_con_id', 'tran_con_nombres' => 'CONCAT_WS(" ", _con.tran_con_nombres, _con.tran_con_apellido_paterno, _con.tran_con_apellido_materno)','tran_con_num_licencia'])
				->joinLeft(['_act' => TBL_TRANSPORTE_ACTIVIDAD], '_act.tran_act_id = _gest.tran_gest__tran_act_id', ['tran_act_id', 'tran_act_name'])
				->joinLeft(['_grup' => TBL_TRANSPORTE_GRUPO_RUTA], '_grup.tran_grup_id = _gest.tran_gest__tran_grup_id', ['tran_grup_id', 'tran_grup_name', 'tran_grup__rut_id_origen', 'tran_grup__ruta'])
				->joinLeft(['_tip' => TBL_TRANSPORTE_TIPO], '_tip.tran_tip_id = _uni.tran_uni_tipo_id', ['tran_tip_id', 'tran_tip_name'])
				->joinLeft(['_uni_file' => TBL_TRANSPORTE_UNIDAD_FILE_ADJUNTO], '_uni_file.tran_uni_file__tran_uni_id = _uni.tran_uni_id', ['_unidad_files_id' => 'GROUP_CONCAT(_uni_file.tran_uni_file_id)', '_unidad_files_nombre' => 'GROUP_CONCAT(_uni_file.tran_uni_file_nombre)', '_unidad_files_extencion' => 'GROUP_CONCAT(_uni_file.tran_uni_file_extencion)'])
				//->joinLeft(['_map_img' => TBL_TRANSPORTE_MAP_IMAGE], '_map_img.tran_map_img_id = _tip.tran_tip__map_img_id', ['tran_map_img_id', 'tran_map_img_name', 'tran_map_img_url'])
				->where('_gest.tran_gest_eliminado = :eliminado', ['eliminado' => 0], true)
				->group('_gest.tran_gest_id');
				
			if($params[0]->tran_gest_id){
				
				$sql->where('_gest.tran_gest_id = :id', ['id' => $params[0]->tran_gest_id], true);
			}
			
			
			$result = $this->params('_gest.tran_gest_id DESC', $sql , $params, $listaCampos);
			
			if($params[0]->map){
				
				$tblTransporteMapArea = new Transportes_Ds_TransporteMapArea();
				
				foreach($result['rs'] as $key => $item){
					
					$explode = explode(',', $item['_unidad_files_id']);
					
					foreach($explode as $id){
						
						$rsTransporteMapArea = $tblTransporteMapArea->getAll(['tran_map_area__tran_uni_file_id' => $id ]);	
						$result['rs'][$key]['mapeo']['unidades_'.$id] = $rsTransporteMapArea;
					}
					
				}
				
			}
			
			return $result;
		}
	}