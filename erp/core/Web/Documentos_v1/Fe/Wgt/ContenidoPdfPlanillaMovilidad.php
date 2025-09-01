<?php

class Documentos_Fe_Wgt_ContenidoPdfPlanillaMovilidad
{
    public function render($idDocumento = '')
    {
    	
     /*   $datas = bmgPrm(2);
        $data = explode("-", $datas);*/
        $idDocumento = $idDocumento;
        //$idOrden = $data[1];

        $volt = new Volt();

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento;
        $tblDcnDocumentoDetalle = new Documentos_Ds_DcnDocumentoDetalle;
        $tblDncDocumentoSunat = new Documentos_Ds_DcnDocumentoSunat();

        $verDocumento = $tblDcnDocumento->verificarVerDocumento($idDocumento);

        $volt->verDocumento = $verDocumento;

        if ($verDocumento) {
            $tblUsuario = new Usuarios_Ds_Usuario();
            $tblEmpresa = new Empresas_Ds_Empresa();
            $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
            $tblLocalidad = new Main_Ds_Localidad();
            $tblPersonaPersona = new Personas_Ds_PersonaPersona();
            $tblPersona = new Personas_Ds_Persona();
            $tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
            $tblDcnTipoDocumento = new Documentos_Ds_DcnTipoDocumento();
            $tblDcnTipoMotivo = new Documentos_Ds_DcnTipoMotivo();
            $tblDcnTipoPago = new Documentos_Ds_DcnTipoPago();
            $tblDcnFormaPago = new Documentos_Ds_DcnFormaPago();
            $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
            $tblFctTipoMonedaCambio = new Facturacion_Ds_FctTipoMonedaCambio();
            $tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();
            $tblFctTipoNotaDebito = new Facturacion_Ds_FctTipoNotaDebito();
            $tblDcnDocumentoArchivo = new Documentos_Ds_DcnDocumentoArchivo();
            $tblDcnDocumentoDcnRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();
            $tblDcnDocumentoRegimen = new Documentos_Ds_DcnDocumentoRegimen();
            $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();
            $tblDcnDocumentoOrdenPagoAccion = new Documentos_Ds_DcnDocumentoOrdenPagoAccion();
            $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
            $tblPeriodo = new Main_Ds_Periodo();
            $tblFondo = new Fondos_Ds_Fondo();
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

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

                    $gastosMovilidadPorDia = $tblDcnDocumentoDetalle->getGastosMovilidadPorDia($itemDocumento['ddd_movilidad_fecha_gasto'],$itemDocumento['ddd_dcu_id']);

                    if ($gastosMovilidadPorDia['ddd_id_maximo'] == $itemDocumento['ddd_id']) {
                        $rsItemDocumento['ddd_movilidad_importe_gastado_dia'] = $gastosMovilidadPorDia['ddd_movilidad_importe_gastado_dia'];
                    } else {
                        $rsItemDocumento['ddd_movilidad_importe_gastado_dia'] = '- - -';
                    }

                    $listaDocumentoDetalle[] = $rsItemDocumento;
                }
            }

