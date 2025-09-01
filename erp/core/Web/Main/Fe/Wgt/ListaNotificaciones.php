<?php

class Main_Fe_Wgt_ListaNotificaciones
{
	public function render()
	{
		$tipoNotificacion = bmgPrm(3);
		
		$tblNotificacion = new Fw_Ds_Notificacion();

		$rsNotificaciones = $tblNotificacion->getNotificacionesPendientes($_SESSION[FE_USER_SESSION]['usu_id']);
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

				if($item['ntf_mod_id'] == MOD_PEDIDOS)
				{
					$tblPedido = new Pedidos_Ds_Pedido();				

					if($item['ntf_proceso_clave'] == PROC_PEDIDO)
					{
						$icono = 'shopping_basket';
						
						$rsPedido = $tblPedido->getRow(array('ped_id' => $item['ntf_proceso_valor']));

						if($item['ntf_hito'] == HITO_PEDIDO_INGRESADO)
						{
							$accion = 'Tiene <strong>por aprobar</strong> el pedido Nro: <strong>'.$rsPedido['ped_codigo'].'</strong>';
							$url = WEB_ROOT . '/#pedidos/ver-pedido/' . $rsPedido['ped_id'];
						}
						elseif($item['ntf_hito'] == HITO_PEDIDO_APROBADO)
						{
							if($item['ntf_tipo'] == 1)
							{
								$accion = '<strong>Aprobaron</strong> su pedido Nro: <strong>'.$rsPedido['ped_codigo'].'</strong>';
								$url = WEB_ROOT . '/#pedidos/ver-pedido/' . $rsPedido['ped_id'];
								$btnCierre = true;
							}
							else
							{
								$accion = 'Tiene <strong>por atender</strong> el pedido Nro: <strong>'.$rsPedido['ped_codigo'].'</strong>';
								$url = WEB_ROOT . '/#pedidos/atencion-pedido/' . $rsPedido['ped_codigo'].'/'.$rsPedido['ped_emp_id_destino'].'/'.$rsPedido['ped_emo_id_destino'];
							}
						}
						elseif($item['ntf_hito'] == HITO_PEDIDO_ATENDIDO)
						{
							$accion = '<strong>Atendieron</strong> su pedido Nro: <strong>'.$rsPedido['ped_codigo'].'</strong>';
							$url = WEB_ROOT . '/#pedidos/ver-pedido/' . $rsPedido['ped_id'];
							$btnCierre = true;
						}

						$rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $rsPedido['ped_emp_id_origen']));

						$adicional = '<small>';

						if($rsEmpresa !== FALSE)
						{
							$adicional.= $rsEmpresa['emp_nombre']. '<br/> ';
						}

						$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

						if($rsSuceso !== FALSE)
						{
							$fechaSuceso = new DateTime($rsSuceso['suc_fecha_hora']);

							$adicional.= 'El ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
						}

						$adicional.= '</small>';

						$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

						$actor = 'Realizado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
					}
					elseif($item['ntf_proceso_clave'] == PROC_SERVICIO)
					{
						$icono = 'build';

						$tblServicio = new Pedidos_Ds_Servicio();

						$rsServicio = $tblServicio->getRow(array('ser_id' => $item['ntf_proceso_valor']));

						if($item['ntf_hito'] == HITO_SERVICIO_INGRESADO)
						{
							$accion = 'Ha <strong>Ingresado</strong> una solicitud de Servicio Nro: <strong>'.$rsServicio['ser_codigo'].'</strong>';
							$url = WEB_ROOT . '/#pedidos/ver-servicio/' . $rsServicio['ser_id'];
							$btnCierre = true;
						}

						if($item['ntf_hito'] == HITO_SERVICIO_APROBADO)
						{
							$accion = 'Se <strong>Aprobó</strong> su solicitud de Servicio Nro: <strong>'.$rsServicio['ser_codigo'].'</strong>';
							$url = WEB_ROOT . '/#pedidos/ver-servicio/' . $rsServicio['ser_id'];
							$btnCierre = true;
						}

						if($item['ntf_hito'] == HITO_SERVICIO_PROCESADO)
						{
							$accion = 'Se <strong>Procesó</strong> la solicitud de Servicio Nro: <strong>'.$rsServicio['ser_codigo'].'</strong>';
							$url = WEB_ROOT . '/#pedidos/ver-servicio/' . $rsServicio['ser_id'];
							$btnCierre = true;
						}

						if($item['ntf_hito'] == HITO_SERVICIO_CONFORME)
						{
							$accion = 'Se <strong>Dio conformidad</strong> a la solicitud de Servicio Nro: <strong>'.$rsServicio['ser_codigo'].'</strong>';
							$url = WEB_ROOT . '/#pedidos/ver-servicio/' . $rsServicio['ser_id'];
							$btnCierre = true;
						}

						$rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $rsServicio['ser_emp_id_origen']));

						$adicional = '<small>';

						if($rsEmpresa !== FALSE)
						{
							$adicional.= $rsEmpresa['emp_nombre']. '<br/> ';
						}

						$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

						if($rsSuceso !== FALSE)
						{
							$fechaSuceso = new DateTime($rsSuceso['suc_fecha_hora']);

							$adicional.= 'El ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
						}

						$adicional.= '</small>';

						$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

						$actor = 'Realizado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
					}
				}
				elseif($item['ntf_mod_id'] == MOD_FACTURACION)
				{
					$tblFctDocumento = new Facturacion_Ds_FctDocumento();

					$icono = 'layers';

					if($item['ntf_proceso_clave'] == PROC_FCT_DOCUMENTO)
					{
						$rsFctDocumento = $tblFctDocumento->getRow(array('doc_id' => $item['ntf_proceso_valor']));
						
						if($item['ntf_hito'] == HITO_FCT_DOCUMENTO_INGRESADO)
						{
							$accion = 'Tiene <strong>por aprobar</strong> el Documento Nro: <strong>'.$rsFctDocumento['doc_id'].' - serie '.$rsFctDocumento['doc_dos_serie'].'</strong>';
							$url = WEB_ROOT . '/#facturacion/ver-documento/' . $rsFctDocumento['doc_id'];
						}
						elseif($item['ntf_hito'] == HITO_FCT_DOCUMENTO_APROBADO_PARCIAL)
						{
							if($item['ntf_tipo'] == 1)
							{
								$accion = '<strong>Aprobaron</strong> el Documento Nro: <strong>'.$rsFctDocumento['doc_id'].' - serie '.$rsFctDocumento['doc_dos_serie'].'</strong>';
								$url = WEB_ROOT . '/#facturacion/ver-documento/' . $rsFctDocumento['doc_id'];
								$btnCierre = true;
							}
							else
							{
								$accion = 'Tiene <strong>por aprobar</strong> el Documento Nro: <strong>'.$rsFctDocumento['doc_id'].' - serie '.$rsFctDocumento['doc_dos_serie'].'</strong>';
								$url = WEB_ROOT . '/#facturacion/ver-documento/' . $rsFctDocumento['doc_id'];
							}
						}
						elseif($item['ntf_hito'] == HITO_FCT_DOCUMENTO_APROBADO)
						{
							$accion = '<strong>Aprobaron</strong> el Documento Nro: <strong>'.$rsFctDocumento['doc_id'].' - serie '.$rsFctDocumento['doc_dos_serie'].'</strong>';
							$url = WEB_ROOT . '/#facturacion/ver-documento/' . $rsFctDocumento['doc_id'];
							$btnCierre = true;
						}

						$rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $rsFctDocumento['doc_emp_id']));

						$adicional = '<small>';

						if($rsEmpresa !== FALSE)
						{
							$adicional.= $rsEmpresa['emp_nombre']. '<br/> ';
						}

						$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

						if($rsSuceso !== FALSE)
						{
							$fechaSuceso = new DateTime($rsSuceso['suc_fecha_hora']);

							$adicional.= 'El ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
						}

						$adicional.= '</small>';

						$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

						$actor = 'Realizado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
					}
				}
				elseif($item['ntf_mod_id'] == MOD_RETENCIONES)
				{
					$tblFctRetencion = new Retenciones_Ds_FctComprobanteRetencion();

					$icono = 'layers';

					if($item['ntf_proceso_clave'] == PROC_FCT_RETENCION)
					{
						$rsFctRetencion = $tblFctRetencion->getRow(array('cre_id' => $item['ntf_proceso_valor']));

						if($item['ntf_hito'] == HITO_FCT_RETENCION_INGRESADO)
						{
							$accion = 'Han <strong>ingresado</strong> la retención Nro: <strong>'.$rsFctRetencion['cre_id'].' - serie '.$rsFctRetencion['cre_serie_codigo'].'</strong>';
							$url = WEB_ROOT . '/#retenciones/ver-retencion/' . $rsFctRetencion['cre_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}
						}

						$rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $rsFctDocumento['cre_emp_id']));

						$adicional = '<small>';

						if($rsEmpresa !== FALSE)
						{
							$adicional.= $rsEmpresa['emp_nombre']. '<br/> ';
						}

						$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

						if($rsSuceso !== FALSE)
						{
							$fechaSuceso = new DateTime($rsSuceso['suc_fecha_hora']);

							$adicional.= 'El ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
						}

						$adicional.= '</small>';

						$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

						$actor = 'Realizado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
					}
				}
				elseif($item['ntf_mod_id'] == MOD_ASISTENCIA)
				{
					$icono = 'perm_contact_calendar';

					if($item['ntf_proceso_clave'] == PROC_ASISTENCIA_PERMISO)
					{
						$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

						$rsPersonaPermiso = $tblPersonaPermiso->getInformacionGeneral($item['ntf_proceso_valor']);

						if($item['ntf_hito'] == HITO_ASISTENCIA_PERMISO_INGRESADO)
						{
							$accion = 'Se a solicitado un <strong>permiso</strong>: <strong>'.$rsPersonaPermiso['tpe_nombre'].'</strong>';
							//$url = WEB_ROOT . '/#asistencia/listado-permisos/' . $rsFctRetencion['cre_id'];
							$url = WEB_ROOT . '/#asistencia/listado-permisos/accion-permiso/' . $rsPersonaPermiso['pep_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}
						}
						elseif($item['ntf_hito'] == HITO_ASISTENCIA_PERMISO_APROBADO)
						{
							$accion = 'Su <strong>permiso</strong>: <strong>'.$rsPersonaPermiso['tpe_nombre'].'</strong> ha sido <strong>Aprobado</strong>';
							//$url = WEB_ROOT . '/#asistencia/listado-permisos/' . $rsFctRetencion['cre_id'];
							$url = WEB_ROOT . '/#main/comisiones-permisos/ver-permiso/' . $rsPersonaPermiso['pep_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}	
						}
						elseif($item['ntf_hito'] == HITO_ASISTENCIA_PERMISO_RECHAZADO)
						{
							$accion = 'Su <strong>permiso</strong>: <strong>'.$rsPersonaPermiso['tpe_nombre'].'</strong> ha sido <strong>Rechazado</strong>';
							//$url = WEB_ROOT . '/#asistencia/listado-permisos/' . $rsFctRetencion['cre_id'];
							$url = WEB_ROOT . '/#main/comisiones-permisos/ver-permiso/' . $rsPersonaPermiso['pep_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}	
						}
						elseif($item['ntf_hito'] == HITO_ASISTENCIA_PERMISO_ANULADO)
						{
							$accion = 'Su <strong>permiso</strong>: <strong>'.$rsPersonaPermiso['tpe_nombre'].'</strong> ha sido <strong>Anulado</strong>';
							//$url = WEB_ROOT . '/#asistencia/listado-permisos/' . $rsFctRetencion['cre_id'];
							$url = WEB_ROOT . '/#main/comisiones-permisos/ver-permiso/' . $rsPersonaPermiso['pep_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}	
						}

						$adicional = '<small>';

						$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

						if($rsSuceso !== FALSE)
						{
							$fechaSuceso = new DateTime($rsSuceso['suc_fecha_hora']);

							$adicional.= 'El ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
						}

						$adicional.= '</small>';

						$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

						$actor = 'Realizado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
					}
					elseif($item['ntf_proceso_clave'] == PROC_ASISTENCIA_COMISION)
					{
						$tblAsistenciaPersonaComision = new Asistencia_Ds_PersonaAsistenciaComision();

						$rsPersonaAsistenciaComision = $tblAsistenciaPersonaComision->getInformacionGeneral($item['ntf_proceso_valor']);

						if($item['ntf_hito'] == HITO_ASISTENCIA_COMISION_INGRESADO)
						{
							$accion = 'Se a solicitado una <strong>salida por comisión</strong>, <strong>Nro: '.$rsPersonaAsistenciaComision['pac_id'].'</strong>';
							//$url = WEB_ROOT . '/#asistencia/listado-permisos/' . $rsFctRetencion['cre_id'];
							$url = WEB_ROOT . '/#asistencia/listado-comisiones/ver-comision/' . $rsPersonaAsistenciaComision['pac_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}
						}
						elseif($item['ntf_hito'] == HITO_ASISTENCIA_COMISION_APROBADO)
						{
							$accion = 'Su solicitud de <strong>salida por comisión</strong>: <strong> Nro. '.$rsPersonaAsistenciaComision['pac_id'].'</strong> ha sido <strong>Aprobado</strong>';
							//$url = WEB_ROOT . '/#asistencia/listado-permisos/' . $rsFctRetencion['cre_id'];
							$url = WEB_ROOT . '/#main/comisiones-permisos/ver-comision/' . $rsPersonaAsistenciaComision['pac_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}	
						}
						elseif($item['ntf_hito'] == HITO_ASISTENCIA_COMISION_RECHAZADO)
						{
							$accion = 'Su solicitud de <strong>salida por comisión</strong>: <strong> Nro. '.$rsPersonaAsistenciaComision['pac_id'].'</strong> ha sido <strong>Rechazado</strong>';
							//$url = WEB_ROOT . '/#asistencia/listado-permisos/' . $rsFctRetencion['cre_id'];
							$url = WEB_ROOT . '/#main/comisiones-permisos/ver-comision/' . $rsPersonaAsistenciaComision['pac_id'];

							if($item['ntf_tipo'] == 1)
							{
								$btnCierre = true;
							}	
						}


						$adicional = '<small>';

						$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

						if($rsSuceso !== FALSE)
						{
							$fechaSuceso = new DateTime($rsSuceso['suc_fecha_hora']);

							$adicional.= 'El ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
						}

						$adicional.= '</small>';

						$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

						$actor = 'Realizado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
					}
				}
				elseif($item['ntf_mod_id'] == MOD_HELPDESK)
				{
					$tblHelpdeskIncidencia = new Helpdesk_Ds_Incidencia();

					$icono = 'laptop_windows';

					if($item['ntf_proceso_clave'] == PROC_HELPDESK)
					{
						$rsIncidencia = $tblHelpdeskIncidencia->getRow(array('hin_id' => $item['ntf_proceso_valor']));

						if($item['ntf_hito'] == HITO_HELPDESK_ENVIADO)
						{
							$accion = 'Le <strong>enviaron</strong> la incidencia Nro: <strong>'.$rsIncidencia['hin_id'].'</strong>';
							$url = WEB_ROOT . '/#helpdesk/ver-incidencia/' . $rsIncidencia['hin_id'];
						}
						elseif($item['ntf_hito'] == HITO_HELPDESK_ASIGNADO)
						{
							$rsPersona = $tblPersona->getRow(['prs_id' => $rsIncidencia['hin_prs_id_asignado']]);

							if($item['ntf_tipo'] == 0)
							{
								$accion = 'Te <strong>asignaron</strong> la incidencia Nro: <strong>'.$rsIncidencia['hin_id'].'</strong>';
								$url = WEB_ROOT . '/#helpdesk/ver-incidencia/' . $rsIncidencia['hin_id'];					
							}
							else
							{
								$accion = '<strong>Asignaron</strong> su incidencia Nro: <strong>'.$rsIncidencia['hin_id'].'</strong> <br/>A:' . $rsPersona['prs_nombres'].' '.$rsPersona['prs_apellido_paterno'].' '.$rsPersona['prs_apellido_materno'];
								$url = WEB_ROOT . '#main/helpdesk-ver-incidencia/' . $rsIncidencia['hin_id'];
								$btnCierre = true;
							}
						}
						else
						{
							if($item['ntf_hito'] == HITO_HELPDESK_REVISADO)
							{
								$accion = 'han <strong>revisado</strong> su incidencia Nro: <strong>'.$rsIncidencia['hin_id'].'</strong>';								
							}
							elseif($item['ntf_hito'] == HITO_HELPDESK_PROGRAMADO)
							{
								$accion = 'han <strong>programado</strong> la atención de la incidencia Nro: <strong>'.$rsIncidencia['hin_id'].'</strong>';									
							}
							elseif($item['ntf_hito'] == HITO_HELPDESK_EN_ATENCION)
							{
								$accion = 'Estan <strong>atendiendo</strong> su incidencia Nro: <strong>'.$rsIncidencia['hin_id'].'</strong>';									
							}
							elseif($item['ntf_hito'] == HITO_HELPDESK_SOLUCIONADO)
							{
								$accion = 'han <strong>Solucionado</strong> su incidencia Nro: <strong>'.$rsIncidencia['hin_id'].'</strong>';									
							}
							elseif($item['ntf_hito'] == HITO_HELPDESK_CERRADO)
							{
								$accion = 'han <strong>Cerrado</strong> su incidencia Nro: <strong>'.$rsIncidencia['hin_id'].'</strong>';									
							}

							//$accion = 'Le <strong>enviaron</strong> la incidencia Nro: <strong>'.$rsIncidencia['hin_id'].'</strong>';
							$url = WEB_ROOT . '#main/helpdesk-ver-incidencia/' . $rsIncidencia['hin_id'];
							$btnCierre = true;
						}

						$adicional = '<small>';

						$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

						if($rsSuceso !== FALSE)
						{
							$fechaSuceso = new DateTime($rsSuceso['suc_fecha_hora']);

							$adicional.= 'El ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
						}

						$adicional.= '</small>';

						$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

						$actor = 'Realizado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
					}
				}

				elseif($item['ntf_mod_id'] == MOD_DOCUMENTOS)
				{
					if($item['ntf_proceso_clave'] == PROC_DOCUMENTO)
					{
						$icono = 'move_to_inbox';

						$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

						$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $item['ntf_proceso_valor']]);

						if($item['ntf_hito'] == HITO_DOCUMENTO_INGRESADO)
						{
							$accion = 'Tiene <strong>por aprobar</strong> el Documento Nro: <strong>'.$rsDcnDocumento['dcu_id'].' - serie '.$rsDcnDocumento['dcu_serie_numero'].'</strong>';
							$url = WEB_ROOT . '/#documentos/ver-documento/' . $rsDcnDocumento['dcu_id'];
							$btnCierre = true;
						}

						elseif($item['ntf_hito'] == HITO_DOCUMENTO_APROBADO)
						{
							if($item['ntf_tipo'] == 1)
							{
								$accion = '<strong>Aprobaron</strong> el Documento Nro: <strong>'.$rsDcnDocumento['dcu_id'].' - serie '.$rsDcnDocumento['dcu_serie_numero'].'</strong>';
								$url = WEB_ROOT . '/#documentos/ver-documento/' . $rsDcnDocumento['dcu_id'];
								$btnCierre = true;
							}
							elseif($item['ntf_tipo'] == 2)
							{
								$accion = 'Tiene <strong>por verificar</strong> el Documento Nro: <strong>'.$rsDcnDocumento['dcu_id'].' - serie '.$rsDcnDocumento['dcu_serie_numero'].'</strong>';
								$url = WEB_ROOT . '/#documentos/ver-documento/' . $rsDcnDocumento['dcu_id'];
								$btnCierre = true;
							}
						}

						elseif($item['ntf_hito'] == HITO_DOCUMENTO_DESAPROBADO)
						{
							$accion = '<strong>Desaprobaron</strong> el Documento Nro: <strong>'.$rsDcnDocumento['dcu_id'].' - serie '.$rsDcnDocumento['dcu_serie_numero'].'</strong>';
							$url = WEB_ROOT . '/#documentos/ver-documento/' . $rsDcnDocumento['dcu_id'];
							$btnCierre = true;
						}

						elseif($item['ntf_hito'] == HITO_DOCUMENTO_VERIFICADO)
						{
							if($item['ntf_tipo'] == 1) 
							{
								$accion = '<strong>Verificaron</strong> el Documento Nro: <strong>'.$rsDcnDocumento['dcu_id'].' - serie '.$rsDcnDocumento['dcu_serie_numero'].'</strong>';
								$url = WEB_ROOT . '/#documentos/ver-documento/' . $rsDcnDocumento['dcu_id'];
								$btnCierre = true;
							}
							elseif($item['ntf_tipo'] == 2) 
							{
								$accion = 'Tiene <strong>por programar</strong> el Documento Nro: <strong>'.$rsDcnDocumento['dcu_id'].' - serie '.$rsDcnDocumento['dcu_serie_numero'].'</strong>';
								$url = WEB_ROOT . '/#documentos/ver-documento/' . $rsDcnDocumento['dcu_id'];
								$btnCierre = true;
							}							
						}

						elseif($item['ntf_hito'] == HITO_DOCUMENTO_ANULADO)
						{
							if($item['ntf_tipo'] == 1) 
							{
								$accion = '<strong>Anularon</strong> el Documento Nro: <strong>'.$rsDcnDocumento['dcu_id'].' - serie '.$rsDcnDocumento['dcu_serie_numero'].'</strong>';
								$url = WEB_ROOT . '/#documentos/ver-documento/' . $rsDcnDocumento['dcu_id'];
								$btnCierre = true;
							}
							elseif($item['ntf_tipo'] == 2) 
							{
								$accion = 'Tiene <strong>anulado</strong> el Documento Nro: <strong>'.$rsDcnDocumento['dcu_id'].' - serie '.$rsDcnDocumento['dcu_serie_numero'].'</strong>';
								$url = WEB_ROOT . '/#documentos/ver-documento/' . $rsDcnDocumento['dcu_id'];
								$btnCierre = true;
							}							
						}

						elseif($item['ntf_hito'] == HITO_DOCUMENTO_PROGRAMADO)
						{
							$accion = '<strong>Programaron</strong> el Documento Nro: <strong>'.$rsDcnDocumento['dcu_id'].' - serie '.$rsDcnDocumento['dcu_serie_numero'].'</strong>';
							$url = WEB_ROOT . '/#documentos/ver-documento/' . $rsDcnDocumento['dcu_id'];
							$btnCierre = true;
						}

						elseif($item['ntf_hito'] == HITO_DOCUMENTO_CANCELADO)
						{
							if($item['ntf_tipo'] == 1) 
							{
								$accion = '<strong>Cancelaron</strong> el Documento Nro: <strong>'.$rsDcnDocumento['dcu_id'].' - serie '.$rsDcnDocumento['dcu_serie_numero'].'</strong>';
								$url = WEB_ROOT . '/#documentos/ver-documento/' . $rsDcnDocumento['dcu_id'];
								$btnCierre = true;
							}
							elseif($item['ntf_tipo'] == 2) 
							{
								$accion = 'Tiene <strong>cancelado</strong> el Documento Nro: <strong>'.$rsDcnDocumento['dcu_id'].' - serie '.$rsDcnDocumento['dcu_serie_numero'].'</strong>';
								$url = WEB_ROOT . '/#documentos/ver-documento/' . $rsDcnDocumento['dcu_id'];
								$btnCierre = true;
							}
						}

						elseif($item['ntf_hito'] == HITO_DOCUMENTO_EJECUTADO)
						{
							$accion = '<strong>Ejecutaron</strong> el Documento Nro: <strong>'.$rsDcnDocumento['dcu_id'].' - serie '.$rsDcnDocumento['dcu_serie_numero'].'</strong>';
							$url = WEB_ROOT . '/#documentos/ver-documento/' . $rsDcnDocumento['dcu_id'];
							$btnCierre = true;
						}

						elseif($item['ntf_hito'] == HITO_DOCUMENTO_PAGADO)
						{
							$accion = '<strong>Pagaron</strong> el Documento Nro: <strong>'.$rsDcnDocumento['dcu_id'].' - serie '.$rsDcnDocumento['dcu_serie_numero'].'</strong>';
							$url = WEB_ROOT . '/#documentos/ver-documento/' . $rsDcnDocumento['dcu_id'];
							$btnCierre = true;
						}

						$adicional = '<small>';

						$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

						if($rsSuceso !== FALSE)
						{
							$fechaSuceso = new DateTime($rsSuceso['suc_fecha_hora']);

							$adicional.= 'El ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
						}

						$adicional.= '</small>';

						$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

						$actor = 'Realizado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';

					}
					elseif($item['ntf_proceso_clave'] == PROC_DOCUMENTO_CARGO)
					{
						$icono = 'move_to_inbox';

						$tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo();

						$rsDcnDocumentoCargo = $tblDcnDocumentoCargo->getRow(['dcc_id' => $item['ntf_proceso_valor']]);

						if($item['ntf_hito'] == HITO_DOCUMENTO_CARGO_ENVIADO)
						{
							$accion = 'Tiene <strong>por Aceptar</strong> el Cargo de Documentos Serie: <strong>'.$rsDcnDocumentoCargo['dcc_codigo'].'</strong>';
							$url = WEB_ROOT . '/#documentos/ver-documento-cargo/' . $rsDcnDocumentoCargo['dcc_id'];
							$btnCierre = true;
						}

						if($item['ntf_hito'] == HITO_DOCUMENTO_CARGO_RECEPCIONADO)
						{
							$icono = 'all_inbox';

							$accion = '<strong>Recepcionaron</strong> el Cargo de Documentos Serie: <strong>'.$rsDcnDocumentoCargo['dcc_codigo'].'</strong>';
							$url = WEB_ROOT . '/#documentos/ver-documento-cargo/' . $rsDcnDocumentoCargo['dcc_id'];
							$btnCierre = true;
						}

						if($item['ntf_hito'] == HITO_DOCUMENTO_CARGO_RECHAZADO)
						{
							//$icono = 'all_inbox';
							$accion = '<strong>Rechazaron</strong> el Cargo de Documentos Serie: <strong>'.$rsDcnDocumentoCargo['dcc_codigo'].'</strong>';
							$url = WEB_ROOT . '/#documentos/ver-documento-cargo/' . $rsDcnDocumentoCargo['dcc_id'];
							$btnCierre = true;
						}

						$adicional = '<small>';

						$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

						if($rsSuceso !== FALSE)
						{
							$fechaSuceso = new DateTime($rsSuceso['suc_fecha_hora']);

							$adicional.= 'El ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
						}

						$adicional.= '</small>';

						$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

						$actor = 'Realizado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
					}
				}
				elseif($item['ntf_mod_id'] == MOD_FONDOS)
				{
					$tblFondo = new Fondos_Ds_Fondo();

					$icono = 'attach_money';

					if($item['ntf_proceso_clave'] == PROC_FONDO)
					{
						$rsFondo = $tblFondo->getRow(array('fon_id' => $item['ntf_proceso_valor']));
						
						if($item['ntf_hito'] == HITO_FONDO_INGRESADO)
						{
							$accion = 'Tiene <strong>pendiente por aprobar</strong> la solicitud de fondo Nro: <strong>' . $rsFondo['fon_codigo'] . '</strong>';
							$url = WEB_ROOT . '/#fondos/ver-fondo/' . $rsFondo['fon_id'];
							$btnCierre = true;
						}
						elseif($item['ntf_hito'] == HITO_FONDO_APROBADO)
						{
							$accion = '<strong>Aprobaron</strong> la solicitud de fondo Nro: <strong>' . $rsFondo['fon_codigo'] . '</strong>';
							$url = WEB_ROOT . '/#fondos/ver-fondo/' . $rsFondo['fon_id'];
							$btnCierre = true;
						}
						elseif($item['ntf_hito'] == HITO_FONDO_DESAPROBADO)
						{
							$accion = '<strong>Desaprobaron</strong> la solicitud de fondo Nro: <strong>' . $rsFondo['fon_codigo'] . '</strong>';
							$url = WEB_ROOT . '/#fondos/ver-fondo/' . $rsFondo['fon_id'];
							$btnCierre = true;
						}						

						$adicional = '<small>';

						$rsSuceso = $tblSuceso->getRow(array('suc_id' => $item['ntf_suc_id']));

						if($rsSuceso !== FALSE)
						{
							$fechaSuceso = new DateTime($rsSuceso['suc_fecha_hora']);

							$adicional.= 'El ' . $fechaSuceso->format('d/m/Y') . ' a las '.$fechaSuceso->format('G:i A');
						}

						$adicional.= '</small>';

						$rsUsuario = $tblUsuario->getUsuarioPersona($item['ntf_usu_id_de']);

						$actor = 'Realizado por: <strong>' . $rsUsuario['prs_nombres'] . ' ' . $rsUsuario['prs_apellido_paterno'] . '</strong>';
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

    $html = $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_options_notificaciones.tpl');

    return array('tipo'=> 1, 'cantidad' => $nroNotificaciones, 'html' => $html, 'notice' => $ultimaNotificacion);

	}
}