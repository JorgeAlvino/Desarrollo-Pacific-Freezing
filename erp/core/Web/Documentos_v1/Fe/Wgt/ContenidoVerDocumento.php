<?php

class Documentos_Fe_Wgt_ContenidoVerDocumento
{
    public function render()
    {
        $idDocumento = $_POST['idDocumento'];

        $volt = new Volt();

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento;
        $tblDcnDocumentoDetalle = new Documentos_Ds_DcnDocumentoDetalle;
        $tblDncDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

        $verDocumento = $tblDcnDocumento->verificarVerDocumento($idDocumento);

        $volt->verDocumento = $verDocumento;

        if ($verDocumento) {
            $tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
            $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();
            $tblDcnDocumentoArchivo = new Documentos_Ds_DcnDocumentoArchivo();
            $tblDcnDocumentoDcnComplemento = new Documentos_Ds_DcnDocumentoDcnComplemento();
            $tblDcnDocumentoDcnRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();
            $tblDcnDocumentoRegimen = new Documentos_Ds_DcnDocumentoRegimen();
            $tblDcnFormaPago = new Documentos_Ds_DcnFormaPago();
            $tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
            $tblDcnTipoPago = new Documentos_Ds_DcnTipoPago();
            $tblEmpresa = new Empresas_Ds_Empresa();
            $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
            $tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();
            $tblFctTipoNotaDebito = new Facturacion_Ds_FctTipoNotaDebito();
            $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
            $tblFondo = new Fondos_Ds_Fondo();
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
            $tblLocalidad = new Main_Ds_Localidad();
            $tblPeriodo = new Main_Ds_Periodo();
            $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
            $tblUsuario = new Usuarios_Ds_Usuario();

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

                    if ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_FORMATEADO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_FORMATEADO;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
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

            if ($rsDcnDocumento['dcu_fondo_nuevo'] == 1 && $rsDcnDocumento['dcu_version'] == 1) {
                if ($rsFondo['fon_fot_id'] != 3) {
                    $rsFondo = $tblFondo->getRow(['fon_id' => $rsDcnDocumento['dcu_fod_id']]);
                    $rsFondoDetalle = array(
                        'fod_motivo' => $rsFondo['fon_motivo'],
                    );
                }
            }

            $tblUsuario = new Usuarios_Ds_Usuario();
            $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
            if ($rsUsuario['usu_nuevo_permiso'] == 0) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
            } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
            }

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
            $volt->rsDcnTipoPago = $rsDcnTipoPago;
            $volt->rsDcnFormaPago = $rsDcnFormaPago;
            $volt->rsTipoMoneda = $rsTipoMoneda;
            $volt->rsFctTipoNotaCredito = $rsFctTipoNotaCredito;
            $volt->rsFctTipoNotaDebito = $rsFctTipoNotaDebito;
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

            if (count($rsDocumentoCuentas) > 0) {
                $volt->rsDocumentoCuentas = $rsDocumentoCuentas;
            }
        }

        return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_documento.tpl');
    }
}
