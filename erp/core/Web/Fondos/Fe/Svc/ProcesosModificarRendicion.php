<?php

class Fondos_Fe_Svc_ProcesosModificarRendicion
{
    public function contenidoEntregarItemRendicion()
    {
        Fondos_Fe_Wgt_ContenidoEntregarItemRendicion::render();
    }

    public function contenidoDevolverItemRendicion()
    {
        Fondos_Fe_Wgt_ContenidoDevolverItemRendicion::render();
    }

    public function cargarListaArchivos()
    {
        if ($_POST['idRendicion'] != '') {
            $idRendicion = $_POST['idRendicion'];
        } else {
            $idRendicion = bmgPrm(4);
        }

        echo Fondos_Fe_Wgt_ContenidoListadoArchivosGuardados::render($idRendicion);
    }

    public function cargarArchivo()
    {
        header('Content-Type: application/json');

        $archivo = new Upload($_FILES['MR_iptArchivo']);

        $ramdomString = strtolower(bmgRandomString('6'));

        if ($archivo->uploaded) {
            $archivo->file_new_name_body = $ramdomString;
            $archivo->file_new_name_ext = $archivo->file_src_name_ext;
            $archivo->process(DIR_RENDICIONES_FILES_TMP);

            if ($archivo->processed) {
                $_SESSION['_prepareRendicion']['archivo']['nombre'] = $archivo->file_src_name_body;
                $_SESSION['_prepareRendicion']['archivo']['extension'] = $archivo->file_src_name_ext;
                $_SESSION['_prepareRendicion']['archivo']['file'] = $ramdomString . '.' . $archivo->file_src_name_ext;

                $archivo->Clean();
            }
        }
        //echo json_encode($file);
    }

    public function agregarArchivo()
    {
        header('Content-Type: application/json');

        if ($_POST['idRendicion'] == '') {
            $error['idRendicion'] = 'No esta definido el item';
        }

        if ($_POST['MR_iptIsFondoNuevo'] == '1') {
            if (!is_numeric($_POST['MR_iptMonto']) || (float) $_POST['MR_iptMonto'] <= 0) {
                $error['MR_iptMonto'] = 'Ingrese un valor decimal o numérico (sin comas, solo numeros)';
            } else {
                $tblFondo = new Fondos_Ds_Fondo();
                $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
                $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
                $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();

                $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_id' => $_POST['idRendicion']]);
                $rsFondo = $tblFondo->getRow(['fon_id' => $rsFondoRendicion['fre_fon_id']]);

                $rsFondoTotal = $tblFondo->getNumeroSumatoriaItemsFondoNuevo($rsFondo['fon_id']);
                $rsFondoEntregado = $tblFondoRendicionArchivo->getSumatoriaArchivosAdjuntos($_POST['idRendicion']);

                if ($rsFondo['fon_fot_id'] == 3) {
                    $rsFondoDetalle = $tblFondoDetalle->getFondoItems($rsFondo['fon_id']);
                    $rsFondoTotal['importe_sumado'] = $tblFondo->getSumatoriaDocumentosValidadosReembolso($rsFondoDetalle);
                }

                if ($_POST['MR_iptMonto'] > number_format($rsFondoTotal['importe_sumado'] - $rsFondoEntregado['monto_total'], 2, '.', '')) {
                    $error['MR_iptMontoExcedido'] = 'No puede entregar un monto mayor al solicitado.';
                    if ($rsFondo['fon_fot_id'] == 3) {
                        $error['MR_iptMontoExcedido'] = 'No puede entregar un monto mayor al validado por el personal.';
                    }
                }
            }
        }

        if ($_POST['MR_iptTipoArchivo'] == '0') {
            $error['MR_iptTipoArchivo'] = 'Seleccione el tipo de archivo';
        }

        if ($_POST['MR_iptCodigoArchivo'] == '') {
            $error['MR_iptCodigoArchivo'] = 'Ingrese el codigo del archivo';
        }

        if (count($_SESSION['_prepareRendicion']['archivo']) <= 0) {
            $error['error_falta_archivo'] = 'Seleccione un archivo';
        }

        if (count($error) > 0) {
            echo json_encode(['status' => 1, 'error' => $error]);
            exit();
        }

        $tblFondo = new Fondos_Ds_Fondo();
        $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
        $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();

        $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_id' => $_POST['idRendicion']]);
        $rsFondo = $tblFondo->getRow(['fon_id' => $rsFondoRendicion['fre_fon_id']]);

        $fechaRegistroArchivo = new DateTime();

        $dataArchivo = [
            'rar_fre_id'            => $_POST['idRendicion'],
            'rar_tia_id'            => $_POST['MR_iptTipoArchivo'],
            'rar_importe_entregado' => $_POST['MR_iptMonto'],
            'rar_codigo'            => $_POST['MR_iptCodigoArchivo'],
            'rar_observacion'       => $_POST['MR_iptComentarioArchivo'],
            'rar_nombre'            => $_SESSION['_prepareRendicion']['archivo']['nombre'],
            'rar_extension'         => $_SESSION['_prepareRendicion']['archivo']['extension'],
            'rar_fecha_registro'    => $fechaRegistroArchivo->format("Y-m-d H:i:s"),
            'rar_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
        ];

        $idFondoRendicionArchivo = $tblFondoRendicionArchivo->insert($dataArchivo);

        if ($idFondoRendicionArchivo !== FALSE) {
            @rename(DIR_RENDICIONES_FILES_TMP . DS . $_SESSION['_prepareRendicion']['archivo']['file'], constant('DIR_RENDICIONES_EMP_ADJUNTO_' . $rsFondoRendicion['fre_emp_id']) . DS . 'archivo_' . $idFondoRendicionArchivo . '.' . $_SESSION['_prepareRendicion']['archivo']['extension']);
            unset($_SESSION['_prepareRendicion']['archivo']);

            $rsFondoRendicionArchivo = $tblFondoRendicionArchivo->getAll(['rar_fre_id' => $_POST['idRendicion']]);
            if (count($rsFondoRendicionArchivo) >= 1 && $rsFondo['fon_estado'] == FONDO_ESTADO_ID_APROBADO) {
                $tblFondo->actualizarEstado($rsFondo['fon_id'], FONDO_ESTADO_ID_EN_PROCESO);
            }

            $response = ['status' => 2];
            echo json_encode($response);
            exit();
        }
    }

