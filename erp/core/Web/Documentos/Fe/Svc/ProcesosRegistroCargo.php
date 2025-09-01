<?php

class Documentos_Fe_Svc_ProcesosRegistroCargo
{
    public function listadoDocumentosRegistrados()
    {
        echo Documentos_Fe_Wgt_ListadoDocumentosParaCargo::render();
    }

    public function listaDocumentosPropietario()
    {
        $callback = $_GET['callback'];

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $rsDocumentos = $tblDcnDocumento->getDocumentosPropietarioSituacionTenencia();

        $listaDocumentos = [];

        if (count($rsDocumentos['rs']) > 0) {
            foreach ($rsDocumentos['rs'] as $item) {
                switch ($item['dcu_estado']) {
                    case DCN_DOCUMENTO_ESTADO_ID_REGISTRADO:
                        $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                        $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                        break;

                    default:
                        $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                        break;
                }

                $listaDocumento[] =    [
                    'id_documento'    => $item['dcu_id'],
                    'tipo_documento' => $item['tdo_nombre'],
                    'serie'         => $item['dcu_serie'],
                    'codigo'        => $item['dcu_numero'],
                    'empresa'        => ucwords(mb_strtolower($item['emp_nombre'])),
                    'area'            => ucwords(mb_strtolower($item['ema_area'])),
                    'localidad'     => ucwords(mb_strtolower($item['loc_nombre'])),
                    'f_registro'    => $item['dcu_fecha_registro'],
                    'h_registro'    => $item['dcu_hora_registro'],
                    'estado'        => $estado,
                    'tpl_estado'    => $tplEstado,
                    'id_estado'     => $item['dcu_estado'],
                    'ruc_dni'        => $item['dcu_rte_numero'],
                    'persona'        => ucwords(mb_strtolower($item['dcu_rte_nombre'])),
                    'importe'        => $item['tim_simbolo'] . ' ' . $item['dcu_importe'],
                ];
            }
        }

        $response = ['data' => $listaDocumento, 'count' => $rsDocumentos['total']];
        echo $callback . '(' . json_encode($response) . ')';
    }

