<?php

class Fondos_Fe_ModificarFondo
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $idFondo = bmgPrm(2);

        $tblEmpresa = new Empresas_Ds_Empresa();
        $tblLocalidad = new Main_Ds_Localidad();
        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $tblPrpTipoPago = new Programacion_Ds_PrpTipoPago();
        $tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();
        $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
        $tblUsuario = new Usuarios_Ds_Usuario();
        $tblPersona = new Personas_Ds_Persona();
        $tblPeriodo = new Main_Ds_Periodo();
        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
        $tblPrioridad = new Main_Ds_Prioridad();
        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblFondoTipo = new Fondos_Ds_FondoTipo();
        $tblFondo = new Fondos_Ds_Fondo();
        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
        $tblFondoAccion = new Fondos_Ds_FondoAccion();

        $rsFondo = $tblFondo->getRow(['fon_id' => $idFondo]);
        $rsFondoDetalle = $tblFondoDetalle->getRow(['fod_fon_id' => $idFondo]);
        $rsPeriodoSemanaPosteriores = $tblPeriodoSemanaIso->getPeriodoSemanaPosteriores();
        $rsEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'];
        $idEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $rsLocalidad = $tblLocalidad->getAll();
        $rsEmpresaArea = $tblEmpresaArea->getAll();
        $rsPrpTipoPago = $tblPrpTipoPago->getAll(['ptp_id' => 1]);
        $rsPrpFormaPago = $tblPrpFormaPago->getAll(['pfp_id' => 1]);
        $rsFctTipoMoneda = $tblFctTipoMoneda->getAll();

        $rsEmpresaRow = $tblEmpresa->getRow(array('emp_id' => $rsFondo['fon_emp_id']));
        $rsLocalidadRow = $tblLocalidad->getRow(array('loc_id' => $rsFondo['fon_loc_id']));
        $rsEmpresaAreaRow = $tblEmpresaArea->getRow(array('ema_id' => $rsFondo['fon_ema_id']));
        $rsPrpTipoPagoRow = $tblPrpTipoPago->getRow(['ptp_id' => $rsFondo['fon_ptp_id']]);
        $rsPrpFormaPagoRow = $tblPrpFormaPago->getRow(['pfp_id' => $rsFondo['fon_pfp_id']]);
        $rsFctTipoMonedaRow = $tblFctTipoMoneda->getRow(['tim_id' => $rsFondo['fon_tim_id']]);
        $rsPeriodoRow = $tblPeriodo->getRow(['prd_id' => $rsFondo['fon_prd_id']]);
        $rsPeriodoSemanaIsoRow = $tblPeriodoSemanaIso->getPeriodoSemanaActual($rsFondo['fon_pdi_id']);
        $rsPrioridadRow = $tblPrioridad->getRow(['pri_id' => $rsFondo['fon_pri_id']]);
        $rsFondoTipoRow = $tblFondoTipo->getRow(['fot_id' => $rsFondo['fon_fot_id']]);
        if ($rsFondoTipoRow['fot_id'] == 3) {
            $esReposicion = true;
        } else {
            $esReposicion = false;
        }
        $rsFondoTotal = $tblFondo->getNumeroSumatoriaItemsFondo($idFondo);

        $rsFondoAcciones[] =    [
            'foa_id'                => NULL,
            'foa_fon_id'            => $rsFondo['fon_id'],
            'foa_usu_id_creador'    => $rsFondo['fon_usu_id_creador'],
            'foa_prs_id_creador'    => $rsFondo['fon_prs_id_creador'],
            'foa_tipo'              => FONDO_ESTADO_ID_REGISTRADA,
            'foa_observacion'       => NULL,
            'foa_fecha_registro'    => $rsFondo['fon_fecha_registro'],
            'foa_hora_registro'     => $rsFondo['fon_hora_registro']
        ];

        $listaAcciones = $tblFondoAccion->getAllInOrder(['foa_fon_id' => $rsFondo['fon_id']], 'foa_id');

        foreach ($listaAcciones as $item) {
            $rsFondoAcciones[] = $item;
        }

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

                if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_REGISTRADA) {
                    $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_REGISTRADO;
                }
                if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_INGRESADO) {
                    $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_INGRESADO;
                }
                if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_APROBADO) {
                    $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_APROBADO;
                }
                if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_DESAPROBADO) {
                    $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_DESAPROBADO;
                }
                if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_EN_PROCESO) {
                    $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_EN_PROCESO;
                }
                if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_CANCELADO) {
                    $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_CANCELADO;
                }
                if ($itemAccion['foa_tipo'] == FONDO_ESTADO_ID_COMPLETADO) {
                    $rsPersona['foa_tipo_format'] = FONDO_ESTADO_FORMAT_COMPLETADO;
                }
                if ($itemAccion['foa_observacion'] != '') {
                    $rsPersona['foa_observacion'] = $itemAccion['foa_observacion'];
                }

                $listaPersonaAcciones[] = $rsPersona;
            }
        }

        if ($rsFondo['fon_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) {
            $usuarioCreador = 1;
        } else {
            $usuarioCreador = 0;
        }

        $fondoDetalle = (array) (new R())->getAll(TBL_FONDO_DETALLE, 'fod_fon_id', $idFondo);

        $sustentar = false;
        /* foreach ($fondoDetalle as $item) {
            $item = (array) $item;
            $fondoRendicionDetalle = (array) (new R())->get(TBL_FONDO_RENDICION_DETALLE, 'frd_fod_id', $item['fod_id']);
            if ($fondoRendicionDetalle['frd_estado'] == 1) {
                $sustentar = true;
            }
        } */
        if ($rsFondo['fon_nuevo'] == 1) {
            $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
            $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();

            $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_nuevo_fondo' => 1, 'fre_fon_id' => $idFondo]);
            $countFondoRendicionArchivo = $tblFondoRendicionArchivo->getTotalArchivosAdjuntos($rsFondoRendicion['fre_id']);
            if ($countFondoRendicionArchivo != 0) {
                $sustentar = true;
            }

            if ($esReposicion) {
                $sustentar = false;
            }
        }

        $ingresarDocumentos = false;
        $termineSustentar = true;
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $rsDcnDocumentos = $tblDcnDocumento->getAll(['dcu_fod_id' => $rsFondo['fon_id'], 'dcu_fondo_nuevo' => 1]);
        if (count($rsDcnDocumentos) > 0) {
            $documentosIngresados = 0;
            $denegados = 0;
            $documentosRegistrados = 0;
            foreach ($rsDcnDocumentos as $documento) {
                if ($documento['dcu_estado'] != DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $documentosIngresados++;
                }
                if ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                    $documentosRegistrados++;
                }
                if ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $denegados++;
                } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    $denegados++;
                }
                /* if ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    $documentosIngresados++;
                } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    $documentosIngresados++;
                } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    $documentosIngresados++;
                } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    $documentosIngresados++;
                } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    $documentosIngresados++;
                } elseif ($documento['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    $documentosIngresados++;
                } */
            }
            /*if (count($rsDcnDocumentos) == $documentosIngresados) {
                $termineSustentar = true;
            }*/
            if (count($rsDcnDocumentos) == $denegados) {
                $termineSustentar = false;
            }
            if ($documentosRegistrados == 0) {
                $ingresarDocumentos = false;
            } else {
                $ingresarDocumentos = true;
            }
        }

        if ($rsFondo['fon_nuevo'] == 1) {
            $listadoArchivosGuardados = (new Fondos_Fe_Wgt_ListadoArchivosGuardados())->render($idFondo);
        }

        $volt = new Volt();
        $volt->test_the_if = true;

        $volt->rsFondo = $rsFondo;
        $volt->rsFondoDetalle = $rsFondoDetalle;
        $volt->rsPeriodoSemanaPosteriores = $rsPeriodoSemanaPosteriores;
        $volt->rsEmpresaEntornoTrabajo = $rsEmpresaEntornoTrabajo;
        $volt->idEmpresaEntornoTrabajo = $idEmpresaEntornoTrabajo;
        $volt->rsLocalidad = $rsLocalidad;
        $volt->rsEmpresaArea = $rsEmpresaArea;
        $volt->rsPrpTipoPago = $rsPrpTipoPago;
        $volt->rsPrpFormaPago = $rsPrpFormaPago;
        $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
        $volt->rsEmpresaRow = $rsEmpresaRow;
        $volt->rsLocalidadRow = $rsLocalidadRow;
        $volt->rsEmpresaAreaRow = $rsEmpresaAreaRow;
        $volt->rsPrpTipoPagoRow = $rsPrpTipoPagoRow;
        $volt->rsPrpFormaPagoRow = $rsPrpFormaPagoRow;
        $volt->rsFctTipoMonedaRow = $rsFctTipoMonedaRow;
        $volt->rsPeriodoRow = $rsPeriodoRow;
        $volt->rsPeriodoSemanaIsoRow = $rsPeriodoSemanaIsoRow;
        $volt->rsPrioridadRow = $rsPrioridadRow;
        $volt->rsFondoTipoRow = $rsFondoTipoRow;
        $volt->rsFondoTotal = $rsFondoTotal;
        $volt->listaPersonaAcciones = $listaPersonaAcciones;
        $volt->esReposicion = $esReposicion;
        $volt->sustentar = $sustentar;
        $volt->ingresarDocumentos = $ingresarDocumentos;
        $volt->termineSustentar = $termineSustentar;
        $volt->listadoArchivosGuardados = $listadoArchivosGuardados;
        $volt->usuarioCreador = $usuarioCreador;

        sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'modificar_fondo.tpl'));
    }
}