    public function removerArchivo()
    {
        if ($_POST['fileNames'] !== '') {
            if (file_exists(DIR_RENDICIONES_FILES_TMP . DS . $_POST['fileNames'])) {
                unlink(DIR_RENDICIONES_FILES_TMP . DS . $_POST['fileNames']);
                unset($_SESSION['_prepareRendicion']['archivo']);
            }
        }
    }

    public function borrarArchivo()
    {
        if ($_POST['idArchivo'] != '') {
            $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
            $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();

            $rsFondoRendicionArchivo = $tblFondoRendicionArchivo->getRow(['rar_id' => $_POST['idArchivo']]);
            $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_id' => $rsFondoRendicionArchivo['rar_fre_id']]);

            if ($rsFondoRendicionArchivo !== FALSE) {
                @unlink(constant('DIR_RENDICIONES_EMP_FILES_' . $rsFondoRendicion['fre_emp_id']) . DS . 'archivo_' . $rsFondoRendicionArchivo['rar_id'] . '.' . $rsFondoRendicionArchivo['rar_extension']);

                $tblFondoRendicionArchivo->delete('rar_id = ' . $_POST['idArchivo']);
            }
        }
    }

    public function listaRendicionDetalle()
    {
        $callback = $_GET['callback'];
        $idRendicion = $_POST['idRendicion'];

        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
        $tblRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();

        $listaRendicionDetalle = [];

        $contadorRegistros = 0;

        $rsRendicionDetalle = $tblRendicionDetalle->getRendicionItems($idRendicion);

        foreach ($rsRendicionDetalle as $item) {
            $ordenPagoReposicion = (new R())->get('ws_orden_pago', 'op_dcu_id', $item['dcu_id']);
            $tool = '<a id="tool' . $item['frd_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
						<i class="material-icons">more_vert</i>
					</a>
					<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['frd_id'] . '">';

            if ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_REGISTRADO) {
                $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_REGISTRADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                if ($item['fon_fot_id'] == 3) {
                    if ($item['dcu_cdo_id'] == ID_CLASIFICACION_FINANCIERO) {
                        if ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_VERIFICADO) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkEntregaItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span>Entregar</span></a></li>';
                            $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonEntregaItem" title="Esto entrega el dinero" data-iditemrendicion="' . $item['frd_id'] . '" data-montosolicitado="' . $item['fod_monto_estimado_2'] . '" href="#"><i class="material-icons">monetization_on</i></a>';
                        } else {
                            $tplOpciones = '- - -';
                        }
                    } elseif ($item['dcu_cdo_id'] == ID_CLASIFICACION_INTERNO) {
                        if ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_APROBADO) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkEntregaItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span>Entregar</span></a></li>';
                            $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonEntregaItem" title="Esto entrega el dinero" data-iditemrendicion="' . $item['frd_id'] . '" data-montosolicitado="' . $item['fod_monto_estimado_2'] . '" href="#"><i class="material-icons">monetization_on</i></a>';
                        } else {
                            $tplOpciones = '- - -';
                        }
                    } elseif ($item['dcu_cdo_id'] == ID_CLASIFICACION_SERVICIOS_PUBLICOS) {
                        if ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_APROBADO) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkEntregaItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span>Entregar</span></a></li>';
                            $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonEntregaItem" title="Esto entrega el dinero" data-iditemrendicion="' . $item['frd_id'] . '" data-montosolicitado="' . $item['fod_monto_estimado_2'] . '" href="#"><i class="material-icons">monetization_on</i></a>';
                        } else {
                            $tplOpciones = '- - -';
                        }
                    } elseif ($item['dcu_cdo_id'] == ID_CLASIFICACION_OTROS) {
                        if ($item['dcu_tdo_id'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $item['dcu_tdo_id'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
                            if ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_VERIFICADO) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkEntregaItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span>Entregar</span></a></li>';
                                $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonEntregaItem" title="Esto entrega el dinero" data-iditemrendicion="' . $item['frd_id'] . '" data-montosolicitado="' . $item['fod_monto_estimado_2'] . '" href="#"><i class="material-icons">monetization_on</i></a>';
                            } else {
                                $tplOpciones = '- - -';
                            }
                        } elseif ($item['dcu_tdo_id'] == ID_TIPO_DOC_PLANILLA || $item['dcu_tdo_id'] == ID_TIPO_DOC_TRIBUTO) {
                            if ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_APROBADO) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkEntregaItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span>Entregar</span></a></li>';
                                $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonEntregaItem" title="Esto entrega el dinero" data-iditemrendicion="' . $item['frd_id'] . '" data-montosolicitado="' . $item['fod_monto_estimado_2'] . '" href="#"><i class="material-icons">monetization_on</i></a>';
                            } else {
                                $tplOpciones = '- - -';
                            }
                        }
                    }
                } else {
                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkEntregaItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span>Entregar</span></a></li>';
                    $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonEntregaItem" title="Esto entrega el dinero" data-iditemrendicion="' . $item['frd_id'] . '" data-montosolicitado="' . $item['fod_monto_estimado_2'] . '" href="#"><i class="material-icons">monetization_on</i></a>';
                }
            } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_ENTREGADO) {
                $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_ENTREGADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkEntregaItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span>Editar entrega</span></a></li>';
                if ($item['fon_fot_id'] == 3) { //Si es de reposición basta con que esté entregado y verificado
                    if ($item['fon_tim_id'] == 1) { //Soles
                        $importe = (float) $ordenPagoReposicion->op_importe;
                        $monto_entregado = (float) substr($item['frd_monto_entregado'], 3);
                        $monto_devuelto = (float) substr($item['frd_monto_devuelto'], 3);
                    } else if ($item['fon_tim_id'] == 2) { //Dólares
                        $importe = (float) $ordenPagoReposicion->op_importe;
                        $monto_entregado = (float) substr($item['frd_monto_entregado'], 2);
                        $monto_devuelto = (float) substr($item['frd_monto_devuelto'], 2);
                    }
                    if ($importe == ($monto_entregado - $monto_devuelto)) { //Monto real = monto entregado - monto devuelto
                        if ($item['dcu_cdo_id'] == ID_CLASIFICACION_FINANCIERO) { // DOCS. FINANCIEROS
                            if ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_VERIFICADO) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                            }
                        } elseif ($item['dcu_cdo_id'] == ID_CLASIFICACION_INTERNO) {
                            if ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_APROBADO) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                            }
                        } elseif ($item['dcu_cdo_id'] == ID_CLASIFICACION_SERVICIOS_PUBLICOS) {
                            if ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_APROBADO) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                            }
                        } elseif ($item['dcu_cdo_id'] == ID_CLASIFICACION_OTROS) {
                            if ($item['dcu_tdo_id'] == ID_TIPO_DOC_FACTURA_NO_DOMICILIADA || $item['dcu_tdo_id'] == ID_TIPO_DOC_OTRO_DOCUMENTO) {
                                if ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_VERIFICADO) {
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                                }
                            } elseif ($item['dcu_tdo_id'] == ID_TIPO_DOC_PLANILLA || $item['dcu_tdo_id'] == ID_TIPO_DOC_TRIBUTO) {
                                if ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_APROBADO) {
                                    $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                                }
                            }
                        }
                    }
                }
                $tplOpciones = '- - -';
            } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_EN_PROCESO) {
                $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_EN_PROCESO;
                $tplEstado = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">assignment</i> <span> Ver sustento</span></a></li>';
                $tplOpciones = '- - -';

                if ($item['dcu_cdo_id'] == 1) { // DOCS. FINANCIEROS
                    //$tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="'.$item['frd_id'].'" data-iddocumento="'.$item['dcu_id'].'" href="#"><i class="material-icons">check_circle</i></a>';
                    if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkDevolverItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span> Devolver dinero</span></a></li>';
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                        $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">check_circle</i></a>';
                    }
                } elseif ($item['dcu_cdo_id'] == 2) { // DOCS. INTERNOS
                    if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkDevolverItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span> Devolver dinero</span></a></li>';
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                        $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">check_circle</i></a>';
                    }
                } elseif ($item['dcu_cdo_id'] == 3) { // DOCS. SERVICIOS PÚBLICOS
                    if ($item['dcu_loc_id'] == 1) { // LIMA
                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkDevolverItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span> Devolver dinero</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                            $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">check_circle</i></a>';
                        }
                    } else { // OTROS
                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkDevolverItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span> Devolver dinero</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                            $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">check_circle</i></a>';
                        }
                    }
                } elseif ($item['dcu_cdo_id'] == 4) // DOCS. OTROS
                {
                    if ($item['dcu_tdo_id'] == 13 || $item['dcu_tdo_id'] == 14) // FACTURA NO DOMICILIADA U OTROS
                    {
                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkDevolverItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span> Devolver dinero</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                            $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">check_circle</i></a>';
                        }
                    } elseif ($item['dcu_tdo_id'] == 19 || $item['dcu_tdo_id'] == 20) // PLANILLAS Y TRIBUTOS
                    {
                        if ($item['dcu_loc_id'] == 1) // LIMA
                        {
                            if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkDevolverItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span> Devolver dinero</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                                $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">check_circle</i></a>';
                            }
                        } else // OTROS
                        {
                            if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkDevolverItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span> Devolver dinero</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                                $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">check_circle</i></a>';
                            }
                        }
                    }
                }
            } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_COMPLETADO) {
                $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_COMPLETADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">assignment</i> <span> Ver sustento</span></a></li>';
                $tplOpciones = '- - -';
            } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_CANCELADO) {
                $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_CANCELADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
            }

            // Estados documento
            if ($item['dcu_estado'] == '') {
                $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . 'SIN DOCUMENTO' . '</p></div> ';
            } else {
                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                }
            }

            if ($item['fon_fot_id'] == 3) { //Si es de reposición el estado que mostrará será la de la orden de pago
                if ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_REGISTRADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                } elseif ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_INGRESADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                } elseif ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_APROBADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                } elseif ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_DESAPROBADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                } elseif ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_APROBADO_ADM) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
                } elseif ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_DESAPROBADO_ADM) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';
                } elseif ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_VERIFICADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
                } elseif ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_ANULADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';
                } elseif ($ordenPagoReposicion->op_estado == DCN_ORDEN_ESTADO_ID_PAGADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                }
            }

            if ($item['frd_comentario_entregado'] != '') {
                $numeroRandom = rand();
                $tplEntregado = $item['frd_monto_entregado'];
                $tplEntregado .=    '<div id="' . $item['frd_id'] . $numeroRandom . '" class="icon material-icons">mail</div> 
								<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="' . $item['frd_id'] . $numeroRandom . '">' . $item['frd_comentario_entregado'] . '</div>';
            } else {
                $tplEntregado = $item['frd_monto_entregado'];
            }

            if ($item['frd_comentario_devuelto'] != '') {
                $numeroRandom = rand();
                $tplDevuelto = $item['frd_monto_devuelto'];
                $tplDevuelto .= '<div id="' . $item['frd_id'] . $numeroRandom . '" class="icon material-icons">mail</div> 
								<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="' . $item['frd_id'] . $numeroRandom . '">' . $item['frd_comentario_devuelto'] . '</div>';
            } else {
                $tplDevuelto = $item['frd_monto_devuelto'];
            }

            $tool .= '</ul>';

            $getSubDivisionesFondoItem = $tblFondoDetalle->getAll(['fod_id_padre' => $item['fod_id']]);

            if (count($getSubDivisionesFondoItem) > 0) {
                $esPadre = 1;
            } else {
                $esPadre = 0;
            }

            $fondo_monto_real = $item['dcu_importe'];
            if ($item['fon_fot_id'] == 3) {
                $fondo_monto_real = $ordenPagoReposicion->op_importe;
            }

            $listaRendicionDetalle[] = [
                'idrendiciondetalle'            => $item['frd_id'],
                'idfondodetalle'                => $item['fod_id'],
                'tool'                          => $tool,
                'estado'                        => $estado,
                'tpl_estado'                    => $tplEstado,
                'tpl_estado_documento'          => $tplEstadoDocumento,
                'tipo_documento'                => $item['tdo_nombre'],
                'fondo_motivo'                  => $item['fod_motivo'],
                'fondo_monto_estimado'          => $item['fod_monto_estimado'],
                'tpl_rendicion_monto_entregado' => $tplEntregado,
                'fondo_monto_real'              => $fondo_monto_real,
                'tpl_rendicion_monto_devuelto'  => $tplDevuelto,
                'tpl_opciones'                  => $tplOpciones,
                'es_padre'                      => $esPadre
            ];

            $contadorRegistros++;
        }

        $response = array('data' => $listaRendicionDetalle, 'count' => $contadorRegistros);

        echo $_GET['callback'] . '(' . json_encode($response) . ')';
    }

    public function listadoSubItemsFondoRendicionDetalle()
    {
        $callback = $_GET['callback'];
        $idFondoDetalle = $_POST['idFondoDetalle'];

        $tblFondoRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();

        $listaSubItemsFondoRendicionDetalle = [];

        $contadorRegistros = 0;

        $rsSubItemsFondoRendicionDetalle = $tblFondoRendicionDetalle->getSubItemsFondoRendicionDetalle($idFondoDetalle);

        foreach ($rsSubItemsFondoRendicionDetalle as $item) {
            $tool = '<a id="tool' . $item['frd_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
						<i class="material-icons">more_vert</i>
					</a>
					<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['frd_id'] . '">';

            if ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_REGISTRADO) {
                $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_REGISTRADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkEntregaItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span>Entregar</span></a></li>';
                $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonEntregaItem" title="Esto entrega el dinero" data-iditemrendicion="' . $item['frd_id'] . '" data-montosolicitado="' . $item['fod_monto_estimado_2'] . '" href="#"><i class="material-icons">monetization_on</i></a>';
            } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_ENTREGADO) {
                $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_ENTREGADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkEntregaItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span>Editar entrega</span></a></li>';
                $tplOpciones = '- - -';
            } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_EN_PROCESO) {
                $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_EN_PROCESO;
                $tplEstado = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">assignment</i> <span> Ver sustento</span></a></li>';
                $tplOpciones = '- - -';

                if ($item['dcu_cdo_id'] == 1) // DOCS. FINANCIEROS
                {
                    //$tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="'.$item['frd_id'].'" data-iddocumento="'.$item['dcu_id'].'" href="#"><i class="material-icons">check_circle</i></a>';
                    if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkDevolverItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span> Devolver dinero</span></a></li>';
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                        $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">check_circle</i></a>';
                    }
                } elseif ($item['dcu_cdo_id'] == 2) // DOCS. INTERNOS
                {
                    if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkDevolverItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span> Devolver dinero</span></a></li>';
                        $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                        $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">check_circle</i></a>';
                    }
                } elseif ($item['dcu_cdo_id'] == 3) // DOCS. SERVICIOS PÚBLICOS
                {
                    if ($item['dcu_loc_id'] == 1) // LIMA
                    {
                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkDevolverItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span> Devolver dinero</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                            $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">check_circle</i></a>';
                        }
                    } else // OTROS
                    {
                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkDevolverItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span> Devolver dinero</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                            $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">check_circle</i></a>';
                        }
                    }
                } elseif ($item['dcu_cdo_id'] == 4) // DOCS. OTROS
                {
                    if ($item['dcu_tdo_id'] == 13 || $item['dcu_tdo_id'] == 14) // FACTURA NO DOMICILIADA U OTROS
                    {
                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkDevolverItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span> Devolver dinero</span></a></li>';
                            $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                            $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">check_circle</i></a>';
                        }
                    } elseif ($item['dcu_tdo_id'] == 19 || $item['dcu_tdo_id'] == 20) // PLANILLAS Y TRIBUTOS
                    {
                        if ($item['dcu_loc_id'] == 1) // LIMA
                        {
                            if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkDevolverItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span> Devolver dinero</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                                $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">check_circle</i></a>';
                            }
                        } else // OTROS
                        {
                            if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkDevolverItem" data-iditemrendicion="' . $item['frd_id'] . '"><i class="material-icons">monetization_on</i> <span> Devolver dinero</span></a></li>';
                                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">check_circle</i> <span> Completar</span></a></li>';
                                $tplOpciones = '<a class="mdl-button mdl-js-button mdl-button--icon MR_buttonCompletarItem" data-iditemrendicion="' . $item['frd_id'] . '" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">check_circle</i></a>';
                            }
                        }
                    }
                }
            } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_COMPLETADO) {
                $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_COMPLETADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

                $tool .= '<li class="mdl-menu__item"><a href="#" class="MR_linkVerDocumento" data-iddocumento="' . $item['dcu_id'] . '"><i class="material-icons">assignment</i> <span> Ver sustento</span></a></li>';
            } elseif ($item['frd_estado'] == FONDO_RENDICION_DETALLE_ESTADO_ID_CANCELADO) {
                $estado = FONDO_RENDICION_DETALLE_ESTADO_FORMAT_CANCELADO;
                $tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
            }

            // Estados documento
            if ($item['dcu_estado'] == '') {
                $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . 'SIN DOCUMENTO' . '</p></div> ';
            } else {
                if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_INGRESADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-blue-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_APROBADO_ADM . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_DESAPROBADO_ADM . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_VERIFICADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_ANULADO . '</p></div> ';
                } elseif ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $tplEstadoDocumento = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_PAGADO . '</p></div> ';
                }
            }

            if ($item['frd_comentario_entregado'] != '') {
                $numeroRandom = rand();
                $tplEntregado = $item['frd_monto_entregado'];
                $tplEntregado .=    '<div id="' . $item['frd_id'] . $numeroRandom . '" class="icon material-icons">mail</div> 
								<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="' . $item['frd_id'] . $numeroRandom . '">' . $item['frd_comentario_entregado'] . '</div>';
            } else {
                $tplEntregado = $item['frd_monto_entregado'];
            }

            if ($item['frd_comentario_devuelto'] != '') {
                $numeroRandom = rand();
                $tplDevuelto = $item['frd_monto_devuelto'];
                $tplDevuelto .= '<div id="' . $item['frd_id'] . $numeroRandom . '" class="icon material-icons">mail</div> 
								<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="' . $item['frd_id'] . $numeroRandom . '">' . $item['frd_comentario_devuelto'] . '</div>';
            } else {
                $tplDevuelto = $item['frd_monto_devuelto'];
            }

            $tool .= '</ul>';

            $listaSubItemsFondoRendicionDetalle[] =    [
                'idrendiciondetalle'                    => $item['frd_id'],
                'idfondodetalle'                        => $item['fod_id'],
                'tool'                                     => $tool,
                'estado'                                 => $estado,
                'tpl_estado'                             => $tplEstado,
                'tpl_estado_documento'                    => $tplEstadoDocumento,
                'tipo_documento'                        => $item['tdo_nombre'],
                'fondo_motivo'                            => $item['fod_motivo'],
                'fondo_monto_estimado'                    => $item['fod_monto_estimado'],
                'tpl_rendicion_monto_entregado'            => $tplEntregado,
                'fondo_monto_real'                        => $item['dcu_importe'],
                'tpl_rendicion_monto_devuelto'            => $tplDevuelto,
                'tpl_opciones'                            => $tplOpciones
            ];

            $contadorRegistros++;
        }

        $response = array('data' => $listaSubItemsFondoRendicionDetalle, 'count' => $contadorRegistros);

        echo $_GET['callback'] . '(' . json_encode($response) . ')';
    }

    public function entregarItemRendicion()
    {
        header('Content-Type: application/json');

        if ($_POST['MR_iptIdItemRendicion'] == '') {
            $error['MR_iptIdItemRendicion'] = 'Item no definido';
        }

        if ($_POST['MR_iptMontoEntregado'] == '') {
            $error['MR_iptMontoEntregado'] = 'Ingrese el monto a entregar';
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();

        $editDataRendicionDetalle = [
            'frd_monto_entregado'         => $_POST['MR_iptMontoEntregado'],
            'frd_comentario_entregado'     => $_POST['MR_iptComentarioEntregado'],
            'frd_estado'                 => FONDO_RENDICION_DETALLE_ESTADO_ID_ENTREGADO
        ];

        $tblRendicionDetalle->update($editDataRendicionDetalle, ['conditions' => 'frd_id = ?', 'bind' => [$_POST['MR_iptIdItemRendicion']]]);

        // Registrar sucesos
        global $scs;

        $scs->registrarSuceso(PROC_FONDO_RENDICION_DETALLE, $_POST['MR_iptIdItemRendicion'], HITO_FONDO_RENDICION_DETALLE_ENTREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $editDataRendicionDetalle);

        $response = ['status' => 2];
        echo json_encode($response);
        exit();
    }

    public function devolverItemRendicion()
    {
        header('Content-Type: application/json');

        if ($_POST['MR_iptIdItemRendicion'] == '') {
            $error['MR_iptIdItemRendicion'] = 'Item no definido';
        }

        if ($_POST['MR_iptMontoDevuelto'] == '') {
            $error['MR_iptMontoDevuelto'] = 'Ingrese el monto que se esta devolviendo';
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();

        $editDataRendicionDetalle = [
            'frd_monto_devuelto'         => $_POST['MR_iptMontoDevuelto'],
            'frd_comentario_devuelto'     => $_POST['MR_iptComentarioDevuelto']
        ];

        $tblRendicionDetalle->update($editDataRendicionDetalle, ['conditions' => 'frd_id = ?', 'bind' => [$_POST['MR_iptIdItemRendicion']]]);

        // Registrar sucesos
        global $scs;

        $scs->registrarSuceso(PROC_FONDO_RENDICION_DETALLE, $_POST['MR_iptIdItemRendicion'], HITO_FONDO_RENDICION_DETALLE_DEVUELTO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $editDataRendicionDetalle);

        $response = ['status' => 2];

        echo json_encode($response);

        exit();
    }

    public function completarItemRendicion()
    {
        header('Content-Type: application/json');

        $idItemRendicion = $_POST['idItemRendicion'];
        $idDocumento = $_POST['idDocumento'];

        if ($idItemRendicion != '' && $idDocumento != '') {
            $tblPeriodo = new Main_Ds_Periodo();
            $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
            $tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
            $tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();
            $tblFondo = new Fondos_Ds_Fondo();
            $tblRendicion = new Fondos_Ds_FondoRendicion();
            $tblRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

            $tblRendicionDetalle->update(['frd_estado' => FONDO_RENDICION_DETALLE_ESTADO_ID_COMPLETADO], ['conditions' => 'frd_id = ?', 'bind' => [$idItemRendicion]]);

            $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

            $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsDcnDocumento['dcu_pdi_id']]);
            $rsPeriodo = $tblPeriodo->getRow(['prd_id' => $rsPeriodoSemanaIso['pdi_prd_id']]);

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
                    'pgd_rte_numero'        => $rsDcnDocumento['dcu_rte_numero'],
                    'pgd_rte_nombre'        => $rsDcnDocumento['dcu_rte_nombre'],
                    'pgd_rte_direccion'     => $rsDcnDocumento['dcu_rte_direccion'],
                    'pgd_rte_estado'        => $rsDcnDocumento['dcu_rte_estado'],
                    'pgd_rte_condicion'     => $rsDcnDocumento['dcu_rte_condicion'],
                    'pgd_ptp_id'            => $rsDcnDocumento['dcu_dtp_id'],
                    'pgd_pfp_id'            => $rsDcnDocumento['dcu_dfp_id'],
                    'pgd_tim_id'            => $rsDcnDocumento['dcu_tim_id'],
                    'pgd_monto_pago'        => $rsDcnDocumento['dcu_importe_neto'],
                    'pgd_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                    'pgd_hora_registro'     => $fechaRegistro->format('H:i:s'),
                    'pgd_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                    'pgd_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
                    'pgd_estado'            => DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PAGADO,
                    'pgd_situacion'         => 0
                ];

                $idItemProgramacionDetalle = $tblPrpProgramacionDetalle->insert($datosDocumentoProgramacion);

                if ($idItemProgramacionDetalle !== FALSE) {
                    $tblDcnDocumento->actualizarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_PAGADO);
                    $ordenPago = (array) (new R())->get(TBL_DCN_DOCUMENTO_ORDEN_PAGO, 'op_dcu_id', $idDocumento);
                    $tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
                    $tblDcnDocumentoOrdenPago->actualizarEstadoNuevo($ordenPago['op_id'], DCN_ORDEN_ESTADO_ID_PAGADO);
                }
            }

            // Registrar sucesos
            global $scs;
            $scs->registrarSuceso(PROC_FONDO_RENDICION_DETALLE, $idItemRendicion, HITO_FONDO_RENDICION_DETALLE_COMPLETADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

            $rsRendicion = $tblRendicion->getRendicionByItem($idItemRendicion);
            $rsCantidadItemsRendicion = $tblRendicion->getRendicionCantidadItems($rsRendicion['fre_id']);
            $rsCantidadItemsCompletadoRendicion = $tblRendicion->getRendicionItemsCompletado($rsRendicion['fre_id']);

            if ($rsCantidadItemsRendicion['numero_items'] == $rsCantidadItemsCompletadoRendicion['numero_items']) {
                // Completa la rendición
                $tblRendicion->update(['fre_estado' => FONDO_RENDICION_ESTADO_ID_COMPLETADO], ['conditions' => 'fre_id = ?', 'bind' => [$rsRendicion['fre_id']]]);

                // Completa el fondo
                $tblFondo->actualizarEstado($rsRendicion['fre_fon_id'], FONDO_ESTADO_ID_COMPLETADO);

                // Registrar sucesos
                global $scs;
                $scs->registrarSuceso(PROC_FONDO_RENDICION, $rsRendicion['fre_id'], HITO_FONDO_RENDICION_COMPLETADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
            }
        } else {
            print_r('Error general');
            exit();
        }

        echo json_encode(['status' => 2]);
    }
}
