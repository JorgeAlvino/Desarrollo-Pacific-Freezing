<?php

class Fondos_Fe_Svc_ProcesosListadoFondos
{
    public function contenidoDesaprobarFondo()
    {
        (new Fondos_Fe_Wgt_ContenidoDesaprobarFondo())->render();
    }

    public function contenidoCancelarFondo()
    {
        (new Fondos_Fe_Wgt_ContenidoCancelarFondo())->render();
    }

    public function contenidoFormatearFondo()
    {
        (new Fondos_Fe_Wgt_ContenidoFormatearFondo())->render();
    }

    public function listadoFondos()
    {
        $callback = $_GET['callback'];

        if ($_POST['params'] != '') {
            $_SESSION['mod_fondos']['listado_fondos']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }

        //$tblUsuario = new Usuarios_Ds_Usuario();
        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblFondo = new Fondos_Ds_Fondo();
        $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();
        $tblUsuarioEmpresaLocalidadModuloPermiso = new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso();  // Tabla ws_usuario_empresa_localidad_modulo_permiso
        
        $tipoUsuario = ($_SESSION[FE_USER_SESSION]['usu_nuevo_permiso'] == 1) ? $tblUsuarioEmpresaLocalidadModuloPermiso->getTipoUsuarioNuevo(MOD_SUB_LISTADO_FONDOS) : (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_FONDOS);  // Condicion para obtener el tipo de usuario
        
        //$rsFondos = $tblFondo->getListadoFondos($params,$tipoUsuario);
        // Obtengo el tipo de usuario
        //$tblUsuario = new Usuarios_Ds_Usuario();
        //$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        /*if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_FONDOS);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_FONDOS);
        }*/
        
        /*if ($_SESSION[FE_USER_SESSION]['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_FONDOS);
        } elseif ($_SESSION[FE_USER_SESSION]['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_FONDOS);
        }*/

