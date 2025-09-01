<?php

class Fondos_Fe_VerFondo
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $idFondo = bmgPrm(2);

        $volt = new Volt();

        $tblFondo = new Fondos_Ds_Fondo();
        $tblEmpresa = new Empresas_Ds_Empresa();
        $tblLocalidad = new Main_Ds_Localidad();
        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $tblFondoTipo = new Fondos_Ds_FondoTipo();
        $tblPrioridad = new Main_Ds_Prioridad();
        $tblPrpTipoPago = new Programacion_Ds_PrpTipoPago();
        $tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();
        $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
        $tblUsuario = new Usuarios_Ds_Usuario();
        $tblFondoAccion = new Fondos_Ds_FondoAccion();
        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

        //Fondos nuevo
        $tblFondoArchivo = new Fondos_Ds_FondoArchivo();
        $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
        $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();
        $tblPersona = new Personas_Ds_Persona();

        //Datos del fondo
        $rsFondo = $tblFondo->getRow(['fon_id' => $idFondo]);

        if ($rsFondo !== FALSE) {
            switch ($rsFondo['fon_estado']) {
                case FONDO_ESTADO_ID_REGISTRADA:
                    $estadoFondo = FONDO_ESTADO_FORMAT_REGISTRADO;
                    break;
                case FONDO_ESTADO_ID_INGRESADO:
                    $estadoFondo = FONDO_ESTADO_FORMAT_INGRESADO;
                    break;
                case FONDO_ESTADO_ID_APROBADO:
                    $estadoFondo = FONDO_ESTADO_FORMAT_APROBADO;
                    $liquidacionReembolso = true;
                    break;
                case FONDO_ESTADO_ID_DESAPROBADO:
                    $estadoFondo = FONDO_ESTADO_FORMAT_DESAPROBADO;
                    break;
                case FONDO_ESTADO_ID_EN_PROCESO:
                    $estadoFondo = FONDO_ESTADO_FORMAT_EN_PROCESO;
                    $liquidacionReembolso = true;
                    break;
                case FONDO_ESTADO_ID_CANCELADO:
                    $estadoFondo = FONDO_ESTADO_FORMAT_CANCELADO;
                    break;
                case FONDO_ESTADO_ID_COMPLETADO:
                    $estadoFondo = FONDO_ESTADO_FORMAT_COMPLETADO;
                    $liquidacionReembolso = true;
                    break;
                case FONDO_ESTADO_ID_SUSTENTADO:
                    $estadoFondo = FONDO_ESTADO_FORMAT_APROBADO;
                    $liquidacionReembolso = true;
                    break;
            }

            $rsFondo['fon_estado_format'] = $estadoFondo;

            //Empresa
            $rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $rsFondo['fon_emp_id']));

            //Localidad
            $rsLocalidad = $tblLocalidad->getRow(array('loc_id' => $rsFondo['fon_loc_id']));

            //Área
            $rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_id' => $rsFondo['fon_ema_id']));

            //Tipo de solicitud
            $rsFondoTipo = $tblFondoTipo->getRow(['fot_id' => $rsFondo['fon_fot_id']]);

            //Prioridad
            $rsPrioridad = $tblPrioridad->getRow(['pri_id' => $rsFondo['fon_pri_id']]);

            //Tipo de pago
            $rsPrpTipoPago = $tblPrpTipoPago->getRow(['ptp_id' => $rsFondo['fon_ptp_id']]);

            //Forma de pago
            $rsPrpFormaPago = $tblPrpFormaPago->getRow(['pfp_id' => $rsFondo['fon_pfp_id']]);

            //Tipo de moneda
            $rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsFondo['fon_tim_id']]);

            //Semana del fondo
            $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getPeriodoSemanaActual($rsFondo['fon_pdi_id']);

            //Número de items en el fondo
            $rsFondo['numero_items'] = ($tblFondo->getNumeroSumatoriaItemsFondo($idFondo))['numero_items'];

            //Monto solicitado del fondo (suma de todos los items)
            $rsFondo['importe_sumado'] = number_format(($tblFondo->getNumeroSumatoriaItemsFondo($idFondo))['importe_sumado'], 2, '.', ',');

            //Creador del fondo
            $fechaRegistro = new DateTime($rsFondo['fon_fecha_registro'] . ' ' . $rsFondo['fon_hora_registro']);
            $rsPersonaCreador = $tblUsuario->getUsuarioPersona($rsFondo['fon_usu_id_creador']);
            $rsPersonaCreador['prs_nombres_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_nombres']));
            $rsPersonaCreador['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_paterno']));
            $rsPersonaCreador['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_materno']));
            $rsPersonaCreador['prs_cargo_format'] = ucwords(mb_strtolower($rsPersonaCreador['emc_cargo']));
            $rsPersonaCreador['foa_tipo_registrado'] = 'REGISTRADO';
            $rsPersonaCreador['fon_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
            $rsPersonaCreador['fon_hora_registro_format'] = $fechaRegistro->format('H:i:s');

            //Acciones realizada sobre el fondo
            $rsFondoAcciones = $tblFondoAccion->getAllInOrder(['foa_fon_id' => $idFondo], 'foa_id');
            $listaPersonaAcciones = [];
            if (count($rsFondoAcciones) > 0) {
                foreach ($rsFondoAcciones as $itemAccion) {
                    $rsPersona = $tblUsuario->getUsuarioPersona($itemAccion['foa_usu_id_creador']);

                    $rsPersona['prs_nombres_format'] = ucwords(mb_strtolower($rsPersona['prs_nombres']));
                    $rsPersona['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_paterno']));
                    $rsPersona['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_materno']));
                    $rsPersona['prs_cargo_format'] = ucwords(mb_strtolower($rsPersona['emc_cargo']));

                    $fechaAccion = new DateTime($itemAccion['foa_fecha_registro'] . ' ' . $itemAccion['foa_hora_registro']);
                    $rsPersona['foa_fecha_registro_format'] = $fechaAccion->format('d/m/Y');
                    $rsPersona['foa_hora_registro_format'] = $fechaAccion->format('H:i:s');

                    if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_FORMATEADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_FORMATEADO;
                    } elseif ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_INGRESADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_INGRESADO;
                    } elseif ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_APROBADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_APROBADO;
                    } elseif ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_DESAPROBADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_DESAPROBADO;
                    } elseif ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_EN_PROCESO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_EN_PROCESO;
                    } elseif ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_CANCELADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_CANCELADO;
                    } elseif ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_COMPLETADO) {
                        $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_COMPLETADO;
                    }
                    if ($itemAccion['foa_observacion'] != '') {
                        $rsPersona['foa_observacion'] = $itemAccion['foa_observacion'];
                    }

                    $listaPersonaAcciones[] = $rsPersona;
                }
            }

            // Para botones de antes y después
            $tblUsuario = new Usuarios_Ds_Usuario();
            $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
            if ($rsUsuario['usu_nuevo_permiso'] == 0) {
                $tipoUsuario = $tblUsuarioModulo->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_FONDOS);
                $tipoUsuarioDocumentos = $tblUsuarioModulo->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
            } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_FONDOS);
                $tipoUsuarioDocumentos = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
            }

            $previous = ($tblFondo->showPreviousFondo($idFondo, $tipoUsuario))['fon_id'];
            $next = ($tblFondo->showNextFondo($idFondo, $tipoUsuario))['fon_id'];

            //Ver si es el usuario creador del fondo
            $usuarioCreador = ($rsFondo['fon_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) ? true : false;

            //Ver si es el supervisor de quien registró el fondo
            $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_FONDOS);
            if (count($rsPersonaUsuario) > 0) {
                foreach ($rsPersonaUsuario as $item) {
                    $listaPersonaUsuario[] = $item['usu_id'];
                }
            }
            $supervisorOperador = (in_array($rsFondo['fon_usu_id_creador'], $listaPersonaUsuario)) ? true : false;

            //Para habilitar el botón de atender en ver_fondo
            $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_fon_id' => $idFondo]);

            //Listado de ítems del fondo
            $rsFondoDetalle = $tblFondoDetalle->getFondoItems($rsFondo['fon_id']);
            foreach ($rsFondoDetalle as $key => $itemFondo) {
                $rsFondoDetalle[$key]['fod_monto_estimado'] = $rsFctTipoMoneda['tim_simbolo'] . " " . number_format($itemFondo['monto_estimado'], 2, '.', ',');
            }

            //Fondos nuevos
            $esFondoNuevo = ($rsFondo['fon_nuevo'] == 1) ? true : false;
            $esReembolso =  ($rsFondoTipo['fot_id'] == 3) ? true : false;

            //Finalizar el fondo nuevo
            $finalizarFondo = false;
            $formatearFondo = false;

            if ($esFondoNuevo) {
                //Archivos adjuntos
                $rsFondoArchivosAdjuntos = $tblFondoArchivo->getAll(['far_fon_id' => $rsFondo['fon_id'], 'far_estado' => 1]);
                foreach ($rsFondoArchivosAdjuntos as $key => $archivo) {
                    $rsFondoArchivosAdjuntos[$key]["far_fecha_registro"] = (new DateTime($archivo['far_fecha_registro']))->format('d/m/Y');
                }

                //Constancia de entrega de fondos
                $constanciaEntregaFondos['numero_items'] = ($tblFondoRendicionArchivo->getTotalArchivosAdjuntos($rsFondoRendicion['fre_id']))['numero_items'];
                $constanciaEntregaFondos['items'] = $tblFondoRendicionArchivo->getArchivosByRendicion($rsFondoRendicion['fre_id']);

                foreach ($constanciaEntregaFondos['items'] as $key => $constanciaPago) {
                    $constanciaEntregaFondos['items'][$key]['rar_fecha_registro'] = (new DateTime($constanciaPago['rar_fecha_registro']))->format('d/m/Y');
                    $usuario = (array) (new R())->get(TBL_USUARIO, 'usu_id', $constanciaPago['rar_usu_id_creador']);
                    $pagoPersonaCreador = $tblPersona->getDatosPersonaById($usuario['usu_prs_id']);
                    $constanciaEntregaFondos['items'][$key]['persona_creador'] = $pagoPersonaCreador['prs_nombres'] . ' ' . $pagoPersonaCreador['prs_apellido_paterno'] . ' ' . $pagoPersonaCreador['prs_apellido_materno'];
                }

                $totalIngresos = number_format(0, 2, '.', '');
                $totalEgresos = number_format(0, 2, '.', '');
                $entregarDinero = ($constanciaEntregaFondos['numero_items'] != 0) ? true : false;
                if ($constanciaEntregaFondos['numero_items'] != 0) {
                    $totalIngresos = ($tblFondoRendicionArchivo->getSumatoriaArchivosAdjuntos($rsFondoRendicion['fre_id']))['monto_total'];
                    $totalEgresos = $this->getSumatoriaDocumentosSustento($idFondo);
                    $beneficioPerdida = $totalEgresos - $totalIngresos;

                    if ($beneficioPerdida > 0) {
                        $beneficioPerdida = '
                            <p><small><strong>Reembolso:</strong></small></p>
                            <h6><span style="color: #2ECC71;">' . $rsFctTipoMoneda['tim_simbolo'] . " " . number_format((float) $beneficioPerdida, 2, '.', '') . '</span></h6>
                        ';
                    } elseif ($beneficioPerdida < 0) {
                        $beneficioPerdida = '
                            <p><small><strong>Monto por devolver:</strong></small></p>
                            <h6><span style="color: #E74C3C;">' . $rsFctTipoMoneda['tim_simbolo'] . " " . number_format((float) $beneficioPerdida, 2, '.', '') . '</span></h6>
                        ';
                    } else {
                        $entregarDinero = false;
                    }
                }

                $editarFondoNuevo = true;
                $aprobarFondoNuevo = true;
                $atenderFondoNuevo = true;
                if (!$esReembolso) {
                    //Documentos sustentados en el fondo
                    $rsFondoDocumentosSustento = [];
                    $tblFondo = new Fondos_Ds_Fondo();
                    $rsFondoDocumentosSustento = $tblFondo->getFondoSustento($idFondo);

                    //Verificar cuántos documentos han acabado su proceso (DESAPROBADO, PAGADO, CANCELADO, ANULADO)
                    $documentosSustentoAcabados = 0;

                    foreach ($rsFondoDocumentosSustento as $key => $documento) {
                        $rsFondoDocumentosSustento[$key]['dcu_estado_format'] == 'ERROR';
                        if ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                            $rsFondoDocumentosSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                        } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                            $rsFondoDocumentosSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                        } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                            $rsFondoDocumentosSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                        } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                            $rsFondoDocumentosSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
                        } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                            $rsFondoDocumentosSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                            $documentosSustentoAcabados++;
                        } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                            $rsFondoDocumentosSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
                        } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                            $rsFondoDocumentosSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                            $documentosSustentoAcabados++;
                        } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                            $rsFondoDocumentosSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO . '</p></div> ';
                            $documentosSustentoAcabados++;
                        } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                            $rsFondoDocumentosSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';
                            $documentosSustentoAcabados++;
                        } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                            $rsFondoDocumentosSustento[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO_NOTA_CREDITO . '</p></div> ';
                            $documentosSustentoAcabados++;
                        }
                    }

                    //Verificar si los documentos sustentados ya acabaron su flujo
                    $finalizarFondo = ($documentosSustentoAcabados == count($rsFondoDocumentosSustento)) ? true : false;
                    $finalizarFondo = (count($rsFondoDocumentosSustento) == 0) ? false : $finalizarFondo;
                    $finalizarFondo = ($rsFondo['fon_sustento_terminado'] != 1) ? false : $finalizarFondo;

                    if ($rsFondo['fon_estado'] == FONDO_ESTADO_ID_INGRESADO) {
                        $formatearFondo = ($supervisorOperador) ? true : false;
                    } elseif ($rsFondo['fon_estado'] == FONDO_ESTADO_ID_APROBADO) {
                        $formatearFondo = ($supervisorOperador) ? true : false;
                    } elseif ($rsFondo['fon_estado'] == FONDO_ESTADO_ID_EN_PROCESO) {
                        $formatearFondo = ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) ? false : false;
                    }
                } else { //Reembolso
                    $rsFondoDetalleReembolso = $rsFondoDetalle;

                    $cantidadDocumentoAprobados = 0;
                    $sumaDocumentosFondoReembolso = ($tblFondoDetalle->getFondoTotalSustentos($idFondo))['monto_sustentos'];
                    $rsFondo['importe_validado'] = $this->getSumatoriaDocumentosValidadosReembolso($rsFondoDetalleReembolso);
                    $rsFondo['importe_validado'] = number_format((float) $rsFondo['importe_validado'], 2, '.', ',');

                    foreach ($rsFondoDetalleReembolso as $key => $fondoDetalleReembolso) {
                        if ($fondoDetalleReembolso['dcu_eliminado'] == 1) {
                            $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">ELIMINADO</p></div> ';
                        } else {
                            if ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                                $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                            } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                                $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                            } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                                $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                            } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                                $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-status-box mdl-color-bluel-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
                            } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                                $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';
                            } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                                $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                            } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                                $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
                            } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                                $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                            } elseif ($fondoDetalleReembolso['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                                $rsFondoDetalleReembolso[$key]['dcu_estado_format'] = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_CANCELADO . '</p></div> ';
                            }
                        }

                        if ($fondoDetalleReembolso['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                            if (in_array($fondoDetalleReembolso['dcu_estado'], [DCN_DOCUMENTO_ESTADO_ID_APROBADO, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO, DCN_DOCUMENTO_ESTADO_ID_VERIFICADO])) {
                                $cantidadDocumentoAprobados++;
                            }
                        } else {
                            if (in_array($fondoDetalleReembolso['dcu_estado'], [DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM, DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO, DCN_DOCUMENTO_ESTADO_ID_VERIFICADO])) {
                                $cantidadDocumentoAprobados++;
                            }
                        }
                    }

                    //Verificar si todos los documentos del reembolso han sido aprobados o desaprobados (si es así, el fondo podrá ser aprobado)
                    $aprobarFondoNuevo = ($cantidadDocumentoAprobados == count($rsFondoDetalleReembolso)) ? true : false;
                    
                    /*var_dump(count($rsFondoDetalleReembolso));
                    exit();*/
                    $editarFondoNuevo = !$aprobarFondoNuevo;

                    //Verificar si los documentos sustentados es igual al dinero entregado
                    $finalizarFondo = ($sumaDocumentosFondoReembolso == $totalIngresos) ? true : false;
                    $entregarDinero = false;
                    if ($rsFondo['fon_estado'] == FONDO_ESTADO_ID_INGRESADO) {
                        $formatearFondo = ($supervisorOperador) ? true : false;
                    } elseif ($rsFondo['fon_estado'] == FONDO_ESTADO_ID_APROBADO) {
                        $formatearFondo = ($supervisorOperador) ? true : false;
                    } elseif ($rsFondo['fon_estado'] == FONDO_ESTADO_ID_EN_PROCESO) {
                        $formatearFondo = ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) ? true : false;
                    }
                }
            }
            
            $volt->rsFondo = $rsFondo;
            $volt->rsEmpresa = $rsEmpresa;
            $volt->rsLocalidad = $rsLocalidad;
            $volt->rsEmpresaArea = $rsEmpresaArea;
            $volt->rsFondoTipo = $rsFondoTipo;
            $volt->rsPrioridad = $rsPrioridad;
            $volt->rsPrpTipoPago = $rsPrpTipoPago;
            $volt->rsPrpFormaPago = $rsPrpFormaPago;
            $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
            $volt->rsPeriodoSemanaIso = $rsPeriodoSemanaIso;
            $volt->rsPersonaCreador = $rsPersonaCreador;
            $volt->listaPersonaAcciones = $listaPersonaAcciones;
            $volt->tipoUsuario = $tipoUsuario;
            $volt->tipoUsuarioDocumentos = $tipoUsuarioDocumentos;
            $volt->previous = $previous;
            $volt->next = $next;
            $volt->usuarioCreador = $usuarioCreador;
            $volt->supervisorOperador = $supervisorOperador;
            $volt->rsFondoRendicion = $rsFondoRendicion;
            $volt->rsFondoDetalle = $rsFondoDetalle;
            $volt->finalizarFondo = $finalizarFondo;
            $volt->formatearFondo = $formatearFondo;

            //Fondos nuevos
            if ($esFondoNuevo) {
                $volt->esFondoNuevo = $esFondoNuevo;
                $volt->esReembolso = $esReembolso;
                $volt->rsFondoArchivosAdjuntos = $rsFondoArchivosAdjuntos;
                $volt->constanciaEntregaFondos = $constanciaEntregaFondos;
                $volt->totalIngresos = $totalIngresos;
                $volt->totalEgresos = $totalEgresos;
                $volt->beneficioPerdida = $beneficioPerdida;
                $volt->cantidadDocumentosSustentados = count($rsFondoDocumentosSustento);
                $volt->rsFondoDocumentosSustento = $rsFondoDocumentosSustento;
                $volt->editarFondoNuevo = $editarFondoNuevo;
                $volt->aprobarFondoNuevo = $aprobarFondoNuevo;
                $volt->entregarDinero = $entregarDinero;

                //Reembolso
                if ($esReembolso) {
                    $volt->rsFondoDetalleReembolso = $rsFondoDetalleReembolso;
                    $volt->liquidacionReembolso = $liquidacionReembolso;
                }
            }

            sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'ver_fondo.tpl'));
        }
    }

    private function getSumatoriaDocumentosSustento($idFondo)
    {
        $tblFondo = new Fondos_Ds_Fondo();
        $rsFondoSustento = $tblFondo->getFondoSustento($idFondo);
        $totalEgresos = 0;
        foreach ($rsFondoSustento as $key => $documento) {
            $totalEgresos += $documento['importe'];
            if (in_array($documento['dcu_estado'], [DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO, DCN_DOCUMENTO_ESTADO_ID_CANCELADO, DCN_DOCUMENTO_ESTADO_ID_ANULADO])) {
                $totalEgresos -= $documento['importe'];
            }
        }
        return number_format((float) $totalEgresos, 2, '.', '');
    }

    private function getSumatoriaDocumentosValidadosReembolso($documentosSustentados)
    {
        $suma = 0;
        $documentosAprobados = [
            ID_TIPO_DOC_PLANILLA_MOVILIDAD,
            ID_TIPO_DOC_RECIBO_INTERNET,
            ID_TIPO_DOC_RECIBO_LUZ,
            ID_TIPO_DOC_RECIBO_AGUA,
            ID_TIPO_DOC_RECIBO_GAS,
            ID_TIPO_DOC_RECIBO_TELEFONIA,
            ID_TIPO_DOC_OTRO_SERVICIO_PUBLICO,
            ID_TIPO_DOC_PLANILLA,
            ID_TIPO_DOC_TRIBUTO,
            ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO,
        ];
        $documentosVerificados = [
            ID_TIPO_DOC_FACTURA_ELECTRONICA,
            ID_TIPO_DOC_FACTURA_MANUAL,
            ID_TIPO_DOC_FACTURA_POR_REGULARIZAR,
            ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO,
            ID_TIPO_DOC_RECIBO_HONORARIO_MANUAL,
            ID_TIPO_DOC_FACTURA_NO_DOMICILIADA,
            ID_TIPO_DOC_OTRO_DOCUMENTO,
        ];
        foreach ($documentosSustentados as $key => $documento) {
            switch ($documento['dcu_estado']) {
                case DCN_DOCUMENTO_ESTADO_ID_APROBADO:
                    if ($documento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                        if (in_array($documento['dcu_tdo_id'], $documentosAprobados)) {
                            $suma += $documento['dcu_importe_sin_simbolo'];
                        }
                    }
                    break;
                case DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM:
                    if ($documento['dcu_loc_id'] != ID_LOCALIDAD_LIMA) {
                        if (in_array($documento['dcu_tdo_id'], $documentosAprobados)) {
                            $suma += $documento['dcu_importe_sin_simbolo'];
                        }
                    }
                    break;
                case DCN_DOCUMENTO_ESTADO_ID_VERIFICADO:
                    if (in_array($documento['dcu_tdo_id'], $documentosVerificados)) {
                        $suma += $documento['dcu_importe_sin_simbolo'];
                    }
                    break;
                case DCN_DOCUMENTO_ESTADO_ID_PAGADO:
                    $suma += $documento['dcu_importe_sin_simbolo'];
                    break;
                default:
                    # code...
                    break;
            }
        }
        return $suma;
    }
}
