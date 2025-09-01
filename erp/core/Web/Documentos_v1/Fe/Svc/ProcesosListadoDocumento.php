<?php

class Documentos_Fe_Svc_ProcesosListadoDocumento
{
    public function asignarTipoListado()
    {
        if ($_POST['idTipoLista'] != '') {
            $_SESSION['mod_documentos']['listado_documentos_financieros']['lista_tipo'] = $_POST['idTipoLista'];
        }
    }

    public function asignarTipoListadoNuevo()
    {
        if ($_POST['idTipoLista'] != '') {
            $_SESSION['mod_documentos']['listado_documentos_financieros_nuevo']['lista_tipo'] = $_POST['idTipoLista'];
        }
    }

    public function contenidoDesaprobarDocumentoNuevo()
    {
        (new Documentos_Fe_Wgt_ContenidoDesaprobarDocumentoNuevo())->render();
    }

    public function contenidoDesaprobarDocumentoReposicion()
    {
        (new Documentos_Fe_Wgt_ContenidoDesaprobarDocumentoReposicion())->render();
    }

    public function contenidoDesaprobarAdmDocumentoNuevo()
    {
        (new Documentos_Fe_Wgt_ContenidoDesaprobarAdmDocumentoNuevo())->render();
    }

    public function contenidoCancelarDocumentoNuevo()
    {
        (new Documentos_Fe_Wgt_ContenidoCancelarDocumentoNuevo())->render();
    }

    public function  contenidoEditarOrden()
    {
        echo (new Documentos_Fe_Wgt_ContenidoEditarOrden())->render();
    }

    public function contenidoDesaprobarDocumento()
    {
        (new Documentos_Fe_Wgt_ContenidoDesaprobarDocumento())->render();
    }

    public function contenidoDesaprobarAdmDocumento()
    {
        (new Documentos_Fe_Wgt_ContenidoDesaprobarAdmDocumento())->render();
    }

    public function contenidoAnularDocumento()
    {
        (new Documentos_Fe_Wgt_ContenidoAnularDocumento())->render();
    }

    public function contenidoCancelarDocumento()
    {
        (new Documentos_Fe_Wgt_ContenidoCancelarDocumento())->render();
    }

    public function contenidoVerDocumento()
    {
        echo (new Documentos_Fe_Wgt_ContenidoVerDocumento())->render();
    }

    public function contenidoRegularizarDocumento()
    {
        (new Documentos_Fe_Wgt_ContenidoRegularizarDocumento())->render();
    }

    public function  contenidoBuscarNotas()
    {
        echo (new Documentos_Fe_Wgt_ContenidoBuscarNotas())->render();
    }

    public function  contenidoAplicarNota()
    {
        echo (new Documentos_Fe_Wgt_ContenidoAplicarNota())->render();
    }

    public function  contenidoQuitarNota()
    {
        echo (new Documentos_Fe_Wgt_ContenidoQuitarNota())->render();
    }

    public function  contenidoFraccionarDocumento()
    {
        echo (new Documentos_Fe_Wgt_ContenidoFraccionarDocumento())->render();
    }

    public function  contenidoAgregarCuota()
    {
        echo (new Documentos_Fe_Wgt_ContenidoAgregarCuota())->render();
    }
	
	public function contenidoExportarDocumentosStarsoft()
    {
        echo (new Documentos_Fe_Wgt_ContenidoExportarDocumentosStarsoft())->render();
    }
	
    public function listadoDocumentosFinancieros()
    {
        $callback = $_GET['callback'];

        unset($_SESSION['_listadoDocumentoAntiguo']['financieros']);

        if ($_POST['params'] != '') {
            $_SESSION['mod_documentos']['listado_documentos_financieros']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }
        

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosFinancieros = $tblDcnDocumento->getDocumentosFinancierosPropietario($params);
        } elseif ($tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
            $rsDocumentosFinancieros = $tblDcnDocumento->getDocumentosFinancierosAdministrador($params);
        } elseif ($tipoUsuario == ID_USUARIO_ALMACENERO) {
            $rsDocumentosFinancieros = $tblDcnDocumento->getDocumentosFinancierosAlmacenero($params);
        }