       if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == 1) {
            $rsFondos = $tblFondo->getListadoFondosOperador($params);
        } elseif ($tipoUsuario == ID_USUARIO_ADMINISTRADOR || $tipoUsuario == ID_USUARIO_FINANCIERO) {
            $rsFondos = $tblFondo->getListadoFondosAdministrador($params);
        }

        // Obtengo la lista de dependientes
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_FONDOS);

        $listaPersonaUsuario = array();

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaPersonaUsuario[] = $item['usu_id'];
            }
        }

        $listaFondos = array();

        if (count($rsFondos['rs']) > 0) {
            foreach ($rsFondos['rs'] as $key => $item) {
                $estado = '';

                $tool = '<a id="tool' . $item['fon_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['fon_id'] . '">';

                $tool .= '<li class="mdl-menu__item"><a class="" data-idfondo="' . $item['fon_id'] . '" href="#fondos/ver-fondo/' . $item['fon_id'] . '"><i class="material-icons">assignment</i> <span>Ver fondo</span></a></li>';

                if ($item['fon_estado'] == FONDO_ESTADO_ID_REGISTRADA) {
                    $estado = FONDO_ESTADO_FORMAT_REGISTRADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR || $tipoUsuario == ID_USUARIO_FINANCIERO) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['fon_usu_id_creador']) // SI ES EL USUARIO QUE REGISTRÓ EL FONDO
                        {
                            $tool .= '<li class="mdl-menu__item"><a class="" data-idfondo="' . $item['fon_id'] . '" href="#fondos/modificar-fondo/' . $item['fon_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a class="LF_linkIngresarFondo" data-idfondo="' . $item['fon_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a class="LF_linkEliminarFondo" data-idfondo="' . $item['fon_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                        }
                    }
                } elseif ($item['fon_estado'] == FONDO_ESTADO_ID_INGRESADO) {
                    $estado = FONDO_ESTADO_FORMAT_INGRESADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR || $tipoUsuario == ID_USUARIO_FINANCIERO) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['fon_usu_id_creador']) { // SI ES EL USUARIO QUE REGISTRÓ EL FONDO
                            if (in_array($item['fon_usu_id_creador'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE SI MISMO
                                $tool .= '<li class="mdl-menu__item"><a class="" data-idfondo="' . $item['fon_id'] . '" href="#fondos/modificar-fondo/' . $item['fon_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar</span></a></li>';
                                if ($item['fon_fot_id'] != 3) { //Fondo reposición
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LF_linkAprobarFondo" data-idfondo="' . $item['fon_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LF_linkDesaprobarFondo" data-idfondo="' . $item['fon_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                                $tool .= '<li class="mdl-menu__item"><a class="LF_linkEliminarFondo" data-idfondo="' . $item['fon_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                            }
                        } elseif (in_array($item['fon_usu_id_creador'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                            if ($item['fon_fot_id'] != 3) { //Fondo reposición
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LF_linkAprobarFondo" data-idfondo="' . $item['fon_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LF_linkDesaprobarFondo" data-idfondo="' . $item['fon_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                            } else {
                                $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
                                $rsFondoDetalle = $tblFondoDetalle->getFondoItems($item['fon_id']);
                                $aprobados = 0;
                                foreach ($rsFondoDetalle as $key => $detalle) {
                                    if ($detalle['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                                        if (in_array($detalle['dcu_estado'], [DCN_DOCUMENTO_ESTADO_ID_APROBADO, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO])) {
                                            $aprobados++;
                                        }
                                    } else {
                                        if (in_array($detalle['dcu_estado'], [DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO])) {
                                            $aprobados++;
                                        }
                                    }
                                }
                                if ($aprobados == count($rsFondoDetalle)) {
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LF_linkAprobarFondo" data-idfondo="' . $item['fon_id'] . '"><i class="material-icons">check_circle</i> <span>Aprobar</span></a></li>';
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="LF_linkDesaprobarFondo" data-idfondo="' . $item['fon_id'] . '"><i class="material-icons">cancel</i> <span>Desaprobar</span></a></li>';
                                }
                            }
                        }
                    }
                } elseif ($item['fon_estado'] == FONDO_ESTADO_ID_APROBADO) {
                    $estado = FONDO_ESTADO_FORMAT_APROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_OPERADOR) {
                        if ($item['fon_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) { // SI ES EL USUARIO QUE REGISTRÓ EL FONDO
                            if ($item['fon_fot_id'] != 3) { //Fondo reposición
                                if (($tblFondoRendicionArchivo->getTotalArchivosAdjuntos($item['fre_id']))['numero_items'] != 0 && $item['fon_sustento_terminado'] == 0) {
                                    $tool .= '<li class="mdl-menu__item"><a class="" data-idfondo="' . $item['fon_id'] . '" href="#fondos/modificar-fondo/' . $item['fon_id'] . '"><i class="material-icons">add_box</i> <span>Sustentar</span></a></li>';
                                }
                            }
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LF_linkCancelarFondo" data-idfondo="' . $item['fon_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
                        } elseif (in_array($item['fon_usu_id_creador'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                            if ($item['fon_nuevo'] != 1) {
                                $tool .= '<li class="mdl-menu__item"><a class="" data-idfondo="' . $item['fon_id'] . '" href="#fondos/modificar-fondo/' . $item['fon_id'] . '"><i class="material-icons">add_box</i> <span>Revisar</span></a></li>';
                            }
                        }
                    } elseif ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
                        if ($item['pfp_id'] == ID_FORMA_PAGO_EFECTIVO) {
                            $tool .= '<li class="mdl-menu__item"><a class="" data-idrendicion="' . $item['fre_id'] . '" href="#fondos/modificar-rendicion/' . $item['fre_id'] . '"><i class="material-icons">spellcheck</i> <span>Atender</span></a></li>';

                            if ($item['fon_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) { // SI ES EL USUARIO QUE REGISTRÓ EL FONDO
                                if ($item['fon_fot_id'] != 3) { //Fondo reposición
                                    if ($item['fon_fot_id'] != 3) { //Fondo reposición
                                        if (($tblFondoRendicionArchivo->getTotalArchivosAdjuntos($item['fre_id']))['numero_items'] != 0 && $item['fon_sustento_terminado'] == 0) {
                                            $tool .= '<li class="mdl-menu__item"><a class="" data-idfondo="' . $item['fon_id'] . '" href="#fondos/modificar-fondo/' . $item['fon_id'] . '"><i class="material-icons">add_box</i> <span>Sustentar</span></a></li>';
                                        }
                                    }
                                }
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LF_linkCancelarFondo" data-idfondo="' . $item['fon_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
                            }
                        } else {
                            if ($item['fon_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) { // SI ES EL USUARIO QUE REGISTRÓ EL FONDO
                                if ($item['fon_fot_id'] != 3) { //Fondo reposición
                                    if ($item['fon_fot_id'] != 3) { //Fondo reposición
                                        if (($tblFondoRendicionArchivo->getTotalArchivosAdjuntos($item['fre_id']))['numero_items'] != 0 && $item['fon_sustento_terminado'] == 0) {
                                            $tool .= '<li class="mdl-menu__item"><a class="" data-idfondo="' . $item['fon_id'] . '" href="#fondos/modificar-fondo/' . $item['fon_id'] . '"><i class="material-icons">add_box</i> <span>Sustentar</span></a></li>';
                                        }
                                    }
                                }
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LF_linkCancelarFondo" data-idfondo="' . $item['fon_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['fon_estado'] == FONDO_ESTADO_ID_EN_PROCESO) {
                    $estado = FONDO_ESTADO_FORMAT_EN_PROCESO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-orange-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_OPERADOR) {
                        if ($item['fon_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) { // SI ES EL USUARIO QUE REGISTRÓ EL FONDO
                            if ($item['fon_fot_id'] != 3) { //Fondo reposición
                                $tool .= '<li class="mdl-menu__item"><a class="" data-idfondo="' . $item['fon_id'] . '" href="#fondos/modificar-fondo/' . $item['fon_id'] . '"><i class="material-icons">add_box</i> <span>Sustentar</span></a></li>';
                            }
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="LF_linkCancelarFondo" data-idfondo="' . $item['fon_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
                        } elseif (in_array($item['fon_usu_id_creador'], $listaPersonaUsuario)) { // SI EL USUARIO ES SUPERVISOR DE OTROS USUARIOS
                            if ($item['fon_nuevo'] != 1) {
                                $tool .= '<li class="mdl-menu__item"><a class="" data-idfondo="' . $item['fon_id'] . '" href="#fondos/modificar-fondo/' . $item['fon_id'] . '"><i class="material-icons">add_box</i> <span>Revisar</span></a></li>';
                            }
                        }
                    } elseif ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
                        if ($item['pfp_id'] == ID_FORMA_PAGO_EFECTIVO) {
                            $tool .= '<li class="mdl-menu__item"><a class="" data-idrendicion="' . $item['fre_id'] . '" href="#fondos/modificar-rendicion/' . $item['fre_id'] . '"><i class="material-icons">spellcheck</i> <span>Atender</span></a></li>';

                            if ($item['fon_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) { // SI ES EL USUARIO QUE REGISTRÓ EL FONDO
                                if ($item['fon_fot_id'] != 3) { //Fondo reposición
                                    $tool .= '<li class="mdl-menu__item"><a class="" data-idfondo="' . $item['fon_id'] . '" href="#fondos/modificar-fondo/' . $item['fon_id'] . '"><i class="material-icons">add_box</i> <span>Sustentar</span></a></li>';
                                }
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LF_linkCancelarFondo" data-idfondo="' . $item['fon_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
                            }
                        } else {
                            if ($item['fon_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) { // SI ES EL USUARIO QUE REGISTRÓ EL FONDO
                                if ($item['fon_fot_id'] != 3) { //Fondo reposición
                                    $tool .= '<li class="mdl-menu__item"><a class="" data-idfondo="' . $item['fon_id'] . '" href="#fondos/modificar-fondo/' . $item['fon_id'] . '"><i class="material-icons">add_box</i> <span>Sustentar</span></a></li>';
                                }
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="LF_linkCancelarFondo" data-idfondo="' . $item['fon_id'] . '"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
                            }
                        }
                    }
                } elseif ($item['fon_estado'] == FONDO_ESTADO_ID_DESAPROBADO) {
                    $estado = FONDO_ESTADO_FORMAT_DESAPROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                    if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
                        if ($_SESSION[FE_USER_SESSION]['usu_id'] == $item['fon_usu_id_creador']) // SI ES EL USUARIO QUE REGISTRÓ EL FONDO
                        {
                            $tool .= '<li class="mdl-menu__item"><a class="" data-idfondo="' . $item['fon_id'] . '" href="#fondos/modificar-fondo/' . $item['fon_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a class="LF_linkIngresarFondo" data-idfondo="' . $item['fon_id'] . '" href="#"><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a class="LF_linkEliminarFondo" data-idfondo="' . $item['fon_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                        }
                    }
                } elseif ($item['fon_estado'] == FONDO_ESTADO_ID_COMPLETADO) {
                    $estado = FONDO_ESTADO_FORMAT_COMPLETADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-turquoise-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['fon_estado'] == FONDO_ESTADO_ID_CANCELADO) {
                    $estado = FONDO_ESTADO_FORMAT_CANCELADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['fon_estado'] == 7) {
                    $estado = FONDO_ESTADO_FORMAT_APROBADO;
                    $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                }

                //Tipo de fondo
                $tipoFondo = $item['fot_nombre'];

                // Prioridades
                if ($item['pri_id'] == 1) { // Normal
                    $estado = 'NORMAL';
                    $tplPrioridad = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['pri_id'] == 2) { // Urgencia
                    $estado = 'URGENCIA';
                    $tplPrioridad = '<div class="mdl-status-box mdl-color-violet-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['pri_id'] == 3) { // Emergencia
                    $estado = 'EMERGENCIA';
                    $tplPrioridad = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                }

                $dineroEntregado = $item['tim_simbolo'] . '0.00';
                if ($item['fon_nuevo'] == 1) {
                    $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();
                    $dineroEntregado = $tblFondoRendicionArchivo->getSumatoriaArchivosAdjuntos($item['fre_id']);
                    if ($dineroEntregado == 0) {
                        $dineroEntregado = $item['tim_simbolo'] . '0.00';
                    } else {
                        $dineroEntregado = $dineroEntregado['monto_total_simbolo'];
                    }

                    $item['sumatoria_real'] = $item['tim_simbolo'] . '0.00';
                    $item['sumatoria_sustentado'] = 0;

                    if ($item['fot_id'] != 3) {
                        $totalMontoDocumentos = 0;
                        $tblFondo = new Fondos_Ds_Fondo();
                        $rsFondoSustento = $tblFondo->getFondoSustento($item['fon_id']);
                        foreach ($rsFondoSustento as $documento) {
                            $item['sumatoria_sustentado'] += $documento['importe'];
                            if ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                                $totalMontoDocumentos += $documento['importe'];
                            }
                        }
                        $item['sumatoria_real'] = $item['tim_simbolo'] . number_format($totalMontoDocumentos, 2, '.', ',');
                    }

                    $item['sumatoria_estimado'] = $item['tim_simbolo'] . " " . number_format(($tblFondo->getNumeroSumatoriaItemsFondoNuevo($item['fon_id']))['importe_sumado'], 2, '.', ',');
                    $item['sumatoria_sustentado'] = $item['tim_simbolo'] . " " . number_format($item['sumatoria_sustentado'], 2, '.', ',');

                    if ($item['fot_id'] == 3) {
                        $item['sumatoria_sustentado'] = $item['sumatoria_estimado'];
                        $item['sumatoria_real'] = $dineroEntregado;
                    }
                }

                //Motivo del fondo
                if ($item['fon_motivo'] != null) {
                    $tplMotivoFondo = '
                    <div id="' . $item['fon_motivo'] . '" class="icon material-icons">mail</div>
                    <div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="' . $item['fon_motivo'] . '">
                        ' . $item['fon_motivo'] . '
                    </div>';
                } else {
                    $tplMotivoFondo = '';
                }

                $tool .= '</ul>';

                $listaFondos[] = [
                    'tool'                  => $tool,
                    'idfondo'               => $item['fon_id'],
                    'estado'                => $estado,
                    'tipo_fondo'            => $tipoFondo,
                    'tpl_estado'            => $tplEstado,
                    'tipo_fondo'            => $item['fot_nombre'],
                    'tpl_prioridad'         => $tplPrioridad,
                    'codigo'                => $item['fon_codigo'],
                    'tipo_pago'             => $item['ptp_nombre'],
                    'forma_pago'            => $item['pfp_nombre'],
                    'numero_items'          => $item['numero_items'],
                    'sumatoria_estimado'    => $item['sumatoria_estimado'],
                    'sumatoria_entregado'   => $dineroEntregado,
                    'sumatoria_real'        => $item['sumatoria_real'],
                    'sumatoria_sustentado'  => $item['sumatoria_sustentado'],
                    'empresa'               => $item['emp_abreviatura'],
                    'localidad'             => $item['loc_nombre'],
                    'area'                  => ucwords(mb_strtolower($item['ema_area'])),
                    'periodo'               => $item['prd_periodo'],
                    'semana'                => $item['pdi_numero'],
                    'f_registro'            => $item['fon_fecha_registro'],
                    'h_registro'            => $item['fon_hora_registro'],
                    'motivo_fondo'          => $item['fon_motivo'],
                    'tpl_motivo_fondo'      => $tplMotivoFondo,
                    'creador'				=> $item['creador']
                ];
            }
        }

        $response = array('data' => $listaFondos, 'count' => $rsFondos['total']);

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function listadoFondoDetalle()
    {
        $callback = $_GET['callback'];
        $idFondo = $_POST['idFondo'];

        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
        $rsFondoDetalle = $tblFondoDetalle->getFondoItems($idFondo);

        $listadoFondoDetalle = [];

        if (count($rsFondoDetalle) > 0) {
            foreach ($rsFondoDetalle as $item) {
                if ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_REGISTRADA) {
                    $estado = FONDO_DETALLE_ESTADO_FORMAT_REGISTRADA;
                    $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_INGRESADO) {
                    $estado = FONDO_DETALLE_ESTADO_FORMAT_INGRESADO;
                    $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_APROBADO) {
                    $estado = FONDO_DETALLE_ESTADO_FORMAT_APROBADO;
                    $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_DESAPROBADO) {
                    $estado = FONDO_DETALLE_ESTADO_FORMAT_DESAPROBADO;
                    $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_EN_PROCESO) {
                    $estado = FONDO_DETALLE_ESTADO_FORMAT_EN_PROCESO;
                    $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
                } elseif ($item['fod_estado'] == FONDO_DETALLE_ESTADO_ID_COMPLETADO) {
                    $estado = FONDO_DETALLE_ESTADO_FORMAT_COMPLETADO;
                    $tplEstadoItemFondo = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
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

                if ($item['fon_pfp_id'] == 1) // FONDO EN EFECTIVO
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

                $rsFondo = (array) (new R())->get(TBL_FONDO, 'fon_id', $idFondo);
                $fondoNuevo = 0;
                if ($rsFondo['fon_nuevo'] == 1) {
                    $fondoNuevo = 1;
                }

                $listadoFondoDetalle[] = [
                    'idfondodetalle'            => $item['fod_id'],
                    'tpl_estado_item_fondo'     => $tplEstadoItemFondo,
                    'tpl_estado_item_rendicion' => $tplEstadoItemRendicion,
                    'tpl_motivo_registro'       => $tplMotivoRegistro,
                    'tpl_motivo_cancelacion'    => $tplMotivoCancelacion,
                    'motivo'                    => $item['fod_motivo'],
                    'monto_estimado'            => $item['fod_monto_estimado'],
                    'monto_real'                => $item['dcu_importe'],
                    'tipo_documento'            => $item['tdo_nombre'],
                    'ruc_proveedor'             => $item['dcu_rte_numero'],
                    'nombre_proveedor'          => $item['dcu_rte_nombre'],
                    'serie_numero'              => $item['dcu_serie_numero'],
                ];
            }
        }

        $response = ['data' => $listadoFondoDetalle, 'count' => count($listadoFondoDetalle), 'nuevo' => $fondoNuevo];

        echo $callback . '(' . json_encode($response) . ')';
    }

    public function ingresarFondo()
    {
        header('Content-Type: application/json');

        $idFondo = $_POST['idFondo'];

        if ($idFondo != '') {
            $tblFondo = new Fondos_Ds_Fondo();
            $tblFondo->actualizarEstado($idFondo, FONDO_ESTADO_ID_INGRESADO);
        }

        echo json_encode(['status' => 2]);
    }

    public function aprobarFondo()
    {
        header('Content-Type: application/json');

        $idFondo = $_POST['idFondo'];

        if ($idFondo != '') {
            $tblFondo = new Fondos_Ds_Fondo();
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

            $rsFondo = $tblFondo->getRow(['fon_id' => $idFondo]);

            if ($rsFondo['fon_pfp_id'] == 1) { // SI EL FONDO SOLICITADO ES EN EFECTIVO
                $fechaRegistro = new DateTime();
                // GENERA RENDICIÓN
                $tblPeriodo = new Main_Ds_Periodo();
                $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
                $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
                $tblFondoRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();

                $fondoRendicion = $tblFondoRendicion->getRow(['fre_fon_id' => $idFondo, 'fre_eliminado' => 0]);
                if ($fondoRendicion === false) {
                    $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsFondo['fon_pdi_id']]);
                    $rsPeriodo = $tblPeriodo->getRow(['prd_id' => $rsPeriodoSemanaIso['pdi_prd_id']]);
                    $correlativo = $tblFondoRendicion->getCorrelativo($rsFondo['fon_emp_id'], $rsFondo['fon_prd_id']);
                    $codigoFondoRendicion = $rsPeriodo['prd_periodo'] . '-' . 'R' . str_pad((int)$correlativo + 1, 5, "0", STR_PAD_LEFT);

                    $dataFondoRendicion = [
                        'fre_fon_id'            => $idFondo,
                        'fre_emp_id'            => $rsFondo['fon_emp_id'],
                        'fre_loc_id'            => $rsFondo['fon_loc_id'],
                        'fre_ema_id'            => $rsFondo['fon_ema_id'],
                        'fre_prd_id'            => $rsFondo['fon_prd_id'],
                        'fre_pdi_id'            => $rsFondo['fon_pdi_id'],
                        'fre_correlativo'       => $correlativo + 1,
                        'fre_codigo'            => $codigoFondoRendicion,
                        'fre_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'fre_hora_registro'     => $fechaRegistro->format('H:i:s'),
                        'fre_usu_id_creador'    => $rsFondo['fon_usu_id_creador'],
                        'fre_prs_id_creador'    => $rsFondo['fon_prs_id_creador'],
                        'fre_estado'            => FONDO_RENDICION_ESTADO_ID_REGISTRADO
                    ];

                    $idFondoRendicion = $tblFondoRendicion->insert($dataFondoRendicion);

                    if ($idFondoRendicion !== FALSE) {
                        $rsFondoDetalle = $tblFondoDetalle->getAll(['fod_fon_id' => $idFondo, 'fod_eliminado' => 0]);

                        foreach ($rsFondoDetalle as $itemFondo) {
                            $dataFondoRendicionDetalle = [
                                'frd_fre_id'                => $idFondoRendicion,
                                'frd_fod_id'                => $itemFondo['fod_id'],
                                'frd_monto_entregado'       => NULL,
                                'frd_comentario_entregado'  => NULL,
                                'frd_monto_devuelto'        => NULL,
                                'frd_comentario_devuelto'   => NULL,
                                'frd_fecha_registro'        => $fechaRegistro->format('Y-m-d'),
                                'frd_hora_registro'         => $fechaRegistro->format('H:i:s'),
                                'frd_usu_id_creador'        => $itemFondo['fod_usu_id_creador'],
                                'frd_prs_id_creador'        => $itemFondo['fod_prs_id_creador'],
                                'frd_estado'                => 0 // REGISTRADO
                            ];

                            $tblFondoRendicionDetalle->insert($dataFondoRendicionDetalle);
                        }
                    }

                    if ($rsFondo['fon_nuevo'] == 1) {
                        $tblFondoRendicion->update(['fre_nuevo_fondo' => 1], ['conditions' => 'fre_id = ?', 'bind' => [$idFondoRendicion]]);
                    }

                    //Si es fondo reembolso, ocultar su rendición
                    /* if ($rsFondo['fon_fot_id'] == 3) {
                        $tblFondoRendicion->update(['fre_eliminado' => 1], ['conditions' => 'fre_id = ?', 'bind' => [$idFondoRendicion]]);
                    } */
                }
                $tblFondo->actualizarEstado($idFondo, FONDO_ESTADO_ID_APROBADO);
            } elseif ($rsFondo['fon_pfp_id'] == 2 || $rsFondo['fon_pfp_id'] == 3) { // SI EL FONDO SOLICITADO ES EN TRANSFERENCIA O CHEQUE
                $tblFondo->actualizarEstado($idFondo, FONDO_ESTADO_ID_APROBADO);
            } else {
                print_r('Error al aprobar');
                exit();
            }
        }

        echo json_encode(['status' => 2]);
    }

    public function desaprobarFondo()
    {
        header('Content-Type: application/json');

        $idFondo = $_POST['LF_idFondo'];
        $motivo = $_POST['LF_motivo'];

        if ($idFondo != '') {
            if ($motivo == '') {
                $error['LF_motivo'] = 'Ingrese un motivo.';
            }

            if (count($error) > 0) {
                echo json_encode(['status' => 1, 'error' => $error]);
                exit();
            }

            $tblFondo = new Fondos_Ds_Fondo();
            $tblFondo->actualizarEstado($idFondo, FONDO_ESTADO_ID_DESAPROBADO, $motivo);

            $rsFondo = $tblFondo->getRow(['fon_id' => $idFondo]);
            if ($rsFondo['fon_fot_id'] == 3) {
                $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
                $rsFondoDetalle = $tblFondoDetalle->getAll(['fod_fon_id' => $idFondo]);
                foreach ($rsFondoDetalle as $fondoDetalle) {
                    $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
                    $documento = $tblDcnDocumento->getRow(['dcu_fod_id' => $fondoDetalle['fod_id'], 'dcu_fondo_nuevo' => 1, 'dcu_version' => 1]);
                    $motivo = "Fondo desaprobado: " . $motivo;
                    $tblDcnDocumento->actualizarEstado($documento['dcu_id'], DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO, $motivo);
                }
            }

            echo json_encode(['status' => 2]);
        }
    }

    public function cancelarFondo()
    {
        header('Content-Type: application/json');

        $idFondo = $_POST['LF_idFondo'];
        $motivo = $_POST['LF_motivo'];

        if ($idFondo != '') {
            $tblFondo = new Fondos_Ds_Fondo();

            $rsFondoItemsEnProceso = $tblFondo->getFondoItemsEnProceso($idFondo);

            if ($motivo == '') {
                $error['LF_motivo'] = 'Ingrese un motivo.';
            }
            if ($rsFondoItemsEnProceso['numero_items'] > 0) {
                $error['error_items_en_proceso'] = 'No se puede cancelar el fondo, debido a que el fondo tiene items que están sustentados.';
            }

            if (count($error) > 0) {
                echo json_encode(['status' => 1, 'error' => $error]);
                exit();
            }

            $tblFondo->actualizarEstado($idFondo, FONDO_ESTADO_ID_CANCELADO, $motivo);

            $rsFondo = $tblFondo->getRow(['fon_id' => $idFondo]);

            if ($rsFondo['fon_nuevo'] == 1) {
                $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

                if ($rsFondo['fon_fot_id'] == 3) {
                    $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
                    $rsFondoDetalle = $tblFondoDetalle->getAll(['fod_fon_id' => $idFondo]);
                    foreach ($rsFondoDetalle as $fondoDetalle) {
                        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
                        $documento = $tblDcnDocumento->getRow([
                            'dcu_fod_id'        => $fondoDetalle['fod_id'],
                            'dcu_fondo_nuevo'   => 1,
                            'dcu_version'       => 1,
                        ]);
                        $tblDcnDocumento->update(['dcu_eliminado' => 1], ['conditions' => 'dcu_id = ?', 'bind' => [$documento['dcu_id']]]);
                    }
                }
            }

            echo json_encode(['status' => 2]);
        }
    }

    public function formatearFondo()
    {
        header('Content-Type: application/json');

        $idFondo = $_POST['LF_idFondo'];
        $motivo = $_POST['LF_motivo'];

        if ($idFondo != '') {
            if ($motivo == '') {
                $error['LF_motivo'] = 'Ingrese un motivo.';
            }

            if (count($error) > 0) {
                echo json_encode(['status' => STATUS_FAIL, 'error' => $error]);
                exit();
            }

            $tblFondo = new Fondos_Ds_Fondo();

            $rsFondo = $tblFondo->getRow(['fon_id' => $idFondo]);
            if ($rsFondo['fon_fot_id'] == 3) {
                $tblFondo->update([
                    'fon_estado' => FONDO_ESTADO_ID_REGISTRADA,
                ], [
                    'conditions'    => 'fon_id = ?',
                    'bind'          => [$idFondo],
                ]);

                $fechaRegistro = new DateTime();
                (new Fondos_Ds_FondoAccion())->insert([
                    'foa_fon_id'            => $idFondo,
                    'foa_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                    'foa_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                    'foa_tipo'              => FONDO_ESTADO_ID_FORMATEADO,
                    'foa_observacion'       => $motivo,
                    'foa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                    'foa_hora_registro'     => $fechaRegistro->format('H:i:s'),
                ]);

                $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
                $rsFondoDetalle = $tblFondoDetalle->getAll(['fod_fon_id' => $idFondo, 'fod_eliminado' => 0]);
                foreach ($rsFondoDetalle as $fondoDetalle) {
                    $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
                    $documento = $tblDcnDocumento->getRow(['dcu_fod_id' => $fondoDetalle['fod_id'], 'dcu_fondo_nuevo' => 1, 'dcu_version' => 1]);
                    if ($documento['dcu_estado'] != DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                        $tblDcnDocumento->formatearDocumento($documento['dcu_id']);
                    }
                }

                if ($rsFondo['fon_estado'] == FONDO_ESTADO_ID_EN_PROCESO) {
                    $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
                    $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();
                    $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_fon_id' => $idFondo]);
                    $devolverDinero = (count($tblFondoRendicionArchivo->getArchivosByRendicion($rsFondoRendicion['fre_id'])) > 0) ? true : false;
                    if ($devolverDinero) {
                        $dataFondoArchivo = [
                            'far_fon_id'            => $idFondo,
                            'far_nombre'            => $_SESSION['test']['archivo']['nombre'],
                            'far_extension'         => $_SESSION['test']['archivo']['extension'],
                            'far_fecha_registro'    => $fechaRegistro->format("Y-m-d H:i:s"),
                            'far_tipo'              => 1,
                            'far_observacion'       => $_POST['VF_observacionArchivo'],
                        ];

                        $idFondoArchivo = (new R())->insert(TBL_FONDO_ARCHIVO, $dataFondoArchivo);

                        if ($idFondoArchivo !== FALSE) {
                            @rename('/home/www/erp/data/tmp' . DS . $_SESSION['test']['archivo']['file'], '/home/www/erp/data/fondos' . DS . 'archivo_' . $idFondoArchivo . '.' . $_SESSION['test']['archivo']['extension']);
                            unset($_SESSION['test']['archivo']);
                        }
                    }
                    $tblFondoRendicion->update([
                        'rar_estado' => 0,
                    ], [
                        'conditions'    => 'rar_fre_id = ?',
                        'bind'          => [$rsFondoRendicion['fre_id']],
                    ]);
                }
            } else {
                $tblFondo->update([
                    'fon_estado' => FONDO_ESTADO_ID_REGISTRADA,
                ], [
                    'conditions'    => 'fon_id = ?',
                    'bind'          => [$idFondo],
                ]);

                $fechaRegistro = new DateTime();
                (new Fondos_Ds_FondoAccion())->insert([
                    'foa_fon_id'            => $idFondo,
                    'foa_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                    'foa_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                    'foa_tipo'              => FONDO_ESTADO_ID_FORMATEADO,
                    'foa_observacion'       => $motivo,
                    'foa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                    'foa_hora_registro'     => $fechaRegistro->format('H:i:s'),
                ]);
            }

            echo json_encode(['status' => STATUS_OK]);
            exit();
        }

        echo json_encode(['status' => STATUS_FAIL]);
        exit();
    }

    public function eliminarFondo()
    {
        header('Content-Type: application/json');

        $idFondo = $_POST['idFondo'];

        if ($idFondo != '') {
            global $scs;

            $tblFondo = new Fondos_Ds_Fondo();
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

            $tblFondo->update(['fon_eliminado' => 1], ['conditions' => 'fon_id = ?', 'bind' => [$idFondo]]);

            $scs->registrarSuceso(PROC_FONDO, $idFondo, HITO_FONDO_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

            $tblFondoDetalle->update(['fod_eliminado' => 1], ['conditions' => 'fod_fon_id = ?', 'bind' => [$idFondo]]);

            $rsFondoDetalle = $tblFondoDetalle->getAll(['fod_fon_id' => $idFondo]);

            if ($rsFondoDetalle !== FALSE) {
                $fondo = $tblFondo->getRow(['fon_id' => $idFondo]);

                foreach ($rsFondoDetalle as $item) {
                    $scs->registrarSuceso(PROC_FONDO_DETALLE, $item['fod_id'], HITO_FONDO_DETALLE_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                    if ($fondo['fon_fot_id'] == 3) { //Si el fondo es de reposición eliminar todos sus sustentos también
                        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
                        $documento = $tblDcnDocumento->getRow([
                            'dcu_fod_id'        => $item['fod_id'],
                            'dcu_fondo_nuevo'   => 1,
                            'dcu_version'       => 1,
                        ]);
                        if ($documento !== false) {
                            $tblDcnDocumento->update(['dcu_eliminado' => 1], ['conditions' => 'dcu_id = ?', 'bind' => [$documento['dcu_id']]]);
                        }
                    }
                }

                echo json_encode(['status' => 2]);
            }
        }
    }

    public function jsonEstados()
    {
        header('Content-Type: application/json');

        $jsonEstado[] = ['id' => FONDO_ESTADO_ID_REGISTRADA, 'name' => 'Registrado'];
        $jsonEstado[] = ['id' => FONDO_ESTADO_ID_INGRESADO, 'name' => 'Ingresado'];
        $jsonEstado[] = ['id' => FONDO_ESTADO_ID_APROBADO, 'name' => 'Aprobado'];
        $jsonEstado[] = ['id' => FONDO_ESTADO_ID_DESAPROBADO, 'name' => 'Desaprobado'];
        $jsonEstado[] = ['id' => FONDO_ESTADO_ID_EN_PROCESO, 'name' => 'En Proceso'];
        $jsonEstado[] = ['id' => FONDO_ESTADO_ID_COMPLETADO, 'name' => 'Completado'];
        $jsonEstado[] = ['id' => FONDO_ESTADO_ID_CANCELADO, 'name' => 'Cancelado'];

        echo json_encode($jsonEstado);
    }

    public function jsonPrioridades()
    {
        header('Content-Type: application/json');

        $jsonPrioridad[] = ['id' => 1, 'name' => 'Normal'];
        $jsonPrioridad[] = ['id' => 2, 'name' => 'Urgencia'];
        $jsonPrioridad[] = ['id' => 3, 'name' => 'Emergencia'];

        echo json_encode($jsonPrioridad);
    }

    public function jsonFormasPago()
    {
        header('Content-Type: application/json');

        $jsonFormaPago[] = ['id' => 1, 'name' => 'Efectivo'];
        $jsonFormaPago[] = ['id' => 2, 'name' => 'Transferencia'];
        $jsonFormaPago[] = ['id' => 3, 'name' => 'Cheque'];

        echo json_encode($jsonFormaPago);
    }

    public function jsonTipoFondo()
    {
        header('Content-Type: application/json');

        $jsonTipoFondo[] = ['id' => 1, 'name' => 'Programado'];
        $jsonTipoFondo[] = ['id' => 2, 'name' => 'No programado'];
        $jsonTipoFondo[] = ['id' => 3, 'name' => 'Reembolso'];

        echo json_encode($jsonTipoFondo);
    }

    public function descargarExcelFondos()
    {
        $params = $_SESSION['mod_fondos']['listado_fondos']['filters'];

        if ($params != '') {
            $params = json_decode($params);
        }

        $tblUsuario = new Usuarios_Ds_Usuario();
        $tblFondo = new Fondos_Ds_Fondo();

        // Obtengo el tipo de usuario
        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_FONDOS);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_FONDOS);
        }

        if ($tipoUsuario == ID_USUARIO_OPERADOR) {
            $rsFondos = $tblFondo->getListadoFondosOperador($params);
        } elseif ($tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
            $rsFondos = $tblFondo->getListadoFondosAdministrador($params);
        }

        $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
        $xlsTitle = 'Listado de fondos.';
        $xlsCategory = 'Listado de fondos.';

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
            ->setCellValue('C1', 'Tipo Fondo')
            ->setCellValue('D1', 'Prioridad')
            ->setCellValue('E1', 'Codigo Fondo')
            ->setCellValue('F1', 'Tipo Pago')
            ->setCellValue('G1', 'Forma Pago')
            ->setCellValue('H1', 'N° Items')
            ->setCellValue('I1', 'Sum. Estimado')
            ->setCellValue('J1', 'Sum. Real')
            ->setCellValue('K1', 'Localidad')
            ->setCellValue('L1', 'Area')
            ->setCellValue('M1', 'Periodo')
            ->setCellValue('N1', 'Semana')
            ->setCellValue('O1', 'Fecha Registro')
            ->setCellValue('P1', 'Hora Registro');

        $objPHPExcel->getActiveSheet()->getStyle('A1:P1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle('A1:P1')->getFont()->setName('Arial')->setSize(12);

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

        if (count($rsFondos['rs']) > 0) {
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

            $rowsIni = 2;



            foreach ($rsFondos['rs'] as $item) {
                $estado = '';

                if ($item['fon_estado'] == FONDO_ESTADO_ID_REGISTRADA) {
                    $estado = FONDO_ESTADO_FORMAT_REGISTRADO;
                } elseif ($item['fon_estado'] == FONDO_ESTADO_ID_INGRESADO) {
                    $estado = FONDO_ESTADO_FORMAT_INGRESADO;
                } elseif ($item['fon_estado'] == FONDO_ESTADO_ID_APROBADO) {
                    $estado = FONDO_ESTADO_FORMAT_APROBADO;
                } elseif ($item['fon_estado'] == FONDO_ESTADO_ID_DESAPROBADO) {
                    $estado = FONDO_ESTADO_FORMAT_DESAPROBADO;
                } elseif ($item['fon_estado'] == FONDO_ESTADO_ID_COMPLETADO) {
                    $estado = FONDO_ESTADO_FORMAT_COMPLETADO;
                } elseif ($item['fon_estado'] == FONDO_ESTADO_ID_CANCELADO) {
                    $estado = FONDO_ESTADO_FORMAT_CANCELADO;
                }

                // **FORMATEANDO LA FECHA Y HORA DE REGISTRO**
                if ($item['fon_fecha_registro'] != '' && $item['fon_hora_registro'] != '') {
                    $fechaRegistro = new DateTime($item['fon_fecha_registro'] . ' ' . $item['fon_hora_registro']);
                    $fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
                    $horaRegistroFormat = $fechaRegistro->format('g:i:s a');
                } else {
                    $fechaRegistroFormat = '';
                    $horaRegistroFormat = '';
                }

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValueExplicit('A' . $rowsIni, $item['fon_id'], PHPExcel_Cell_DataType::TYPE_STRING)
                    ->setCellValue('B' . $rowsIni, $estado)
                    ->setCellValue('C' . $rowsIni, $item['fot_nombre'])
                    ->setCellValue('D' . $rowsIni, $item['pri_nombre'])
                    ->setCellValue('E' . $rowsIni, $item['fon_codigo'])
                    ->setCellValue('F' . $rowsIni, $item['ptp_nombre'])
                    ->setCellValue('G' . $rowsIni, $item['pfp_nombre'])
                    ->setCellValue('H' . $rowsIni, $item['numero_items'])
                    ->setCellValue('I' . $rowsIni, $item['sumatoria_estimado'])
                    ->setCellValue('J' . $rowsIni, $item['sumatoria_real'])
                    ->setCellValue('K' . $rowsIni, ucwords(mb_strtolower($item['loc_nombre'])))
                    ->setCellValue('L' . $rowsIni, ucwords(mb_strtolower($item['ema_area'])))
                    ->setCellValue('M' . $rowsIni, $item['prd_periodo'])
                    ->setCellValue('N' . $rowsIni, $item['pdi_numero'])
                    ->setCellValue('O' . $rowsIni, $fechaRegistroFormat)
                    ->setCellValue('P' . $rowsIni, $horaRegistroFormat);

                $objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':P' . $rowsIni)->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

                $rowsIni++;

                // Detalle del fondo
                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValue('H' . $rowsIni, 'Motivo item')
                    ->setCellValue('I' . $rowsIni, 'Estimado item')
                    ->setCellValue('J' . $rowsIni, 'Real item');

                $objPHPExcel->getActiveSheet()->getStyle('H' . $rowsIni . ':J' . $rowsIni)->getFont()->setBold(true);

                $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
                $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
                $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);

                $rowsIni++;

                $rsFondoDetalle = $tblFondoDetalle->getFondoItems($item['fon_id']);

                foreach ($rsFondoDetalle as $itemDetalle) {
                    if ($itemDetalle['fod_monto_estimado'] == '') {
                        $montoEstimado = '---';
                    } else {
                        $montoEstimado = $itemDetalle['tim_simbolo'] . ' ' . $itemDetalle['fod_monto_estimado'];
                    }

                    if ($itemDetalle['dcu_importe'] == '') {
                        $montoReal = '---';
                    } else {
                        $montoReal = $itemDetalle['dcu_importe'];
                    }

                    $objPHPExcel->setActiveSheetIndex(0)
                        ->setCellValue('H' . $rowsIni, $itemDetalle['fod_motivo'])
                        ->setCellValue('I' . $rowsIni, $montoEstimado)
                        ->setCellValue('J' . $rowsIni, $montoReal);

                    $rowsIni++;
                }

                $rowsIni++;
            }
        }

        //nombre xlsx
        $fechaGeneracion = new DateTime();

        $nombreXlsx = 'listado-de-fondos' . $fechaGeneracion->format('U');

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

    public function generarPdfLiquidacionReembolso()
    {
        header('Content-Type: application/json');

        if ($_POST['idFondo'] != '') {
            // Crear PDF de la rendicion
            (new Fondos_Fe_Wgt_ContenidoPdfLiquidacionReembolso())->render($_POST['idFondo']);

            $tblFondoArchivo = new Fondos_Ds_FondoArchivo();
            $rsFondoArchivo = $tblFondoArchivo->getRow(['far_fon_id' => $_POST['idFondo'], 'far_tipo' => 3, 'far_eliminado' => 0]);

            if ($rsFondoArchivo !== FALSE) {
                $linkPdfRendicion = '/svc/get-file/fondos-archivo_' . $rsFondoArchivo['far_id'] . '.pdf';

                echo json_encode(['status' => 2, 'link_pdf' => $linkPdfRendicion]);
            }
        } else {
            echo json_encode(['status' => 1, 'error' => 'Error general']);
        }
    }
}
