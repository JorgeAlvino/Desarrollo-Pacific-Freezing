<?php

class Helpdesk_Fe_Svc_ProcesosListadoActivos
{
	public function listadoActivos(){
		
		$callback = $_GET['callback'];

        if ($_POST['params'] != '') {
            $params = json_decode($_POST['params']);
        }
        
        $tblActivos = new Helpdesk_Ds_Activos();
        
        $rsActivos = $tblActivos->listadoActivos();
        
        if (count($rsActivos['rs']) > 0) {
            foreach ($rsActivos['rs'] as $key => $item) {
            	
            	$detalle = '<a class="ui green basic label icon btnActivo" data-content="Revisar el Activo" data-variation="green small" id="btnActivo" data-activo="'.$item['cmpt_act_id'].'"> 
            					<i class="eye icon"></i>
            				</a>
            				<a class="ui teal basic label icon btnReparacionesActivo" data-content="Revisar el Historial de reparaciones" data-variation="teal small" id="btnReparacionesActivo" data-activo="'.$item['cmpt_act_id'].'" data-name="'.$item['cmpt_act_marca'].' - '.$item['cmpt_act_modelo'].' - '.$item['cmpt_act_serie'].'">
            					<i class="tools icon"></i>
            				</a>
            				<a class="ui red basic label icon btnEliminarActivo" data-content="Eliminar el activo" data-variation="red small" id="btnEliminarActivo" data-activo="'.$item['cmpt_act_id'].'" data-name="'.$item['cmpt_act_marca'].' - '.$item['cmpt_act_modelo'].' - '.$item['cmpt_act_serie'].'">
            					<i class="trash icon"></i>
            				</a>';
            	
            	$listaActivos[] = [
            		'cmpt_act_detalle'	=> $detalle,
                	'cmpt_act_id'		=> $item['cmpt_act_id'],
                	'cmpt_descripcion'	=> $item['cmpt_descripcion'],
                	'cmpt_act_marca'	=> $item['cmpt_act_marca'],
                	'cmpt_act_modelo'	=> $item['cmpt_act_modelo'],
                	'cmpt_act_serie'	=> $item['cmpt_act_serie'],
                	'cmpt_act_serie'	=> $item['cmpt_act_serie'],
                	'cmpt_act_prov_ruc'	=> $item['cmpt_act_prov_ruc'],
                	'cmpt_act_estado'	=> ($item['cmpt_act_estado'] != 0) ? 'Nuevo' : 'En uso',
                	'cmpt_act_emp_id'	=> $item['emp_abreviatura'],
                	'cmpt_act_loc_id'	=> $item['loc_nombre'],
                	'cmpt_act_area_id'	=> $item['ema_area'],
                	'cmpt_act_prs_id'	=> $item['prs_nombres'].' '.$item['prs_apellido_paterno'],
                	'cmpt_act_cmpt_id'	=> $item['cmpt_act_cmpt_id'],
                	'cmpt_act_fecha_created_'	=> $item['cmpt_act_fecha_created_'],
                	'cmpt_act_fecha_updated_'	=> $item['cmpt_act_fecha_updated_']
                ];
            	
            }
        }
    
        
        $response = array('data' => $listaActivos);

        echo $callback . '(' . json_encode($response) . ')';
        
	}
	
