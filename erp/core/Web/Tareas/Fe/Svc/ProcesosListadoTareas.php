<?php

class Tareas_Fe_Svc_ProcesosListadoTareas
{
    public function contenidoVerTarea()
    {
        echo (new Tareas_Fe_Wgt_ContenidoVerTarea())->render();
    }
    
    public function contenidoVerAviso()
	{
		echo (new Tareas_Fe_Wgt_ContenidoVerAviso())->render();
	}
    
    public function crearNuevaTarea()
	{
		echo (new Tareas_Fe_Wgt_CrearNuevaTarea())->render();
	}
	
	public function crearNuevoTag()
	{
		echo (new Tareas_Fe_Wgt_CrearNuevoTag())->render();
	}
	
	public function eliminarTag()
	{
		echo (new Tareas_Fe_Wgt_EliminarTag())->render();
	}

     public function listadoTareas()
    {
        $callback = $_GET['callback'];

        if ($_POST['params'] != '') {
            //$_SESSION['mod_tareas']['listado_tareas']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }
        
        $tblTags = new Tareas_Ds_TareaTag();
        
        $rsTags = $tblTags->getAll(['tart_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'], 'tart_eliminado' => 0]);
        
        $valores = [];
        
        foreach($rsTags as $tag){
        	
        	$valores[$tag['tart_id']] = ['descripcion' => $tag['tart_descripcion'], 'color' => $tag['tart_color']];
        }
		
        $tblTareas = new Tareas_Ds_Tarea();

        $rsTareas = $tblTareas->getListadoTareasPropio($params,$_POST);

        $listaTareas = array();

        if (count($rsTareas['rs']) > 0) {
            foreach ($rsTareas['rs'] as $key => $item) {
            	
            	
            	$seleccion = '<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect label_check_tarea" for="check'.$item['tar_id'].'" id="label_check_tarea">
            					<input type="checkbox" id="check'.$item['tar_id'].'" data-star="'.$item['tar_star'].'" data-tarea="'.$item['tar_id'].'" class="mdl-checkbox__input check_tarea" onclick="checkTarea();">
            					<span class="mdl-checkbox__label"></span>
            				</label>';
            				
            	if($item['tar_star'] != 0){
            		
            		$importante = '<label class="mdl-icon-toggle mdl-js-icon-toggle mdl-js-ripple-effect" for="star'.$item['tar_id'].'" id="label_star">
									<input type="checkbox" id="star'.$item['tar_id'].'" data-tarea="'.$item['tar_id'].'" class="mdl-icon-toggle__input" onclick="star($(this));" checked>
									<i class="mdl-icon-toggle__label material-icons" id="icon_star'.$item['tar_id'].'">star</i>
								</label>';
            	}else{
            		$importante = '<label class="mdl-icon-toggle mdl-js-icon-toggle mdl-js-ripple-effect" for="star'.$item['tar_id'].'" id="label_star" >
									<input type="checkbox" id="star'.$item['tar_id'].'" data-tarea="'.$item['tar_id'].'" class="mdl-icon-toggle__input" onclick="star($(this));">
									<i class="mdl-icon-toggle__label material-icons" id="icon_star'.$item['tar_id'].'">star_outline</i>
								</label>';
            	}
	
				//check_box  - star

				//timer
				//done_all
				
				if($item['tar_tipo'] != 3){
					
					if($item['tar_hito_asignado'] != ''){
						
						
					
						$accion = '<button id="PT_linkVerTarea"  onclick="modal($(this));" data-item="'.$item['tar_item_id'].'" data-subitem="'.$item['tar_sub_item_id'].'" data-modulo="'.$item['tar_mod_id'].'" data-idtarea="' . $item['tar_id'] . '" ';
						
						if($item['tar_emp_id'] != $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'] || $item['tar_loc_id'] != $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']){
							$accion .= 'data-invalid = "1"';
						}
						
						$accion .= 'class="mdl-button mdl-js-button mdl-button--accent" style="color:'.$item['code_color_asignado'].';" ><i class="material-icons">done_all</i>'.$item['hito_asignado'].'';
						$accion .= '</button>';
						
						$fecha_completo = $item['tar_fecha_completado'];
						
					}else{
						
						$accion = '<button id="PT_linkVerTarea"  onclick="modal($(this));" data-item="'.$item['tar_item_id'].'" data-subitem="'.$item['tar_sub_item_id'].'" data-modulo="'.$item['tar_mod_id'].'" data-idtarea="' . $item['tar_id'] . '" ';
						
						if($item['tar_emp_id'] != $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'] || $item['tar_loc_id'] != $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']){
							$accion .= 'data-invalid = "1"';
						}
						
						if($item['tar_tipo'] == 1){
							$accion .= 'class="mdl-button mdl-js-button" ><i class="material-icons">hourglass_empty</i>PENDIENTE' ;	
						}else{
							$accion .= 'class="mdl-button mdl-js-button" ><i class="material-icons">checklist</i>'.$item['hito_creado'].'' ;
						}
						
						
						$accion .= '</button>';
						
						$fechaInicio = new DateTime($item['tar_fecha_registro']);
						$fechaFinal = new DateTime($item['tar_fecha_completado']);
						$diferencia = $fechaInicio->diff($fechaFinal);
						($diferencia->s != '0') ? $fecha_completo = 'Hace '.$diferencia->s.' segundos ':'';
						($diferencia->i != '0') ? $fecha_completo = 'Hace '.$diferencia->i.' minutos ':'';
						($diferencia->h != '0') ? $fecha_completo = 'Hace '.$diferencia->h.' horas ':'';
						($diferencia->d != '0') ? $fecha_completo = 'Hace '.$diferencia->d.' dias ':'';
						($diferencia->m != '0') ? $fecha_completo = 'Hace '.$diferencia->m.' meses ':'';
						($diferencia->y != '0') ? $fecha_completo = 'Hace '.$diferencia->y.' años ':'';
					}
					
				}else{
					
					$accion = '<button id="PT_linkVerTarea"  onclick="aviso($(this));" data-idtarea="' . $item['tar_id'] . '" ';
					
					if($item['tar_estado'] == 0){
						
						
						$fechaInicio = new DateTime($item['tar_fecha_registro']);
						$fechaFinal = new DateTime($item['tar_fecha_completado']);
						$diferencia = $fechaInicio->diff($fechaFinal);
						($diferencia->s != '0') ? $fecha_completo = 'Hace '.$diferencia->s.' segundos ':'';
						($diferencia->i != '0') ? $fecha_completo = 'Hace '.$diferencia->i.' minutos ':'';
						($diferencia->h != '0') ? $fecha_completo = 'Hace '.$diferencia->h.' horas ':'';
						($diferencia->d != '0') ? $fecha_completo = 'Hace '.$diferencia->d.' dias ':'';
						($diferencia->m != '0') ? $fecha_completo = 'Hace '.$diferencia->m.' meses ':'';
						($diferencia->y != '0') ? $fecha_completo = 'Hace '.$diferencia->y.' años ':'';
						
						$accion .= 'class="mdl-button mdl-js-button mdl-button--accent" style="color:'.$item['code_color_asignado'].';"><i class="material-icons">mail_outline</i> MENSAJE NUEVO';
					}else{
						
						$fecha_completo = $item['tar_fecha_completado'];
						$accion .= 'class="mdl-button mdl-js-button mdl-button--accent" style="color:'.$item['code_color_asignado'].';"><i class="material-icons">drafts</i> MENSAJE LEIDO';
					}
					$accion .= '</button>';
					
				}
				
				$detalle = '';
				
				if($item['tar_tipo'] != 3){
					
					$detalle .= '<p style="white-space:nowrap; overflow: hidden; text-overflow: ellipsis;">';
					
					if($item['tar_tags'] != ''){
						
							$explode = explode(',',$item['tar_tags']);
							
							foreach($explode as $tag){
								
								if($valores[$tag] != ''){
									
									$detalle .= '<span class="mdl-chip mdl-chip--deletable" style="background:'.$valores[$tag]['color'].'; color:white; text-shadow: -1px -1px #000;">
												<span class="mdl-chip__text">'.$valores[$tag]['descripcion'].'</span>
												<button type="button" class="mdl-chip__action" data-tag="'.$tag.'" data-tarea="'.$item['tar_id'].'" onclick="deleteTagTarea('.$tag.','.$item['tar_id'].');" style="color:white;"><i class="material-icons">cancel</i></button>
											</span>';
								}
								
								
							}
					}
					
					if($item['tar_tipo'] == 1){
						
						$detalle .= ' <b> '.$item['hito_creado'].'</b> - El usuario '.$item['prs_nombres'].' '.$item['prs_apellido_paterno'].' registro un nuevo proceso.</p>';
						
					}else{
						$detalle .= ' <b> '.$item['hito_creado'].'</b> - El usuario '.$item['prs_nombres'].' '.$item['prs_apellido_paterno'].' terminó el proceso.</p>';
					}
				
					
					
					
					
				}else{
					$detalle .= '<p style="white-space:nowrap; overflow: hidden; text-overflow: ellipsis;">';
					
						if($item['tar_tags'] != ''){
						
							$explode = explode(',',$item['tar_tags']);
							
							foreach($explode as $tag){
								
								if($valores[$tag] != ''){
									
									$detalle .= '<span class="mdl-chip mdl-chip--deletable" style="background:'.$valores[$tag]['color'].'; color:white; text-shadow: -1px -1px #000;">
												<span class="mdl-chip__text">'.$valores[$tag]['descripcion'].'</span>
												<button type="button" class="mdl-chip__action" data-tag="'.$tag.'" data-tarea="'.$item['tar_id'].'" onclick="deleteTagTarea('.$tag.','.$item['tar_id'].');" style="color:white;"><i class="material-icons">cancel</i></button>
											</span>';
								}
								
								
							}
						
					}
					$detalle .= '  <b> NUEVO AVISO </b> - El usuario '.$item['prs_nombres'].' '.$item['prs_apellido_paterno'].' te a enviado un nuevo aviso.</p>';	
					
				}
				
	
                //Módulo

                /*$item['tar_fecha_registro'] = (new DateTime($item['tar_fecha_registro']))->format('d/m/Y g:i a');
                $item['tar_fecha_limite'] = (new DateTime($item['tar_fecha_limite']))->format('d/m/Y g:i a');
                $item['tar_fecha_completado'] = ($item['tar_fecha_completado'] != null) ? (new DateTime($item['tar_fecha_completado']))->format('d/m/Y g:i a') : '';*/

                $listaTareas[] = [
                	'seleccion'			=> $seleccion,
                	'importante'		=> $importante,
                	'creador'			=> '<p style="white-space:nowrap; overflow: hidden; text-overflow: ellipsis;">'.$item['prs_nombres'].' '.$item['prs_apellido_paterno'].'</p>',
                    'tipo'              => $item['prs_nombres'].' '.$item['prs_apellido_paterno'],
                    'detalle'			=> $detalle,
                    'accion'    		=> $accion,
                    'empresa'           => '<p style="white-space:nowrap; overflow: hidden; text-overflow: ellipsis;">'.$item['emp_nombre'].'</p>',
                    'localidad'         => $item['loc_nombre'],
                    'f_creacion'    	=> $item['tar_fecha_registro'],
                    'f_completo'    	=> ($fecha_completo != null) ?  $fecha_completo : '---',
                    'f_vencido'    		=> $item['tar_fecha_limite'],
                    'idTarea'			=> $item['tar_id'],
                    'idTareaItem'		=> $item['tar_item_id'],
                    'idTareaSubItem'	=> $item['tar_sub_item_id']
                ];
            }
        }
        
        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->update(['usu_filter_dashboard' => $_POST['params']], ['conditions' => 'usu_id = ?', 'bind' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		
		
        $response = array('data' => $listaTareas, 'count' => $rsTareas['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }
    
    
    public function pruebaEmpresa(){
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
		
    	
    	
    	echo json_encode(['status' => 2, 'data' => $data]);
    }
    
    public function pruebaLocalidad(){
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
		
    	
    	
    	echo json_encode(['status' => 2, 'data' => $data]);
    }
    
    public function pruebaModulo(){
    	
    	header('Content-Type: application/json');
    	 
    	 $sql = new Fw_Ds_Select();
    	 
    	$sql->from(['md' => TBL_MODULO])
    		 ->where('md.mod_estado = 1')
    		 ->where('md.mod_visible = 0')
    		 ->where('md.mod_padre_id > 0');
    	$sql->prepare();
    	
    	$rsSubmodulos = $sql->fetchAll();
        
        echo json_encode(['status' => 2, 'data' => $rsSubmodulos]);
    }
    
    
    public function pruebaPermiso(){
    	header('Content-Type: application/json');
    	
    	$listaPermisos = [
    			8 => [ 
    				1 => ID_USUARIO_OPERADOR_FORMAT, 
    				2 => ID_USUARIO_ADMINISTRADOR_FORMAT
    				],
    			31 => [
    				1 => ID_USUARIO_ADMINISTRADOR_FORMAT,
    				2 => ID_USUARIO_CONTADOR_FORMAT,
    				3 => ID_USUARIO_ENCARGADO_FORMAT
    				],
    			17 => [
    				1 => ID_USUARIO_OPERADOR_FORMAT,
    				2 => ID_USUARIO_SUPERVISOR_FORMAT,
    				3 => ID_USUARIO_ADMINISTRADOR_FORMAT
    				],
    			25 => [
    				1 => ID_USUARIO_BASICO_FORMAT,
    				2 => ID_USUARIO_SUPERVISOR_FORMAT,
    				3 => ID_USUARIO_SUPERVISOR_ADMINISTRADOR_FORMAT
    				],
    			30 => [
    				1 => ID_USUARIO_BASICO_FORMAT,
    				2 => ID_USUARIO_SUPERVISOR_FORMAT,
    				3 => ID_USUARIO_ADMINISTRADOR_FORMAT
    				],
    			34 => [
    				1 => ID_USUARIO_RECEPCIONISTA_FORMAT,
    				2 => ID_USUARIO_OPERADOR_FORMAT,
    				3 => ID_USUARIO_CONTADOR_FORMAT,
    				4 => ID_USUARIO_GERENCIAL_FORMAT,
    				5 => ID_USUARIO_FINANCIERO_FORMAT,
    				6 => ID_USUARIO_ALMACENERO_FORMAT,
    				7 => ID_USUARIO_ADMINISTRADOR_PLANTA_FORMAT,
    				8 => ID_USUARIO_ADMINISTRADOR_FORMAT
    				],
    			51 => [
    				1 => ID_USUARIO_RECEPCIONISTA_FORMAT,
    				2 => ID_USUARIO_OPERADOR_FORMAT,
    				3 => ID_USUARIO_CONTADOR_FORMAT,
    				4 => ID_USUARIO_GERENCIAL_FORMAT,
    				5 => ID_USUARIO_FINANCIERO_FORMAT,
    				6 => ID_USUARIO_ALMACENERO_FORMAT,
    				7 => ID_USUARIO_ADMINISTRADOR_PLANTA_FORMAT,
    				8 => ID_USUARIO_ADMINISTRADOR_FORMAT
    				],
    			39 => [
    				1 => ID_USUARIO_BASICO_FORMAT,
    				4 => ID_USUARIO_GERENCIAL_FORMAT,
    				5 => ID_USUARIO_FINANCIERO_FORMAT
    				],
    			44 => [
    				1 => ID_USUARIO_BASICO_FORMAT,
    				3 => ID_USUARIO_CONTADOR_FORMAT,
    				4 => ID_USUARIO_GERENCIAL_FORMAT,
    				5 => ID_USUARIO_FINANCIERO_FORMAT,
    				7 => ID_USUARIO_ADMINISTRADOR_PLANTA_FORMAT,
    				8 => ID_USUARIO_ADMINISTRADOR_FORMAT
    				],
    			47 => [
    				1 => ID_USUARIO_BASICO_FORMAT,
    				4 => ID_USUARIO_GERENCIAL_FORMAT,
    				5 => ID_USUARIO_FINANCIERO_FORMAT,
    				7 => ID_USUARIO_ADMINISTRADOR_PLANTA_FORMAT,
    				8 => ID_USUARIO_ADMINISTRADOR_FORMAT
    				],
    			42 => [
    				1 => ID_USUARIO_BASICO_FORMAT,
    				2 => ID_USUARIO_OPERADOR_FORMAT,
    				5 => ID_USUARIO_FINANCIERO_FORMAT,
    				8 => ID_USUARIO_ADMINISTRADOR_FORMAT
    				],
    			43 => [
    				1 => ID_USUARIO_BASICO_FORMAT,
    				2 => ID_USUARIO_OPERADOR_FORMAT,
    				3 => ID_USUARIO_CONTADOR_FORMAT,
    				4 => ID_USUARIO_GERENCIAL_FORMAT,
    				5 => ID_USUARIO_FINANCIERO_FORMAT,
    				8 => ID_USUARIO_ADMINISTRADOR_FORMAT
    				],
    			46 => [
    				1 => ID_USUARIO_BASICO_FORMAT,
    				2 => ID_USUARIO_OPERADOR_FORMAT,
    				8 => ID_USUARIO_ADMINISTRADOR_FORMAT
    				]
    		];
    	
    	$sql = new Fw_Ds_Select();
    	
    	$sql->from(['per' => TBL_UELMP],array('uelmp_permiso','uelmp_mod_id'))
    		->joinInner(array('md' => TBL_MODULO), 'md.mod_id = per.uelmp_mod_id',array('mod_nombre'));
    	
    	if($_POST['idModulo'] != ''){
    		$sql->where('per.uelmp_mod_id in ('.$_POST['idModulo'].')', array(),false);
    	}
    	
    	$sql->prepare();
    	
    	$rsPermiso = $sql->fetchAll();
    	
    	$datos = [];
    	$data = [];
		foreach($rsPermiso as $item){
			
			if($listaPermisos[$item['uelmp_mod_id']][$item['uelmp_permiso']] != ''){
				$datos[] = ['uelmp_permiso' => $item['uelmp_permiso'].'-'.$item['uelmp_mod_id'] ,'uelmp_permiso_text' =>  $listaPermisos[$item['uelmp_mod_id']][$item['uelmp_permiso']].' - '. $item['mod_nombre'] ];
				
			}else{
				$datos[] = ['uelmp_permiso' => $item['uelmp_permiso'].'-'.$item['uelmp_mod_id'],'uelmp_permiso_text' => ID_USUARIO_BASICO_FORMAT.' - '.$item['mod_nombre']];
				
			}
		}
		
		foreach($datos as $item){
			
			if (!in_array(['uelmp_permiso' => $item['uelmp_permiso'],'uelmp_permiso_text' => $item['uelmp_permiso_text']], $data)) {
				
				$data[] = ['uelmp_permiso' => $item['uelmp_permiso'],'uelmp_permiso_text' => $item['uelmp_permiso_text']];
			}
			
		}
    	
    	echo json_encode(['status' => 2, 'data' => $data]);
    }
    
    
    
    
      public function pruebaUsuario(){
    	
    	header('Content-Type: application/json');
    	
    	$sql = new Fw_Ds_Select();
    	
    	$sql->from(['per' => TBL_UELMP],array('uelmp_permiso','uelmp_mod_id'),array('uelmp_id'))
    		->joinInner(array('us' => TBL_USUARIO), 'us.usu_id = per.uelmp_usu_id',array('usu_id'))
    		->joinInner(array('pr' => TBL_PERSONA), 'pr.prs_id = us.usu_prs_id',array('prs_id','prs_nombres','prs_apellido_paterno','prs_apellido_materno'));
    		
    	
    		if($_POST['idPermiso'] != ''){
    				
    				$moduloPermiso = explode(',',$_POST['idPermiso']);
    				
    				foreach($moduloPermiso as $item){
    					$explode = explode('-',$item);
    					$modulo[] = $explode[1];
    					$permiso[] = $explode[0];
    				}
    		}	
    		
    	if($_POST['idEmpresa'] != ''){
    		$sql->where('per.uelmp_emp_id in ('.$_POST['idEmpresa'].')', array(),false);
    	}
    	
    	if($_POST['idLocalidad'] != ''){
    		$sql->where('per.uelmp_loc_id in ('.$_POST['idLocalidad'].')', array(),false);
    	}
    	
    	if($_POST['idModulo'] != ''){
    		$sql->where('per.uelmp_mod_id in ('.$_POST['idModulo'].')', array(),false);
    	}elseif($_POST['idPermiso'] != ''){
    		$sql->where('per.uelmp_mod_id in ('.implode(', ',$modulo).')', array(),false);
    	}
    		
    	if($_POST['idPermiso'] != ''){
    		$sql->where('per.uelmp_permiso in ('.implode(', ',$permiso).')', array(),false);
    	}
    	
    		
    	$sql->prepare();
    	
    	$rsUsuario = $sql->fetchAll();
    	
    	$data = [];
    	
    	foreach($rsUsuario as $item){
			
			if (!in_array(['prs_id' => $item['prs_id'], 'prs_user' => $item['prs_nombres'].' '.$item['prs_apellido_paterno'].' '.$item['prs_apellido_materno']], $data)) {
				
				$data[] = ['prs_id' => $item['prs_id'], 'prs_user' => $item['prs_nombres'].' '.$item['prs_apellido_paterno'].' '.$item['prs_apellido_materno']];
			}
			
		}
    	
        echo json_encode(['status' => 2, 'data' => $data, 'count' => count($data)]);
    }
}
