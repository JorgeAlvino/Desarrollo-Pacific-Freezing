<?php

class Main_Fe_Wgt_ListaNotificacionesAgenda
{
	public function render()
	{
		$tipoNotificacion = bmgPrm(3);
		
		$tblNotificacion = new Fw_Ds_Notificacion();

		$rsNotificaciones = $tblNotificacion->getNotificacionesPendientes($_SESSION[FE_USER_SESSION]['usu_id'], 2);
		//$rsNotificaciones = $tblNotificacion->getAll(array('ntf_usu_id_from' => $_SESSION[FE_USER_SESSION]['usu_id'], 'ntf_estado' => 0));
		
		//$listaNotificaciones = [];
		//$ultimaNotificacion = [];

		if(count($rsNotificaciones) > 0)
		{
			$tblUsuario = new Usuarios_Ds_Usuario();
			$tblEmpresa = new Empresas_Ds_Empresa();
			$tblSuceso = new Fw_Ds_Suceso();
			$tblPersona = new Personas_Ds_Persona();

			$nroNotificaciones = 0;

			foreach ($rsNotificaciones as $item)
			{
				$nroNotificaciones++;
				$btnCierre = false;

				if($item['ntf_mod_id'] == MOD_AGENDA)
				{
					$icono = 'event';

					if($item['ntf_proceso_clave'] == PROC_AGENDA)
					{
						$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

						$rsEventoAgenda = $tblPersonaAgenda->getAgenda($item['ntf_proceso_valor']);

						if($item['ntf_hito'] == HITO_AGENDA_REGISTRADO)
						{
							$accion = 'Invitación	al evento: <strong>'.$rsEventoAgenda['pgn_titulo'].'</strong>';
							//$url = WEB_ROOT . '/#asistencia/listado-permisos/' . $rsFctRetencion['cre_id'];
							$url = WEB_ROOT . '/#main/agenda/evento/' . $rsEventoAgenda['pgn_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}

							$adicional = '<small>';

							$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

							if($rsSuceso !== FALSE)
							{
								$fechaSuceso = new DateTime($rsEventoAgenda['pgn_fecha_inicio'] .' '.$rsEventoAgenda['pgn_hora_inicio']);

								$adicional.= 'Para el ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
							}

							$adicional.= '</small>';

							$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

							$actor = 'Registrado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
						}
						elseif($item['ntf_hito'] == HITO_AGENDA_MODIFICADO)
						{
							$accion = 'Modificación del evento: <strong>'.$rsEventoAgenda['pgn_titulo'].'</strong>';
							//$url = WEB_ROOT . '/#asistencia/listado-permisos/' . $rsFctRetencion['cre_id'];
							$url = WEB_ROOT . '/#main/agenda/evento/' . $rsEventoAgenda['pgn_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}

							$adicional = '<small>';

							$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

							if($rsSuceso !== FALSE)
							{
								$fechaSuceso = new DateTime($rsEventoAgenda['pgn_fecha_inicio'] .' '.$rsEventoAgenda['pgn_hora_inicio']);

								$adicional.= 'Modificado el ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
							}

							$adicional.= '</small>';

							$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

							$actor = 'Modificado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
						}
						elseif($item['ntf_hito'] == HITO_AGENDA_RECORDATORIO)
						{
							$accion = 'Recordatorio del evento: <strong>'.$rsEventoAgenda['pgn_titulo'].'</strong>';
							//$url = WEB_ROOT . '/#asistencia/listado-permisos/' . $rsFctRetencion['cre_id'];
							$url = WEB_ROOT . '/#main/agenda/evento/' . $rsEventoAgenda['pgn_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}

							$adicional = '<small>';

							$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

							if($rsSuceso !== FALSE)
							{
								$fechaSuceso = new DateTime($rsEventoAgenda['pgn_fecha_inicio'] .' '.$rsEventoAgenda['pgn_hora_inicio']);

								$adicional.= 'Recordatorio del ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
							}

							$adicional.= '</small>';

							$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

							$actor = 'Recordado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
						}
						elseif($item['ntf_hito'] == HITO_AGENDA_TAREAS_CULMINADAS)
						{
							$icono = 'format_list_bulleted';
							
							$accion = 'Culminación de las tareas: <strong>'.$rsEventoAgenda['pgn_titulo'].'</strong>';
							//$url = WEB_ROOT . '/#asistencia/listado-permisos/' . $rsFctRetencion['cre_id'];
							$url = WEB_ROOT . '/#main/agenda/evento/' . $rsEventoAgenda['pgn_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}

							$adicional = '<small>';

							$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

							if($rsSuceso !== FALSE)
							{
								$fechaSuceso = new DateTime($rsEventoAgenda['pgn_fecha_inicio'] .' '.$rsEventoAgenda['pgn_hora_inicio']);

								$adicional.= 'Realizado el ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
							}

							$adicional.= '</small>';

							$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

							$actor = 'Modificado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
						}
					}
				}
				elseif($item['ntf_mod_id'] == MOD_ACTIVIDAD)
				{					
					$icono = 'line_style';

					if($item['ntf_proceso_clave'] == PROC_ACTIVIDAD)
					{
						$tblPersonaActividad = new Personas_Ds_PersonaActividad();
						
						$rsActividad = $tblPersonaActividad->getActividad($item['ntf_proceso_valor']);

						if($item['ntf_hito'] == HITO_ACTIVIDAD_REGISTRADO)
						{
							$accion = 'Asignación de actividad: <strong>'.$rsActividad['pac_titulo'].'</strong>';
							//$url = WEB_ROOT . '/#asistencia/listado-permisos/' . $rsFctRetencion['cre_id'];
							$url = WEB_ROOT . '/#main/actividades/actividad/' . $rsActividad['pac_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}

							$adicional = '<small>';

							$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

							if($rsSuceso !== FALSE)
							{
								$fechaSuceso = new DateTime($rsActividad['pac_fecha_inicio'] .' '.$rsActividad['pac_hora_inicio']);

								$adicional.= 'Inicia el ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
							}

							$adicional.= '</small>';

							$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

							$actor = 'Registrado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
						}
						elseif($item['ntf_hito'] == HITO_ACTIVIDAD_MODIFICADO)
						{
							$accion = 'Modificación de la actividad: <strong>'.$rsActividad['pac_titulo'].'</strong>';
							//$url = WEB_ROOT . '/#asistencia/listado-permisos/' . $rsFctRetencion['cre_id'];
							$url = WEB_ROOT . '/#main/actividades/actividad/' . $rsActividad['pac_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}

							$adicional = '<small>';

							$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

							if($rsSuceso !== FALSE)
							{
								$fechaSuceso = new DateTime($rsActividad['pac_fecha_inicio'] .' '.$rsActividad['pac_hora_inicio']);

								$adicional.= 'Inicia el ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
							}

							$adicional.= '</small>';

							$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

							$actor = 'Modificado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
						}
						/*elseif($item['ntf_hito'] == HITO_AGENDA_TAREAS_CULMINADAS)
						{
							$icono = 'format_list_bulleted';
							
							$accion = 'Culminación de las tareas: <strong>'.$rsEventoAgenda['pgn_titulo'].'</strong>';
							//$url = WEB_ROOT . '/#asistencia/listado-permisos/' . $rsFctRetencion['cre_id'];
							$url = WEB_ROOT . '/#main/agenda/evento/' . $rsEventoAgenda['pgn_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}

							$adicional = '<small>';

							$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

							if($rsSuceso !== FALSE)
							{
								$fechaSuceso = new DateTime($rsEventoAgenda['pgn_fecha_inicio'] .' '.$rsEventoAgenda['pgn_hora_inicio']);

								$adicional.= 'Realizado el ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
							}

							$adicional.= '</small>';

							$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

							$actor = 'Modificado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
						}*/
					}
				}

				$listaNotificaciones[] = array('id' => $item['ntf_id'],
																			 'icono' => $icono,
																			 'accion' => $accion,
																			 'actor' => $actor,
																			 'adicional' => $adicional,
																			 'tipo' => $item['ntf_tipo'],
																			 'url' => $url,
																			 'btn_cierre' => $btnCierre);

				/*$listaNotificaciones[] = array('accion' => $accion,
																			 'idProceso' => $idProceso,
																			 'codigoProceso' => $codigoProceso,
																			 'proceso' => $item['ntf_proceso_clave']);*/
			}

			//var_dump($listaNotificaciones);
		}

		if(count($listaNotificaciones) > 0 && $tipoNotificacion == 2) // 2: es nueva notificacion
		{
			$ultimaNotificacion = ['id' => $listaNotificaciones[0]['id'],
														 'icono' => $listaNotificaciones[0]['icono'],
														 'accion' => strip_tags($listaNotificaciones[0]['accion']),
														 'actor' => strip_tags($listaNotificaciones[0]['actor']),
														 'adicional' => strip_tags($listaNotificaciones[0]['adicional']),
														 'tipo' => $listaNotificaciones[0]['tipo'],
														 'url' => $listaNotificaciones[0]['url'],
														 'btn_cierre' => $listaNotificaciones[0]['btn_cierre'],
														 ];
		}

		$volt= new Volt();
		
    $volt->listaNotificaciones = $listaNotificaciones; 

    $volt->test_the_if = true;

    $html = $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_options_notificaciones_agenda.tpl');

    return array('tipo'=> 1, 'cantidad' => $nroNotificaciones, 'html' => $html, 'notice' => $ultimaNotificacion);

	}
}