	public function selectActivo(){
		
		header('Content-Type: application/json');
		
		$tblActivo = new Helpdesk_Ds_Activos();
		
		$rsActivo = $tblActivo->getRow(['cmpt_act_id' => $_POST['id']]);
		
		if(!$rsActivo){
			
			echo json_encode(['status' => 1, 'error' => 'No se encontro el Activo']);
			exit();
		}
		
		$tblComponente = new Helpdesk_Ds_Componente();
		
		$rsComponente = $tblComponente->getRow(['cmpt_id' => $rsActivo['cmpt_act_cmpt_id']]);
		
		$tblEmpresa = new Empresas_Ds_Empresa();
		
		$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsActivo['cmpt_act_emp_id']]);
		
		$tblLocalidad = new Main_Ds_Localidad();
		
		$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsActivo['cmpt_act_loc_id']]);
		
		$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
		
		$rsEmpresaArea = $tblEmpresaArea->getRow(['ema_id' => $rsActivo['cmpt_act_area_id']]);
		
		$tblPersona = new Personas_Ds_Persona();
		
		$rsPersona = $tblPersona->getRow(['prs_id' => $rsActivo['cmpt_act_prs_id']]);
		
		$tblActivoFileAdjunto = new Helpdesk_Ds_ActivosFileAdjunto();
		
		$rsActivoFilesAdjunto = $tblActivoFileAdjunto->getAll(['cmpt_act_file_cmpt_act_id' => $rsActivo['cmpt_act_id'], 'cmpt_act_file_eliminado' => 0]);
		
		$tblActivoImageAdjunto = new Helpdesk_Ds_ActivosImageAdjunto();
		
		$rsActivoImageAdjunto = $tblActivoImageAdjunto->getAll(['cmpt_act_image_cmpt_act_id' => $rsActivo['cmpt_act_id'], 'cmpt_act_image_eliminado' => 0]);
		
		echo json_encode([
			'status' => 2, 
			'success' => 'Activo encontrado', 
			'activo' => $rsActivo, 
			'componente' => $rsComponente, 
			'empresa' => $rsEmpresa,
			'localidad' => $rsLocalidad,
			'area' => $rsEmpresaArea,
			'persona' => $rsPersona,
			'activo_file' => $rsActivoFilesAdjunto,
			'activo_image' => $rsActivoImageAdjunto]);
		
	}
	

	
    public function listadoComponentes()
    {
        header('Content-Type: application/json');
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
        ->from(['_cmpt' => TBL_COMPONENTE]);
        
        if($_GET['q'] != ''){
        $sql->where('_cmpt.cmpt_descripcion like "%'.$_GET['q'].'%"', array(), false);	
        }
        
        $sql->prepare();
        
        echo json_encode(['status' => 2, 'componentes'=> $sql->fetchAll(), 'count' => count($sql->fetchAll())]);
        
    }

    public function nuevoComponente(){
    	
    	 header('Content-Type: application/json');
    	 
    	 $tblComponente = new Helpdesk_Ds_Componente();
    	 
    	 $data = [
    	 	'cmpt_codigo' => 'new_cmpt',
    	 	'cmpt_descripcion' => $_POST['_element']
    	 	];
    	 	
    	 $rsComponente = $tblComponente->insert($data);
    
    	 if($rsComponente){
    	 	 $response = ['status' => 2];
    	 }else{
    	 	 $response = ['status' => 1];
    	 }
    	 
    	echo json_encode($response);
        
        exit();
    }
    
    public function actualizarComponente(){
    	
    	header('Content-Type: application/json');
    	
    	$tblComponente = new Helpdesk_Ds_Componente();
    	
    	$rsComponente = $tblComponente->update(['cmpt_estado' => ($_POST['_estado'] != "true") ? 0 : 1 ], ['conditions' => 'cmpt_id = ?', 'bind' => [$_POST['_id']]]);
    	
    	if($rsComponente){
    	 	 $response = ['status' => 2];
    	 }else{
    	 	 $response = ['status' => 1];
    	 }
    	 
    	echo json_encode($response);
        
        exit();
    	
    }
    
    
    public function listadoEmpresasActivos(){
    	header('Content-Type: application/json');
    	
    	$sql = new Fw_Ds_Select();
    	
    	$sql->from(['eo' => TBL_EMPRESA_ORGANIZACION],array('emo_id','emo_emp_id','emo_organizacion','emo_loc_id'))
    		->joinInner(array('em' => TBL_EMPRESA), 'em.emp_id = eo.emo_emp_id',array('emp_id','emp_nombre'))
    		->where('em.emp_estado = 1',array(),false)
			->where('eo.emo_estado = 1', array(),false);
			
		if($_POST['idLocalidad'] != ''){
			
			$sql->where('eo.emo_loc_id in ('.$_POST['idLocalidad'].')', array(),false);
				
    	}
			
		$sql->prepare();
		$rsEmpresas = $sql->fetchAll();
		
		
		$data = [];
		foreach($rsEmpresas as $item){
			
			if (!in_array(['emp_id' => $item['emp_id'],'emp_nombre' => $item['emp_nombre']], $data)) {
    				$data[] = ['emp_id' => $item['emp_id'],'emp_nombre' => $item['emp_nombre']];
			}
			
		}
		
    	echo json_encode(['status' => 2, 'empresas' => $data]);
    }
    
    public function listadoLocalidadesActivos(){
    	header('Content-Type: application/json');
    	
    	$sql = new Fw_Ds_Select();
    	
    	$sql->from(['eo' => TBL_EMPRESA_ORGANIZACION],array('emo_id','emo_emp_id','emo_organizacion','emo_loc_id'))
    		->joinInner(array('loc' => TBL_LOCALIDAD), 'loc.loc_id = eo.emo_loc_id',array('loc_id','loc_nombre'))
			->where('eo.emo_estado = 1', array(),false);
			
		if($_POST['idEmpresa'] != ''){
			
			$sql->where('eo.emo_emp_id in ('.$_POST['idEmpresa'].')', array(),false);
				
    	}
			
		$sql->prepare();
		$rsEmpresasOrganizacion = $sql->fetchAll();
		
		$data = [];
		foreach($rsEmpresasOrganizacion as $item){
			
			if (!in_array(['loc_id' => $item['loc_id'],'loc_nombre' => $item['loc_nombre']], $data)) {
    				$data[] = ['loc_id' => $item['loc_id'],'loc_nombre' => $item['loc_nombre']];
			}
			
		}
		
    	echo json_encode(['status' => 2, 'localidades' => $data]);
    }
    
    public function listadoAreasActivos(){
    	header('Content-Type: application/json');
		
		$sql = new Fw_Ds_Select();
		
		$sql->select()
		->from(['_em' => TBL_EMPRESA_AREA]);
		
		if($_GET['q'] != ''){
		$sql->where('_em.ema_area like "%'.$_GET['q'].'%"', array(), false);	
		}
		
		$sql->prepare();
    	
    	echo json_encode(['status' => 2, 'areas' => $sql->fetchAll()]);
    }
    
    public function listadoUsuariosActivos(){
    	
    	header('Content-Type: application/json');
    	
    	$sql = new Fw_Ds_Select();
    	
    	$sql->select()
    	->from(['per' => TBL_PERSONA],['prs_id', 'prs_nombres' => 'concat_ws(" - ", concat_ws(" ", per.prs_nombres,per.prs_apellido_paterno),per.prs_doi_numero)'])
    	->joinLeft(['_phe' => TBL_PERSONA_EMPRESA], '_phe.phe_prs_id = per.prs_id', ['phe_id'])
    	->joinLeft(['_prl' => TBL_PERSONA_LOCALIDAD],'_prl.prl_prs_id = per.prs_id',['prl_id'])
    	
    	->where('_phe.phe_principal = 1', [], false)
    	
    	->where('_prl.prl_presente = 1', [], false)
    	->where('_phe.phe_emp_id = :empresa', ['empresa' => $_POST['_emp']], true)
    	->where('_prl.prl_loc_id = :localidad', ['localidad' => $_POST['_loc']], true)
    	->where('per.prs_estado = 1', array(), false);
    	
    	if($_GET['q'] != ''){
    		
    		$sql->where('per.prs_nombres like "%'.$_GET['q'].'%" or per.prs_apellido_paterno like "%'.$_GET['q'].'%" or per.prs_doi_numero like "%'.$_GET['q'].'%"', array(), false);
    	}
    	
    	$sql->prepare();
    	
    	echo json_encode(['status' => 2, 'personas' => $sql->fetchAll()]);
    	
    }
    
    
    public function verificarEmpresa()
	{
		header('Content-Type: application/json');

		$status = 1;
		$rsEmpresa = '';
		$error = '';

		if ($_POST['ruc'] == '') {
			$error = 'Ingrese el RUC';
		}
		$rsEmpresa = ruc($_POST['ruc']);
		if ($rsEmpresa != '') {
			$status = 2;
		} else {
			$error = 'RUC no encontrado';
		}

		echo json_encode(['status' => $status, 'data' => $rsEmpresa->data, 'error' => $error]);
	}
    
    public function RegistrarActivo(){
    	
    	header('Content-Type: application/json');
    	
    	$datos = json_decode($_POST['data']);
    	
    	$nuevos = json_decode($_POST['new']);

    	$data = [];
    	
    	$file = [];
    	
    	$img = [];
    	
    	foreach($datos as $key => $item){
    		
    		if($key == 'cmpt_act_file_nombre' || $key == 'cmpt_act_file_extencion' || $key == 'cmpt_act_file_temp'){
    			
    			$file[$key] = $item;
    			
    		}elseif($key == 'cmpt_act_image_nombre' || $key == 'cmpt_act_image_extencion' || $key == 'cmpt_act_image_temp'){
    			
    			$img[$key] = $item;
    			
    		}else{
    			
    			$data[$key] = $item;
    		}
    		
    	}
    	
    	$data['cmpt_act_caracteristicas'] = json_encode($nuevos);
    	
    	$data['cmpt_act_prs_id_creador'] = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];
    	
    	$tblActivo = new Helpdesk_Ds_Activos();
    	
    	$rsActivo = $tblActivo->getRow(['cmpt_act_id' => $data['cmpt_act_id']]);
    	
    	if($rsActivo){
    		
    		$tblActivo->update($data,['conditions' => 'cmpt_act_id = ?', 'bind' => [$data['cmpt_act_id']]]);
    		
    		$rsActivo = $rsActivo['cmpt_act_id'];
    		
    	}else{
    		unset($data['cmpt_act_id']);
    		
    		$rsActivo = $tblActivo->insert($data);
    	}
    	
    	if($rsActivo){
    		
    		if($file['cmpt_act_file_temp'] != ''){
    			
    			$tblActivosFileAdjunto = new Helpdesk_Ds_ActivosFileAdjunto();
    		
    			$explode_file_temp = explode(',', $file['cmpt_act_file_temp']);
    			$explode_file_name = explode(',', $file['cmpt_act_file_nombre']);
    			$explode_file_ext = explode(',', $file['cmpt_act_file_extencion']);

    			foreach($explode_file_temp as $key => $file){
    				
    				$data = [
    					'cmpt_act_file_cmpt_act_id' => $rsActivo,
    					'cmpt_act_file_temp' => $explode_file_temp[$key],
    					'cmpt_act_file_nombre' => $explode_file_name[$key],
    					'cmpt_act_file_extencion' => $explode_file_ext[$key]
    					];
    				
    				$rsActivosFileAdjunto = $tblActivosFileAdjunto->insert($data);
    			
    				if($rsActivosFileAdjunto){
    				
    					@rename(DATA_DIR . DS . 'tmp' . DS . $explode_file_temp[$key].'.'.$explode_file_ext[$key], DATA_DIR . DS . 'activos' . DS . 'activo_file' . DS . 'cmpt_act_file_' . $rsActivosFileAdjunto . '.' . $explode_file_ext[$key]);
    				
    				}
    			
    			}
    			
    		}
    		
    		if($img['cmpt_act_image_temp'] != ''){
    			
    			$tblActivosImageAdjunto = new Helpdesk_Ds_ActivosImageAdjunto();
    		
    			$explode_image_temp = explode(',', $img['cmpt_act_image_temp']);
    			$explode_image_name = explode(',', $img['cmpt_act_image_nombre']);
    			$explode_image_ext = explode(',', $img['cmpt_act_image_extencion']);

    			foreach($explode_image_temp as $key => $img){
    				
    				$data = [
    					'cmpt_act_image_cmpt_act_id' => $rsActivo,
    					'cmpt_act_image_temp' => $explode_image_temp[$key],
    					'cmpt_act_image_nombre' => $explode_image_name[$key],
    					'cmpt_act_image_extencion' => $explode_image_ext[$key]
    					];
    				
    				$rsActivosImageAdjunto = $tblActivosImageAdjunto->insert($data);
    				
    				if($rsActivosImageAdjunto){
    				
    					@rename(DATA_DIR . DS . 'tmp' . DS . $explode_image_temp[$key].'.'.$explode_image_ext[$key], DATA_DIR . DS . 'activos' . DS . 'activo_image' . DS . 'cmpt_act_image_' . $rsActivosImageAdjunto . '.' . $explode_image_ext[$key]);
    				
    				}
    			
    			}
    			
    		}
    		
    	}
    	
		echo json_encode( ($rsActivo) ? ['status' => 2, 'activo' => $rsActivo] : ['status' => 1] );
    	
    }
    
    public function listadoActivosGet()
    {
        header('Content-Type: application/json');
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
        ->from(['_cmpt_act' => TBL_COMPONENTE_ACTIVO],['cmpt_act_id','cmpt_act_nombre' => 'concat_ws(" - ", cmpt_act_marca, cmpt_act_modelo, cmpt_act_serie )']);
        
        if($_GET['q'] != ''){
        	
        $sql->where('_cmpt_act.cmpt_act_marca like "%'.$_GET['q'].'%" or _cmpt_act.cmpt_act_modelo like "%'.$_GET['q'].'%" or _cmpt_act.cmpt_act_serie like "%'.$_GET['q'].'%"', array(), false);
        
        }
        
        $sql->prepare();
        
        echo json_encode(['status' => 2, 'componentes'=> $sql->fetchAll()]);
        
    }
    
    
    public function registrarAccionActivo(){
    	
    	header('Content-Type: application/json');
    	
    	$tblActivoHistorial = new Helpdesk_Ds_ActivosHistorial();
    	
    	if($_POST['_accion'] == 0){
    		
    		$rsActivoHistorial = $tblActivoHistorial->getRow(['cmpt_act_hst__cmpt_act_id' => $_POST['_activo'] ,'cmpt_act_hst_tipo' => $_POST['_accion']]);
    		
    		if($rsActivoHistorial){
    		
    			echo json_encode(['status' => 1, 'error' => 'Ya existe la accion de registro en el historial de este activo.']);
    			exit();
    			
    		}
    		
    	}
    	
    	$rsActivoHistorial = $tblActivoHistorial->getRow(['cmpt_act_hst_id' => $_POST['_id']]);
    	
    	if($rsActivoHistorial){
    		
    		$tblActivoHistorial->update(['cmpt_act_hst_observacion' => $_POST['_detalle']],['conditions' => 'cmpt_act_hst_id = ?', 'bind' => [$rsActivoHistorial['cmpt_act_hst_id']]]);
    		
    		$rsActivoHistorial = $rsActivoHistorial['cmpt_act_hst_id'];
    		
    	}else{
    		
    		$rsActivoHistorial = $tblActivoHistorial->insert([
    			'cmpt_act_hst__cmpt_act_id' => $_POST['_activo'], 
    			'cmpt_act_hst_tipo' => $_POST['_accion'],
    			'cmpt_act_hst_observacion' => $_POST['_detalle'],
    			'cmpt_act_hst__prs_id_creador' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
    		]);
    	
    		
    	}
    	
    	if($rsActivoHistorial){
    		
    		if($_POST['_file_File'] != ''){
    			
    			$tblActivosHistorialFileAdjunto = new Helpdesk_Ds_ActivosHistorialFileAdjunto();
    		
    			$explode_file_temp = explode(',', $_POST['_file_File']);
    			$explode_file_name = explode(',', $_POST['_file_Name']);
    			$explode_file_ext = explode(',', $_POST['_file_Ext']);

    			foreach($explode_file_temp as $key => $file){
    				
    				$data = [
    					'cmpt_act_hst_file__cmpt_act_hst_id' => $rsActivoHistorial,
    					'cmpt_act_hst_file_temp' => $explode_file_temp[$key],
    					'cmpt_act_hst_file_nombre' => $explode_file_name[$key],
    					'cmpt_act_hst_file_extencion' => $explode_file_ext[$key]
    					];
    				
    				$rsActivosHistorialFileAdjunto = $tblActivosHistorialFileAdjunto->insert($data);
    			
    				if($rsActivosHistorialFileAdjunto){
    				
    					@rename(DATA_DIR . DS . 'tmp' . DS . $explode_file_temp[$key] .'.'.$explode_file_ext[$key], DATA_DIR . DS . 'activos'. DS . 'activo_historial_file' . DS . 'cmpt_act_hist_file_' . $rsActivosHistorialFileAdjunto . '.' . $explode_file_ext[$key]);
    				
    				}
    			
    			}
    			
    		}
    		
    		if($_POST['_img_File'] != ''){
    			
    			$tblActivosHistorialImageAdjunto = new Helpdesk_Ds_ActivosHistorialImageAdjunto();
    		
    			$explode_image_temp = explode(',', $_POST['_img_File']);
    			$explode_image_name = explode(',', $_POST['_img_Name']);
    			$explode_image_ext = explode(',', $_POST['_img_Ext']);

    			foreach($explode_image_temp as $key => $img){
    				
    				$data = [
    					'cmpt_act_hst_img__cmpt_act_hst_id' => $rsActivoHistorial,
    					'cmpt_act_hst_img_temp' => $explode_image_temp[$key],
    					'cmpt_act_hst_img_nombre' => $explode_image_name[$key],
    					'cmpt_act_hst_img_extencion' => $explode_image_ext[$key]
    					];
    				
    				$rsActivosHistorialImageAdjunto = $tblActivosHistorialImageAdjunto->insert($data);
    				
    				if($rsActivosHistorialImageAdjunto){
    				
    					@rename(DATA_DIR . DS . 'tmp' . DS . $explode_image_temp[$key].'.'. $explode_image_ext[$key], DATA_DIR . DS . 'activos' . DS . 'activo_historial_image' . DS . 'cmpt_act_hist_image_' . $rsActivosHistorialImageAdjunto . '.' . $explode_image_ext[$key]);
    				
    				}
    			
    			}
    			
    		}
    		
    	
    		echo json_encode(['status' => 2, 'success' => 'Registro de accion completa']);
    		exit();
    	}
    	
    	echo json_encode(['status' => 1, 'success' => 'Hubo un error en el registro de la accion.']);
    	exit();
    	
    }
    
    public function historialActivo(){
    	
    	header('Content-Type: application/json');
    	
    	$tblActivoHistorial = new Helpdesk_Ds_ActivosHistorial();
    	
    	$rsActivoHistorial = $tblActivoHistorial->getAll(['cmpt_act_hst__cmpt_act_id' => $_POST['_activo']]);
    	
    	if(count($rsActivoHistorial) == 0){
    		
    		echo json_encode(['status' => 1, 'error' => 'No existe registros de acciones en el activo']);
    		exit();
    	}
    	
    	foreach($rsActivoHistorial as $key => $activoHistorial){
    		
    		if($activoHistorial['cmpt_act_hst_tipo'] == 0){
    			
    			$tblActivosImageAdjunto = new Helpdesk_Ds_ActivosImageAdjunto();
    			
    			$rsActivoHistorial[$key]['img_activo'] = $tblActivosImageAdjunto->getRow(['cmpt_act_image_cmpt_act_id' => $activoHistorial['cmpt_act_hst__cmpt_act_id'], 'cmpt_act_image_eliminado' => 0]);
    			
    		}
    		
    		if($activoHistorial['cmpt_act_hst_tipo'] == 1){
    			
    			$tblActivosHistorialImageAdjunto = new Helpdesk_Ds_ActivosHistorialImageAdjunto();
    			
    			$rsActivoHistorial[$key]['img_historial'] = $tblActivosHistorialImageAdjunto->getRow(['cmpt_act_hst_img__cmpt_act_hst_id' => $activoHistorial['cmpt_act_hst_id'], 'cmpt_act_hst_img_eliminado' => 0]);
    		}
    		
    	}
    	
    	$tblActivo = new Helpdesk_Ds_Activos();
    	
    	$rsActivo = $tblActivo->getRow(['cmpt_act_id' => $_POST['_activo']]);
    	
    	$tblEmpresa = new Empresas_Ds_Empresa();
    	
    	$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsActivo['cmpt_act_emp_id']]);
    	
    	$tblLocalidad = new Main_Ds_Localidad();
    	
    	$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsActivo['cmpt_act_loc_id']]);
    	
    	echo json_encode(['status' => 2, 'acciones' => $rsActivoHistorial, 'activo' => $rsActivo, 'empresa' => $rsEmpresa, 'localidad' => $rsLocalidad]);
    	exit();
    	
    }
    
    public function selectActivoHistorial(){
		
		header('Content-Type: application/json');
		
		$tblActivoHistorial = new Helpdesk_Ds_ActivosHistorial();
		
		$rsActivoHistorial = $tblActivoHistorial->getRow(['cmpt_act_hst_id' => $_POST['_activoHistorial']]);
		
		$tblActivo = new Helpdesk_Ds_Activos();
    	
    	$rsActivo = $tblActivo->getRow(['cmpt_act_id' => $rsActivoHistorial['cmpt_act_hst__cmpt_act_id']]);
		
		$tblActivosHistorialFileAdjunto = new Helpdesk_Ds_ActivosHistorialFileAdjunto();
		
		$rsActivosHistorialFileAdjunto = $tblActivosHistorialFileAdjunto->getAll(['cmpt_act_hst_file__cmpt_act_hst_id' => $_POST['_activoHistorial'], 'cmpt_act_hst_file_eliminado' => 0]);
		
		$tblActivosHistorialImageAdjunto = new Helpdesk_Ds_ActivosHistorialImageAdjunto();
		
		$rsActivosHistorialImageAdjunto = $tblActivosHistorialImageAdjunto->getAll(['cmpt_act_hst_img__cmpt_act_hst_id' => $_POST['_activoHistorial'], 'cmpt_act_hst_img_eliminado' => 0]);
		
		
		echo json_encode(['status' => 2,'activo' => $rsActivo, 'activoHistorial' => $rsActivoHistorial, 'activoHistorialFile' => $rsActivosHistorialFileAdjunto, 'activoHistorialImage' => $rsActivosHistorialImageAdjunto]);
		exit();
		
	}
	
	
	public function eliminarActivo(){
		
		header('Content-Type: application/json');
		
		$tblActivo = new Helpdesk_Ds_Activos();
		
		$rsActivo = $tblActivo->getRow(['cmpt_act_id' => $_POST['_activo']]);
		
		if(!$rsActivo){
			
			echo json_encode(['status' => 1, 'error' => 'No se encontro el activo a eliminar']);
			exit();
		}
		
		$tblActivo->update(['cmpt_act_eliminado' => 1],['conditions' => 'cmpt_act_id = ?', 'bind' => [$rsActivo['cmpt_act_id']]]);
		
		echo json_encode(['status' => 2, 'success' => 'Se elimino el activo correctamente.']);
		exit();
		
	}
	
    
    
    
     public function cargarArchivos()
    {
        header('Content-Type: application/json');
        
        foreach($_FILES as $file){
        	
        	$archivo = new Upload($file);
        	
        }
		
        $strRandom = strtolower(bmgRandomString('8'));
        
        $date = new DateTime('now');

        $file = [];
        
        if ($archivo->uploaded) {
            $archivo->file_new_name_body = $archivo->file_src_pathname.'-'.$date->format('YmdHis');
            $archivo->file_new_name_ext = $archivo->file_src_name_ext;
            $archivo->process(DATA_DIR . DS . 'file' . DS . 'tmp');

            if ($archivo->processed) {
                $file = [
                    'nombre' => $archivo->file_src_name,
                    'extencion' => $archivo->file_src_name_ext,
                    'file' => $archivo->file_src_pathname
                ];

                $archivo->Clean();
            }
        }

        echo json_encode($file);
    }
    
    
    public function removerArchivos(){
    	
    	header('Content-Type: application/json');
    	
    	echo json_encode(['status' => 2]);
    }
    
    
       
    
    public function removerFileComponente()
	{
		
		if ($_POST['fileNames'] !== '') {
			if (file_exists(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['fileNames'])) {
				unlink(DIR_DOCUMENTOS_FILES_TMP . DS . $_POST['fileNames']);
				unset($_SESSION['_prepareDocumento']['archivo']);
			}
		}
	}
    
	
	public function eliminarArchivoActivo(){
		header('Content-Type: application/json');
		
		if($_POST['_type'] == 1){
			
			$tblActivosFileAdjunto = new Helpdesk_Ds_ActivosFileAdjunto();
			$rsActivosArchivoAdjunto = $tblActivosFileAdjunto->getRow(['cmpt_act_file_id' => $_POST['_id']]);
		}
		
		if($_POST['_type'] == 2){
			
			$tblActivosImageAdjunto = new Helpdesk_Ds_ActivosImageAdjunto();
			$rsActivosArchivoAdjunto = $tblActivosImageAdjunto->getRow(['cmpt_act_image_id' => $_POST['_id']]);
		
		}
		
		if($rsActivosArchivoAdjunto){
			
			if($_POST['_type'] == 1){
				
				$tblActivosFileAdjunto->update(['cmpt_act_file_eliminado' => 1],['conditions' => 'cmpt_act_file_id = ?', 'bind' => [$rsActivosArchivoAdjunto['cmpt_act_file_id']]]);
				
				echo json_encode(['status' => 2, 'file' => $rsActivosArchivoAdjunto['cmpt_act_file_nombre']]);
			}
			
			if($_POST['_type'] == 2){
				
				$tblActivosImageAdjunto->update(['cmpt_act_image_eliminado' => 1],['conditions' => 'cmpt_act_image_id = ?', 'bind' => [$rsActivosArchivoAdjunto['cmpt_act_image_id']]]);
				
				echo json_encode(['status' => 2, 'file' => $rsActivosArchivoAdjunto['cmpt_act_image_nombre']]);
			}
			
			exit();
		}
			
		echo json_encode(['status' => 1, 'error' => 'No se encontro la imagen']);
	}
	
	public function eliminarArchivoActivoHistorial(){
		header('Content-Type: application/json');
		
		if($_POST['_type'] == 1){
			
			$tblActivosHistorialFileAdjunto = new Helpdesk_Ds_ActivosHistorialFileAdjunto();
			$rsActivosHistorialArchivoAdjunto = $tblActivosHistorialFileAdjunto->getRow(['cmpt_act_hst_file_id' => $_POST['_id']]);
		}
		
		if($_POST['_type'] == 2){
			
			$tblActivosHistorialImageAdjunto = new Helpdesk_Ds_ActivosHistorialImageAdjunto();
			$rsActivosHistorialArchivoAdjunto = $tblActivosHistorialImageAdjunto->getRow(['cmpt_act_hst_img_id' => $_POST['_id']]);
		
		}
		
		if($rsActivosHistorialArchivoAdjunto){
			
			if($_POST['_type'] == 1){
				
				$tblActivosHistorialFileAdjunto->update(['cmpt_act_hst_file_eliminado' => 1],['conditions' => 'cmpt_act_hst_file_id = ?', 'bind' => [$rsActivosHistorialArchivoAdjunto['cmpt_act_hst_file_id']]]);
				
				echo json_encode(['status' => 2, 'file' => $rsActivosHistorialArchivoAdjunto['cmpt_act_hst_file_nombre']]);
			}
			
			if($_POST['_type'] == 2){
				
				$tblActivosHistorialImageAdjunto->update(['cmpt_act_hst_img_eliminado' => 1],['conditions' => 'cmpt_act_hst_img_id = ?', 'bind' => [$rsActivosHistorialArchivoAdjunto['cmpt_act_hst_img_id']]]);
				
				echo json_encode(['status' => 2, 'file' => $rsActivosHistorialArchivoAdjunto['cmpt_act_hst_img_nombre']]);
			}
			
			exit();
		}
			
		echo json_encode(['status' => 1, 'error' => 'No se encontro la imagen']);
	}
    
    
}