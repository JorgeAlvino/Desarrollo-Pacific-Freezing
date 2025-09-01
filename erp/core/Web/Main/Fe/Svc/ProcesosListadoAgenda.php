<?php

	class Main_Fe_Svc_ProcesosListadoAgenda
	{
		public function listadoCalendarioAgenda()
		{
			$callback = $_GET['callback'];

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
      	$fechaInicio = new DateTime();
      	$fechaFin = new DateTime();
      }

      $interval = date_diff($fechaInicio, $fechaFin);

      $nroDias = $interval->format('%a');

      $listadoAgenda = [];

      $tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

      $rsPersonaAgenda = $tblPersonaAgenda->getRangoAgendaCreador($fechaInicio, $fechaFin);

      if(count($rsPersonaAgenda) > 0)
      {
      	foreach ($rsPersonaAgenda as $item)
      	{
      		$fechaInicioEventoCreador = DateTime::createFromFormat('Y-m-d H:i:s', $item['pgn_fecha_inicio'] . ' ' . $item['pgn_hora_inicio']);
      		$fechaFinEventoCreador = DateTime::createFromFormat('Y-m-d H:i:s', $item['pgn_fecha_fin'] . ' ' . $item['pgn_hora_fin']);

      		if($item['pgn_todo_dia'] == 1)
      		{
      			$todoElDia = true;
      		}
      		else
      		{
      			$todoElDia = false;
      		}

      		if($item['pgn_tipo_accion'] == 1)
      		{
      			$tipo = 1;
      		}
      		else
      		{
      			$tipo = 4;
      		}

      		$listadoAgenda[] = ['id' => $item['pgn_id'],
      												'titulo' => $item['pgn_titulo'],
      												'inicio' => $fechaInicioEventoCreador->format('Y-m-d H:i:s'),
      												'fin' => $fechaFinEventoCreador->format('Y-m-d H:i:s'),
      												'tipo' => $tipo,
      												'todo_dia' => $todoElDia,
      												'bg_color' => $item['pgn_bg_color'],
      												'id_creador' => $item['pgn_prs_id'],
      												'id_veedor' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']];
      	}
      }

      $rsPersonaAgendaInvitado = $tblPersonaAgenda->getRangoAgendaInvitado($fechaInicio, $fechaFin);

      if(count($rsPersonaAgendaInvitado) > 0)
      {
      	foreach ($rsPersonaAgendaInvitado as $item)
      	{
      		$fechaInicioInvitado = DateTime::createFromFormat('Y-m-d H:i:s', $item['pgn_fecha_inicio'] . ' ' . $item['pgn_hora_inicio']);
      		$fechaFinInvitado = DateTime::createFromFormat('Y-m-d H:i:s', $item['pgn_fecha_fin'] . ' ' . $item['pgn_hora_fin']);

      		if($item['pgn_todo_dia'] == 1)
      		{
      			$todoElDia = true;
      		}
      		else
      		{
      			$todoElDia = false;
      		}

      		if($item['pgn_tipo_accion'] == 1)
      		{
      			$tipo = 2;
      		}
      		else
      		{
      			$tipo = 5;
      		}

      		$listadoAgenda[] = ['id' => $item['pgn_id'],
      												'titulo' => $item['pgn_titulo'],
      												'inicio' => $fechaInicioInvitado->format('Y-m-d H:i:s'),
      												'fin' => $fechaFinInvitado->format('Y-m-d H:i:s'),
      												'tipo' => $tipo,
      												'todo_dia' => $todoElDia,
      												'bg_color' => $item['pgn_bg_color'],
      												'id_creador' => $item['pgn_prs_id'],
      												'id_veedor' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']];
      	}
      }

      $rsPersonaAgendaPublico = $tblPersonaAgenda->getRangoAgendaPublico($fechaInicio, $fechaFin);

      if(count($rsPersonaAgendaPublico) > 0)
      {
      	foreach ($rsPersonaAgendaPublico as $item)
      	{
      		$fechaInicioPublico = DateTime::createFromFormat('Y-m-d H:i:s', $item['pgn_fecha_inicio'] . ' ' . $item['pgn_hora_inicio']);
      		$fechaFinPublico = DateTime::createFromFormat('Y-m-d H:i:s', $item['pgn_fecha_fin'] . ' ' . $item['pgn_hora_fin']);

      		if($item['pgn_todo_dia'] == 1)
      		{
      			$todoElDia = true;
      		}
      		else
      		{
      			$todoElDia = false;
      		}

      		$listadoAgenda[] = ['id' => $item['pgn_id'],
      												'titulo' => $item['pgn_titulo'],
      												'inicio' => $fechaInicioPublico->format('Y-m-d H:i:s'),
      												'fin' => $fechaFinPublico->format('Y-m-d H:i:s'),
      												'tipo' => 3,
      												'todo_dia' => $todoElDia,
      												'bg_color' => $item['pgn_bg_color'],
      												'id_creador' => $item['pgn_prs_id'],
      												'id_veedor' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']];
      	}
      }

      echo $callback . '(' . json_encode($listadoAgenda) . ')';
		}

		public function listadoUsuarios()
		{
			$callback = $_GET['callback'];

			$tblUsuario = new Usuarios_Ds_Usuario();

			$rsUsuarios = $tblUsuario->getListaUsuariosPersonasActivas($_SESSION['app']['usu_id']);

			$listadoPersonas = [];

			if(count($rsUsuarios) > 0)
			{
				foreach ($rsUsuarios['rs'] as $item)
				{
					if($item['prs_foto_perfil'] == 1)
					{
						$fotoPerfil = '<i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-'.$item['prs_id'].'.png) center center;"></i>';
						$fotoPerfilMin = '<i class="mdl-chip__contact material-icons mdl-list__item-avatar mdl-avatar-chip-contact-_ext" style="background: url(/svc/img/x32/fotoperfil_foto-'.$item['prs_id'].'.png) center center;"></i>';
					}
					else
					{
						$fotoPerfil = '<i class="material-icons mdl-list__item-avatar">person</i>';
						$fotoPerfilMin = '<i class="mdl-chip__contact material-icons mdl-list__item-avatar mdl-avatar-chip-contact-_ext">person</i>';
					}

					$listadoPersonas[] = ['id' => $item['prs_id'],
																'nombres' => $item['prs_nombres'] . ' ' . $item['prs_apellido_paterno'] . ' ' . $item['prs_apellido_materno'],
																'cargo' => $item['emc_cargo'],
																'foto' => $fotoPerfil,
																'foto_min' => $fotoPerfilMin];
				}
			}

			echo $callback . '(' . json_encode($listadoPersonas) . ')';
		}

		public function contenidoNuevoEvento()
		{
			echo Main_Fe_Wgt_ContenidoNuevoEvento::render();
		}

		public function cargarAdjunto()
		{
			header('Content-Type: application/json');

			$strRandom = strtolower(bmgRandomString('6'));

			$file = [];

			$archivo = new Upload($_FILES['AE_iptAdjunto']);

			if($archivo->uploaded)
			{
				$archivo->file_new_name_body = $strRandom;
		  	$archivo->file_new_name_ext = $archivo->file_src_name_ext;
		   	$archivo->process(DATA_DIR.DS.'file'.DS.'tmp');

		   	if ($archivo->processed)
		   	{
		   		$file = ['nombre' => $archivo->file_src_name_body,
		   						 'extencion' => $archivo->file_src_name_ext,
		   						 'file' => $strRandom.'.'.$archivo->file_src_name_ext];

			    $archivo->Clean();
			  }			  
			}

			echo json_encode($file);
		}

		public function guardarEvento()
		{
			header('Content-Type: application/json');

			if($_POST['AE_iptTitulo'] == '')
			{
				$error['AE_iptTitulo'] = 'Ingrese un título del evento';
			}
			if($_POST['AE_iptFechaInicio'] == '')
			{
				$error['AE_iptFechaInicio'] = 'Seleccione la fecha de inicio';
			}
			if($_POST['AE_iptFechaFin'] == '')
			{
				$error['AE_iptFechaFin'] = 'Seleccione la fecha final';
			}
			if($_POST['AE_iptFechaInicio'] != '' && $_POST['AE_iptFechaFin'] != '')
			{
				if($_POST['AE_iptTodoElDia'] == 1)
				{
					$formatDate = 'd/m/Y';
				}
				else
				{
					$formatDate = 'd/m/Y H:i';
				}

				$fechaInicio = DateTime::createFromFormat($formatDate, $_POST['AE_iptFechaInicio']);
				$fechaFin = DateTime::createFromFormat($formatDate, $_POST['AE_iptFechaFin']);			

				if($fechaFin < $fechaInicio)
				{
					$error['AE_iptFechaFin'] = 'La fecha final no puede ser menor que la fecha de inicio';
				}
			}
			if($_POST['AE_iptTipoAccion'] == 1)
			{
				if($_POST['AE_iptDescripcion'] == '')
				{
					$error['AE_iptDescripcion'] = 'Ingrese una descripción';
				}
			}
			else
			{
				if(count($_POST['AE_iptTituloTarea']) == 0)
				{
					$error['AE_iptTarea'] = 'Ingrese las tareas';
				}
			}

			if($_POST['AE_iptTipoEvento'] == '')
			{
				$error['AE_iptTipoEvento'] = 'Seleccione el tipo';
			}
			elseif($_POST['AE_iptTipoEvento'] == 1)
			{
				if(count($_POST['AE_iptInvitados']) == 0)
				{
					$error['AE_iptInvitados'] = 'Seleccione a sus invitados';
				}
			}

			if($_POST['AE_iptRecordatorio'] == 1)
			{
				if($_POST['AE_iptFechaRecordatorioComienzo'] == '')
				{
					$error['AE_iptFechaRecordatorioComienzo'] = 'Seleccione una fecha';
				}
				if($_POST['AE_iptHoraRecordatorio'] == '')
				{
					$error['AE_iptHoraRecordatorio'] = 'Seleccione una hora';
				}
				if($_POST['AE_iptRecordatorioFrecuencia'] == '')
				{
					$error['AE_iptRecordatorioFrecuencia'] = 'Seleccione un opción';
				}
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$datosEvento = ['pgn_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
											'pgn_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
											'pgn_tipo_accion' => $_POST['AE_iptTipoAccion'],
											'pgn_titulo' => $_POST['AE_iptTitulo'],
											'pgn_descripcion' => $_POST['AE_iptDescripcion'],
											'pgn_fecha_inicio' => $fechaInicio->format('Y-m-d'),
											'pgn_hora_inicio' => $fechaInicio->format('H:i:s'),
											'pgn_fecha_fin' => $fechaFin->format('Y-m-d'),
											'pgn_hora_fin' => $fechaFin->format('H:i:s'),
											'pgn_tipo' => $_POST['AE_iptTipoEvento'],
											'pgn_bg_color' => $_POST['AE_iptColorEvento']];

			if($_POST['AE_iptTodoElDia'] == 1)
			{
				$datosEvento['pgn_todo_dia'] = 1;
			}

			if($_POST['AE_iptArchivoTmp'] != '' && $_POST['AE_iptArchivoNombreUpload'])
			{
				$datosEvento['pgn_adjunto_nombre'] = $_POST['AE_iptArchivoNombreUpload'];
				$datosEvento['pgn_adjunto_ext'] = $_POST['AE_iptArchivoExtUpload'];
			}

			if($_POST['AE_iptTodosInvitados'] == 1)
			{
				$datosEvento['pgn_invitados_todos'] = 1;
			}

			if($_POST['AE_iptRecordatorio'] == 1)
			{
				$fechaRecordatorio = DateTime::createFromFormat('d/m/Y H:i', $_POST['AE_iptFechaRecordatorioComienzo'] . ' ' . $_POST['AE_iptHoraRecordatorio']);
				$datosEvento['pgn_recordatorio'] = 1;
				$datosEvento['pgn_fecha_inicio_recordatorio'] = $fechaRecordatorio->format('Y-m-d');
				$datosEvento['pgn_hora_recordatorio'] = $fechaRecordatorio->format('H:i:s');
				$datosEvento['pgn_frecuencia_recordatorio'] = $_POST['AE_iptRecordatorioFrecuencia'];
			}

			$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

			$idPersonaAgenda = $tblPersonaAgenda->insert($datosEvento);

			if($idPersonaAgenda !== FALSE)
			{
				if($_POST['AE_iptArchivoTmp'] != '' && file_exists(DATA_DIR.DS.'file'.DS.'tmp'.DS.$_POST['AE_iptArchivoTmp']))
				{
					$listExtImage = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tif'];

					if(in_array($_POST['pgn_adjunto_ext'], $listExtImage))
					{
						$dataBaseArchivo = DATA_DIR.DS.'img'.DS.'agenda'.DS;
					}
					else
					{
						$dataBaseArchivo = DATA_DIR.DS.'file'.DS.'agenda'.DS;
					}

					@rename(DATA_DIR.DS.'file'.DS.'tmp'.DS.$_POST['AE_iptArchivoTmp'], $dataBaseArchivo.$idPersonaAgenda.'.'.$_POST['AE_iptArchivoExtUpload']);
				}

				/*registrar suceso*/
        global $scs;
 				$idSuceso = $scs->registrarSuceso(PROC_AGENDA, $idPersonaAgenda, HITO_AGENDA_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
				
				/*registrar notificaciones*/
				global $ntf;

				if($_POST['AE_iptTodosInvitados'] == '')
				{
					if(count($_POST['AE_iptInvitados']) > 0)
					{
						$tblPersonaAgendaInvitado = new Personas_Ds_PersonaAgendaInvitado();
						$tblPersona = new Personas_Ds_Persona();

						$fechaRegistro = new DateTime();

						foreach ($_POST['AE_iptInvitados'] as $item)
						{
							$rsUsuario = $tblPersona->getPersonaUsuario($item);

							if($rsUsuario !== FALSE)
							{
								$datosInvitado = ['pgi_pgn_id' => $idPersonaAgenda,
																	'pgi_prs_id' => $item,
																	'pgi_usu_id' => $rsUsuario['usu_id'],
																	'pgi_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																	'pgi_hora_registro' => $fechaRegistro->format('H:i:s')];

								$tblPersonaAgendaInvitado->insert($datosInvitado);
							}
						}
					}
				}

				if($_POST['AE_iptTipoAccion'] == 2)
				{
					if(count($_POST['AE_iptTituloTarea']) > 0)
					{
						$tblPersonaAgendaTarea = new Personas_Ds_PersonaAgendaTarea();

						foreach ($_POST['AE_iptTituloTarea'] as $itemTarea)
						{
							$datosTarea = ['pgt_pgn_id' => $idPersonaAgenda,
														 'pgt_tarea' => $itemTarea,
														 'pgt_procentaje' => 0];

							$tblPersonaAgendaTarea->insert($datosTarea);
						}
					}
				}

				//registar notificaciones
        $ntf->notificarAgendaEvento($idSuceso, $idPersonaAgenda);

        //enviar correos a los invitados
				exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailEventoCreado.php ".$idPersonaAgenda." >/dev/null 2>&1 &");

				if($_POST['AE_iptRecordatorio'] == 1)
				{
					$tblPersonaAgendaRecordatorio = new Personas_Ds_PersonaAgendaRecordatorio();

					$tblPersonaAgendaRecordatorio->generarRegistroFrecuencia($idPersonaAgenda);
				}

			}

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function contenidoVerEvento()
		{
			echo Main_Fe_Wgt_ContenidoVerEvento::render();
		}

		public function contenidoEditarEvento()
		{
			$idEvento = $_POST['idEvento'];

			$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

			if($tblPersonaAgenda->esCreadorEvento($idEvento))
			{
				echo Main_Fe_Wgt_ContenidoEditarEvento::render();
			}
			else
			{
				echo Main_Fe_Wgt_ContenidoVerEvento::render();
			}
		}

		public function actualizarEvento()
		{
			header('Content-Type: application/json');

			if($_POST['AE_iptIdEventoEdit'] == '')
			{
				$error['AE_iptIdEventoEdit'] = 'No esta definido el evento';
			}

			if($_POST['AE_iptTituloEdit'] == '')
			{
				$error['AE_iptTituloEdit'] = 'Ingrese un título del evento';
			}
			if($_POST['AE_iptFechaInicioEdit'] == '')
			{
				$error['AE_iptFechaInicioEdit'] = 'Seleccione la fecha de inicio';
			}
			if($_POST['AE_iptFechaFinEdit'] == '')
			{
				$error['AE_iptFechaFinEdit'] = 'Seleccione la fecha final';
			}
			if($_POST['AE_iptFechaInicioEdit'] != '' && $_POST['AE_iptFechaFinEdit'] != '')
			{
				if($_POST['AE_iptTodoElDiaEdit'] == 1)
				{
					$formatDate = 'd/m/Y';
				}
				else
				{
					$formatDate = 'd/m/Y H:i';
				}

				$fechaInicio = DateTime::createFromFormat($formatDate, $_POST['AE_iptFechaInicioEdit']);
				$fechaFin = DateTime::createFromFormat($formatDate, $_POST['AE_iptFechaFinEdit']);			

				if($fechaFin < $fechaInicio)
				{
					$error['AE_iptFechaFinEdit'] = 'La fecha final no puede ser menor que la fecha de inicio';
				}
			}
			if($_POST['AE_iptTipoAccion'] == 1)
			{
				if($_POST['AE_iptDescripcionEdit'] == '')
				{
					$error['AE_iptDescripcionEdit'] = 'Ingrese una descripción';
				}
			}
			if($_POST['AE_iptTipoEventoEdit'] == '')
			{
				$error['AE_iptTipoEventoEdit'] = 'Seleccione el tipo';
			}

			if($_POST['AE_iptRecordatorioEdit'] == 1)
			{
				if($_POST['AE_iptFechaRecordatorioComienzoEdit'] == '')
				{
					$error['AE_iptFechaRecordatorioComienzoEdit'] = 'Seleccione una fecha';
				}
				if($_POST['AE_iptHoraRecordatorioEdit'] == '')
				{
					$error['AE_iptHoraRecordatorioEdit'] = 'Seleccione una hora';
				}
				if($_POST['AE_iptRecordatorioFrecuenciaEdit'] == '')
				{
					$error['AE_iptRecordatorioFrecuenciaEdit'] = 'Seleccione un opción';
				}
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$datosEvento = ['pgn_titulo' => $_POST['AE_iptTituloEdit'],
											'pgn_descripcion' => $_POST['AE_iptDescripcionEdit'],
											'pgn_fecha_inicio' => $fechaInicio->format('Y-m-d'),
											'pgn_hora_inicio' => $fechaInicio->format('H:i:s'),
											'pgn_fecha_fin' => $fechaFin->format('Y-m-d'),
											'pgn_hora_fin' => $fechaFin->format('H:i:s'),
											'pgn_tipo' => $_POST['AE_iptTipoEventoEdit'],
											'pgn_bg_color' => $_POST['AE_iptColorEventoEdit']];

			if($_POST['AE_iptTodoElDiaEdit'] == 1)
			{
				$datosEvento['pgn_todo_dia'] = 1;
			}
			else
			{
				$datosEvento['pgn_todo_dia'] = 0;

        //enviar correos a los invitados
				//exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailEventoCreado.php ".$idPersonaAgenda." >/dev/null 2>&1 &");
			}

			if($_POST['AE_iptRecordatorioEdit'] == 1)
			{
				$fechaRecordatorio = DateTime::createFromFormat('d/m/Y H:i', $_POST['AE_iptFechaRecordatorioComienzoEdit'] . ' ' . $_POST['AE_iptHoraRecordatorioEdit']);
				$datosEvento['pgn_recordatorio'] = 1;
				$datosEvento['pgn_fecha_inicio_recordatorio'] = $fechaRecordatorio->format('Y-m-d');
				$datosEvento['pgn_hora_recordatorio'] = $fechaRecordatorio->format('H:i:s');
				$datosEvento['pgn_frecuencia_recordatorio'] = $_POST['AE_iptRecordatorioFrecuenciaEdit'];
			}
			else
			{
				$datosEvento['pgn_recordatorio'] = 0;
				$datosEvento['pgn_fecha_inicio_recordatorio'] = NULL;
				$datosEvento['pgn_hora_recordatorio'] = NULL;
				$datosEvento['pgn_frecuencia_recordatorio'] = NULL;
			}

			if($_POST['AE_iptArchivoTmp'] != '' && $_POST['AE_iptArchivoNombreUpload'])
			{
				$datosEvento['pgn_adjunto_nombre'] = $_POST['AE_iptArchivoNombreUpload'];
				$datosEvento['pgn_adjunto_ext'] = $_POST['AE_iptArchivoExtUpload'];				
			}

			if($_POST['AE_iptTodosInvitadosEdit'] == 1)
			{
				$datosEvento['pgn_invitados_todos'] = 1;
			}
			else
			{
				$datosEvento['pgn_invitados_todos'] = 0;
			}

			$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

			$tblPersonaAgenda->update($datosEvento, ['conditions' => 'pgn_id = ?', 'bind' => [$_POST['AE_iptIdEventoEdit']]]);

			/*registrar suceso*/
      global $scs;
 			$idSuceso = $scs->registrarSuceso(PROC_AGENDA, $_POST['AE_iptIdEventoEdit'], HITO_AGENDA_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
				
			/*registrar notificaciones*/
			global $ntf;

			//registar notificaciones
      $ntf->notificarAgendaEventoModificado($idSuceso, $_POST['AE_iptIdEventoEdit']);

      //enviar correos a los invitados
			exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailEventoModificado.php ".$_POST['AE_iptIdEventoEdit']." >/dev/null 2>&1 &");

			$tblPersonaAgendaRecordatorio = new Personas_Ds_PersonaAgendaRecordatorio();

			$tblPersonaAgendaRecordatorio->limpiarRegistroFrecuencia($_POST['AE_iptIdEventoEdit']);

			if($_POST['AE_iptRecordatorioEdit'] == 1)
			{
				$tblPersonaAgendaRecordatorio->generarRegistroFrecuencia($_POST['AE_iptIdEventoEdit']);
			}
				
			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function agregarInvitado()
		{
			$idEvento = $_POST['idEvento'];
			$idInvitado = $_POST['idInvitado'];

			if($idEvento != '' && $idInvitado != '')
			{
				$tblPersonaAgendaInvitado = new Personas_Ds_PersonaAgendaInvitado();
				$tblPersona = new Personas_Ds_Persona();

				$fechaRegistro = new DateTime();

				$rsUsuario = $tblPersona->getPersonaUsuario($idInvitado);

				if($rsUsuario !== FALSE)
				{
					$datosInvitado = ['pgi_pgn_id' => $idEvento,
														'pgi_prs_id' => $idInvitado,
														'pgi_usu_id' => $rsUsuario['usu_id'],
														'pgi_fecha_registro' => $fechaRegistro->format('Y-m-d'),
														'pgi_hora_registro' => $fechaRegistro->format('H:i:s')];

					$tblPersonaAgendaInvitado->insert($datosInvitado);

					//notificar a los invitados
				}
			}
		}

		public function quitarInvitado()
		{
			$idEvento = $_POST['idEvento'];
			$idInvitado = $_POST['idInvitado'];

			if($idEvento != '' && $idInvitado != '')
			{
				$tblPersonaAgendaInvitado = new Personas_Ds_PersonaAgendaInvitado();
				
				$tblPersonaAgendaInvitado->delete('pgi_prs_id = '.$idInvitado.' AND pgi_pgn_id = '.$idEvento);
			}
		}

		public function validarPropietario()
		{
			header('Content-Type: application/json');

			$idEvento = $_POST['idEvento'];

			$propietario = false;

			if($idEvento != '')
			{
				$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

				if($tblPersonaAgenda->esCreadorEvento($idEvento))
				{
					$propietario = true;
				}
			}

			$response = ['propietario' => $propietario];
			echo json_encode($response);
			exit();
		}

		public function cargarAdjuntoEdicion()
		{
			header('Content-Type: application/json');

			$idEvento = bmgPrm(4);

			$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

			$status = 1;

			if($tblPersonaAgenda->esCreadorEvento($idEvento))
			{
				$archivo = new Upload($_FILES['AE_iptAdjuntoEdit']);

				if($archivo->uploaded)
				{
					$rsEvento = $tblPersonaAgenda->getRow(['pgn_id' => $idEvento]);
					
					if($rsEvento !== FALSE)
					{
						if($rsEvento['pgn_adjunto_ext'] != '')
						{
							@unlink(DATA_DIR.DS.'img'.DS.'agenda'.DS.$idEvento.'.'.$rsEvento['pgn_adjunto_ext']);
							@unlink(DATA_DIR.DS.'file'.DS.'agenda'.DS.$idEvento.'.'.$rsEvento['pgn_adjunto_ext']);
						}

						$listExtImage = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tif'];

						if(in_array($archivo->file_src_name_ext, $listExtImage))
						{
							$dataBaseArchivo = DATA_DIR.DS.'img'.DS.'agenda'.DS;
						}
						else
						{
							$dataBaseArchivo = DATA_DIR.DS.'file'.DS.'agenda'.DS;
						}

						$archivo->file_new_name_body = $idEvento;
				  	$archivo->file_new_name_ext = $archivo->file_src_name_ext;
				   	$archivo->process($dataBaseArchivo);

				   	if ($archivo->processed)
				   	{
				   		$dataUpdate = ['pgn_adjunto_nombre' => $archivo->file_src_name_body,
				   									 'pgn_adjunto_ext' => $archivo->file_src_name_ext];

				   		$tblPersonaAgenda->update($dataUpdate, ['conditions' => 'pgn_id = ?', 'bind' => [$idEvento]]);

					    $archivo->Clean();

					    $status = 2;
					  }
				  }
				}
				
			}

			echo json_encode(['status' => $status]);
		}

		public function quitarAdjunto()
		{
			$idEvento = $_POST['idEvento'];

			if($idEvento != '')
			{
				$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

				$status = 1;

				if($tblPersonaAgenda->esCreadorEvento($idEvento))
				{
					$rsEvento = $tblPersonaAgenda->getRow(['pgn_id' => $idEvento]);

					if($rsEvento !== FALSE)
					{
						if($rsEvento['pgn_adjunto_ext'] != '')
						{
							@unlink(DATA_DIR.DS.'img'.DS.'agenda'.DS.$idEvento.'.'.$rsEvento['pgn_adjunto_ext']);
							@unlink(DATA_DIR.DS.'file'.DS.'agenda'.DS.$idEvento.'.'.$rsEvento['pgn_adjunto_ext']);

							$dataUpdate = ['pgn_adjunto_nombre' => '',
				   									 'pgn_adjunto_ext' => ''];

				   		$tblPersonaAgenda->update($dataUpdate, ['conditions' => 'pgn_id = ?', 'bind' => [$idEvento]]);

							$status = 2;
						}
					}
				}
			}

			echo json_encode(['status' => $status]);
		}

		public function getListaAdjunto()
		{
			echo Main_Fe_Wgt_ContenidoListaEventoAdjunto::render();
		}

		public function agregaritemTarea()
		{
			header('Content-Type: application/json');

			if($_POST['idEvento'] == '')
			{
				$error['idEvento'] = 'No esta definido el evento';
			}

			if($_POST['itemTarea'] == '')
			{
				$error['itemTarea'] = 'Ingrese la tarea';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$tblPersonaAgendaTarea = new Personas_Ds_PersonaAgendaTarea();

			$datosTarea = ['pgt_pgn_id' => $_POST['idEvento'],
										 'pgt_tarea' => $_POST['itemTarea'],
										 'pgt_procentaje' => 0];

			$tblPersonaAgendaTarea->insert($datosTarea);

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function calificarItemTarea()
		{
			header('Content-Type: application/json');
			
			if($_POST['idEvento'] == '')
			{
				$error['idEvento'] = 'No esta definido el evento';
			}
			if($_POST['itemTarea'] == '')
			{
				$error['itemTarea'] = 'No esta definido la tarea';
			}
			if($_POST['estado'] == '')
			{
				$error['estado'] = 'No esta dedinido el estado';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$tblPersonaAgendaTarea = new Personas_Ds_PersonaAgendaTarea();
			$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

			if($_POST['estado'] == 2)
			{
				$datosTarea = ['pgt_estado' => 1,
											 'pgt_prs_id_realizado' => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
											 'pgt_usu_id_realizado' => $_SESSION[FE_USER_SESSION]['usu_id']];
			}
			else
			{
				$datosTarea = ['pgt_estado' => 0,
											 'pgt_prs_id_realizado' => NULL,
											 'pgt_usu_id_realizado' => NULL];
			}

			$tblPersonaAgendaTarea->update($datosTarea, ['conditions' => 'pgt_id = ?', 'bind' => [$_POST['itemTarea']]]);

			$rsAgendaTareas = $tblPersonaAgendaTarea->getAll(['pgt_pgn_id' => $_POST['idEvento']]);

			$itemTotales = 0;
			$itemRealizados = 0;
			$itemFaltantes = 0;

			if($rsAgendaTareas !== FALSE)
			{
				foreach ($rsAgendaTareas as $item)
				{
					$itemTotales++;

					if($item['pgt_estado'] == 1)
					{
						$itemRealizados++;
					}
					else
					{
						$itemFaltantes++;
					}
				}
			}

			$porcentajeRealizado = 0;

			if($itemTotales > 0)
			{
				if($itemTotales == $itemRealizados)
				{
					$porcentajeRealizado = 100;
				}
				else
				{
					$porcentajeRealizado = ceil(($itemRealizados*100)/$itemTotales);
				}
			}

			$tblPersonaAgenda->update(['pgn_porcentaje' => $porcentajeRealizado], ['conditions' => 'pgn_id = ?', 'bind' => [$_POST['idEvento']]]);

			/*registrar suceso*/
      global $scs;
 			$idSuceso = $scs->registrarSuceso(PROC_AGENDA, $_POST['idEvento'], HITO_AGENDA_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
				
			if($porcentajeRealizado == 100)
			{
				//enviar notificaciones sobre conclusion de tareas
				//enviar correos a los invitados
				exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailEventoTareasCulminadas.php ".$_POST['idEvento']." >/dev/null 2>&1 &");

				/*registrar notificaciones*/
				global $ntf;

				//registar notificaciones
	      $ntf->notificarAgendaEventoTareasCulminadas($idSuceso, $_POST['idEvento'], $_SESSION[FE_USER_SESSION]['usu_id']);
			}

			$response = ['status' => 2, 'data' => ['item_total' => $itemTotales, 'item_realizados' => $itemRealizados, 'item_faltantes' => $itemFaltantes, 'item_porcentaje_realizado' => $porcentajeRealizado]];
			echo json_encode($response);
			exit();
		}

		public function getListaTareas()
		{
			echo Main_Fe_Wgt_ContenidoListaEventoTareas::render();
		}

		public function quitarItemTarea()
		{
			header('Content-Type: application/json');

			$idTarea = $_POST['idItemTarea'];

			$idEvento = $_POST['idEvento'];

			if($idTarea != '' && $idEvento != '')
			{
				$tblPersonaAgendaTarea = new Personas_Ds_PersonaAgendaTarea();

				$tblPersonaAgendaTarea->delete('pgt_id = ' . $idTarea);
			}

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function eliminarEvento()
		{
			$idEvento = $_POST['idEvento'];

			if($idEvento != '')
			{
				$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

				$rsEvento = $tblPersonaAgenda->getRow(['pgn_id' => $idEvento]);

				if($rsEvento !== FALSE)
				{
					if($rsEvento['pgn_prs_id'] == $_SESSION[FE_USER_SESSION]['__persona']['prs_id'])
					{
						$datosEvento = ['pgn_eliminado' => 1];

						$tblPersonaAgenda->update($datosEvento, ['conditions' => 'pgn_id = ?', 'bind' => [$idEvento]]);

						$tblPersonaAgendaInvitado = new Personas_Ds_PersonaAgendaInvitado();
				
						$tblPersonaAgendaInvitado->delete('pgi_pgn_id = '.$idEvento);
					}
				}
			}
		}
	}