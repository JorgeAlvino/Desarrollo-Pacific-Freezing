<?php
/* Class que agrupa procesos de orden de servicio llamada es /pedidos/wsg/procesos-modificar-orden-servicio/funcion */

class Fondos_Fe_Svc_ProcesosModificarFondo
{
    public function contenidoEditarItemModificarFondo()
    {
        Fondos_Fe_Wgt_ContenidoEditarItemModificarFondo::render();
    }

    public function contenidoCancelarItemModificarFondo()
    {
        Fondos_Fe_Wgt_ContenidoCancelarItemModificarFondo::render();
    }

    public function contenidoAgregarSubItemModificarFondo()
    {
        Fondos_Fe_Wgt_ContenidoAgregarSubItemModificarFondo::render();
    }

    public function contenidoAdjuntarDocumento()
    {
        Fondos_Fe_Wgt_ContenidoAdjuntarDocumento::render();
    }

    public function contenidoAdjuntarDocumentoRendicion()
    {
        Fondos_Fe_Wgt_ContenidoAdjuntarDocumentoRendicion::render();
    }

    public function contenidoModificarDocumentoRendicion()
    {
        Fondos_Fe_Wgt_ContenidoModificarDocumentoReposicion::render();
    }

    public function contenidoModificarFondoAgregarDocumentoReposicion()
    {
        Fondos_Fe_Wgt_ContenidoModificarFondoAgregarDocumentoReposicion::render();
    }

    public function contenidoBuscarSustento()
    {
        Fondos_Fe_Wgt_ContenidoBuscarSustento::render();
    }

