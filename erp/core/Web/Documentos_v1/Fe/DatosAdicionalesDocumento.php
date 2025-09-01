<?php

class Documentos_Fe_DatosAdicionalesDocumento
{
	public function render()
	{
		$idDocumento = bmgPrm(2);

		$volt = new Volt();

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento;
		$tblDcnDocumentoDetalle = new Documentos_Ds_DcnDocumentoDetalle;
		$tblDncDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

		$verDocumento = $tblDcnDocumento->verificarVerDocumento($idDocumento);

		$volt->verDocumento = $verDocumento;

		if ($verDocumento) {
			$tblUsuario = new Usuarios_Ds_Usuario();
			$tblEmpresa = new Empresas_Ds_Empresa();
			$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
			$tblLocalidad = new Main_Ds_Localidad();
			$tblPersonaPersona = new Personas_Ds_PersonaPersona();
			$tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
			$tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
			$tblDcnTipoMotivo = new Documentos_Ds_DcnTipoMotivo();
			$tblDcnTipoPago = new Documentos_Ds_DcnTipoPago();
			$tblDcnFormaPago = new Documentos_Ds_DcnFormaPago();
			$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
			$tblFctTipoMonedaCambio = new Facturacion_Ds_FctTipoMonedaCambio();
			$tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();
			$tblFctTipoNotaDebito = new Facturacion_Ds_FctTipoNotaDebito();
			$tblDcnDocumentoDcnComplemento = new Documentos_Ds_DcnDocumentoDcnComplemento();
			$tblDcnDocumentoArchivo = new Documentos_Ds_DcnDocumentoArchivo();
			$tblDcnDocumentoDcnRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();
			$tblDcnDocumentoRegimen = new Documentos_Ds_DcnDocumentoRegimen();
			$tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();
			$tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
			$tblPeriodo = new Main_Ds_Periodo();
			$tblFondo = new Fondos_Ds_Fondo();
			$tblFondoDetalle = new Fondos_Ds_FondoDetalle();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
			$fechaRegistro = new DateTime($rsDcnDocumento['dcu_fecha_registro'] . ' ' . $rsDcnDocumento['dcu_hora_registro']);

			$rsDcnDocumentoDetalle = $tblDcnDocumentoDetalle->getAll(['ddd_dcu_id' => $idDocumento]);

			if (count($rsDcnDocumentoDetalle) > 0) {
				foreach ($rsDcnDocumentoDetalle as $itemDocumento) {
					$movilidadFechaGasto = new DateTime($itemDocumento['ddd_movilidad_fecha_gasto']);

					$rsItemDocumento['ddd_movilidad_fecha_gasto_dia'] = $movilidadFechaGasto->format('d');
					$rsItemDocumento['ddd_movilidad_fecha_gasto_mes'] = $movilidadFechaGasto->format('m');
					$rsItemDocumento['ddd_movilidad_fecha_gasto_año'] = $movilidadFechaGasto->format('Y');
					$rsItemDocumento['ddd_movilidad_motivo_desplazamiento'] = $itemDocumento['ddd_movilidad_motivo_desplazamiento'];
					$rsItemDocumento['ddd_movilidad_destino'] = $itemDocumento['ddd_movilidad_destino'];
					$rsItemDocumento['ddd_movilidad_importe_gastado'] = $itemDocumento['ddd_movilidad_importe_gastado'];

					$gastosMovilidadPorDia = $tblDcnDocumentoDetalle->getGastosMovilidadPorDia($itemDocumento['ddd_movilidad_fecha_gasto']);

					if ($gastosMovilidadPorDia['ddd_id_maximo'] == $itemDocumento['ddd_id']) {
						$rsItemDocumento['ddd_movilidad_importe_gastado_dia'] = $gastosMovilidadPorDia['ddd_movilidad_importe_gastado_dia'];
					} else {
						$rsItemDocumento['ddd_movilidad_importe_gastado_dia'] = '- - -';
					}

					$listaDocumentoDetalle[] = $rsItemDocumento;
				}
			}

			$rsDcnDocumentoSunat = $tblDncDocumentoSunat->getRow(['dcs_dcu_id' => $idDocumento]);
			$rsDcnDocumentoRegimen = $tblDcnDocumentoRegimen->getRow(['dcr_dcu_id' => $idDocumento]);
			$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsDcnDocumento['dcu_emp_id']]);
			$rsEmpresaArea = $tblEmpresaArea->getRow(['ema_id' => $rsDcnDocumento['dcu_ema_id']]);
			$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsDcnDocumento['dcu_loc_id']]);

			$rsPersonaCreador = $tblUsuario->getUsuarioPersona($rsDcnDocumento['dcu_usu_id_creador']);
			$rsPersonaCreador['prs_nombres_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_nombres']));
			$rsPersonaCreador['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_paterno']));
			$rsPersonaCreador['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_materno']));
			$rsPersonaCreador['prs_cargo_format'] = ucwords(mb_strtolower($rsPersonaCreador['emc_cargo']));
			$rsPersonaCreador['dca_tipo_registrado'] = 'REGISTRADO';
			$rsPersonaCreador['dcu_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
			$rsPersonaCreador['dcu_hora_registro_format'] = $fechaRegistro->format('H:i:s');

			$rsDcnClaseDocumento = $tblDcnClaseDocumento->getRow(['cdo_id' => $rsDcnDocumento['dcu_cdo_id']]);
			$rsDcnTipoDocumento = $tblDcnTipoDocumento->getRow(['tdo_id' => $rsDcnDocumento['dcu_tdo_id']]);
			$rsDcnTipoMotivo = $tblDcnTipoMotivo->getRow(['dtm_id' => $rsDcnDocumento['dcu_dtm_id']]);
			$rsDcnTipoPago = $tblDcnTipoPago->getRow(['dtp_id' => $rsDcnDocumento['dcu_dtp_id']]);
			$rsDcnFormaPago = $tblDcnFormaPago->getRow(['dfp_id' => $rsDcnDocumento['dcu_dfp_id']]);
			$rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsDcnDocumento['dcu_tim_id']]);
			$rsFctTipoNotaCredito = $tblFctTipoNotaCredito->getRow(['tnc_id' => $rsDcnDocumento['dcu_tnc_id']]);
			$rsFctTipoNotaDebito = $tblFctTipoNotaDebito->getRow(['tnd_id' => $rsDcnDocumento['dcu_tnd_id']]);
			$rsDocumentoComplementos = $tblDcnDocumentoDcnComplemento->getDocumentosComplementos($idDocumento);
			$rsDocumentoArchivo = $tblDcnDocumentoArchivo->getAll(['dca_dcu_id' => $idDocumento, 'dca_estado' => 1]);
			$rsDocumentoCuentas = $tblDcnDocumentoDcnRemitenteCuenta->getCuentasPorIdDocumento($idDocumento);
			$rsDcnDocumentoRegimen = $tblDcnDocumentoRegimen->getRow(['dcr_dcu_id' => $idDocumento]);
			$rsDcnDocumentoAcciones = $tblDcnDocumentoAccion->getAll(['dca_dcu_id' => $idDocumento]);

			$listaPersonaAcciones = [];

			if (count($rsDcnDocumentoAcciones) > 0) {
				foreach ($rsDcnDocumentoAcciones as $itemAccion) {
					$rsPersona = $tblUsuario->getUsuarioPersona($itemAccion['dca_usu_id']);

					$rsPersona['prs_nombres_format'] = ucwords(mb_strtolower($rsPersona['prs_nombres']));
					$rsPersona['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_paterno']));
					$rsPersona['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_materno']));
					$rsPersona['prs_cargo_format'] = ucwords(mb_strtolower($rsPersona['emc_cargo']));

					$fechaAccion = new DateTime($itemAccion['dca_fecha_registro'] . ' ' . $itemAccion['dca_hora_registro']);

					$rsPersona['dca_fecha_registro_format'] = $fechaAccion->format('d/m/Y');
					$rsPersona['dca_hora_registro_format'] = $fechaAccion->format('H:i:s');

					if ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
						$rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
					} elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
						$rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
					} elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
						$rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
					} elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
						$rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
					} elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
						$rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
					} elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
						$rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
					} elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
						$rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
					} elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_EJECUTADO) {
						$rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_EJECUTADO;
					} elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
						$rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
					} elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
						$rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
					} elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
						$rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
					} elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
						$rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
					} elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
						$rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
					} elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO) {
						$rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO;
					}

					if ($itemAccion['dca_comentario'] != '') {
						$rsPersona['dca_comentario'] = $itemAccion['dca_comentario'];
					}

					$listaPersonaAcciones[] = $rsPersona;
				}
			}

			$valorTipoCambio = $tblFctTipoMonedaCambio->getTipoCambioFecha($rsDcnDocumento['dcu_fecha_emision']);

			$fechaRecepcion = new DateTime($rsDcnDocumento['dcu_fecha_recepcion'] . ' ' . $rsDcnDocumento['dcu_hora_recepcion']);
			$rsDcnDocumento['dcu_fecha_recepcion_format'] = $fechaRecepcion->format('d/m/Y');
			$rsDcnDocumento['dcu_hora_recepcion_format'] = $fechaRecepcion->format('G:i A');

			$fechaEmision = new DateTime($rsDcnDocumento['dcu_fecha_emision'] . ' ' . $rsDcnDocumento['dcu_hora_emision']);
			$rsDcnDocumento['dcu_fecha_emision_format'] = $fechaEmision->format('d/m/Y');

			$fechaVencimiento = new DateTime($rsDcnDocumento['dcu_fecha_vencimiento']);
			$rsDcnDocumento['dcu_fecha_vencimiento_format'] = $fechaVencimiento->format('d/m/Y');
			$rsDcnDocumento['dcu_anio_vencimiento_format'] = $fechaVencimiento->format('Y');
			$rsDcnDocumento['dcu_semana_vencimiento_format'] = $fechaVencimiento->format('W');

			$rsPeriodo = $tblPeriodo->getRow(['prd_periodo' => $rsDcnDocumento['dcu_anio_vencimiento_format']]);

			$rsPeriodoSemanaIsoProgramacion = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsDcnDocumento['dcu_pdi_id']]);
			$rsPeriodoSemanaIsoSustento = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsDcnDocumento['dcu_pdi_id_sustento']]);

			$fechaInicioProgramacion = new DateTime($rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio']);
			$fechaFinProgramacion = new DateTime($rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin']);
			$fechaInicioSustento = new DateTime($rsPeriodoSemanaIsoSustento['pdi_fecha_inicio']);
			$fechaFinSustento = new DateTime($rsPeriodoSemanaIsoSustento['pdi_fecha_fin']);
			$rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] = $fechaInicioProgramacion->format('d/m/Y');
			$rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] = $fechaFinProgramacion->format('d/m/Y');
			$rsPeriodoSemanaIsoSustento['pdi_fecha_inicio_sustento_format'] = $fechaInicioSustento->format('d/m/Y');
			$rsPeriodoSemanaIsoSustento['pdi_fecha_fin_sustento_format'] = $fechaFinSustento->format('d/m/Y');

			$rsPeriodoSemanaIsoVencimiento = $tblPeriodoSemanaIso->getRow(['pdi_numero' => $rsDcnDocumento['dcu_semana_vencimiento_format'], 'pdi_prd_id' => $rsPeriodo['prd_id']]);

			$fechaInicioVencimiento = new DateTime($rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio']);
			$fechaFinVencimiento = new DateTime($rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin']);
			$rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] = $fechaInicioVencimiento->format('d/m/Y');
			$rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] = $fechaFinVencimiento->format('d/m/Y');

			$rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $rsDcnDocumento['dcu_fod_id']]);
			$rsFondo = $tblFondo->getRow(['fon_id' => $rsFondoDetalle['fod_fon_id']]);

			$tblUsuario = new Usuarios_Ds_Usuario();
			$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
			if ($rsUsuario['usu_nuevo_permiso'] == 0) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
			} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
			}

			$tblPersonaPersona = new Personas_Ds_PersonaPersona();
			$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

			if (count($rsPersonaUsuario) > 0) {
				foreach ($rsPersonaUsuario as $item) {
					$listaPersonaUsuario[] = $item['usu_id'];
				}
			}

			if (in_array($rsDcnDocumento['dcu_usu_id_propietario'], $listaPersonaUsuario)) {
				$supervisorPropietario = 1;
			} else {
				$supervisorPropietario = 0;
			}

			if ($tipoUsuario == 3) { // Usuario Contador
				if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) {
					$supervisorContador = 1;
				} else {
					$supervisorContador = 0;
				}
			}

			// Para botones de antes y después
			$previous = $tblDcnDocumento->showPreviousDocument($idDocumento, $rsDcnDocumento['dcu_cdo_id'], $tipoUsuario);
			$next = $tblDcnDocumento->showNextDocument($idDocumento, $rsDcnDocumento['dcu_cdo_id'], $tipoUsuario);

			$volt->rsDcnDocumento = $rsDcnDocumento;
			$volt->listaDocumentoDetalle = $listaDocumentoDetalle;
			$volt->rsDcnDocumentoSunat = $rsDcnDocumentoSunat;
			$volt->rsDcnDocumentoRegimen = $rsDcnDocumentoRegimen;
			$volt->rsEmpresa = $rsEmpresa;
			$volt->rsEmpresaArea = $rsEmpresaArea;
			$volt->rsLocalidad = $rsLocalidad;
			$volt->rsPersonaCreador = $rsPersonaCreador;
			$volt->rsDcnClaseDocumento = $rsDcnClaseDocumento;
			$volt->rsDcnTipoDocumento = $rsDcnTipoDocumento;
			$volt->rsDcnTipoMotivo = $rsDcnTipoMotivo;
			$volt->rsDcnTipoPago = $rsDcnTipoPago;
			$volt->rsDcnFormaPago = $rsDcnFormaPago;
			$volt->rsTipoMoneda = $rsTipoMoneda;
			$volt->valorTipoCambio = $valorTipoCambio;
			$volt->rsFctTipoNotaCredito = $rsFctTipoNotaCredito;
			$volt->rsFctTipoNotaDebito = $rsFctTipoNotaDebito;
			$volt->rsFormaPago = $rsFormaPago;
			$volt->rsDocumentoComplementos = $rsDocumentoComplementos;
			$volt->rsDocumentoArchivo = $rsDocumentoArchivo;
			$volt->rsDcnDocumentoRegimen = $rsDcnDocumentoRegimen;
			$volt->listaPersonaAcciones = $listaPersonaAcciones;
			$volt->rsPeriodoSemanaIsoProgramacion = $rsPeriodoSemanaIsoProgramacion;
			$volt->rsPeriodoSemanaIsoSustento = $rsPeriodoSemanaIsoSustento;
			$volt->rsPeriodoSemanaIsoVencimiento = $rsPeriodoSemanaIsoVencimiento;
			$volt->rsFondoDetalle = $rsFondoDetalle;
			$volt->rsFondo = $rsFondo;
			$volt->tipoUsuario = $tipoUsuario;
			$volt->supervisorPropietario = $supervisorPropietario;
			$volt->supervisorContador = $supervisorContador;
			$volt->previous = $previous['dcu_id'];
			$volt->next = $next['dcu_id'];

			if (count($rsDocumentoCuentas) > 0) {
				$volt->rsDocumentoCuentas = $rsDocumentoCuentas;
			}
		}
		
		$volt->SessionSubModulo = 'Datos Adicionales Documento';
		$volt->SessionModulo = 'Documentos';

		sendJson($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'datos_adicionales_documento.tpl'));
	}
}
