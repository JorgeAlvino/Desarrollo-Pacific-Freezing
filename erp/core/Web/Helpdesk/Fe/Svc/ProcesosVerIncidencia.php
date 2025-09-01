<?php
	class Helpdesk_Fe_Svc_ProcesosVerIncidencia
	{
		public function descargarAdjunto()
		{
			if($_POST['idAdjunto'] != '')
			{
				$tblHelpdeskIncidenciaAdjunto = new Helpdesk_Ds_IncidenciaAdjunto();

				$rsHelpdeskIncidenciaAdjunto = $tblHelpdeskIncidenciaAdjunto->getRow(['hia_id' => $_POST['idAdjunto']]);

				if($rsHelpdeskIncidenciaAdjunto !== FALSE)
				{
					if(file_exists(DATA_DIR.DS.'file'.DS.'incidencia_adjunto'.DS.'ina_'.$rsHelpdeskIncidenciaAdjunto['hia_id'].'.'.$rsHelpdeskIncidenciaAdjunto['hia_extencion']))
					{
						header('Content-Description: File Transfer');
				    header('Content-Type: application/octet-stream');
				    header('Content-Disposition: attachment; filename="'. 'ina_'.$rsHelpdeskIncidenciaAdjunto['hia_id'].'_'.$rsHelpdeskIncidenciaAdjunto['hia_nombre'].'.'.$rsHelpdeskIncidenciaAdjunto['hia_extencion'].'"');
				    header('Content-Transfer-Encoding: binary');
				    header('Cache-Control: must-revalidate');
				    header('Content-Length: '.filesize(DATA_DIR.DS.'file'.DS.'incidencia_adjunto'.DS.'ina_'.$rsHelpdeskIncidenciaAdjunto['hia_id'].'.'.$rsHelpdeskIncidenciaAdjunto['hia_extencion']));
						
						try
						{
							$page = file_get_contents(DATA_DIR.DS.'file'.DS.'incidencia_adjunto'.DS.'ina_'.$rsHelpdeskIncidenciaAdjunto['hia_id'].'.'.$rsHelpdeskIncidenciaAdjunto['hia_extencion']);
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
		

		public function listaColaboradores()
		{
			Helpdesk_Fe_Wgt_ListadoColaboradores::render();
		}

		public function cambiarEstado()
		{
			header('Content-Type: application/json');

			if($_POST['iptIdEstado'] == 3) //cuando es programado
			{
				if($_POST['_iptFechaProgramacion'] == '')
				{
					$error['_iptFechaProgramacion'] = 'Seleccione un fecha';
				}
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$dataIncidencia['hin_estado'] = $_POST['iptIdEstado'];

			if($_POST['iptIdEstado'] ==  3)
			{
				$fechaProgramacion = DateTime::createFromFormat('d/m/Y H:i', $_POST['_iptFechaProgramacion']);

				$dataIncidencia['hin_fecha_accion'] = $fechaProgramacion->format('Y-m-d');
				$dataIncidencia['hin_hora_accion'] = $fechaProgramacion->format('H:i:s');
			}

			if($_POST['iptComentario'] != '')
			{				
				$dataIncidencia['hin_comentario'] = $_POST['iptComentario'];
			}

			$tblHelpdeskIncidencia = new Helpdesk_Ds_Incidencia();

			$tblHelpdeskIncidencia->update($dataIncidencia, ['conditions' => 'hin_id = ?', 'bind' => [$_POST['iptIdIncidencia']]]);

			//registrar accion

			$hitoEstado = [1 => HITO_HELPDESK_ENVIADO,
										 2 => HITO_HELPDESK_REVISADO,
										 3 => HITO_HELPDESK_PROGRAMADO,
										 4 => HITO_HELPDESK_EN_ATENCION,
										 5 => HITO_HELPDESK_SOLUCIONADO,
										 6 => HITO_HELPDESK_CERRADO];

			$fechaHora = new DateTime();

			$dataAccion = ['hia_fecha_hora' => $fechaHora->format('Y-m-d H:i:s'),
										 'hia_hin_id' => $_POST['iptIdIncidencia'],
										 'hia_hes_id' => $_POST['iptIdEstado'],
										 'hia_hito' => $hitoEstado[$_POST['iptIdEstado']],
										 'hia_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id'],
										 'hia_prs_id_creador' => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
										 'hia_ip' => $_SESSION[FE_USER_SESSION]['__ip_local']];

			if($_POST['iptIdEstado'] ==  3)
			{
				$dataAccion['hia_fecha_accion'] = $fechaProgramacion->format('Y-m-d');
				$dataAccion['hia_hora_accion'] = $fechaProgramacion->format('H:i:s');
			}

			if($_POST['iptComentario'] != '')
			{
				$dataAccion['hia_comentario'] = $_POST['iptComentario'];
			}

			$dataAccion['hia_data'] = json_encode($dataAccion);

			$tblHelpdeskIncidenciaAccion = new Helpdesk_Ds_IncidenciaAccion();

			$idIncidenciaAccion = $tblHelpdeskIncidenciaAccion->insert($dataAccion);

			//registrar suceso
			global $scs;
			$idSuceso = $scs->registrarSuceso(PROC_HELPDESK, $_POST['iptIdIncidencia'], $hitoEstado[$_POST['iptIdEstado']], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $dataIncidencia);

			//registrar notificacion
			global $ntf;
			$ntf->notificarAccionIncidencia($idSuceso, $_POST['iptIdIncidencia'], $hitoEstado[$_POST['iptIdEstado']]);

			if($_POST['iptIdEstado'] == 3) //cuando es programado
			{
				//enviar correo al propietario
				exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailHelpdeskProgramado.php ".$_POST['iptIdIncidencia']." >/dev/null 2>&1 &");
			}

			if($_POST['iptIdEstado'] == 5) //cuando es solucionado
			{
				//enviar correo al propietario
				exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailHelpdeskSolucionado.php ".$_POST['iptIdIncidencia']." >/dev/null 2>&1 &");
			}

			if($_POST['iptIdEstado'] == 6) //cuando es cerrado
			{
				//enviar correo al propietario
				exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailHelpdeskCerrado.php ".$_POST['iptIdIncidencia']." >/dev/null 2>&1 &");
			}

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}


		public function asignarColaborador()
		{
			header('Content-Type: application/json');
				
			if($_POST['iptIdIncidencia'] != '' && $_POST['iptIdColaborador'] != '' && $_POST['iptIdUsuario'] != '')
			{
				$dataIncidencia = ['hin_usu_id_asignado' => $_POST['iptIdUsuario'],
													 'hin_prs_id_asignado' => $_POST['iptIdColaborador']];

				$tblHelpdeskIncidencia = new Helpdesk_Ds_Incidencia();

				$tblHelpdeskIncidencia->update($dataIncidencia, ['conditions' => 'hin_id = ?', 'bind' => [$_POST['iptIdIncidencia']]]);

				//registrar accion

				$fechaHora = new DateTime();

				$dataAccion = ['hia_fecha_hora' => $fechaHora->format('Y-m-d H:i:s'),
											 'hia_hin_id' => $_POST['iptIdIncidencia'],
											 'hia_hito' => HITO_HELPDESK_ASIGNADO,
											 'hia_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id'],
											 'hia_prs_id_creador' => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
											 'hia_usu_id_asignado' =>$_POST['iptIdUsuario'],
											 'hia_prs_id_asignado' =>$_POST['iptIdColaborador'],
											 'hia_ip' => $_SESSION[FE_USER_SESSION]['__ip_local']];

				$dataAccion['hia_data'] = json_encode($dataAccion);

				$tblHelpdeskIncidenciaAccion = new Helpdesk_Ds_IncidenciaAccion();

				$idIncidenciaAccion = $tblHelpdeskIncidenciaAccion->insert($dataAccion);

				//registrar suceso
				global $scs;
				$idSuceso = $scs->registrarSuceso(PROC_HELPDESK, $_POST['iptIdIncidencia'], HITO_HELPDESK_ASIGNADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $dataIncidencia);

				//registrar notificacion
				global $ntf;
				$ntf->notificarAsignacionIncidencia($idSuceso, $_POST['iptIdIncidencia']);
				$ntf->notificarAsignadoIncidencia($idSuceso, $_POST['iptIdIncidencia']);

				//enviar correo al que se le asigno la incidencia
				exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailHelpdeskAsignado.php ".$_POST['iptIdIncidencia']." >/dev/null 2>&1 &");

				//enviar correo al creador de la incidencia
				exec('php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSendMailHelpdeskAsignacion.php ".$_POST['iptIdIncidencia']." >/dev/null 2>&1 &");

				$response = ['status' => 2];
				echo json_encode($response);
				exit();
			}
			else
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}
		}
	}