<?php

ini_set('memory_limit', '1024M');
ini_set('max_execution_time', '300');


class Personas_Fe_Svc_ProcesosListadoPersona
{
    public function listadoPersona()
    {
        header('Content-Type: application/json');

        $callback = $_GET['callback'];

        if ($_POST['params'] != '') {
            $_SESSION['mod_personas']['listado_persona']['filters'] = $_POST['params'];

            $params = json_decode($_POST['params']);
        }

        $tblPersona = new Personas_Ds_Persona();

        $rsPersonas = $tblPersona->getListaPersonasPaginador($params);

        $listadoPersonas = array();

        if (count($rsPersonas['rs']) > 0) {
            foreach ($rsPersonas['rs'] as $item) {
                $tool = '<a id="tool' . $item['prs_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
						<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['prs_id'] . '">';

                $tool .= '<li class="mdl-menu__item"><a class="LU_lnkEditarUsuario" data-idpersona="' . $item['prs_id'] . '" href="#personas/modificar-persona/' . $item['prs_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar</span></a></li>';
                $tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LU_lnkAsignarDependientes" data-idpersona="' . $item['prs_id'] . '" href="#personas/asignar-dependientes/' . $item['prs_id'] . '"><i class="material-icons">supervisor_account</i> <span>Asignar dependientes</span></a></li>';
                $tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LU_lnkVerFotocheck" data-idpersona="' . $item['prs_id'] . '" href="#"><i class="material-icons">portrait</i> <span>Fotocheck</span></a></li>';

                $estado = '';

                if ($item['prs_estado'] == ID_PERSONA_ESTADO_REGISTRADO) {
                    $estado = FORMAT_PERSONA_ESTADO_REGISTRADO;
                    $tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilver-_ext"></i> ' . $estado;
                    $tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LU_lnkActivarPersona" data-idpersona="' . $item['prs_id'] . '" href="/personas/wsg/procesos-listado-persona/activar-persona"><i class="material-icons">check</i> <span>Activar</span></a></li>';
                } elseif ($item['prs_estado'] == ID_PERSONA_ESTADO_ACTIVO) {
                    $estado = FORMAT_PERSONA_ESTADO_ACTIVO;
                    $tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greend-_ext"></i> ' . $estado;
                    $tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LU_lnkBloquearPersona" data-idpersona="' . $item['prs_id'] . '" href="/personas/wsg/procesos-listado-persona/bloquear-persona"><i class="material-icons">block</i> <span>Bloquear</span></a></li>';
                } elseif ($item['prs_estado'] == ID_PERSONA_ESTADO_BLOQUEADO) {
                    $estado = FORMAT_PERSONA_ESTADO_BLOQUEADO;
                    $tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-loreange-_ext"></i> ' . $estado;
                    $tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LU_lnkActivarPersona" data-idpersona="' . $item['prs_id'] . '" href="/personas/wsg/procesos-listado-persona/activar-persona"><i class="material-icons">check</i> <span>Activar</span></a></li>';
                } elseif ($item['prs_estado'] == ID_PERSONA_ESTADO_DE_BAJA) {
                    $estado = FORMAT_PERSONA_ESTADO_DE_BAJA;
                    $tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lviolet-_ext"></i> ' . $estado;
                    $tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LU_lnkActivarPersona" data-idpersona="' . $item['prs_id'] . '" href="/personas/wsg/procesos-listado-persona/activar-persona"><i class="material-icons">check</i> <span>Activar</span></a></li>';
                }

                $tool .= '<li class="mdl-menu__item"><a class="LU_lnkEliminarPersona" data-idpersona="' . $item['prs_id'] . '" href="/personas/wsg/procesos-listado-persona/eliminar-persona"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';

                $tool .= '</ul>';

                $fechaNacimiento = new DateTime($item['prs_fecha_registro']);

                if ($item['prs_foto_perfil'] == 1) {
                    $fotoPerfil = '<i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-' . $item['prs_id'] . '.png) center center;"></i>';
                } else {
                    $fotoPerfil = '<i class="material-icons mdl-list__item-avatar">person</i>';
                }

                $listadoPersonas[] = array(
                    'id_persona'            => $item['prs_id'],
                    'tool'                  => $tool,
                    'foto'                  => $fotoPerfil,
                    'nombres'               => ucwords(mb_strtolower($item['prs_nombres'])),
                    'apellido_paterno'      => ucwords(mb_strtolower($item['prs_apellido_paterno'])),
                    'apellido_materno'      => ucwords(mb_strtolower($item['prs_apellido_materno'])),
                    'documento_identidad'   => $item['prs_doi_numero'],
                    'f_registro'            => $item['prs_fecha_registro'],
                    'h_registro'            => $item['prs_hora_registro'],
                    'f_nacimiento'          => $fechaNacimiento->format('d/m/Y'),
                    'estado'                => $estado,
                    'tpl_estado'            => $tplEstado,
                    'empresa'               => $item['emp_abreviatura'],
                    'localidad'             => $item['loc_nombre'],
                    'cargo'                 => $item['emc_cargo'],
                    'tipo_personal'         => $item['etr_descripcion']
                );
            }
        }

        $response = array('data' => $listadoPersonas, 'count' => $rsPersonas['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function activarPersona()
    {
        $idPersona = $_POST['idPersona'];

        if ($idPersona != '') {
            $tblPersona = new Personas_Ds_Persona();

            $tblPersona->actualizarEstado($idPersona, 1);
        }
    }

    public function bloquearPersona()
    {
        $idPersona = $_POST['idPersona'];

        if ($idPersona != '') {
            $tblPersona = new Personas_Ds_Persona();

            $tblPersona->actualizarEstado($idPersona, 2);
        }
    }

    public function eliminarPersona()
    {
        $idPersona = $_POST['idPersona'];

        if ($idPersona != '') {
            $tblPersona = new Personas_Ds_Persona();

            $tblPersona->actualizarEstado($idPersona, 2);
            $tblPersona->eliminar($idPersona);
        }
    }

    public function verFotocheck()
    {
        (new Personas_Fe_Wgt_VistaFotocheck())->render();
    }

    public function previoGenerarFotocheck()
    {
        (new Personas_Fe_Wgt_VistaListaFotocheck())->render();
    }

    public function listaPreviaPersonasFotocheck()
    {
        header('Content-Type: application/json');

        $callback = $_GET['callback'];

        $listadoPersonas = [];

        $idEmpresa = bmgPrm(4);
        $idLocalidad = bmgPrm(5);

        if ($idEmpresa != '' && $idLocalidad != '') {
            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

            $rsPersonas = $tblPersonaEmpresa->getListaPersonasEmpresaPrincipalEmpleado($idEmpresa, $idLocalidad);

            if (count($rsPersonas) > 0) {
                foreach ($rsPersonas as $item) {
                    $listadoPersonas[] = [
                        'id_persona'        => $item['prs_id'],
                        'nombre'            => $item['prs_nombres'],
                        'apellido_paterno'  => $item['prs_apellido_paterno'],
                        'apellido_materno'  => $item['prs_apellido_materno'],
                        'dni'               => $item['prs_doi_numero']
                    ];
                }
            }
        }

        $response = array('data' => $listadoPersonas, 'count' => 0);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function generarHtmlListaFotocheck()
    {

        $nombreHtml = (new Personas_Fe_Wgt_HtmlListaFotocheck())->render();

        header('Content-Type: application/json');

        $response = ['status' => STATUS_OK, 'data' => $nombreHtml];

        echo json_encode($response);
    }

    public function verLinkHtmlFotocheck()
    {
        (new Personas_Fe_Wgt_VerLinkHtmlFotocheck())->render();
    }

    public function jsonEstados()
    {
        header('Content-Type: application/json');

        $jsonEstado[] = ['id' => '0', 'name' => 'Registrado'];
        $jsonEstado[] = ['id' => '1', 'name' => 'Activo'];
        $jsonEstado[] = ['id' => '2', 'name' => 'Bloqueado'];
        $jsonEstado[] = ['id' => '3', 'name' => 'De baja'];

        echo json_encode($jsonEstado);
    }

    public function jsonEmpresas()
    {
        header('Content-Type: application/json');

        $tblEmpresa = new Empresas_Ds_Empresa();

        $rsEmpresa = $tblEmpresa->getAll(['emp_estado' => 1]);

        $jsonEmpresa = [];

        if (count($rsEmpresa) > 0) {
            foreach ($rsEmpresa as $item) {
                $jsonEmpresa[] = ['id' => $item['emp_id'], 'name' => $item['emp_nombre']];
            }
        }

        echo json_encode($jsonEmpresa);
    }

    public function jsonEmpresasCargos()
    {
        header('Content-Type: application/json');

        $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();

        $rsEmpresaCargo = $tblEmpresaCargo->getAllInOrder([
            'emc_emp_id' => $_SESSION['app']['__persona_empresa_entorno_trabajo']['emp_id'],
            'emc_estado' => 1,
        ], 'emc_cargo');

        $jsonEmpresaCargo = [];

        if (count($rsEmpresaCargo) > 0) {
            foreach ($rsEmpresaCargo as $item) {
                $jsonEmpresaCargo[] = ['id' => $item['emc_id'], 'name' => $item['emc_cargo']];
            }
        }

        echo json_encode($jsonEmpresaCargo);
    }

    public function jsonTipoPersona()
    {
        header('Content-Type: application/json');

        $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();

        $rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getAllInOrder([
            'etr_emp_id' => $_SESSION['app']['__persona_empresa_entorno_trabajo']['emp_id'],
            'etr_estado' => 1,
        ], 'etr_descripcion');

        $jsonTipoTrabajdor = [];

        if (count($rsEmpresaTipoTrabajador) > 0) {
            foreach ($rsEmpresaTipoTrabajador as $item) {
                $jsonTipoTrabajdor[] = ['id' => $item['etr_id'], 'name' => $item['etr_descripcion']];
            }
        }

        echo json_encode($jsonTipoTrabajdor);
    }

    public function previoListaTarjetaAsistencia()
    {
        (new Personas_Fe_Wgt_VistaListaTarjetaAsistencia())->render();
    }

    public function generarHtmlListaTarjetaAsistencia()
    {
    	
        $nombreHtml = (new Personas_Fe_Wgt_HtmlListaTarjetaAsistencia())->render();

        header('Content-Type: application/json');

        $response = ['status' => STATUS_OK, 'data' => $nombreHtml];

        echo json_encode($response);
    }

    public function verLinkHtmlTarjetaAsistencia()
    {
        (new Personas_Fe_Wgt_VerLinkHtmlTarjetaAsistencia())->render();
    }
    
    public function obtenerDatosTarjetas(){
    	
    	header('Content-Type: application/json');
    	
    	$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();
    	
    	$rsTarjetaAsistencia = $tblTarjetaAsistencia->getAll();
    	
    	$TotalLima = 0;
    	$TotalLimaEliminados = 0;
    	$TotalLimaActivos = 0;
    	$TotalLimaEnUso = 0;
    	$TotalLimaDisponibles = 0;
    	
    	$TotalPaita = 0;
    	$TotalPaitaEliminados = 0;
    	$TotalPaitaActivos = 0;
    	$TotalPaitaEnUso = 0;
    	$TotalPaitaDisponibles = 0;
    	
    	$TotalSullana = 0;
    	$TotalSullanaEliminados = 0;
    	$TotalSullanaActivos = 0;
    	$TotalSullanaEnUso = 0;
    	$TotalSullanaDisponibles = 0;
    	
    	$TotalChalacala = 0;
    	$TotalChalacalaEliminados = 0;
    	$TotalChalacalaActivos = 0;
    	$TotalChalacalaEnUso = 0;
    	$TotalChalacalaDisponibles = 0;
    	
    	foreach($rsTarjetaAsistencia as $TarjetaAsistencia){
    		
    		if($TarjetaAsistencia['taa_loc_id'] == 1){
    			$TotalLima++;
    			
    			($TarjetaAsistencia['taa_eliminado'] != 0) ? $TotalLimaEliminados++ : $TotalLimaActivos++;
    			($TarjetaAsistencia['taa_disponible'] == 1 && $TarjetaAsistencia['taa_eliminado'] == 0) ? $TotalLimaEnUso++ : '';
    			($TarjetaAsistencia['taa_disponible'] == 0 && $TarjetaAsistencia['taa_eliminado'] == 0) ? $TotalLimaDisponibles++ : '';
    			
    		}
    		
    		if($TarjetaAsistencia['taa_loc_id'] == 2){
    			$TotalPaita++;
    			
    			($TarjetaAsistencia['taa_eliminado'] != 0) ? $TotalPaitaEliminados++ : $TotalPaitaActivos++;
    			($TarjetaAsistencia['taa_disponible'] == 1 && $TarjetaAsistencia['taa_eliminado'] == 0) ? $TotalPaitaEnUso++ : '';
    			($TarjetaAsistencia['taa_disponible'] == 0 && $TarjetaAsistencia['taa_eliminado'] == 0) ? $TotalPaitaDisponibles++ : '';
    			
    		}
    		
    		if($TarjetaAsistencia['taa_loc_id'] == 3){
    			$TotalSullana++;
    			
    			($TarjetaAsistencia['taa_eliminado'] != 0) ? $TotalSullanaEliminados++ : $TotalSullanaActivos++;
    			($TarjetaAsistencia['taa_disponible'] == 1 && $TarjetaAsistencia['taa_eliminado'] == 0) ? $TotalSullanaEnUso++ : '';
    			($TarjetaAsistencia['taa_disponible'] == 0 && $TarjetaAsistencia['taa_eliminado'] == 0) ? $TotalSullanaDisponibles++ : '';
    			
    		}
    		
    		if($TarjetaAsistencia['taa_loc_id'] == 4){
    			$TotalChalacala++;
    			
    			($TarjetaAsistencia['taa_eliminado'] != 0) ? $TotalChalacalaEliminados++ : $TotalChalacalaActivos++;
    			($TarjetaAsistencia['taa_disponible'] == 1 && $TarjetaAsistencia['taa_eliminado'] == 0) ? $TotalChalacalaEnUso++ : '';
    			($TarjetaAsistencia['taa_disponible'] == 0 && $TarjetaAsistencia['taa_eliminado'] == 0) ? $TotalChalacalaDisponibles++ : '';
    			
    		}
    		
    	}

    	$response = [
    		'TotalLima' => $TotalLima,
    		'TotalLimaEliminados' => $TotalLimaEliminados,
    		'TotalLimaActivos' => $TotalLimaActivos,
    		'TotalLimaEnUso' => $TotalLimaEnUso,
    		'TotalLimaDisponibles' => $TotalLimaDisponibles,
    		'TotalPaita' => $TotalPaita,
    		'TotalPaitaEliminados' => $TotalPaitaEliminados,
    		'TotalPaitaActivos' => $TotalPaitaActivos,
    		'TotalPaitaEnUso' => $TotalPaitaEnUso,
    		'TotalPaitaDisponibles' => $TotalPaitaDisponibles,
    		'TotalSullana' => $TotalSullana,
    		'TotalSullanaEliminados' => $TotalSullanaEliminados,
    		'TotalSullanaActivos' => $TotalSullanaActivos,
    		'TotalSullanaEnUso' => $TotalSullanaEnUso,
    		'TotalSullanaDisponibles' => $TotalSullanaDisponibles,
    		'TotalChalacala' => $TotalChalacala,
    		'TotalChalacalaEliminados' => $TotalChalacalaEliminados,
    		'TotalChalacalaActivos' => $TotalChalacalaActivos,
    		'TotalChalacalaEnUso' => $TotalChalacalaEnUso,
    		'TotalChalacalaDisponibles' => $TotalChalacalaDisponibles,
    		];
    	
    	echo json_encode($response);
    	
    }
    
    public function generarNuevasTarjetas(){
    	
    	header('Content-Type: application/json');
    	
    	$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();
    	
    	$rsTarjetaAsistencia = $tblTarjetaAsistencia->getAll(['taa_loc_id' => $_POST['_loc'], 'taa_disponible' => 1]);
    	
    	if(count($rsTarjetaAsistencia) > 0){
    		
    		echo json_encode(['status' => 1, 'error' => 'Se encuentran tarjetas en uso. Liberarlas']);
    		exit();
    		
    	}
    	
    	$date = new DateTime('now');
    	
    	$Codigos = [];
    	$tipo = 1;
    	
    	for($i = 0; $i < 1600;$i++){
    		
    		$rand = rand(100000001, 999999999);
    			
    		if(in_array($rand, $Codigos)){
    			
    			$i--;
    			
    		}else{
    			
    			($i == 800) ? $tipo = 2 : '';
    			
    			$Codigos[$i] = $rand ;	
    			
    			$tblTarjetaAsistencia->insert([ 'taa_codigo' => $rand, 'taa_fecha_registro' => $date->format('Y-m-d'), 'taa_hora_registro' => $date->format('H:m:s'), 'taa_estado' => 1,'taa_loc_id' => $_POST['_loc'],'taa_tipo' => $tipo]);
    		}
    		
    	}
    	
    	echo json_encode(['status' => 2, 'success' => 'Generación Completa.']);
    	
    }
    
    public function liberarTarjetas(){
    	
    	header('Content-Type: application/json');
    	
    	$tblPersonaTarjetaAsistencia = new Personas_Ds_PersonaTarjetaAsistencia();
    	
    	$tblPersonaAsistencia = new Personas_Ds_PersonaAsistencia();
    	
		$tblPersona = new Personas_Ds_Persona();
    	
    /*	$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getAll(['pta_loc_id' => $_POST['_loc']]);
    	
    	foreach($rsPersonaTarjetaAsistencia as $personaTarjetaAsistencia){
    		
    		if($personaTarjetaAsistencia['pta_taa_codigo'] != NULL){
    			
    			$tblPersonaAsistencia->delete('pra_id ='.$personaTarjetaAsistencia['pta_pra_id']);
    		
    			$tblPersona->update(['prs_ingreso' => 0], ['conditions' => 'prs_doi_numero = ?', 'bind' => [$personaTarjetaAsistencia['pta_prs_doi_numero']]]);
	    		
    			$tblPersonaTarjetaAsistencia->delete('pta_id ='.$personaTarjetaAsistencia['pta_id']);
    		
    		}
    		
    	}*/
    	
    	$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();
    	
    	$rsTarjetaAsistencia = $tblTarjetaAsistencia->getAll(['taa_loc_id' => $_POST['_loc'], 'taa_disponible' => 1]);
    	
    	foreach($rsTarjetaAsistencia as $tarjetaAsistencia){
    		
    		$tblTarjetaAsistencia->update(['taa_disponible' => 0], ['conditions' => 'taa_id = ?', 'bind' => [$tarjetaAsistencia['taa_id']]]);
    		
    	}
    	
    	echo json_encode(['status' => 2, 'success' => 'Liberación Completa.']);
    	
    }
    
    public function eliminarTarjetas(){
    	
    	header('Content-Type: application/json');
    	
    	$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();
    	
    	$rsTarjetaAsistencia = $tblTarjetaAsistencia->getAll(['taa_loc_id' => $_POST['_loc'], 'taa_disponible' => 1]);
    	
    	if(count($rsTarjetaAsistencia) > 0){
    		
    		echo json_encode(['status' => 1, 'error' => 'Se encuentran tarjetas en uso. Liberarlas']);
    		exit();
    		
    	}
    	
    	$rsTarjetaAsistencia = $tblTarjetaAsistencia->getAll(['taa_loc_id' => $_POST['_loc']]);
    	
    	foreach($rsTarjetaAsistencia as $tarjetaAsistencia){
    		
    		//$tblTarjetaAsistencia->update(['taa_eliminado' => 1], ['conditions' => 'taa_id = ?', 'bind' => [$tarjetaAsistencia['taa_id']]]);
    		
    		$tblTarjetaAsistencia->delete('taa_id ='.$tarjetaAsistencia['taa_id']);
    		
    	}
    	
    	echo json_encode(['status' => 2, 'success' => 'Eliminación Completa.']);
    	
    	
    }
}