            $rsDcnDocumentoSunat = $tblDncDocumentoSunat->getRow(['dcs_dcu_id' => $idDocumento]);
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
            $rsDcnTipoMotivo = $tblDcnTipoMotivo->getRow(['dtm_id' => $rsDcnDocumento['dcu_dtm_id']]);
            $rsDcnTipoPago = $tblDcnTipoPago->getRow(['dtp_id' => $rsDcnDocumento['dcu_dtp_id']]);
            $rsDcnFormaPago = $tblDcnFormaPago->getRow(['dfp_id' => $rsDcnDocumento['dcu_dfp_id']]);
            $rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsDcnDocumento['dcu_tim_id']]);
            $rsFctTipoNotaCredito = $tblFctTipoNotaCredito->getRow(['tnc_id' => $rsDcnDocumento['dcu_tnc_id']]);
            $rsFctTipoNotaDebito = $tblFctTipoNotaDebito->getRow(['tnd_id' => $rsDcnDocumento['dcu_tnd_id']]);
            $rsDocumentoArchivo = $tblDcnDocumentoArchivo->getArchivosByDocumento($idDocumento);
            foreach ($rsDocumentoArchivo as $key => $documentoArchivo) {
                if ($documentoArchivo["dca_fecha_registro"] != null) {
                    $fechaRegistro = new DateTime($documentoArchivo['dca_fecha_registro']);
                    $fechaRegistro = $fechaRegistro->format('d/m/Y');
                    $rsDocumentoArchivo[$key]["dca_fecha_registro"] = $fechaRegistro;
                }
            }
            //comentado provisional
            $rsDocumentoCuentas = $tblDcnDocumentoDcnRemitenteCuenta->getCuentasPorIdDocumento($idDocumento);
            $rsDcnDocumentoOrdenPagoAcciones = $tblDcnDocumentoOrdenPagoAccion->getAll(['opa_op_id' => $idOrden]);
            //fin
            $rsDcnDocumentoRegimen = $tblDcnDocumentoRegimen->getRow(['dcr_dcu_id' => $idDocumento]);
            $rsDcnDocumentoAcciones = $tblDcnDocumentoAccion->getAll(['dca_dcu_id' => $idDocumento]);

            $listaPersonaAcciones = [];
            $listaPersonaOrdenesAcciones = [];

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
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_EN_CUOTAS;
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
                    }elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_BLOQUEO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_BLOQUEO;
                    } elseif ($itemAccion['dca_tipo'] == DCN_DOCUMENTO_ESTADO_ID_DESBLOQUEO) {
                        $rsPersona['dca_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_DESBLOQUEO;
                    }

                    if ($itemAccion['dca_comentario'] != '') {
                        $rsPersona['dca_comentario'] = $itemAccion['dca_comentario'];
                    }

                    $listaPersonaAcciones[] = $rsPersona;
                }
            }

            $valorTipoCambio = $tblFctTipoMonedaCambio->getTipoCambioFecha($rsDcnDocumento['dcu_fecha_emision']);
            
            if($rsDcnDocumento['dcu_fecha_recepcion'] && $rsDcnDocumento['dcu_hora_recepcion']){
            	$fechaRecepcion = new DateTime($rsDcnDocumento['dcu_fecha_recepcion'] . ' ' . $rsDcnDocumento['dcu_hora_recepcion']);
            	$rsDcnDocumento['dcu_fecha_recepcion_format'] = $fechaRecepcion->format('d/m/Y');
            	$rsDcnDocumento['dcu_hora_recepcion_format'] = $fechaRecepcion->format('G:i A');
            }
           
            if($rsDcnDocumento['dcu_fecha_emision'] && $rsDcnDocumento['dcu_hora_emision']){
            	$fechaEmision = new DateTime($rsDcnDocumento['dcu_fecha_emision'] . ' ' . $rsDcnDocumento['dcu_hora_emision']);
            	$rsDcnDocumento['dcu_fecha_emision_format'] = $fechaEmision->format('d/m/Y');
            }
            if($rsDcnDocumento['dcu_fecha_vencimiento']){
            	 $fechaVencimiento = new DateTime($rsDcnDocumento['dcu_fecha_vencimiento']);
            	$rsDcnDocumento['dcu_fecha_vencimiento_format'] = $fechaVencimiento->format('d/m/Y');
            	$rsDcnDocumento['dcu_anio_vencimiento_format'] = $fechaVencimiento->format('Y');
            	$rsDcnDocumento['dcu_semana_vencimiento_format'] = $fechaVencimiento->format('W');
            }

           

            $rsPeriodo = $tblPeriodo->getRow(['prd_periodo' => $rsDcnDocumento['dcu_anio_vencimiento_format']]);

            $rsPeriodoSemanaIsoProgramacion = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsDcnDocumento['dcu_pdi_id']]);
            $rsPeriodoSemanaIsoSustento = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsDcnDocumento['dcu_pdi_id_sustento']]);

            $fechaInicioProgramacion = new DateTime($rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio']);
            $fechaFinProgramacion = new DateTime($rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin']);
            $fechaInicioSustento = new DateTime($rsPeriodoSemanaIsoSustento['pdi_fecha_inicio']);
            $fechaFinSustento = new DateTime($rsPeriodoSemanaIsoSustento['pdi_fecha_fin']);
            $rsPeriodoSemanaIsoProgramacion['pdi_fecha_inicio_programacion_format'] = $fechaInicioProgramacion->format('d/m/Y');
            $rsPeriodoSemanaIsoProgramacion['pdi_fecha_fin_programacion_format'] = $fechaFinProgramacion->format('d/m/Y');
            $rsPeriodoSemanaIsoSustento['pdi_fecha_inicio_sustento_format'] = $fechaInicioSustento->format('d/m/Y');
            $rsPeriodoSemanaIsoSustento['pdi_fecha_fin_sustento_format'] = $fechaFinSustento->format('d/m/Y');

            $rsPeriodoSemanaIsoVencimiento = $tblPeriodoSemanaIso->getRow(['pdi_numero' => $rsDcnDocumento['dcu_semana_vencimiento_format'], 'pdi_prd_id' => $rsPeriodo['prd_id']]);

            $fechaInicioVencimiento = new DateTime($rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio']);
            $fechaFinVencimiento = new DateTime($rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin']);
            $rsPeriodoSemanaIsoVencimiento['pdi_fecha_inicio_vencimiento_format'] = $fechaInicioVencimiento->format('d/m/Y');
            $rsPeriodoSemanaIsoVencimiento['pdi_fecha_fin_vencimiento_format'] = $fechaFinVencimiento->format('d/m/Y');

            $rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $rsDcnDocumento['dcu_fod_id']]);
            $rsFondo = $tblFondo->getRow(['fon_id' => $rsFondoDetalle['fod_fon_id']]);

            if ($rsDcnDocumento['dcu_fondo_nuevo'] == 1) {
                $fondo = (array) (new R())->get(TBL_FONDO, 'fon_id', $rsDcnDocumento['dcu_fod_id']);
                $fondoDetalle = (array) (new R())->get(TBL_FONDO_DETALLE, 'fod_fon_id', $rsDcnDocumento['dcu_fod_id']);

                $rsFondoDetalle['fod_fon_id'] = $fondo['fon_id'];
                $rsFondoDetalle['fod_id'] = $fondoDetalle['fod_id'];
                $rsFondo['fon_codigo'] = $fondo['fon_codigo'];
            }

            $tblUsuario = new Usuarios_Ds_Usuario();
            $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
            if ($rsUsuario['usu_nuevo_permiso'] == 0) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
            } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
            }

            $tblPersonaPersona = new Personas_Ds_PersonaPersona();
            $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

            if (count($rsPersonaUsuario) > 0) {
                foreach ($rsPersonaUsuario as $item) {
                    $listaPersonaUsuario[] = $item['usu_id'];
                }
            }

            if (in_array($rsDcnDocumento['dcu_usu_id_propietario'], $listaPersonaUsuario)) {
                $supervisorPropietario = 1;
            } else {
                $supervisorPropietario = 0;
            }

            if ($tipoUsuario == 3 || $tipoUsuario == 4) { // Usuario Contador o Gerencial
                if (in_array($_SESSION[FE_USER_SESSION]['usu_id'], $listaPersonaUsuario)) {
                    $supervisorContador = 1;
                } else {
                    $supervisorContador = 0;
                }
            }

            // Para botones de antes y después
            $previous = $tblDcnDocumento->showPreviousDocument($idDocumento, $rsDcnDocumento['dcu_cdo_id'], $tipoUsuario);
            $next = $tblDcnDocumento->showNextDocument($idDocumento, $rsDcnDocumento['dcu_cdo_id'], $tipoUsuario);

            // id del usuario en sesión
            $idUsuarioSesion = $_SESSION[FE_USER_SESSION]['usu_id'];
		
				$rsPersonaTrabajador = $tblPersona->getRow(['prs_id' => ($rsDcnDocumento['dcu_prs_id_movilidad'] != '') ? $rsDcnDocumento['dcu_prs_id_movilidad'] : $rsDcnDocumento['dcu_prs_id_propietario'] ]);
				
				$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
				$rsPersonaEmpresaTrabajador = $tblPersonaEmpresa->getRow(['phe_prs_id' => $rsPersonaTrabajador['prs_id'], 'phe_principal' => 1 ]);
				
				$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
				$tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
				$tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
		
				$rsEmpresaAreaTrabajador = $tblEmpresaArea->getRow(['ema_id' => $rsPersonaEmpresaTrabajador['phe_ema_id']]);
				$rsEmpresaCargoTabajador = $tblEmpresaCargo->getRow(['emc_id' => $rsPersonaEmpresaTrabajador['phe_emc_id']]);
				$rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow(['etr_id' => $rsPersonaEmpresaTrabajador['phe_etr_id']]);
				
				$volt->PersonaTrabajador = $rsPersonaTrabajador;
				$volt->PersonaAreaTrabajador = $rsEmpresaAreaTrabajador;
				$volt->PersonaCargoTrabajador = $rsEmpresaCargoTabajador;
            
            $Periodo = $tblPeriodo->getRow(['prd_id' => $rsPeriodoSemanaIsoProgramacion['pdi_prd_id']]); 

            // token
            $token = uniqid();
			
			$volt->Periodo = $Periodo;
            $volt->rsDcnDocumento = $rsDcnDocumento;
            $volt->listaDocumentoDetalle = $listaDocumentoDetalle;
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
            $volt->valorTipoCambio = $valorTipoCambio;
            $volt->rsFctTipoNotaCredito = $rsFctTipoNotaCredito;
            $volt->rsFctTipoNotaDebito = $rsFctTipoNotaDebito;
            $volt->rsFormaPago = $rsFormaPago;
            $volt->rsDocumentoArchivo = $rsDocumentoArchivo;
            $volt->rsDcnDocumentoRegimen = $rsDcnDocumentoRegimen;
            $volt->listaPersonaAcciones = $listaPersonaAcciones;
            $volt->rsPeriodoSemanaIsoProgramacion = $rsPeriodoSemanaIsoProgramacion;
            $volt->rsPeriodoSemanaIsoSustento = $rsPeriodoSemanaIsoSustento;
            $volt->rsPeriodoSemanaIsoVencimiento = $rsPeriodoSemanaIsoVencimiento;
            $volt->rsFondoDetalle = $rsFondoDetalle;
            $volt->rsFondo = $rsFondo;
            $volt->tipoUsuario = $tipoUsuario;
            $volt->supervisorPropietario = $supervisorPropietario;
            $volt->supervisorContador = $supervisorContador;
            $volt->previous = $previous['dcu_id'];
            $volt->next = $next['dcu_id'];
            $volt->token = $token;
            $volt->idUsuarioSesion = $idUsuarioSesion;

            //comentado provisonalmente
            if (count($rsDocumentoCuentas) > 0) {
                $volt->rsDocumentoCuentas = $rsDocumentoCuentas;
            }

            //Agregado
            if ($rsDcnDocumento['dcu_version'] == 2) {
                $tblOpago = new Documentos_Ds_DcnDocumentoOrdenPago();
                $rsOrdenPago = $tblOpago->getRow(['op_id' => $idOrden]);

                $fechaVencimiento = new DateTime($rsOrdenPago['op_fecha_venc']);
                $rsOrdenPago['op_fecha_venc_format'] = $fechaVencimiento->format('d/m/Y');

                $rsPeriodoSemanaIsoSustentoOrden = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsOrdenPago['op_pdi_id']]);

                $volt->rsOrdenPago = $rsOrdenPago;
                $volt->rsPeriodoSemanaIsoSustentoOrden = $rsPeriodoSemanaIsoSustentoOrden;
                $inicio = new DateTime($rsPeriodoSemanaIsoSustentoOrden['pdi_fecha_inicio']);
                $fin    = new DateTime($rsPeriodoSemanaIsoSustentoOrden['pdi_fecha_fin']);
                $volt->rsPeriodoSemanaIsoOrdenInicio = $inicio->format('d/m/Y');
                $volt->rsPeriodoSemanaIsoOrdenFin = $fin->format('d/m/Y');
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
                        }elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_BLOQUEO) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_BLOQUEO;
                        }elseif ($itemAccion['opa_tipo'] == DCN_DOCUMENTO_ESTADO_ID_DESBLOQUEO) {
                            $rsPersona['opa_tipo_format'] = DCN_DOCUMENTO_ESTADO_FORMAT_DESBLOQUEO;
                        }

                        if ($itemAccion['opa_comentario'] != '') {
                            $rsPersona['opa_comentario'] = $itemAccion['opa_comentario'];
                        }

                        $listaPersonaOrdenesAcciones[] = $rsPersona;
                    }
                }

                $volt->listaPersonaOrdenesAcciones = $listaPersonaOrdenesAcciones;
            }
            //Fin

            $permisoFormatear = 0;
            $rsUsuario = $tblUsuario->getRow(array('usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']));
            if ($rsUsuario['usu_permisos'] != '') {
                $permisoFormatear = (json_decode($rsUsuario['usu_permisos']))->formatear;
            }

            $permisoFormatear == 1 ? true : false;
            $volt->permisoFormatear = $permisoFormatear;

            if ($rsDcnDocumento['dcu_version'] == 1) {
                $formatear = true;
                if ($rsDcnDocumento['dcu_fondo_nuevo'] == 1) {
                    $fondo = $tblFondo->getRow(['fon_id' => $rsDcnDocumento['dcu_fod_id']]);
                    if ($fondo !== false) {
                        if ($fondo['fon_nuevo'] == 1) {
                            if ($fondo['fon_fot_id'] != 3) {
                                if (in_array($rsDcnDocumento['dcu_estado'], [DCN_DOCUMENTO_ESTADO_ID_REGISTRADO, DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO, DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO, DCN_DOCUMENTO_ESTADO_ID_PAGADO])) {
                                    $formatear = false;
                                }
                            } else {
                                $formatear = false;
                            }
                        } else {
                            $formatear = false;
                        }
                    } else {
                        if (in_array($rsDcnDocumento['dcu_estado'], [DCN_DOCUMENTO_ESTADO_ID_REGISTRADO, DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO, DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO, DCN_DOCUMENTO_ESTADO_ID_PAGADO])) {
                            $formatear = false;
                        }
                    }
                } else {
                    if (in_array($rsDcnDocumento['dcu_estado'], [DCN_DOCUMENTO_ESTADO_ID_REGISTRADO, DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO, DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO, DCN_DOCUMENTO_ESTADO_ID_PAGADO])) {
                        $formatear = false;
                    }
                }
                $volt->formatear = $formatear;
            }
            
            $contenidoPdf = $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_pdf_planilla_movilidad.tpl');
            //------------------------------------------------------------------------------------------------------------------------//
            
            $pdf = new MyTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

            // set document information
            $pdf->SetCreator(PDF_CREATOR);
            $pdf->SetAuthor('prueba');
            $pdf->SetTitle('titulo');
            $pdf->SetSubject('Comprobante N°: 1');
            $pdf->SetKeywords('Prueba');

            // set header and footer fonts
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);

            // set default monospaced font
            $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

            // set margins
            //$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
            $pdf->SetMargins('10', '10', '10');
            $pdf->SetHeaderMargin('10');
            $pdf->SetFooterMargin('10');

            // set auto page breaks
            $pdf->SetAutoPageBreak(TRUE, '10');

            // set image scale factor
            $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

            // set some language-dependent strings (optional)
            if (@file_exists(dirname(__FILE__) . '/lang/spa.php')) {
                require_once(dirname(__FILE__) . '/lang/spa.php');
                $pdf->setLanguageArray($l);
            }

            // set font
            //$pdf->SetFont('helvetica', 'B', 20);				
            $pdf->SetFont('helvetica', '', 8, '', 'default', false);
            // add a page
            $pdf->AddPage('P', 'A4');

            $html = <<<EOD
			$contenidoPdf
