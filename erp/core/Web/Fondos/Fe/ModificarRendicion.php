<?php

class Fondos_Fe_ModificarRendicion
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $idFondoRendicion = bmgPrm(2);

        $tblFondo = new Fondos_Ds_Fondo();
        $tblFondoAccion = new Fondos_Ds_FondoAccion();
        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
        $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
        $tblFondoRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();
        $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();
        $tblPeriodo = new Main_Ds_Periodo();
        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
        $tblEmpresa = new Personas_Ds_PersonaEmpresa();
        $tblLocalidad = new Main_Ds_Localidad();
        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $tblPrpTipoPago = new Programacion_Ds_PrpTipoPago();
        $tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();
        $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
        $tblUsuario = new Usuarios_Ds_Usuario();
        $tblPersona = new Personas_Ds_Persona();
        $tblDcnTipoArchivo = new Documentos_Ds_DcnTipoArchivo();

        $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_id' => $idFondoRendicion]);
        $rsFondo = $tblFondo->getRow(['fon_id' => $rsFondoRendicion['fre_fon_id']]);
        $rsFondoTotal = $tblFondo->getNumeroSumatoriaItemsFondoNuevo($rsFondo['fon_id']);
        $rsFondoEntregado = $tblFondoRendicionArchivo->getSumatoriaArchivosAdjuntos($idFondoRendicion);
        $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getListOptions();
        $rsEmpresa = $tblEmpresa->getEmpresasEntornoTrabajoPersona();
        $rsLocalidad = $tblLocalidad->getAll();
        $rsEmpresaArea = $tblEmpresaArea->getAll();
        $rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsFondo['fon_tim_id']]);
        $rsDcnTipoArchivo = $tblDcnTipoArchivo->getAll(['tia_estado' => 1]);
        foreach ($rsDcnTipoArchivo as $key => $tipoarchivo) {
            if ($tipoarchivo['tia_id'] != 2 && $tipoarchivo['tia_id'] != 29 && $tipoarchivo['tia_id'] != 31) {
                unset($rsDcnTipoArchivo[$key]);
            }
        }

        $listadoArchivosGuardados = (new Fondos_Fe_Wgt_ContenidoListadoArchivosGuardados())->render($idFondoRendicion);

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

        $listaAcciones = $tblFondoAccion->getAllInOrder(['foa_fon_id' => $rsFondoRendicion['fre_fon_id']], 'foa_id');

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

        $esFondoNuevo = ($rsFondo['fon_nuevo'] == 1) ? true : false;
        $esReembolso =  ($rsFondo['fon_fot_id'] == 3) ? true : false;

        if ($esFondoNuevo) {
            if (!$esReembolso) {
            } else {
                $rsFondoDetalle = $tblFondoDetalle->getFondoItems($rsFondo['fon_id']);
                $rsFondoTotal['importe_sumado_simbolo'] = $rsFctTipoMoneda['tim_simbolo'] . " " . number_format($tblFondo->getSumatoriaDocumentosValidadosReembolso($rsFondoDetalle), 2, '.', ',');
            }
        }

        $volt = new Volt();

        $volt->rsFondoRendicion = $rsFondoRendicion;
        $volt->rsFondo = $rsFondo;
        $volt->rsFondoTotal = $rsFondoTotal;
        $volt->rsFondoEntregado = $rsFondoEntregado;
        $volt->rsPeriodoSemanaIso = $rsPeriodoSemanaIso;
        $volt->rsEmpresa = $rsEmpresa;
        $volt->rsLocalidad = $rsLocalidad;
        $volt->rsEmpresaArea = $rsEmpresaArea;
        $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
        $volt->listaPersonaAcciones = $listaPersonaAcciones;
        $volt->rsDcnTipoArchivo = $rsDcnTipoArchivo;
        $volt->listadoArchivosGuardados = $listadoArchivosGuardados;
        $volt->esFondoNuevo = $esFondoNuevo;
        $volt->esReembolso = $esReembolso;

        sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'modificar_rendicion.tpl'));
    }
}