    public function listaDetalleCargoPrepare()
    {
        $callback = $_GET['callback'];

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $rsDocumentos = $tblDcnDocumento->getDocumentosPropietarioPrepare($_SESSION['_prepareDocumentoCargo']['detalle'], $params);

        $listaDocumento = array();

        if (count($rsDocumentos['rs']) > 0) {
            foreach ($rsDocumentos['rs'] as $item) {
                switch ($item['dcu_estado']) {
                    case DCN_DOCUMENTO_ESTADO_ID_REGISTRADO:
                        $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                        $tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO . '</p></div> ';
                        break;

                    default:
                        $estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
                        break;
                }

                $tool = '<a id="tool' . $item['dcu_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['dcu_id'] . '">';

                $tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="CD_lnkVistaDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">assignment</i> <span>Vista rápida</span></a></li>';
                $tool .= '<li class="mdl-menu__item"><a class="CD_lnkQuitarDocumento" data-iddocumento="' . $item['dcu_id'] . '" href="#"><i class="material-icons">remove_circle</i> <span>Quitar</span></a></li>';

                $tool .= '</ul>';

                $listaDocumento[] =    [
                    'id_documento'    => $item['dcu_id'],
                    'tool'            => $tool,
                    'tipo_documento' => $item['tdo_nombre'],
                    'serie'         => $item['dcu_serie'],
                    'codigo'        => $item['dcu_numero'],
                    'empresa'        => ucwords(mb_strtolower($item['emp_nombre'])),
                    'area'            => ucwords(mb_strtolower($item['ema_area'])),
                    'localidad'     => ucwords(mb_strtolower($item['loc_nombre'])),
                    'f_registro'    => $item['dcu_fecha_registro'],
                    'h_registro'    => $item['dcu_hora_registro'],
                    'estado'        => $estado,
                    'tpl_estado'    => $tplEstado,
                    'id_estado'     => $item['dcu_estado'],
                    'ruc_dni'        => $item['dcu_rte_numero'],
                    'persona'        => ucwords(mb_strtolower($item['dcu_rte_nombre'])),
                    'importe'        => $item['tim_simbolo'] . ' ' . $item['dcu_importe'],
                ];
            }
        }

        $response = ['data' => $listaDocumento, 'count' => $rsDocumentos['total']];
        echo $callback . '(' . json_encode($response) . ')';
    }

    public function agregarDocumentoCargo()
    {
        header('Content-Type: application/json');

        if ($_POST['CD_iptIdsDocumentos'] == '') {
            $error['CD_iptIdsDocumentos'] = 'Seleccione al menos un opcion de la lista';
        }

        if (count($error) > 0) {
            echo json_encode(['status' => 1, 'error' => $error]);
            exit();
        }

        $listaIds = explode(',', $_POST['CD_iptIdsDocumentos']);

        $listaDetalleCargo = $_SESSION['_prepareDocumentoCargo']['detalle'];

        foreach ($listaIds as $id) {
            $idExiste = false;

            foreach ($listaDetalleCargo as $item) {
                if ($id == $item) {
                    $idExiste = true;
                }
            }

            if (!$idExiste) {
                $_SESSION['_prepareDocumentoCargo']['detalle'][] = $id;
            }
        }

        echo json_encode(['status' => 2]);
        exit();
    }

    public function quitarDocumentoCargo()
    {
        if ($_POST['idDocumento'] != '') {
            foreach ($_SESSION['_prepareDocumentoCargo']['detalle'] as $key => $value) {
                if ($_POST['idDocumento'] == $value) {
                    unset($_SESSION['_prepareDocumentoCargo']['detalle'][$key]);
                }
            }
        }
    }

    public function guardarCargoDocumento()
    {
        if ($_POST['CD_iptIdColaborador'] == '') {
            $error['CD_iptIdColaborador'] = 'Seleccione un colaborador';
        }

        if (count($_SESSION['_prepareDocumentoCargo']['detalle']) <= 0) {
            $error['detalle_cargo'] = 'Agrege al menos un documento';
        }

        if (count($error) > 0) {
            echo json_encode(['status' => 1, 'error' => $error]);
            exit();
        }

        $listaDetalleCargo = $_SESSION['_prepareDocumentoCargo']['detalle'];

        $tblPersona = new Personas_Ds_Persona();

        $tblLocalidad = new Main_Ds_Localidad();

        $rsPersonaDestinatario = $tblPersona->getPersonaUsuario($_POST['CD_iptIdColaborador']);

        $tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo();

        $correlativo = $tblDcnDocumentoCargo->getCorrelativo();

        $fechaRegistro = new DateTime();

        $tblPeriodo = new Main_Ds_Periodo();

        $rsPeriodo = $tblPeriodo->getPeriodoActual();

        $codigoCargoDocumento = $rsPeriodo['prd_periodo'] . '-' . str_pad((int)$correlativo + 1, 8, "0", STR_PAD_LEFT);

        $datosCargo = [
            'dcc_correlativo' => (int)$correlativo + 1,
            'dcc_codigo' => $codigoCargoDocumento,
            'dcc_prd_id' => $rsPeriodo['prd_id'],
            'dcc_loc_id' =>  $tblLocalidad->getLocalidadSesion(),
            'dcc_usu_id_de' => $_SESSION[FE_USER_SESSION]['usu_id'],
            'dcc_prs_id_de' => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
            'dcc_usu_id_para' => $rsPersonaDestinatario['usu_id'],
            'dcc_prs_id_para' => $rsPersonaDestinatario['prs_id'],
            'dcc_estado' =>     DCN_DOCUMENTO_CARGO_ESTADO_ID_REGISTRADO,
            //'dcc_fecha_recepcion' => $fechaRegistro->format('Y-m-d'),
            //'dcc_hora_recepcion' => $fechaRegistro->format('H:i:s'),
            'dcc_fecha_registro' => $fechaRegistro->format('Y-m-d'),
            'dcc_hora_registro' => $fechaRegistro->format('H:i:s'),
            'dcc_observacion' => $_POST['CD_iptComentarioCargo'],
            'dcc_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id'],
            'dcc_prs_id_creador' => $_SESSION[FE_USER_SESSION]['usu_prs_id']
        ];

        $idCargoDocumento = $tblDcnDocumentoCargo->insert($datosCargo);

        if ($idCargoDocumento !== FALSE) {
            global $scs;

            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

            //registro de suceso
            $scs->registrarSuceso(PROC_DOCUMENTO_CARGO, $idCargoDocumento, HITO_DOCUMENTO_CARGO_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosCargo);

            $tblDcnDocumentoCargoDetalle = new Documentos_Ds_DcnDocumentoCargoDetalle();

            foreach ($listaDetalleCargo as $item) {
                $datosDetalleCargo = [
                    'dcd_dcu_id' => $item,
                    'dcd_dcc_id' => $idCargoDocumento,
                    //'dcd_observacion' => 
                    'dcd_estado' => DCN_DOCUMENTO_CARGO_ITEM_ESTADO_ID_REGISTRADO,
                    'dcd_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                    'dcd_hora_registro' => $fechaRegistro->format('H:i:s'),
                    'dcd_fecha_recepcion' => $fechaRegistro->format('Y-m-d'),
                    'dcd_hora_recepcion' => $fechaRegistro->format('H:i:s'),
                    'dcd_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id'],
                    'dcd_prs_id_creador' => $_SESSION[FE_USER_SESSION]['usu_prs_id']
                ];

                $idDetalleCargo = $tblDcnDocumentoCargoDetalle->insert($datosDetalleCargo);

                if ($idDetalleCargo !== FALSE) {
                    //cambiar de situación del documento
                    $tblDcnDocumento->cambiarSituacion($item, DCN_DOCUMENTO_SITUACION_DERIVADO);

                    //registro de suceso
                    $scs->registrarSuceso(PROC_DOCUMENTO_CARGO_ITEM, $idDetalleCargo, HITO_DOCUMENTO_CARGO_ITEM_AGREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDetalleCargo);
                }
            }
        }
        unset($_SESSION['_prepareDocumentoCargo']);

        $response = array('status' => 2);
        echo json_encode($response);
        exit();
    }
}
