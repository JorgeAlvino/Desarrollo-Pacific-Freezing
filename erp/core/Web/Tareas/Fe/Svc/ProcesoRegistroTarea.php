<?php

class Tareas_Fe_Svc_ProcesoRegistroTarea
{
    public function registroTarea()
    {
    	header('Content-Type: application/json');
    	
    	
    	if ($_POST['Evt_TituloEvento'] == '') {
			$error['Evt_TituloEvento'] = 'Ingrese un titulo.';
		}
		
		if($_POST['Evt_Fecha'] == "on"){
			
			if($_POST['Evt_FechaEventoInicio'] == ''){
				$error['Evt_FechaEventoInicio'] = 'Ingrese la fecha y hora';
			}
		
			if($_POST['Evt_FechaEventoFinal'] == ''){
				$error['Evt_FechaEventoFinal'] = 'Ingrese la fecha y hora';
			}	
			
		}
		
		if($_POST['Evt_DetalleEvento'] == ''){
			$error['Evt_DetalleEvento'] = 'Ingrese el detalle del evento';
		}
		
		
		if (count($error) > 0) {
			echo json_encode(['status' => STATUS_FAIL, 'error' => $error]);
			exit();
		}
		
		
		if($_POST['Evt_Usuario'] != ''){
			
			$usuarios = implode(',',$_POST['Evt_Usuario']);
		}else{
			
			$sql = new Fw_Ds_Select();
    	
    		$sql->from(['per' => TBL_UELMP],array('uelmp_permiso','uelmp_mod_id'),array('uelmp_id'))
    		->joinInner(array('us' => TBL_USUARIO), 'us.usu_id = per.uelmp_usu_id',array('usu_id'))
    		->joinInner(array('pr' => TBL_PERSONA), 'pr.prs_id = us.usu_prs_id',array('prs_id'));
    		
    		if($_POST['Evt_Permiso'] != ''){
    			
    			foreach($_POST['Evt_Permiso'] as $item){
    				$explode = explode('-',$item);
    				$modulo[] = $explode[1];
    				$permiso[] = $explode[0];
    				}
    		}	
    		
    		if($_POST['Evt_Empresa'] != ''){
    			$sql->where('per.uelmp_emp_id in ('.implode(', ',$_POST['Evt_Empresa']).')', array(),false);
    		}
    	
    		if($_POST['Evt_Localidad'] != ''){
    			$sql->where('per.uelmp_loc_id in ('.implode(', ',$_POST['Evt_Localidad']).')', array(),false);
    		}
    		
    		if($_POST['Evt_Modulo'] != ''){
    			$sql->where('per.uelmp_mod_id in ('.implode(', ',$_POST['Evt_Modulo']).')', array(),false);
    		}elseif($_POST['Evt_Permiso'] != ''){
    			$sql->where('per.uelmp_mod_id in ('.implode(', ',$modulo).')', array(),false);
    		}
    		
    		if($_POST['Evt_Permiso'] != ''){
    			$sql->where('per.uelmp_permiso in ('.implode(', ',$permiso).')', array(),false);
    		}
    		
    		$sql->prepare();
    		$rsUsuario = $sql->fetchAll();
    		
    		$filter = [];
    	
	    	foreach($rsUsuario as $item){
				
				if (!in_array($item['prs_id'], $filter)) {
					
					$filter[] = $item['prs_id'];
				}
				
			}
			
			$usuarios = implode(',',$filter);
			
		}
			
			
		
		if($_POST['Evt_Fecha'] == "on"){
			
			$fecha_inicio = DateTime::createFromFormat('d/m/Y H:i:s a', $_POST['Evt_FechaEventoInicio']);
			$fecha_final = DateTime::createFromFormat('d/m/Y H:i:s a', $_POST['Evt_FechaEventoFinal']);
			
			$data = [
				'tar_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
				'tar_prs_id_para' => $usuarios,
				'tar_fecha_registro' =>$fecha_inicio->format("Y-m-d H:i:s"),
				'tar_fecha_limite' => $fecha_final->format('Y-m-d H:i:s'),
				'tar_tipo' => '3',
				'tar_mod_id' => MOD_LISTADO_TAREAS,
				'tar_detalle' => $_POST['Evt_DetalleEvento']
			];
			
		}else{
			
			$data = [
				'tar_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
				'tar_prs_id_para' => $usuarios,
				'tar_fecha_registro' =>(new DateTime())->format("Y-m-d H:i:s"),
				'tar_tipo' => '3',
				'tar_mod_id' => MOD_LISTADO_TAREAS,
				'tar_detalle' => $_POST['Evt_DetalleEvento']
			];
		}
		
		
		
			
		$tblTarea = new Tareas_Ds_Tarea();
		
		$idTarea = $tblTarea->insert($data);
		
		if ($idTarea) {
	            if ($_POST['NI_fileArchivoNombreUpload'] != '' && $_POST['NI_fileArchivoExtUpload'] != '' && $_POST['NI_fileArchivoTmp'] != '') {
	                $dataTareaArchivoAdjunto = [
	                    'tara_tar_id'            => $idTarea,
	                    'tara_nombre'            => $_POST['NI_fileArchivoNombreUpload'],
	                    'tara_extencion'         => $_POST['NI_fileArchivoExtUpload'],
	                    'tara_fecha_registro'    => (new DateTime())->format("Y-m-d"),
	                    'tara_hora_registro'     => (new DateTime())->format("H:i:s")
	                ];
	
	                $tblTareaArchivoAdjunto = new Tareas_Ds_TareaArchivoAdjunto();
	
	                $idTareaArchivoAdjunto = $tblTareaArchivoAdjunto->insert($dataTareaArchivoAdjunto);
	
	                if ($idTareaArchivoAdjunto) {
	                    @rename(DATA_DIR . DS . 'file' . DS . 'tmp' . DS . $_POST['NI_fileArchivoTmp'], DATA_DIR . DS . 'file' . DS . 'tarea_archivo_adjunto' . DS . 'tara_' . $idTareaArchivoAdjunto . '.' . $_POST['NI_fileArchivoExtUpload']);
	                }
	            }
	
	        }

    	
    	
    	$response = ['status' => STATUS_OK];
		echo json_encode($response);
		exit();
        
    }
    
    
    public function cargarAdjuntoItem()
    {
        header('Content-Type: application/json');

        $strRandom = strtolower(bmgRandomString('6'));

        $file = [];

        $archivo = new Upload($_FILES['NI_fileAdjunto']);

        if ($archivo->uploaded) {
            $archivo->file_new_name_body = $strRandom;
            $archivo->file_new_name_ext = $archivo->file_src_name_ext;
            $archivo->process(DATA_DIR . DS . 'file' . DS . 'tmp');

            if ($archivo->processed) {
                $file = [
                    'nombre' => $archivo->file_src_name_body,
                    'extencion' => $archivo->file_src_name_ext,
                    'file' => $strRandom . '.' . $archivo->file_src_name_ext
                ];

                $archivo->Clean();
            }
        }

        echo json_encode($file);
    }
    