        // Obtengo el listado de dependientes
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        $listaPersonaUsuario = array();

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaPersonaUsuario[] = $item['usu_id'];
            }
        }

        $listaDocumentosFinancieros = array();

        if (count($rsDocumentosFinancieros['rs']) > 0) {
            foreach ($rsDocumentosFinancieros['rs'] as $item) {
                $tool = '<a id="tool' . $item['dcu_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['dcu_id'] . '">';

                $tool .= '<li class="mdl-menu__item"><a class="LD_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/ver-documento/' . $item['dcu_id'] . '"><i class="material-icons">assignment</i> <span>Ver documento</span></a></li>';

                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                //Ahora esto se hará desde fondos

                                $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                            }
                        } elseif ($tipoUsuario == ID_USUARIO_ALMACENERO) {
                            $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                        }
                    } else {
                        if ($tipoUsuario == ID_USUARIO_ALMACENERO) {
                            $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                        }
                        if ($item['tdo_id'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
                            if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                                if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkRegularizarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">note_add</i> <span>Regularizar documento</span></a></li>';
                                }
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                    $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                                }
                            } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    } else {
                        if ($tipoUsuario == ID_USUARIO_ALMACENERO) {
                            $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                        }
                        if ($item['tdo_id'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
                            if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                                if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkRegularizarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">note_add</i> <span>Regularizar documento</span></a></li>';
                                }
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                    if ($item['loc_id'] == ID_LOCALIDAD_LIMA) {
                        if ($tipoUsuario == ID_USUARIO_CONTADOR) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkVerificarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAnularDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
                        }
                    } else { // Otras localidades
                        if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                    if ($item['tdo_id'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkRegularizarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">note_add</i> <span>Regularizar documento</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_CONTADOR) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkVerificarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAnularDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
                        }
                    } else {
                        if ($item['tdo_id'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
                            if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                                if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkRegularizarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">note_add</i> <span>Regularizar documento</span></a></li>';
                                }
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                    $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                            } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_CONTADOR && ($item['fon_pfp_id'] == '' || $item['fon_pfp_id'] != 1)) { // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
                            if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                //$tool.= '<li class="mdl-menu__item"><a href="#" class="LD_linkProgramarDocumento" data-iddocumento="'.$item['dcu_id'].'"><i class="material-icons">check_circle</i> <span>Programar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkCancelarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
                            }
                        }
                    } else {
                        if ($tipoUsuario == ID_USUARIO_CONTADOR) { // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
                            if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                //$tool.= '<li class="mdl-menu__item"><a href="#" class="LD_linkProgramarDocumento" data-iddocumento="'.$item['dcu_id'].'"><i class="material-icons">check_circle</i> <span>Programar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkCancelarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
                            }
                        }
                        if ($item['tdo_id'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
                            if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                                if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkRegularizarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">note_add</i> <span>Regularizar documento</span></a></li>';
                                }
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($item['loc_id'] == ID_LOCALIDAD_LIMA) {
                            if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO) {
                                if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                    if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                        $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                    }
                                } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                            }
                        } else { // Otras localidades
                            if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_CONTADOR) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkVerificarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAnularDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($item['tdo_id'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
                            if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                                if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkRegularizarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">note_add</i> <span>Regularizar documento</span></a></li>';
                                }
                            }
                        } elseif ($item['tdo_id'] == ID_TIPO_DOC_FACTURA_ELECTRONICA || $item['tdo_id'] == ID_TIPO_DOC_FACTURA_MANUAL) {
                            if ($tipoUsuario == ID_USUARIO_ALMACENERO && $item['dcu_anexos'] != 1) { // SI AÚN NO SE COMPLETAN LOS ANEXOS(ARCHIVOS/COMPLEMENTOS) DEL DOCUMENTO
                                $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Adjuntar complementos</span></a></li>';
                            }
                        }
                    } else {
                        if ($item['tdo_id'] == ID_TIPO_DOC_FACTURA_POR_REGULARIZAR) {
                            if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                                if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkRegularizarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">note_add</i> <span>Regularizar documento</span></a></li>';
                                }
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightgreen-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS . '</p></div> ';
                }

                $tool .= '</ul>';

                if ($item['dcs_consulta_xml_code'] != '') {
                    if ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_EXISTE) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_EXISTE . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ACEPTADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ACEPTADO . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ANULADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ANULADO . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_AUTORIZADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-turquoise-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_AUTORIZADO . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_AUTORIZADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_AUTORIZADO . '</p></div> ';
                    }
                } else {
                    $tplEstadoSunat = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . 'NO APLICA' . '</p></div> ';
                }

                if ($item['dcu_nota_dcu_id'] != '') {
                    $tplEstadoNota = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . 'SI' . '</p></div> ';
                } else {
                    $tplEstadoNota = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . 'NO' . '</p></div> ';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                //Para los documentos provenientes de los nuevos fondos
                if ($item['dcu_fondo_nuevo'] == 1 && $item['dcu_version'] == 1) {
                    //El campo dcu_fod_id es igual al id del fondo
                    if ($item['fon_fot_id'] != 3) {
                        $rsFondo = (array) (new R())->get(TBL_FONDO, 'fon_id', $item['dcu_fod_id']);
                        $item['fon_codigo'] = $rsFondo['fon_codigo'];
                    }
                }

                $listaDocumentosFinancieros[] = [
                    'id_documento'      => $item['dcu_id'],
                    'tool'              => $tool,
                    'tipo_documento'    => $item['tdo_nombre'],
                    'tpl_estado_notas'  => $tplEstadoNota,
                    'fondo_codigo'      => $item['fon_codigo'],
                    'contiene'          => $item['dcu_contiene'],
                    'serie'             => $item['dcu_serie'],
                    'numero'            => $item['dcu_numero'],
                    'empresa'           => $item['emp_abreviatura'],
                    'area'              => ucwords(mb_strtolower($item['ema_area'])),
                    'localidad'         => ucwords(mb_strtolower($item['loc_nombre'])),
                    'semana'            => $item['pdi_numero'],
                    'banco'             => $item['efi_abreviacion'],
                    'f_registro'        => $item['dcu_fecha_registro'],
                    'h_registro'        => $item['dcu_hora_registro'],
                    'estado'            => $estado,
                    'tpl_estado'        => $tplEstado,
                    'id_estado'         => $item['dcu_estado'],
                    'tpl_estado_sunat'  => $tplEstadoSunat,
                    'id_estado_sunat'   => $item['dcs_consulta_xml_code'],
                    'ruc_dni'           => $item['dcu_rte_numero'],
                    'persona'           => ucwords(mb_strtolower($item['dcu_rte_nombre'])),
                    'f_emision'         => $item['dcu_fecha_emision'],
                    'importe'           => $item['tim_simbolo'] . ' ' . $item['dcu_importe'],
                    'importe_neto'      => $item['tim_simbolo'] . ' ' . $item['dcu_importe_neto'],
                    'codigo_libro'      => $codigoLibro,
                    'correlativo'       => $correlativo,
                    'detraccion'        => $item['detraccion'],
                    'retencion'         => $item['retencion'],
                    'tipo_pago'         => $item['dtp_nombre'],
                ];
            }
        }

        $response = array('data' => $listaDocumentosFinancieros, 'count' => $rsDocumentosFinancieros['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function listadoDocumentosInternos()
    {
        $callback = $_GET['callback'];

        unset($_SESSION['_listadoDocumentoAntiguo']['internos']);

        if ($_POST['params'] != '') {
            $_SESSION['mod_documentos']['listado_documentos_internos']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosInternos = $tblDcnDocumento->getDocumentosInternosPropietario($params);
        } elseif ($tipoUsuario == ID_USUARIO_CONTADOR) {
            $rsDocumentosInternos = $tblDcnDocumento->getDocumentosInternosContador($params);
        } elseif ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
            $rsDocumentosInternos = $tblDcnDocumento->getDocumentosInternosAdministrador($params);
        }

        // Obtengo el listado de dependientes
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        $listaPersonaUsuario = array();

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaPersonaUsuario[] = $item['usu_id'];
            }
        }
        
    

        $listaDocumentosInternos = array();

        if (count($rsDocumentosInternos['rs']) > 0) {
            foreach ($rsDocumentosInternos['rs'] as $item) {
                $tool = '<a id="tool' . $item['dcu_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['dcu_id'] . '">';

                $tool .= '<li class="mdl-menu__item"><a class="LD_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/ver-documento/' . $item['dcu_id'] . '"><i class="material-icons">assignment</i> <span>Ver documento</span></a></li>';

                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                    if ($item['fon_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                    if ($item['fon_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                    $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                                }
                            } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';

                    if ($item['loc_id'] == ID_LOCALIDAD_LIMA) {
                        if ($tipoUsuario == ID_USUARIO_CONTADOR) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkVerificarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAnularDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
                        }
                    } else { // Otras localidades
                        if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                    if ($item['fon_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
                	 if ($tipoUsuario == ID_USUARIO_CONTADOR) {
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkVerificarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                            if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                	$estado = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
                	
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                }

                $tool .= '</ul>';

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                $listaDocumentosInternos[] = [
                    'tool'              => $tool,
                    'id_documento'      => $item['dcu_id'],
                    'estado'            => $estado,
                    'tpl_estado'        => $tplEstado,
                    'id_estado'         => $item['dcu_estado'],
                    'tipo_documento'    => $item['tdo_nombre'],
                    'tpl_estado_anexos' => $tplEstadoAnexos,
                    'fondo_codigo'      => $item['fon_codigo'],
                    'importe'           => $item['tim_simbolo'] . ' ' . $item['dcu_importe'],
                    'empresa'           => $item['emp_abreviatura'],
                    'area'              => ucwords(mb_strtolower($item['ema_area'])),
                    'localidad'         => ucwords(mb_strtolower($item['loc_nombre'])),
                    'semana'            => $item['pdi_numero'],
                    'creador'           => ucwords(mb_strtolower($item['creador'])),
                    'f_registro'        => $item['dcu_fecha_registro'],
                    'h_registro'        => $item['dcu_hora_registro'],
                    'codigo_libro'      => $codigoLibro,
                    'correlativo'       => $correlativo,
                    'tipo_pago'         => $item['dtp_nombre'],
                ];
            }
        }

        $response = array('data' => $listaDocumentosInternos, 'count' => $rsDocumentosInternos['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function listadoDocumentosServiciosPublicos()
    {
        $callback = $_GET['callback'];

        unset($_SESSION['_listadoDocumentoAntiguo']['servicios_publicos']);

        if ($_POST['params'] != '') {
            $_SESSION['mod_documentos']['listado_documentos_servicios_publicos']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosServiciosPublicos = $tblDcnDocumento->getDocumentosServiciosPublicosPropietario($params);
        } elseif ($tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
            $rsDocumentosServiciosPublicos = $tblDcnDocumento->getDocumentosServiciosPublicosAdministrador($params);
        }

        // Obtengo el listado de dependientes
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        $listaPersonaUsuario = array();

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaPersonaUsuario[] = $item['usu_id'];
            }
        }

        $listaDocumentosServiciosPublicos = array();

        if (count($rsDocumentosServiciosPublicos['rs']) > 0) {
            foreach ($rsDocumentosServiciosPublicos['rs'] as $item) {
                $tool = '<a id="tool' . $item['dcu_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['dcu_id'] . '">';

                $tool .= '<li class="mdl-menu__item"><a class="LD_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/ver-documento/' . $item['dcu_id'] . '"><i class="material-icons">assignment</i> <span>Ver documento</span></a></li>';

                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                    $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                                }
                            } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($item['loc_id'] == ID_LOCALIDAD_LIMA) {
                            if ($tipoUsuario == ID_USUARIO_CONTADOR && ($item['fon_pfp_id'] == '' || $item['fon_pfp_id'] != 1)) { // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
                                if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                    //$tool.= '<li class="mdl-menu__item"><a href="#" class="LD_linkProgramarDocumento" data-iddocumento="'.$item['dcu_id'].'"><i class="material-icons">check_circle</i> <span>Programar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAnularDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
                                }
                            }
                        } else { // Otras localidades
                            if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_CONTADOR && ($item['fon_pfp_id'] == '' || $item['fon_pfp_id'] != 1)) { // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
                            if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                //$tool.= '<li class="mdl-menu__item"><a href="#" class="LD_linkProgramarDocumento" data-iddocumento="'.$item['dcu_id'].'"><i class="material-icons">check_circle</i> <span>Programar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAnularDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                            {
                                if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                {
                                    $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                            } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($item['loc_id'] == ID_LOCALIDAD_LIMA) {
                            if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO) {
                                if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                    if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                        $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                    }
                                } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                            }
                        } else { // Otras localidades
                            if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightgreen-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS . '</p></div> ';
                }

                $tool .= '</ul>';

                if ($item['dcu_nota_dcu_id'] != '') {
                    $tplEstadoNota = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . 'SI' . '</p></div> ';
                } else {
                    $tplEstadoNota = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . 'NO' . '</p></div> ';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                $listaDocumentosServiciosPublicos[] = [
                    'tool'              => $tool,
                    'id_documento'      => $item['dcu_id'],
                    'tipo_documento'    => $item['tdo_nombre'],
                    'tpl_estado_notas'  => $tplEstadoNota,
                    'estado'            => $estado,
                    'tpl_estado'        => $tplEstado,
                    'id_estado'         => $item['dcu_estado'],
                    'tpl_estado_anexos' => $tplEstadoAnexos,
                    'fondo_codigo'      => $item['fon_codigo'],
                    'emisor_ruc'        => $item['dcu_rte_numero'],
                    'emisor_nombre'     => ucwords(mb_strtolower($item['dcu_rte_nombre'])),
                    'suministro'        => $item['dcu_numero_suministro'],
                    'recibo'            => $item['dcu_numero_recibo'],
                    'p_facturacion'     => $item['dcu_periodo_facturacion'],
                    'f_emision'         => $item['dcu_fecha_emision'],
                    'f_vencimiento'     => $item['dcu_fecha_vencimiento'],
                    'importe'           => $item['tim_simbolo'] . ' ' . $item['dcu_importe'],
                    'empresa'           => $item['emp_abreviatura'],
                    'area'              => ucwords(mb_strtolower($item['ema_area'])),
                    'localidad'         => ucwords(mb_strtolower($item['loc_nombre'])),
                    'semana'            => $item['pdi_numero'],
                    'codigo_libro'      => $codigoLibro,
                    'correlativo'       => $correlativo,
                    'banco'             => $item['efi_abreviacion'],
                    'f_registro'        => $item['dcu_fecha_registro'],
                    'h_registro'        => $item['dcu_hora_registro'],
                    'tipo_pago'         => $item['dtp_nombre'],
                ];
            }
        }

        $response = array('data' => $listaDocumentosServiciosPublicos, 'count' => $rsDocumentosServiciosPublicos['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function listadoDocumentosOtros()
    {
        $callback = $_GET['callback'];

        unset($_SESSION['_listadoDocumentoAntiguo']['otros']);

        if ($_POST['params'] != '') {
            $_SESSION['mod_documentos']['listado_documentos_otros']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosOtros = $tblDcnDocumento->getDocumentosOtrosPropietario($params);
        } elseif ($tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
            $rsDocumentosOtros = $tblDcnDocumento->getDocumentosOtrosAdministrador($params);
        } elseif ($tipoUsuario == ID_USUARIO_ALMACENERO) {
            $rsDocumentosOtros = $tblDcnDocumento->getDocumentosOtrosAlmacenero($params);
        }

        // Obtengo el listado de dependientes
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        $listaPersonaUsuario = array();

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaPersonaUsuario[] = $item['usu_id'];
            }
        }

        $listaDocumentosOtros = array();

        if (count($rsDocumentosOtros['rs']) > 0) {
            foreach ($rsDocumentosOtros['rs'] as $item) {
                $tool = '<a id="tool' . $item['dcu_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
           					<i class="material-icons">more_vert</i>
       					</a>
       					<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['dcu_id'] . '">';

                $tool .= '<li class="mdl-menu__item"><a class="LD_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/ver-documento/' . $item['dcu_id'] . '"><i class="material-icons">assignment</i> <span>Ver documento</span></a></li>';

                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                            }
                        } else if ($tipoUsuario == ID_USUARIO_ALMACENERO) {
                            $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                        }
                    } else if ($tipoUsuario == ID_USUARIO_ALMACENERO) {
                        $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                            if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                            }
                        } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                    if ($item['loc_id'] == ID_LOCALIDAD_LIMA) {
                        if ($tipoUsuario == ID_USUARIO_CONTADOR && ($item['fon_pfp_id'] == '' || $item['fon_pfp_id'] != 1)) { // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
                            if ($item['tdo_id'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $item['tdo_id'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkVerificarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAnularDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
                            } elseif ($item['tdo_id'] == ID_TIPO_DOC_PLANILLA || $item['tdo_id'] == ID_TIPO_DOC_TRIBUTO || $item['tdo_id'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO) {
                                if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                    //$tool.= '<li class="mdl-menu__item"><a href="#" class="LD_linkProgramarDocumento" data-iddocumento="'.$item['dcu_id'].'"><i class="material-icons">check_circle</i> <span>Programar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAnularDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
                                }
                            }
                        }
                    } else { // Otras localidades
                        if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                            $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_CONTADOR && ($item['fon_pfp_id'] == '' || $item['fon_pfp_id'] != 1)) { // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
                            if ($item['tdo_id'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $item['tdo_id'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkVerificarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAnularDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
                            } elseif ($item['tdo_id'] == ID_TIPO_DOC_PLANILLA || $item['tdo_id'] == ID_TIPO_DOC_TRIBUTO || $item['tdo_id'] == ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO) {
                                if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                    //$tool.= '<li class="mdl-menu__item"><a href="#" class="LD_linkProgramarDocumento" data-iddocumento="'.$item['dcu_id'].'"><i class="material-icons">check_circle</i> <span>Programar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAnularDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
                                }
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                    $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                            } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_CONTADOR && ($item['fon_pfp_id'] == '' || $item['fon_pfp_id'] != 1)) { // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
                            if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                //$tool.= '<li class="mdl-menu__item"><a href="#" class="LD_linkProgramarDocumento" data-iddocumento="'.$item['dcu_id'].'"><i class="material-icons">check_circle</i> <span>Programar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkCancelarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($item['loc_id'] == ID_LOCALIDAD_LIMA) {
                            if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO) {
                                if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                    if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                        $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                    }
                                } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                            }
                        } else { // Otras localidades
                            if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO . '</p></div> ';
                    if ($item['dcu_fondo_nuevo'] != 1) {
                        if ($tipoUsuario == ID_USUARIO_CONTADOR) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkVerificarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAnularDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightgreen-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS . '</p></div> ';
                }

                $tool .= '</ul>';

                if ($item['dcu_anexos'] != 1) {
                    $tplEstadoAnexos = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . 'NO' . '</p></div> ';
                } else {
                    $tplEstadoAnexos = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . 'OK' . '</p></div> ';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                $listaDocumentosOtros[] = [
                    'id_documento'      => $item['dcu_id'],
                    'tool'              => $tool,
                    'estado'            => $estado,
                    'tpl_estado'        => $tplEstado,
                    'id_estado'         => $item['dcu_estado'],
                    'tipo_documento'    => $item['tdo_nombre'],
                    'tpl_estado_anexos' => $tplEstadoAnexos,
                    'fondo_codigo'      => $item['fon_codigo'],
                    'emisor_nombre'     => ucwords(mb_strtolower($item['dcu_rte_nombre'])),
                    'numero'            => $item['dcu_numero'],
                    'codigo_cda'        => $item['dcu_codigo_cda'],
                    'f_emision'         => $item['dcu_fecha_emision'],
                    'f_vencimiento'     => $item['dcu_fecha_vencimiento'],
                    'importe'           => $item['tim_simbolo'] . ' ' . $item['dcu_importe'],
                    'area'              => ucwords(mb_strtolower($item['ema_area'])),
                    'localidad'         => ucwords(mb_strtolower($item['loc_nombre'])),
                    'semana'            => $item['pdi_numero'],
                    'banco'             => $item['efi_abreviacion'],
                    'codigo_libro'      => $codigoLibro,
                    'correlativo'       => $correlativo,
                    'f_registro'        => $item['dcu_fecha_registro'],
                    'h_registro'        => $item['dcu_hora_registro'],
                    'tipo_pago'         => $item['dtp_nombre'],
                ];
            }
        }

        $response = array('data' => $listaDocumentosOtros, 'count' => $rsDocumentosOtros['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function listadoDocumentosNotas()
    {
        $callback = $_GET['callback'];

        unset($_SESSION['_listadoDocumentoAntiguo']['notas']);

        if ($_POST['params'] != '') {
            $_SESSION['mod_documentos']['listado_documentos_notas']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosNotas = $tblDcnDocumento->getDocumentosNotasPropietario($params);
        } elseif (
            $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA ||
            $tipoUsuario == ID_USUARIO_ADMINISTRADOR
        ) {
            $rsDocumentosNotas = $tblDcnDocumento->getDocumentosNotasAdministrador($params);
        }

        // Obtengo el listado de dependientes
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        $listaPersonaUsuario = array();

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaPersonaUsuario[] = $item['usu_id'];
            }
        }

        $listaDocumentosNotas = array();

        if (count($rsDocumentosNotas['rs']) > 0) {
            foreach ($rsDocumentosNotas['rs'] as $item) {
                $tool = '<a id="tool' . $item['dcu_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['dcu_id'] . '">';

                $tool .= '<li class="mdl-menu__item"><a class="LD_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/ver-documento/' . $item['dcu_id'] . '"><i class="material-icons">assignment</i> <span>Ver documento</span></a></li>';

                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                        {
                            $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                        {
                            if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                            {
                                $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                            }
                        } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                        {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                        {
                            $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                        }
                    }
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO_COMPLETO) {
                    $estado = DCN_DOCUMENTO_ESTADO_ID_APLICADO_COMPLETO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO_COMPLETO . '</p></div> ';
                }elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO_PARCIAL) {
                    $estado = DCN_DOCUMENTO_ESTADO_ID_APLICADO_PARCIAL;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO_PARCIAL . '</p></div> ';
                }

                $tool .= '</ul>';

                if ($item['dcs_consulta_xml_code'] != '') {
                    if ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_EXISTE) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_EXISTE . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ACEPTADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ACEPTADO . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ANULADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ANULADO . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_AUTORIZADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-turquoise-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_AUTORIZADO . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_AUTORIZADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_AUTORIZADO . '</p></div> ';
                    }
                } else {
                    $tplEstadoSunat = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . 'NO APLICA' . '</p></div> ';
                }

                if ($item['dcu_anexos'] != 1) {
                    $tplEstadoAnexos = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . 'NO' . '</p></div> ';
                } else {
                    $tplEstadoAnexos = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . 'OK' . '</p></div> ';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                $listaDocumentosNotas[] =    [
                    'id_documento'         => $item['dcu_id'],
                    'tool'                 => $tool,
                    'serie'             => $item['dcu_serie'],
                    'numero'             => $item['dcu_numero'],
                    'tipo_documento'    => $item['tdo_nombre'],
                    'localidad'         => ucwords(mb_strtolower($item['loc_nombre'])),
                    'empresa'             => $item['emp_abreviatura'],
                    'area'                 => ucwords(mb_strtolower($item['ema_area'])),
                    'f_emision'         => $item['dcu_fecha_emision'],
                    'ruc_dni'             => $item['dcu_rte_numero'],
                    'persona'             => ucwords(mb_strtolower($item['dcu_rte_nombre'])),
                    'importe'             => $item['tim_simbolo'] . ' ' . $item['dcu_importe'],
                    'aplicable'				=> ($item['dcu_importe_aplicable'] != '') ? $item['tim_simbolo']. ' '. $item['dcu_importe_aplicable']:'---',
                    'tipo_nota_credito' => $item['tipo_nota_credito'],
                    'tipo_nota_debito'    => $item['tipo_nota_debito'],
                    'estado'             => $estado,
                    'tpl_estado'         => $tplEstado,
                    'id_estado'         => $item['dcu_estado'],
                    'tpl_estado_sunat'     => $tplEstadoSunat,
                    'id_estado_sunat'     => $item['dcs_consulta_xml_code'],
                    'codigo_libro'        => $codigoLibro,
                    'correlativo'        => $correlativo,
                    'f_registro'         => $item['dcu_fecha_registro'],
                    'h_registro'         => $item['dcu_hora_registro'],
                    
                ];
            }
        }

        $response = array('data' => $listaDocumentosNotas, 'count' => $rsDocumentosNotas['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    //LISTADO DE DOCUMENTOS VERSION 2
    public function listadoDocumentosFinancierosNuevos()
    {
        $callback = $_GET['callback'];

        unset($_SESSION['_listadoDocumentoNuevo']['financieros_nuevo']);

        if ($_POST['params'] != '') {
            $_SESSION['mod_documentos']['listado_documentos_financieros_nuevo']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }
        

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosFinancieros = $tblDcnDocumentoOrdenPago->getDocumentosFinancierosPropietarioNuevo($params);
        } elseif ($tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
            $rsDocumentosFinancieros = $tblDcnDocumentoOrdenPago->getDocumentosFinancierosAdministradorNuevo($params);
        } elseif ($tipoUsuario == ID_USUARIO_ALMACENERO) {
            $rsDocumentosFinancieros = $tblDcnDocumentoOrdenPago->getDocumentosFinancierosAlmaceneroNuevo($params);
        }

        // Obtengo el listado de dependientes
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        $listaPersonaUsuario = array();

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaPersonaUsuario[] = $item['usu_id'];
            }
        }

        $listaDocumentosFinancieros = array();

        if (count($rsDocumentosFinancieros['rs']) > 0) {
            foreach ($rsDocumentosFinancieros['rs'] as $key => $item) {

                $tool = '<a id="tool' . $item['op_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['op_id'] . '">';

                $dcu_id = $item['dcu_id'] . '-' . $item['op_id'];
                $tool .= '<li class="mdl-menu__item"><a class="LD_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/ver-documento/' . $dcu_id . '"><i class="material-icons">assignment</i> <span>Ver documento</span></a></li>';

                if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                    if ($item['fon_fot_id'] != 3) { //Si viene de un fondo de reposición deshabilitar las opciones de ingresar y aprobar,
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                $tool .= '<li class="mdl-menu__item"><a href="" class="LD_linkIngresarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                            }
                        } elseif ($tipoUsuario == ID_USUARIO_ALMACENERO) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';

                    if ($item['fon_fot_id'] != 3) { //Si viene de un fondo de reposición deshabilitar las opciones de ingresar y aprobar
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                            } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';

                    if ($item['loc_id'] == ID_LOCALIDAD_LIMA) {
                        if ($tipoUsuario == ID_USUARIO_CONTADOR) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkVerificarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
                        }
                    } else // Otras localidades
                    {
                        if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                    if ($item['fon_fot_id'] != 3) { //Si viene de un fondo de reposición deshabilitar las opciones de ingresar y aprobar
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_CONTADOR) {
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkVerificarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                        {
                            if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                            {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                        {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_CONTADOR && ($item['fon_pfp_id'] == '' || $item['fon_pfp_id'] != 1)) // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
                    {
                        if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                        {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkCancelarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';

                    if ($item['loc_id'] == ID_LOCALIDAD_LIMA) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                            {
                                if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                {
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                            } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                            {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    } else // Otras localidades
                    {
                        if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_CONTADOR) {
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkVerificarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';

                    if ($item['tdo_id'] == ID_TIPO_DOC_FACTURA_ELECTRONICA || $item['tdo_id'] == ID_TIPO_DOC_FACTURA_MANUAL) {
                        if ($tipoUsuario == ID_USUARIO_ALMACENERO && $item['dcu_anexos'] != 1) // SI AÚN NO SE COMPLETAN LOS ANEXOS(ARCHIVOS/COMPLEMENTOS) DEL DOCUMENTO
                        {
                            $tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/modificar-documento-nuevo/' . $item['dcu_id'] . '"><i class="material-icons">mode_edit</i> <span>Adjuntar complementos</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightgreen-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS . '</p></div> ';
                }

                $tool .= '</ul>';

                if ($item['dcs_consulta_xml_code'] != '') {
                    if ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_EXISTE) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_EXISTE . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ACEPTADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ACEPTADO . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ANULADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ANULADO . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_AUTORIZADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-turquoise-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_AUTORIZADO . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_AUTORIZADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_AUTORIZADO . '</p></div> ';
                    }
                } else {
                    $tplEstadoSunat = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . 'NO APLICA' . '</p></div> ';
                }

                if ($item['dcu_nota_dcu_id'] != '') {
                    $tplEstadoNota = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . 'SI' . '</p></div> ';
                } else {
                    $tplEstadoNota = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . 'NO' . '</p></div> ';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                if ($item['op_tipo_regimen'] == '3') {
                    $retencion = $item['op_importe_retenido'];
                } else {
                    $retencion = '- - -';
                }

                if ($item['dcu_formateo'] == 1) {
                    $listaDocumentosFinancieros[$key] = [
                        'id_orden'             => '<div style="color: orange; font-weight: bold;">' . $item['dcu_id'] . '-' . $item['op_id'] . '</div>',
                        'tool'                 => $tool,
                        'tipo_documento'    => '<div style="color: orange; font-weight: bold;">' . $item['tdo_nombre'] . '</div>',
                        'tpl_estado_notas'    => $tplEstadoNota,
                        'fondo_codigo'         => '<div style="color: orange; font-weight: bold;">' . $item['fon_codigo'] . '</div>',
                        'contiene'             => '<div style="color: orange; font-weight: bold;">' . $item['dcu_contiene'] . '</div>',
                        'serie'             => '<div style="color: orange; font-weight: bold;">' . $item['dcu_serie'] . '</div>',
                        'numero'             => '<div style="color: orange; font-weight: bold;">' . $item['dcu_numero'] . '</div>',
                        'empresa'             => '<div style="color: orange; font-weight: bold;">' . $item['emp_abreviatura'] . '</div>',
                        'area'                 => '<div style="color: orange; font-weight: bold;">' . ucwords(mb_strtolower($item['ema_area'])) . '</div>',
                        'localidad'         => '<div style="color: orange; font-weight: bold;">' . ucwords(mb_strtolower($item['loc_nombre'])) . '</div>',
                        'semana'            => '<div style="color: orange; font-weight: bold;">' . $item['pdi_numero'] . '</div>',
                        'banco'                => '<div style="color: orange; font-weight: bold;">' . $item['efi_abreviacion'] . '</div>',
                        'f_registro'         => $item['dcu_fecha_registro'],
                        'h_registro'         => $item['dcu_hora_registro'],
                        'estado'             => $estado,
                        'tpl_estado'         => $tplEstado,
                        'id_estado'         => '<div style="color: orange; font-weight: bold;">' . $item['dcu_estado'] . '</div>',
                        'tpl_estado_sunat'     => '<div style="color: orange; font-weight: bold;">' . $tplEstadoSunat . '</div>',
                        'id_estado_sunat'     => '<div style="color: orange; font-weight: bold;">' . $item['dcs_consulta_xml_code'] . '</div>',
                        'ruc_dni'             => '<div style="color: orange; font-weight: bold;">' . $item['dcu_rte_numero'] . '</div>',
                        'persona'             => '<div style="color: orange; font-weight: bold;">' . ucwords(mb_strtolower($item['dcu_rte_nombre'])) . '</div>',
                        'f_emision'         => $item['dcu_fecha_emision'],
                        'importe'             => '<div style="color: orange; font-weight: bold;">' . $item['tim_simbolo'] . ' ' . $item['dcu_importe'] . '</div>',
                        'importe_neto'        => '<div style="color: orange; font-weight: bold;">' . $item['tim_simbolo'] . ' ' . $item['dcu_importe_neto'] . '</div>',
                        'codigo_libro'        => '<div style="color: orange; font-weight: bold;">' . $codigoLibro . '</div>',
                        'correlativo'        => '<div style="color: orange; font-weight: bold;">' . $correlativo . '</div>',
                        'detraccion'        => '<div style="color: orange; font-weight: bold;">' . $item['detraccion'] . '</div>',
                        'retencion'            => '<div style="color: orange; font-weight: bold;">' . $retencion . '</div>',
                        'importeOrden'      => '<div style="color: orange; font-weight: bold;">' . $item['tim_simbolo'] . ' ' . $item['op_importe'] . '</div>',
                        'fvncorden'            => $item['op_fecha_venc'],
                        'serieOrden'        => '<div style="color: orange; font-weight: bold;">' . $item['dcu_serie'] . '-' . $item['dcu_numero'] . '-' . $item['op_id'] . '</div>',
                        'tipo_pago'            => '<div style="color: orange; font-weight: bold;">' . $item['dtp_nombre'] . '</div>',
                        'importe_nc'            => 0,
                        'importe_nd'            => 0
                    ];
                } else {
                    $listaDocumentosFinancieros[$key] = [
                        'id_orden'             => $item['dcu_id'] . '-' . $item['op_id'],
                        'tool'                 => $tool,
                        'tipo_documento'    => $item['tdo_nombre'],
                        'tpl_estado_notas'    => $tplEstadoNota,
                        'fondo_codigo'         => $item['fon_codigo'],
                        'contiene'             => $item['dcu_contiene'],
                        'serie'             => $item['dcu_serie'],
                        'numero'             => $item['dcu_numero'],
                        'empresa'             => $item['emp_abreviatura'],
                        'area'                 => ucwords(mb_strtolower($item['ema_area'])),
                        'localidad'         => ucwords(mb_strtolower($item['loc_nombre'])),
                        'semana'            => $item['pdi_numero'],
                        'banco'                => $item['efi_abreviacion'],
                        'f_registro'         => $item['dcu_fecha_registro'],
                        'h_registro'         => $item['dcu_hora_registro'],
                        'estado'             => $estado,
                        'tpl_estado'         => $tplEstado,
                        'id_estado'         => $item['dcu_estado'],
                        'tpl_estado_sunat'     => $tplEstadoSunat,
                        'id_estado_sunat'     => $item['dcs_consulta_xml_code'],
                        'ruc_dni'             => $item['dcu_rte_numero'],
                        'persona'             => ucwords(mb_strtolower($item['dcu_rte_nombre'])),
                        'f_emision'         => $item['dcu_fecha_emision'],
                        'importe'             => $item['tim_simbolo'] . ' ' . $item['dcu_importe'],
                        'importe_neto'        => $item['tim_simbolo'] . ' ' . $item['dcu_importe_neto'],
                        'codigo_libro'        => $codigoLibro,
                        'correlativo'        => $correlativo,
                        'detraccion'        => $item['detraccion'],
                        'retencion'            => $retencion,
                        'importeOrden'      => $item['tim_simbolo'] . ' ' . $item['op_importe'],
                        'fvncorden'            => $item['op_fecha_venc'],
                        'serieOrden'        => $item['dcu_serie'] . '-' . $item['dcu_numero'] . '-' . $item['op_id'],
                        'tipo_pago'            => $item['dtp_nombre'],
                        'importe_nc'            => 0,
                        'importe_nd'            => 0
                    ];
                }

                if($item['dcu_nota_dcu_id']){

                    $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

                    $item['dcu_nota_dcu_id'] = explode(',',str_replace(["[", "]", '"'], "", $item['dcu_nota_dcu_id']));

                    foreach($item['dcu_nota_dcu_id'] as $nota){

                      

                        $rsNota = $tblDcnDocumento->getRow(['dcu_id' => $nota]);

                        if (in_array($rsNota['dcu_tdo_id'], [15, 16])) { // 15: nota de credito electronico | 16: nota de credito manual

                            $item['dcu_importe_neto'] += $rsNota['dcu_importe_aplicado'];
                            $listaDocumentosFinancieros[$key]['importe_nc'] += $rsNota['dcu_importe_aplicado'];
                        }

                        if (in_array($rsNota['dcu_tdo_id'], [17, 18])) { // 17: nota de debito electronico | 18: nota de debito manual

                            $item['dcu_importe_neto'] -= $rsNota['dcu_importe_aplicado'];

                            $listaDocumentosFinancieros[$key]['importe_nd'] += $rsNota['dcu_importe_aplicado'];
                            
                        }

                    }

                    $listaDocumentosFinancieros[$key]['importe_neto'] = $item['tim_simbolo'] . ' ' . $item['dcu_importe_neto'];
                    $listaDocumentosFinancieros[$key]['importe_nc'] = $item['tim_simbolo'] . ' ' . $listaDocumentosFinancieros[$key]['importe_nc'];
                    $listaDocumentosFinancieros[$key]['importe_nd'] = $item['tim_simbolo'] . ' ' . $listaDocumentosFinancieros[$key]['importe_nd'];

                }


            }
        }

        $response = array('data' => $listaDocumentosFinancieros, 'count' => $rsDocumentosFinancieros['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function listadoDocumentosInternosNuevos()
    {
        $callback = $_GET['callback'];

        unset($_SESSION['_listadoDocumentoNuevo']['internos_nuevo']);

        if ($_POST['params'] != '') {
            $_SESSION['mod_documentos']['listado_documentos_internos_nuevo']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosInternos = $tblDcnDocumentoOrdenPago->getDocumentosInternosPropietarioNuevo($params);
        } elseif ($tipoUsuario == ID_USUARIO_CONTADOR) {
            $rsDocumentosInternos = $tblDcnDocumentoOrdenPago->getDocumentosInternosContadorNuevo($params);
        } elseif ($tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
            $rsDocumentosInternos = $tblDcnDocumentoOrdenPago->getDocumentosInternosAdministradorNuevo($params);
        }

        // Obtengo el listado de dependientes
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        $listaPersonaUsuario = array();

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaPersonaUsuario[] = $item['usu_id'];
            }
        }

        $listaDocumentosInternos = array();

        if (count($rsDocumentosInternos['rs']) > 0) {
            foreach ($rsDocumentosInternos['rs'] as $item) {
                $tool = '<a id="tool' . $item['op_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['op_id'] . '">';

                $dcu_id = $item['dcu_id'] . '-' . $item['op_id'];
                $tool .= '<li class="mdl-menu__item"><a class="LD_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/ver-documento/' . $dcu_id . '"><i class="material-icons">assignment</i> <span>Ver documento</span></a></li>';

                if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                    if ($item['fon_fot_id'] != 3) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                    if ($item['fon_fot_id'] != 3) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                            } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';

                    if ($item['loc_id'] != ID_LOCALIDAD_LIMA) {
                        if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                    if ($item['fon_fot_id'] != 3) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                //$tool.= '<li class="mdl-menu__item"><a class="" data-iddocumento="'.$item['dcu_id'].'" href="#documentos/modificar-documento/'.$item['dcu_id'].'"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                                //$tool.= '<li class="mdl-menu__item"><a class="LD_linkEliminarDocumento" data-iddocumento="'.$item['dcu_id'].'" href="/documentos/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                        {
                            if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                            {
                                //$tool.= '<li class="mdl-menu__item"><a class="" data-iddocumento="'.$item['dcu_id'].'" href="#documentos/modificar-documento/'.$item['dcu_id'].'"><i class="material-icons">mode_edit</i> <span>Editar documento</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                        {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                }

                $tool .= '</ul>';

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                $listaDocumentosInternos[] = [
                    'tool'              => $tool,
                    'id_orden'          => $item['dcu_id'] . '-' . $item['op_id'],
                    'estado'            => $estado,
                    'tpl_estado'        => $tplEstado,
                    'id_estado'         => $item['dcu_estado'],
                    'tipo_documento'    => $item['tdo_nombre'],
                    'tpl_estado_anexos' => $tplEstadoAnexos,
                    'fondo_codigo'      => $item['fon_codigo'],
                    'importe'           => $item['tim_simbolo'] . ' ' . $item['dcu_importe'],
                    'empresa'           => $item['emp_abreviatura'],
                    'area'              => ucwords(mb_strtolower($item['ema_area'])),
                    'localidad'         => ucwords(mb_strtolower($item['loc_nombre'])),
                    'semana'            => $item['pdi_numero'],
                    'creador'           => ucwords(mb_strtolower($item['creador'])),
                    'f_registro'        => $item['dcu_fecha_registro'],
                    'h_registro'        => $item['dcu_hora_registro'],
                    'codigo_libro'      => $codigoLibro,
                    'correlativo'       => $correlativo,
                    'tipo_pago'         => $item['dtp_nombre'],
                ];
            }
        }

        $response = array('data' => $listaDocumentosInternos, 'count' => $rsDocumentosInternos['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function listadoDocumentosServiciosPublicosNuevos()
    {
        $callback = $_GET['callback'];

        unset($_SESSION['_listadoDocumentoNuevo']['servicios_publicos_nuevo']);

        if ($_POST['params'] != '') {
            $_SESSION['mod_documentos']['listado_documentos_servicios_publicos_nuevo']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosServiciosPublicos = $tblDcnDocumentoOrdenPago->getDocumentosServiciosPublicosPropietarioNuevo($params);
        } elseif ($tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
            $rsDocumentosServiciosPublicos = $tblDcnDocumentoOrdenPago->getDocumentosServiciosPublicosAdministradorNuevo($params);
        }

        // Obtengo el listado de dependientes
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        $listaPersonaUsuario = array();

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaPersonaUsuario[] = $item['usu_id'];
            }
        }

        $listaDocumentosServiciosPublicos = array();

        if (count($rsDocumentosServiciosPublicos['rs']) > 0) {
            foreach ($rsDocumentosServiciosPublicos['rs'] as $item) {
                $tool = '<a id="tool' . $item['op_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['op_id'] . '">';

                $dcu_id = $item['dcu_id'] . '-' . $item['op_id'];
                $tool .= '<li class="mdl-menu__item"><a class="LD_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/ver-documento/' . $dcu_id . '"><i class="material-icons">assignment</i> <span>Ver documento</span></a></li>';

                if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                    if ($item['fon_fot_id'] != 3) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                    if ($item['fon_fot_id'] != 3) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                            } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                    if ($item['fon_fot_id'] != 3) {
                        if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                        {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';

                    /*if ($tipoUsuario == ID_USUARIO_CONTADOR) {
                        if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkProgramarDocumentoNuevo" data-idordenpago="' . $item['op_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span>Programar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAnularDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">cancel</i> <span>Anular</span></a></li>';
                        }
                    }*/
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                        {
                            if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                            {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                        {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';

                    if ($item['loc_id'] == ID_LOCALIDAD_LIMA) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                            {
                                if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                {
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                            } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                            {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    } else // Otras localidades
                    {
                        if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightgreen-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO . '</p></div> ';
                }

                $tool .= '</ul>';

                if ($item['dcu_nota_dcu_id'] != '') {
                    $tplEstadoNota = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . 'SI' . '</p></div> ';
                } else {
                    $tplEstadoNota = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . 'NO' . '</p></div> ';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                $listaDocumentosServiciosPublicos[] = [
                    'tool'              => $tool,
                    'id_orden'          => $item['dcu_id'] . '-' . $item['op_id'],
                    'tipo_documento'    => $item['tdo_nombre'],
                    'tpl_estado_notas'  => $tplEstadoNota,
                    'estado'            => $estado,
                    'tpl_estado'        => $tplEstado,
                    'id_estado'         => $item['dcu_estado'],
                    'tpl_estado_anexos' => $tplEstadoAnexos,
                    'fondo_codigo'      => $item['fon_codigo'],
                    'emisor_ruc'        => $item['dcu_rte_numero'],
                    'emisor_nombre'     => ucwords(mb_strtolower($item['dcu_rte_nombre'])),
                    'suministro'        => $item['dcu_numero_suministro'],
                    'recibo'            => $item['dcu_numero_recibo'],
                    'p_facturacion'     => $item['dcu_periodo_facturacion'],
                    'f_emision'         => $item['dcu_fecha_emision'],
                    'f_vencimiento'     => $item['dcu_fecha_vencimiento'],
                    'importe'           => $item['tim_simbolo'] . ' ' . $item['dcu_importe'],
                    'empresa'           => $item['emp_abreviatura'],
                    'area'              => ucwords(mb_strtolower($item['ema_area'])),
                    'localidad'         => ucwords(mb_strtolower($item['loc_nombre'])),
                    'semana'            => $item['pdi_numero'],
                    'codigo_libro'      => $codigoLibro,
                    'correlativo'       => $correlativo,
                    'banco'             => $item['efi_abreviacion'],
                    'f_registro'        => $item['dcu_fecha_registro'],
                    'h_registro'        => $item['dcu_hora_registro'],
                    'tipo_pago'         => $item['dtp_nombre'],
                    'importeOrden'      => $item['tim_simbolo'] . ' ' . $item['op_importe'],
                ];
            }
        }

        $response = array('data' => $listaDocumentosServiciosPublicos, 'count' => $rsDocumentosServiciosPublicos['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function listadoDocumentosOtrosNuevos()
    {
        $callback = $_GET['callback'];

        unset($_SESSION['_listadoDocumentoNuevo']['otros_nuevo']);

        if ($_POST['params'] != '') {
            $_SESSION['mod_documentos']['listado_documentos_otros_nuevo']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosOtros = $tblDcnDocumentoOrdenPago->getDocumentosOtrosPropietarioNuevo($params);
        } elseif ($tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
            $rsDocumentosOtros = $tblDcnDocumentoOrdenPago->getDocumentosOtrosAdministradorNuevo($params);
        } elseif ($tipoUsuario == ID_USUARIO_ALMACENERO) {
            $rsDocumentosOtros = $tblDcnDocumentoOrdenPago->getDocumentosOtrosAlmaceneroNuevo($params);
        }

        // Obtengo el listado de dependientes
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        $listaPersonaUsuario = array();

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaPersonaUsuario[] = $item['usu_id'];
            }
        }

        $listaDocumentosOtros = array();

        if (count($rsDocumentosOtros['rs']) > 0) {
            foreach ($rsDocumentosOtros['rs'] as $item) {
                $tool = '<a id="tool' . $item['op_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['op_id'] . '">';

                $dcu_id = $item['dcu_id'] . '-' . $item['op_id'];
                $tool .= '<li class="mdl-menu__item"><a class="LD_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/ver-documento/' . $dcu_id . '"><i class="material-icons">assignment</i> <span>Ver documento</span></a></li>';

                if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                    if ($item['fon_fot_id'] != 3) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                            }
                        } elseif ($tipoUsuario == ID_USUARIO_ALMACENERO) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                    if ($item['fon_fot_id'] != 3) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) { // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                                if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                            } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';

                    if ($item['loc_id'] == ID_LOCALIDAD_LIMA) {
                        if ($tipoUsuario == ID_USUARIO_CONTADOR && ($item['fon_pfp_id'] == '' || $item['fon_pfp_id'] != 1)) // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
                        {
                            if ($item['tdo_id'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $item['tdo_id'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkVerificarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
                            }
                        }
                    } else // Otras localidades
                    {
                        if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                        {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_CONTADOR && ($item['fon_pfp_id'] == '' || $item['fon_pfp_id'] != 1)) // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
                    {
                        if ($item['tdo_id'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $item['tdo_id'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkVerificarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                        {
                            if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                            {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                        {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_CONTADOR && ($item['fon_pfp_id'] == '' || $item['fon_pfp_id'] != 1)) // SI EL DOCUMENTO VIENE DE UN FONDO QUE NO ES EN EFECTIVO
                    {
                        if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                        {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkCancelarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';

                    if ($item['loc_id'] == ID_LOCALIDAD_LIMA) {
                        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO) {
                            if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                            {
                                if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                {
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                            } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                            {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        }
                    } else // Otras localidades
                    {
                        if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarAdmDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarAdmDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_CONTADOR) {
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkVerificarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Verificar</span></a></li>';
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-violetl-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightgreen-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS . '</p></div> ';
                }

                $tool .= '</ul>';

                if ($item['dcu_anexos'] != 1) {
                    $tplEstadoAnexos = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . 'NO' . '</p></div> ';
                } else {
                    $tplEstadoAnexos = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . 'OK' . '</p></div> ';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                $listaDocumentosOtros[] =    [
                    'id_orden'             => $item['dcu_id'] . '-' . $item['op_id'],
                    'tool'                 => $tool,
                    'estado'             => $estado,
                    'tpl_estado'         => $tplEstado,
                    'id_estado'         => $item['dcu_estado'],
                    'tipo_documento'    => $item['tdo_nombre'],
                    'tpl_estado_anexos'    => $tplEstadoAnexos,
                    'fondo_codigo'         => $item['fon_codigo'],
                    'emisor_nombre'        => ucwords(mb_strtolower($item['dcu_rte_nombre'])),
                    'numero'             => $item['dcu_numero'],
                    'codigo_cda'        => $item['dcu_codigo_cda'],
                    'f_emision'         => $item['dcu_fecha_emision'],
                    'f_vencimiento'        => $item['dcu_fecha_vencimiento'],
                    'importe'             => $item['tim_simbolo'] . ' ' . $item['dcu_importe'],
                    'area'                 => ucwords(mb_strtolower($item['ema_area'])),
                    'localidad'         => ucwords(mb_strtolower($item['loc_nombre'])),
                    'semana'            => $item['pdi_numero'],
                    'banco'                => $item['efi_abreviacion'],
                    'codigo_libro'        => $codigoLibro,
                    'correlativo'        => $correlativo,
                    'f_registro'         => $item['dcu_fecha_registro'],
                    'h_registro'         => $item['dcu_hora_registro'],
                    'tipo_pago'            => $item['dtp_nombre'],
                    'importeOrden'      => $item['tim_simbolo'] . ' ' . $item['op_importe'],
                ];
            }
        }

        $response = array('data' => $listaDocumentosOtros, 'count' => $rsDocumentosOtros['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function listadoDocumentosNotasNuevos()
    {
        $callback = $_GET['callback'];

        unset($_SESSION['_listadoDocumentoNuevo']['notas_nuevo']);

        if ($_POST['params'] != '') {
            $_SESSION['mod_documentos']['listado_documentos_notas_nuevo']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosNotas = $tblDcnDocumentoOrdenPago->getDocumentosNotasPropietarioNuevo($params);
        } elseif (
            $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA ||
            $tipoUsuario == ID_USUARIO_ADMINISTRADOR
        ) {
            $rsDocumentosNotas = $tblDcnDocumentoOrdenPago->getDocumentosNotasAdministradorNuevo($params);
        }

        // Obtengo el listado de dependientes
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        $listaPersonaUsuario = array();

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaPersonaUsuario[] = $item['usu_id'];
            }
        }

        $listaDocumentosNotas = array();

        if (count($rsDocumentosNotas['rs']) > 0) {
            foreach ($rsDocumentosNotas['rs'] as $item) {
                $tool = '<a id="tool' . $item['op_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['op_id'] . '">';

                $dcu_id = $item['dcu_id'] . '-' . $item['op_id'];
                $tool .= '<li class="mdl-menu__item"><a class="LD_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="#documentos/ver-documento/' . $dcu_id . '"><i class="material-icons">assignment</i> <span>Ver documento</span></a></li>';

                if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                        {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                        {
                            if (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                            {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            }
                        } elseif (in_array($item['dcu_usu_id_propietario'], $listaPersonaUsuario)) // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                        {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkAprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkDesaprobarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['dcu_usu_id_propietario']) // SI ES EL USUARIO QUE REGISTRÓ EL DOCUMENTO
                        {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LD_linkIngresarDocumentoNuevo" data-iddocumento="' . $item['op_id'] . '"><i class="material-icons">check_circle</i> <span>Ingresar</span></a></li>';
                        }
                    }
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO_COMPLETO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO_COMPLETO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO_COMPLETO . '</p></div> ';
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO_PARCIAL) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO_PARCIAL;
                    $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO_PARCIAL . '</p></div> ';
                } 
                

                $tool .= '</ul>';

                if ($item['dcs_consulta_xml_code'] != '') {
                    if ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_EXISTE) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_EXISTE . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ACEPTADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ACEPTADO . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ANULADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ANULADO . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_AUTORIZADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-turquoise-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_AUTORIZADO . '</p></div> ';
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_AUTORIZADO) {
                        $tplEstadoSunat = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_AUTORIZADO . '</p></div> ';
                    }
                } else {
                    $tplEstadoSunat = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . 'NO APLICA' . '</p></div> ';
                }

                if ($item['dcu_anexos'] != 1) {
                    $tplEstadoAnexos = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . 'NO' . '</p></div> ';
                } else {
                    $tplEstadoAnexos = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . 'OK' . '</p></div> ';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                $listaDocumentosNotas[] =    [
                    'id_orden'             => $item['dcu_id'] . '-' . $item['op_id'],
                    'tool'                 => $tool,
                    'serie'             => $item['dcu_serie'],
                    'numero'             => $item['dcu_numero'],
                    'tipo_documento'    => $item['tdo_nombre'],
                    'localidad'         => ucwords(mb_strtolower($item['loc_nombre'])),
                    'empresa'             => $item['emp_abreviatura'],
                    'area'                 => ucwords(mb_strtolower($item['ema_area'])),
                    'f_emision'         => $item['dcu_fecha_emision'],
                    'ruc_dni'             => $item['dcu_rte_numero'],
                    'persona'             => ucwords(mb_strtolower($item['dcu_rte_nombre'])),
                    'importe'             => $item['tim_simbolo'] . ' ' . $item['dcu_importe'],
                    'aplicable'				=> ($item['dcu_importe_aplicable'] != '') ? $item['tim_simbolo']. ' '. $item['dcu_importe_aplicable']:'---',
                    'tipo_nota_credito' => $item['tipo_nota_credito'],
                    'tipo_nota_debito'    => $item['tipo_nota_debito'],
                    'estado'             => $estado,
                    'tpl_estado'         => $tplEstado,
                    'id_estado'         => $item['dcu_estado'],
                    'tpl_estado_sunat'     => $tplEstadoSunat,
                    'id_estado_sunat'     => $item['dcs_consulta_xml_code'],
                    'codigo_libro'        => $codigoLibro,
                    'correlativo'        => $correlativo,
                    'f_registro'         => $item['dcu_fecha_registro'],
                    'h_registro'         => $item['dcu_hora_registro'],
                    'factura'           => '-'
                    
                ];

                // $rsFactura = $tblDcnDocumento->getRowNuevo(['dcu_nota_dcu_id like ' => '%'.$item['dcu_id'].'%']);

                // if($rsFactura){

                //     $listaDocumentosNotas[0]['factura'] = $rsFactura['dcu_id'];

                // }
            }
        }

        $response = array('data' => $listaDocumentosNotas, 'count' => $rsDocumentosNotas['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function ingresarDocumento()
    {
        header('Content-Type: application/json');

        $idDocumento = $_POST['idDocumento'];

        if ($idDocumento != '') {
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_INGRESADO);
        }

        echo json_encode(['status' => 2]);
    }

    public function aprobarDocumento()
    {
        header('Content-Type: application/json');

        $idDocumento = $_POST['idDocumento'];

        if ($idDocumento != '') {
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_APROBADO);

            echo json_encode(['status' => 2]);
        }
    }
    
    public function aprobarDocumentoTest()
    {
        header('Content-Type: application/json');

        $idDocumento = $_POST['idDocumento'];
        
        echo json_encode(['status' => 2]);
        
    }
    

    public function desaprobarDocumento()
    {
        header('Content-Type: application/json');

        $idDocumento = $_POST['LD_idDocumento'];
        $motivo = $_POST['LD_motivo'];

        if ($idDocumento != '') {
            if ($motivo == '') {
                $error['LD_motivo'] = 'Ingrese un motivo.';
            }

            if (count($error) > 0) {
                echo json_encode(['status' => 1, 'error' => $error]);
                exit();
            }

            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO, $motivo);

            echo json_encode(['status' => 2]);
        }
    }

    public function aprobarAdmDocumento()
    {
        header('Content-Type: application/json');

        $idDocumento = $_POST['idDocumento'];

        if ($idDocumento != '') {
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM);

            echo json_encode(['status' => 2]);
        }
    }

    public function desaprobarAdmDocumento()
    {
        header('Content-Type: application/json');

        $idDocumento = $_POST['LD_idDocumento'];
        $motivo = $_POST['LD_motivo'];

        if ($idDocumento != '') {
            if ($motivo == '') {
                $error['LD_motivo'] = 'Ingrese un motivo.';
            }

            if (count($error) > 0) {
                echo json_encode(['status' => 1, 'error' => $error]);
                exit();
            }

            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM, $motivo);

            echo json_encode(['status' => 2]);
        }
    }

    public function verificarDocumento()
    {
        header('Content-Type: application/json');

        $idDocumento = $_POST['idDocumento'];

        if ($idDocumento != '') {
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

            $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

            $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_VERIFICADO);

            /*
                // Si es fondo (si la factura ha sido registrada desde el item de un fondo)
                if($rsDcnDocumento['dcu_fod_id'] != '')
                {
                    $tblPeriodo = new Main_Ds_Periodo();
                    $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
                    $tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
                    $tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();

                    $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getRow([ 'pdi_id' => $rsDcnDocumento['dcu_pdi_id'] ]);
                    $rsPeriodo = $tblPeriodo->getRow(['prd_id' => $rsPeriodoSemanaIso['pdi_prd_id']]);

                    // Registra programación
                    $rsPrpProgramacion = $tblPrpProgramacion->getsetProgramacionEmpresaPeriodoSemana($rsDcnDocumento['dcu_emp_id'], $rsPeriodo['prd_id'], $rsDcnDocumento['dcu_pdi_id']);

                    if($rsPrpProgramacion !== FALSE)
                    {
                        $fechaRegistro = new DateTime();

                        $datosDocumentoProgramacion = [	'pgd_prg_id'			=> $rsPrpProgramacion['prg_id'],
                                                        'pgd_dcu_id'			=> $idDocumento,
                                                        'pgd_prd_id'			=> $rsPeriodo['prd_id'],
                                                        'pgd_pdi_id'			=> $rsDcnDocumento['dcu_pdi_id'],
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
                                                        'pgd_monto_pago' 		=> $rsDcnDocumento['dcu_importe_neto'],
                                                        'pgd_fecha_registro'	=> $fechaRegistro->format('Y-m-d'),
                                                        'pgd_hora_registro' 	=> $fechaRegistro->format('H:i:s'),
                                                        'pgd_usu_id_creador' 	=> $_SESSION[FE_USER_SESSION]['usu_id'],
                                                        'pgd_prs_id_creador' 	=> $_SESSION[FE_USER_SESSION]['usu_prs_id']
                                                        ];

                        $idItemProgramacionDetalle = $tblPrpProgramacionDetalle->insert($datosDocumentoProgramacion);

                        if($idItemProgramacionDetalle !== FALSE)
                        {
                            $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_VERIFICADO);
                        }

                        echo json_encode(['status' => 2]);
                        exit();
                    }

                    echo json_encode(['status' => 1, 'error' => ['PD_iptGeneral' => 'Error general: no esta definido el documento a programar']]);
                    exit();
                }
                else
                {
                    $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_VERIFICADO);
                }
			*/
        }

        echo json_encode(['status' => 2]);
    }

    public function anularDocumento()
    {
        header('Content-Type: application/json');

        $idDocumento = $_POST['LD_idDocumento'];
        $motivo = $_POST['LD_motivo'];

        if ($idDocumento != '') {
            if ($motivo == '') {
                $error['LD_motivo'] = 'Ingrese un motivo.';
            }

            if (count($error) > 0) {
                echo json_encode(['status' => 1, 'error' => $error]);
                exit();
            }

            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_ANULADO, $motivo);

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

    public function programarDocumento()
    {
        header('Content-Type: application/json');

        $idDocumento = $_POST['idDocumento'];

        if ($this->validarDoblePosting($_POST['token'])) {
            if ($idDocumento != '') {
                $tblPeriodo = new Main_Ds_Periodo();
                $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
                $tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
                $tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();

                $rsPeriodo = $tblPeriodo->getPeriodoActual();
                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

                if ($rsDcnDocumento !== FALSE) {
                    // Registra programación
                    $rsPrpProgramacion = $tblPrpProgramacion->getsetProgramacionEmpresaPeriodoSemana($rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id'], $rsPeriodo['prd_id'], $rsDcnDocumento['dcu_pdi_id']);

                    if ($rsPrpProgramacion !== FALSE) {
                        $fechaRegistro = new DateTime();

                        $datosDocumentoProgramacion = [
                            'pgd_prg_id'            => $rsPrpProgramacion['prg_id'],
                            'pgd_dcu_id'            => $idDocumento,
                            'pgd_prd_id'            => $rsPeriodo['prd_id'],
                            'pgd_pdi_id'            => $rsDcnDocumento['dcu_pdi_id'],
                            'pgd_emp_id'            => $rsDcnDocumento['dcu_emp_id'],
                            'pgd_ema_id'            => $rsDcnDocumento['dcu_ema_id'],
                            'pgd_loc_id'            => $rsDcnDocumento['dcu_loc_id'],
                            //'pgd_rte_id'			=> $rsDcnDocumento['dcu_rte_id'],
                            //'pgd_rte_tdc_id'		=> $rsDcnDocumento['dcu_rte_tdc_id'],
                            'pgd_rte_numero'         => $rsDcnDocumento['dcu_rte_numero'],
                            'pgd_rte_nombre'         => $rsDcnDocumento['dcu_rte_nombre'],
                            'pgd_rte_direccion'     => $rsDcnDocumento['dcu_rte_direccion'],
                            'pgd_rte_estado'         => $rsDcnDocumento['dcu_rte_estado'],
                            'pgd_rte_condicion'     => $rsDcnDocumento['dcu_rte_condicion'],
                            'pgd_ptp_id'             => $rsDcnDocumento['dcu_dtp_id'],
                            'pgd_pfp_id'             => $rsDcnDocumento['dcu_dfp_id'],
                            'pgd_tim_id'             => $rsDcnDocumento['dcu_tim_id'],
                            'pgd_monto_pago'         => $rsDcnDocumento['dcu_importe_neto'],
                            'pgd_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                            'pgd_hora_registro'     => $fechaRegistro->format('H:i:s'),
                            'pgd_usu_id_creador'     => $_SESSION[FE_USER_SESSION]['usu_id'],
                            'pgd_prs_id_creador'     => $_SESSION[FE_USER_SESSION]['usu_prs_id']
                            //'pgd_anotacion'		=> $_POST['PD_iptAnotacion']
                        ];

                        // Registra programación detalle
                        $idItemProgramacionDetalle = $tblPrpProgramacionDetalle->insert($datosDocumentoProgramacion);

                        if ($idItemProgramacionDetalle !== FALSE) {
                            $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO);
                        }

                        echo json_encode(['status' => 2]);
                        exit();
                    }
                }
            } else {
                print_r("No está definido el documento a programar");
                exit();
            }
        } else {
            print_r("doble posting");
            exit();
        }
    }

    public function cancelarDocumento()
    {
        header('Content-Type: application/json');

        $idDocumento = $_POST['LD_idDocumento'];
        $motivo = $_POST['LD_motivo'];

        if ($idDocumento != '') {
            if ($motivo == '') {
                $error['LD_motivo'] = 'Ingrese un motivo.';
            }

            if (count($error) > 0) {
                echo json_encode(['status' => 1, 'error' => $error]);
                exit();
            }

            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_CANCELADO, $motivo);

            echo json_encode(['status' => 2]);
        }
    }

    public function eliminarDocumento()
    {
        if ($_POST['idDocumento'] != '') {
            global $scs;

            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

            $tblDcnDocumento->update(['dcu_eliminado' => 1], ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['idDocumento']]]);
            $tblDcnDocumentoSunat->update(['dcs_eliminado' => 1], ['conditions' => 'dcs_dcu_id = ?', 'bind' => [$_POST['idDocumento']]]);

            /* REGISTRAR SUCESO */
            $scs->registrarSuceso(PROC_DOCUMENTO, $_POST['idDocumento'], HITO_DOCUMENTO_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

            /* DOCUMENTO VIA FONDOS */
            $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['idDocumento']]);

            if ($rsDcnDocumento['dcu_fod_id'] != '') {
                $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
                $tblFondoRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();

                $tblDcnDocumento->update(['dcu_fod_id' => NULL], ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['idDocumento']]]);
                $tblFondoDetalle->update(['fod_estado' => FONDO_DETALLE_ESTADO_ID_APROBADO], ['conditions' => 'fod_id = ?', 'bind' => [$rsDcnDocumento['dcu_fod_id']]]);

                /* REGISTRAR SUCESO */
                $scs->registrarSuceso(PROC_FONDO_DETALLE, $rsDcnDocumento['dcu_fod_id'], HITO_FONDO_DETALLE_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], ['fod_estado' => FONDO_DETALLE_ESTADO_ID_APROBADO, 'mensaje' => 'Sustento eliminado. El item del fondo regresa a su estado anterior (APROBADO).']);

                /* SOLO PARA RENDICIONES */
                $rsFondoRendicionDetalle = $tblFondoRendicionDetalle->getRow(['frd_fod_id' => $rsDcnDocumento['dcu_fod_id']]);

                if ($rsFondoRendicionDetalle !== FALSE) {
                    $tblFondoRendicionDetalle->update(['frd_estado' => FONDO_RENDICION_DETALLE_ESTADO_ID_ENTREGADO], ['conditions' => 'frd_id = ?', 'bind' => [$rsFondoRendicionDetalle['frd_id']]]);

                    /* REGISTRAR SUCESO */
                    $scs->registrarSuceso(PROC_FONDO_RENDICION_DETALLE, $rsFondoRendicionDetalle['frd_id'], HITO_FONDO_RENDICION_DETALLE_ENTREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], ['frd_estado' => FONDO_RENDICION_DETALLE_ESTADO_ID_ENTREGADO, 'mensaje' => 'Sustento eliminado. El item de la rendicion regresa a su estado anterior (ENTREGADO).']);
                }
            }

            echo json_encode(['status' => 2]);
        }
    }

    public function completarDocumento()
    {
        header('Content-Type: application/json');

        $idDocumento = $_POST['idDocumento'];

        if ($idDocumento != '') {
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_PAGADO);

            echo json_encode(['status' => 2]);
        }
    }

    public function AplicarNota()
    {
        header('Content-Type: application/json');

        if ($_POST['AN_iptRespuesta'] == 1) // 1: Si es nota de débito o notas de crédito por descuento
        {
            if ($_POST['AN_iptIdDocumento'] != '' && $_POST['AN_iptIdDocumentoNota'] != '' && $_POST['AN_iptMonto'] != '') {
                $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
                $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();

                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['AN_iptIdDocumento']]);
                $rsDcnDocumentoNota = $tblDcnDocumento->getRow(['dcu_id' => $_POST['AN_iptIdDocumentoNota']]);

                if ($rsDcnDocumento['dcu_version'] == 2) {
                    $rsdato = (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                        ->where('dop.op_dcu_id = ' . $_POST['AN_iptIdDocumento'] . '')
                        ->where('dop.op_estado != 5')
                        ->where('dop.op_eliminado != 1')
                        ->fetchAll();
                }

                if (!is_numeric($_POST['AN_iptMonto']) || (float)$_POST['AN_iptMonto'] < 0.1) {
                    $error = 'El monto debe ser un valor decimal o numerico';
                }

                if ($rsDcnDocumentoNota['dcu_importe_aplicable'] < $_POST['AN_iptMonto']) {
                    $error = 'El monto ingresado no puede ser mayor al monto aplicable de la nota.';
                }

                if (count($error) > 0) {
                    echo json_encode(['status' => 1, 'error' => $error]);
                    exit();
                }

                if ($rsDcnDocumento['dcu_nota_dcu_id'] != '') {
                    $coincidencias = array('[', ']', '"');
                    $idNotas = str_replace($coincidencias, "", explode(',', $rsDcnDocumento['dcu_nota_dcu_id']));

                    if (!in_array($_POST['AN_iptIdDocumentoNota'], $idNotas)) {
                        $idNotas[] = strval($_POST['AN_iptIdDocumentoNota']);
                    }
                } else {
                    $idNotas[] = strval($_POST['AN_iptIdDocumentoNota']);
                }

                if ($rsDcnDocumentoNota['dcu_tdo_id'] == ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA || $rsDcnDocumentoNota['dcu_tdo_id'] == ID_TIPO_DOC_NOTA_CREDITO_MANUAL) {
                    $datosDcnDocumento =    [
                        'dcu_nota_dcu_id'        => json_encode($idNotas),
                        'dcu_importe'            => $rsDcnDocumento['dcu_importe'] - $_POST['AN_iptMonto'],
                        'dcu_importe_neto'        => $rsDcnDocumento['dcu_importe'] - $_POST['AN_iptMonto'],
                        'dcu_importe_aplicable' => $rsDcnDocumento['dcu_importe'] - $_POST['AN_iptMonto']
                    ];

                    $datosDcnDocumentoNota =    [
                        'dcu_importe_aplicable'    => $rsDcnDocumentoNota['dcu_importe'] - $_POST['AN_iptMonto'],
                        'dcu_importe_aplicado' => $_POST['AN_iptMonto']
                    ];

                    if ($rsDcnDocumento['dcu_version'] == 2) {
                        $datosDcnOrdenPago =    [
                            'op_importe_total'    => $rsDcnDocumento['dcu_importe'] - $_POST['AN_iptMonto'],
                            'op_importe'        => $rsDcnDocumento['dcu_importe'] - $_POST['AN_iptMonto'],
                        ];

                        if (count($rsdato) == 1) {
                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $datosDcnOrdenPago, 'op_dcu_id', $_POST['AN_iptIdDocumento']);
                            $tblDcnDocumento->update($datosDcnDocumento, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['AN_iptIdDocumento']]]);
                            $tblDcnDocumento->update($datosDcnDocumentoNota, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['AN_iptIdDocumentoNota']]]);
                        }
                    } else {
                        $tblDcnDocumento->update($datosDcnDocumento, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['AN_iptIdDocumento']]]);
                        $tblDcnDocumento->update($datosDcnDocumentoNota, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['AN_iptIdDocumentoNota']]]);
                    }

                    if ($datosDcnDocumento['dcu_importe'] == 0.00) {
                        $motivo = 'ANULACION POR NOTA DE CREDITO(IMPORTE AFECTADO ES 0).';

                        if ($rsDcnDocumento['dcu_version'] == 2) {
                            if (count($rsdato) == 1) {
                                $tblOrden->actualizarEstadoNuevo($rsdato[0]->op_id, DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO, $motivo);
                                $tblDcnDocumento->actualizarEstado($_POST['AN_iptIdDocumento'], DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO, $motivo);
                            }
                        } else {
                            $tblDcnDocumento->actualizarEstado($_POST['AN_iptIdDocumento'], DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO, $motivo);
                        }
                    }
					
					if ($rsDcnDocumento['dcu_version'] == 2) {
						if ($datosDcnDocumentoNota['dcu_importe_aplicable'] == 0.00) {
                        	$tblDcnDocumento->actualizarEstado($_POST['AN_iptIdDocumentoNota'], DCN_DOCUMENTO_ESTADO_ID_APLICADO_COMPLETO);
                        	R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, [ 'op_estado'    => DCN_DOCUMENTO_ESTADO_ID_APLICADO_COMPLETO], 'op_dcu_id', $_POST['AN_iptIdDocumentoNota']);
                    	}else{
                    		$tblDcnDocumento->actualizarEstado($_POST['AN_iptIdDocumentoNota'], DCN_DOCUMENTO_ESTADO_ID_APLICADO_PARCIAL);
                    		R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, [ 'op_estado'    => DCN_DOCUMENTO_ESTADO_ID_APLICADO_PARCIAL], 'op_dcu_id', $_POST['AN_iptIdDocumentoNota']);
                    	}
					}else{
						if ($datosDcnDocumentoNota['dcu_importe_aplicable'] == 0.00) {
                        	$tblDcnDocumento->actualizarEstado($_POST['AN_iptIdDocumentoNota'], DCN_DOCUMENTO_ESTADO_ID_APLICADO_COMPLETO);
                    	}else{
                    		$tblDcnDocumento->actualizarEstado($_POST['AN_iptIdDocumentoNota'], DCN_DOCUMENTO_ESTADO_ID_APLICADO_PARCIAL);
                    	}
					}
					
					
					if($rsDcnDocumento['dcu_fod_id'] != ''){
						$tblFondoDetalle = new Fondos_Ds_FondoDetalle();
						
						$rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $rsDcnDocumento['dcu_fod_id']]);
						
						if($rsFondoDetalle){
							
							$fondo = [
								'fod_monto_estimado' => $datosDcnDocumento['dcu_importe'],
								'fod_monto_real' => $datosDcnDocumento['dcu_importe_neto']
								];
								
							if ($datosDcnDocumento['dcu_importe'] == 0.00) {
								$fondo['fod_eliminado'] = '1';
							}
							
							$tblFondoDetalle->update($fondo, ['conditions' => 'fod_id = ?', 'bind' => $rsFondoDetalle['fod_id']]);
						}
					}
                    

                    echo json_encode(['status' => 2]);
                    exit();
                } elseif ($rsDcnDocumentoNota['dcu_tdo_id'] == ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA || $rsDcnDocumentoNota['dcu_tdo_id'] == ID_TIPO_DOC_NOTA_DEBITO_MANUAL) {
                    $datosDcnDocumento =    [
                        'dcu_nota_dcu_id'        => json_encode($idNotas),
                        'dcu_importe'            => $rsDcnDocumento['dcu_importe'] + $_POST['AN_iptMonto'],
                        'dcu_importe_neto'        => $rsDcnDocumento['dcu_importe'] + $_POST['AN_iptMonto'],
                        'dcu_importe_aplicable'    => $rsDcnDocumento['dcu_importe'] + $_POST['AN_iptMonto']
                    ];

                    $datosDcnDocumentoNota =    [
                        'dcu_importe_aplicable'    => $rsDcnDocumentoNota['dcu_importe'] - $_POST['AN_iptMonto'],
                        'dcu_importe_aplicado' => $_POST['AN_iptMonto']
                    ];

                    if ($rsDcnDocumento['dcu_version'] == 2) {
                        $datosDcnOrdenPago =    [
                            'op_importe_total'    => $rsDcnDocumento['dcu_importe'] + $_POST['AN_iptMonto'],
                            'op_importe'        => $rsDcnDocumento['dcu_importe'] + $_POST['AN_iptMonto'],
                        ];

                        if (count($rsdato) == 1) {
                            R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $datosDcnOrdenPago, 'op_dcu_id', $_POST['AN_iptIdDocumento']);
                            $tblDcnDocumento->update($datosDcnDocumento, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['AN_iptIdDocumento']]]);
                            $tblDcnDocumento->update($datosDcnDocumentoNota, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['AN_iptIdDocumentoNota']]]);
                        }
                    } else {
                        $tblDcnDocumento->update($datosDcnDocumento, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['AN_iptIdDocumento']]]);
                        $tblDcnDocumento->update($datosDcnDocumentoNota, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['AN_iptIdDocumentoNota']]]);
                    }
                    
                    if ($rsDcnDocumento['dcu_version'] == 2) {
						if ($datosDcnDocumentoNota['dcu_importe_aplicable'] == 0.00) {
                        	$tblDcnDocumento->actualizarEstado($_POST['AN_iptIdDocumentoNota'], DCN_DOCUMENTO_ESTADO_ID_APLICADO_COMPLETO);
                        	R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, [ 'op_estado'    => DCN_DOCUMENTO_ESTADO_ID_APLICADO_COMPLETO], 'op_dcu_id', $_POST['AN_iptIdDocumentoNota']);
                    	}else{
                    		$tblDcnDocumento->actualizarEstado($_POST['AN_iptIdDocumentoNota'], DCN_DOCUMENTO_ESTADO_ID_APLICADO_PARCIAL);
                    		R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, [ 'op_estado'    => DCN_DOCUMENTO_ESTADO_ID_APLICADO_PARCIAL], 'op_dcu_id', $_POST['AN_iptIdDocumentoNota']);
                    	}
					}else{
						if ($datosDcnDocumentoNota['dcu_importe_aplicable'] == 0.00) {
                        	$tblDcnDocumento->actualizarEstado($_POST['AN_iptIdDocumentoNota'], DCN_DOCUMENTO_ESTADO_ID_APLICADO_COMPLETO);
                    	}else{
                    		$tblDcnDocumento->actualizarEstado($_POST['AN_iptIdDocumentoNota'], DCN_DOCUMENTO_ESTADO_ID_APLICADO_PARCIAL);
                    	}
					}
					
					
					if($rsDcnDocumento['dcu_fod_id'] != ''){
						$tblFondoDetalle = new Fondos_Ds_FondoDetalle();
						
						$rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $rsDcnDocumento['dcu_fod_id']]);
						
						if($rsFondoDetalle){
							
							$fondo = [
								'fod_monto_estimado' => $datosDcnDocumento['dcu_importe'],
								'fod_monto_real' => $datosDcnDocumento['dcu_importe_neto']
								];
							
							$tblFondoDetalle->update($fondo, ['conditions' => 'fod_id = ?', 'bind' => $rsFondoDetalle['fod_id']]);
						}
					}
					
                    echo json_encode(['status' => 2]);
                    exit();
                } else {
                    echo json_encode(['status' => 1, 'error' => 'Error de tipo']);
                    exit();
                }
            } else {
                echo json_encode(['status' => 1, 'error' => 'Faltan datos.']);
                exit();
            }
        }
        /*elseif($_POST['AN_iptRespuesta'] == 2) // Si son notas de crédito por anulación
		{
			if($_POST['AN_iptIdDocumento'] != '' && $_POST['AN_iptIdDocumentoNota'] != '')
			{
				$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

				$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['AN_iptIdDocumento']]);
				$rsDcnDocumentoNota = $tblDcnDocumento->getRow(['dcu_id' => $_POST['AN_iptIdDocumentoNota']]);

				if($rsDcnDocumento['dcu_nota_dcu_id'] != '')
				{
					$coincidencias = array('[', ']', '"');
					$idNotas = str_replace($coincidencias, "", explode(',', $rsDcnDocumento['dcu_nota_dcu_id']));

					if (!in_array($_POST['AN_iptIdDocumentoNota'], $idNotas))
					{
					    $idNotas[] = strval($_POST['AN_iptIdDocumentoNota']);
					}
				}
				else
				{
					$idNotas[] = strval($_POST['AN_iptIdDocumentoNota']);
				}

				$motivo = 'ANULACION POR NOTA DE CREDITO.';

				$tblDcnDocumento->update(['dcu_nota_dcu_id' => json_encode($idNotas)], ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['AN_iptIdDocumento']]]);
				$tblDcnDocumento->actualizarEstado($_POST['AN_iptIdDocumento'], DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO, $motivo);
				$tblDcnDocumento->actualizarEstado($_POST['AN_iptIdDocumentoNota'], DCN_DOCUMENTO_ESTADO_ID_APLICADO);

				echo json_encode(['status' => 2]);
				exit();
			}
			else
			{
				echo json_encode(['status' => 1, 'error' => 'Faltan datos.']);
				exit();
			}
		}*/ elseif ($_POST['AN_iptRespuesta'] == 3) // Si es nota de crédito por correción en descripción
        {
            if ($_POST['AN_iptIdDocumento'] != '' && $_POST['AN_iptIdDocumentoNota'] != '') {
                $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['AN_iptIdDocumento']]);
                $rsDcnDocumentoNota = $tblDcnDocumento->getRow(['dcu_id' => $_POST['AN_iptIdDocumentoNota']]);

                if ($rsDcnDocumento['dcu_nota_dcu_id'] != '') {
                    $coincidencias = array('[', ']', '"');
                    $idNotas = str_replace($coincidencias, "", explode(',', $rsDcnDocumento['dcu_nota_dcu_id']));

                    if (!in_array($_POST['AN_iptIdDocumentoNota'], $idNotas)) {
                        $idNotas[] = strval($_POST['AN_iptIdDocumentoNota']);
                    }
                } else {
                    $idNotas[] = strval($_POST['AN_iptIdDocumentoNota']);
                }

                $tblDcnDocumento->update(['dcu_nota_dcu_id' => json_encode($idNotas)], ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['AN_iptIdDocumento']]]);
                $tblDcnDocumento->actualizarEstado($_POST['AN_iptIdDocumentoNota'], DCN_DOCUMENTO_ESTADO_ID_APLICADO);

                echo json_encode(['status' => 2]);
                exit();
            } else {
                echo json_encode(['status' => 1, 'error' => 'Faltan datos.']);
                exit();
            }
        } elseif ($_POST['AN_iptRespuesta'] == 13) {
            if ($_POST['AN_iptIdDocumento'] != '' && $_POST['AN_iptIdDocumentoNota'] != '') {
                $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['AN_iptIdDocumento']]);
                $rsDcnDocumentoNota = $tblDcnDocumento->getRow(['dcu_id' => $_POST['AN_iptIdDocumentoNota']]);

                if ($rsDcnDocumento['dcu_nota_dcu_id'] != '') {
                    $coincidencias = array('[', ']', '"');
                    $idNotas = str_replace($coincidencias, "", explode(',', $rsDcnDocumento['dcu_nota_dcu_id']));

                    if (!in_array($_POST['AN_iptIdDocumentoNota'], $idNotas)) {
                        $idNotas[] = strval($_POST['AN_iptIdDocumentoNota']);
                    }
                } else {
                    $idNotas[] = strval($_POST['AN_iptIdDocumentoNota']);
                }

                $tblDcnDocumento->update(['dcu_nota_dcu_id' => json_encode($idNotas)], ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['AN_iptIdDocumento']]]);
                $tblDcnDocumento->actualizarEstado($_POST['AN_iptIdDocumentoNota'], DCN_DOCUMENTO_ESTADO_ID_APLICADO);

                echo json_encode(['status' => 2]);
                exit();
            } else {
                echo json_encode(['status' => 1, 'error' => 'Faltan datos.']);
                exit();
            }
        } else {
            echo json_encode(['status' => 1, 'error' => 'Error general.']);
            exit();
        }
    }

    public function QuitarNota()
    {
        header('Content-Type: application/json');

        if ($_POST['QN_iptRespuesta'] == 1) // Si es nota de débito o notas de crédito por descuento.
        {
            if ($_POST['QN_iptIdDocumento'] != '' && $_POST['QN_iptIdDocumentoNota'] != '') {
                $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['QN_iptIdDocumento']]);
                $rsDcnDocumentoNota = $tblDcnDocumento->getRow(['dcu_id' => $_POST['QN_iptIdDocumentoNota']]);

                if ($rsDcnDocumento['dcu_nota_dcu_id'] != '') {
                    $coincidencias = array('[', ']', '"');
                    $idNotas = str_replace($coincidencias, "", explode(',', $rsDcnDocumento['dcu_nota_dcu_id']));

                    foreach ($idNotas as $idNota) {
                        if ($_POST['QN_iptIdDocumentoNota'] != $idNota) {
                            $idNotasNew[] = $idNota;
                        }
                    }
                } else {
                    echo json_encode(['status' => 1, 'error' => 'No hay nota para quitar.']);
                    exit();
                }

                if ($rsDcnDocumentoNota['dcu_tdo_id'] == ID_TIPO_DOC_NOTA_CREDITO_ELECTRONICA || $rsDcnDocumentoNota['dcu_tdo_id'] == ID_TIPO_DOC_NOTA_CREDITO_MANUAL) {
                    if (empty($idNotasNew)) {
                        $datosDcnDocumento =    [
                            'dcu_nota_dcu_id'        => NULL,
                            'dcu_importe'            => $rsDcnDocumento['dcu_importe'] + $rsDcnDocumentoNota['dcu_importe_aplicado'],
                            'dcu_importe_neto'        => $rsDcnDocumento['dcu_importe'] + $rsDcnDocumentoNota['dcu_importe_aplicado'],
                            'dcu_importe_aplicable'    => $rsDcnDocumento['dcu_importe'] + $rsDcnDocumentoNota['dcu_importe_aplicado']
                        ];
                    } else {
                        $datosDcnDocumento =    [
                            'dcu_nota_dcu_id'        => json_encode($idNotasNew),
                            'dcu_importe'            => $rsDcnDocumento['dcu_importe'] + $rsDcnDocumentoNota['dcu_importe_aplicado'],
                            'dcu_importe_neto'        => $rsDcnDocumento['dcu_importe'] + $rsDcnDocumentoNota['dcu_importe_aplicado'],
                            'dcu_importe_aplicable'    => $rsDcnDocumento['dcu_importe'] + $rsDcnDocumentoNota['dcu_importe_aplicado']
                        ];
                    }

                    if ($rsDcnDocumento['dcu_version'] == 2) {
                        $datosDcnOrdenPago =    [
                            'op_importe_total'    => $rsDcnDocumento['dcu_importe'] + $rsDcnDocumentoNota['dcu_importe_aplicado'],
                            'op_importe'        => $rsDcnDocumento['dcu_importe'] + $rsDcnDocumentoNota['dcu_importe_aplicado'],
                        ];
                    }

                    $datosDcnDocumentoNota =    [
                        'dcu_importe_aplicable'    => $rsDcnDocumentoNota['dcu_importe_aplicable'] + $rsDcnDocumentoNota['dcu_importe_aplicado'],
                        'dcu_importe_aplicado'    => NULL
                    ];

                    if ($rsDcnDocumento['dcu_version'] == 2) {
                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $datosDcnOrdenPago, 'op_dcu_id', $_POST['QN_iptIdDocumento']);
                        $tblDcnDocumento->update($datosDcnDocumento, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['QN_iptIdDocumento']]]);
                        $tblDcnDocumento->update($datosDcnDocumentoNota, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['QN_iptIdDocumentoNota']]]);
                    } else {
                        $tblDcnDocumento->update($datosDcnDocumento, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['QN_iptIdDocumento']]]);
                        $tblDcnDocumento->update($datosDcnDocumentoNota, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['QN_iptIdDocumentoNota']]]);
                    }

                    if ($rsDcnDocumentoNota['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO) {
                        $tblDcnDocumento->actualizarEstado($_POST['QN_iptIdDocumentoNota'], DCN_DOCUMENTO_ESTADO_ID_APROBADO, 'SE QUITO LA NOTA NOTA DE CREDITO/DEBITO');
                    }

                    echo json_encode(['status' => 2]);
                    exit();
                } elseif ($rsDcnDocumentoNota['dcu_tdo_id'] == ID_TIPO_DOC_NOTA_DEBITO_ELECTRONICA || $rsDcnDocumentoNota['dcu_tdo_id'] == ID_TIPO_DOC_NOTA_DEBITO_MANUAL) {
                    if (empty($idNotasNew)) {
                        $datosDcnDocumento =    [
                            'dcu_nota_dcu_id'        => NULL,
                            'dcu_importe'            => $rsDcnDocumento['dcu_importe'] - $rsDcnDocumentoNota['dcu_importe_aplicado'],
                            'dcu_importe_neto'        => $rsDcnDocumento['dcu_importe'] - $rsDcnDocumentoNota['dcu_importe_aplicado'],
                            'dcu_importe_aplicable'    => $rsDcnDocumento['dcu_importe'] - $rsDcnDocumentoNota['dcu_importe_aplicado']
                        ];
                    } else {
                        $datosDcnDocumento =    [
                            'dcu_nota_dcu_id'        => json_encode($idNotasNew),
                            'dcu_importe'            => $rsDcnDocumento['dcu_importe'] - $rsDcnDocumentoNota['dcu_importe_aplicado'],
                            'dcu_importe_neto'        => $rsDcnDocumento['dcu_importe'] - $rsDcnDocumentoNota['dcu_importe_aplicado'],
                            'dcu_importe_aplicable'    => $rsDcnDocumento['dcu_importe'] - $rsDcnDocumentoNota['dcu_importe_aplicado']
                        ];
                    }

                    if ($rsDcnDocumento['dcu_version'] == 2) {
                        $datosDcnOrdenPago =    [
                            'op_importe_total'    => $rsDcnDocumento['dcu_importe'] - $rsDcnDocumentoNota['dcu_importe_aplicado'],
                            'op_importe'        => $rsDcnDocumento['dcu_importe'] - $rsDcnDocumentoNota['dcu_importe_aplicado'],
                        ];
                    }

                    $datosDcnDocumentoNota =    [
                        'dcu_importe_aplicable'    => $rsDcnDocumentoNota['dcu_importe_aplicable'] + $rsDcnDocumentoNota['dcu_importe_aplicado'],
                        'dcu_importe_aplicado'    => NULL
                    ];

                    if ($rsDcnDocumento['dcu_version'] == 2) {
                        R::update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $datosDcnOrdenPago, 'op_dcu_id', $_POST['QN_iptIdDocumento']);
                        $tblDcnDocumento->update($datosDcnDocumento, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['QN_iptIdDocumento']]]);
                        $tblDcnDocumento->update($datosDcnDocumentoNota, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['QN_iptIdDocumentoNota']]]);
                    } else {
                        $tblDcnDocumento->update($datosDcnDocumento, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['QN_iptIdDocumento']]]);
                        $tblDcnDocumento->update($datosDcnDocumentoNota, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['QN_iptIdDocumentoNota']]]);
                    }

                    if ($rsDcnDocumentoNota['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO) {
                        $tblDcnDocumento->actualizarEstado($_POST['QN_iptIdDocumentoNota'], DCN_DOCUMENTO_ESTADO_ID_APROBADO, 'SE QUITO LA NOTA NOTA DE CREDITO/DEBITO');
                    }

                    echo json_encode(['status' => 2]);
                    exit();
                } else {
                    echo json_encode(['status' => 1, 'error' => 'Error de tipo']);
                    exit();
                }
            } else {
                echo json_encode(['status' => 1, 'error' => 'Faltan datos.']);
                exit();
            }
        } elseif ($_POST['QN_iptRespuesta'] == 13) {
            if ($_POST['QN_iptIdDocumento'] != '' && $_POST['QN_iptIdDocumentoNota'] != '') {
                $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['QN_iptIdDocumento']]);
                $rsDcnDocumentoNota = $tblDcnDocumento->getRow(['dcu_id' => $_POST['QN_iptIdDocumentoNota']]);

                if ($rsDcnDocumento['dcu_nota_dcu_id'] != '') {
                    $coincidencias = array('[', ']', '"');
                    $idNotas = str_replace($coincidencias, "", explode(',', $rsDcnDocumento['dcu_nota_dcu_id']));

                    foreach ($idNotas as $idNota) {
                        if ($_POST['QN_iptIdDocumentoNota'] != $idNota) {
                            $idNotasNew[] = $idNota;
                        }
                    }
                } else {
                    echo json_encode(['status' => 1, 'error' => 'No hay nota para quitar.']);
                    exit();
                }

                if (empty($idNotasNew)) {
                    $datosDcnDocumento = [
                        'dcu_nota_dcu_id'   => NULL,
                    ];
                } else {
                    $datosDcnDocumento = [
                        'dcu_nota_dcu_id'   => json_encode($idNotasNew),
                    ];
                }

                $tblDcnDocumento->update($datosDcnDocumento, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['QN_iptIdDocumento']]]);
                $tblDcnDocumento->actualizarEstado($_POST['QN_iptIdDocumentoNota'], DCN_DOCUMENTO_ESTADO_ID_APROBADO, 'SE QUITO LA NOTA NOTA DE CREDITO/DEBITO');

                echo json_encode(['status' => 2]);
                exit();
            }
        } else {
            echo json_encode(['status' => 1, 'error' => 'Error general.']);
            exit();
        }
    }

    public function jsonEmpresas()
    {
        header('Content-Type: application/json');

        $tblEmpresa = new Personas_Ds_PersonaEmpresa();

        $rsEmpresas = $tblEmpresa->getEmpresasEntornoTrabajoPersona();

        $jsonEmpresas = [];

        if (count($rsEmpresas) > 0) {
            foreach ($rsEmpresas as $empresa) {
                $jsonEmpresas[] = ['id' => $empresa['emp_id'], 'name' => $empresa['emp_nombre']];
            }
        }

        echo json_encode($jsonEmpresas);
    }

    public function jsonEstados()
    {
        header('Content-Type: application/json');

        $jsonEstado[] = ['id' => '0', 'name' => 'Registrado'];
        $jsonEstado[] = ['id' => '1', 'name' => 'Ingresado'];
        $jsonEstado[] = ['id' => '2', 'name' => 'Aprobado'];
        $jsonEstado[] = ['id' => '3', 'name' => 'Desaprobado'];
        $jsonEstado[] = ['id' => '4', 'name' => 'Verificado'];
        $jsonEstado[] = ['id' => '5', 'name' => 'Anulado'];
        $jsonEstado[] = ['id' => '6', 'name' => 'Programado'];
        $jsonEstado[] = ['id' => '7', 'name' => 'Cancelado'];
        $jsonEstado[] = ['id' => '8', 'name' => 'Ejecutado'];
        $jsonEstado[] = ['id' => '9', 'name' => 'Pagado'];
        $jsonEstado[] = ['id' => '12', 'name' => 'Aprobado-Adm'];

        echo json_encode($jsonEstado);
    }

    public function jsonPagos()
    {
        header('Content-Type: application/json');

        $jsonEstado[] = ['id' => 'Contado', 'name' => 'Contado'];
        $jsonEstado[] = ['id' => 'Crédito', 'name' => 'Crédito'];

        echo json_encode($jsonEstado);
    }

    public function jsonContiene()
    {
        header('Content-Type: application/json');

        $jsonEstado[] = ['id' => '1', 'name' => 'Ninguno'];
        $jsonEstado[] = ['id' => '2', 'name' => 'Letra'];
        $jsonEstado[] = ['id' => '3', 'name' => 'Factura negociable'];

        echo json_encode($jsonEstado);
    }

    public function jsonBancos()
    {
        header('Content-Type: application/json');

        $jsonBanco[] = ['id' => '0', 'name' => 'No asignado'];
        $jsonBanco[] = ['id' => '2', 'name' => 'BCP'];
        $jsonBanco[] = ['id' => '5', 'name' => 'BBVA Continental'];
        $jsonBanco[] = ['id' => '6', 'name' => 'Citibank Perú'];
        $jsonBanco[] = ['id' => '7', 'name' => 'Interbank'];
        $jsonBanco[] = ['id' => '9', 'name' => 'Scotiabank Perú'];

        echo json_encode($jsonBanco);
    }

    public function jsonTiposDocumento()
    {
        header('Content-Type: application/json');

        $jsonBanco[] = ['id' => '1', 'name' => 'Factura electronica'];
        $jsonBanco[] = ['id' => '2', 'name' => 'Factura manual'];
        $jsonBanco[] = ['id' => '3', 'name' => 'Factura por regularizar'];
        $jsonBanco[] = ['id' => '4', 'name' => 'Planilla de movilidad'];
        $jsonBanco[] = ['id' => '5', 'name' => 'Recibo de internet'];
        $jsonBanco[] = ['id' => '6', 'name' => 'Recibo de luz'];
        $jsonBanco[] = ['id' => '7', 'name' => 'Recibo de agua'];
        $jsonBanco[] = ['id' => '8', 'name' => 'Recibo de gas'];
        $jsonBanco[] = ['id' => '9', 'name' => 'Recibo de telefonía'];
        //$jsonBanco[] = ['id' => '10', 'name' => 'Factura por regularizar'];
        $jsonBanco[] = ['id' => '11', 'name' => 'Recibo por honorario electrónico'];
        $jsonBanco[] = ['id' => '12', 'name' => 'Recibo por honorario manual'];
        $jsonBanco[] = ['id' => '13', 'name' => 'Factura no domiciliada'];
        $jsonBanco[] = ['id' => '14', 'name' => 'Otros'];
        $jsonBanco[] = ['id' => '19', 'name' => 'Planillas'];
        $jsonBanco[] = ['id' => '20', 'name' => 'Tributos'];
        $jsonBanco[] = ['id' => '21', 'name' => 'Comprobante de pago bancario'];

        echo json_encode($jsonBanco);
    }

    public function verDeFondos()
    {
        header('Content-Type: application/json');
        $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] = json_decode($_POST['deFondos']);

        $config['documentos'] = $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos'];
        $config['documentos'] = $config['documentos'] ? 1 : 0;

        $config['fondos'] = $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'];
        $config['fondos'] = $config['fondos'] ? 1 : 0;

        $config = json_encode($config);

        $updateUsuario = (new R())->update(TBL_USUARIO, ['usu_config_list_documentos' => $config], 'usu_id', $_SESSION[FE_USER_SESSION]['usu_id']);

        echo json_encode($_POST['deFondos']);
    }

    public function verDeDocumentos()
    {
        header('Content-Type: application/json');
        $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos'] = json_decode($_POST['deDocumentos']);

        $config['documentos'] = $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos'];
        $config['documentos'] = $config['documentos'] ? 1 : 0;

        $config['fondos'] = $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'];
        $config['fondos'] = $config['fondos'] ? 1 : 0;

        $config = json_encode($config);

        $updateUsuario = (new R())->update(TBL_USUARIO, ['usu_config_list_documentos' => $config], 'usu_id', $_SESSION[FE_USER_SESSION]['usu_id']);

        echo json_encode($_POST['deDocumentos']);
    }

    public function getDocumentoXml()
    {
        $idDocumento = $_POST['idDocumento'];

        $tblDcnDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

        $rsDocumentoSunat = $tblDcnDocumentoSunat->getRow(['dcs_dcu_id' => $idDocumento]);

        if ($rsDocumentoSunat !== FALSE) {
            if (file_exists(constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumentoSunat['dcs_emp_id']) . '/' . 'dcn_' . $rsDocumentoSunat['dcs_dcu_id'] . '_' . $rsDocumentoSunat['dcs_nombre_archivo_xml'])) {
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . $rsDocumentoSunat['dcs_nombre_archivo_xml'] . '"');
                header('Content-Transfer-Encoding: binary');
                header('Cache-Control: must-revalidate');
                header('Content-Length: ' . filesize(constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumentoSunat['dcs_emp_id']) . '/' . 'dcn_' . $rsDocumentoSunat['dcs_dcu_id'] . '_' . $rsDocumentoSunat['dcs_nombre_archivo_xml']));

                try {
                    $page = file_get_contents(constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumentoSunat['dcs_emp_id']) . '/' . 'dcn_' . $rsDocumentoSunat['dcs_dcu_id'] . '_' . $rsDocumentoSunat['dcs_nombre_archivo_xml']);
                    echo $page;
                    header('Set-Cookie: fileDownload=true; path=/');
                } catch (Exception $e) {
                    header('Set-Cookie: fileDownload=false; path=/');
                }
                exit();
            } else {
                echo 'fallo';
            }
        }
    }

    public function agregarCuota()
    {
        $tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();

        if ($_POST['AC_iptIdDocumento'] == '') {
            $error['AC_iptIdDocumento'] = 'Documento no definido.';
        }

        if (!isset($_POST['AC_iptTipoFraccionamiento'])) {
            $error['error_tipo_fraccionamiento'] = 'Seleccione un tipo de fraccionamiento.';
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

        if ($rsFondo['fon_estado'] == FONDO_ESTADO_ID_REGISTRADA) {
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

    public function calculosPorcentajeCuota()
    {
        header('Content-Type: application/json');

        $status = 1;

        if ($_POST['AC_iptMontoAplicable'] != '' && $_POST['AC_iptPorcentaje'] != '') {
            $montoPorcentaje = bmgToDecimal($_POST['AC_iptMontoAplicable'] * ($_POST['AC_iptPorcentaje'] / 100), 2);

            $data = ['monto_cuota' => $montoPorcentaje];

            $status = 2;
        }

        $response = array('status' => $status, 'data' => $data);

        echo json_encode($response);
        exit();
    }

    public function descargarExcelDocumentosFinancieros()
    {
        $params = $_SESSION['mod_documentos']['listado_documentos_financieros']['filters'];

        if ($params != '') {
            $params = json_decode($params);
        }

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $tblUsuario = new Usuarios_Ds_Usuario();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA) {
            $rsDocumentosFinancieros = $tblDcnDocumento->getDocumentosFinancierosRecepcionista($params, true);
        } elseif ($tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosFinancieros = $tblDcnDocumento->getDocumentosFinancierosPropietario($params, true);
        } elseif (
            $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA ||
            $tipoUsuario == ID_USUARIO_ADMINISTRADOR
        ) {
            $rsDocumentosFinancieros = $tblDcnDocumento->getDocumentosFinancierosAdministrador($params, true);
        } elseif ($tipoUsuario == ID_USUARIO_ALMACENERO) {
            $rsDocumentosFinancieros = $tblDcnDocumento->getDocumentosFinancierosAlmacenero($params, true);
        }

        $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
        $xlsTitle = 'Listado de documentos financieros.';
        $xlsCategory = 'Listado de documentos financieros.';

        // Crear nuevo objeto de PHPExcel
        $objPHPExcel = new PHPExcel();

        // Establecer propiedades del documento
        $objPHPExcel->getProperties()->setCreator($xlsCreador)
            ->setLastModifiedBy($xlsCreador)
            ->setTitle($xlsTitle)
            ->setSubject($xlsTitle)
            ->setDescription($xlsTitle)
            ->setKeywords($xlsCategory)
            ->setCategory($xlsCategory);

        $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

        // Agregar título de columnas
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'N°')
            ->setCellValue('B1', 'Estado')
            ->setCellValue('C1', 'Estado Sunat')
            ->setCellValue('D1', 'Tipo Documento')
            ->setCellValue('E1', 'Fondo')
            ->setCellValue('F1', 'RUC Emisor')
            ->setCellValue('G1', 'Nombre Emisor')
            ->setCellValue('H1', 'Serie')
            ->setCellValue('I1', 'Numero')
            ->setCellValue('J1', 'Fecha Emision')
            ->setCellValue('K1', 'Importe')
            ->setCellValue('L1', 'Detraccion')
            ->setCellValue('M1', 'Retencion')
            ->setCellValue('N1', 'Contiene')
            ->setCellValue('O1', 'Area')
            ->setCellValue('P1', 'Localidad')
            ->setCellValue('Q1', 'Semana')
            ->setCellValue('R1', 'Banco')
            ->setCellValue('S1', 'Fecha Registro')
            ->setCellValue('T1', 'Hora Registro')
            ->setCellValue('U1', 'Cod. Libro')
            ->setCellValue('V1', 'Correlativo');

        $objPHPExcel->getActiveSheet()->getStyle('A1:V1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle('A1:V1')->getFont()->setName('Arial')->setSize(11);
        $objPHPExcel->getActiveSheet()->getStyle('A1:V1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setAutoSize(true);

        if (count($rsDocumentosFinancieros['rs']) > 0) {
            $rowsIni = 2;

            foreach ($rsDocumentosFinancieros['rs'] as $item) {
                // **ESTADOS DEL DOCUMENTO**
                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_EJECUTADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EJECUTADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                }

                // **ESTADOS DE LA SUNAT**
                if ($item['dcs_consulta_xml_code'] != '') {
                    if ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_EXISTE) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_EXISTE;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ACEPTADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ACEPTADO;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ANULADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ANULADO;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_AUTORIZADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_AUTORIZADO;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_AUTORIZADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_AUTORIZADO;
                    }
                } else {
                    $estadoSunat = 'NO APLICA';
                }

                // **FORMATEANDO LA FECHA DE EMISIÓN**
                if ($item['dcu_fecha_emision'] != '') {
                    $fechaEmision = new DateTime($item['dcu_fecha_emision']);
                    $fechaEmisionFormat = $fechaEmision->format('d/m/Y');
                } else {
                    $fechaEmisionFormat = '';
                }

                // **FORMATEANDO LA FECHA Y HORA DE REGISTRO**
                if ($item['dcu_fecha_registro'] != '' && $item['dcu_hora_registro'] != '') {
                    $fechaRegistro = new DateTime($item['dcu_fecha_registro'] . ' ' . $item['dcu_hora_registro']);
                    $fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
                    $horaRegistroFormat = $fechaRegistro->format('g:i:s a');
                } else {
                    $fechaRegistroFormat = '';
                    $horaRegistroFormat = '';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                // **COD. LIBRO Y CORRELATIVO AGREGADO**

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValueExplicit('A' . $rowsIni, $item['dcu_id'], PHPExcel_Cell_DataType::TYPE_STRING)
                    ->setCellValue('B' . $rowsIni, $estado)
                    ->setCellValue('C' . $rowsIni, $estadoSunat)
                    ->setCellValue('D' . $rowsIni, $item['tdo_nombre'])
                    ->setCellValue('E' . $rowsIni, $item['fon_codigo'])
                    ->setCellValue('F' . $rowsIni, $item['dcu_rte_numero'])
                    ->setCellValue('G' . $rowsIni, ucwords(mb_strtolower($item['dcu_rte_nombre'])))
                    ->setCellValue('H' . $rowsIni, $item['dcu_serie'])
                    ->setCellValue('I' . $rowsIni, $item['dcu_numero'])
                    ->setCellValue('J' . $rowsIni, $fechaEmisionFormat)
                    ->setCellValue('K' . $rowsIni, $item['tim_simbolo'] . ' ' . $item['dcu_importe'])
                    ->setCellValue('L' . $rowsIni, $item['detraccion'])
                    ->setCellValue('M' . $rowsIni, $item['retencion'])
                    ->setCellValue('N' . $rowsIni, $item['dcu_contiene'])
                    ->setCellValue('O' . $rowsIni, ucwords(mb_strtolower($item['ema_area'])))
                    ->setCellValue('P' . $rowsIni, ucwords(mb_strtolower($item['loc_nombre'])))
                    ->setCellValue('Q' . $rowsIni, $item['pdi_numero'])
                    ->setCellValue('R' . $rowsIni, $item['efi_abreviacion'])
                    ->setCellValue('S' . $rowsIni, $fechaRegistroFormat)
                    ->setCellValue('T' . $rowsIni, $horaRegistroFormat)
                    ->setCellValue('U' . $rowsIni, $codigoLibro)
                    ->setCellValue('V' . $rowsIni, $correlativo);

                $objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':V' . $rowsIni)->getFont()->setName('Arial')->setSize(11);

                $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

                $rowsIni++;
            }
        }

        //nombre xlsx
        $fechaGeneracion = new DateTime();

        $nombreXlsx = 'listado-de-documentos-financieros' . $fechaGeneracion->format('U');

        // Rename worksheet
        //$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit();
    }

    public function descargarExcelDocumentosFinancierosNuevo()
    {
        $params = $_SESSION['mod_documentos']['listado_documentos_financieros_nuevo']['filters'];

        if ($params != '') {
            $params = json_decode($params);
        }

        $tblUsuario = new Usuarios_Ds_Usuario();
        $tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA) {
            $rsDocumentosFinancieros = $tblDcnDocumentoOrdenPago->getDocumentosFinancierosRecepcionistaNuevo($params, true);
        } elseif ($tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosFinancieros = $tblDcnDocumentoOrdenPago->getDocumentosFinancierosPropietarioNuevo($params, true);
        } elseif (
            $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA ||
            $tipoUsuario == ID_USUARIO_ADMINISTRADOR
        ) {
            $rsDocumentosFinancieros = $tblDcnDocumentoOrdenPago->getDocumentosFinancierosAdministradorNuevo($params, true);
        } elseif ($tipoUsuario == ID_USUARIO_ALMACENERO) {
            $rsDocumentosFinancieros = $tblDcnDocumentoOrdenPago->getDocumentosFinancierosAlmaceneroNuevo($params, true);
        }

        $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
        $xlsTitle = 'Listado de documentos financieros.';
        $xlsCategory = 'Listado de documentos financieros.';

        // Crear nuevo objeto de PHPExcel
        $objPHPExcel = new PHPExcel();

        // Establecer propiedades del documento
        $objPHPExcel->getProperties()->setCreator($xlsCreador)
            ->setLastModifiedBy($xlsCreador)
            ->setTitle($xlsTitle)
            ->setSubject($xlsTitle)
            ->setDescription($xlsTitle)
            ->setKeywords($xlsCategory)
            ->setCategory($xlsCategory);

        $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

        // Agregar título de columnas
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'N°')
            ->setCellValue('B1', 'Estado')
            ->setCellValue('C1', 'Estado Sunat')
            ->setCellValue('D1', 'Tipo Documento')
            ->setCellValue('E1', 'Fondo')
            ->setCellValue('F1', 'RUC Emisor')
            ->setCellValue('G1', 'Nombre Emisor')
            ->setCellValue('H1', 'Serie')
            ->setCellValue('I1', 'Numero')
            ->setCellValue('J1', 'Fecha Emision')
            ->setCellValue('K1', 'Importe Total')
            ->setCellValue('L1', 'Importe Orden')
            ->setCellValue('M1', 'Detraccion')
            ->setCellValue('N1', 'Retencion')
            ->setCellValue('O1', 'Contiene')
            ->setCellValue('P1', 'Area')
            ->setCellValue('Q1', 'Localidad')
            ->setCellValue('R1', 'Semana')
            ->setCellValue('S1', 'Banco')
            ->setCellValue('T1', 'Fecha Registro')
            ->setCellValue('U1', 'Hora Registro')
            ->setCellValue('V1', 'Cod. Libro')
            ->setCellValue('W1', 'Correlativo');

        $objPHPExcel->getActiveSheet()->getStyle('A1:V1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle('A1:V1')->getFont()->setName('Arial')->setSize(11);
        $objPHPExcel->getActiveSheet()->getStyle('A1:V1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setAutoSize(true);

        if (count($rsDocumentosFinancieros['rs']) > 0) {
            $rowsIni = 2;

            foreach ($rsDocumentosFinancieros['rs'] as $item) {
                // **ESTADOS DEL DOCUMENTO**
                if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_EJECUTADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EJECUTADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO;
                }

                // **ESTADOS DE LA SUNAT**
                if ($item['dcs_consulta_xml_code'] != '') {
                    if ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_EXISTE) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_EXISTE;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ACEPTADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ACEPTADO;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ANULADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ANULADO;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_AUTORIZADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_AUTORIZADO;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_AUTORIZADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_AUTORIZADO;
                    }
                } else {
                    $estadoSunat = 'NO APLICA';
                }

                // **FORMATEANDO LA FECHA DE EMISIÓN**
                if ($item['dcu_fecha_emision'] != '') {
                    $fechaEmision = new DateTime($item['dcu_fecha_emision']);
                    $fechaEmisionFormat = $fechaEmision->format('d/m/Y');
                } else {
                    $fechaEmisionFormat = '';
                }

                // **FORMATEANDO LA FECHA Y HORA DE REGISTRO**
                if ($item['dcu_fecha_registro'] != '' && $item['dcu_hora_registro'] != '') {
                    $fechaRegistro = new DateTime($item['dcu_fecha_registro'] . ' ' . $item['dcu_hora_registro']);
                    $fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
                    $horaRegistroFormat = $fechaRegistro->format('g:i:s a');
                } else {
                    $fechaRegistroFormat = '';
                    $horaRegistroFormat = '';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                if ($item['op_tipo_regimen'] == 3) {
                    $retenido = $item['op_importe_retenido'];
                } else {
                    $retenido = '- - -';
                }

                // **COD. LIBRO Y CORRELATIVO AGREGADO**

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValueExplicit('A' . $rowsIni, $item['dcu_id'] . '-' . $item['op_id'], PHPExcel_Cell_DataType::TYPE_STRING)
                    ->setCellValue('B' . $rowsIni, $estado)
                    ->setCellValue('C' . $rowsIni, $estadoSunat)
                    ->setCellValue('D' . $rowsIni, $item['tdo_nombre'])
                    ->setCellValue('E' . $rowsIni, $item['fon_codigo'])
                    ->setCellValue('F' . $rowsIni, $item['dcu_rte_numero'])
                    ->setCellValue('G' . $rowsIni, ucwords(mb_strtolower($item['dcu_rte_nombre'])))
                    ->setCellValue('H' . $rowsIni, $item['dcu_serie'])
                    ->setCellValue('I' . $rowsIni, $item['dcu_numero'])
                    ->setCellValue('J' . $rowsIni, $fechaEmisionFormat)
                    ->setCellValue('K' . $rowsIni, $item['tim_simbolo'] . ' ' . $item['dcu_importe'])
                    ->setCellValue('L' . $rowsIni, $item['tim_simbolo'] . ' ' . $item['op_importe'])
                    ->setCellValue('M' . $rowsIni, $item['detraccion'])
                    ->setCellValue('N' . $rowsIni, $retenido)
                    ->setCellValue('O' . $rowsIni, $item['dcu_contiene'])
                    ->setCellValue('P' . $rowsIni, ucwords(mb_strtolower($item['ema_area'])))
                    ->setCellValue('Q' . $rowsIni, ucwords(mb_strtolower($item['loc_nombre'])))
                    ->setCellValue('R' . $rowsIni, $item['pdi_numero'])
                    ->setCellValue('S' . $rowsIni, $item['efi_abreviacion'])
                    ->setCellValue('T' . $rowsIni, $fechaRegistroFormat)
                    ->setCellValue('U' . $rowsIni, $horaRegistroFormat)
                    ->setCellValue('V' . $rowsIni, $codigoLibro)
                    ->setCellValue('W' . $rowsIni, $correlativo);

                $objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':V' . $rowsIni)->getFont()->setName('Arial')->setSize(11);

                $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

                $rowsIni++;
            }
        }

        //nombre xlsx
        $fechaGeneracion = new DateTime();

        $nombreXlsx = 'listado-de-documentos-financieros' . $fechaGeneracion->format('U');

        // Rename worksheet
        //$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit();
    }

    public function descargarExcelDocumentosServiciosPublicos()
    {

        $params = $_SESSION['mod_documentos']['listado_documentos_servicios_publicos']['filters'];

        if ($params != '') {
            $params = json_decode($params);
        }

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosServiciosPublicos = $tblDcnDocumento->getDocumentosServiciosPublicosPropietario($params, true);
        } elseif (
            $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA ||
            $tipoUsuario == ID_USUARIO_ADMINISTRADOR
        ) {
            $rsDocumentosServiciosPublicos = $tblDcnDocumento->getDocumentosServiciosPublicosAdministrador($params, true);
        }

        $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
        $xlsTitle = 'Listado de documentos servicios públicos.';
        $xlsCategory = 'Listado de documentos servicios públicos.';

        // Crear nuevo objeto de PHPExcel
        $objPHPExcel = new PHPExcel();

        // Establecer propiedades del documento
        $objPHPExcel->getProperties()->setCreator($xlsCreador)
            ->setLastModifiedBy($xlsCreador)
            ->setTitle($xlsTitle)
            ->setSubject($xlsTitle)
            ->setDescription($xlsTitle)
            ->setKeywords($xlsCategory)
            ->setCategory($xlsCategory);

        $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

        // Agregar título de columnas
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'N°')
            ->setCellValue('B1', 'Estado')
            ->setCellValue('C1', 'Notas')
            ->setCellValue('D1', 'Tipo Documento')
            ->setCellValue('E1', 'Fondo')
            ->setCellValue('F1', 'Tipo pago')
            ->setCellValue('G1', 'RUC emisor')
            ->setCellValue('H1', 'Nombre emisor')
            ->setCellValue('I1', 'N° suministro')
            ->setCellValue('J1', 'N° recibo')
            ->setCellValue('K1', 'Periodo facturación')
            ->setCellValue('L1', 'Fecha emisión')
            ->setCellValue('M1', 'Fecha vencimiento')
            ->setCellValue('N1', 'Importe total')
            ->setCellValue('O1', 'Área')
            ->setCellValue('P1', 'Localidad')
            ->setCellValue('Q1', 'Semana')
            ->setCellValue('R1', 'Banco')
            ->setCellValue('S1', 'Fecha registro')
            ->setCellValue('T1', 'Hora registro')
            ->setCellValue('U1', 'Cod. libro')
            ->setCellValue('V1', 'Correlativo');

        $objPHPExcel->getActiveSheet()->getStyle('A1:V1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle('A1:V1')->getFont()->setName('Arial')->setSize(11);
        $objPHPExcel->getActiveSheet()->getStyle('A1:V1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setAutoSize(true);

        if (count($rsDocumentosServiciosPublicos['rs']) > 0) {
            $rowsIni = 2;

            foreach ($rsDocumentosServiciosPublicos['rs'] as $item) {
                // **ESTADOS DEL DOCUMENTO**
                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_EJECUTADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EJECUTADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO;
                }

                // **FORMATEANDO LA FECHA DE EMISIÓN**
                if ($item['dcu_fecha_emision'] != '') {
                    $fechaEmision = new DateTime($item['dcu_fecha_emision']);
                    $fechaEmisionFormat = $fechaEmision->format('d/m/Y');
                } else {
                    $fechaEmisionFormat = '';
                }

                // **FORMATEANDO LA FECHA DE VENCIMIENTO**
                if ($item['dcu_fecha_vencimiento'] != '') {
                    $fechaVencimiento = new DateTime($item['dcu_fecha_vencimiento']);
                    $fechaVencimientoFormat = $fechaVencimiento->format('d/m/Y');
                } else {
                    $fechaVencimientoFormat = '';
                }

                // **FORMATEANDO LA FECHA Y HORA DE REGISTRO**
                if ($item['dcu_fecha_registro'] != '' && $item['dcu_hora_registro'] != '') {
                    $fechaRegistro = new DateTime($item['dcu_fecha_registro'] . ' ' . $item['dcu_hora_registro']);
                    $fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
                    $horaRegistroFormat = $fechaRegistro->format('g:i:s a');
                } else {
                    $fechaRegistroFormat = '';
                    $horaRegistroFormat = '';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                if ($item['dcu_nota_dcu_id'] != '') {
                    $nota = "SI";
                } else {
                    $nota = "NO";
                }

                // **COD. LIBRO Y CORRELATIVO AGREGADO**

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValueExplicit('A' . $rowsIni, $item['dcu_id'], PHPExcel_Cell_DataType::TYPE_STRING)
                    ->setCellValue('B' . $rowsIni, $estado)
                    ->setCellValue('C' . $rowsIni, $nota)
                    ->setCellValue('D' . $rowsIni, $item['tdo_nombre'])
                    ->setCellValue('E' . $rowsIni, $item['fon_codigo'])
                    ->setCellValue('F' . $rowsIni, $item['dtp_nombre'])
                    ->setCellValue('G' . $rowsIni, $item['dcu_rte_numero'])
                    ->setCellValue('H' . $rowsIni, ucwords(mb_strtolower($item['dcu_rte_nombre'])))
                    ->setCellValue('I' . $rowsIni, $item['dcu_numero_suministro'])
                    ->setCellValue('J' . $rowsIni, $item['dcu_numero_recibo'])
                    ->setCellValue('K' . $rowsIni, $item["dcu_periodo_facturacion"])
                    ->setCellValue('L' . $rowsIni, $fechaEmisionFormat)
                    ->setCellValue('M' . $rowsIni, $fechaVencimientoFormat)
                    ->setCellValue('N' . $rowsIni, $item['tim_simbolo'] . ' ' . $item['dcu_importe'])
                    ->setCellValue('O' . $rowsIni, ucwords(mb_strtolower($item['ema_area'])))
                    ->setCellValue('P' . $rowsIni, ucwords(mb_strtolower($item['loc_nombre'])))
                    ->setCellValue('Q' . $rowsIni, $item['pdi_numero'])
                    ->setCellValue('R' . $rowsIni, $item['efi_abreviacion'])
                    ->setCellValue('S' . $rowsIni, $fechaRegistroFormat)
                    ->setCellValue('T' . $rowsIni, $horaRegistroFormat)
                    ->setCellValue('U' . $rowsIni, $codigoLibro)
                    ->setCellValue('V' . $rowsIni, $correlativo);

                $objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':V' . $rowsIni)->getFont()->setName('Arial')->setSize(11);

                $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

                $rowsIni++;
            }
        }

        //nombre xlsx
        $fechaGeneracion = new DateTime();

        $nombreXlsx = 'listado-de-documentos-servicios-publicos' . $fechaGeneracion->format('U');

        // Rename worksheet
        //$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit();
    }

    public function descargarExcelDocumentosServiciosPublicosNuevo()
    {
        $params = $_SESSION['mod_documentos']['listado_documentos_servicios_publicos_nuevo']['filters'];

        if ($params != '') {
            $params = json_decode($params);
        }

        $tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosServiciosPublicos = $tblDcnDocumentoOrdenPago->getDocumentosServiciosPublicosPropietarioNuevo($params, true);
        } elseif (
            $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA ||
            $tipoUsuario == ID_USUARIO_ADMINISTRADOR
        ) {
            $rsDocumentosServiciosPublicos = $tblDcnDocumentoOrdenPago->getDocumentosServiciosPublicosAdministradorNuevo($params, true);
        }

        $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
        $xlsTitle = 'Listado de documentos servicios públicos.';
        $xlsCategory = 'Listado de documentos servicios públicos.';

        // Crear nuevo objeto de PHPExcel
        $objPHPExcel = new PHPExcel();

        // Establecer propiedades del documento
        $objPHPExcel->getProperties()->setCreator($xlsCreador)
            ->setLastModifiedBy($xlsCreador)
            ->setTitle($xlsTitle)
            ->setSubject($xlsTitle)
            ->setDescription($xlsTitle)
            ->setKeywords($xlsCategory)
            ->setCategory($xlsCategory);

        $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

        // Agregar título de columnas
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'N°')
            ->setCellValue('B1', 'Estado')
            ->setCellValue('C1', 'Notas')
            ->setCellValue('D1', 'Tipo Documento')
            ->setCellValue('E1', 'Fondo')
            ->setCellValue('F1', 'Tipo pago')
            ->setCellValue('G1', 'RUC emisor')
            ->setCellValue('H1', 'Nombre emisor')
            ->setCellValue('I1', 'N° suministro')
            ->setCellValue('J1', 'N° recibo')
            ->setCellValue('K1', 'Periodo facturación')
            ->setCellValue('L1', 'Fecha emisión')
            ->setCellValue('M1', 'Fecha vencimiento')
            ->setCellValue('N1', 'Importe total')
            ->setCellValue('O1', 'Importe orden')
            ->setCellValue('P1', 'Área')
            ->setCellValue('Q1', 'Localidad')
            ->setCellValue('R1', 'Semana')
            ->setCellValue('S1', 'Banco')
            ->setCellValue('T1', 'Fecha registro')
            ->setCellValue('U1', 'Hora registro')
            ->setCellValue('V1', 'Cod. libro')
            ->setCellValue('W1', 'Correlativo');

        $objPHPExcel->getActiveSheet()->getStyle('A1:W1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle('A1:W1')->getFont()->setName('Arial')->setSize(11);
        $objPHPExcel->getActiveSheet()->getStyle('A1:W1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setAutoSize(true);

        if (count($rsDocumentosServiciosPublicos['rs']) > 0) {
            $rowsIni = 2;

            foreach ($rsDocumentosServiciosPublicos['rs'] as $item) {
                // **ESTADOS DEL DOCUMENTO**
                if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_EJECUTADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EJECUTADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO;
                }

                // **FORMATEANDO LA FECHA DE EMISIÓN**
                if ($item['dcu_fecha_emision'] != '') {
                    $fechaEmision = new DateTime($item['dcu_fecha_emision']);
                    $fechaEmisionFormat = $fechaEmision->format('d/m/Y');
                } else {
                    $fechaEmisionFormat = '';
                }

                // **FORMATEANDO LA FECHA DE VENCIMIENTO**
                if ($item['dcu_fecha_vencimiento'] != '') {
                    $fechaVencimiento = new DateTime($item['dcu_fecha_vencimiento']);
                    $fechaVencimientoFormat = $fechaVencimiento->format('d/m/Y');
                } else {
                    $fechaVencimientoFormat = '';
                }

                // **FORMATEANDO LA FECHA Y HORA DE REGISTRO**
                if ($item['dcu_fecha_registro'] != '' && $item['dcu_hora_registro'] != '') {
                    $fechaRegistro = new DateTime($item['dcu_fecha_registro'] . ' ' . $item['dcu_hora_registro']);
                    $fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
                    $horaRegistroFormat = $fechaRegistro->format('g:i:s a');
                } else {
                    $fechaRegistroFormat = '';
                    $horaRegistroFormat = '';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                if ($item['dcu_nota_dcu_id'] != '') {
                    $nota = "SI";
                } else {
                    $nota = "NO";
                }

                // **COD. LIBRO Y CORRELATIVO AGREGADO**

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValueExplicit('A' . $rowsIni, $item['dcu_id'] . '-' . $item['op_id'], PHPExcel_Cell_DataType::TYPE_STRING)
                    ->setCellValue('B' . $rowsIni, $estado)
                    ->setCellValue('C' . $rowsIni, $nota)
                    ->setCellValue('D' . $rowsIni, $item['tdo_nombre'])
                    ->setCellValue('E' . $rowsIni, $item['fon_codigo'])
                    ->setCellValue('F' . $rowsIni, $item['dtp_nombre'])
                    ->setCellValue('G' . $rowsIni, $item['dcu_rte_numero'])
                    ->setCellValue('H' . $rowsIni, ucwords(mb_strtolower($item['dcu_rte_nombre'])))
                    ->setCellValue('I' . $rowsIni, $item['dcu_numero_suministro'])
                    ->setCellValue('J' . $rowsIni, $item['dcu_numero_recibo'])
                    ->setCellValue('K' . $rowsIni, $item["dcu_periodo_facturacion"])
                    ->setCellValue('L' . $rowsIni, $fechaEmisionFormat)
                    ->setCellValue('M' . $rowsIni, $fechaVencimientoFormat)
                    ->setCellValue('N' . $rowsIni, $item['tim_simbolo'] . ' ' . $item['dcu_importe'])
                    ->setCellValue('O' . $rowsIni, $item['tim_simbolo'] . ' ' . $item['op_importe'])
                    ->setCellValue('P' . $rowsIni, ucwords(mb_strtolower($item['ema_area'])))
                    ->setCellValue('Q' . $rowsIni, ucwords(mb_strtolower($item['loc_nombre'])))
                    ->setCellValue('R' . $rowsIni, $item['pdi_numero'])
                    ->setCellValue('S' . $rowsIni, $item['efi_abreviacion'])
                    ->setCellValue('T' . $rowsIni, $fechaRegistroFormat)
                    ->setCellValue('U' . $rowsIni, $horaRegistroFormat)
                    ->setCellValue('V' . $rowsIni, $codigoLibro)
                    ->setCellValue('W' . $rowsIni, $correlativo);

                $objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':W' . $rowsIni)->getFont()->setName('Arial')->setSize(11);

                $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

                $rowsIni++;
            }
        }

        //nombre xlsx
        $fechaGeneracion = new DateTime();

        $nombreXlsx = 'listado-de-documentos-servicios-publicos' . $fechaGeneracion->format('U');

        // Rename worksheet
        //$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit();
    }

    public function descargarExcelDocumentosOtros()
    {
        $params = $_SESSION['mod_documentos']['listado_documentos_otros']['filters'];

        if ($params != '') {
            $params = json_decode($params);
        }

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $tblUsuario = new Usuarios_Ds_Usuario();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA) {
            $rsDocumentosOtros = $tblDcnDocumento->getDocumentosOtrosRecepcionista($params, true);
        } elseif ($tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosOtros = $tblDcnDocumento->getDocumentosOtrosPropietario($params, true);
        } elseif (
            $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA ||
            $tipoUsuario == ID_USUARIO_ADMINISTRADOR
        ) {
            $rsDocumentosOtros = $tblDcnDocumento->getDocumentosOtrosAdministrador($params, true);
        }

        $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
        $xlsTitle = 'Listado de documentos otros.';
        $xlsCategory = 'Listado de documentos otros.';

        // Crear nuevo objeto de PHPExcel
        $objPHPExcel = new PHPExcel();

        // Establecer propiedades del documento
        $objPHPExcel->getProperties()->setCreator($xlsCreador)
            ->setLastModifiedBy($xlsCreador)
            ->setTitle($xlsTitle)
            ->setSubject($xlsTitle)
            ->setDescription($xlsTitle)
            ->setKeywords($xlsCategory)
            ->setCategory($xlsCategory);

        $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

        // Agregar título de columnas
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'N°')
            ->setCellValue('B1', 'Estado')
            ->setCellValue('C1', 'Tipo Documento')
            ->setCellValue('D1', 'Fondo')
            ->setCellValue('E1', 'Nombre Emisor')
            ->setCellValue('F1', 'Numero')
            ->setCellValue('G1', 'Fecha Emision')
            ->setCellValue('H1', 'Fecha Vencimiento')
            ->setCellValue('I1', 'Importe')
            ->setCellValue('J1', 'Area')
            ->setCellValue('K1', 'Localidad')
            ->setCellValue('L1', 'Semana')
            ->setCellValue('M1', 'Banco')
            ->setCellValue('N1', 'Fecha Registro')
            ->setCellValue('O1', 'Hora Registro')
            ->setCellValue('P1', 'Cod. Libro')
            ->setCellValue('Q1', 'Correlativo');

        $objPHPExcel->getActiveSheet()->getStyle('A1:Q1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle('A1:Q1')->getFont()->setName('Arial')->setSize(11);
        $objPHPExcel->getActiveSheet()->getStyle('A1:Q1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);

        if (count($rsDocumentosOtros['rs']) > 0) {
            $rowsIni = 2;

            foreach ($rsDocumentosOtros['rs'] as $item) {
                // **ESTADOS DEL DOCUMENTO**
                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_EJECUTADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EJECUTADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                }

                // **FORMATEANDO LA FECHA DE EMISIÓN**
                if ($item['dcu_fecha_emision'] != '') {
                    $fechaEmision = new DateTime($item['dcu_fecha_emision']);
                    $fechaEmisionFormat = $fechaEmision->format('d/m/Y');
                } else {
                    $fechaEmisionFormat = '';
                }
                // **FORMATEANDO LA FECHA DE VENCIMIENTO**
                if ($item['dcu_fecha_vencimiento'] != '') {
                    $fechaVencimiento = new DateTime($item['dcu_fecha_vencimiento']);
                    $fechaVencimientoFormat = $fechaEmision->format('d/m/Y');
                } else {
                    $fechaVencimientoFormat = '';
                }

                // **FORMATEANDO LA FECHA Y HORA DE REGISTRO**
                if ($item['dcu_fecha_registro'] != '' && $item['dcu_hora_registro'] != '') {
                    $fechaRegistro = new DateTime($item['dcu_fecha_registro'] . ' ' . $item['dcu_hora_registro']);
                    $fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
                    $horaRegistroFormat = $fechaRegistro->format('g:i:s a');
                } else {
                    $fechaRegistroFormat = '';
                    $horaRegistroFormat = '';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValueExplicit('A' . $rowsIni, $item['dcu_id'], PHPExcel_Cell_DataType::TYPE_STRING)
                    ->setCellValue('B' . $rowsIni, $estado)
                    ->setCellValue('C' . $rowsIni, $item['tdo_nombre'])
                    ->setCellValue('D' . $rowsIni, $item['fon_codigo'])
                    ->setCellValue('E' . $rowsIni, ucwords(mb_strtolower($item['dcu_rte_nombre'])))
                    ->setCellValue('F' . $rowsIni, $item['dcu_numero'])
                    ->setCellValue('G' . $rowsIni, $fechaEmisionFormat)
                    ->setCellValue('H' . $rowsIni, $fechaVencimientoFormat)
                    ->setCellValue('I' . $rowsIni, $item['tim_simbolo'] . ' ' . $item['dcu_importe'])
                    ->setCellValue('J' . $rowsIni, ucwords(mb_strtolower($item['ema_area'])))
                    ->setCellValue('K' . $rowsIni, ucwords(mb_strtolower($item['loc_nombre'])))
                    ->setCellValue('L' . $rowsIni, $item['pdi_numero'])
                    ->setCellValue('M' . $rowsIni, $item['efi_abreviacion'])
                    ->setCellValue('N' . $rowsIni, $fechaRegistroFormat)
                    ->setCellValue('O' . $rowsIni, $horaRegistroFormat)
                    ->setCellValue('P' . $rowsIni, $codigoLibro)
                    ->setCellValue('Q' . $rowsIni, $correlativo);

                $objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':Q' . $rowsIni)->getFont()->setName('Arial')->setSize(11);

                $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

                $rowsIni++;
            }
        }

        //nombre xlsx
        $fechaGeneracion = new DateTime();

        $nombreXlsx = 'listado-de-documentos-otros' . $fechaGeneracion->format('U');

        // Rename worksheet
        //$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit();
    }

    public function descargarExcelDocumentosOtrosNuevo()
    {
        $params = $_SESSION['mod_documentos']['listado_documentos_otros_nuevo']['filters'];

        if ($params != '') {
            $params = json_decode($params);
        }

        $tblUsuario = new Usuarios_Ds_Usuario();
        $tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA) {
            $rsDocumentosOtros = $tblDcnDocumentoOrdenPago->getDocumentosOtrosRecepcionistaNuevo($params, true);
        } elseif ($tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosOtros = $tblDcnDocumentoOrdenPago->getDocumentosOtrosPropietarioNuevo($params, true);
        } elseif (
            $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA ||
            $tipoUsuario == ID_USUARIO_ADMINISTRADOR
        ) {
            $rsDocumentosOtros = $tblDcnDocumentoOrdenPago->getDocumentosOtrosAdministradorNuevo($params, true);
        }

        $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
        $xlsTitle = 'Listado de documentos otros.';
        $xlsCategory = 'Listado de documentos otros.';

        // Crear nuevo objeto de PHPExcel
        $objPHPExcel = new PHPExcel();

        // Establecer propiedades del documento
        $objPHPExcel->getProperties()->setCreator($xlsCreador)
            ->setLastModifiedBy($xlsCreador)
            ->setTitle($xlsTitle)
            ->setSubject($xlsTitle)
            ->setDescription($xlsTitle)
            ->setKeywords($xlsCategory)
            ->setCategory($xlsCategory);

        $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

        // Agregar título de columnas
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'N°')
            ->setCellValue('B1', 'Estado')
            ->setCellValue('C1', 'Tipo Documento')
            ->setCellValue('D1', 'Fondo')
            ->setCellValue('E1', 'Nombre Emisor')
            ->setCellValue('F1', 'Numero')
            ->setCellValue('G1', 'Fecha Emision')
            ->setCellValue('H1', 'Fecha Vencimiento')
            ->setCellValue('I1', 'Importe Total')
            ->setCellValue('J1', 'Importe Orden')
            ->setCellValue('K1', 'Area')
            ->setCellValue('L1', 'Localidad')
            ->setCellValue('M1', 'Semana')
            ->setCellValue('N1', 'Banco')
            ->setCellValue('O1', 'Fecha Registro')
            ->setCellValue('P1', 'Hora Registro')
            ->setCellValue('Q1', 'Cod. Libro')
            ->setCellValue('R1', 'Correlativo');

        $objPHPExcel->getActiveSheet()->getStyle('A1:R1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle('A1:R1')->getFont()->setName('Arial')->setSize(11);
        $objPHPExcel->getActiveSheet()->getStyle('A1:R1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);

        if (count($rsDocumentosOtros['rs']) > 0) {
            $rowsIni = 2;

            foreach ($rsDocumentosOtros['rs'] as $item) {
                // **ESTADOS DEL DOCUMENTO**
                if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_EJECUTADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EJECUTADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                }

                // **FORMATEANDO LA FECHA DE EMISIÓN**
                if ($item['dcu_fecha_emision'] != '') {
                    $fechaEmision = new DateTime($item['dcu_fecha_emision']);
                    $fechaEmisionFormat = $fechaEmision->format('d/m/Y');
                } else {
                    $fechaEmisionFormat = '';
                }
                // **FORMATEANDO LA FECHA DE VENCIMIENTO**
                if ($item['dcu_fecha_vencimiento'] != '') {
                    $fechaVencimiento = new DateTime($item['dcu_fecha_vencimiento']);
                    $fechaVencimientoFormat = $fechaEmision->format('d/m/Y');
                } else {
                    $fechaVencimientoFormat = '';
                }

                // **FORMATEANDO LA FECHA Y HORA DE REGISTRO**
                if ($item['dcu_fecha_registro'] != '' && $item['dcu_hora_registro'] != '') {
                    $fechaRegistro = new DateTime($item['dcu_fecha_registro'] . ' ' . $item['dcu_hora_registro']);
                    $fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
                    $horaRegistroFormat = $fechaRegistro->format('g:i:s a');
                } else {
                    $fechaRegistroFormat = '';
                    $horaRegistroFormat = '';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValueExplicit('A' . $rowsIni, $item['dcu_id'] . '-' . $item['op_id'], PHPExcel_Cell_DataType::TYPE_STRING)
                    ->setCellValue('B' . $rowsIni, $estado)
                    ->setCellValue('C' . $rowsIni, $item['tdo_nombre'])
                    ->setCellValue('D' . $rowsIni, $item['fon_codigo'])
                    ->setCellValue('E' . $rowsIni, ucwords(mb_strtolower($item['dcu_rte_nombre'])))
                    ->setCellValue('F' . $rowsIni, $item['dcu_numero'])
                    ->setCellValue('G' . $rowsIni, $fechaEmisionFormat)
                    ->setCellValue('H' . $rowsIni, $fechaVencimientoFormat)
                    ->setCellValue('I' . $rowsIni, $item['tim_simbolo'] . ' ' . $item['dcu_importe'])
                    ->setCellValue('J' . $rowsIni, $item['tim_simbolo'] . ' ' . $item['op_importe'])
                    ->setCellValue('K' . $rowsIni, ucwords(mb_strtolower($item['ema_area'])))
                    ->setCellValue('L' . $rowsIni, ucwords(mb_strtolower($item['loc_nombre'])))
                    ->setCellValue('M' . $rowsIni, $item['pdi_numero'])
                    ->setCellValue('N' . $rowsIni, $item['efi_abreviacion'])
                    ->setCellValue('O' . $rowsIni, $fechaRegistroFormat)
                    ->setCellValue('P' . $rowsIni, $horaRegistroFormat)
                    ->setCellValue('Q' . $rowsIni, $codigoLibro)
                    ->setCellValue('R' . $rowsIni, $correlativo);

                $objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':R' . $rowsIni)->getFont()->setName('Arial')->setSize(11);

                $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

                $rowsIni++;
            }
        }

        //nombre xlsx
        $fechaGeneracion = new DateTime();

        $nombreXlsx = 'listado-de-documentos-otros' . $fechaGeneracion->format('U');

        // Rename worksheet
        //$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit();
    }

    public function descargarExcelDocumentosNotas()
    {
        $params = $_SESSION['mod_documentos']['listado_documentos_notas']['filters'];

        if ($params != '') {
            $params = json_decode($params);
        }

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosNotas = $tblDcnDocumento->getDocumentosNotasPropietario($params);
        } elseif (
            $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA ||
            $tipoUsuario == ID_USUARIO_ADMINISTRADOR
        ) {
            $rsDocumentosNotas = $tblDcnDocumento->getDocumentosNotasAdministrador($params);
        }

        $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
        $xlsTitle = 'Listado de documentos notas.';
        $xlsCategory = 'Listado de documentos notas.';

        // Crear nuevo objeto de PHPExcel
        $objPHPExcel = new PHPExcel();

        // Establecer propiedades del documento
        $objPHPExcel->getProperties()->setCreator($xlsCreador)
            ->setLastModifiedBy($xlsCreador)
            ->setTitle($xlsTitle)
            ->setSubject($xlsTitle)
            ->setDescription($xlsTitle)
            ->setKeywords($xlsCategory)
            ->setCategory($xlsCategory);

        $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

        // Agregar título de columnas
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'N°')
            ->setCellValue('B1', 'Estado')
            ->setCellValue('C1', 'Estado Sunat')
            ->setCellValue('D1', 'Tipo documento')
            ->setCellValue('E1', 'Tipo Nota de Crédito')
            ->setCellValue('F1', 'Tipo Nota de Débito')
            ->setCellValue('G1', 'RUC emisor')
            ->setCellValue('H1', 'Nombre emisor')
            ->setCellValue('I1', 'Serie')
            ->setCellValue('J1', 'Número')
            ->setCellValue('K1', 'Fecha emisión')
            ->setCellValue('L1', 'Importe')
            ->setCellValue('M1', 'Área')
            ->setCellValue('N1', 'Localidad')
            ->setCellValue('O1', 'Fecha registro')
            ->setCellValue('P1', 'Hora registro')
            ->setCellValue('Q1', 'Cod. libro')
            ->setCellValue('R1', 'Correlativo');

        $objPHPExcel->getActiveSheet()->getStyle('A1:R1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle('A1:R1')->getFont()->setName('Arial')->setSize(11);
        $objPHPExcel->getActiveSheet()->getStyle('A1:R1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);

        if (count($rsDocumentosNotas['rs']) > 0) {
            $rowsIni = 2;

            foreach ($rsDocumentosNotas['rs'] as $item) {
                // **ESTADOS DEL DOCUMENTO**
                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_EJECUTADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EJECUTADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO;
                }

                // **ESTADOS DE LA SUNAT**
                if ($item['dcs_consulta_xml_code'] != '') {
                    if ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_EXISTE) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_EXISTE;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ACEPTADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ACEPTADO;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ANULADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ANULADO;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_AUTORIZADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_AUTORIZADO;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_AUTORIZADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_AUTORIZADO;
                    }
                } else {
                    $estadoSunat = 'NO APLICA';
                }

                // **FORMATEANDO LA FECHA DE EMISIÓN**
                if ($item['dcu_fecha_emision'] != '') {
                    $fechaEmision = new DateTime($item['dcu_fecha_emision']);
                    $fechaEmisionFormat = $fechaEmision->format('d/m/Y');
                } else {
                    $fechaEmisionFormat = '';
                }

                // **FORMATEANDO LA FECHA DE VENCIMIENTO**
                if ($item['dcu_fecha_vencimiento'] != '') {
                    $fechaVencimiento = new DateTime($item['dcu_fecha_vencimiento']);
                    $fechaVencimientoFormat = $fechaVencimiento->format('d/m/Y');
                } else {
                    $fechaVencimientoFormat = '';
                }

                // **FORMATEANDO LA FECHA Y HORA DE REGISTRO**
                if ($item['dcu_fecha_registro'] != '' && $item['dcu_hora_registro'] != '') {
                    $fechaRegistro = new DateTime($item['dcu_fecha_registro'] . ' ' . $item['dcu_hora_registro']);
                    $fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
                    $horaRegistroFormat = $fechaRegistro->format('g:i:s a');
                } else {
                    $fechaRegistroFormat = '';
                    $horaRegistroFormat = '';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                // **COD. LIBRO Y CORRELATIVO AGREGADO**

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValueExplicit('A' . $rowsIni, $item['dcu_id'], PHPExcel_Cell_DataType::TYPE_STRING)
                    ->setCellValue('B' . $rowsIni, $estado)
                    ->setCellValue('C' . $rowsIni, $estadoSunat)
                    ->setCellValue('D' . $rowsIni, $item['tdo_nombre'])
                    ->setCellValue('E' . $rowsIni, $item['tipo_nota_credito'])
                    ->setCellValue('F' . $rowsIni, $item['tipo_nota_debito'])
                    ->setCellValue('G' . $rowsIni, $item['dcu_rte_numero'])
                    ->setCellValue('H' . $rowsIni, ucwords(mb_strtolower($item['dcu_rte_nombre'])))
                    ->setCellValue('I' . $rowsIni, $item['dcu_serie'])
                    ->setCellValue('J' . $rowsIni, $item['dcu_numero'])
                    ->setCellValue('K' . $rowsIni, $fechaEmisionFormat)
                    ->setCellValue('L' . $rowsIni, $item['tim_simbolo'] . ' ' . $item['dcu_importe'])
                    ->setCellValue('M' . $rowsIni, ucwords(mb_strtolower($item['ema_area'])))
                    ->setCellValue('N' . $rowsIni, ucwords(mb_strtolower($item['loc_nombre'])))
                    ->setCellValue('O' . $rowsIni, $fechaRegistroFormat)
                    ->setCellValue('P' . $rowsIni, $horaRegistroFormat)
                    ->setCellValue('Q' . $rowsIni, $codigoLibro)
                    ->setCellValue('R' . $rowsIni, $correlativo);

                $objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':R' . $rowsIni)->getFont()->setName('Arial')->setSize(11);

                $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

                $rowsIni++;
            }
        }

        //nombre xlsx
        $fechaGeneracion = new DateTime();

        $nombreXlsx = 'listado-de-documentos-notas' . $fechaGeneracion->format('U');

        // Rename worksheet
        //$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit();
    }

    public function descargarExcelDocumentosNotasNuevo()
    {
        $params = $_SESSION['mod_documentos']['listado_documentos_notas_nuevo']['filters'];

        if ($params != '') {
            $params = json_decode($params);
        }

        $tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        if ($tipoUsuario == ID_USUARIO_RECEPCIONISTA || $tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsDocumentosNotas = $tblDcnDocumentoOrdenPago->getDocumentosNotasPropietarioNuevo($params);
        } elseif (
            $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA ||
            $tipoUsuario == ID_USUARIO_ADMINISTRADOR
        ) {
            $rsDocumentosNotas = $tblDcnDocumentoOrdenPago->getDocumentosNotasAdministradorNuevo($params);
        }

        $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
        $xlsTitle = 'Listado de documentos notas.';
        $xlsCategory = 'Listado de documentos notas.';

        // Crear nuevo objeto de PHPExcel
        $objPHPExcel = new PHPExcel();

        // Establecer propiedades del documento
        $objPHPExcel->getProperties()->setCreator($xlsCreador)
            ->setLastModifiedBy($xlsCreador)
            ->setTitle($xlsTitle)
            ->setSubject($xlsTitle)
            ->setDescription($xlsTitle)
            ->setKeywords($xlsCategory)
            ->setCategory($xlsCategory);

        $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

        // Agregar título de columnas
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'N°')
            ->setCellValue('B1', 'Estado')
            ->setCellValue('C1', 'Estado Sunat')
            ->setCellValue('D1', 'Tipo documento')
            ->setCellValue('E1', 'Tipo Nota de Crédito')
            ->setCellValue('F1', 'Tipo Nota de Débito')
            ->setCellValue('G1', 'RUC emisor')
            ->setCellValue('H1', 'Nombre emisor')
            ->setCellValue('I1', 'Serie')
            ->setCellValue('J1', 'Número')
            ->setCellValue('K1', 'Fecha emisión')
            ->setCellValue('L1', 'Área')
            ->setCellValue('M1', 'Localidad')
            ->setCellValue('N1', 'Fecha registro')
            ->setCellValue('O1', 'Hora registro')
            ->setCellValue('P1', 'Cod. libro')
            ->setCellValue('Q1', 'Correlativo');

        $objPHPExcel->getActiveSheet()->getStyle('A1:Q1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle('A1:Q1')->getFont()->setName('Arial')->setSize(11);
        $objPHPExcel->getActiveSheet()->getStyle('A1:Q1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);

        if (count($rsDocumentosNotas['rs']) > 0) {
            $rowsIni = 2;

            foreach ($rsDocumentosNotas['rs'] as $item) {
                // **ESTADOS DEL DOCUMENTO**
                if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PROGRAMADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_EJECUTADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EJECUTADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REPROGRAMADO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO;
                } elseif ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APLICADO) {
                    $estado = DCN_DOCUMENTO_ESTADO_FORMAT_APLICADO;
                }

                // **ESTADOS DE LA SUNAT**
                if ($item['dcs_consulta_xml_code'] != '') {
                    if ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_EXISTE) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_EXISTE;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ACEPTADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ACEPTADO;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_ANULADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_ANULADO;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_AUTORIZADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_AUTORIZADO;
                    } elseif ($item['dcs_consulta_xml_code'] == DCN_DOCUMENTO_SUNAT_ESTADO_ID_NO_AUTORIZADO) {
                        $estadoSunat = DCN_DOCUMENTO_SUNAT_ESTADO_FORMAT_NO_AUTORIZADO;
                    }
                } else {
                    $estadoSunat = 'NO APLICA';
                }

                // **FORMATEANDO LA FECHA DE EMISIÓN**
                if ($item['dcu_fecha_emision'] != '') {
                    $fechaEmision = new DateTime($item['dcu_fecha_emision']);
                    $fechaEmisionFormat = $fechaEmision->format('d/m/Y');
                } else {
                    $fechaEmisionFormat = '';
                }

                // **FORMATEANDO LA FECHA DE VENCIMIENTO**
                if ($item['dcu_fecha_vencimiento'] != '') {
                    $fechaVencimiento = new DateTime($item['dcu_fecha_vencimiento']);
                    $fechaVencimientoFormat = $fechaVencimiento->format('d/m/Y');
                } else {
                    $fechaVencimientoFormat = '';
                }

                // **FORMATEANDO LA FECHA Y HORA DE REGISTRO**
                if ($item['dcu_fecha_registro'] != '' && $item['dcu_hora_registro'] != '') {
                    $fechaRegistro = new DateTime($item['dcu_fecha_registro'] . ' ' . $item['dcu_hora_registro']);
                    $fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
                    $horaRegistroFormat = $fechaRegistro->format('g:i:s a');
                } else {
                    $fechaRegistroFormat = '';
                    $horaRegistroFormat = '';
                }

                if ($item['dcu_codigo_libro'] != '') {
                    $codigoLibro = $item['dcu_codigo_libro'];
                } else {
                    $codigoLibro = '- - -';
                }

                if ($item['dcu_correlativo_libro'] != '') {
                    $correlativo = $item['dcu_correlativo_libro'];
                } else {
                    $correlativo = '- - -';
                }

                // **COD. LIBRO Y CORRELATIVO AGREGADO**

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValueExplicit('A' . $rowsIni, $item['dcu_id'] . '-' . $item['op_id'], PHPExcel_Cell_DataType::TYPE_STRING)
                    ->setCellValue('B' . $rowsIni, $estado)
                    ->setCellValue('C' . $rowsIni, $estadoSunat)
                    ->setCellValue('D' . $rowsIni, $item['tdo_nombre'])
                    ->setCellValue('E' . $rowsIni, $item['tipo_nota_credito'])
                    ->setCellValue('F' . $rowsIni, $item['tipo_nota_debito'])
                    ->setCellValue('G' . $rowsIni, $item['dcu_rte_numero'])
                    ->setCellValue('H' . $rowsIni, ucwords(mb_strtolower($item['dcu_rte_nombre'])))
                    ->setCellValue('I' . $rowsIni, $item['dcu_serie'])
                    ->setCellValue('J' . $rowsIni, $item['dcu_numero'])
                    ->setCellValue('K' . $rowsIni, $fechaEmisionFormat)
                    ->setCellValue('L' . $rowsIni, ucwords(mb_strtolower($item['ema_area'])))
                    ->setCellValue('M' . $rowsIni, ucwords(mb_strtolower($item['loc_nombre'])))
                    ->setCellValue('N' . $rowsIni, $fechaRegistroFormat)
                    ->setCellValue('O' . $rowsIni, $horaRegistroFormat)
                    ->setCellValue('P' . $rowsIni, $codigoLibro)
                    ->setCellValue('Q' . $rowsIni, $correlativo);

                $objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':Q' . $rowsIni)->getFont()->setName('Arial')->setSize(11);

                $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

                $rowsIni++;
            }
        }

        //nombre xlsx
        $fechaGeneracion = new DateTime();

        $nombreXlsx = 'listado-de-documentos-notas' . $fechaGeneracion->format('U');

        // Rename worksheet
        //$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $objPHPExcel->setActiveSheetIndex(0);
        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        ob_end_clean();
        $objWriter->save('php://output');
        exit();
    }

    //Cambios de estado para las ordenes
    public function ingresarDocumentoNuevo()
    {
        header('Content-Type: application/json');

        $idOrden = $_POST['idDocumento'];

        if ($idOrden != '') {
            $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
            $tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_INGRESADO);
        }

        echo json_encode(['status' => 2]);
    }

    public function ingresarDocumentoReposicion()
    {
        header('Content-Type: application/json');

        $idDocumento = $_POST['idDocumento'];
        $sql = new Fw_Ds_Select;
        $sql->select()
            ->from(array('op' => 'ws_orden_pago'))
            ->where('op_dcu_id = :id_documento', array('id_documento' => $idDocumento), TRUE);
        $sql->prepare();
        $ordenesPago = $sql->fetchAll();
        foreach ($ordenesPago as $ordenPago) {
            $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
            $tblOrden->actualizarEstadoNuevo($ordenPago['op_id'], DCN_DOCUMENTO_ESTADO_ID_INGRESADO);
        }

        echo json_encode(['status' => 2]);
    }

    public function aprobarDocumentoNuevo()
    {
        header('Content-Type: application/json');

        $idOrden = $_POST['idDocumento'];

        if ($idOrden != '') {
            $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
            $tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_APROBADO);

            $rsOrden = $tblOrden->getRow(['op_id' => $idOrden]);
            $rsDcnDocumento = (new Documentos_Ds_DcnDocumento())->getRow(['dcu_id' => $rsOrden['op_dcu_id']]);

            if ($rsDcnDocumento['dcu_loc_id'] == ID_LOCALIDAD_LIMA && $rsDcnDocumento['dcu_tdo_id'] == ID_TIPO_DOC_PLANILLA) {
                $this->programarDocumentoNuevoAbstract($idOrden, $_POST['token']);
            }

            echo json_encode(['status' => STATUS_OK]);
        }
    }

    public function aprobarDocumentoReposicion()
    {
        header('Content-Type: application/json');

        $idDocumento = $_POST['idDocumento'];

        if ($idDocumento != '') {
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_APROBADO);

            echo json_encode(['status' => 2]);
            exit();
        }

        echo json_encode(['status' => 2]);
    }

    public function desaprobarDocumentoNuevo()
    {
        header('Content-Type: application/json');

        $idOrden = $_POST['LD_idDocumento'];
        $motivo = $_POST['LD_motivo'];

        if ($idOrden != '') {
            if ($motivo == '') {
                $error['LD_motivo'] = 'Ingrese un motivo.';
            }

            if (count($error) > 0) {
                echo json_encode(['status' => 1, 'error' => $error]);
                exit();
            }

            $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
            //$tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO, $motivo);
            $tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO, $motivo);

            echo json_encode(['status' => 2]);
        }
    }

    public function desaprobarDocumentoReposicion()
    {
        header('Content-Type: application/json');
        $idDocumento = $_POST['VF_idDocumento'];
        $motivo = $_POST['VF_motivo'];

        if ($idDocumento != '') {
            if ($motivo == '') {
                $error['VF_motivo'] = 'Ingrese un motivo.';
            }

            if (count($error) > 0) {
                echo json_encode(['status' => 1, 'error' => $error]);
                exit();
            }

            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO, $motivo);

            echo json_encode(['status' => 2]);
            exit();
        }

        echo json_encode(['status' => 1]);
    }

    public function aprobarAdmDocumentoNuevo()
    {
        header('Content-Type: application/json');

        $idOrden = $_POST['idDocumento'];

        if ($idOrden != '') {
            $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
            $tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM);

            $rsOrden = $tblOrden->getRow(['op_id' => $idOrden]);
            $rsDcnDocumento = (new Documentos_Ds_DcnDocumento())->getRow(['dcu_id' => $rsOrden['op_dcu_id']]);

            if ($rsDcnDocumento['dcu_tdo_id'] == ID_TIPO_DOC_PLANILLA) {
                $this->programarDocumentoNuevoAbstract($idOrden, $_POST['token']);
            }

            echo json_encode(['status' => 2]);
        }
    }

    public function desaprobarAdmDocumentoNuevo()
    {
        header('Content-Type: application/json');

        $idOrden = $_POST['LD_idDocumento'];
        $motivo = $_POST['LD_motivo'];

        if ($idOrden != '') {
            if ($motivo == '') {
                $error['LD_motivo'] = 'Ingrese un motivo.';
            }

            if (count($error) > 0) {
                echo json_encode(['status' => 1, 'error' => $error]);
                exit();
            }

            $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
            //$tblDcnDocumento->actualizarEstadoNuevo($idDocumento, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM, $motivo);
            $tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM, $motivo);

            echo json_encode(['status' => 2]);
        }
    }

    public function verificarDocumentoNuevo()
    {
        header('Content-Type: application/json');

        $idOrden = $_POST['idDocumento'];

        if ($idOrden != '') {
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();

            $rsdato = (new Select())->from(['op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                ->where('op.op_id = ' . $idOrden . '')
                ->fetchRow();

            $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $rsdato->op_dcu_id]);

            $tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_VERIFICADO);

            $this->programarDocumentoNuevoAbstract($idOrden, $_POST['token']);
        }

        echo json_encode(['status' => 2]);
    }

    public function anularDocumentoNuevo()
    {
        header('Content-Type: application/json');

        $idOrden = $_POST['idDocumento'];
        $motivo = 'ds';

        if ($idOrden != '') {
            if ($motivo == '') {
                $error['LD_motivo'] = 'Ingrese un motivo.';
            }

            if (count($error) > 0) {
                echo json_encode(['status' => 1, 'error' => $error]);
                exit();
            }

            $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
            $tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_ANULADO);

            echo json_encode(['status' => 2]);
        }
    }

    public function cancelarDocumentoNuevo()
    {
        header('Content-Type: application/json');

        $idOrden = $_POST['LD_idDocumento'];
        $motivo = $_POST['LD_motivo'];

        if ($idOrden != '') {
            if ($motivo == '') {
                $error['LD_motivo'] = 'Ingrese un motivo.';
            }

            if (count($error) > 0) {
                echo json_encode(['status' => 1, 'error' => $error]);
                exit();
            }

            $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
            $tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_CANCELADO, $motivo);

            echo json_encode(['status' => 2]);
        }
    }

    public function programarDocumentoNuevo()
    {
        header('Content-Type: application/json');

        $this->programarDocumentoNuevoAbstract($_POST['idDocumento'], $_POST['token']);
    }

    private function programarDocumentoNuevoAbstract($idDocumento, $token)
    {
        $idOrden = $idDocumento;

        $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
        $rsOrden = $tblOrden->getRow(['op_id' => $idOrden]);
        $idDocumento = $rsOrden['op_dcu_id'];
        

        //if ($this->validarDoblePosting($token)) {
            if ($idDocumento != '') {
                $tblPeriodo = new Main_Ds_Periodo();
                $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
                $tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
                $tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();

                $rsPeriodo = $tblPeriodo->getPeriodoActual();
                $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

                //Solución implementada por el ticket 2767 y 2768, este error solo ocurre a fin de año en los cambios de semana
                $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
                $orde_pdi_id = ($rsOrden['op_pdi_id']) ? $rsOrden['op_pdi_id'] : $rsDcnDocumento['dcu_pdi_id'];
                $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getRow(['pdi_id' => $orde_pdi_id]);
                $rsPeriodo = $tblPeriodo->getRow(['prd_id' => $rsPeriodoSemanaIso['pdi_prd_id']]);
                //Fin de solución implementada, en caso esto genere más problemas solo coméntalo, pues como mencioné arriba, solo ocurre a fin de año esta incidencia
                
                $semana = ($rsOrden['op_pdi_id']) ? $rsOrden['op_pdi_id'] : $rsDcnDocumento['dcu_pdi_id'];

                if ($rsDcnDocumento !== FALSE) {
                    // Registra programación
                    $rsPrpProgramacion = $tblPrpProgramacion->getsetProgramacionEmpresaPeriodoSemana($rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id'], $rsPeriodo['prd_id'], $semana);
                    
                    
                    if ($rsPrpProgramacion !== FALSE) {
                    	
                        $fechaRegistro = new DateTime();

                        $datosDocumentoProgramacion = [
                            'pgd_prg_id'                => $rsPrpProgramacion['prg_id'],
                            'pgd_op_id'                 => $idOrden,
                            'pgd_dcu_id'                => $idDocumento,
                            'pgd_prd_id'                => $rsPeriodo['prd_id'],
                            //'pgd_pdi_id'			    => $rsDcnDocumento['dcu_pdi_id'],
                            'pgd_pdi_id'                => $semana,
                            'pgd_emp_id'                => $rsDcnDocumento['dcu_emp_id'],
                            'pgd_ema_id'                => $rsDcnDocumento['dcu_ema_id'],
                            'pgd_loc_id'                => $rsDcnDocumento['dcu_loc_id'],
                            //'pgd_rte_id'			    => $rsDcnDocumento['dcu_rte_id'],
                            //'pgd_rte_tdc_id'		    => $rsDcnDocumento['dcu_rte_tdc_id'],
                            'pgd_rte_numero'            => $rsDcnDocumento['dcu_rte_numero'],
                            'pgd_rte_nombre'            => $rsDcnDocumento['dcu_rte_nombre'],
                            'pgd_rte_direccion'         => $rsDcnDocumento['dcu_rte_direccion'],
                            'pgd_rte_estado'            => $rsDcnDocumento['dcu_rte_estado'],
                            'pgd_rte_condicion'         => $rsDcnDocumento['dcu_rte_condicion'],
                            'pgd_ptp_id'                => $rsDcnDocumento['dcu_dtp_id'],
                            'pgd_pfp_id'                => $rsDcnDocumento['dcu_dfp_id'],
                            'pgd_tim_id'                => $rsDcnDocumento['dcu_tim_id'],
                            'pgd_monto_pago'            => $rsOrden['op_importe'],
                            'pgd_fecha_registro'        => $fechaRegistro->format('Y-m-d'),
                            'pgd_hora_registro'         => $fechaRegistro->format('H:i:s'),
                            'pgd_usu_id_creador'        => $_SESSION[FE_USER_SESSION]['usu_id'],
                            'pgd_prs_id_creador'        => $_SESSION[FE_USER_SESSION]['usu_prs_id']
                        ];
                        
                        

                        // Registra programación detalle
                        $idItemProgramacionDetalle = $tblPrpProgramacionDetalle->insert($datosDocumentoProgramacion);

                        if ($idItemProgramacionDetalle !== FALSE) {
                            //$tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO);
                            $tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO);
                        }

                        echo json_encode(['status' => 2]);
                        exit();
                    }
                }
            } else {
                print_r("No está definido el documento a programar");
                exit();
            }
        //} else {
        //    print_r("doble posting");
        //    exit();
        //}
    }

    public function formatearDocumento()
    {
        header('Content-Type: application/json');

        $idDocumento = $_POST['idDocumento'];

        if ($idDocumento != '') {
            if ((new Documentos_Ds_DcnDocumento())->formatearDocumento($idDocumento) === true) {
                echo json_encode(['status' => STATUS_OK]);
            } else {
                echo json_encode(['status' => STATUS_FAIL]);
            }
            exit();
        }
        echo json_encode(['status' => STATUS_FAIL]);
    }
    
    public function exportarDocumentosStarsoft()
    {

        $periodoInicio = $_POST['periodoInicio'];
        $periodoFinal = $_POST['periodoFinal'];
        
        if($_POST['periodoInicio'] != 'month/year'){
			
			$explodeInicio = explode("/", $periodoInicio); 
			$fechaInicio = $explodeInicio[1] . '-' . $explodeInicio[0] . '-01';
			
        }else{
        	
        	$explodeInicio = explode("/", $periodoFinal); 
        	$fechaInicio = $explodeInicio[1] . '-' . $explodeInicio[0] . '-01';
        	
        }
        
        if($_POST['periodoFinal'] != 'month/year'){
        	
        	$explodeFinal = explode("/", $periodoFinal);
        	$month = $explodeFinal[0];
        	$year = $explodeFinal[1];
        	$day = date("d", mktime(0,0,0, $month+1, 0, $year));
        
        	$fechaFin = date('Y-m-d', mktime(0,0,0, $month, $day, $year));
        	
        }else{
        	
        	$explodeFinal = explode("/", $periodoInicio);
        	$month = $explodeFinal[0];
        	$year = $explodeFinal[1];
        	$day = date("d", mktime(0,0,0, $month+1, 0, $year));
        
        	$fechaFin = date('Y-m-d', mktime(0,0,0, $month, $day, $year));
       
        }

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => TBL_DCN_DOCUMENTO));
            //->joinInner(array('pe' => TBL_PERSONA), 'ph.phe_prs_id = pe.prs_id', array('prs_id'))
            //->joinInner(array('em' => TBL_EMPRESA), 'ph.phe_emp_id = em.emp_id', array('emp_id', 'emp_nombre'))
        if( $_POST['periodoInicio'] != 'month/year' || $_POST['periodoFinal'] != 'month/year'){
        	$sql->where('do.dcu_fecha_emision >= :fechaInicio', array('fechaInicio' => $fechaInicio), true)
            	->where('do.dcu_fecha_emision <= :fechaFin', array('fechaFin' => $fechaFin), true);
        }
        
        if($_POST['tipoDocumento'] != '0'){
        	
        	$sql->where('do.dcu_type = :type',array('type'=>$_POST['tipoDocumento']),true);
        }else{
        	
        	$sql->where('do.dcu_type > :type',array('type'=>'0'),true);
        }
        
        if($_POST['selectCuenta'] != ''){
        	
        	$sql->where('do.dcu_cnt_id = :cuenta',array('cuenta'=>$_POST['selectCuenta']),true);
        }
        
        if($_POST['estadoDocumento'] != '0'){
        	
        	$sql->where('do.dcu_estado = :estado',array('estado'=>$_POST['estadoDocumento']),true);
        }
        //$sql->where('do.dcu_type = :type',array('type'=>'2'),true);

        $sql->order('do.dcu_fecha_emision asc');

        $sql->prepare();

        $rsDocumentos = $sql->fetchAll();
        

        $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
        $xlsTitle = 'C_nombrearchivo';
        $xlsCategory = 'C_nombrearchivo';

        $objPHPExcel = new PHPExcel();

        $objPHPExcel->getProperties()
            ->setCreator($xlsCreador)
            ->setLastModifiedBy($xlsCreador)
            ->setTitle($xlsTitle)
            ->setSubject($xlsTitle)
            ->setDescription($xlsTitle)
            ->setKeywords($xlsCategory)
            ->setCategory($xlsCategory);

        $objWorkSheet = $objPHPExcel->getActiveSheet();;
        //$objPHPExcel->createSheet(0);
        $objWorkSheet->setTitle('Starsoft')
            ->setCellValue('A1', 'CTA CONTABLE')
            ->setCellValue('B1', 'AÑO Y MES PROCESO')
            ->setCellValue('C1', 'SUBDIARIO')
            ->setCellValue('D1', 'COMPROBANTE')
            ->setCellValue('E1', 'FECHA DOCUMENTO')
            ->setCellValue('F1', 'TIPO ANEXO')
            ->setCellValue('G1', 'CODIGO PROVEEDOR')
            ->setCellValue('H1', 'TIPO DOCUMENTO')
            ->setCellValue('I1', 'NRO DOCUMENTO')
            ->setCellValue('J1', 'FECHA VENCIMIENTO')
            ->setCellValue('K1', 'IGV')
            ->setCellValue('L1', 'TASA IGV')
            ->setCellValue('M1', 'IMPORTE')
            ->setCellValue('N1', 'CONV')
            ->setCellValue('O1', 'FECHA REGISTRO')
            ->setCellValue('P1', 'TIPO CAMBIO')
            ->setCellValue('Q1', 'GLOSA')
            ->setCellValue('R1', 'DESTINO')
            ->setCellValue('S1', 'PORC OPE MIXTA')
            ->setCellValue('T1', 'VALOR CIF')
            ->setCellValue('U1', 'TIPO DOC REF')
            ->setCellValue('V1', 'NRO DOC REF')
            ->setCellValue('W1', 'CENTRO DE COSTOS')
            ->setCellValue('X1', 'DETRACCION')
            ->setCellValue('Y1', 'NRO DOC DETRACCION')
            ->setCellValue('Z1', 'FECHA DETRACCION')
            ->setCellValue('AA1', 'FECHA DOC REF')
            ->setCellValue('AB1', 'GLOSA MOVIMIENTO')
            ->setCellValue('AC1', 'DOCUMENTO ANULADO')
            ->setCellValue('AD1', 'IGV POR APLICAR')
            ->setCellValue('AE1', 'CODIGO DETRACCION')
            ->setCellValue('AF1', 'IMPORTACION')
            ->setCellValue('AG1', 'DEBE / HABER')
            ->setCellValue('AH1', 'TASA DETRACCION')
            ->setCellValue('AI1', 'IMPORTE DETRACCION')
            ->setCellValue('AJ1', 'NRO FILE')
            ->setCellValue('AK1', 'OTROS TRIBUTOS')
            ->setCellValue('AL1', 'IMP BOLSA');

        $objWorkSheet->getColumnDimension('A')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('B')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('C')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('D')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('E')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('F')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('G')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('H')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('I')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('J')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('K')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('L')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('M')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('N')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('O')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('P')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('Q')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('R')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('S')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('T')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('U')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('V')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('W')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('X')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('Y')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('Z')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AA')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AB')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AC')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AD')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AE')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AF')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AG')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AH')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AI')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AJ')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AK')->setAutoSize(true);
        $objWorkSheet->getColumnDimension('AL')->setAutoSize(true);

        $rowsIni = 2;

        $arrayDetalle = [];

        $cuentaContable = 12345678;
        $subdiario = '04';
        $i = 1; //0001
        $tipoAnexo = '03';

        foreach ($rsDocumentos as $key => $documento) {

            $serie = $documento['dcu_serie'];
            $correlativo = $documento['dcu_numero'];

            $arrayDetalle[] = [];

            //$arrayDetalle[] = $cuentaContable;

            $objWorkSheet->setCellValue('A' . $rowsIni, $cuentaContable);
            $objWorkSheet->setCellValue('B' . $rowsIni, (new DateTime($documento['dcu_fecha_emision']))->format('Ym'));
            $objWorkSheet->setCellValue('C' . $rowsIni, $subdiario);
            $objWorkSheet->setCellValue('D' . $rowsIni, str_pad($i, 4, '0', STR_PAD_LEFT));
            $objWorkSheet->setCellValue('E' . $rowsIni, (new DateTime($documento['dcu_fecha_emision']))->format('d/m/y'));
            $objWorkSheet->setCellValue('F' . $rowsIni, $tipoAnexo);
            $objWorkSheet->setCellValue('G' . $rowsIni, $documento['dcu_rte_numero']);
            $objWorkSheet->setCellValue('H' . $rowsIni, "SERVICIO");
            $objWorkSheet->setCellValue('I' . $rowsIni, $documento['dcu_serie_numero']);
            $objWorkSheet->setCellValue('J' . $rowsIni, $documento['dcu_fecha_vencimiento']);
            $objWorkSheet->setCellValue('K' . $rowsIni, $documento['dcu_monto_porcentaje_igv']);
            $objWorkSheet->setCellValue('L' . $rowsIni, $documento['dcu_porcentaje_igv']);
            $objWorkSheet->setCellValue('M' . $rowsIni, $documento['dcu_importe_neto']);

            //$arrayDetalle[] = (new DateTime($documento['dcu_fecha_emision']))->format('Ym');
            //$arrayDetalle[] = $subdiario;
            //$arrayDetalle[] = str_pad($i, 4, '0', STR_PAD_LEFT);

            //$arrayDetalle[] = (new DateTime($documento['dcu_fecha_emision']))->format('d/m/y');

            //$arrayDetalle[] = $tipoAnexo;

            //Si no hay ruc emisor, qué se colocará por defecto?
            //$arrayDetalle[] = $documento['dcu_rte_numero'];


            //http://www.erp.snx:7777/adminer481.php?mssql=172.16.1.3&username=sa&db=044BDCONTABILIDAD&ns=dbo&select=TIPOS_DE_DOCUMENTOS
            //ws_dcn_tipo_documento
            $arrayDetalle[] = '';

            //Máximo 21 caracteres
            $arrayDetalle[] = $serie . ' ' . $correlativo;
            $arrayDetalle[] = (new DateTime($documento['dcu_fecha_vencimiento']))->format('d/m/Y');
			$rowsIni++;
            $i++;
        }

        $fechaGeneracion = new DateTime();
        $nombreXlsx = 'C_nombrearchivo' . $fechaGeneracion->format('U').'.xlsx';
        //$objPHPExcel->setActiveSheetIndex(0);//Parancaratucumicuaro
        /*header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $rsDocumentoSunat['dcs_nombre_archivo_xml'] . '"');
        header('Content-Transfer-Encoding: binary');
        header('Cache-Control: must-revalidate');
        header('Content-Length: ' . filesize(constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumentoSunat['dcs_emp_id']) . '/' . 'dcn_' . $rsDocumentoSunat['dcs_dcu_id'] . '_' . $rsDocumentoSunat['dcs_nombre_archivo_xml']));

        try {
            $page = file_get_contents(constant('DIR_DOCUMENTOS_EMP_FILES_' . $rsDocumentoSunat['dcs_emp_id']) . '/' . 'dcn_' . $rsDocumentoSunat['dcs_dcu_id'] . '_' . $rsDocumentoSunat['dcs_nombre_archivo_xml']);
            echo $page;
            header('Set-Cookie: fileDownload=true; path=/');
        } catch (Exception $e) {
            header('Set-Cookie: fileDownload=false; path=/');
        }
        exit();*/
        
        
        
        header("Content-type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
	    //mime type
	    header('Content-Disposition: attachment;filename="' . $nombreXlsx . '"');
	    //tell browser what's the file name
	    header('Cache-Control: max-age=0');
	    //no cache
	    //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
	    //if you want to save it as .XLSX Excel 2007 format
	    //force user to download the Excel file without writing it to server's HD
	    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
	    $objWriter->save('php://output');
       
        exit();

    }

    public function ListadoItem(){

        header('Content-Type: application/json');

        $callback = $_GET['callback'];

        $tblDcnDocumentoItem = new Documentos_Ds_DcnDocumentoItem();

        $rsListado = $tblDcnDocumentoItem->Listado($_POST, $_GET['q']);

        if($_GET['q']){

            echo json_encode(['data' => $rsListado['rs'], 'count' => $rsListado['total'] ]);
            exit();

        }
            
        echo $callback . '(' . json_encode(['data' => $rsListado['rs'], 'count' => $rsListado['total'] ]) . ')';
            
    }

    public function SeleccionarItem(){
		
		header('Content-Type: application/json');

        $tblDcnDocumentoItem = new Documentos_Ds_DcnDocumentoItem();
		
		$rsDatos = $tblDcnDocumentoItem->Listado($_POST, []);

		echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'datos' => $rsDatos['rs'][0]]);
		exit();
		
	}

    public function RegistroItem(){

        header('Content-Type: application/json');

        $datos = json_decode($_POST['datos']);

        $tblDcnDocumentoItem = new Documentos_Ds_DcnDocumentoItem();

        $id = 'dcu_item_id';

        try{

            if($datos->$id != ""){

				$update = $tblDcnDocumentoItem->update((array)$datos, ['conditions' => $id.' = ?', 'bind' => [$datos->$id]]);

				if(!$update){
                    
                    echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
                    exit();

				}

               echo json_encode(['status' => 2, 'success' => 'Actualización realizado']);
               exit();
			
			}

            unset($datos->$id);
			
			$register = $tblDcnDocumentoItem->insert((array)$datos);

			if(!$register){

				echo json_encode(['status' => 1, 'error' => 'Hubo un error al registrar los datos.']);
				exit();

			}

            echo json_encode(['status' => 2, 'success' => 'Registro Realizado']);
            exit();


        } catch (\Exception $e) {
			
			$this->ManejoErrores($e);
			
		}

    }

    public function CambiarEstado(){

        header('Content-Type: application/json');

        $tblDcnDocumentoItem = new Documentos_Ds_DcnDocumentoItem();

        $update = $tblDcnDocumentoItem->update(['dcu_item_estado' => ($_POST['estado'] == "true") ? 'Activo' : 'Inactivo'], ['conditions' => 'dcu_item_id = ?', 'bind' => [$_POST['id']]]);

        if(!$update){
            
            echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar los datos.']);
            exit();
        }

        echo json_encode(['status' => 2, 'success' => 'Actualización realizado']);

    }

    private function ManejoErrores($e){
		
		if ($e->getCode() == 23000) { // error de duplicidad
		
			if (strpos($e->errorInfo[2], 'Duplicate entry') !== false) { // Extraer la columna del mensaje de error
			
				preg_match("/for key '([^']+)'/", $e->errorInfo[2], $matches);
				
				if (isset($matches[1])) {
					
					echo json_encode(['status' => 1, 'error' => 'Error de Duplicidad', 'field' => $matches[1] ]);
					exit();
						
				}
			}
			
		} else {
				
			json_encode(['status' => 1, 'error' => 'Error Desconocido: '.$e->errorInfo[2]]);
			exit();
				
		}
		
	}
}