EOD;

            $pdf->writeHTML($html, true, false, false, false, '');

            // -----------------------------------------------------------------------------
            ob_end_clean();
            
            
            $tblDocumentoPdfArchivo = new Documentos_Ds_DcnDocumentoPdfArchivo();

            $rsDocumentoPdfArchivo = $tblDocumentoPdfArchivo->getRow(['ws_dpa_dcu_id' => $idDocumento, 'ws_dpa_cdo_id' => $rsDcnClaseDocumento['cdo_id'], 'ws_dpa_tdo_id' => $rsDcnTipoDocumento['tdo_id']]);
            
            
            if ($rsDocumentoPdfArchivo === FALSE) // SI ES LA PRIMERA VEZ QUE SE GENERARÁ EL PDF DE LA PLANILLA
            {
                $dataArchivo =    [
                    'ws_dpa_dcu_id'        => $idDocumento,
                    'ws_dpa_cdo_id'        => $rsDcnClaseDocumento['cdo_id'],
                    'ws_dpa_tdo_id'        => $rsDcnTipoDocumento['tdo_id'],
                    'ws_dpa_nombre' 	   => 'planilla_movilidad_'.$idDocumento,
                    'ws_dpa_extension'     => 'pdf',
                ];

                $idDocumentoPdfArchivo = $tblDocumentoPdfArchivo->insert($dataArchivo);
                
               
                if ($idDocumentoPdfArchivo !== FALSE) {
                    $fileOutput = 'planilla_movilidad_' . $idDocumento;
                    $pdf->Output(constant('DIR_DOCUMENTOS_EMP_PDF_' . $rsDcnDocumento['dcu_emp_id']) . DS . $fileOutput . '.pdf', 'F');
                }
            } else {
                @unlink(constant('DIR_DOCUMENTOS_EMP_PDF_' . $rsDcnDocumento['dcu_emp_id']) . DS . 'planilla_movilidad_' . $idDocumento . '.pdf');

                $fileOutput = 'planilla_movilidad_' . $idDocumento;
                $pdf->Output(constant('DIR_DOCUMENTOS_EMP_PDF_' . $rsDcnDocumento['dcu_emp_id']) . DS . $fileOutput . '.pdf', 'F');
            }

            return TRUE;
            
        }
        
        return FALSE;
        //sendJson($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'ver_documento.tpl'));
    }
}
