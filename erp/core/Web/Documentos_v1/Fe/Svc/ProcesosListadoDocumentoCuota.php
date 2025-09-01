<?php

class Documentos_Fe_Svc_ProcesosListadoDocumentoCuota
{
	public function contenidoDesaprobarCuota()
	{
		Documentos_Fe_Wgt_ContenidoDesaprobarCuota::render();
	}

	public function contenidoDesaprobarAdmCuota()
	{
		Documentos_Fe_Wgt_ContenidoDesaprobarAdmCuota::render();
	}

	public function contenidoAnularCuota()
	{
		Documentos_Fe_Wgt_ContenidoAnularCuota::render();
	}

	public function contenidoCancelarCuota()
	{
		Documentos_Fe_Wgt_ContenidoCancelarCuota::render();
	}

	public function contenidoDetalleCuota()
	{
		Documentos_Fe_Wgt_ContenidoDetalleCuota::render();
	}

	public function contenidoCalculosContables()
	{
		Documentos_Fe_Wgt_ContenidoCalculosContables::render();
	}

	public function contenidoCalculosContablesNuevo()
	{
		Documentos_Fe_Wgt_ContenidoCalculosContablesNuevo::render();
	}

	public function contenidoAsignarCuentaBancaria()
	{
		Documentos_Fe_Wgt_ContenidoAsignarCuentaBancaria::render();
	}

	public function contenidoAplicarRetencionCuota()
	{
		Documentos_Fe_Wgt_ContenidoAplicarRetencionCuota::render();
	}