    public function listaFondoDetalle()
    {
        $callback = $_GET['callback'];
        $idFondo = $_POST['idFondo'];

        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

        $listaFondoDetalle = [];

        $contadorRegistros = 0;

        $rsFondoDetalle = $tblFondoDetalle->getFondoItems($idFondo);

        foreach ($rsFondoDetalle as $item) {
            $tool = '<a id="tool' . $item['fod_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
						<i class="material-icons">more_vert</i>
					</a>
					<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['fod_id'] . '">';

            if ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_REGISTRADA) {
                $estado = FONDO_DETALLE_ESTADO_FORMAT_REGISTRADA;
                $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkEditarItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar item</span></a></li>';
                $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkQuitarItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
            } elseif ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_INGRESADO) {
                $estado = FONDO_DETALLE_ESTADO_FORMAT_INGRESADO;
                $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkEditarItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar item</span></a></li>';
                $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkQuitarItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
            } elseif ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_APROBADO) {
                $estado = FONDO_DETALLE_ESTADO_FORMAT_APROBADO;
                $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                if ($item['fon_pfp_id'] == 1) { // SI ES UN FONDO EN EFECTIVO
                    if ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_ENTREGADO) {
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkAdjuntarDocumento" data-iditem="' . $item['fod_id'] . '" data-fondoidsemanaprogramacionitem="' . $item['fon_pdi_id'] . '" ><i class="material-icons">note_add</i> <span> Adjuntar</span></a></li>';
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkBuscarSustento" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">search</i> <span> Buscar sustento</span></a></li>';
                    } else {
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkCancelarItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
                    }
                } else { // SI ES UN FONDO EN TRANSFERENCIA O CHEQUE
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkCancelarItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkAdjuntarDocumento" data-iditem="' . $item['fod_id'] . '" data-fondoidsemanaprogramacionitem="' . $item['fon_pdi_id'] . '" ><i class="material-icons">note_add</i> <span> Adjuntar</span></a></li>';
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkBuscarSustento" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">search</i> <span> Buscar sustento</span></a></li>';
                }
            } elseif ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_DESAPROBADO) {
                $estado = FONDO_DETALLE_ESTADO_FORMAT_DESAPROBADO;
                $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
            } elseif ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_EN_PROCESO) {
                $estado = FONDO_DETALLE_ESTADO_FORMAT_EN_PROCESO;
                $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">assignment_turned_in</i> <span> Gestionar sustento</span></a></li>';
                $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkQuitarSustento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">remove_circle</i> <span>Quitar sustento</span></a></li>';

                if ($item['dcu_tdo_id'] == 1 || $item['dcu_tdo_id'] == 11) { // Si es factura electrónica o recibo por honorario electrónico
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkVistaPreviaXml" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">remove_red_eye</i> <span> Vista previa XML</span></a></li>';
                }

                if ($item['fod_termino_sustentar'] == 1) { // NO
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkAgregarSubItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">note_add</i> <span> Agregar sub item</span></a></li>';
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkTermineSustentar" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">done</i> <span>Terminé de sustentar</span></a></li>';
                }
            } elseif ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_COMPLETADO) {
                $estado = FONDO_DETALLE_ESTADO_FORMAT_COMPLETADO;
                $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">assignment</i> <span> Vista previa</span></a></li>';
            } elseif ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_CANCELADO) {
                $estado = FONDO_DETALLE_ESTADO_FORMAT_CANCELADO;
                $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
            }

            if ($item['fod_motivo_registro'] != '') {
                $tplMotivoRegistro = '<div id="' . $item['fod_motivo_registro'] . '" class="icon material-icons">mail</div>
										<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="' . $item['fod_motivo_registro'] . '">' . $item['fod_motivo_registro'] . '</div>';
            } else {
                $tplMotivoRegistro = '- - -';
            }

            if ($item['fod_motivo_cancelacion'] != '') {
                $tplMotivoCancelacion = '<div id="' . $item['fod_motivo_cancelacion'] . '" class="icon material-icons">mail</div>
											<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="' . $item['fod_motivo_cancelacion'] . '">' . $item['fod_motivo_cancelacion'] . '</div>';
            } else {
                $tplMotivoCancelacion = '- - -';
            }

            if ($item['fon_pfp_id'] == 1) { // FONDO EN EFECTIVO
                if ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_REGISTRADO) {
                    $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_REGISTRADO;
                    $tplEstadoItemRendicion = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_ENTREGADO) {
                    $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_ENTREGADO;
                    $tplEstadoItemRendicion = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_EN_PROCESO) {
                    $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_EN_PROCESO;
                    $tplEstadoItemRendicion = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_COMPLETADO) {
                    $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_COMPLETADO;
                    $tplEstadoItemRendicion = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_CANCELADO) {
                    $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_CANCELADO;
                    $tplEstadoItemRendicion = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                }

                if ($item['fod_termino_sustentar'] == 1) { // NO
                    $tplTerminoSustentar = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . 'NO' . '</p></div> ';
                } elseif ($item['fod_termino_sustentar'] == 2) { // SI
                    $tplTerminoSustentar = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . 'SI' . '</p></div> ';
                }
            } else {
                $tplEstadoItemRendicion = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . 'NO APLICA' . '</p></div> ';
                $tplTerminoSustentar = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . 'NO APLICA' . '</p></div> ';
            }

            $tplEstadoDocumento = '---';
            if ($item['fon_fot_id'] == 3) {
                $tool = '<a id="tool' . $item['fod_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
						<i class="material-icons">more_vert</i>
					</a>
					<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['fod_id'] . '">';
                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkEditarDocumentoItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar item</span></a></li>';
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkQuitarItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkEditarDocumentoItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar item</span></a></li>';
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkQuitarItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkEditarDocumentoItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar item</span></a></li>';
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkQuitarItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
                } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                }
            }


            $getSubDivisionesFondoItem = $tblFondoDetalle->getAll(['fod_id_padre' => $item['fod_id'], 'fod_eliminado' => 0]);

            if (count($getSubDivisionesFondoItem) > 0) {
                $esPadre = 1;
            } else {
                $esPadre = 0;
            }

            $tool .= '</ul>';

            $listaFondoDetalle[] = [
                'idfondodetalle'            => $item['fod_id'],
                'tool'                      => $tool,
                'tpl_estado_item_fondo'     => $tplEstadoItemFondo,
                'tpl_estado_item_rendicion' => $tplEstadoItemRendicion,
                'tpl_estado_documento'      => $tplEstadoDocumento,
                'tpl_motivo_registro'       => $tplMotivoRegistro,
                'tpl_motivo_cancelacion'    => $tplMotivoCancelacion,
                'motivo'                    => $item['fod_motivo'],
                'monto_estimado'            => $item['fod_monto_estimado'],
                'monto_real'                => $item['dcu_importe'],
                'tipo_documento'            => $item['tdo_nombre'],
                'ruc_proveedor'             => $item['dcu_rte_numero'],
                'nombre_proveedor'          => $item['dcu_rte_nombre'],
                'serie_numero'              => $item['dcu_serie_numero'],
                'es_padre'                  => $esPadre,
                'tpl_termino_sustentar'     => $tplTerminoSustentar
            ];

            $contadorRegistros++;
        }

        $response = array('data' => $listaFondoDetalle, 'count' => $contadorRegistros);

        echo $_GET['callback'] . '(' . json_encode($response) . ')';
    }

    public function listaFondoSustento()
    {
        $idFondo = $_POST['idFondo'];

        $tblFondo = new Fondos_Ds_Fondo();

        $listaFondoSustento = [];

        $contadorRegistros = 0;

        $rsFondoSustento = $tblFondo->getFondoSustento($idFondo);

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        // Obtengo el listado de dependientes
        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        $listaPersonaUsuario = array();

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaPersonaUsuario[] = $item['usu_id'];
            }
        }

        foreach ($rsFondoSustento as $item) {
            $tool = '<a id="tool' . $item['dcu_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['dcu_id'] . '">';
            if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) {
                    $tool .= '<li class="mdl-menu__item"><a class="MF_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check</i> <span>Ingresar</span></a></li>';
                    $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Quitar sustento</span></a></li>';
                }
            } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';

                if ($item['dcu_cdo_id'] == ID_CLASIFICACION_FINANCIERO) {
                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                        	$tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                            if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                            $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                        } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                }
            } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
            } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
            } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                $tplEstado = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
            } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';
            } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                $estado = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
            } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';
            } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO . '</p></div> ';
            } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                $estado = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO . '</p></div> ';
            } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
            } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO . '</p></div> ';
            } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
                $tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO . '</p></div> ';
            } else if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                $tplEstado = '<div class="mdl-status-box mdl-color-lightgreen-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS . '</p></div> ';
            }

            $tool .= '</ul>';

            $listaFondoSustento[] = [
                'tool'                  => $tool,
                'iddocumento'           => $item['dcu_id'],
                'estado'                => $estado,
                'tpl_estado_documento'  => $tplEstado,
                'monto_documento'       => $item['dcu_importe'],
                'tipo_documento'        => $item['tdo_nombre'],
                'serie_numero'          => $item['dcu_serie'] . '-' . $item['dcu_numero'],
            ];

            $contadorRegistros++;
        }

        $response = array('data' => $listaFondoSustento, 'count' => $contadorRegistros);

        echo $_GET['callback'] . '(' . json_encode($response) . ')';
    }

    public function listadoSubItemsFondoDetalle()
    {
        $callback = $_GET['callback'];
        $idFondoDetalle = $_POST['idFondoDetalle'];

        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

        $listaSubItemsFondoDetalle = [];

        $contadorRegistros = 0;

        $rsSubItemsFondoDetalle = $tblFondoDetalle->getSubItemsFondoDetalle($idFondoDetalle);

        foreach ($rsSubItemsFondoDetalle as $item) {
            $tool = '<a id="tool' . $item['fod_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
						<i class="material-icons">more_vert</i>
					</a>
					<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['fod_id'] . '">';

            if ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_APROBADO) {
                $estado = FONDO_DETALLE_ESTADO_FORMAT_APROBADO;
                $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                if ($item['frd_id'] != '') // FONDO EN EFECTIVO
                {
                    if ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_ENTREGADO) {
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkAdjuntarDocumento" data-iditem="' . $item['fod_id'] . '" data-fondoidsemanaprogramacionitem="' . $item['fon_pdi_id'] . '" ><i class="material-icons">note_add</i> <span> Adjuntar</span></a></li>';
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkBuscarSustento" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">search</i> <span> Buscar sustento</span></a></li>';
                    } else {
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkQuitarItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                    }
                } else // SI ES UN FONDO EN TRANSFERENCIA O CHEQUE
                {
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkQuitarItem" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkAdjuntarDocumento" data-iditem="' . $item['fod_id'] . '" data-fondoidsemanaprogramacionitem="' . $item['fon_pdi_id'] . '" ><i class="material-icons">note_add</i> <span> Adjuntar</span></a></li>';
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkBuscarSustento" data-iditem="' . $item['fod_id'] . '"><i class="material-icons">search</i> <span> Buscar sustento</span></a></li>';
                }
            } elseif ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_EN_PROCESO) {
                $estado = FONDO_DETALLE_ESTADO_FORMAT_EN_PROCESO;
                $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">assignment</i> <span> Ver documento</span></a></li>';
                $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkQuitarSustento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">remove_circle</i> <span>Quitar sustento</span></a></li>';

                if ($item['dcu_tdo_id'] == 1 || $item['dcu_tdo_id'] == 11) // Si es factura electrónica o recibo por honorario electrónico
                {
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkVistaPreviaXml" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">remove_red_eye</i> <span> Vista previa XML</span></a></li>';
                }
            } elseif ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_COMPLETADO) {
                $estado = FONDO_DETALLE_ESTADO_FORMAT_COMPLETADO;
                $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                $tool .= '<li class="mdl-menu__item"><a href="#" class="MF_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">assignment</i> <span> Vista previa</span></a></li>';
            } elseif ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_CANCELADO) {
                $estado = FONDO_DETALLE_ESTADO_FORMAT_CANCELADO;
                $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
            }

            if ($item['fod_motivo_registro'] != '') {
                $tplMotivoRegistro = '<div id="' . $item['fod_motivo_registro'] . '" class="icon material-icons">mail</div>
										<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="' . $item['fod_motivo_registro'] . '">' . $item['fod_motivo_registro'] . '</div>';
            } else {
                $tplMotivoRegistro = '- - -';
            }

            if ($item['fod_motivo_cancelacion'] != '') {
                $tplMotivoCancelacion = '<div id="' . $item['fod_motivo_cancelacion'] . '" class="icon material-icons">mail</div>
											<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="' . $item['fod_motivo_cancelacion'] . '">' . $item['fod_motivo_cancelacion'] . '</div>';
            } else {
                $tplMotivoCancelacion = '- - -';
            }

            if ($item['frd_id'] != '') // FONDO EN EFECTIVO
            {
                if ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_REGISTRADO) {
                    $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_REGISTRADO;
                    $tplEstadoItemRendicion = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_ENTREGADO) {
                    $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_ENTREGADO;
                    $tplEstadoItemRendicion = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_EN_PROCESO) {
                    $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_EN_PROCESO;
                    $tplEstadoItemRendicion = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_COMPLETADO) {
                    $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_COMPLETADO;
                    $tplEstadoItemRendicion = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_CANCELADO) {
                    $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_CANCELADO;
                    $tplEstadoItemRendicion = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                }
            } else {
                $tplEstadoItemRendicion = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . 'NO APLICA' . '</p></div> ';
            }

            $tool .= '</ul>';

            $listaSubItemsFondoDetalle[] =    [
                'idfondodetalle'             => $item['fod_id'],
                'tool'                         => $tool,
                'tpl_estado_item_fondo'     => $tplEstadoItemFondo,
                'tpl_estado_item_rendicion'    => $tplEstadoItemRendicion,
                'tpl_motivo_registro'        => $tplMotivoRegistro,
                'tpl_motivo_cancelacion'    => $tplMotivoCancelacion,
                'motivo'                     => $item['fod_motivo'],
                'monto_estimado'            => $item['fod_monto_estimado'],
                'monto_real'                => $item['dcu_importe'],
                'tipo_documento'            => $item['tdo_nombre'],
                'ruc_proveedor'                => $item['dcu_rte_numero'],
                'nombre_proveedor'            => $item['dcu_rte_nombre'],
                'serie_numero'                => $item['dcu_serie_numero']
            ];

            $contadorRegistros++;
        }

        $response = array('data' => $listaSubItemsFondoDetalle, 'count' => $contadorRegistros);

        echo $_GET['callback'] . '(' . json_encode($response) . ')';
    }

    public function listadoDocumentos()
    {
        $callback = $_GET['callback'];

        if ($_POST['params'] != '') {
            $_SESSION['mod_fondos']['listado_documentos_disponibles']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
            $idTipoMonedaFondo = $params[0]->idTipoMonedaFondo;
            $idTipoPagoFondo = $params[0]->idTipoPagoFondo;
            $idFormaPagoFondo = $params[0]->idFormaPagoFondo;
        }

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $rsDocumentos = $tblDcnDocumento->getDocumentos($params);

        $listaDocumentos = array();

        if (count($rsDocumentos['rs']) > 0) {
            foreach ($rsDocumentos['rs'] as $item) {
                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightgreen-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS . '</p></div> ';
                }

                if ($item['dcu_tim_id'] <> $idTipoMonedaFondo) {
                    $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon" title="No se puede seleccionar porque el tipo de moneda del fondo y del sustento no coindicen." disabled><i class="material-icons">add_circle</i></a>';
                } elseif ($item['dcu_dtp_id'] != $idTipoPagoFondo) {
                    $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon" title="No se puede seleccionar porque el tipo de pago del fondo y del sustento no coindicen." disabled><i class="material-icons">add_circle</i></a>';
                } elseif ($item['dcu_dtp_id'] != $idFormaPagoFondo) {
                    $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon" title="No se puede seleccionar porque la forma de pago del fondo y del sustento no coindicen." disabled><i class="material-icons">add_circle</i></a>';
                } else {
                    $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MF_linkSeleccionarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="#" title="Seleccionar sustento"><i class="material-icons">add_circle</i></a>';
                }
                $tplOpciones .= '<a class="mdl-button mdl-js-button mdl-button--icon MF_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="#" title="Ver sustento"><i class="material-icons">remove_red_eye</i></a>';

                $listaDocumentos[] = [
                    'id_documento'      => $item['dcu_id'],
                    'tpl_opciones'      => $tplOpciones,
                    'tipo_documento'    => $item['tdo_nombre'],
                    'serie'             => $item['dcu_serie'],
                    'numero'            => $item['dcu_numero'],
                    'semana'            => $item['pdi_numero'],
                    'f_registro'        => $item['dcu_fecha_registro'],
                    'h_registro'        => $item['dcu_hora_registro'],
                    'tpl_estado'        => $tplEstado,
                    'ruc_dni'           => $item['dcu_rte_numero'],
                    'persona'           => ucwords(mb_strtolower($item['dcu_rte_nombre'])),
                    'f_emision'         => $item['dcu_fecha_emision'],
                    'importe'           => $item['tim_simbolo'] . ' ' . $item['dcu_importe']
                ];
            }
        }

        $response = array('data' => $listaDocumentos, 'count' => $rsDocumentos['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function agregarItemFondoModificarFondo()
    {
        if ($_POST['MF_iptIdFondo'] == '') {
            $error['MF_iptIdFondo'] = 'Fondo no definido';
        }

        if ($_POST['MF_iptMotivo'] == '') {
            $error['MF_iptMotivo'] = 'Ingrese el motivo';
        }

        if ($_POST['MF_iptMontoEstimado'] == '') {
            $error['MF_iptMontoEstimado'] = 'Ingrese el monto';
        }

        if (!is_numeric($_POST['MF_iptMontoEstimado']) || (float)$_POST['MF_iptMontoEstimado'] < 0) {
            $error['error_valor_ingresado'] = 'Ingrese un valor decimal o numérico (sin comas, solo numeros)';
        }

        $tblFondo = new Fondos_Ds_Fondo();

        $rsFondo = $tblFondo->getRow(['fon_id' => $_POST['MF_iptIdFondo']]);

        if ($rsFondo['fon_estado'] == FONDO_ESTADO_ID_APROBADO) {
            if ($_POST['MF_iptMotivoRegistro'] == '') {
                $error['MF_iptMotivoRegistro'] = 'Ingrese un motivo para registrar el item';
            }
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

        $fechaRegistro = new DateTime();

        $datosFondoDetalle =    [
            'fod_fon_id'             => $_POST['MF_iptIdFondo'],
            'fod_emp_id'             => $rsFondo['fon_emp_id'],
            'fod_loc_id'            => $rsFondo['fon_loc_id'],
            'fod_ema_id'             => $rsFondo['fon_ema_id'],
            'fod_tim_id'            => $rsFondo['fon_tim_id'],
            'fod_motivo'             => $_POST['MF_iptMotivo'],
            'fod_motivo_registro'    => $_POST['MF_iptMotivoRegistro'],
            'fod_monto_estimado'    => $_POST['MF_iptMontoEstimado'],
            'fod_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
            'fod_hora_registro'     => $fechaRegistro->format('H:i:s'),
            'fod_usu_id_creador'     => $_SESSION[FE_USER_SESSION]['usu_id'],
            'fod_prs_id_creador'     => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
            'fod_eliminado'            => 0
        ];

        if ($rsFondo['fon_estado'] == FONDO_ESTADO_ID_REGISTRADO) {
            $datosFondoDetalle['fod_estado'] = FONDO_DETALLE_ESTADO_ID_REGISTRADA;
        } elseif ($rsFondo['fon_estado'] == FONDO_ESTADO_ID_INGRESADO) {
            $datosFondoDetalle['fod_estado'] = FONDO_DETALLE_ESTADO_ID_INGRESADO;
        } elseif ($rsFondo['fon_estado'] == FONDO_ESTADO_ID_APROBADO) {
            $datosFondoDetalle['fod_estado'] = FONDO_DETALLE_ESTADO_ID_APROBADO;
        }

        $idFondoDetalle = $tblFondoDetalle->insert($datosFondoDetalle);

        if ($idFondoDetalle !== FALSE) {
            //registro sucesos
            global $scs;

            /*registrar suceso*/
            $scs->registrarSuceso(PROC_FONDO_DETALLE, $idFondoDetalle, HITO_FONDO_DETALLE_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosFondoDetalle);
        }

        $response = ['status' => 2];
        echo json_encode($response);
        exit();
    }

    public function editarItemFondoModificarFondo()
    {
        header('Content-Type: application/json');

        if ($_POST['MF_iptIdItemEdit'] == '') {
            $error['MF_iptIdItemEdit'] = 'Item no definido';
        }

        if ($_POST['MF_iptMotivoEdit'] == '') {
            $error['MF_iptMotivoEdit'] = 'Ingrese el motivo';
        }

        if ($_POST['MF_iptMontoEstimadoEdit'] == '') {
            $error['MF_iptMontoEstimadoEdit'] = 'Ingrese el monto estimado';
        }

        if (!is_numeric($_POST['MF_iptMontoEstimadoEdit']) || (float)$_POST['MF_iptMontoEstimadoEdit'] < 0) {
            $error['error_valor_ingresado'] = 'Ingrese un valor decimal o numérico (sin comas, solo numeros)';
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

        $datosEditFondoDetalle = ['fod_motivo' => $_POST['MF_iptMotivoEdit'], 'fod_monto_estimado' => $_POST['MF_iptMontoEstimadoEdit']];

        $tblFondoDetalle->update($datosEditFondoDetalle, ['conditions' => 'fod_id = ?', 'bind' => [$_POST['MF_iptIdItemEdit']]]);

        // Registrar sucesos
        global $scs;

        $scs->registrarSuceso(PROC_FONDO_DETALLE, $_POST['MF_iptIdItemEdit'], HITO_FONDO_DETALLE_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosEditFondoDetalle);

        $response = ['status' => 2];

        echo json_encode($response);

        exit();
    }

    public function cancelarItemFondo()
    {
        header('Content-Type: application/json');

        if ($_POST['MF_idItemFondo'] == '') {
            $error['MF_idItemFondo'] = 'Item no definido';
        }

        if ($_POST['MF_iptMotivoCancelacion'] == '') {
            $error['MF_iptMotivoCancelacion'] = 'Ingrese el motivo de la cancelacion';
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

        $datosFondoDetalleEdit = ['fod_motivo_cancelacion' => $_POST['MF_iptMotivoCancelacion'], 'fod_estado' => FONDO_DETALLE_ESTADO_ID_CANCELADO];

        $tblFondoDetalle->update($datosFondoDetalleEdit, ['conditions' => 'fod_id = ?', 'bind' => [$_POST['MF_idItemFondo']]]);

        // Registrar sucesos
        global $scs;

        $scs->registrarSuceso(PROC_FONDO_DETALLE, $_POST['MF_idItemFondo'], HITO_FONDO_DETALLE_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosFondoDetalleEdit);

        $response = ['status' => 2];

        echo json_encode($response);

        exit();
    }

    public function agregarSubItemModificarFondo()
    {
        header('Content-Type: application/json');

        if ($_POST['MF_iptIdItem'] == '') {
            $error['MF_iptIdItem'] = 'Item no definido';
        }

        if ($_POST['MF_iptMotivo'] == '') {
            $error['MF_iptMotivo'] = 'Ingrese el motivo';
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
        $tblFondoRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();

        $fechaRegistro = new DateTime();

        $rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $_POST['MF_iptIdItem']]);

        $datosFondoDetalle =    [
            'fod_fon_id'            => $rsFondoDetalle['fod_fon_id'],
            'fod_id_padre'            => $_POST['MF_iptIdItem'],
            'fod_emp_id'            => $rsFondoDetalle['fod_emp_id'],
            'fod_loc_id'            => $rsFondoDetalle['fod_loc_id'],
            'fod_ema_id'            => $rsFondoDetalle['fod_ema_id'],
            'fod_tim_id'            => $rsFondoDetalle['fod_tim_id'],
            'fod_motivo'            => $_POST['MF_iptMotivo'],
            'fod_monto_estimado'    => 0.00,
            'fod_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
            'fod_hora_registro'     => $fechaRegistro->format('H:i:s'),
            'fod_usu_id_creador'     => $_SESSION[FE_USER_SESSION]['usu_id'],
            'fod_prs_id_creador'     => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
            'fod_estado'             => FONDO_DETALLE_ESTADO_ID_APROBADO
        ];

        $idFondoDetalle = $tblFondoDetalle->insert($datosFondoDetalle);

        if ($idFondoDetalle !== FALSE) {
            // Registrar sucesos
            global $scs;

            $scs->registrarSuceso(PROC_FONDO_DETALLE, $idFondoDetalle, HITO_FONDO_DETALLE_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosFondoDetalle);

            $rsFondoRendicionDetalle = $tblFondoRendicionDetalle->getRow(['frd_fod_id' => $_POST['MF_iptIdItem']]);

            if ($rsFondoRendicionDetalle !== FALSE) {
                $dataFondoRendicionDetalle =    [
                    'frd_fre_id'                 => $rsFondoRendicionDetalle['frd_fre_id'],
                    'frd_fod_id'                 => $idFondoDetalle,
                    'frd_monto_entregado'         => 0.00,
                    'frd_comentario_entregado'    => NULL,
                    'frd_monto_devuelto'         => 0.00,
                    'frd_comentario_devuelto'     => NULL,
                    'frd_fecha_registro'        => $fechaRegistro->format('Y-m-d'),
                    'frd_hora_registro'         => $fechaRegistro->format('H:i:s'),
                    'frd_usu_id_creador'        => $_SESSION[FE_USER_SESSION]['usu_id'],
                    'frd_prs_id_creador'        => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                    'frd_estado'                => FONDO_RENDICION_DETALLE_ESTADO_ID_ENTREGADO
                ];

                $tblFondoRendicionDetalle->insert($dataFondoRendicionDetalle);
            }

            $response = ['status' => 2];

            echo json_encode($response);
        }

        exit();
    }

    public function eliminarItemFondo()
    {
        if ($_POST['idItem'] != '') {
            $tblFondo = new Fondos_Ds_Fondo();
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

            $rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $_POST['idItem']]);
            $cantidadItemsFondo = $tblFondoDetalle->getAll(['fod_fon_id' => $rsFondoDetalle['fod_fon_id'], 'fod_eliminado' => 0]);

            if (count($cantidadItemsFondo) == 1) {
                $error['eliminar_error'] = 'No se puede eliminar el unico item del fondo.';
            }

            if (count($error) > 0) {
                $response = ['status' => 1, 'error' => $error];
                echo json_encode($response);
                exit();
            }

            $tblFondoDetalle->update(['fod_eliminado' => 1], ['conditions' => 'fod_id = ?', 'bind' => [$_POST['idItem']]]);

            $rsFondo = $tblFondo->getRow(['fon_id' => $rsFondoDetalle['fod_fon_id']]);
            if ($rsFondo['fon_nuevo'] == 1) {
                $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_fod_id' => $_POST['idItem']]);
                if (count($rsDcnDocumento) > 0) {
                    $idDocumento = $rsDcnDocumento['dcu_id'];
                    $rsdato = (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                        ->where('dop.op_dcu_id = ' . $idDocumento . '')
                        ->fetchAll();

                    foreach ($rsdato as $item) {
                        (new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_eliminado' => 1], 'op_id', $item->op_id);
                    }

                    (new R())->update(TBL_DCN_DOCUMENTO, ['dcu_eliminado' => 1], 'dcu_id', $idDocumento);
                }
            }

            // Registro sucesos
            global $scs;

            $scs->registrarSuceso(PROC_FONDO_DETALLE, $_POST['idItem'], HITO_FONDO_DETALLE_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
        }
    }

    public function termineSustentarItemFondo()
    {
        if ($_POST['idItem'] != '') {
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

            $tblFondoDetalle->update(['fod_termino_sustentar' => 2], ['conditions' => 'fod_id = ?', 'bind' => [$_POST['idItem']]]);
        } else {
            print_r('Error general');
            exit();
        }
    }

    public function modificarFondo()
    {
        header('Content-Type: application/json');

        if ($_POST['MF_iptIdFondo'] == '') {
            $error['MF_iptIdFondo'] = 'fondo no definido';
        }

        if ($_POST['MF_iptTipoSolicitudFondoEdit'] == 1) { // Si es programado
            if ($_POST['MF_iptLocalidadEdit'] == 0) {
                $error['MF_iptLocalidadEdit'] = 'Seleccione una localidad';
            }

            if ($_POST['MF_iptEmpresaAreaEdit'] == 0) {
                $error['MF_iptEmpresaAreaEdit'] = 'Seleccione un área';
            }

            if ($_POST['MF_iptPeriodoSemanaEdit'] == 0) {
                $error['MF_iptPeriodoSemanaEdit'] = 'Seleccione una semana';
            }

            if ($_POST['MF_iptTipoPagoEdit'] == 0) {
                $error['MF_iptTipoPagoEdit'] = 'Seleccione un tipo de pago';
            }

            if ($_POST['MF_iptFormaPagoEdit'] == 0) {
                $error['MF_iptFormaPagoEdit'] = 'Seleccione una forma de pago';
            }

            if ($_POST['MF_iptTipoMonedaEdit'] == 0) {
                $error['MF_iptTipoMonedaEdit'] = 'Ingrese un tipo de moneda';
            }

            /** Validación de semana de programación **/
            if ($_POST['MF_iptPeriodoSemanaEdit'] != '') {
                $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
                $rsSiguienteSemana = $tblPeriodoSemanaIso->getPeriodoSemanaSiguiente($_POST['MF_iptPeriodoSemanaEdit']);

                $time = time();
                $rsDias = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");
                $dia = $rsDias[date("w")]; // Variable que almacena el día actual en el servidor
                $hora = date("H:i:s", $time); // Variable que almacena la hora actual en el servidor

                if ($rsSiguienteSemana['siguiente_semana'] == $_POST['MF_iptPeriodoSemanaEdit']) {
                    if ($dia == 'sábado') {
                        if ($hora >= '18:00:00') {
                            $error['error_semana_programacion'] = 'Solo se puede asignar la siguiente semana hasta antes del sabado a las 6:00 PM. Por favor, Seleccione otra semana.';
                        }
                    } elseif ($dia == 'domingo') {
                        $error['error_semana_programacion'] = 'Solo se puede asignar la siguiente semana hasta antes del sabado a las 6:00 PM. Por favor, Seleccione otra semana.';
                    }
                }
            }
        } else if ($_POST['MF_iptTipoSolicitudFondoEdit'] == 2) { // Si no es programado
            if ($_POST['MF_iptLocalidadEdit'] == 0) {
                $error['MF_iptLocalidadEdit'] = 'Seleccione una localidad';
            }

            if ($_POST['MF_iptEmpresaAreaEdit'] == 0) {
                $error['MF_iptEmpresaAreaEdit'] = 'Seleccione un área';
            }

            if ($_POST['MF_iptTipoPagoEdit'] == 0) {
                $error['MF_iptTipoPagoEdit'] = 'Seleccione un tipo de pago';
            }

            if ($_POST['MF_iptFormaPagoEdit'] == 0) {
                $error['MF_iptFormaPagoEdit'] = 'Seleccione una forma de pago';
            }

            if ($_POST['MF_iptTipoMonedaEdit'] == 0) {
                $error['MF_iptTipoMonedaEdit'] = 'Ingrese un tipo de moneda';
            }

            if ($_POST['MF_iptPrioridadEdit'] == '') {
                $error['MF_iptPrioridadEdit'] = 'Seleccione una prioridadAAAA';
            } else {
                if ($_POST['MF_iptMotivoCabeceraEdit'] == '') {
                    $error['MF_iptMotivoCabeceraEdit'] = 'Ingrese un motivo';
                } else {
                    if (strlen($_POST['MF_iptMotivoCabeceraEdit']) < 40) {
                        $error['RF_iptMotivoCabeceraEdit_2'] = 'El motivo debe tener 40 caracteres como minimo';
                    }
                }
            }
        } else if ($_POST['MF_iptTipoSolicitudFondoEdit'] == 3) { //Reposicion
            if ($_POST['MF_iptLocalidadEdit'] == 0) {
                $error['MF_iptLocalidadEdit'] = 'Seleccione una localidad';
            }
            if ($_POST['MF_iptEmpresaAreaEdit'] == 0) {
                $error['MF_iptEmpresaAreaEdit'] = 'Seleccione un área';
            }
            if ($_POST['MF_iptMotivoCabeceraEdit'] == '') {
                $error['MF_iptMotivoCabeceraEdit'] = 'Ingrese un motivo';
            } else {
                if (strlen($_POST['MF_iptMotivoCabeceraEdit']) < 40) {
                    $error['RF_iptMotivoCabeceraEdit_2'] = 'El motivo debe tener 40 caracteres como minimo';
                }
            }
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblFondo = new Fondos_Ds_Fondo();
        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();

        if ($_POST['MF_iptTipoSolicitudFondoEdit'] == 1) { // Si es programado
            $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getRow(['pdi_id' => $_POST['MF_iptPeriodoSemanaEdit']]);
            $datosFondoUpdate = [
                'fon_fot_id'    => $_POST['MF_iptTipoSolicitudFondoEdit'],
                'fon_pri_id'    => 1, // Normal
                'fon_motivo'    => '',
                'fon_pdi_id'    => $rsPeriodoSemanaIso['pdi_id'],
                'fon_loc_id'    => $_POST['MF_iptLocalidadEdit'],
                'fon_ema_id'    => $_POST['MF_iptEmpresaAreaEdit'],
                'fon_pfp_id'    => $_POST['MF_iptFormaPagoEdit'],
                'fon_tim_id'    => $_POST['MF_iptTipoMonedaEdit']
            ];
        } else if ($_POST['MF_iptTipoSolicitudFondoEdit'] == 2) { // Si no es programado
            $rsPeriodoSemanaIsoActual = $tblPeriodoSemanaIso->getPeriodoSemanaActual();
            $datosFondoUpdate = [
                'fon_fot_id'    => $_POST['MF_iptTipoSolicitudFondoEdit'],
                'fon_pri_id'    => $_POST['MF_iptPrioridadEdit'],
                'fon_motivo'    => $_POST['MF_iptMotivoCabeceraEdit'],
                'fon_pdi_id'    => $rsPeriodoSemanaIsoActual['pdi_id'],
                'fon_loc_id'    => $_POST['MF_iptLocalidadEdit'],
                'fon_ema_id'    => $_POST['MF_iptEmpresaAreaEdit'],
                'fon_pfp_id'    => $_POST['MF_iptFormaPagoEdit'],
                'fon_tim_id'    => $_POST['MF_iptTipoMonedaEdit']
            ];
        } else if ($_POST['MF_iptTipoSolicitudFondoEdit'] == 3) {
            $rsPeriodoSemanaIsoActual = $tblPeriodoSemanaIso->getPeriodoSemanaActual();
            $datosFondoUpdate = [
                'fon_motivo'    => $_POST['MF_iptMotivoCabeceraEdit'],
                'fon_loc_id'    => $_POST['MF_iptLocalidadEdit'],
                'fon_ema_id'    => $_POST['MF_iptEmpresaAreaEdit'],
                'fon_pdi_id'    => $rsPeriodoSemanaIsoActual['pdi_id'],
            ];
            $dataDocumentoUpdate = [
                'dcu_loc_id' => $_POST['MF_iptLocalidadEdit'],
                'dcu_ema_id' => $_POST['MF_iptEmpresaAreaEdit'],
            ];
            $sql = new Fw_Ds_Select;
            $sql->select()
                ->from(array('op' => TBL_FONDO_DETALLE))
                ->where('fod_fon_id = :idfondo', array('idfondo' => $_POST['MF_iptIdFondo']), TRUE);
            $sql->prepare();
            $rsFondoDetalle = $sql->fetchAll();
            foreach ($rsFondoDetalle as $detalle) {
                R::update(TBL_DCN_DOCUMENTO, $dataDocumentoUpdate, 'dcu_fod_id', $detalle['fod_id']);
            }
        }

        $tblFondo->update($datosFondoUpdate, ['conditions' => 'fon_id = ?', 'bind' => [$_POST['MF_iptIdFondo']]]);

        // registro sucesos
        global $scs;

        // registrar suceso
        $scs->registrarSuceso(PROC_FONDO, $_POST['MS_iptIdSolicitudEfectivo'], HITO_FONDO_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

        $response = ['status' => 2];
        echo json_encode($response);
        exit();
    }

    public function asignarDocumento()
    {
        header('Content-Type: application/json');

        if ($_POST['idDocumento'] != '' && $_POST['idFondoDetalle'] != '') {
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
            $tblFondoRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();

            $tblFondoRendicionDetalle->update(['frd_estado' => FONDO_RENDICION_ESTADO_ID_EN_PROCESO], ['conditions' => 'frd_fod_id = ?', 'bind' => [$_POST['idFondoDetalle']]]);
            $tblFondoDetalle->update(['fod_estado' => FONDO_DETALLE_ESTADO_ID_EN_PROCESO], ['conditions' => 'fod_id = ?', 'bind' => [$_POST['idFondoDetalle']]]);
            $tblDcnDocumento->update(['dcu_fod_id' => $_POST['idFondoDetalle']], ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['idDocumento']]]);

            $response = ['status' => 2];
            echo json_encode($response);
            exit();
        }

        $response = ['status' => 1, 'error' => 'Error general'];
        echo json_encode($response);
        exit();
    }

    public function quitarSustento()
    {
        header('Content-Type: application/json');

        if ($_POST['idDocumento'] != '') {
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
            $tblFondoRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();

            $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['idDocumento']]);

            if ($rsDcnDocumento !== FALSE) {
                $tblFondoRendicionDetalle->update(['frd_estado' => FONDO_RENDICION_ESTADO_ID_ENTREGADO], ['conditions' => 'frd_fod_id = ?', 'bind' => [$rsDcnDocumento['dcu_fod_id']]]);
                $tblFondoDetalle->update(['fod_estado' => FONDO_DETALLE_ESTADO_ID_APROBADO], ['conditions' => 'fod_id = ?', 'bind' => [$rsDcnDocumento['dcu_fod_id']]]);
                $tblDcnDocumento->update(['dcu_fod_id' => NULL], ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['idDocumento']]]);

                $response = ['status' => 2];
                echo json_encode($response);
                exit();
            }
        }

        $response = ['status' => 1, 'error' => 'Error general'];
        echo json_encode($response);
        exit();
    }

    public function ingresarTodoDocumentoSustento()
    {
        header('Content-Type: application/json');

        $idFondo = $_POST['idFondo'];

        $rsDcnDocumento = (new R())->getAll(TBL_DCN_DOCUMENTO, 'dcu_fod_id', $idFondo);
        foreach ($rsDcnDocumento as $documento) {
            $documento = (array) $documento;
            if ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
                $tblDcnDocumento->actualizarEstado($documento['dcu_id'], DCN_DOCUMENTO_ESTADO_ID_INGRESADO);
            }
        }

        echo json_encode(['status' => 2]);
        exit();
    }

    public function terminarSustentarFondo()
    {
        header('Content-Type: application/json');

        $idFondo = $_POST['idFondo'];

        $tblFondo = new Fondos_Ds_Fondo();
        $tblFondo->update(['fon_sustento_terminado' => 1], ['conditions' => 'fon_id = ?', 'bind' => [$idFondo]]);

        echo json_encode(['status' => 2]);
        exit();
    }

    public function finalizarFondo()
    {
        header('Content-Type: application/json');

        $idFondo = $_POST['VF_idFondo'];
        $confirmacion = $_POST['VF_casillaVerificacion'];

        if ($_POST['VF_accion'] == 1) {
            if (count($_SESSION['test']) <= 0) {
                $error['archivo'] = 'Tiene que subir un archivo';
            }
        }

        if ($confirmacion == null) {
            $error['confirmacion'] = 'Tiene que marcar la casilla de verificación';
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblFondo = new Fondos_Ds_Fondo();
        $tblFondo->actualizarEstado($idFondo, FONDO_ESTADO_ID_COMPLETADO);

        if ($_POST['VF_accion'] == 1) { //Programado y no programado
            $fechaRegistroArchivo = new DateTime();
            $dataFondoArchivo = [
                'far_fon_id'            => $idFondo,
                'far_nombre'            => $_SESSION['test']['archivo']['nombre'],
                'far_extension'         => $_SESSION['test']['archivo']['extension'],
                'far_fecha_registro'    => $fechaRegistroArchivo->format("Y-m-d H:i:s"),
                'far_tipo'              => 2,
                'far_observacion'       => $_POST['VF_observacionArchivo'],
            ];

            $idFondoArchivo = (new R())->insert(TBL_FONDO_ARCHIVO, $dataFondoArchivo);

            if ($idFondoArchivo !== FALSE) {
                //@rename('/home/www/erp/data/tmp' . DS . $archivo['archivo_file'], constant('DIR_DOCUMENTOS_EMP_ADJUNTO_' . $rsDcnDocumento['dcu_emp_id']) . DS . 'archivo_' . $idDocumentoArchivo . '.' . $archivo['archivo_extension']);
                @rename('/home/www/erp/data/tmp' . DS . $_SESSION['test']['archivo']['file'], '/home/www/erp/data/fondos' . DS . 'archivo_' . $idFondoArchivo . '.' . $_SESSION['test']['archivo']['extension']);
                unset($_SESSION['test']['archivo']);
            }
        } else { //Reembolso
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

            $rsFondoDetalle = $tblFondoDetalle->getAll(['fod_fon_id' => $idFondo]);
            foreach ($rsFondoDetalle as $key => $fondoDetalle) {
                $documento = $tblDcnDocumento->getRow([
                    'dcu_fod_id' => $fondoDetalle['fod_id'],
                    'dcu_fondo_nuevo' => 1
                ]);
                //if ($documento['dcu_fondo_nuevo'] == null) {
                $tblDcnDocumento->actualizarEstado($documento['dcu_id'], DCN_DOCUMENTO_ESTADO_ID_PAGADO);
                /* $ordenPago = (array) (new R())->get(TBL_DCN_DOCUMENTO_ORDEN_PAGO, 'op_dcu_id', $documento['dcu_id']);
                    $tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
                    $tblDcnDocumentoOrdenPago->actualizarEstadoNuevo($ordenPago['op_id'], DCN_ORDEN_ESTADO_ID_PAGADO); */
                //}
            }
        }

        echo json_encode(['status' => 2]);
        exit();
    }

    public function cargarDevolucion()
    {
        header('Content-Type: application/json');

        $archivo = new Upload($_FILES['VF_inputArchivo']);
        $ramdomString = strtolower(bmgRandomString('6'));
        $file = [];

        if ($archivo->uploaded) {
            $archivo->file_new_name_body = $ramdomString;
            $archivo->file_new_name_ext = $archivo->file_src_name_ext;
            $archivo->process(DIR_FONDOS_FILES_TMP);
            if ($archivo->processed) {
                $file = [
                    'nombre' => $archivo->file_src_name_body,
                    'extension' => $archivo->file_src_name_ext,
                    'file' => $ramdomString . '.' . $archivo->file_src_name_ext,
                    'size' => $archivo->file_src_size,
                ];

                $_SESSION['test']['archivo'] = $file;

                $archivo->Clean();

                echo json_encode(['status' => 2, 'data' => $file]);
                exit();
            }
        }
    }

    public function removerDevolucion()
    {
        header('Content-Type: application/json');

        if ($_POST['fileNames'] !== '') {
            if (file_exists('/home/www/erp/data/tmp' . DS . $_SESSION['_prepareJustificacionFondo']['archivo']['file'])) {
                unlink('/home/www/erp/data/tmp' . DS . $_SESSION['_prepareJustificacionFondo']['archivo']['file']);
                unset($_SESSION['test']['archivo']);
            }
        }
    }

    public function cantidadDocumentos()
    {
        header('Content-Type: application/json');
        $idFondo = $_POST['idFondo'];
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $rsDcnDocumentos = $tblDcnDocumento->getAll(['dcu_fod_id' => $idFondo, 'dcu_fondo_nuevo' => 1]);
        $countDocumentos = 0;
        foreach ($rsDcnDocumentos as $key => $documento) {
            if ($documento['dcu_estado'] != DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                $countDocumentos++;
            }
        }
        if ($countDocumentos > 0) {
            echo json_encode(['status' => 2]);
            exit();
        }
        echo json_encode(['status' => 1]);
        exit();
    }

    public function agregarJustificacion()
    {
        header('Content-Type: application/json');

        $idFondo = $_POST['idFondo'];

        $archivo = new Upload($_FILES['VF_inputSaldoFavor']);
        $ramdomString = strtolower(bmgRandomString('6'));
        $file = [];

        if ($archivo->uploaded) {
            $archivo->file_new_name_body = $ramdomString;
            $archivo->file_new_name_ext = $archivo->file_src_name_ext;
            $archivo->process('/home/www/erp/data/tmp');

            if ($archivo->processed) {
                $archivo_nombre = $archivo->file_src_name_body;
                $archivo_extension = $archivo->file_src_name_ext;
                $archivo_file = $ramdomString . '.' . $archivo->file_src_name_ext;
                $_SESSION['test']['archivo']['nombre'] = $archivo->file_src_name_body;
                $_SESSION['test']['archivo']['extension'] = $archivo->file_src_name_ext;
                $_SESSION['test']['archivo']['file'] = $ramdomString . '.' . $archivo->file_src_name_ext;

                $archivo->Clean();

                $fechaRegistroArchivo = new DateTime();
                $dataArchivo = [
                    'far_fon_id'            => $idFondo,
                    'far_nombre'            => $archivo_nombre,
                    'far_extension'         => $archivo_extension,
                    'far_fecha_registro'    => $fechaRegistroArchivo->format("Y-m-d H:i:s"),
                    'far_tipo'              => 2,
                ];

                $idFondoArchivo = (new R())->insert(TBL_FONDO_ARCHIVO, $dataArchivo);

                if ($idFondoArchivo !== FALSE) {
                    //@rename('/home/www/erp/data/tmp' . DS . $archivo['archivo_file'], constant('DIR_DOCUMENTOS_EMP_ADJUNTO_' . $rsDcnDocumento['dcu_emp_id']) . DS . 'archivo_' . $idDocumentoArchivo . '.' . $archivo['archivo_extension']);
                    @rename('/home/www/erp/data/tmp' . DS . $archivo_file, '/home/www/erp/data/fondos' . DS . 'archivo_' . $idFondoArchivo . '.' . $archivo_extension);
                }
            }
            var_dump(json_encode($file));
            exit();
        }
    }

    public function agregarJustificacionModificar()
    {
        header('Content-Type: application/json');

        $idFondo = $_POST['idFondo'];
        
        $files = explode(',', $_POST['file_file']);
        $names = explode(',', $_POST['file_name']);
        $exts = explode(',', $_POST['file_ext']);
        
        foreach($files as $key => $file){
        	
        	$fechaRegistroArchivo = new DateTime();
        	
        	$dataArchivo = [
        		'far_fon_id'            => $idFondo,
           	 	'far_nombre'            => $names[$key],
           	 	'far_extension'         => $exts[$key],
           	 	'far_fecha_registro'    => $fechaRegistroArchivo->format("Y-m-d H:i:s"),
           	 	'far_temp'				=> $file
           	 	//'far_size'              => $archivo['archivo_size'],
           	 ];
           	 
           	 $idFondoArchivo = (new R())->insert(TBL_FONDO_ARCHIVO, $dataArchivo);
           	 
           	 if ($idFondoArchivo) {
           	 	//@rename('/home/www/erp/data/tmp' . DS . $archivo['archivo_file'], constant('DIR_DOCUMENTOS_EMP_ADJUNTO_' . $rsDcnDocumento['dcu_emp_id']) . DS . 'archivo_' . $idDocumentoArchivo . '.' . $archivo['archivo_extension']);
           	 	@rename(DATA_DIR . DS . 'tmp'. DS . $file . '.' . $exts[$key], DATA_DIR . DS . 'fondos' . DS . 'archivo_' . $idFondoArchivo . '.' . $exts[$key]);
           	 }
        	
        }

        /*if ($_SESSION['_prepareJustificacionFondo']['archivo'] != '') {

            $fechaRegistroArchivo = new DateTime();
            $dataArchivo = [
                'far_fon_id'            => $idFondo,
                'far_nombre'            => $_SESSION['_prepareJustificacionFondo']['archivo']['nombre'],
                'far_extension'         => $_SESSION['_prepareJustificacionFondo']['archivo']['extension'],
                'far_fecha_registro'    => $fechaRegistroArchivo->format("Y-m-d H:i:s"),
                'far_size'              => $_SESSION['_prepareJustificacionFondo']['archivo']['size'],
            ];

            $idFondoArchivo = (new R())->insert(TBL_FONDO_ARCHIVO, $dataArchivo);

            if ($idFondoArchivo !== FALSE) {
                //@rename('/home/www/erp/data/tmp' . DS . $archivo['archivo_file'], constant('DIR_DOCUMENTOS_EMP_ADJUNTO_' . $rsDcnDocumento['dcu_emp_id']) . DS . 'archivo_' . $idDocumentoArchivo . '.' . $archivo['archivo_extension']);
                @rename('/home/www/erp/data/tmp' . DS . $_SESSION['_prepareJustificacionFondo']['archivo']['file'], '/home/www/erp/data/fondos' . DS . 'archivo_' . $idFondoArchivo . '.' . $_SESSION['_prepareJustificacionFondo']['archivo']['extension']);
            }

            $response = ['status' => 2];
            echo json_encode($response);
            exit();
        }*/
        
        $response = ['status' => 2, 'data' => $dataArchivo, 'id' => $idFondoArchivo];
        echo json_encode($response);
        exit();
    }
}
