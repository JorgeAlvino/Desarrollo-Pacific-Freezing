<?php

class Programacion_Fe_VerOrdenPago
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $idOrdenPago = bmgPrm(2);

        $volt = new Volt();

        $tblEmpresa = new Empresas_Ds_Empresa();
        $tblLocalidad = new Main_Ds_Localidad();
        $tblPrpTipoPago = new Programacion_Ds_PrpTipoPago();
        $tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();
        $tblEntidadFinanciera = new Main_Ds_EntidadFinanciera();
        $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
        $tblDcnDestinatarioCuenta = new Documentos_Ds_DcnDestinatarioCuenta();
        $tblTipoCuenta = new Main_Ds_TipoCuenta();
        $tblUsuario = new Usuarios_Ds_Usuario();
        $tblPeriodo = new Main_Ds_Periodo();
        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
        $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
        $tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();
        $tblPrpOrdenPagoAccion = new Programacion_Ds_PrpOrdenPagoAccion();
        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();

        $rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $idOrdenPago]);
        $rsPrpOrdenPagoTotal = $tblPrpOrdenPago->getNumeroSumatoriaPagosOrdenPago($idOrdenPago);
        $fechaRegistro = new DateTime($rsPrpOrdenPago['pop_fecha_registro'] . ' ' . $rsPrpOrdenPago['pop_hora_registro']);

        if ($rsPrpOrdenPago !== FALSE) {
            switch ($rsPrpOrdenPago['pop_estado']) {
                case PRP_ORDEN_PAGO_ESTADO_ID_REGISTRADO:
                    $estadoOrdenPago = PRP_ORDEN_PAGO_ESTADO_FORMAT_REGISTRADO;
                    break;
                case PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO:
                    $estadoOrdenPago = PRP_ORDEN_PAGO_ESTADO_FORMAT_INGRESADO;
                    break;
                case PRP_ORDEN_PAGO_ESTADO_ID_APROBADO:
                    $estadoOrdenPago = PRP_ORDEN_PAGO_ESTADO_FORMAT_APROBADO;
                    break;
                case PRP_ORDEN_PAGO_ESTADO_ID_DESAPROBADO:
                    $estadoOrdenPago = PRP_ORDEN_PAGO_ESTADO_FORMAT_DESAPROBADO;
                    break;
                case PRP_ORDEN_PAGO_ESTADO_ID_EJECUTADO:
                    $estadoOrdenPago = PRP_ORDEN_PAGO_ESTADO_FORMAT_EJECUTADO;
                    break;
                case PRP_ORDEN_PAGO_ESTADO_ID_PAGADO:
                    $estadoOrdenPago = PRP_ORDEN_PAGO_ESTADO_FORMAT_PAGADO;
            }

            $rsPrpOrdenPago['pop_estado_format'] = $estadoOrdenPago;

            $rsPersonaCreador = $tblUsuario->getUsuarioPersona($rsPrpOrdenPago['pop_usu_id_creador']);
            $rsPersonaCreador['prs_nombres_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_nombres']));
            $rsPersonaCreador['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_paterno']));
            $rsPersonaCreador['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersonaCreador['prs_apellido_materno']));
            $rsPersonaCreador['prs_cargo_format'] = ucwords(mb_strtolower($rsPersonaCreador['emc_cargo']));
            $rsPersonaCreador['ppa_tipo_registrado'] = 'Registrado';
            $rsPersonaCreador['pop_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
            $rsPersonaCreador['pop_hora_registro_format'] = $fechaRegistro->format('H:i:s');

            $rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $rsPrpOrdenPago['pop_emp_id']));
            $rsLocalidad = $tblLocalidad->getRow(array('loc_id' => $rsPrpOrdenPago['pop_loc_id']));
            $rsPrpTipoPago = $tblPrpTipoPago->getRow(['ptp_id' => $rsPrpOrdenPago['pop_ptp_id']]);
            $rsPrpFormaPago = $tblPrpFormaPago->getRow(['pfp_id' => $rsPrpOrdenPago['pop_pfp_id']]);
            $rsEntidadFinanciera = $tblEntidadFinanciera->getRow(['efi_id' => $rsPrpOrdenPago['pop_efi_id']]);
            $rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsPrpOrdenPago['pop_tim_id']]);
            $rsDcnDestinatarioCuenta = $tblDcnDestinatarioCuenta->getRow(['ddc_id' => $rsPrpOrdenPago['pop_ddc_id']]);
            $rsTipoCuenta = $tblTipoCuenta->getRow(['tcu_id' => $rsDcnDestinatarioCuenta['ddc_tcu_id']]);
            $rsPeriodo = $tblPeriodo->getRow(['prd_id' => $rsPrpOrdenPago['pop_prd_id']]);
            $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getPeriodoSemanaActual($rsPrpOrdenPago['pop_pdi_id']);

            $rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getOrdenPagoItems($rsPrpOrdenPago['pop_id']);

            $rsPrpOrdenPagoAcciones = $tblPrpOrdenPagoAccion->getAllInOrder(['ppa_pop_id' => $idOrdenPago], 'ppa_tipo');

            $listaPersonaAcciones = [];

            if (count($rsPrpOrdenPagoAcciones) > 0) {
                foreach ($rsPrpOrdenPagoAcciones as $itemAccion) {
                    $rsPersona = $tblUsuario->getUsuarioPersona($itemAccion['ppa_usu_id']);

                    $rsPersona['prs_nombres_format'] = ucwords(mb_strtolower($rsPersona['prs_nombres']));
                    $rsPersona['prs_apellido_paterno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_paterno']));
                    $rsPersona['prs_apellido_materno_format'] = ucwords(mb_strtolower($rsPersona['prs_apellido_materno']));
                    $rsPersona['prs_cargo_format'] = ucwords(mb_strtolower($rsPersona['emc_cargo']));

                    $fechaAccion = new DateTime($itemAccion['ppa_fecha_registro'] . ' ' . $itemAccion['ppa_hora_registro']);

                    $rsPersona['ppa_fecha_registro_format'] = $fechaAccion->format('d/m/Y');
                    $rsPersona['ppa_hora_registro_format'] = $fechaAccion->format('H:i:s');

                    if ($itemAccion['ppa_tipo'] == PRP_ORDEN_PAGO_ESTADO_ID_INGRESADO) {
                        $rsPersona['ppa_tipo_format'] = PRP_ORDEN_PAGO_ESTADO_FORMAT_INGRESADO;
                    }

                    if ($itemAccion['ppa_tipo'] == PRP_ORDEN_PAGO_ESTADO_ID_APROBADO) {
                        $rsPersona['ppa_tipo_format'] = PRP_ORDEN_PAGO_ESTADO_FORMAT_APROBADO;
                    }

                    if ($itemAccion['ppa_tipo'] == PRP_ORDEN_PAGO_ESTADO_ID_DESAPROBADO) {
                        $rsPersona['ppa_tipo_format'] = PRP_ORDEN_PAGO_ESTADO_FORMAT_DESAPROBADO;
                    }

                    if ($itemAccion['ppa_tipo'] == PRP_ORDEN_PAGO_ESTADO_ID_EJECUTADO) {
                        $rsPersona['ppa_tipo_format'] = PRP_ORDEN_PAGO_ESTADO_FORMAT_EJECUTADO;
                    }

                    if ($itemAccion['ppa_tipo'] == PRP_ORDEN_PAGO_ESTADO_ID_PAGADO) {
                        $rsPersona['ppa_tipo_format'] = PRP_ORDEN_PAGO_ESTADO_FORMAT_PAGADO;
                    }

                    if ($itemAccion['ppa_observacion'] != '') {
                        $rsPersona['ppa_observacion'] = $itemAccion['ppa_observacion'];
                    }

                    $listaPersonaAcciones[] = $rsPersona;
                }
            }

            // Obtengo el tipo de usuario
            $tblUsuario = new Usuarios_Ds_Usuario();
            $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
            if ($rsUsuario['usu_nuevo_permiso'] == 0) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_ORDENES_PAGO);
            } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_ORDENES_PAGO);
            }

            $creador = ($rsPrpOrdenPago['pop_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id']) ? true : false;

            // Obtengo el listado de dependientes
            $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuario($_SESSION[FE_USER_SESSION]['usu_prs_id']);
            $listaPersonaUsuario = array();
            if (count($rsPersonaUsuario) > 0) {
                foreach ($rsPersonaUsuario as $item) {
                    $listaPersonaUsuario[] = $item['usu_id'];
                }
            }
            $supervisor = (in_array($rsPrpOrdenPago['pop_usu_id_creador'], $listaPersonaUsuario)) ? true : false;

            $archivoConstancia = $tblPrpOrdenPagoArchivo->getRow(['poa_pop_id' =>  $idOrdenPago, 'poa_tipo_archivo' => 2, 'poa_eliminado' => 0]);
            if ($archivoConstancia != '') {
                $archivoConstanciaId = $archivoConstancia['poa_id'];
                $archivoConstancia = true;
            } else {
                $archivoConstanciaId = 0;
                $archivoConstancia = false;
            }

            $archivoVoucher = $tblPrpOrdenPagoArchivo->getRow(['poa_pop_id' =>  $idOrdenPago, 'poa_tipo_archivo' => 3, 'poa_eliminado' => 0]);
            if ($archivoVoucher == '') {
                $archivoVoucherId = 0;
                $archivoVoucher = false;
            } else {
                $archivoVoucherId = $archivoVoucher['poa_id'];
                $archivoVoucher = true;
            }
        }

        $volt->id_root = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];

        $volt->rsEmpresa = $rsEmpresa;
        $volt->rsLocalidad = $rsLocalidad;
        $volt->rsPersonaCreador = $rsPersonaCreador;
        $volt->rsPrpTipoPago = $rsPrpTipoPago;
        $volt->rsPrpFormaPago = $rsPrpFormaPago;
        $volt->rsEntidadFinanciera = $rsEntidadFinanciera;
        $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
        $volt->rsDcnDestinatarioCuenta = $rsDcnDestinatarioCuenta;
        $volt->rsTipoCuenta = $rsTipoCuenta;
        $volt->rsPrpOrdenPago = $rsPrpOrdenPago;
        $volt->rsPrpOrdenPagoTotal = $rsPrpOrdenPagoTotal;
        $volt->rsPrpOrdenPagoDetalle = $rsPrpOrdenPagoDetalle;
        $volt->rsPeriodo = $rsPeriodo;
        $volt->rsPeriodoSemanaIso = $rsPeriodoSemanaIso;
        $volt->listaPersonaAcciones = $listaPersonaAcciones;
        $volt->estadoOrdenPago = $rsPrpOrdenPago['pop_estado'];
        $volt->tipoUsuario = $tipoUsuario;
        $volt->creador = $creador;
        $volt->supervisor = $supervisor;
        $volt->archivoConstancia = $archivoConstancia;
        $volt->archivoConstanciaId = $archivoConstanciaId;
        $volt->archivoVoucher = $archivoVoucher;
        $volt->archivoVoucherId = $archivoVoucherId;

        sendJson($volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'ver_orden_pago.tpl'));
    }
}