	public function listadoDocumentoNuevo()
	{
		$idDocumento = bmgPrm(4);
		$callback = $_GET['callback'];
		$listaOrden = [];

		$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
		$rsDcnDocumentoOrdenPago = $tblDcnDocumentoOrdenPago->getDocumentoOrdenPago($idDocumento);

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsDcnDocumento['dcu_tim_id']]);

		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(array('usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']));

		$tblPersonaPersona = new Personas_Ds_PersonaPersona();

		// Obtengo el listado de dependientes
		$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

		$listaPersonaUsuario = array();

		if (count($rsPersonaUsuario) > 0) {
			foreach ($rsPersonaUsuario as $item) {
				$listaPersonaUsuario[] = $item['usu_id'];
			}
		}

		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
		}

		if ($tipoUsuario == 3 || $tipoUsuario == 4) { // Usuario Contador o Gerencial
			if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) {
				$supervisorContador = 1;
			} else {
				$supervisorContador = 0;
			}
		}


		$deshacerRetencion = 0;
		$deshacerDetraccion = 0;
		$retrocederDocumento = 0;

		if ($rsUsuario['usu_permisos'] != '') {
			$permisos = json_decode($rsUsuario['usu_permisos']);

			$deshacerRetencion = $permisos->deshacerRetencion;
			$deshacerDetraccion = $permisos->deshacerDetraccion;
			$retrocederDocumento = $permisos->retroceder;
		}

		$acumulador = 0;
		$bandera    = 0;
		$detraccion = 0;
		$percepcion = 0;

		$rsdato = $tblDcnDocumentoOrdenPago->getAll(['op_dcu_id' => $idDocumento]);

		foreach ($rsdato as $item) {
			if ($item['op_estado'] != DCN_DOCUMENTO_ESTADO_ID_ANULADO && $item['op_eliminado'] != 1) {
				$acumulador++;

				if ($item['op_tipo_regimen'] == 3) {
					$bandera++;
				}
			}

			if ($item['op_tipo_regimen'] == 2 && $item['op_estado'] != DCN_DOCUMENTO_ESTADO_ID_ANULADO && $item['op_eliminado'] != 1) {
				$detraccion++;
			}

			if ($item['op_tipo_regimen'] == 4 && $item['op_estado'] != DCN_DOCUMENTO_ESTADO_ID_ANULADO && $item['op_eliminado'] != 1) {
				$percepcion++;
			}
		}

		$listadoDocumentoOrdenPago = array();

		if (count($rsDcnDocumentoOrdenPago['rs']) > 0) {
			foreach ($rsDcnDocumentoOrdenPago['rs'] as $key => $item) {
				$tool = '<a id="tool_cuota' . $item['op_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool_cuota' . $item['op_id'] . '">';

				$key++;
				$key <= 9 ? $orPago = '0' . $key : $orPago = $key;

				/* ESTADOS */
				if ($item['op_estado'] == DCN_ORDEN_ESTADO_ID_REGISTRADO) {
					$estado = DCN_ORDEN_ESTADO_ID_REGISTRADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
					$anular = $idDocumento . '-' . ($key - 1);

					if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
						if ($_SESSION[FE_USER_SESSION]['usu_id'] == $rsDcnDocumento['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
						{
							$tool .= '<li class="mdl-menu__item"><a class="LD_linkEditarDocumentoNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">edit</i><span>Editar</span></a></li>';

							if ($rsDcnDocumento['dcu_cdo_id'] != 5) {
								$tool .= '<li class="mdl-menu__item"><a class="LD_linkAnularDocumentoNuevo" data-idorden="' . $anular . '"><i class="material-icons">delete</i><span>Dividir</span></a></li>';
							}
						}
					} elseif ($tipoUsuario == ID_USUARIO_ALMACENERO) {
						$tool .= '<li class="mdl-menu__item"><a class="LD_linkEditarDocumentoNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">edit</i><span>Editar</span></a></li>';
						if ($rsDcnDocumento['dcu_cdo_id'] != 5) {
							$tool .= '<li class="mdl-menu__item"><a class="LD_linkAnularDocumentoNuevo" data-idorden="' . $anular . '"><i class="material-icons">delete</i><span>Dividir</span></a></li>';
						}
					}

					//=================================================================
				} elseif ($item['op_estado'] == DCN_ORDEN_ESTADO_ID_INGRESADO) {
					$estado = DCN_ORDEN_ESTADO_ID_INGRESADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_INGRESADO . '</p></div> ';

					if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
						if ($_SESSION[FE_USER_SESSION]['usu_id'] == $rsDcnDocumento['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
						{
							$tool .= '<li class="mdl-menu__item"><a class="LD_linkEditarDocumentoNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">edit</i><span>Editar</span></a></li>';
						} else {
							if (in_array($rsDcnDocumento['dcu_usu_id_propietario'], $listaPersonaUsuario)) // EL SUPERVISOR DEL USUARIO
							{
								$tool .= '<li class="mdl-menu__item"><a class="LD_linkEditarDocumentoNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">edit</i><span>Editar</span></a></li>';
							}
						}
					}

					//=================================================================
				} elseif ($item['op_estado'] == DCN_ORDEN_ESTADO_ID_APROBADO) {
					$estado = DCN_ORDEN_ESTADO_ID_APROBADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_APROBADO . '</p></div> ';

					if (
						$rsDcnDocumento['dcu_loc_id'] == constant("ID_LOCALIDAD_LIMA") && $rsDcnDocumento['dcu_cdo_id'] != 3
						&& $rsDcnDocumento['dcu_cdo_id'] != 5
					) {
						if ($tipoUsuario == constant("ID_USUARIO_CONTADOR")) {
							if ($item['op_tipo_regimen'] == 1) {
								if ($rsDcnDocumento['dcu_tipo_regimen'] == 1) {

									$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarRetencionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Retención</span></a></li>';

									if ($detraccion == 0 && $bandera == 0) {
										$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarDetraccionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Detracción</span></a></li>';
									}
									if ($percepcion == 0 && $bandera == 0) {
										$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarPercepcionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Percepción</span></a></li>';
									}
								}
							} elseif ($item['op_tipo_regimen'] == 2) {
								$tool .= '<li class="mdl-menu__item"><a class="LD_linkDeshacerDetraccionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Deshacer Detracción</span></a></li>';
							} elseif ($item['op_tipo_regimen'] == 3) {
								$tool .= '<li class="mdl-menu__item"><a class="LD_linkDeshacerRetencionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Deshacer Retención</span></a></li>';
							} elseif ($item['op_tipo_regimen'] == 4) {
								$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarPercepcionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Percepción</span></a></li>';
							}		
						}
					}
				} elseif ($item['op_estado'] == DCN_ORDEN_ESTADO_ID_DESAPROBADO) {
					$estado = DCN_ORDEN_ESTADO_ID_DESAPROBADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';

					if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
						if ($_SESSION[FE_USER_SESSION]['usu_id'] == $rsDcnDocumento['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
						{
							$tool .= '<li class="mdl-menu__item"><a class="LD_linkEditarDocumentoNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">edit</i><span>Editar</span></a></li>';
						}
					}
				} elseif ($item['op_estado'] == DCN_ORDEN_ESTADO_ID_VERIFICADO) {
					$estado = DCN_ORDEN_ESTADO_ID_VERIFICADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_VERIFICADO . '</p></div> ';

					if (
						$tipoUsuario == constant("ID_USUARIO_CONTADOR") && $rsDcnDocumento['dcu_cdo_id'] != 3
						&& $rsDcnDocumento['dcu_cdo_id'] != 5
					) {
						if ($supervisorContador == 1 && $rsDcnDocumento['dcu_dfp_id'] != constant("ID_FORMA_PAGO_EFECTIVO")) {
							if ($item['op_tipo_regimen'] == 1) {
								if ($rsDcnDocumento['dcu_tipo_regimen'] == 1) {

									$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarRetencionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Retención</span></a></li>';

									if ($detraccion == 0 && $bandera == 0) {
										$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarDetraccionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Detracción</span></a></li>';
									}

									if ($percepcion == 0 && $bandera == 0) {
										$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarPercepcionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Percepción</span></a></li>';
									}
								}
							} elseif ($item['op_tipo_regimen'] == 2) {
								$tool .= '<li class="mdl-menu__item"><a class="LD_linkDeshacerDetraccionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Deshacer Detracción</span></a></li>';
							} elseif ($item['op_tipo_regimen'] == 3) {
								$tool .= '<li class="mdl-menu__item"><a class="LD_linkDeshacerRetencionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Deshacer Retención</span></a></li>';
							} elseif ($item['op_tipo_regimen'] == 4) {
								$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarPercepcionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Percepción</span></a></li>';
							}
						}
					}
				} elseif ($item['op_estado'] == DCN_ORDEN_ESTADO_ID_ANULADO) {
					$estado = DCN_ORDEN_ESTADO_ID_ANULADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_ANULADO . '</p></div> ';
				} elseif ($item['op_estado'] == DCN_ORDEN_ESTADO_ID_PROGRAMADO) {
					$estado = DCN_ORDEN_ESTADO_ID_PROGRAMADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_PROGRAMADO . '</p></div> ';

					if ($retrocederDocumento == 1) {
						$tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkRetrocederDocumentoNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">history</i> <span>Retroceder</span></a></li>';
					}
				} elseif ($item['op_estado'] == DCN_ORDEN_ESTADO_ID_CANCELADO) {
					$estado = DCN_ORDEN_ESTADO_ID_CANCELADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_CANCELADO . '</p></div> ';

					if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
						if ($_SESSION[FE_USER_SESSION]['usu_id'] == $rsDcnDocumento['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
						{
							$tool .= '<li class="mdl-menu__item"><a class="LD_linkEditarDocumentoNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">edit</i><span>Editar</span></a></li>';
						}
					}

					if (
						$tipoUsuario == constant("ID_USUARIO_CONTADOR") && $rsDcnDocumento['dcu_cdo_id'] != 3
						&& $rsDcnDocumento['dcu_cdo_id'] != 5
					) {
						if ($item['op_tipo_regimen'] == 1) {
							if ($rsDcnDocumento['dcu_tipo_regimen'] == 1) {

								$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarRetencionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Retención</span></a></li>';

								if ($detraccion == 0 && $bandera == 0) {
									$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarDetraccionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Detracción</span></a></li>';
								}

								if ($percepcion == 0 && $bandera == 0) {
									$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarPercepcionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Percepción</span></a></li>';
								}
							}
						} elseif ($item['op_tipo_regimen'] == 2) {
							$tool .= '<li class="mdl-menu__item"><a class="LD_linkDeshacerDetraccionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Deshacer Detracción</span></a></li>';
						} elseif ($item['op_tipo_regimen'] == 3) {
							$tool .= '<li class="mdl-menu__item"><a class="LD_linkDeshacerRetencionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Deshacer Retención</span></a></li>';
						} elseif ($item['op_tipo_regimen'] == 4) {
							$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarPercepcionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Percepción</span></a></li>';
						}
					}
				} elseif ($item['op_estado'] == DCN_ORDEN_ESTADO_ID_EN_CUOTAS) {
					$estado = DCN_ORDEN_ESTADO_ID_EN_CUOTAS;
					$tplEstado = '<div class="mdl-status-box mdl-color-lightgreen-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_EN_CUOTAS . '</p></div> ';
				} elseif ($item['op_estado'] == DCN_ORDEN_ESTADO_ID_REPROGRAMADO) {
					$estado = DCN_ORDEN_ESTADO_ID_REPROGRAMADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_REPROGRAMADO . '</p></div> ';

					if ($retrocederDocumento == 1) {
						$tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkRetrocederDocumentoNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">history</i> <span>Retroceder</span></a></li>';
					}
				} elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
					$estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
					$tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_ANULADO_NOTA_CREDITO . '</p></div> ';
				} elseif ($item['op_estado'] == DCN_ORDEN_ESTADO_ID_APROBADO_ADM) {
					$estado = DCN_ORDEN_ESTADO_ID_APROBADO_ADM;
					$tplEstado = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';

					if (
						$tipoUsuario == constant("ID_USUARIO_CONTADOR") && $rsDcnDocumento['dcu_cdo_id'] != 3
						&& $rsDcnDocumento['dcu_cdo_id'] != 5
					) {
						if ($item['op_tipo_regimen'] == 1) {
							if ($rsDcnDocumento['dcu_tipo_regimen'] == 1) {

								$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarRetencionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Retención</span></a></li>';

								if ($detraccion == 0 && $bandera == 0) {
									$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarDetraccionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Detracción</span></a></li>';
								}

								if ($percepcion == 0 && $bandera == 0) {
									$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarPercepcionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Percepción</span></a></li>';
								}
							}
						} elseif ($item['op_tipo_regimen'] == 2) {
							$tool .= '<li class="mdl-menu__item"><a class="LD_linkDeshacerDetraccionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Deshacer Detracción</span></a></li>';
						} elseif ($item['op_tipo_regimen'] == 3) {
							$tool .= '<li class="mdl-menu__item"><a class="LD_linkDeshacerRetencionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Deshacer Retención</span></a></li>';
						} elseif ($item['op_tipo_regimen'] == 4) {
							$tool .= '<li class="mdl-menu__item"><a class="LD_linkAplicarPercepcionNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">spellcheck</i> <span>Aplicar Percepción</span></a></li>';
						}
					}
				} elseif ($item['op_estado'] == DCN_ORDEN_ESTADO_ID_DESAPROBADO_ADM) {
					$estado = DCN_ORDEN_ESTADO_ID_DESAPROBADO_ADM;
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';
				} elseif ($item['op_estado'] == DCN_ORDEN_ESTADO_ID_PAGADO) {
					$estado = DCN_ORDEN_ESTADO_ID_PAGADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_PAGADO . '</p></div> ';

					if ($retrocederDocumento == 1) {
						$tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkRetrocederDocumentoNuevo" data-idorden="' . $item['op_id'] . '"><i class="material-icons">history</i> <span>Retroceder</span></a></li>';
					}
				}

				if ($item['op_tipo_regimen'] == 3) {
					$tool_icon = '<i class="material-icons" style="color: #4CED25;">check_circle</i>';
				} elseif ($item['op_tipo_regimen'] == 2) {
					$tool_icon = '<i class="material-icons" style="color: #B05E50;">book</i>';
				} else {
					$tool_icon = '<div></div>';
				}


				if ($item['op_importe_retenido'] != 0) {
					$retencion = $rsTipoMoneda['tim_simbolo'] . '' . $item['op_importe_retenido'];
				} else {
					$retencion = '---';
				}

				if ($item['dcu_serie_numero'] != '') {
					$serie = $item['dcu_serie_numero'];
				} else {
					$serie = $idDocumento;
				}

				$rsPeriodoSemana = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
					->where('pdi_fecha_inicio <= ?', $item['op_fecha_venc'])
					->where('pdi_fecha_fin >= ?', $item['op_fecha_venc'])
					->fetchRow();

				$semana = $rsPeriodoSemana->pdi_numero;

				if ($item['op_estado'] != DCN_ORDEN_ESTADO_ID_ANULADO) {
					$listadoDocumentoOrdenPago[] =	[
						'tool' 				=> $tool,
						'documento'			=> $serie,
						'orden_pago'		=> $orPago,
						'importe'			=> $rsTipoMoneda['tim_simbolo'] . '' . $item['op_importe'],
						'vencimiento'		=> $item['op_fecha_venc'],
						'tpl_estado' 		=> $tplEstado,
						'tool_icon' 		=> $tool_icon,
						'semana'     		=> $semana,
						'retenido'			=> $retencion,
					];
				}


				$listaOrden[] = [
					'documento'       =>   $serie,
					'importe'         =>   $item['op_importe'],
					'importe_total'   =>   $item['op_importe_total'],
					'vencimiento'     =>   $item['op_fecha_venc'],
					'estado'          =>   $item['op_estado'],
					'idDocumento'     =>   $idDocumento,
					'procedencia'     =>   $item['op_id'],
				];
			}
		}

		$_SESSION['_prepareNuevo'][$idDocumento] = $listaOrden;

		$response = ['data' => $listadoDocumentoOrdenPago, 'count' => count($listadoDocumentoOrdenPago)];

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function listadoDocumentoPrevio()
	{
		$idDocumento = bmgPrm(4);
		$callback = $_GET['callback'];

		$listaOrden = $_SESSION['_prepareNuevo'][$idDocumento];

		if (count($listaOrden) > 0) {
			foreach ($listaOrden as $key => $item) {
				$tool = '<a id="tool' . $key . '" class="mdl-button mdl-js-button mdl-button--icon">
                            <i class="material-icons">more_vert</i>
         				</a>
         				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $key . '">';

				$key++;
				$key <= 9 ? $orPago = '0' . $key : $orPago = $key;

				/* ESTADOS */
				if ($listaOrden[$key - 1]['estado'] == DCN_ORDEN_ESTADO_ID_REGISTRADO) {
					$tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
					if ($listaOrden[$key - 1]['procedencia'] == '0') {
						$quitar = ($key - 1);
						$tool .= '<li class="mdl-menu__item"><a class="LD_linkQuitarDocumentoNuevo" data-idkey="' . $quitar . '"><i class="material-icons">delete</i><span>Quitar Pago</span></a></li>';
					}
				} elseif ($listaOrden[$key - 1]['estado'] == DCN_ORDEN_ESTADO_ID_INGRESADO) {
					$tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_INGRESADO . '</p></div> ';
				} elseif ($listaOrden[$key - 1]['estado'] == DCN_ORDEN_ESTADO_ID_APROBADO) {
					$tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_APROBADO . '</p></div> ';
				} elseif ($listaOrden[$key - 1]['estado'] == DCN_ORDEN_ESTADO_ID_DESAPROBADO) {
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
				} elseif ($listaOrden[$key - 1]['estado'] == DCN_ORDEN_ESTADO_ID_VERIFICADO) {
					$tplEstado = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
				} elseif ($listaOrden[$key - 1]['estado'] == DCN_ORDEN_ESTADO_ID_ANULADO) {
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_ANULADO . '</p></div> ';
				} elseif ($listaOrden[$key - 1]['estado'] == DCN_ORDEN_ESTADO_ID_PROGRAMADO) {
					$tplEstado = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_PROGRAMADO . '</p></div> ';
				} elseif ($listaOrden[$key - 1]['estado'] == DCN_ORDEN_ESTADO_ID_CANCELADO) {
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_CANCELADO . '</p></div> ';
				} elseif ($listaOrden[$key - 1]['estado'] == DCN_ORDEN_ESTADO_ID_EN_CUOTAS) {
					$tplEstado = '<div class="mdl-status-box mdl-color-lightgreen-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_EN_CUOTAS . '</p></div> ';
				} elseif ($listaOrden[$key - 1]['estado'] == DCN_ORDEN_ESTADO_ID_REPROGRAMADO) {
					$tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_REPROGRAMADO . '</p></div> ';
				} elseif ($listaOrden[$key - 1]['estado'] == DCN_ORDEN_ESTADO_ID_APROBADO_ADM) {
					$tplEstado = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
				} elseif ($listaOrden[$key - 1]['estado'] == DCN_ORDEN_ESTADO_ID_DESAPROBADO_ADM) {
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';
				} elseif ($listaOrden[$key - 1]['estado'] == DCN_ORDEN_ESTADO_ID_PAGADO) {
					$tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_ORDEN_ESTADO_FORMAT_PAGADO . '</p></div> ';
				}


				$tool_icon = '<div></div>';

				$rsPeriodoSemana = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
					->where('pdi_fecha_inicio <= ?', $listaOrden[$key - 1]['vencimiento'])
					->where('pdi_fecha_fin >= ?', $listaOrden[$key - 1]['vencimiento'])
					->fetchRow();

				$semana = $rsPeriodoSemana->pdi_numero;

				if ($listaOrden[$key - 1]['estado'] != DCN_ORDEN_ESTADO_ID_ANULADO) {
					$listadoDocumentoOrdenPago[] =	[
						'tool' 				=> $tool,
						'documento'			=> $listaOrden[0]['documento'],
						'orden_pago'		=> $orPago,
						'importe'			=> $listaOrden[$key - 1]['importe'],
						'vencimiento'		=> $listaOrden[$key - 1]['vencimiento'],
						'tpl_estado' 		=> $tplEstado,
						'tool_icon' 		=> $tool_icon,
						'semana'            => $semana,
					];
				}
			}
		}

		$_SESSION['_prepareNuevo'][$idDocumento] = $listaOrden;

		$response = ['data' => $listadoDocumentoOrdenPago, 'count' => count($listadoDocumentoOrdenPago)];

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function guardarDocumentoNuevo()
	{
		header('Content-Type: application/json');
		$idDocumento = bmgPrm(4);
		//$callback = $_GET['callback'];
		$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
		$listaOrden = $_SESSION['_prepareNuevo'][$idDocumento];
		$contador = 0;


		if (count($listaOrden) > 0) {
			foreach ($listaOrden as $key => $item) {
				if ($listaOrden[$key]['estado'] != DCN_ORDEN_ESTADO_ID_ANULADO) {
					$contador = $contador + $listaOrden[$key]['importe'];
				}
			}
		}

		//Para solucionar el bug con los decimales en PHP
		//Caso en el que se presentó
		//https://drive.google.com/drive/folders/17mooMojwISuu9nFGw69ZSvXabquMAxYM
		//Al fraccionar el documento en 90% y 10% no dejaba guardar
		//Bug de php al trabajar con decimales
		//Por más que muestres el valor, internamente tendrá otro
		$contador = round($contador, 2);

		if ($contador == $listaOrden[0]['importe_total']) {
			if (count($listaOrden) > 0) {
				foreach ($listaOrden as $key => $item) {
					if ($listaOrden[$key]['procedencia'] == '0') {
						$rsPeriodoSemanaIsoRestantes = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
							->where('pdi_fecha_inicio <= ?', $listaOrden[$key]['vencimiento'])
							->where('pdi_fecha_fin >= ?', $listaOrden[$key]['vencimiento'])
							->fetchRow();

						$periodoSemana = $rsPeriodoSemanaIsoRestantes->pdi_id;

						$listaguardado = [
							'op_dcu_id'            => $listaOrden[$key]['idDocumento'],
							'op_fecha_venc'        => $listaOrden[$key]['vencimiento'],
							'op_pdi_id'            => $periodoSemana,
							'op_importe'           => $listaOrden[$key]['importe'],
							'op_estado'            => $listaOrden[$key]['estado'],
							'op_importe_total'     => $listaOrden[$key]['importe_total'],
							'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
							'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
						];
						$tblDcnDocumentoOrdenPago->insert($listaguardado);
					} elseif ($listaOrden[$key]['procedencia'] != '0' && $listaOrden[$key]['estado'] == DCN_ORDEN_ESTADO_ID_ANULADO) {

						$tblDcnDocumentoOrdenPago->update(['op_estado' => DCN_ORDEN_ESTADO_ID_ANULADO], ['conditions' => 'op_id = ?', 'bind' => [$listaOrden[$key]['procedencia']]]);
					}
				}
			}

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		} else {
			$error['error_guardar'] = 'El fraccionamiento no equivale al importe total';
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}
	}

	public function agregarDocumentoNuevo()
	{
		header('Content-Type: application/json');

		$idDocumento = bmgPrm(4);
		$contador = 0;
		//$callback = $_GET['callback'];

		$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

		$listaOrden = $_SESSION['_prepareNuevo'][$idDocumento];


		if (empty($_POST['RR_iptInmporte']) || empty($_POST['RR_iptVencimiento'])) {
			$error['error_valor_ingresado'] = 'Ingrese valores en los campos';
		}

		if (count($error) > 0) {
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}


		if (count($listaOrden) > 0) {
			foreach ($listaOrden as $key => $item) {
				//$importe = $item['dcu_importe'];
				if ($listaOrden[$key]['estado'] != DCN_ORDEN_ESTADO_ID_ANULADO) {
					$contador = $contador + $listaOrden[$key]['importe'];
				}
			}
		}



		$importe = $listaOrden[0]['importe_total'];


		$contador = round($contador, 2);
		$importe = round($importe, 2);
		$medir = (float) $_POST['RR_iptInmporte'];
		if (round(($importe - $contador), 2) >= abs(round($medir, 2))) {
			//$tblDcnDocumentoOrdenPago->insert($data);
			$listaOrden[] = [
				'documento'       =>   $listaOrden[0]['documento'],
				'importe'         =>   round($_POST['RR_iptInmporte'], 2),
				'importe_total'   =>   $listaOrden[0]['importe_total'],
				'vencimiento'     =>   $_POST['RR_iptVencimiento'],
				'estado'          =>   '0',
				'procedencia'     =>   '0',
				'idDocumento'     =>   $idDocumento,
			];
			$_SESSION['_prepareNuevo'][$idDocumento] = $listaOrden;

			$importeFraccionar = ($listaOrden[0]['importe_total'] - $contador) - round($_POST['RR_iptInmporte'], 2);
			$importeFraccionar = number_format(round($importeFraccionar, 2), 2);

			$response = ['status' => 2, 'importeFracc' => $importeFraccionar];
			echo json_encode($response);
			exit();
		} else {
			$error['error_valor_ingresado'] = 'El importe ingresado excede al importe total a pagar';
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}
	}

	public function quitarDocumentoNuevo()
	{
		$idDocumento = bmgPrm(4);
		$contador = 0;
		$idUrl = $_POST['idKey'];

		$lista = $_SESSION['_prepareNuevo'][$idDocumento];

		$listaNew = [];

		foreach ($lista as $key => $value) {
			if ($key != $idUrl) {
				$listaNew[] = $value;
				if ($lista[$key]['estado'] != DCN_ORDEN_ESTADO_ID_ANULADO) {
					$contador = $contador + $lista[$key]['importe'];
				}
			}
		}
		$importeFraccionar = $lista[$idUrl]['importe_total'] - $contador;
		$importeFraccionar = number_format(round($importeFraccionar, 2), 2);
		$_SESSION['_prepareNuevo'][$idDocumento] = $listaNew;
		echo json_encode(['status' => 2, 'importeFracc' => $importeFraccionar]);
		exit();
	}

	public function anularDocumentoNuevo()
	{
		$iddata = $_POST['idOrden'];
		$data = explode("-", $iddata);
		$listaOrden = $_SESSION['_prepareNuevo'][$data[0]];
		$listaOrden[$data[1]]['estado'] = DCN_ORDEN_ESTADO_ID_ANULADO;
		$importeFraccionar = $listaOrden[$data[1]]['importe'];
		$importeFraccionar = number_format(round($importeFraccionar, 2), 2);
		$_SESSION['_prepareNuevo'][$data[0]] = $listaOrden;
		echo json_encode(['status' => 2, 'importeFracc' => $importeFraccionar]);
	}

	public function pagarDocumentoNuevo()
	{
		if ($_POST['idOrden'] != '') {
			global $scs;

			$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

			$tblDcnDocumentoOrdenPago->update(['op_estado' => DCN_ORDEN_ESTADO_ID_PAGADO], ['conditions' => 'op_id = ?', 'bind' => [$_POST['idOrden']]]);

			echo json_encode(['status' => 2]);
		}
	}

	public function deshacerRetencionNuevo()
	{
		if ($_POST['idOrden'] != '') {
			$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
			$rsDocumentoOrdenPago = $tblDcnDocumentoOrdenPago->getRow(['op_id' => $_POST['idOrden']]);

			$rsdato = (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
				->where('dop.op_dcu_id = ' . $rsDocumentoOrdenPago['op_dcu_id'] . '')
				->fetchAll();

			$importeNuevo = $rsDocumentoOrdenPago['op_importe_total'] + $rsDocumentoOrdenPago['op_importe_retenido'];
			$importe = $rsDocumentoOrdenPago['op_importe'] + $rsDocumentoOrdenPago['op_importe_retenido'];

			foreach ($rsdato as $item) {
				(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $importeNuevo], 'op_id', $item->op_id);
			}

			(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_tipo_regimen' => 1, 'op_importe_retenido' => 0, 'op_importe' => $importe], 'op_id', $_POST['idOrden']);

			//===========================
			(new R())->update(TBL_DCN_DOCUMENTO, ['dcu_importe_neto' => $importeNuevo, 'dcu_importe_aplicable' => $importeNuevo], 'dcu_id', $rsDocumentoOrdenPago['op_dcu_id']);
			//===========================

			$rsdato = (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
				->where('dop.op_dcu_id = ' . $rsDocumentoOrdenPago['op_dcu_id'] . '')
				->fetchAll();

			$contador = 0;

			foreach ($rsdato as $item) {
				if ($item->op_tipo_regimen == 3 && $item->op_estado != 5) {
					if ($item->op_eliminado != 1) {
						$contador++;
					}
				}
			}

			if ($contador == 0) {
				(new R())->update(TBL_DCN_DOCUMENTO, ['dcu_tipo_regimen' => 1], 'dcu_id', $rsDocumentoOrdenPago['op_dcu_id']);
			}
		}
	}

	public function deshacerDetraccionNuevo()
	{
		if ($_POST['idOrden'] != '') {
			$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
			$rsDocumentoOrdenPago = $tblDcnDocumentoOrdenPago->getRow(['op_id' => $_POST['idOrden']]);

			$tblDcnDocumentoRegimen = new Documentos_Ds_DcnDocumentoRegimen();
			$rsDocumentoRegimen = $tblDcnDocumentoRegimen->getRow(['dcr_dcu_id' => $rsDocumentoOrdenPago['op_dcu_id']]);

			$rsdato = (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
				->where('dop.op_dcu_id = ' . $rsDocumentoOrdenPago['op_dcu_id'] . '')
				->fetchAll();

			$importeNuevo = $rsDocumentoOrdenPago['op_importe_total'] + $rsDocumentoRegimen['drc_monto_pct'];
			$importe = $rsDocumentoOrdenPago['op_importe'] + $rsDocumentoRegimen['drc_monto_pct'];

			foreach ($rsdato as $item) {
				(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $importeNuevo], 'op_id', $item->op_id);
			}

			(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_tipo_regimen' => 1, 'op_importe_retenido' => 0, 'op_importe' => $importe], 'op_id', $_POST['idOrden']);

			//===========================
			(new R())->update(TBL_DCN_DOCUMENTO, ['dcu_importe_neto' => $importeNuevo, 'dcu_importe_aplicable' => $importeNuevo], 'dcu_id', $rsDocumentoOrdenPago['op_dcu_id']);
			//===========================

			$rsDcnDocumentoRegimen = (new Select())->from(['iso' => TBL_DCN_DOCUMENTO_REGIMEN])
				->where('iso.dcr_dcu_id = ' . $rsDocumentoOrdenPago['op_dcu_id'] . '')
				->fetchAll();

			if (count($rsDcnDocumentoRegimen) != 0) {
				(new R())->delete(TBL_DCN_DOCUMENTO_REGIMEN, 'dcr_dcu_id', $rsDocumentoOrdenPago['op_dcu_id']);
			}

			(new R())->update(TBL_DCN_DOCUMENTO, ['dcu_tipo_regimen' => 1], 'dcu_id', $rsDocumentoOrdenPago['op_dcu_id']);

			/*$contador = 0;

			foreach($rsdato as $item)
			{
				if($item->op_tipo_regimen == 3 && $item->op_estado != 5)
				{
					if($item->op_eliminado != 1)
					{
						$contador++;
					}
				}
			}
			
			if($contador == 0)
			{
				R::update(TBL_DCN_DOCUMENTO, ['dcu_tipo_regimen' => 1], 'dcu_id', $rsDocumentoOrdenPago['op_dcu_id'] );
			}*/
		}
	}

	public function retrocederDocumentoNuevo()
	{
		$idOrden = $_POST['idOrden'];


		$tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();


		$programacionDetalle = (new Select())->from(['ppd' => TBL_PRP_PROGRAMACION_DETALLE])
			->where('ppd.pgd_op_id = ' . $idOrden . '')
			->where('ppd.pgd_eliminado = 0')
			->fetchRow();


		$tblOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();
		$ordenPagoDetalle = $tblOrdenPagoDetalle->getRow(['ppd_pgd_id' => $programacionDetalle->pgd_id]);

		if ($ordenPagoDetalle == false) {
			$rsdatoProgra = (new Select())->from(['ppd' => TBL_PRP_PROGRAMACION_DETALLE])
				->where('ppd.pgd_prg_id = ' . $programacionDetalle->pgd_prg_id . '')
				->where('ppd.pgd_eliminado = 0')
				->fetchAll();


			if (count($rsdatoProgra) == 1) {
				//Eliminar programacion y programacionDetalle
				//R::update(TBL_PRP_PROGRAMACION, ['prg_eliminado' => 1], 'prg_id',$programacionDetalle->pgd_prg_id);(23/04/2021)
				(new R())->update(TBL_PRP_PROGRAMACION_DETALLE, ['pgd_eliminado' => 1], 'pgd_id', $programacionDetalle->pgd_id);
				$tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_VERIFICADO);
			} else {
				//Eliminar  programacionDetalle
				(new R())->update(TBL_PRP_PROGRAMACION_DETALLE, ['pgd_eliminado' => 1], 'pgd_id', $programacionDetalle->pgd_id);
				$tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_VERIFICADO);
			}

			//===========================
			(new R())->update(TBL_DCN_DOCUMENTO, ['dcu_estado' => 0], 'dcu_id', $programacionDetalle->pgd_dcu_id);
			//===========================
		} else {
			$rsdato = (new Select())->from(['opd' => TBL_PRP_ORDEN_PAGO_DETALLE])
				->where('opd.ppd_pop_id = ' . $ordenPagoDetalle['ppd_pop_id'] . '')
				->where('opd.ppd_eliminado = 0')
				->fetchAll();

			$rsdatoProgra = (new Select())->from(['ppd' => TBL_PRP_PROGRAMACION_DETALLE])
				->where('ppd.pgd_prg_id = ' . $programacionDetalle->pgd_prg_id . '')
				->where('ppd.pgd_eliminado = 0')
				->fetchAll();

			if (count($rsdato) == 1) {
				//Eliminar ordenPago y ordenPagoDetalle
				(new R())->update(TBL_PRP_ORDEN_PAGO_DETALLE, ['ppd_eliminado' => 1], 'ppd_id', $ordenPagoDetalle['ppd_id']);
				(new R())->update(TBL_PRP_ORDEN_PAGO, ['pop_eliminado' => 1], 'pop_id', $ordenPagoDetalle['ppd_pop_id']);
			} elseif (count($rsdato) > 1) {
				//Eliminar  ordenPagoDetalle
				(new R())->update(TBL_PRP_ORDEN_PAGO_DETALLE, ['ppd_eliminado' => 1], 'ppd_id', $ordenPagoDetalle['ppd_id']);
			}

			if (count($rsdatoProgra) == 1) {
				//Eliminar programacion y programacionDetalle
				//R::update(TBL_PRP_PROGRAMACION, ['prg_eliminado' => 1], 'prg_id',$programacionDetalle->pgd_prg_id);(23/04/2021)
				(new R())->update(TBL_PRP_PROGRAMACION_DETALLE, ['pgd_eliminado' => 1], 'pgd_id', $programacionDetalle->pgd_id);
				$tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_VERIFICADO);
			} else {
				//Eliminar  programacionDetalle
				(new R())->update(TBL_PRP_PROGRAMACION_DETALLE, ['pgd_eliminado' => 1], 'pgd_id', $programacionDetalle->pgd_id);
				$tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_VERIFICADO);
			}

			//===========================
			(new R())->update(TBL_DCN_DOCUMENTO, ['dcu_estado' => 0], 'dcu_id', $programacionDetalle->pgd_dcu_id);
			//===========================
		}
	}

	public function formatearDocumentoNuevo()
	{
		if ($_POST['idDocumento'] != '') {
			$contador = 0;
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['idDocumento']]);

			$rsdato = (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
				->where('dop.op_dcu_id = ' . $_POST['idDocumento'] . '')
				->fetchAll();

			$arrayEstado = [
				DCN_DOCUMENTO_ESTADO_ID_REGISTRADO => 0,
				DCN_DOCUMENTO_ESTADO_ID_INGRESADO => 0,
				DCN_DOCUMENTO_ESTADO_ID_APROBADO => 0,
				DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO => 0,
				DCN_DOCUMENTO_ESTADO_ID_VERIFICADO => 0,
				DCN_DOCUMENTO_ESTADO_ID_ANULADO => 0,
				DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO => 0,
				DCN_DOCUMENTO_ESTADO_ID_CANCELADO => 0,
				DCN_DOCUMENTO_ESTADO_ID_PAGADO => 0,
				DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO => 0,
				DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM => 0,
				DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM => 0,
			];

			foreach ($rsdato as $item) {
				if ($item->op_estado == DCN_DOCUMENTO_ESTADO_ID_PAGADO || $item->op_estado == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO || $item->op_estado == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
					if ($item->op_eliminado != 1) {
						$contador++;
					}
				}

				if ($item->op_eliminado != 1) {
					$arrayEstado[$item->op_estado]++;
				}
			}

			if ($arrayEstado[DCN_DOCUMENTO_ESTADO_ID_PAGADO] != 0) {
				//El documento tiene divisiones pagadas
			} elseif ($arrayEstado[DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO] != 0 || $arrayEstado[DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO] != 0) {
				//El documento tiene divisiones programadas
				//Hay que revisar las condiciones para el formateo
				foreach ($rsdato as $item) {
					$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();
					$tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();

					$rsPrpProgramacionDetalle = $tblPrpProgramacionDetalle->getRow(['pgd_op_id' => $item->op_id, 'pgd_eliminado' => 0]);
					$rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getRow(['ppd_pgd_id' => $rsPrpProgramacionDetalle['pgd_id'], 'ppd_eliminado' => 0]);

					if ($rsPrpOrdenPagoDetalle !== false) {
						$tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
						$rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $rsPrpOrdenPagoDetalle['ppd_pop_id']]);
						if (in_array($rsPrpOrdenPago['pop_estado'], [
							PRP_ORDEN_PAGO_ESTADO_ID_REGISTRADO, PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO, PRP_ORDEN_PAGO_ESTADO_ID_DESAPROBADO
						])) {
							//Se puede formatear
							$tblPrpProgramacionDetalle->update(['pgd_eliminado' => 1], ['conditions' => 'pgd_op_id = ?', 'bind' => [$item->op_id]]);
							if (count($tblPrpProgramacionDetalle->getAll(['pgd_prg_id' => $rsPrpProgramacionDetalle['pgd_prg_id'], 'pgd_eliminado' => 0])) == 0) {
								(new R())->update(TBL_PRP_PROGRAMACION, ['prg_eliminado' => 1], 'prg_id', $rsPrpProgramacionDetalle['pgd_prg_id']);
							}
							$tblPrpOrdenPagoDetalle->update(['ppd_eliminado' => 1], ['conditions' => 'ppd_pgd_id = ?', 'bind' => [$rsPrpProgramacionDetalle['pgd_id']]]);
							if (count($rsPrpOrdenPagoDetalle->getAll(['ppd_pop_id' => $rsPrpOrdenPagoDetalle['ppd_pop_id'], 'ppd_eliminado' => 0])) == 0) {
								(new R())->update(TBL_PRP_ORDEN_PAGO, ['pop_eliminado' => 1], 'pop_id', $rsPrpOrdenPagoDetalle['ppd_pop_id']);
							}
							$contador = 0;
						} else {
							//No se puede formatear
						}
					} else { //Todavía no está en un Orden de Pago, se puede formatear
						$tblPrpProgramacionDetalle->update(['pgd_eliminado' => 1], ['conditions' => 'pgd_op_id = ?', 'bind' => [$item->op_id]]);
						if (count($tblPrpProgramacionDetalle->getAll(['pgd_prg_id' => $rsPrpProgramacionDetalle['pgd_prg_id'], 'pgd_eliminado' => 0])) == 0) {
							(new R())->update(TBL_PRP_PROGRAMACION, ['prg_eliminado' => 1], 'prg_id', $rsPrpProgramacionDetalle['pgd_prg_id']);
						}
						$contador = 0;
					}
				}
			}

			if ($contador == 0) {
				foreach ($rsdato as $item) {
					(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $rsDcnDocumento['dcu_importe'], 'op_eliminado' => 1], 'op_id', $item->op_id);
				}

				$rsDcnDocumentoRegimen = (new Select())->from(['iso' => TBL_DCN_DOCUMENTO_REGIMEN])
					->where('iso.dcr_dcu_id = ' . $_POST['idDocumento'] . '')
					->fetchAll();

				if (count($rsDcnDocumentoRegimen) != 0) {
					(new R())->delete(TBL_DCN_DOCUMENTO_REGIMEN, 'dcr_dcu_id', $_POST['idDocumento']);
				}

				(new R())->update(TBL_DCN_DOCUMENTO, ['dcu_formateo' => 1, 'dcu_importe_neto' => $rsDcnDocumento['dcu_importe'], 'dcu_importe_aplicable' => $rsDcnDocumento['dcu_importe'], 'dcu_tipo_regimen' => 1, 'dcu_estado' => 0], 'dcu_id', $_POST['idDocumento']);

				$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

				$rsPeriodoSemanaIso = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
					->where('pdi_fecha_inicio <= ?', date("Y-m-t"))
					->where('pdi_fecha_fin >= ?', date("Y-m-t"))
					->fetchRow();

				$periodoSemana = $rsPeriodoSemanaIso->pdi_id;

				$listaOrden = [
					'op_dcu_id'			=> $_POST['idDocumento'],
					'op_fecha_venc'		=> date("Y-m-t"),
					'op_pdi_id'			=> $periodoSemana,
					'op_importe'		=> $rsDcnDocumento['dcu_importe'],
					'op_estado'			=> 0,
					'op_importe_total'	=> $rsDcnDocumento['dcu_importe'],
					'op_usu_id_creador'	=> $_SESSION[FE_USER_SESSION]['usu_id'],
					'op_prs_id_creador'	=> $_SESSION[FE_USER_SESSION]['usu_prs_id'],
				];
				$tblDcnDocumentoOrdenPago->insert($listaOrden);
			} else {
				exit();
			}
		}
	}

	public function eliminarDocumentoNuevo()
	{
		if ($_POST['idDocumento'] != '') {
			$contador = 0;

			$rsdato = (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
				->where('dop.op_dcu_id = ' . $_POST['idDocumento'] . '')
				->fetchAll();

			foreach ($rsdato as $item) {
				(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_eliminado' => 1], 'op_id', $item->op_id);
			}

			(new R())->update(TBL_DCN_DOCUMENTO, ['dcu_eliminado' => 1], 'dcu_id', $_POST['idDocumento']);
		}
	}

	public function editarSemanaOrden()
	{
		header('Content-Type: application/json');

		if ($_POST['AC_iptIdOrden'] == '') {
			$error['AC_iptIdOrden'] = 'Falta el id de la orden';
		}

		if ($_POST['RD_iptFechaProgramacion'] == '') {
			$error['RD_iptFechaProgramacion'] = 'Falta ingresar la fecha de programación';
		} else {
			$fvencorden = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaProgramacion']);

			if ($fvencorden->format('Y-m-d') >= date("Y-m-d")) {
				$rsPeriodoSemanaIsoRestantes = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
					->where('pdi_fecha_inicio <= ?', $fvencorden->format('Y-m-d'))
					->where('pdi_fecha_fin >= ?', $fvencorden->format('Y-m-d'))
					->fetchRow();

				$iptPeriodoSemana = $rsPeriodoSemanaIsoRestantes->pdi_id;
			} else {
				$error['RD_iptFechaProgramacion'] = 'Ingrese una fecha correcta';
			}
		}

		if (count($error) > 0) {
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$dataOrdenPago =	[
			'op_fecha_venc'			=> $fvencorden->format('Y-m-d'),
			'op_pdi_id'				=> $iptPeriodoSemana,
		];


		(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $dataOrdenPago, 'op_id', $_POST['AC_iptIdOrden']);

		$response = ['status' => 2];
		echo json_encode($response);
		exit();
	}

	public function listadoDocumentoCuotas()
	{
		$idDocumento = bmgPrm(4);
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_documentos']['listado_documentos_cuotas']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblPersonaPersona = new Personas_Ds_PersonaPersona();
		$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
		$tblDcnDocumentoRegimen = new Documentos_Ds_DcnDocumentoRegimen();

		// Obtengo el tipo de usuario
		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
		}
		$rsDcnDocumentoCuotas = $tblDcnDocumentoCuota->getDocumentoCuotas($idDocumento, $params);
		$rsDcnDocumentoRegimen = $tblDcnDocumentoRegimen->consultaTipoRegimen($idDocumento);

		// Obtengo el listado de dependientes
		$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

		$listaPersonaUsuario = array();

		if (count($rsPersonaUsuario) > 0) {
			foreach ($rsPersonaUsuario as $item) {
				$listaPersonaUsuario[] = $item['usu_id'];
			}
		}

		$listadoDocumentoCuota = array();

		if (count($rsDcnDocumentoCuotas['rs']) > 0) {
			foreach ($rsDcnDocumentoCuotas['rs'] as $item) {
				$tool = '<a id="tool_cuota' . $item['dcc_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool_cuota' . $item['dcc_id'] . '">';

				/* ESTADOS */
				if ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_REGISTRADO) {
					$estado = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_REGISTRADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
				} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_INGRESADO) {
					$estado = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_INGRESADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_INGRESADO . '</p></div> ';
				} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO) {
					$estado = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_APROBADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_APROBADO . '</p></div> ';
				} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO) {
					$estado = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_DESAPROBADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
				} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO_ADM) {
					$estado = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_APROBADO_ADM;
					$tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
				} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO_ADM) {
					$estado = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_DESAPROBADO_ADM;
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';
				} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_VERIFICADO) {
					$estado = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_VERIFICADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
				} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_ANULADO) {
					$estado = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_ANULADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_ANULADO . '</p></div> ';
				} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_PROGRAMADO) {
					$estado = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_PROGRAMADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_PROGRAMADO . '</p></div> ';
				} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_PROGRAMADO) {
					$estado = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_PROGRAMADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_PROGRAMADO . '</p></div> ';
				} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_PROGRAMADO) {
					$estado = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_PROGRAMADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_PROGRAMADO . '</p></div> ';
				} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_CANCELADO) {
					$estado = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_CANCELADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_CANCELADO . '</p></div> ';
				} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_PAGADO) {
					$estado = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_PAGADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_PAGADO . '</p></div> ';
				} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_REPROGRAMADO) {
					$estado = DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_REPROGRAMADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_CUOTA_ESTADO_FORMAT_REPROGRAMADO . '</p></div> ';
				}

				$token = uniqid();

				if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
				{
					$ultimaCuota = $tblDcnDocumentoCuota->getLastRecord($idDocumento);

					if ($ultimaCuota['dcc_numero'] == $item['dcc_numero']) {
						$tool .= '<li class="mdl-menu__item"><a class="LC_linkEliminarCuota" data-idcuota="' . $item['dcc_id'] . '" href="/documentos/wsg/procesos-listado-documento-cuota/eliminar-cuota"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
					} else {
						$tool .= '<li disabled class="mdl-menu__item" title="Debe eliminar desde la última hasta la primera cuota."><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
					}
				}

				if ($tipoUsuario == ID_USUARIO_CONTADOR) {
					if ($rsDcnDocumentoRegimen == 1) // EL DOCUMENTO NO ESTÁ SUJETO A NINGÚN RÉGIMEN TRIBUTARIO
					{
						$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAplicarRetencion" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">add_box</i> <span>Aplicar retención</span></a></li>';
					} else {
						$tool .= '<li disabled class="mdl-menu__item" title="No puede aplicar retención a la cuota, debido a que el documento se encuentra sujeto a un régimen tributario."><p><i class="material-icons">add_box</i> <span>Aplicar retención</span></p></li>';
					}
				}

				$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkVerDetalleCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">remove_red_eye</i> <span>Ver histórico</span></a></li>';

				/* OPCIONES */
				if ($item['dcu_cdo_id'] == ID_CLASIFICACION_FINANCIERO) {
					if ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_REGISTRADO) {
						if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
							if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
							{
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkIngresarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
							}
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_INGRESADO) {
						if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
							if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
							{
								if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
								{
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkDesaprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
								}
							} elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
							{
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkDesaprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
							}
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO) {
						if ($item['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
							if ($tipoUsuario == ID_USUARIO_CONTADOR) {
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkVerificarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAnularCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
							} elseif ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkBuscarCuentaBancaria" data-ruc="' . $item['dcu_rte_numero'] . '" data-idcuota="' . $item['dcc_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">add_box</i> <span>Asignar cuenta</span></a></li>';
							}
						} else // Otras localidades
						{
							if ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkBuscarCuentaBancaria" data-ruc="' . $item['dcu_rte_numero'] . '" data-idcuota="' . $item['dcc_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">add_box</i> <span>Asignar cuenta</span></a></li>';
							} elseif ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAprobarAdmCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkDesaprobarAdmCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
							}
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO) {
						if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
							if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
							{
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkIngresarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
							}
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO_ADM) {
						if ($tipoUsuario == ID_USUARIO_CONTADOR) {
							$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkVerificarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
							$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAnularCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
						} elseif ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
							$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkBuscarCuentaBancaria" data-ruc="' . $item['dcu_rte_numero'] . '" data-idcuota="' . $item['dcc_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">add_box</i> <span>Asignar cuenta</span></a></li>';
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO_ADM) {
						if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
							if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
							{
								if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
								{
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkDesaprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
								}
							} elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
							{
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkDesaprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
							}
						} elseif ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
							$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkBuscarCuentaBancaria" data-ruc="' . $item['dcu_rte_numero'] . '" data-idcuota="' . $item['dcc_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">add_box</i> <span>Asignar cuenta</span></a></li>';
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
						if ($tipoUsuario == ID_USUARIO_CONTADOR && ($item['fon_pfp_id'] == '' || $item['fon_pfp_id'] != 1)) // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
						{
							if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
							{
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkProgramarCuota" data-idcuota="' . $item['dcc_id'] . '" data-token="' . $token . '"><i class="material-icons">check_circle</i> <span>Programar</span></a></li>';
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkCancelarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
							}
						} elseif ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
							$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkBuscarCuentaBancaria" data-ruc="' . $item['dcu_rte_numero'] . '" data-idcuota="' . $item['dcc_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">add_box</i> <span>Asignar cuenta</span></a></li>';
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
						if ($item['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
							if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL) {
								if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
								{
									if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
									{
										$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
										$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkDesaprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
									}
								} elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
								{
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkDesaprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
								}
							}
						} else // Otras localidades
						{
							if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAprobarAdmCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkDesaprobarAdmCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
							}
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
						if ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
							$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkBuscarCuentaBancaria" data-ruc="' . $item['dcu_rte_numero'] . '" data-idcuota="' . $item['dcc_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">add_box</i> <span>Asignar cuenta</span></a></li>';
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
						if ($tipoUsuario == ID_USUARIO_CONTADOR) {
							$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkVerificarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
							$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAnularCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
						if ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
							$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkBuscarCuentaBancaria" data-ruc="' . $item['dcu_rte_numero'] . '" data-idcuota="' . $item['dcc_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">add_box</i> <span>Asignar cuenta</span></a></li>';
						}
					}
				} elseif ($item['dcu_cdo_id'] == ID_CLASIFICACION_OTROS) {
					if ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_REGISTRADO) {
						if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
							if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
							{
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkIngresarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
							}
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_INGRESADO) {
						if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
							if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
							{
								if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
								{
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkDesaprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
								}
							} elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
							{
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkDesaprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
							}
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO) {
						if ($item['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
							if ($tipoUsuario == ID_USUARIO_CONTADOR && ($item['fon_pfp_id'] == '' || $item['fon_pfp_id'] != 1)) // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
							{
								if ($item['dcu_tdo_id'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $item['dcu_tdo_id'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkVerificarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAnularCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
								} elseif ($item['dcu_tdo_id'] == ID_TIPO_DOC_PLANILLA || $item['dcu_tdo_id'] == ID_TIPO_DOC_TRIBUTO || $item['dcu_tdo_id'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO) {
									if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
									{
										$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkProgramarCuota" data-idcuota="' . $item['dcc_id'] . '" data-token="' . $token . '"><i class="material-icons">check_circle</i> <span>Programar</span></a></li>';
										$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAnularCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
									}
								}
							} elseif ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkBuscarCuentaBancaria" data-ruc="' . $item['dcu_rte_numero'] . '" data-idcuota="' . $item['dcc_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">add_box</i> <span>Asignar cuenta</span></a></li>';
							}
						} else // Otras localidades
						{
							if ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkBuscarCuentaBancaria" data-ruc="' . $item['dcu_rte_numero'] . '" data-idcuota="' . $item['dcc_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">add_box</i> <span>Asignar cuenta</span></a></li>';
							} elseif ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAprobarAdmCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkDesaprobarAdmCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
							}
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO) {
						if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
							if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
							{
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkIngresarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
							}
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO_ADM) {
						if ($tipoUsuario == ID_USUARIO_CONTADOR && ($item['fon_pfp_id'] == '' || $item['fon_pfp_id'] != 1)) // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
						{
							if ($item['dcu_tdo_id'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $item['dcu_tdo_id'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkVerificarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAnularCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
							} elseif ($item['dcu_tdo_id'] == ID_TIPO_DOC_PLANILLA || $item['dcu_tdo_id'] == ID_TIPO_DOC_TRIBUTO || $item['dcu_tdo_id'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO) {
								if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
								{
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkProgramarCuota" data-idcuota="' . $item['dcc_id'] . '" data-token="' . $token . '"><i class="material-icons">check_circle</i> <span>Programar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAnularCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
								}
							}
						} elseif ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO) {
							$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkBuscarCuentaBancaria" data-ruc="' . $item['dcu_rte_numero'] . '" data-idcuota="' . $item['dcc_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">add_box</i> <span>Asignar cuenta</span></a></li>';
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO_ADM) {
						if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
							if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
							{
								if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
								{
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkDesaprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
								}
							} elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
							{
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkAprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkDesaprobarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
							}
						} elseif ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO) {
							$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkBuscarCuentaBancaria" data-ruc="' . $item['dcu_rte_numero'] . '" data-idcuota="' . $item['dcc_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">add_box</i> <span>Asignar cuenta</span></a></li>';
						}
					} elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_VERIFICADO) {
						if ($tipoUsuario == ID_USUARIO_CONTADOR && ($item['fon_pfp_id'] == '' || $item['fon_pfp_id'] != 1)) // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
						{
							if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
							{
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkProgramarCuota" data-idcuota="' . $item['dcc_id'] . '" data-token="' . $token . '"><i class="material-icons">check_circle</i> <span>Programar</span></a></li>';
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkCancelarCuota" data-idcuota="' . $item['dcc_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
							}
						} elseif ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO) {
							$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkBuscarCuentaBancaria" data-ruc="' . $item['dcu_rte_numero'] . '" data-idcuota="' . $item['dcc_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">add_box</i> <span>Asignar cuenta</span></a></li>';
						}
					} elseif ($item['dcu_estado'] == DCN_DOCUMENTO_CUOTA_ESTADO_ID_ANULADO) {
						$estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
						$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';

						if ($item['loc_id'] == ID_LOCALIDAD_LIMA) {
							if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL) {
								if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
								{
									if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
									{
										$tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
										$tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
										$tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
									}
								} elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
								{
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
									$tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
								}
							}
						} else // Otras localidades
						{
							if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
								$tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
							}
						}
					}
				}

				$tool .= '</ul>';

				$fechaInicio = new DateTime($item['pdi_fecha_inicio']);
				$fechaInicioFormat = $fechaInicio->format('d/m/Y');
				$fechaFin = new DateTime($item['pdi_fecha_fin']);
				$fechaFinFormat = $fechaFin->format('d/m/Y');

				if ($item['dcc_forma'] == 1) {
					$formaCuotaFormat = 'Porcentaje';
					$montoPorcentaje = $item['dcc_porcentaje'] . ' %';
				} else {
					$formaCuotaFormat = 'Monto';
					$montoPorcentaje = 'NO APLICA';
				}

				if ($item['dcc_aplica_ret'] == 1) // APLICA RETENCIÓN
				{
					$montoRetencion = $item['dcc_ret_monto_pct'];
					$montoNetoCuota = $item['dcc_monto_cuota_neto'];
				} else {
					$montoRetencion = '- - -';
					$montoNetoCuota = '- - -';
				}

				if ($item['drc_por_defecto'] == 1) // SI EL PROVEEDOR TIENE UNA CUENTA POR DEFECTO
				{
					if ($item['efi_id'] == ID_BCP) {
						$fotoBanco = '<i class="material-icons mdl-list__item-avatar" style="background: url(' . BASE_WEB_ROOT . '/img/bcp.ico) center center;"></i>';
					} elseif ($item['efi_id'] == ID_BBVA_CONTINENTAL) {
						$fotoBanco = '<i class="material-icons mdl-list__item-avatar" style="background: url(' . BASE_WEB_ROOT . '/img/bbva.ico) center center;"></i>';
					} elseif ($item['efi_id'] == ID_INTERBANK) {
						$fotoBanco = '<i class="material-icons mdl-list__item-avatar" style="background: url(' . BASE_WEB_ROOT . '/img/interbank.ico) center center;"></i>';
					} elseif ($item['efi_id'] == ID_SCOTIABANK_PERU) {
						$fotoBanco = '<i class="material-icons mdl-list__item-avatar" id="hola" style="background: url(' . BASE_WEB_ROOT . '/img/scotiabank.ico) center center;"></i>';
					} else {
						$fotoBanco = '- - -';
					}
				} else {
					if ($item['efi_id_cuota'] == ID_BCP) {
						$fotoBanco = '<i class="material-icons mdl-list__item-avatar" style="background: url(' . BASE_WEB_ROOT . '/img/bcp.ico) center center;"></i>';
					} elseif ($item['efi_id_cuota'] == ID_BBVA_CONTINENTAL) {
						$fotoBanco = '<i class="material-icons mdl-list__item-avatar" style="background: url(' . BASE_WEB_ROOT . '/img/bbva.ico) center center;"></i>';
					} elseif ($item['efi_id_cuota'] == ID_INTERBANK) {
						$fotoBanco = '<i class="material-icons mdl-list__item-avatar" style="background: url(' . BASE_WEB_ROOT . '/img/interbank.ico) center center;"></i>';
					} elseif ($item['efi_id_cuota'] == ID_SCOTIABANK_PERU) {
						$fotoBanco = '<i class="material-icons mdl-list__item-avatar" style="background: url(' . BASE_WEB_ROOT . '/img/scotiabank.ico) center center;"></i>';
					} else {
						$fotoBanco = '- - -';
					}
				}

				if ($item['dcc_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
					$tplConstancia = '<a class="mdl-button mdl-js-button mdl-button--icon LC_linkVerConstancia" data-idarchivo="' . $item['poa_id'] . '" href="#"><i class="material-icons">remove_red_eye</i></a>';
					$tplConstancia .= '<a class="mdl-button mdl-js-button mdl-button--icon LC_linkDescargarConstancia" data-idcuota="' . $item['dcc_id'] . '" href="#"><i class="material-icons">get_app</i></a>';

					if ($item['oda_id'] != '') {
						$tplVoucher = '<a class="mdl-button mdl-js-button mdl-button--icon LC_linkVerVoucher" data-idvoucher="' . $item['oda_id'] . '" href="#"><i class="material-icons">remove_red_eye</i></a>';
						$tplVoucher .= '<a class="mdl-button mdl-js-button mdl-button--icon LC_linkDescargarVoucher" data-idvoucher="' . $item['oda_id'] . '" href="#"><i class="material-icons">get_app</i></a>';
					}
				} else {
					$tplConstancia = '- - -';
					$tplVoucher = '- - -';
				}

				if ((date('d/m/Y') >= $fechaInicioFormat) && (date('d/m/Y') <= $fechaFinFormat)) {
					$fotoBanco .= '<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="hola">Esta cuota esta programada para esta semana</div>';
					//$montoNetoCuota = '9.10';
				}

				$listadoDocumentoCuota[] =	[
					'tool' 				=> $tool,
					'id_cuota'			=> $item['dcc_id'],
					'numero_cuota'		=> $item['dcc_numero'],
					'forma_cuota'		=> $formaCuotaFormat,
					'monto_porcentaje'	=> $montoPorcentaje,
					'monto_cuota'		=> $item['dcc_monto_cuota'],
					'retencion'			=> $montoRetencion,
					'monto_neto_cuota'	=> $montoNetoCuota,
					'semana_cuota'		=> $item['pdi_numero'] . ' ' . '(' . $fechaInicioFormat . ' - ' . $fechaFinFormat . ')',
					'cuenta_pago'		=> $fotoBanco,
					'estado_cuota' 		=> $estado,
					'tpl_estado_cuota'	=> $tplEstado,
					'tpl_constancia'	=> $tplConstancia,
					'tpl_voucher'		=> $tplVoucher
				];
			}
		}

		$response = ['data' => $listadoDocumentoCuota, 'count' => count($listadoDocumentoCuota)];

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function agregarCuota()
	{
		header('Content-Type: application/json');

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();

		if ($_POST['AC_iptIdDocumento'] == '') {
			$error['AC_iptIdDocumento'] = 'Falta el id del documento';
		}

		if ($_POST['AC_iptNumeroCuota'] == '') {
			$error['AC_iptNumeroCuota'] = 'Ingrese un numero de cuota';
		} else {
			if (!is_int(intval($_POST['AC_iptNumeroCuota']))) {
				$error['error_numero_cuota_numerica'] = 'La cuota debe ser un valor numerico.';
			} else {
				$rsDcnDocumentoCuota = $tblDcnDocumentoCuota->getAll(['dcc_dcu_id' => $_POST['AC_iptIdDocumento'], 'dcc_eliminado' => 0]);

				foreach ($rsDcnDocumentoCuota as $cuota) {
					if ($cuota['dcc_numero'] == $_POST['AC_iptNumeroCuota']) {
						$error['error_numero_cuota_existente'] = 'Ya existe una cuota con el mismo numero.';
					}
				}
			}
		}

		if ($_POST['RD_iptPeriodoSemana'] == 0) {
			$error['RD_iptPeriodoSemana'] = 'Seleccione semana de pago de la cuota';
		}

		if ($_POST['AC_iptTipoFraccionamiento'] == '') {
			$error['AC_iptTipoFraccionamiento'] = 'Seleccione una forma de fraccionamiento';
		} else {
			if ($_POST['AC_iptTipoFraccionamiento'] == 1) // EN PORCENTAJE
			{
				if ($_POST['AC_iptPorcentaje'] == '') {
					$error['AC_iptPorcentaje'] = 'Ingrese un porcentaje';
				}

				if ($_POST['AC_iptMontoCuota'] == '') {
					$error['AC_iptMontoCuota'] = 'Ingrese un monto';
				}
			} elseif ($_POST['AC_iptTipoFraccionamiento'] == 2) // EN MONTO
			{
				if ($_POST['AC_iptMontoCuota'] == '') {
					$error['AC_iptMontoCuota'] = 'Ingrese un monto';
				}
			} else {
				print_r('Error general');
				exit();
			}
		}

		if (count($error) > 0) {
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$dataCuota =	[
			'dcc_dcu_id'			=> $_POST['AC_iptIdDocumento'],
			'dcc_pdi_id'			=> $_POST['RD_iptPeriodoSemana'],
			'dcc_numero' 			=> $_POST['AC_iptNumeroCuota'],
			'dcc_forma' 			=> $_POST['AC_iptTipoFraccionamiento'],
			'dcc_porcentaje' 		=> $_POST['AC_iptPorcentaje'],
			'dcc_monto_cuota' 		=> $_POST['AC_iptMontoCuota'],
			'dcc_monto_cuota_neto' 	=> $_POST['AC_iptMontoCuota']
		];

		$idCuota = $tblDcnDocumentoCuota->insert($dataCuota);

		if ($idCuota !== FALSE) {
			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['AC_iptIdDocumento']]);

			// SE RESTA EL MONTO DE LA CUOTA AL IMPORTE APLICABLE DEL DOCUMENTO
			$tblDcnDocumento->update(['dcu_importe_aplicable' => $rsDcnDocumento['dcu_importe_aplicable'] - $_POST['AC_iptMontoCuota']], ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['AC_iptIdDocumento']]]);

			// SI SE REGISTRA LA 1RA CUOTA, ENTONCES EL DOCUMENTO TENDRÁ EL ESTADO "EN CUOTAS"
			if ($_POST['AC_iptNumeroCuota'] == 1) // CUOTA 1
			{
				$tblDcnDocumento->actualizarEstado($_POST['AC_iptIdDocumento'], DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS);
			}

			if ($rsDcnDocumento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
				// EL ESTADO DE LA CUOTA TENDRÁ EL ESTADO ACTUAL DEL DOCUMENTO
				$tblDcnDocumentoCuota->actualizarEstado($idCuota, DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO);
			} else {
				// EL ESTADO DE LA CUOTA TENDRÁ EL ESTADO ACTUAL DEL DOCUMENTO
				$tblDcnDocumentoCuota->actualizarEstado($idCuota, DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO_ADM);
			}

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}
	}

	public function editarCuota()
	{
		header('Content-Type: application/json');

		$idDocumentoCuota = $_POST['EC_iptIdDocumentoCuota'];

		if ($_POST['EC_iptFormaCuotaEdit'] == 1) // Si es monto
		{
			if ($_POST['EC_iptImporteCuotaEdit'] == '') {
				$error['EC_iptImporteCuota'] = 'Ingrese un monto';
			}
		} elseif ($_POST['EC_iptFormaCuotaEdit'] == 2) // Si es porcentaje
		{
			if ($_POST['EC_iptPorcentajeEdit'] == '') {
				$error['EC_iptPorcentaje'] = 'Ingrese un %';
			}
		}

		if (count($error) > 0) {
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$dataEditarCuota =	[
			'dcc_pdi_id'			=> $_POST['EC_iptPeriodoSemanaCuotaEdit'],
			//'dcc_numero' 			=> $numeroCuota,
			'dcc_forma' 			=> $_POST['EC_iptFormaCuotaEdit'],
			'dcc_porcentaje' 		=> $_POST['EC_iptPorcentajeEdit'],
			'dcc_monto_actual'		=> $_POST['EC_iptImporteRestanteActualEdit'],
			'dcc_monto_cuota' 		=> $_POST['EC_iptImporteCuotaEdit'],
			'dcc_monto_restante' 	=> $_POST['EC_iptImporteRestanteEdit'],
		];

		$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
		$tblDcnDocumentoCuota->update($dataEditarCuota, ['conditions' => 'dcc_id = ?', 'bind' => [$idDocumentoCuota]]);

		$response = ['status' => 2];
		echo json_encode($response);
		exit();
	}

	public function ingresarCuota()
	{
		header('Content-Type: application/json');

		$idCuota = $_POST['idCuota'];

		if ($idCuota != '') {
			$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
			$tblDcnDocumentoCuota->actualizarEstado($idCuota, DCN_DOCUMENTO_CUOTA_ESTADO_ID_INGRESADO);

			echo json_encode(['status' => 2]);
		}
	}

	public function aprobarCuota()
	{
		header('Content-Type: application/json');

		$idCuota = $_POST['idCuota'];

		if ($idCuota != '') {
			$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
			$tblDcnDocumentoCuota->actualizarEstado($idCuota, DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO);

			echo json_encode(['status' => 2]);
		}
	}

	public function desaprobarCuota()
	{
		header('Content-Type: application/json');

		$idCuota = $_POST['LC_idCuota'];
		$motivo = $_POST['LC_motivo'];

		if ($idCuota != '') {
			if ($motivo == '') {
				$error['LC_motivo'] = 'Ingrese un motivo.';
			}

			if (count($error) > 0) {
				echo json_encode(['status' => 1, 'error' => $error]);
				exit();
			}

			$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
			$tblDcnDocumentoCuota->actualizarEstado($idCuota, DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO, $motivo);

			echo json_encode(['status' => 2]);
		}
	}

	public function aprobarAdmCuota()
	{
		header('Content-Type: application/json');

		$idCuota = $_POST['idCuota'];

		if ($idCuota != '') {
			$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
			$tblDcnDocumentoCuota->actualizarEstado($idCuota, DCN_DOCUMENTO_CUOTA_ESTADO_ID_APROBADO_ADM);

			echo json_encode(['status' => 2]);
		}
	}

	public function desaprobarAdmCuota()
	{
		header('Content-Type: application/json');

		$idCuota = $_POST['LC_idCuota'];
		$motivo = $_POST['LC_motivo'];

		if ($idCuota != '') {
			if ($motivo == '') {
				$error['LC_motivo'] = 'Ingrese un motivo.';
			}

			if (count($error) > 0) {
				echo json_encode(['status' => 1, 'error' => $error]);
				exit();
			}

			$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
			$tblDcnDocumentoCuota->actualizarEstado($idCuota, DCN_DOCUMENTO_CUOTA_ESTADO_ID_DESAPROBADO_ADM, $motivo);

			echo json_encode(['status' => 2]);
		}
	}

	public function verificarCuota()
	{
		header('Content-Type: application/json');

		$idCuota = $_POST['idCuota'];

		if ($idCuota != '') {
			$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
			//$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
			$tblDcnDocumentoCuota->actualizarEstado($idCuota, DCN_DOCUMENTO_CUOTA_ESTADO_ID_VERIFICADO);

			echo json_encode(['status' => 2]);
		}
	}

	public function anularCuota()
	{
		header('Content-Type: application/json');

		$idCuota = $_POST['LC_idCuota'];
		$motivo = $_POST['LC_motivo'];

		if ($idCuota != '') {
			if ($motivo == '') {
				$error['LC_motivo'] = 'Ingrese un motivo.';
			}

			if (count($error) > 0) {
				echo json_encode(['status' => 1, 'error' => $error]);
				exit();
			}

			$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
			$tblDcnDocumentoCuota->actualizarEstado($idCuota, DCN_DOCUMENTO_CUOTA_ESTADO_ID_ANULADO, $motivo);

			echo json_encode(['status' => 2]);
		}
	}

	public function validarDoblePosting($token)
	{
		if (isset($_SESSION['token'])) {
			if ($token == $_SESSION['token']) {
				return false;
			} else {
				$_SESSION['token'] = $token;
				return true;
			}
		} else {
			$_SESSION['token'] = $token;
			return true;
		}
	}

	public function programarCuota()
	{
		header('Content-Type: application/json');

		$idCuota = $_POST['idCuota'];

		if ($this->validarDoblePosting($_POST['token'])) {
			if ($idCuota != '') {
				$tblPeriodo = new Main_Ds_Periodo();
				$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
				$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
				$tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
				$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();

				$rsPeriodo = $tblPeriodo->getPeriodoActual();
				$rsDcnDocumentoCuota = $tblDcnDocumentoCuota->getRow(['dcc_id' => $idCuota]);
				$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $rsDcnDocumentoCuota['dcc_dcu_id']]);

				if ($rsDcnDocumento !== FALSE && $rsDcnDocumentoCuota !== FALSE) {
					// Registra programación
					$rsPrpProgramacion = $tblPrpProgramacion->getsetProgramacionEmpresaPeriodoSemana($rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id'], $rsPeriodo['prd_id'], $rsDcnDocumentoCuota['dcc_pdi_id']);

					if ($rsPrpProgramacion !== FALSE) {
						$fechaRegistro = new DateTime();

						$datosCuotaProgramacion =	[
							'pgd_prg_id'			=> $rsPrpProgramacion['prg_id'],
							'pgd_dcu_id'			=> $rsDcnDocumento['dcu_id'],
							'pgd_dcc_id'			=> $rsDcnDocumentoCuota['dcc_id'],
							'pgd_prd_id'			=> $rsPeriodo['prd_id'],
							'pgd_pdi_id'			=> $rsDcnDocumentoCuota['dcc_pdi_id'],
							'pgd_emp_id'			=> $rsDcnDocumento['dcu_emp_id'],
							'pgd_ema_id'			=> $rsDcnDocumento['dcu_ema_id'],
							'pgd_loc_id'			=> $rsDcnDocumento['dcu_loc_id'],
							//'pgd_rte_id'			=> $rsDcnDocumento['dcu_rte_id'],
							//'pgd_rte_tdc_id'		=> $rsDcnDocumento['dcu_rte_tdc_id'],
							'pgd_rte_numero' 		=> $rsDcnDocumento['dcu_rte_numero'],
							'pgd_rte_nombre' 		=> $rsDcnDocumento['dcu_rte_nombre'],
							'pgd_rte_direccion' 	=> $rsDcnDocumento['dcu_rte_direccion'],
							'pgd_rte_estado' 		=> $rsDcnDocumento['dcu_rte_estado'],
							'pgd_rte_condicion' 	=> $rsDcnDocumento['dcu_rte_condicion'],
							'pgd_ptp_id' 			=> $rsDcnDocumento['dcu_dtp_id'],
							'pgd_pfp_id' 			=> $rsDcnDocumento['dcu_dfp_id'],
							'pgd_tim_id' 			=> $rsDcnDocumento['dcu_tim_id'],
							'pgd_monto_pago' 		=> $rsDcnDocumentoCuota['dcc_monto_cuota_neto'],
							'pgd_fecha_registro'	=> $fechaRegistro->format('Y-m-d'),
							'pgd_hora_registro' 	=> $fechaRegistro->format('H:i:s'),
							'pgd_usu_id_creador' 	=> $_SESSION[FE_USER_SESSION]['usu_id'],
							'pgd_prs_id_creador' 	=> $_SESSION[FE_USER_SESSION]['usu_prs_id']
							//'pgd_anotacion'		=> $_POST['PD_iptAnotacion']
						];

						// Registra programación detalle
						$idItemProgramacionDetalle = $tblPrpProgramacionDetalle->insert($datosCuotaProgramacion);

						if ($idItemProgramacionDetalle !== FALSE) {
							$tblDcnDocumentoCuota->actualizarEstado($idCuota, DCN_DOCUMENTO_CUOTA_ESTADO_ID_PROGRAMADO);
						}

						echo json_encode(['status' => 2]);
						exit();
					}
				}
			} else {
				print_r("No está definido la cuota a programar");
				exit();
			}
		} else {
			print_r("doble posting");
			exit();
		}
	}

	public function cancelarCuota()
	{
		header('Content-Type: application/json');

		$idCuota = $_POST['LC_idCuota'];
		$motivo = $_POST['LC_motivo'];

		if ($idCuota != '') {
			if ($motivo == '') {
				$error['LC_motivo'] = 'Ingrese un motivo.';
			}

			if (count($error) > 0) {
				echo json_encode(['status' => 1, 'error' => $error]);
				exit();
			}

			$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
			$tblDcnDocumentoCuota->actualizarEstado($idCuota, DCN_DOCUMENTO_CUOTA_ESTADO_ID_CANCELADO, $motivo);

			echo json_encode(['status' => 2]);
		}
	}

	public function eliminarCuota()
	{
		if ($_POST['idCuota'] != '') {
			global $scs;

			$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
			$tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

			$rsDcnDocumentoCuota = $tblDcnDocumentoCuota->getRow(['dcc_id' => $_POST['idCuota']]);
			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $rsDcnDocumentoCuota['dcc_dcu_id']]);
			$ultimoEstadoAntesDeCuotas = $tblDcnDocumentoAccion->getUltimoEstadoExcepto($rsDcnDocumento['dcu_id']);

			$nuevoImporteAplicable = $rsDcnDocumento['dcu_importe_aplicable'] + $rsDcnDocumentoCuota['dcc_monto_cuota'];

			$tblDcnDocumentoCuota->update(['dcc_eliminado' => 1], ['conditions' => 'dcc_id = ?', 'bind' => [$_POST['idCuota']]]);
			$tblDcnDocumento->update(['dcu_importe_aplicable' => $nuevoImporteAplicable], ['conditions' => 'dcu_id = ?', 'bind' => [$rsDcnDocumento['dcu_id']]]);

			if ($rsDcnDocumentoCuota['dcc_numero'] == 1) // SI ES PRIMERA CUOTA
			{
				$tblDcnDocumento->actualizarEstado($rsDcnDocumento['dcu_id'], $ultimoEstadoAntesDeCuotas['dca_tipo'], $ultimoEstadoAntesDeCuotas['dca_comentario']);
			}

			/* REGISTRAR SUCESO */
			$scs->registrarSuceso(PROC_DOCUMENTO_CUOTA, $_POST['idCuota'], HITO_DOCUMENTO_CUOTA_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

			echo json_encode(['status' => 2]);
		}
	}

	public function calcularRetencionCuota()
	{
		header('Content-Type: application/json');

		if ($_POST['LC_iptIdCuota'] == '') {
			$error['LC_iptIdCuota'] = 'No esta definido la cuota.';
		}

		if ($_POST['LC_iptMontoPagoRet'] > $_POST['LC_iptImporteRet']) {
			$error['error_monto'] = 'El monto ingresado supera el monto del documento.';
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['LC_iptIdDocumento']]);

		if ($rsDcnDocumento['dcu_tdo_id'] == ID_TIPO_DOC_FACTURA_ELECTRONICA || $rsDcnDocumento['dcu_tdo_id'] == ID_TIPO_DOC_FACTURA_MANUAL || $rsDcnDocumento['dcu_tdo_id'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {

			if ($_POST['LC_iptImporteRet'] != '' && $_POST['LC_iptMontoPagoRet'] != '') {
				$tlbRegistry = new Fw_Ds_Registry();
				$tasaRetencion = $tlbRegistry->getRegistry('TASA_RETENCION');

				if ($tasaRetencion === FALSE) {
					$tasaRetencion = 3;
				}

				$montoRentenido = bmgToDecimal(round(($_POST['LC_iptMontoPagoRet'] * ($tasaRetencion / 100)), 2), 2);
				$importePago = bmgToDecimal(round($_POST['LC_iptMontoPagoRet'] - $montoRentenido, 2), 2);

				$data = ['tipo_documento' => $rsDcnDocumento['dcu_tdo_id'], 'porcentaje_retenido' => $tasaRetencion, 'monto_retenido' => $montoRentenido, 'importe_pago' => $importePago];

				if ($_POST['LC_iptValorCambioRet'] != '' && $_POST['LC_iptValorCambioRet'] > 0) {
					$data['monto_pago_cambio'] = bmgToDecimal($_POST['LC_iptMontoPagoRet'] * $_POST['LC_iptValorCambioRet']);
					$data['monto_rentenido_cambio'] = bmgToDecimal($montoRentenido * $_POST['LC_iptValorCambioRet']);
					$data['importe_pago_cambio'] = bmgToDecimal($importePago * $_POST['LC_iptValorCambioRet']);
				}

				$status = 2;
			}
		} elseif ($rsDcnDocumento['dcu_tdo_id'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA) {
			if ($_POST['LC_iptImporteRet'] != '' && $_POST['LC_iptMontoPagoRet'] != '' && $_POST['LC_iptPorcentajeRet'] != '') {
				$tasaRetencion = $_POST['LC_iptPorcentajeRet'];

				$montoRentenido = bmgToDecimal(round(($_POST['LC_iptMontoPagoRet'] * ($tasaRetencion / 100)), 2), 2);
				$importePago = bmgToDecimal(round($_POST['LC_iptMontoPagoRet'] - $montoRentenido, 2), 2);

				$data = ['tipo_documento' => $rsDcnDocumento['dcu_tdo_id'], 'porcentaje_retenido' => $tasaRetencion, 'monto_retenido' => $montoRentenido, 'importe_pago' => $importePago];

				if ($_POST['LC_iptValorCambioRet'] != '' && $_POST['LC_iptValorCambioRet'] > 0) {
					$data['monto_pago_cambio'] = bmgToDecimal($_POST['DA_iptMontoPagoRet'] * $_POST['LC_iptValorCambioRet']);
					$data['monto_rentenido_cambio'] = bmgToDecimal($montoRentenido * $_POST['LC_iptValorCambioRet']);
					$data['importe_pago_cambio'] = bmgToDecimal($importePago * $_POST['LC_iptValorCambioRet']);
				}

				$status = 3;
			}
		}

		$response = array('status' => $status, 'data' => $data);

		echo json_encode($response);
		exit();
	}

	public function aplicarRetencionCuota()
	{
		header('Content-Type: application/json');

		if ($_POST['LC_iptIdCuota'] == '') {
			$error['LC_iptIdCuota'] = 'No esta definido la cuota.';
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();

		if ($_POST['LC_iptTipoRegimen'] == 1) // NINGUNO
		{
			$dataRetencionCuota =	[
				'dcc_aplica_ret'					=> 0,
				'dcc_ret_pct'						=> NULL,
				'dcc_ret_monto_pct'					=> NULL,
				'dcc_monto_cuota_neto'				=> $_POST['LC_iptImporteRet'],
				'dcc_ret_valor_cambio'				=> NULL,
				'dcc_ret_monto_cuota_cambio'		=> NULL,
				'dcc_ret_monto_pct_cambio'			=> NULL,
				'dcc_ret_monto_cuota_neto_cambio'	=> NULL
			];
		} elseif ($_POST['LC_iptTipoRegimen'] == 3) // RETENCION
		{
			$dataRetencionCuota =	[
				'dcc_aplica_ret'					=> 1,
				'dcc_ret_pct'						=> $_POST['LC_iptPorcentajeRet'],
				'dcc_ret_monto_pct'					=> $_POST['LC_iptMontoRet'],
				'dcc_monto_cuota_neto'				=> $_POST['LC_iptImportePagoRet'],
				'dcc_ret_valor_cambio'				=> $_POST['LC_iptValorCambioRet'],
				'dcc_ret_monto_cuota_cambio'		=> $_POST['LC_iptMontoPagoCambioRet'],
				'dcc_ret_monto_pct_cambio'			=> $_POST['LC_iptMontoCambioRet'],
				'dcc_ret_monto_cuota_neto_cambio'	=> $_POST['LC_iptImportePagoCambioRet']
			];
		} else {
			print_r("Error general");
			exit();
		}

		$response = $tblDcnDocumentoCuota->update($dataRetencionCuota, ['conditions' => 'dcc_id = ?', 'bind' => [$_POST['LC_iptIdCuota']]]);

		if ($response !== FALSE) {
			echo json_encode(['status' => 2]);
			exit();
		}
	}
}