    public function descargarAdjuntoItem()
	{
		
			if($_POST['idAdjunto'] != '')
			{
				$tblTareaArchivoAdjunto = new Tareas_Ds_TareaArchivoAdjunto();

				$rsTareaArchivoAdjunto = $tblTareaArchivoAdjunto->getRow(['tara_id' => $_POST['idAdjunto']]);

				if($rsTareaArchivoAdjunto !== FALSE)
				{
					if(file_exists(DATA_DIR.DS.'file'.DS.'tarea_archivo_adjunto'.DS.'tara_'.$rsTareaArchivoAdjunto['tara_id'].'.'.$rsTareaArchivoAdjunto['tara_extencion']))
					{
					header('Content-Description: File Transfer');
				    header('Content-Type: application/octet-stream');
				    header('Content-Disposition: attachment; filename="'. 'tara_'.$rsTareaArchivoAdjunto['tara_id'].'_'.$rsTareaArchivoAdjunto['tara_nombre'].'.'.$rsTareaArchivoAdjunto['tara_extencion'].'"');
				    header('Content-Transfer-Encoding: binary');
				    header('Cache-Control: must-revalidate');
				    header('Content-Length: '.filesize(DATA_DIR.DS.'file'.DS.'tarea_archivo_adjunto'.DS.'tara_'.$rsTareaArchivoAdjunto['tara_id'].'.'.$rsTareaArchivoAdjunto['tara_extencion']));
						
						try
						{
							$page = file_get_contents(DATA_DIR.DS.'file'.DS.'tarea_archivo_adjunto'.DS.'tara_'.$rsTareaArchivoAdjunto['tara_id'].'.'.$rsTareaArchivoAdjunto['tara_extencion']);
							echo $page;
							header('Set-Cookie: fileDownload=true; path=/');
						}
						catch(Exception $e)
						{
							header('Set-Cookie: fileDownload=false; path=/');	
						}
					  exit();
					}
				}
			}
		}
		
	public function eliminarAdjuntoItem()
    {
        header('Content-Type: application/json');

        $status = 1;

        if ($_POST['idAdjunto'] != '') {
            //$arrFileInfo = explode(':', $_POST['fileNames']);

            $tblNoticiaDetalleAdjunto = new Noticias_Ds_NoticiaDetalleAdjunto();

            $rsNoticiaDetalleAdjunto = $tblNoticiaDetalleAdjunto->getRow(['nda_id' => $_POST['idAdjunto']]);

            if ($rsNoticiaDetalleAdjunto !== FALSE) {
                $tblNoticiaDetalleAdjunto->update(['nda_eliminado' => 1], ['conditions' => 'nda_id = ?', 'bind' => $_POST['idAdjunto']]);

                $status = 2;
            }
            //var_dump($rsHelpdeskIncidenciaAdjunto);
        }

        echo json_encode(['status' => $status]);
    }
    
    public function removeAdjuntoItem(){
    	
    	 header('Content-Type: application/json');
    	
    	
    }
    
    
    public function addStarTarea(){
    	
    	header('Content-Type: application/json');
    	
    	$tblTarea = new Tareas_Ds_Tarea();
    	
    	$rsTarea = $tblTarea->update(['tar_star' => 1],['conditions' => 'tar_id = ?', 'bind' => $_POST['idTarea']]);
    	
    	if($rsTarea){
    		
    		$response = ['status' => STATUS_OK];
			echo json_encode($response);
			exit();
    		
    	}
    	
    }
    
    public function deleteStarTarea(){
    	
    	header('Content-Type: application/json');
    	
    	$tblTarea = new Tareas_Ds_Tarea();
    	
    	$rsTarea = $tblTarea->update(['tar_star' => 0],['conditions' => 'tar_id = ?', 'bind' => $_POST['idTarea']]);
    	
    	if($rsTarea){
    		
    		$response = ['status' => STATUS_OK];
			echo json_encode($response);
			exit();
    		
    	}
    	
    }
    
    public function deleteTarea(){
    	
    	header('Content-Type: application/json');
    	
    	$tblTarea = new Tareas_Ds_Tarea();
    	
    	$rsTarea = $tblTarea->update(['tar_eliminado' => 1],['conditions' => 'tar_id = ?', 'bind' => $_POST['idTarea']]);
    	
    	if($rsTarea){
    		
    		$response = ['status' => STATUS_OK];
			echo json_encode($response);
			exit();
    		
    	}
    }

}
