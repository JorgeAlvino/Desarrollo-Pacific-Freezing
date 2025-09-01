<?php

	class Main_Fe_Svc_ProcesosListadoActividad
	{
		public function listadoActividades()
		{
			$callback = $_GET['callback'];

			$tipoLista = bmgPrm(4);
			echo $tipoLista;

			if($_POST['params'] != '')
      {
        $params = json_decode($_POST['params']);
      }

      if(is_array($params) && is_object($params[0]))
      {
      	$fechaInicio = new DateTime($params[0]->start);
      	$fechaFin = new DateTime($params[0]->end);
      }
      else
      {
      	$fechaHoy = new DateTime();
      	$fechaInicio = new DateTime();
      	$fechaFin = new DateTime();

      	/*if($tipoLista == 'day')
      	{
      		$fechaInicio->sub(new DateInterval('P3D'));
      		$fechaFin->add(new DateInterval('P3D'));      		
      	}
      	elseif($tipoLista == 'week')
      	{
      		$diaSemana = $fechaHoy->format('w');

      		$fechaInicio->sub(new DateInterval('P' . (int)$diaSemana+1 . 'D'));
      		$fechaFin->add(new DateInterval('P' . (7 - ((int)$diaSemana +1 )) . 'D'));
      	}
      	elseif($tipoLista == 'month')
      	{
      		$dia = $fechaHoy->format('j');

      		$fechaInicio->sub(new DateInterval('P' . (int)$dia . 'D'));
      		$fechaFin->add(new DateInterval('P' . (31 - (int)$dia) . 'D'));
      	}*/

      	
      }

      /*$interval = date_diff($fechaInicio, $fechaFin);

      $nroDias = $interval->format('%a');*/

      $listadoActividades = [];

      $tblPersonaActividad = new Personas_Ds_PersonaActividad();

      $rsPersonaActividad = $tblPersonaActividad->getRangoActividadCreador($fechaInicio, $fechaFin);

      if(count($rsPersonaActividad) > 0)
      {
      	//$orden = 0;

      	foreach ($rsPersonaActividad as $item)
      	{
      		if($item['pac_padre'] == 0)
      		{
      			$idPadre = NULL;
      		}
      		else
      		{      			
      			$idPadre = (int)$item['pac_padre'];
      		}

      		if($tblPersonaActividad->esActividadPadre($item['pac_id']))
      		{
      			$summary = true;
      		}
      		else
      		{      				
      			$summary = false;
      		}


      		$fechaInicioActividadCreador = DateTime::createFromFormat('Y-m-d H:i:s', $item['pac_fecha_inicio'] . ' ' . $item['pac_hora_inicio']);
      		$fechaFinActividadCreador = DateTime::createFromFormat('Y-m-d H:i:s', $item['pac_fecha_fin'] . ' ' . $item['pac_hora_fin']);

      		$listadoActividades[] = ['ID' => (int)$item['pac_id'],
      														 'ParentID' => $idPadre,
      														 'Title' => $item['pac_titulo'],
      														 'Start' => $fechaInicioActividadCreador->format('Y-m-d H:i:s'),
      														 'End' => $fechaFinActividadCreador->format('Y-m-d H:i:s'),
      														 'id_creador' => $item['pac_prs_id'],
      														 'id_veedor' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
      														 'OrderID' => (int)$item['pac_orden'],
      														 'Expanded' => true,
      														 'Summary' => $summary,
      														 'PercentComplete' => (double)round($item['pac_completado']/100, 2),
      														 'Porcentaje' => (double)$item['pac_completado'],
      														 'bg_color' => $item['pac_color_hex'],
      														 'clase' => 'ga-cnt-propietario'];
      	}
      }

      $rsPersonaActividadAsignado = $tblPersonaActividad->getRangoActividadAsignado($fechaInicio, $fechaFin);

      if(count($rsPersonaActividadAsignado))
      {
      	foreach($rsPersonaActividadAsignado as $itemAsignado)
      	{
      		if($itemAsignado['pac_padre'] == 0)
      		{
      			$idPadre = NULL;
      		}
      		else
      		{
      			$idPadre = NULL; //Se coloca el padre en NULL para su visualización
      		}

      		if($tblPersonaActividad->esActividadPadre($itemAsignado['pac_id']))
      		{
      			$summary = true;
      		}
      		else
      		{      				
      			$summary = false;
      		}

      		$rsTotal = $tblPersonaActividad->getTotalActividad();
      		
      		$fechaInicioActividadCreador = DateTime::createFromFormat('Y-m-d H:i:s', $itemAsignado['pac_fecha_inicio'] . ' ' . $itemAsignado['pac_hora_inicio']);
      		$fechaFinActividadCreador = DateTime::createFromFormat('Y-m-d H:i:s', $itemAsignado['pac_fecha_fin'] . ' ' . $itemAsignado['pac_hora_fin']);

      		$listadoActividades[] = ['ID' => (int)$itemAsignado['pac_id'],
      														 'ParentID' => $idPadre,
      														 'Title' => $itemAsignado['pac_titulo'],
      														 'Start' => $fechaInicioActividadCreador->format('Y-m-d H:i:s'),
      														 'End' => $fechaFinActividadCreador->format('Y-m-d H:i:s'),
      														 'id_creador' => $itemAsignado['pac_prs_id'],
      														 'id_veedor' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
      														 'OrderID' => (int)($itemAsignado['pac_orden'] + ($rsTotal['total'] * 1000)),
      														 'Expanded' => true,
      														 'Summary' => $summary,
      														 'PercentComplete' => (double)round($itemAsignado['pac_completado']/100, 2),
      														 'Porcentaje' => (double)$itemAsignado['pac_completado'],
      														 'clase' => 'ga-cnt-asignado'];

      	}
      }

      echo $callback . '(' . json_encode($listadoActividades) . ')';
		}

		public function contenidoRangoFechas()
		{
			echo Main_Fe_Wgt_ContenidoRangoFechas::render();
		}

		public function contenidoNuevaActividad()
		{
			echo Main_Fe_Wgt_ContenidoNuevaActividad::render();
		}

		public function asignarRangoFechas()
		{
			header('Content-Type: application/json');

			if($_POST['GA_iptFechaRangoInicio'] == '')
			{
				$error['GA_iptFechaRangoInicio'] = 'Seleccione la fecha';
			}

			if($_POST['GA_iptFechaRangoFin'] == '')
			{
				$error['GA_iptFechaRangoFin'] = 'Seleccione la fecha';
			}

			if($_POST['GA_iptFechaRangoPrincipal'] == '')
			{
				$error['GA_iptFechaRangoPrincipal'] = 'Seleccione la fecha';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$_SESSION['_prepareActividad']['rangos'] = ['fecha_inicio' => $_POST['GA_iptFechaRangoInicio'],
																									'fecha_fin' => $_POST['GA_iptFechaRangoFin'],
																									'fecha_principal' => $_POST['GA_iptFechaRangoPrincipal']];

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function guardarActividad()
		{
			header('Content-Type: application/json');

			if($_POST['GA_iptTitulo'] == '')
			{
				$error['GA_iptTitulo'] = 'Ingrese el título de la actividad';
			}
			if($_POST['GA_iptFechaInicio'] == '')
			{
				$error['GA_iptFechaInicio'] = 'Seleccione la fecha de inicio';
			}
			if($_POST['GA_iptFechaFin'] == '')
			{
				$error['GA_iptFechaFin'] = 'Seleccione la fecha final';
			}
			if($_POST['GA_iptFechaInicio'] != '' && $_POST['GA_iptFechaFin'] != '')
			{
				$fechaInicio = DateTime::createFromFormat('d/m/Y H:i', $_POST['GA_iptFechaInicio']);
				$fechaFin = DateTime::createFromFormat('d/m/Y H:i', $_POST['GA_iptFechaFin']);

				if($fechaFin < $fechaInicio)
				{
					$error['GA_iptFechaFin'] = 'La fecha final no puede ser menor que la fecha de inicio';
				}
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			if($_POST['GA_iptIdPadre'] != '')
			{
				$idActividadPadre = $_POST['GA_iptIdPadre'];
			}
			else
			{
				$idActividadPadre = 0;
			}

			$fechaRegistro = new DateTime();

			$tblPersonaActividad = new Personas_Ds_PersonaActividad();

			$nroOrden = $tblPersonaActividad->getNroOrden($idActividadPadre);


			$datosActividad = ['pac_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
												 'pac_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
												 'pac_titulo' => $_POST['GA_iptTitulo'],
												 'pac_fecha_inicio' => $fechaInicio->format('Y-m-d'),
												 'pac_hora_inicio' => $fechaInicio->format('H:i:s'),
												 'pac_fecha_fin' => $fechaFin->format('Y-m-d'),
												 'pac_hora_fin' => $fechaFin->format('H:i:s'),
												 'pac_padre' => $idActividadPadre,
												 'pac_orden' => $nroOrden,
												 'pac_color_hex' => $_POST['GA_iptColorActividad'],
												 'pac_fecha_registro' => $fechaRegistro->format('Y-m-d'),
												 'pac_hora_registro' => $fechaRegistro->format('H:i:s')];


			$idPersonaActividad = $tblPersonaActividad->insert($datosActividad);

			if($idPersonaActividad !== FALSE)
			{

				/*registrar suceso*/
        global $scs;

 				$idSuceso = $scs->registrarSuceso(PROC_ACTIVIDAD, $idPersonaActividad, HITO_ACTIVIDAD_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

 				if($_POST['GA_iptInvitados'] != '' && count($_POST['GA_iptInvitados']) > 0)
 				{
 					$tblPersona = new Personas_Ds_Persona();

 					$tblPersonaActividadAsignado = new Personas_Ds_PersonaActividadAsignado();

 					foreach ($_POST['GA_iptInvitados'] as $item)
 					{
 						$rsUsuario = $tblPersona->getPersonaUsuario($item);

 						$fechaRegistro = new DateTime();

 						if($rsUsuario !== FALSE)
 						{
 							$datosAsignado = ['pca_pac_id' => $idPersonaActividad,
 																'pca_prs_id' => $item,
 																'pca_usu_id' => $rsUsuario['usu_id'],
 																'pca_fecha_registro' => $fechaRegistro->format('Y-m-d'),
 																'pca_hora_registro' => $fechaRegistro->format('H:i:s')];

 							$tblPersonaActividadAsignado->insert($datosAsignado);
 						}
 					}
 				}

 				/*registrar notificaciones*/
				global $ntf;
				
				//registar notificaciones
        $ntf->notificarActividadAsignado($idSuceso, $idPersonaActividad);

        //enviar correos a los invitados
				exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailActividadCreado.php ".$idPersonaActividad." >/dev/null 2>&1 &");
			}

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function contenidoEditarActividad()
		{
			echo Main_Fe_Wgt_ContenidoEditarActividad::render();
		}

		public function contenidoVerActividad()
		{
			echo Main_Fe_Wgt_ContenidoVerActividad::render();
		}

		public function actualizarActividad()
		{
			header('Content-Type: application/json');

			if($_POST['GA_iptTituloEdit'] == '')
			{
				$error['GA_iptTituloEdit'] = 'Ingrese el título de la actividad';
			}
			if($_POST['GA_iptFechaInicioEdit'] == '')
			{
				$error['GA_iptFechaInicioEdit'] = 'Seleccione la fecha de inicio';
			}
			if($_POST['GA_iptFechaFinEdit'] == '')
			{
				$error['GA_iptFechaFinEdit'] = 'Seleccione la fecha final';
			}
			if($_POST['GA_iptFechaInicioEdit'] != '' && $_POST['GA_iptFechaFinEdit'] != '')
			{
				$fechaInicio = DateTime::createFromFormat('d/m/Y H:i', $_POST['GA_iptFechaInicioEdit']);
				$fechaFin = DateTime::createFromFormat('d/m/Y H:i', $_POST['GA_iptFechaFinEdit']);

				if($fechaFin < $fechaInicio)
				{
					$error['GA_iptFechaFinEdit'] = 'La fecha final no puede ser menor que la fecha de inicio';
				}
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			if($_POST['GA_iptIdPadre'] != '')
			{
				$idActividadPadre = $_POST['GA_iptIdPadre'];
			}
			else
			{
				$idActividadPadre = 0;
			}

			$fechaRegistro = new DateTime();

			$datosActividad = ['pac_titulo' => $_POST['GA_iptTituloEdit'],
												 'pac_fecha_inicio' => $fechaInicio->format('Y-m-d'),
												 'pac_hora_inicio' => $fechaInicio->format('H:i:s'),
												 'pac_fecha_fin' => $fechaFin->format('Y-m-d'),
												 'pac_hora_fin' => $fechaFin->format('H:i:s'),
												 'pac_padre' => $idActividadPadre,
												 'pac_color_hex' => $_POST['GA_iptColorActividadEdit'],
												 'pac_completado' => $_POST['GA_iptCompletadoEdit']];

			$tblPersonaActividad = new Personas_Ds_PersonaActividad();

			$tblPersonaActividad->update($datosActividad, ['conditions' => 'pac_id = ?', 'bind' => [$_POST['GA_iptIdActividad']]]);

			/*registrar suceso*/
      global $scs;

			$idSuceso = $scs->registrarSuceso(PROC_ACTIVIDAD, $_POST['GA_iptIdActividad'], HITO_ACTIVIDAD_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

 			/*if($_POST['GA_iptInvitadosEdit'] != '' && count($_POST['GA_iptInvitadosEdit']) > 0)
 			{
 				$tblPersona = new Personas_Ds_Persona();

 				$tblPersonaActividadAsignado = new Personas_Ds_PersonaActividadAsignado();

 				foreach ($_POST['GA_iptInvitadosEdit'] as $item)
 				{
 					$rsUsuario = $tblPersona->getPersonaUsuario($item);

 					$fechaRegistro = new DateTime();

 					if($rsUsuario !== FALSE)
 					{
 						$datosAsignado = ['pca_pac_id' => $idPersonaActividad,
 															'pca_prs_id' => $item,
 															'pca_usu_id' => $rsUsuario['usu_id'],
 															'pca_fecha_registro' => $fechaRegistro->format('Y-m-d'),
 															'pca_hora_registro' => $fechaRegistro->format('H:i:s')];

 						$tblPersonaActividadAsignado->insert($datosAsignado);
 					}
 				}
 			}*/

 			/*registrar notificaciones*/
			global $ntf;
				
			//registar notificaciones
      //$ntf->notificarActividad($idSuceso, $idPersonaActividad);

      //enviar correos a los invitados
			//exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailActividadCreado.php ".$idPersonaActividad." >/dev/null 2>&1 &");
			

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function actualizacionRapidaActividad()
		{
			$callback = $_GET['callback'];

			$models = $_GET['models'];

			$jsdnActividad = json_decode($models);

			$objActividad = $jsdnActividad[0];
		
			if(is_object($objActividad))
			{
				$tblPersonaActividad = new Personas_Ds_PersonaActividad();
      			
      	$rsTotal = $tblPersonaActividad->getTotalActividad();

				if($objActividad->id_creador == $objActividad->id_veedor)
				{

					if($objActividad->ParentID == NULL)
					{
						$idPadre = 0;
					}
					else
					{
						$idPadre = $objActividad->ParentID;
					}

					if($objActividad->OrderID <= $rsTotal['total'])
					{
						$dataActividad['pac_orden'] = $objActividad->OrderID;
					}

					$dataActividad['pac_padre'] = $idPadre;

					$tblPersonaActividad->update($dataActividad, ['conditions' => 'pac_id = ?', 'bind' => [$objActividad->ID]]);
				}

				$rsPersonaActividad = $tblPersonaActividad->getRow(['pac_id' => $objActividad->ID]);

				if($rsPersonaActividad !== FALSE)
				{
					if($rsPersonaActividad['pac_padre'] == 0)
      		{
      			$idPadre = NULL;
      		}
      		else
      		{
      			if($rsPersonaActividad['pac_prs_id'] == $_SESSION[FE_USER_SESSION]['__persona']['prs_id'])
      			{
      				$idPadre = (int)$rsPersonaActividad['pac_padre'];
      			}
      			else
      			{
      				$idPadre = NULL; //Se coloca el padre en NULL para su visualización
      			}
      		}

      		if($tblPersonaActividad->esActividadPadre($rsPersonaActividad['pac_id']))
      		{
      			$summary = true;
      		}
      		else
      		{      				
      			$summary = false;
      		}

      		if($rsPersonaActividad['pac_prs_id'] == $_SESSION[FE_USER_SESSION]['__persona']['prs_id'])
      		{
      			$clase = 'ga-cnt-propietario';
      			$orden = (int)$rsPersonaActividad['pac_orden'];
      		}
      		else
      		{
      			$clase = 'ga-cnt-asignado';

      			$orden = (int)($rsPersonaActividad['pac_orden'] + ($rsTotal['total'] * 1000));
      		}

      		$fechaInicioActividadCreador = DateTime::createFromFormat('Y-m-d H:i:s', $rsPersonaActividad['pac_fecha_inicio'] . ' ' . $rsPersonaActividad['pac_hora_inicio']);
      		$fechaFinActividadCreador = DateTime::createFromFormat('Y-m-d H:i:s', $rsPersonaActividad['pac_fecha_fin'] . ' ' . $rsPersonaActividad['pac_hora_fin']);

					$nModels = ['ID' => (int)$rsPersonaActividad['pac_id'],
      								'ParentID' => $idPadre,
      								'Title' => $rsPersonaActividad['pac_titulo'],
      								'Start' => $fechaInicioActividadCreador->format('Y-m-d H:i:s'),
      								'End' => $fechaFinActividadCreador->format('Y-m-d H:i:s'),
      								'id_creador' => $rsPersonaActividad['pac_prs_id'],
      								'id_veedor' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
      								'OrderID' => $orden,
      								'Expanded' => true,
      								'Summary' => $summary,
      								'PercentComplete' => (double)round($rsPersonaActividad['pac_completado']/100, 2),
      								'Porcentaje' => (double)$rsPersonaActividad['pac_completado'],
      								'clase' => $clase];

      		echo $callback . '(' . json_encode($nModels) . ')';

      		exit();
				}
			}
			
			//echo $callback . '(' . $models . ')';
		}

		public function actualizarProgresoActividad()
		{
			header('Content-Type: application/json');
			
			if($_POST['GA_iptCompletadoEdit'] == '')
			{
				$error['GA_iptCompletadoEdit'] = 'Ingrese el procentaje de avance';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$datosActividad = ['pac_completado' => $_POST['GA_iptCompletadoEdit']];

			$tblPersonaActividad = new Personas_Ds_PersonaActividad();

			$tblPersonaActividad->update($datosActividad, ['conditions' => 'pac_id = ?', 'bind' => [$_POST['GA_iptIdActividad']]]);

			/*registrar suceso*/
      global $scs;

			$idSuceso = $scs->registrarSuceso(PROC_ACTIVIDAD, $_POST['GA_iptIdActividad'], HITO_ACTIVIDAD_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
 			
 			/*registrar notificaciones*/
			global $ntf;
			
			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function agregarAsignado()
		{
			$idActividad = $_POST['idActividad'];
			$idAsignado = $_POST['idAsignado'];

			if($idActividad != '' && $idAsignado != '')
			{
				$tblPersonaActividadAsignado = new Personas_Ds_PersonaActividadAsignado();
				$tblPersona = new Personas_Ds_Persona();

				$fechaRegistro = new DateTime();

				$rsUsuario = $tblPersona->getPersonaUsuario($idAsignado);

				if($rsUsuario !== FALSE)
				{
					$datosAsignado = ['pca_pac_id' => $idActividad,
 														'pca_prs_id' => $rsUsuario['prs_id'],
 														'pca_usu_id' => $rsUsuario['usu_id'],
 														'pca_fecha_registro' => $fechaRegistro->format('Y-m-d'),
 														'pca_hora_registro' => $fechaRegistro->format('H:i:s')];

 					$tblPersonaActividadAsignado->insert($datosAsignado);

					//notificar a los asignados
				}
			}
		}

		public function quitarAsignado()
		{
			$idActividad = $_POST['idActividad'];
			$idAsignado = $_POST['idAsignado'];

			if($idActividad != '' && $idAsignado != '')
			{
				$tblPersonaActividadAsignado = new Personas_Ds_PersonaActividadAsignado();
				
				$tblPersonaActividadAsignado->delete('pca_prs_id = '.$idAsignado.' AND pca_pac_id = '.$idActividad);
			}
		}

		public function eliminarActividad()
		{
			header('Content-Type: application/json');

			if($_POST['idActividad'] != '')
			{
				$tblPersonaActividad = new Personas_Ds_PersonaActividad();

				$tblPersonaActividad->update(['pac_eliminado' => 1], ['conditions' => 'pac_id = ?', 'bind' => [$_POST['idActividad']]]);

				/*registrar suceso*/
  	    global $scs;

				$idSuceso = $scs->registrarSuceso(PROC_ACTIVIDAD, $_POST['idActividad'], HITO_ACTIVIDAD_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

			}

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		//* acciones de dependencias *//
		public function listadoDependencias()
		{
			$callback = $_GET['callback'];

			if($_POST['params'] != '')
      {
        $params = json_decode($_POST['params']);
      }

      $listadoDependencias = [];

      $tblPersonaActividadDependencia = new Personas_Ds_PersonaActividadDependencia();

      $rsDependencias = $tblPersonaActividadDependencia->getDependencias();

      if(count($rsDependencias) > 0)
      {
      	foreach ($rsDependencias as $item)
      	{
      		$listadoDependencias[] = ['ID' => (int)$item['pad_id'],
      															'PredecessorID' => (int)$item['pad_predesesor_pac_id'],
      															'SuccessorID' => (int)$item['pad_sucesor_pac_id'],
      															'Type' => (int)$item['pad_tipo']];
      	}
      }

			echo $callback . '(' . json_encode($listadoDependencias) . ')';
		}

		public function agregarDependencia()
		{
			header('Content-Type: application/json');

			$objDependencia = json_decode($_POST['dependencia']);

			if(is_object($objDependencia))
			{
				if($objDependencia->predecessorId != '' && $objDependencia->successorId != '' && $objDependencia->type != '')
				{
					$tblPersonaActividadDependencia = new Personas_Ds_PersonaActividadDependencia();

					$fechaRegistro = new DateTime();

					$datosDependencia = ['pad_predesesor_pac_id' => $objDependencia->predecessorId,
															 'pad_sucesor_pac_id' => $objDependencia->successorId,
															 'pad_tipo' => $objDependencia->type,
															 'pad_fecha_registro' => $fechaRegistro->format('Y-m-d'),
															 'pad_hora_registro' => $fechaRegistro->format('H:i:s')];

					$tblPersonaActividadDependencia->insert($datosDependencia);

					$response = ['status' => 2];
					echo json_encode($response);
					exit();
				}
			}

			$response = ['status' => 1];
			echo json_encode($response);
			exit();
		}

		public function eliminarDependencia()
		{
			header('Content-Type: application/json');

			if($_POST['idDependencia'] != '')
			{
				$tblPersonaActividadDependencia = new Personas_Ds_PersonaActividadDependencia();

				$tblPersonaActividadDependencia->delete('pad_id = ' . $_POST['idDependencia']);
			}

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}
	}