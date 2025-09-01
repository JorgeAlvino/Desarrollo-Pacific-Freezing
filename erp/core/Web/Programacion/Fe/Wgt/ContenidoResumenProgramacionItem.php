<?php

class Programacion_Fe_Wgt_ContenidoResumenProgramacionItem
{
	public function render()
	{
		$volt = new Volt();

		$idProgramacionItem = $_POST['idProgramacionItem'];

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento;
		$tblDcnDocumentoDetalle = new Documentos_Ds_DcnDocumentoDetalle;
		$tblDncDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();
		$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();
		$tblUsuario = new Usuarios_Ds_Usuario();
		$tblEmpresa = new Empresas_Ds_Empresa();
		$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
		$tblLocalidad = new Main_Ds_Localidad();
		$tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
		$tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
		$tblDcnTipoMotivo = new Documentos_Ds_DcnTipoMotivo();
		$tblDcnTipoPago = new Documentos_Ds_DcnTipoPago();
		$tblDcnFormaPago = new Documentos_Ds_DcnFormaPago();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$tblDcnDocumentoDcnComplemento = new Documentos_Ds_DcnDocumentoDcnComplemento();
		$tblDcnDocumentoArchivo = new Documentos_Ds_DcnDocumentoArchivo();
		$tblDcnDocumentoDcnRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();
		$tblDcnDocumentoRegimen = new Documentos_Ds_DcnDocumentoRegimen();
		$tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();
		$tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
		$tblPeriodo = new Main_Ds_Periodo();
		$tblFondo = new Fondos_Ds_Fondo();
		$tblFondoDetalle = new Fondos_Ds_FondoDetalle();
		// Agregado
		$tblOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
		$tblDcnDocumentoOrdenPagoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
		//Fin

		$rsPrpProgramacionItem = $tblPrpProgramacionDetalle->getProgramacionItemPorId($idProgramacionItem);

		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $rsPrpProgramacionItem['pgd_dcu_id']]);

		$fechaRegistro = new DateTime($rsDcnDocumento['dcu_fecha_registro'] . ' ' . $rsDcnDocumento['dcu_hora_registro']);

		$rsDcnDocumentoDetalle = $tblDcnDocumentoDetalle->getAll(['ddd_dcu_id' => $rsDcnDocumento['dcu_id']]);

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

		$rsDcnDocumentoSunat = $tblDncDocumentoSunat->getRow(['dcs_dcu_id' => $rsDcnDocumento['dcu_id']]);
		$rsDcnDocumentoRegimen = $tblDcnDocumentoRegimen->getRow(['dcr_dcu_id' => $rsDcnDocumento['dcu_id']]);
		$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsDcnDocumento['dcu_emp_id']]);
		$rsEmpresaArea = $tblEmpresaArea->getRow(['ema_id' => $rsDcnDocumento['dcu_ema_id']]);
		$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsDcnDocumento['dcu_loc_id']]);

		$rsPersonaCreador = $tblUsuario->getUsuarioPersona($rsDcnDocumento['dcu_usu_id_creador']);
		$rsPersonaCreador['prs_nombres_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_nombres']));
		$rsPersonaCreador['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_paterno']));
		$rsPersonaCreador['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_materno']));
		$rsPersonaCreador['prs_cargo_format'] = ucwords(mb_strtolower($rsPersonaCreador['emc_cargo']));
		$rsPersonaCreador['dca_tipo_registrado'] = 'Registrado';
		$rsPersonaCreador['dcu_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
		$rsPersonaCreador['dcu_hora_registro_format'] = $fechaRegistro->format('H:i:s');

		$rsDcnClaseDocumento = $tblDcnClaseDocumento->getRow(['cdo_id' => $rsDcnDocumento['dcu_cdo_id']]);
		$rsDcnTipoDocumento = $tblDcnTipoDocumento->getRow(['tdo_id' => $rsDcnDocumento['dcu_tdo_id']]);
		$rsDcnTipoMotivo = $tblDcnTipoMotivo->getRow(['dtm_id' => $rsDcnDocumento['dcu_dtm_id']]);
		$rsDcnTipoPago = $tblDcnTipoPago->getRow(['dtp_id' => $rsDcnDocumento['dcu_dtp_id']]);
		$rsDcnFormaPago = $tblDcnFormaPago->getRow(['dfp_id' => $rsDcnDocumento['dcu_dfp_id']]);
		$rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsDcnDocumento['dcu_tim_id']]);
		$rsDocumentoComplementos = $tblDcnDocumentoDcnComplemento->getDocumentosComplementos($rsPrpProgramacionItem['pgd_dcu_id']);
		$rsDocumentoArchivo = $tblDcnDocumentoArchivo->getAll(['dca_dcu_id' => $rsPrpProgramacionItem['pgd_dcu_id'], 'dca_estado' => 1]);
		$rsDocumentoCuentas = $tblDcnDocumentoDcnRemitenteCuenta->getCuentasPorIdDocumento($rsPrpProgramacionItem['pgd_dcu_id']);
		$rsDcnDocumentoRegimen = $tblDcnDocumentoRegimen->getRow(['dcr_dcu_id' => $rsPrpProgramacionItem['pgd_dcu_id']]);
		$rsDcnDocumentoAcciones = $tblDcnDocumentoAccion->getAll(['dca_dcu_id' => $rsPrpProgramacionItem['pgd_dcu_id']]);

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

		$fechaInicioProgramacion = new DateTime($rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio']);
		$fechaFinProgramacion = new DateTime($rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin']);
		$rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] = $fechaInicioProgramacion->format('d/m/Y');
		$rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] = $fechaFinProgramacion->format('d/m/Y');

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

		$volt->rsDcnDocumento = $rsDcnDocumento;
		$volt->rsDcnDocumentoSunat = $rsDcnDocumentoSunat;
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
		$volt->rsFormaPago = $rsFormaPago;
		$volt->rsDocumentoComplementos = $rsDocumentoComplementos;
		$volt->rsDocumentoArchivo = $rsDocumentoArchivo;
		$volt->rsDcnDocumentoRegimen = $rsDcnDocumentoRegimen;
		$volt->listaPersonaAcciones = $listaPersonaAcciones;
		$volt->rsPeriodoSemanaIsoProgramacion = $rsPeriodoSemanaIsoProgramacion;
		$volt->rsPeriodoSemanaIsoVencimiento = $rsPeriodoSemanaIsoVencimiento;
		$volt->rsFondoDetalle = $rsFondoDetalle;
		$volt->rsFondo = $rsFondo;
		$volt->tipoUsuario = $tipoUsuario;

		//agregado
		if ($rsDcnDocumento['dcu_version'] == 2 && $rsDcnDocumento['dcu_cdo_id'] == 1) {
			$rsOrdenPago = $tblOrdenPago->getRow(['op_id' => $rsPrpProgramacionItem['pgd_op_id']]);
			$rsPeriodoSemanaIsoSustentoOrden = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsOrdenPago['op_pdi_id']]);
			$volt->rsOrdenPago = $rsOrdenPago;
			$volt->rsPeriodoSemanaIsoSustentoOrden = $rsPeriodoSemanaIsoSustentoOrden;
			$inicio = new DateTime($rsPeriodoSemanaIsoSustentoOrden['pdi_fecha_inicio']);
			$fin    = new DateTime($rsPeriodoSemanaIsoSustentoOrden['pdi_fecha_fin']);
			$volt->rsPeriodoSemanaIsoOrdenInicio = $inicio->format('d/m/Y');
			$volt->rsPeriodoSemanaIsoOrdenFin = $fin->format('d/m/Y');

			$rsDcnDocumentoOrdenPagoAcciones = $tblDcnDocumentoOrdenPagoAccion->getAll(['opa_op_id' => $rsPrpProgramacionItem['pgd_op_id']]);

			if (count($rsDcnDocumentoOrdenPagoAcciones) > 0) {
				foreach ($rsDcnDocumentoOrdenPagoAcciones as $itemAccion) {
					$rsPersona = $tblUsuario->getUsuarioPersona($itemAccion['opa_usu_id']);

					$rsPersona['prs_nombres_format'] = ucwords(mb_strtolower($rsPersona['prs_nombres']));
					$rsPersona['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_paterno']));
					$rsPersona['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_materno']));
					$rsPersona['prs_cargo_format'] = ucwords(mb_strtolower($rsPersona['emc_cargo']));

					$fechaAccion = new DateTime($itemAccion['opa_fecha_registro'] . ' ' . $itemAccion['opa_hora_registro']);

					$rsPersona['opa_fecha_registro_format'] = $fechaAccion->format('d/m/Y');
					$rsPersona['opa_hora_registro_format'] = $fechaAccion->format('H:i:s');

					if ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
					} elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
					} elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
					} elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
					} elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
					} elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
					} elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
					} elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_EJECUTADO) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_EJECUTADO;
					} elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
					} elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
					} elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
					} elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
					} elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
					} elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
					} elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO) {
						$rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO;
					}

					if ($itemAccion['opa_comentario'] != '') {
						$rsPersona['opa_comentario'] = $itemAccion['opa_comentario'];
					}

					$listaPersonaOrdenesAcciones[] = $rsPersona;
				}
			}

			$volt->listaPersonaOrdenesAcciones = $listaPersonaOrdenesAcciones;
		}
		//fin

		if (count($rsDocumentoCuentas) > 0) {
			$volt->rsDocumentoCuentas = $rsDocumentoCuentas;
		}

		return $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_resumen_programacion_item.tpl');
	}
}
