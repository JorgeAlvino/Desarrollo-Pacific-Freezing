<?php

class Fondos_Fe_Svc_ProcesosRegistroFondo
{
    public function cargarListaArchivos()
    {
        echo (new Fondos_Fe_Wgt_ListadoArchivosCargados())->render();
    }

    public function cargarListaArchivosGuardados()
    {
        $idFondo = $_POST['idfondo'];
        echo (new Fondos_Fe_Wgt_ListadoArchivosGuardados())->render($idFondo);
    }

    public function guardarFondo()
    {
        header('Content-Type: application/json');

        if ($_POST['RF_iptTipoSolicitudFondo'] == 1) // Si es programado
        {
            if ($_POST['RF_iptLocalidad'] == 0) {
                $error['RF_iptLocalidad'] = 'Seleccione una localidad';
            }

            if ($_POST['RF_iptEmpresaArea'] == 0) {
                $error['RF_iptEmpresaArea'] = 'Seleccione un área';
            }

            if ($_POST['RF_iptPeriodoSemana'] == 0) {
                $error['RF_iptPeriodoSemana'] = 'Seleccione una semana';
            }

            if ($_POST['RF_iptTipoPago'] == 0) {
                $error['RF_iptTipoPago'] = 'Seleccione un tipo de pago';
            }

            if ($_POST['RF_iptFormaPago'] == 0) {
                $error['RF_iptFormaPago'] = 'Seleccione una forma de pago';
            }

            if ($_POST['RF_iptTipoMoneda'] == 0) {
                $error['RF_iptTipoMoneda'] = 'Ingrese un tipo de moneda';
            }

            /** Validación de semana de programación **/
            if ($_POST['RF_iptPeriodoSemana'] != '') {
                $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
                $rsSiguienteSemana = $tblPeriodoSemanaIso->getPeriodoSemanaSiguiente($_POST['RF_iptPeriodoSemana']);

                $time = time();
                $rsDias = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");
                $dia = $rsDias[date("w")]; // Variable que almacena el día actual en el servidor
                $hora = date("H:i:s", $time); // Variable que almacena la hora actual en el servidor

                if ($rsSiguienteSemana['siguiente_semana'] == $_POST['RF_iptPeriodoSemana']) {
                    if ($dia == 'sábado') {
                        if ($hora >= '18:00:00') {
                            $error['error_semana_programacion'] = 'Solo se puede asignar la siguiente semana hasta antes del sabado a las 6:00 PM. Por favor, Seleccione otra semana.';
                        }
                    } elseif ($dia == 'domingo') {
                        $error['error_semana_programacion'] = 'Solo se puede asignar la siguiente semana hasta antes del sabado a las 6:00 PM. Por favor, Seleccione otra semana.';
                    }
                }
            }
        } else // Si no es programado
        {
            if ($_POST['RF_iptLocalidad'] == 0) {
                $error['RF_iptLocalidad'] = 'Seleccione una localidad';
            }

            if ($_POST['RF_iptEmpresaArea'] == 0) {
                $error['RF_iptEmpresaArea'] = 'Seleccione un área';
            }

            if ($_POST['RF_iptTipoPago'] == 0) {
                $error['RF_iptTipoPago'] = 'Seleccione un tipo de pago';
            }

            if ($_POST['RF_iptFormaPago'] == 0) {
                $error['RF_iptFormaPago'] = 'Seleccione una forma de pago';
            }

            if ($_POST['RF_iptTipoMoneda'] == 0) {
                $error['RF_iptTipoMoneda'] = 'Ingrese un tipo de moneda';
            }

            if ($_POST['RF_iptPrioridad'] == '') {
                $error['RF_iptPrioridad'] = 'Seleccione una prioridad';
            } else {
                if ($_POST['RF_iptMotivoCabecera'] == '') {
                    $error['RF_iptMotivoCabecera'] = 'Ingrese un motivo';
                } else {
                    if (strlen($_POST['RF_iptMotivoCabecera']) < 40) {
                        $error['RF_iptMotivoCabecera_2'] = 'El motivo debe tener 70 caracteres como minimo';
                    }
                }
            }
        }

        if (count($_SESSION['_prepareFondo']['listaFondoDetalle']) <= 0) {
            $error['listaFondoDetalle'] = 'Ingrese a menos un item para el fondo';
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblFondo = new Fondos_Ds_Fondo();
        $tblPeriodo = new Main_Ds_Periodo();
        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
        $fechaRegistro = new DateTime();

        if ($_POST['RF_iptTipoSolicitudFondo'] == 1) // Si es programado
        {
            $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getRow(['pdi_id' => $_POST['RF_iptPeriodoSemana']]);
            $rsPeriodo = $tblPeriodo->getRow(['prd_id' => $rsPeriodoSemanaIso['pdi_prd_id']]);
            $correlativo = $tblFondo->getCorrelativo($_POST['RF_iptEmpresa'], $rsPeriodo['prd_id']);
            $codigoFondo = $rsPeriodo['prd_periodo'] . '-' . 'F' . str_pad((int)$correlativo + 1, 5, "0", STR_PAD_LEFT);

            $datosFondo =    [
                'fon_fot_id'            => $_POST['RF_iptTipoSolicitudFondo'],
                'fon_pri_id'            => 1, // Normal
                'fon_prd_id'            => $rsPeriodo['prd_id'],
                'fon_pdi_id'            => $rsPeriodoSemanaIso['pdi_id'],
                'fon_correlativo'       => (int)$correlativo + 1,
                'fon_codigo'            => $codigoFondo,
                'fon_emp_id'            => $_POST['RF_iptEmpresa'],
                'fon_loc_id'            => $_POST['RF_iptLocalidad'],
                'fon_ema_id'            => $_POST['RF_iptEmpresaArea'],
                'fon_ptp_id'            => $_POST['RF_iptTipoPago'],
                'fon_pfp_id'            => $_POST['RF_iptFormaPago'],
                'fon_tim_id'            => $_POST['RF_iptTipoMoneda'],
                'fon_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                'fon_hora_registro'     => $fechaRegistro->format('H:i:s'),
                'fon_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                'fon_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                'fon_estado'            => 0,
                'fon_nuevo'             => null
            ];
        } else // Si no es programado
        {
            $rsPeriodoSemanaIsoActual = $tblPeriodoSemanaIso->getPeriodoSemanaActual();
            $rsPeriodo = $tblPeriodo->getRow(['prd_id' => $rsPeriodoSemanaIsoActual['pdi_prd_id']]);
            $correlativo = $tblFondo->getCorrelativo($_POST['RF_iptEmpresa'], $rsPeriodo['prd_id']);
            $codigoFondo = $rsPeriodo['prd_periodo'] . '-' . 'F' . str_pad((int)$correlativo + 1, 5, "0", STR_PAD_LEFT);

            $datosFondo =    [
                'fon_fot_id'            => $_POST['RF_iptTipoSolicitudFondo'],
                'fon_pri_id'            => $_POST['RF_iptPrioridad'],
                'fon_motivo'            => $_POST['RF_iptMotivoCabecera'],
                'fon_prd_id'            => $rsPeriodo['prd_id'],
                'fon_pdi_id'            => $rsPeriodoSemanaIsoActual['pdi_id'],
                'fon_correlativo'       => (int)$correlativo + 1,
                'fon_codigo'            => $codigoFondo,
                'fon_emp_id'            => $_POST['RF_iptEmpresa'],
                'fon_loc_id'            => $_POST['RF_iptLocalidad'],
                'fon_ema_id'            => $_POST['RF_iptEmpresaArea'],
                'fon_ptp_id'            => $_POST['RF_iptTipoPago'],
                'fon_pfp_id'            => $_POST['RF_iptFormaPago'],
                'fon_tim_id'            => $_POST['RF_iptTipoMoneda'],
                'fon_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                'fon_hora_registro'     => $fechaRegistro->format('H:i:s'),
                'fon_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                'fon_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                'fon_estado'            => 0,
                'fon_nuevo'             => null
            ];
        }

        $idFondo = $tblFondo->insert($datosFondo);

        if ($idFondo !== FALSE) {
            global $scs;

            $scs->registrarSuceso(PROC_FONDO, $idFondo, HITO_FONDO_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosFondo);
            
            try {
                //Completar tarea de registrado
				$tblTarea = new Tareas_Ds_Tarea();
				$tblTarea->crearTarea($idFondo,'', HITO_FONDO_REGISTRADO, MOD_SUB_LISTADO_FONDOS);
        
			} catch (\Throwable $th) {
				$fd = fopen(DOC_ROOT . DS . 'tarea.log', "a");
				$str = $th->getMessage();
				fwrite($fd, $th->getMessage() . "\n\n");
				fclose($fd);
			}

            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

            $listaFondoDetalle = $_SESSION['_prepareFondo']['listaFondoDetalle'];

            foreach ($listaFondoDetalle as $item) {
                $datosFondoDetalle = [
                    'fod_fon_id'            => $idFondo,
                    'fod_emp_id'            => $_POST['RF_iptEmpresa'],
                    'fod_loc_id'            => $_POST['RF_iptLocalidad'],
                    'fod_ema_id'            => $_POST['RF_iptEmpresaArea'],
                    'fod_tim_id'            => $_POST['RF_iptTipoMoneda'],
                    'fod_motivo'            => $item['motivo'],
                    'fod_monto_estimado'    => $item['monto'],
                    'fod_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                    'fod_hora_registro'     => $fechaRegistro->format('H:i:s'),
                    'fod_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                    'fod_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                    'fod_estado'            => 0
                ];

                $idFondoDetalle = $tblFondoDetalle->insert($datosFondoDetalle);

                if ($idFondoDetalle !== FALSE) {
                    $scs->registrarSuceso(PROC_FONDO_DETALLE, $idFondoDetalle, HITO_FONDO_DETALLE_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosFondoDetalle);
                }
            }
        }

        unset($_SESSION['_prepareFondo']);

        $response = ['status' => 2];

        echo json_encode($response);

        exit();
    }

    public function guardarFondoNuevo()
    {
        header('Content-Type: application/json');

        if ($_POST['RF_iptTipoSolicitudFondo'] == 1) { // Programado
            if ($_POST['RF_iptLocalidad'] == 0) {
                $error['RF_iptLocalidad'] = 'Seleccione una localidad';
            }

            if ($_POST['RF_iptEmpresaArea'] == 0) {
                $error['RF_iptEmpresaArea'] = 'Seleccione un área';
            }

            if ($_POST['RF_iptPeriodoSemana'] == 0) {
                $error['RF_iptPeriodoSemana'] = 'Seleccione una semana';
            }

            if ($_POST['RF_iptTipoPago'] == 0) {
                $error['RF_iptTipoPago'] = 'Seleccione un tipo de pago';
            }

            if ($_POST['RF_iptFormaPago'] == 0) {
                $error['RF_iptFormaPago'] = 'Seleccione una forma de pago';
            }

            if ($_POST['RF_iptTipoMoneda'] == 0) {
                $error['RF_iptTipoMoneda'] = 'Ingrese un tipo de moneda';
            }

            /** Validación de semana de programación **/
            if ($_POST['RF_iptPeriodoSemana'] != '') {
                $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
                $rsSiguienteSemana = $tblPeriodoSemanaIso->getPeriodoSemanaSiguiente($_POST['RF_iptPeriodoSemana']);

                $time = time();
                $rsDias = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");
                $dia = $rsDias[date("w")]; // Variable que almacena el día actual en el servidor
                $hora = date("H:i:s", $time); // Variable que almacena la hora actual en el servidor

                if ($rsSiguienteSemana['siguiente_semana'] == $_POST['RF_iptPeriodoSemana']) {
                    if ($dia == 'sábado') {
                        if ($hora >= '18:00:00') {
                            $error['error_semana_programacion'] = 'Solo se puede asignar la siguiente semana hasta antes del sabado a las 6:00 PM. Por favor, Seleccione otra semana.';
                        }
                    } elseif ($dia == 'domingo') {
                        $error['error_semana_programacion'] = 'Solo se puede asignar la siguiente semana hasta antes del sabado a las 6:00 PM. Por favor, Seleccione otra semana.';
                    }
                }
            }
        } else if ($_POST['RF_iptTipoSolicitudFondo'] == 2) { // No programado
            if ($_POST['RF_iptLocalidad'] == 0) {
                $error['RF_iptLocalidad'] = 'Seleccione una localidad';
            }
            if ($_POST['RF_iptEmpresaArea'] == 0) {
                $error['RF_iptEmpresaArea'] = 'Seleccione un área';
            }
            if ($_POST['RF_iptTipoPago'] == 0) {
                $error['RF_iptTipoPago'] = 'Seleccione un tipo de pago';
            }
            if ($_POST['RF_iptFormaPago'] == 0) {
                $error['RF_iptFormaPago'] = 'Seleccione una forma de pago';
            }
            if ($_POST['RF_iptTipoMoneda'] == 0) {
                $error['RF_iptTipoMoneda'] = 'Ingrese un tipo de moneda';
            }
            if ($_POST['RF_iptPrioridad'] == '') {
                $error['RF_iptPrioridad'] = 'Seleccione una prioridad';
            } else {
                if ($_POST['RF_iptMotivoCabecera'] == '') {
                    $error['RF_iptMotivoCabecera'] = 'Ingrese un motivo';
                } else {
                    if (strlen($_POST['RF_iptMotivoCabecera']) < 40) {
                        $error['RF_iptMotivoCabecera_2'] = 'El motivo debe tener 70 caracteres como minimo';
                    }
                }
            }
        } else if ($_POST['RF_iptTipoSolicitudFondo'] == 3) { //Reembolso
            if ($_POST['RF_iptMotivoCabecera'] == '') {
                $error['RF_iptMotivoCabecera'] = 'Ingrese un motivo';
            } else {
                if (strlen($_POST['RF_iptMotivoCabecera']) < 40) {
                    $error['RF_iptMotivoCabecera_2'] = 'El motivo debe tener 40 caracteres como mínimo';
                }
            }
        }

        if ($_POST['RF_iptTipoSolicitudFondo'] == 3) {
            if (count($_SESSION['_prepareFondoReposicion']['listaFondoDetalle']) <= 0) {
                $error['listaFondoDetalle'] = 'Ingrese a menos un item para el fondo';
            }
        } else {
            if (count($_SESSION['_prepareFondo']['listaFondoDetalle']) <= 0) {
                $error['listaFondoDetalle'] = 'Ingrese a menos un item para el fondo';
            }
        }

        if ($_POST['nojustificacion'] != 1) {
        	
            //if (count($_SESSION['_prepareJustificacionFondo']['archivos']) <= 0) {
            if ($_POST['RF_iptArchivoJustificar_File'] == '') {
                $error['RF_iptObservacionNoJustificacion'] = 'Ingrese al menos un documento como justificación.';
            }
        } else {
            if ($_POST['RF_iptObservacionNoJustificacion'] == '') {
                $error['RF_iptObservacionNoJustificacion'] = 'Ingrese al menos la observación por el cual no está subiendo una justificación.';
            } else {
                if (str_word_count($_POST['RF_iptObservacionNoJustificacion']) < 5) {
                    $error['RF_iptObservacionNoJustificacion'] = 'La Observación debe tener al menos 5 palabras';
                }
            }
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $tblFondo = new Fondos_Ds_Fondo();
        $tblPeriodo = new Main_Ds_Periodo();
        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
        $fechaRegistro = new DateTime();

        if ($_POST['RF_iptTipoSolicitudFondo'] == 1) { // Si es programado
            $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getRow(['pdi_id' => $_POST['RF_iptPeriodoSemana']]);
            $rsPeriodo = $tblPeriodo->getRow(['prd_id' => $rsPeriodoSemanaIso['pdi_prd_id']]);
            $correlativo = $tblFondo->getCorrelativo($_POST['RF_iptEmpresa'], $rsPeriodo['prd_id']);
            $codigoFondo = $rsPeriodo['prd_periodo'] . '-' . 'F' . str_pad((int)$correlativo + 1, 5, "0", STR_PAD_LEFT);

            $datosFondo =    [
                'fon_fot_id'            => $_POST['RF_iptTipoSolicitudFondo'],
                'fon_pri_id'            => 1, // Normal
                'fon_prd_id'            => $rsPeriodo['prd_id'],
                'fon_pdi_id'            => $rsPeriodoSemanaIso['pdi_id'],
                'fon_correlativo'       => (int)$correlativo + 1,
                'fon_codigo'            => $codigoFondo,
                'fon_emp_id'            => $_POST['RF_iptEmpresa'],
                'fon_loc_id'            => $_POST['RF_iptLocalidad'],
                'fon_ema_id'            => $_POST['RF_iptEmpresaArea'],
                'fon_ptp_id'            => $_POST['RF_iptTipoPago'],
                'fon_pfp_id'            => $_POST['RF_iptFormaPago'],
                'fon_tim_id'            => $_POST['RF_iptTipoMoneda'],
                'fon_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                'fon_hora_registro'     => $fechaRegistro->format('H:i:s'),
                'fon_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                'fon_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                'fon_estado'            => 0
            ];
        } else if ($_POST['RF_iptTipoSolicitudFondo'] == 2) { // Si no es programado
            $rsPeriodoSemanaIsoActual = $tblPeriodoSemanaIso->getPeriodoSemanaActual();
            $rsPeriodo = $tblPeriodo->getRow(['prd_id' => $rsPeriodoSemanaIsoActual['pdi_prd_id']]);
            $correlativo = $tblFondo->getCorrelativo($_POST['RF_iptEmpresa'], $rsPeriodo['prd_id']);
            $codigoFondo = $rsPeriodo['prd_periodo'] . '-' . 'F' . str_pad((int)$correlativo + 1, 5, "0", STR_PAD_LEFT);

            $datosFondo = [
                'fon_fot_id'            => $_POST['RF_iptTipoSolicitudFondo'],
                'fon_pri_id'            => $_POST['RF_iptPrioridad'],
                'fon_motivo'            => $_POST['RF_iptMotivoCabecera'],
                'fon_prd_id'            => $rsPeriodo['prd_id'],
                'fon_pdi_id'            => $rsPeriodoSemanaIsoActual['pdi_id'],
                'fon_correlativo'       => (int)$correlativo + 1,
                'fon_codigo'            => $codigoFondo,
                'fon_emp_id'            => $_POST['RF_iptEmpresa'],
                'fon_loc_id'            => $_POST['RF_iptLocalidad'],
                'fon_ema_id'            => $_POST['RF_iptEmpresaArea'],
                'fon_ptp_id'            => $_POST['RF_iptTipoPago'],
                'fon_pfp_id'            => $_POST['RF_iptFormaPago'],
                'fon_tim_id'            => $_POST['RF_iptTipoMoneda'],
                'fon_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                'fon_hora_registro'     => $fechaRegistro->format('H:i:s'),
                'fon_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                'fon_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                'fon_estado'            => 0
            ];
        } else if ($_POST['RF_iptTipoSolicitudFondo'] == 3) { // Si es reposición
            //$fondoTemporal = R::get('ws_fondo_temporal', 'fon_id', $_POST['RF_iptIdFondoTemporal']);
            $fondoTemporal = (new R())->get('ws_fondo_temporal', 'fon_id', $_POST['RF_iptIdFondoTemporal']);
            $rsPeriodoSemanaIsoActual = $tblPeriodoSemanaIso->getPeriodoSemanaActual();
            $rsPeriodo = $tblPeriodo->getRow(['prd_id' => $rsPeriodoSemanaIsoActual['pdi_prd_id']]);
            $correlativo = $tblFondo->getCorrelativo($_POST['RF_iptEmpresa'], $rsPeriodo['prd_id']);
            $codigoFondo = $rsPeriodo['prd_periodo'] . '-' . 'F' . str_pad((int)$correlativo + 1, 5, "0", STR_PAD_LEFT);
            $datosFondo = [
                'fon_fot_id'            => $fondoTemporal->fon_fot_id,
                'fon_pri_id'            => $fondoTemporal->fon_pri_id,
                'fon_motivo'            => $_POST['RF_iptMotivoCabecera'],
                'fon_prd_id'            => $fondoTemporal->fon_prd_id,
                'fon_pdi_id'            => $fondoTemporal->fon_pdi_id,
                'fon_correlativo'       => (int) $correlativo + 1,
                'fon_codigo'            => $codigoFondo,
                'fon_emp_id'            => $fondoTemporal->fon_emp_id,
                'fon_loc_id'            => $fondoTemporal->fon_loc_id,
                'fon_ema_id'            => $fondoTemporal->fon_ema_id,
                'fon_ptp_id'            => $fondoTemporal->fon_ptp_id,
                'fon_pfp_id'            => $fondoTemporal->fon_pfp_id,
                'fon_tim_id'            => $fondoTemporal->fon_tim_id,
                'fon_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                'fon_hora_registro'     => $fechaRegistro->format('H:i:s'),
                'fon_usu_id_creador'    => $fondoTemporal->fon_usu_id_creador,
                'fon_prs_id_creador'    => $fondoTemporal->fon_prs_id_creador,
                'fon_estado'            => 0
            ];
        }

        $idFondo = $tblFondo->insert($datosFondo);

        if ($idFondo !== FALSE) {
            global $scs;

            $scs->registrarSuceso(PROC_FONDO, $idFondo, HITO_FONDO_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosFondo);
            
            try {
                //Completar tarea de registrado
				$tblTarea = new Tareas_Ds_Tarea();
				$tblTarea->crearTarea($idFondo,'', HITO_FONDO_REGISTRADO, MOD_SUB_LISTADO_FONDOS);
        
			} catch (\Throwable $th) {
				$fd = fopen(DOC_ROOT . DS . 'tarea.log', "a");
				$str = $th->getMessage();
				fwrite($fd, $th->getMessage() . "\n\n");
				fclose($fd);
			}

            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();

            if ($_POST['RF_iptTipoSolicitudFondo'] != 3) { //Programado o no programado
                $listaFondoDetalle = $_SESSION['_prepareFondo']['listaFondoDetalle'];

                foreach ($listaFondoDetalle as $item) {
                    $datosFondoDetalle = [
                        'fod_fon_id'            => $idFondo,
                        'fod_emp_id'            => $_POST['RF_iptEmpresa'],
                        'fod_loc_id'            => $_POST['RF_iptLocalidad'],
                        'fod_ema_id'            => $_POST['RF_iptEmpresaArea'],
                        'fod_tim_id'            => $_POST['RF_iptTipoMoneda'],
                        'fod_motivo'            => $item['motivo'],
                        'fod_monto_estimado'    => $item['monto'],
                        'fod_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'fod_hora_registro'     => $fechaRegistro->format('H:i:s'),
                        'fod_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'fod_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                        'fod_estado'            => 0
                    ];

                    $idFondoDetalle = $tblFondoDetalle->insert($datosFondoDetalle);

                    if ($idFondoDetalle !== FALSE) {
                        $scs->registrarSuceso(PROC_FONDO_DETALLE, $idFondoDetalle, HITO_FONDO_DETALLE_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosFondoDetalle);
                    }
                }
            } else if ($_POST['RF_iptTipoSolicitudFondo'] == 3) { //Reposición
                $listaFondoDetalle = $_SESSION['_prepareFondoReposicion']['listaFondoDetalle'];
                //$fondoTemporal = R::get(TBL_FONDO_TEMPORAL, 'fon_id', $_POST['RF_iptIdFondoTemporal']);
                $fondoTemporal = (new R())->get(TBL_FONDO_TEMPORAL, 'fon_id', $_POST['RF_iptIdFondoTemporal']);
                foreach ($listaFondoDetalle as $item) {
                    $datosFondoDetalle = [
                        'fod_fon_id'            => $idFondo,
                        'fod_emp_id'            => $fondoTemporal->fon_emp_id,
                        'fod_loc_id'            => $fondoTemporal->fon_loc_id,
                        'fod_ema_id'            => $fondoTemporal->fon_ema_id,
                        'fod_tim_id'            => $fondoTemporal->fon_tim_id,
                        'fod_motivo'            => $item['motivo'],
                        'fod_monto_estimado'    => $item['monto'],
                        'fod_monto_real'        => $item['monto'],
                        'fod_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'fod_hora_registro'     => $fechaRegistro->format('H:i:s'),
                        'fod_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'fod_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                        'fod_estado'            => 0
                    ];

                    $idFondoDetalle = $tblFondoDetalle->insert($datosFondoDetalle);

                    if ($idFondoDetalle !== FALSE) {
                        $scs->registrarSuceso(PROC_FONDO_DETALLE, $idFondoDetalle, HITO_FONDO_DETALLE_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosFondoDetalle);

                        //Movemos el documento de temporal a normal
                        $sql = new Fw_Ds_Select;
                        $sql->select()
                            ->from(array('do' => TBL_DCN_DOCUMENTO_TEMPORAL))
                            ->where('dcu_id = :id_documento', array('id_documento' => $item['idDocumento']), TRUE);
                        $sql->prepare();
                        $dcnDocumentoTemporal = $sql->fetchRow();
                        $dcnDocumentoTemporal['dcu_fod_id'] = $idFondoDetalle;
                        unset($dcnDocumentoTemporal['dcu_id']);
                        //$idDocumento = R::insert(TBL_DCN_DOCUMENTO, $dcnDocumentoTemporal);
                        $idDocumento = (new R())->insert(TBL_DCN_DOCUMENTO, $dcnDocumentoTemporal);
                        if ($idDocumento !== FALSE) {
                            //R::delete(TBL_DCN_DOCUMENTO_TEMPORAL, 'dcu_id', $item['idDocumento']);
                            (new R())->delete(TBL_DCN_DOCUMENTO_TEMPORAL, 'dcu_id', $item['idDocumento']);


                            //Agregar los adjuntos a las carpetas correspondientes
                            $sql = new Fw_Ds_Select();
                            $sql->select()
                                ->from(array('dat' => TBL_DCN_DOCUMENTO_ARCHIVO_TEMPORAL))
                                ->where('dca_dcu_id = :id_documento', array('id_documento' => $item['idDocumento']), TRUE);
                            $sql->prepare();
                            $archivosAdjuntos = $sql->fetchAll();
                            foreach ($archivosAdjuntos as $archivo) {
                            	
                            	if($archivo['dca_nombre'] != '' && $archivo['dca_archivo_file'] != ''){
                            		
                            		$validArchivo = (new Documentos_Ds_DcnDocumentoArchivo())->getRow(['dca_tia_id' => $archivo['dca_tia_id'], 'dca_codigo' => $archivo['dca_codigo'], 'dca_archivo_file' => $archivo['dca_archivo_file'], 'dca_nombre' => $archivo['dca_nombre']]);
                            		
                            		if(!$validArchivo){
                            			
                            			$archivo_file = $archivo['dca_archivo_file'];
		                                $archivo['dca_dcu_id'] = $idDocumento;
		                                unset($archivo['dca_id']);
		                                //unset($archivo['dca_archivo_file']);
		                                $idArchivo = (new R())->insert(TBL_DCN_DOCUMENTO_ARCHIVO, $archivo);
		                                if ($idArchivo !== FALSE) {
		                                    @rename(DATA_DIR . DS . 'tmp'. DS . $archivo_file, constant('DIR_DOCUMENTOS_EMP_ADJUNTO_' . $fondoTemporal->fon_emp_id) . DS . 'archivo_' . $idArchivo . '.' . $archivo['dca_extension']);
		                                }
                            		}
                            	}
                                
                            }

                            (new R())->update(TBL_DCN_DOCUMENTO, ['dcu_fondo_nuevo' => 1], 'dcu_id', $idDocumento);

                            //Movemos la orden de pago de temporal a normal
                            /*$sql = new Fw_Ds_Select();
                            $sql->select()
                                ->from(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO_TEMPORAL))
                                ->where('op_dcu_id = :id_documento', array('id_documento' => $item['idDocumento']), TRUE);
                            $sql->prepare();
                            $ordenPagoTemporal = $sql->fetchRow();
                            $ordenPagoTemporal['op_dcu_id'] = $idDocumento;
                            unset($ordenPagoTemporal['op_id']);
                            $idOrdenPago = R::insert(TBL_DCN_DOCUMENTO_ORDEN_PAGO, $ordenPagoTemporal);
                            if ($idOrdenPago !== FALSE) {
                                R::delete(TBL_DCN_DOCUMENTO_ORDEN_PAGO_TEMPORAL, 'op_dcu_id', $item['idDocumento']);

                                //Agregar los adjuntos a las carpetas correspondientes
                                $sql = new Fw_Ds_Select();
                                $sql->select()
                                    ->from(array('dat' => TBL_DCN_DOCUMENTO_ARCHIVO_TEMPORAL))
                                    ->where('dca_dcu_id = :id_documento', array('id_documento' => $item['idDocumento']), TRUE);
                                $sql->prepare();
                                $archivosAdjuntos = $sql->fetchAll();
                                foreach ($archivosAdjuntos as $archivo) {
                                    $archivo_file = $archivo['dca_archivo_file'];
                                    $archivo['dca_dcu_id'] = $idDocumento;
                                    unset($archivo['dca_id']);
                                    unset($archivo['dca_archivo_file']);
                                    $idArchivo = R::insert(TBL_DCN_DOCUMENTO_ARCHIVO, $archivo);
                                    if ($idArchivo !== FALSE) {
                                        @rename(DIR_DOCUMENTOS_FILES_TMP . DS . $archivo_file, constant('DIR_DOCUMENTOS_EMP_ADJUNTO_' . $fondoTemporal->fon_emp_id) . DS . 'archivo_' . $idArchivo . '.' . $archivo['dca_extension']);
                                    }
                                }
                            }*/

                            //Movemos los datos adicionales de temporales al normal
                            if ($dcnDocumentoTemporal['dcu_tdo_id'] == ID_TIPO_DOC_FACTURA_ELECTRONICA) {
                                $sql = new Fw_Ds_Select();
                                $sql->select()
                                    ->from(array('dst' => TBL_DCN_DOCUMENTO_SUNAT_TEMPORAL))
                                    ->where('dcs_dcu_id = :id_documento', array('id_documento' => $item['idDocumento']), TRUE);
                                $sql->prepare();
                                $dcnDocumentoSunatTemporal = $sql->fetchRow();
                                $dcnDocumentoSunatTemporal['dcs_dcu_id'] = $idDocumento;
                                $dcnDocumentoSunatTemporal['dcs_dir_xml'] = constant('DIR_DOCUMENTOS_EMP_FILES_' . $dcnDocumentoSunatTemporal['dcs_emp_id']) . DS . 'dcn_' . $idDocumento . '_' . $dcnDocumentoSunatTemporal['dcs_nombre_archivo_xml'];
                                unset($dcnDocumentoSunatTemporal['dcs_id']);
                                $idDcnDocumentoSunat = (new R())->insert(TBL_DCN_DOCUMENTO_SUNAT, $dcnDocumentoSunatTemporal);
                                if ($idDcnDocumentoSunat !== FALSE) {
                                    file_put_contents($dcnDocumentoSunatTemporal['dcs_dir_xml'], $dcnDocumentoSunatTemporal['dcs_contenido_xml']);
                                    if ($dcnDocumentoSunatTemporal['dcs_contenido_cdr_code'] != '') {
                                        file_put_contents($dcnDocumentoSunatTemporal['dcs_dir_cdr'], $dcnDocumentoSunatTemporal['dcs_nombre_archivo_cdr']);
                                    }
                                    (new R())->delete(TBL_DCN_DOCUMENTO_SUNAT_TEMPORAL, 'dcs_dcu_id', $item['idDocumento']);
                                }
                            } elseif ($dcnDocumentoTemporal['dcu_tdo_id'] == ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO) {
                                $sql = new Fw_Ds_Select();
                                $sql->select()
                                    ->from(array('dst' => TBL_DCN_DOCUMENTO_SUNAT_TEMPORAL))
                                    ->where('dcs_dcu_id = :id_documento', array('id_documento' => $item['idDocumento']), TRUE);
                                $sql->prepare();
                                $dcnDocumentoSunatTemporal = $sql->fetchRow();
                                $dcnDocumentoSunatTemporal['dcs_dcu_id'] = $idDocumento;
                                $dcnDocumentoSunatTemporal['dcs_dir_xml'] = constant('DIR_DOCUMENTOS_EMP_FILES_' . $dcnDocumentoSunatTemporal['dcs_emp_id']) . DS . 'dcn_' . $idDocumento . '_' . $dcnDocumentoSunatTemporal['dcs_nombre_archivo_xml'];
                                unset($dcnDocumentoSunatTemporal['dcs_id']);
                                $idDcnDocumentoSunat = (new R())->insert(TBL_DCN_DOCUMENTO_SUNAT, $dcnDocumentoSunatTemporal);
                                if ($idDcnDocumentoSunat !== FALSE) {
                                    file_put_contents($dcnDocumentoSunatTemporal['dcs_dir_xml'], $dcnDocumentoSunatTemporal['dcs_contenido_xml']);
                                    (new R())->delete(TBL_DCN_DOCUMENTO_SUNAT_TEMPORAL, 'dcs_dcu_id', $item['idDocumento']);
                                }
                            } elseif ($dcnDocumentoTemporal['dcu_tdo_id'] == ID_TIPO_DOC_PLANILLA_MOVILIDAD) {
                                $sql = new Fw_Ds_Select();
                                $sql->select()
                                    ->from(array('ddt' => TBL_DCN_DOCUMENTO_DETALLE_TEMPORAL))
                                    ->where('ddd_dcu_id = :id_documento', array('id_documento' => $item['idDocumento']), TRUE);
                                $sql->prepare();
                                $dcnDocumentoDetalle = $sql->fetchAll();
                                foreach ($dcnDocumentoDetalle as $documentoDetalle) {
                                    $documentoDetalle['ddd_dcu_id'] = $idDocumento;
                                    $idDocumentoDetalleTemporal = $documentoDetalle['ddd_id'];
                                    unset($documentoDetalle['ddd_id']);
                                    $idDocumentoDetalle = (new R())->insert(TBL_DCN_DOCUMENTO_DETALLE, $documentoDetalle);
                                    if ($idDocumentoDetalle !== FALSE) {
                                        (new R())->delete(TBL_DCN_DOCUMENTO_DETALLE_TEMPORAL, 'ddd_id', $idDocumentoDetalleTemporal);
                                    }
                                }
                            }
                        }
                    }
                }
                (new R())->delete(TBL_FONDO_TEMPORAL, 'fon_id', $_POST['RF_iptIdFondoTemporal']);
            }

            //Guardar los adjuntos del fondo como justificación
            // ARCHIVOS ADJUNTOS
            if ($_POST['nojustificacion'] != 1) {
            	
            	$files = explode(',', $_POST['RF_iptArchivoJustificar_File']);
            	$names = explode(',', $_POST['RF_iptArchivoJustificar_Name']);
            	$exts = explode(',', $_POST['RF_iptArchivoJustificar_Ext']);
            	
            	foreach($files as $key => $file){
            		
            		$fechaRegistroArchivo = new DateTime();
            		
            		 $dataArchivo = [
            		 	'far_fon_id'            => $idFondo,
            		 	'far_nombre'            => $names[$key],
            		 	'far_extension'         => $exts[$key],
            		 	'far_fecha_registro'    => $fechaRegistroArchivo->format("Y-m-d H:i:s"),
            		 	'far_temp'				=> $file
            		 	//'far_size'              => $archivo['archivo_size'],
            		 ];
            		
            		$idFondoArchivo = (new R())->insert(TBL_FONDO_ARCHIVO, $dataArchivo);
            		
            		 if ($idFondoArchivo) {
            		 	//@rename('/home/www/erp/data/tmp' . DS . $archivo['archivo_file'], constant('DIR_DOCUMENTOS_EMP_ADJUNTO_' . $rsDcnDocumento['dcu_emp_id']) . DS . 'archivo_' . $idDocumentoArchivo . '.' . $archivo['archivo_extension']);
            		 	@rename(DATA_DIR . DS . 'tmp'. DS . $file . '.'. $exts[$key], DATA_DIR . DS . 'fondos' . DS . 'archivo_' . $idFondoArchivo . '.' . $exts[$key]);
                    }
            		
            	}
            	
            /*	
                if ($_SESSION['_prepareJustificacionFondo']['archivos'] != '') {
                    foreach ($_SESSION['_prepareJustificacionFondo']['archivos'] as $archivo) {
                        $fechaRegistroArchivo = new DateTime();
                        $dataArchivo = [
                            'far_fon_id'            => $idFondo,
                            'far_nombre'            => $archivo['archivo_nombre'],
                            'far_extension'         => $archivo['archivo_extension'],
                            'far_fecha_registro'    => $fechaRegistroArchivo->format("Y-m-d H:i:s"),
                            'far_size'              => $archivo['archivo_size'],
                        ];

                        $idFondoArchivo = (new R())->insert(TBL_FONDO_ARCHIVO, $dataArchivo);

                        if ($idFondoArchivo !== FALSE) {
                            //@rename('/home/www/erp/data/tmp' . DS . $archivo['archivo_file'], constant('DIR_DOCUMENTOS_EMP_ADJUNTO_' . $rsDcnDocumento['dcu_emp_id']) . DS . 'archivo_' . $idDocumentoArchivo . '.' . $archivo['archivo_extension']);
                            @rename('/home/www/erp/data/tmp' . DS . $archivo['archivo_file'], '/home/www/erp/data/fondos' . DS . 'archivo_' . $idFondoArchivo . '.' . $archivo['archivo_extension']);
                        }
                    }
                }*/
            } else {
                (new R())->update(TBL_FONDO, ['fon_comentario' => $_POST['RF_iptObservacionNoJustificacion']], 'fon_id', $idFondo);
            }
        }

        unset($_SESSION['_prepareFondo']);
        unset($_SESSION['_prepareFondoReposicion']);
        unset($_SESSION['_prepareJustificacionFondo']);

        $response = ['status' => 2];

        echo json_encode($response);

        exit();
    }

    public function guardarFondoTemporal()
    {
        //Esto se irá a la tabla ws_fondo_temporal para almacenar los campos básicos
        header('Content-Type: application/json');

        if ($_POST['RF_iptLocalidad'] == 0) {
            $error['RF_iptLocalidad'] = 'Seleccione una localidad';
        }
        if ($_POST['RF_iptEmpresaArea'] == 0) {
            $error['RF_iptEmpresaArea'] = 'Seleccione un área';
        }
        if ($_POST['RF_iptFormaPago'] == 0) {
            $error['RF_iptFormaPago'] = 'Seleccione una forma de pago';
        }
        if ($_POST['RF_iptTipoMoneda'] == 0) {
            $error['RF_iptTipoMoneda'] = 'Ingrese un tipo de moneda';
        }
        if ($_POST['RF_iptMotivo'] == '') {
            $error['RF_iptMotivo'] = 'Ingrese un motivo';
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        if ($_POST['RF_iptIdFondoTemporal'] == -1) {
            $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
            $tblPeriodo = new Main_Ds_Periodo();

            $rsPeriodoSemanaIsoActual = $tblPeriodoSemanaIso->getPeriodoSemanaActual();
            $rsPeriodo = $tblPeriodo->getRow(['prd_id' => $rsPeriodoSemanaIsoActual['pdi_prd_id']]);

            $datosFondoTemporal = [
                'fon_prd_id'            => $rsPeriodo['prd_id'],
                'fon_pdi_id'            => $rsPeriodoSemanaIsoActual['pdi_id'], //Colocamos la semana actual porque el fondo de reposición se tiene que pagar esa misma semana
                'fon_emp_id'            => $_POST['RF_iptEmpresa'],
                'fon_loc_id'            => $_POST['RF_iptLocalidad'],
                'fon_ema_id'            => $_POST['RF_iptEmpresaArea'],
                'fon_ptp_id'            => $_POST['RF_iptTipoPago'],
                'fon_pfp_id'            => $_POST['RF_iptFormaPago'],
                'fon_tim_id'            => $_POST['RF_iptTipoMoneda'],
                'fon_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                'fon_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
            ];

            //$_POST['RF_iptIdFondoTemporal'] = R::insert('ws_fondo_temporal', $datosFondoTemporal);
            $_POST['RF_iptIdFondoTemporal'] = (new R())->insert('ws_fondo_temporal', $datosFondoTemporal);
            $_POST['RF_iptSemanaProgramacion'] = 'Nro.-' . $rsPeriodoSemanaIsoActual['pdi_numero'] . '(' . $rsPeriodoSemanaIsoActual['pdi_fecha_inicio'] . ' - ' . $rsPeriodoSemanaIsoActual['pdi_fecha_fin'] . ')';
            $_POST['RF_iptPeriodoSemana'] = $rsPeriodoSemanaIsoActual['pdi_id'];

            if ($_POST['RF_iptIdFondoTemporal'] !== FALSE) {
            } else {
                $response = [
                    'status' => 1,
                    'error' => 'Error al momento de guardar en la base de datos.',
                ];
                echo json_encode($response);
                exit();
            }
        }

        $response = [
            'status' => 2,
            'id_fondo_temporal' => $_POST['RF_iptIdFondoTemporal'],
            'semana_programacion' => $_POST['RF_iptSemanaProgramacion'],
            'id_periodo_semana' => $_POST['RF_iptPeriodoSemana'],
        ];

        echo json_encode($response);
        exit();
    }

    public function agregarItemFondo()
    {
        if ($_POST['RF_iptMotivo'] == '') {
            $error['RF_iptMotivo'] = 'Ingrese el motivo';
        }

        if ($_POST['RF_iptMonto'] == '') {
            $error['RF_iptMonto'] = 'Ingrese el monto';
        }

        if (!is_numeric($_POST['RF_iptMonto']) || (float)$_POST['RF_iptMonto'] < 0) {
            $error['error_valor_ingresado'] = 'Ingrese un valor decimal o numérico (sin comas, solo numeros)';
        }

        if (str_word_count($_POST['RF_iptMotivo']) < 2) {
            $error['RF_iptMotivo'] = 'El motivo debe tener como mínimo 2 palabras';
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $listaFondoDetalle = $_SESSION['_prepareFondo']['listaFondoDetalle'];

        $listaFondoDetalle[] = ['motivo' => $_POST['RF_iptMotivo'], 'monto' => $_POST['RF_iptMonto']];

        $_SESSION['_prepareFondo']['listaFondoDetalle'] = $listaFondoDetalle;

        $response = ['status' => 2];
        echo json_encode($response);
        exit();
    }

    public function contenidoEditarItemRegistroFondo()
    {
        Fondos_Fe_Wgt_ContenidoEditarItemRegistroFondo::render();
    }

    public function editarItemFondoRegistroFondo()
    {
        header('Content-Type: application/json');

        if ($_POST['RF_iptIdItemEdit'] == '') {
            $error['RF_iptIdItemEdit'] = 'Item no definido';
        }

        if ($_POST['RF_iptMotivoEdit'] == '') {
            $error['RF_iptMotivoEdit'] = 'Ingrese el motivo';
        }

        if ($_POST['RF_iptMontoEdit'] == '') {
            $error['RF_iptMontoEdit'] = 'Ingrese el monto';
        } else {
            if (!is_numeric($_POST['RF_iptMontoEdit']) || (float)$_POST['RF_iptMontoEdit'] < 0) {
                $error['error_valor_ingresado'] = 'Ingrese un valor decimal o numérico (sin comas, solo numeros)';
            }
        }

        if (count($error) > 0) {
            $response = ['status' => 1, 'error' => $error];
            echo json_encode($response);
            exit();
        }

        $itemEdit = ['motivo' => $_POST['RF_iptMotivoEdit'], 'monto'    => $_POST['RF_iptMontoEdit']];

        $_SESSION['_prepareFondo']['listaFondoDetalle'][$_POST['RF_iptIdItemEdit']] = $itemEdit;

        $response = ['status' => 2];

        echo json_encode($response);

        exit();
    }

    public function listaFondoDetalle()
    {
        $listaFondoDetalle = $_SESSION['_prepareFondo']['listaFondoDetalle'];

        $contadorRegistros = 0;

        foreach ($listaFondoDetalle as $key => $item) {
            $tool = '<a id="tool' . $contadorRegistros . '" class="mdl-button mdl-js-button mdl-button--icon">
           			<i class="material-icons">more_vert</i>
         				</a>
         				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $contadorRegistros . '">';

            $tool .= '<li class="mdl-menu__item"><a class="RF_linkEditarItem" data-iditem="' . $key . '" href="#"><i class="material-icons">mode_edit</i> <span>Editar item</span></a></li>';
            $tool .= '<li class="mdl-menu__item"><a class="RF_linkQuitarItem" data-iditem="' . $key . '" href="/fondos/wsg/procesos-registro-fondo/quitar-item-fondo"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>
  	   				</ul>';

            $listaFondoDetalle[$key]['id'] = $contadorRegistros;
            $listaFondoDetalle[$key]['tool'] = $tool;

            $contadorRegistros++;
        }

        $response = array('data' => $listaFondoDetalle, 'count' => $contadorRegistros);

        echo $_GET['callback'] . '(' . json_encode($response) . ')';
    }

    public function listaFondoReposicionDetalle()
    {
        $listaFondoDetalle = $_SESSION['_prepareFondoReposicion']['listaFondoDetalle'];

        $contadorRegistros = 0;

        foreach ($listaFondoDetalle as $key => $item) {
            $tool = '<a id="tool' . $contadorRegistros . '" class="mdl-button mdl-js-button mdl-button--icon">
           			    <i class="material-icons">more_vert</i>
                    </a>
                    <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $contadorRegistros . '">';

            /*$tool .= '<li class="mdl-menu__item"><a class="RF_linkEditarItem" data-iditem="' . $key . '" href="#">
                        <i class="material-icons">mode_edit</i> <span>Editar item</span></a>
                    </li>';*/
            $tool .= '<li class="mdl-menu__item"><a class="RF_linkQuitarItem" data-iditem="' . $key . '" href="/fondos/wsg/procesos-registro-fondo/quitar-item-fondo-reposicion">
                        <i class="material-icons">delete</i> <span>Eliminar</span></a>
                    </li>
  	   				</ul>';

            $listaFondoDetalle[$key]['id'] = $contadorRegistros;
            $listaFondoDetalle[$key]['tool'] = $tool;

            $contadorRegistros++;
        }

        $response = array('data' => $listaFondoDetalle);

        echo $_GET['callback'] . '(' . json_encode($response) . ')';
    }

    public function quitarItemFondo()
    {
        $idItem = $_POST['idItem'];

        $listaFondoDetalle = $_SESSION['_prepareFondo']['listaFondoDetalle'];

        $listaFondoDetalleNew = [];

        foreach ($listaFondoDetalle as $key => $value) {
            if ($key != $idItem) {
                $listaFondoDetalleNew[] = $value;
            }
        }

        $_SESSION['_prepareFondo']['listaFondoDetalle'] = $listaFondoDetalleNew;
    }

    public function quitarItemFondoReposicion()
    {
        $idItem = $_POST['idItem'];

        $listaFondoDetalle = $_SESSION['_prepareFondoReposicion']['listaFondoDetalle'];

        $listaFondoDetalleNew = [];

        foreach ($listaFondoDetalle as $key => $value) {
            if ($key != $idItem) {
                $listaFondoDetalleNew[] = $value;
            }
        }

        $_SESSION['_prepareFondoReposicion']['listaFondoDetalle'] = $listaFondoDetalleNew;
    }

    public function cargarJustificacion()
    {
        header('Content-Type: application/json');

        $archivo = new Upload($_FILES['RF_iptArchivoJustificar']);
        $ramdomString = strtolower(bmgRandomString('6'));
        $file = [];

        if ($archivo->uploaded) {
            $archivo->file_new_name_body = $ramdomString;
            $archivo->file_new_name_ext = $archivo->file_src_name_ext;
            $archivo->process(DIR_FONDOS_FILES_TMP);
            if ($archivo->processed) {
                $file = [
                    'nombre' => $archivo->file_src_name_body,
                    'extension' => $archivo->file_src_name_ext,
                    'file' => $ramdomString . '.' . $archivo->file_src_name_ext,
                    'size' => $archivo->file_src_size,
                ];

                $_SESSION['_prepareJustificacionFondo']['archivo'] = $file;

                $archivo->Clean();

                if (isset($_SESSION['_prepareJustificacionFondo']['size'])) {
                    $_SESSION['_prepareJustificacionFondo']['size'] += $file['size'];
                } else {
                    $_SESSION['_prepareJustificacionFondo']['size'] = $file['size'];
                }

                $size = $_SESSION['_prepareJustificacionFondo']['size'] / 1024;
                $size = $size / 1024;
                if ($size > 3) {
                    echo json_encode(['status' => 1, 'error' => ['maxSize' => 'Solo puede subir hasta 3MB.']]);
                    exit();
                }

                echo json_encode(['status' => 2, 'data' => $file]);
                exit();
            }
        }
    }

    public function removerJustificacion()
    {
        header('Content-Type: application/json');

        if ($_POST['fileNames'] !== '') {
            if (file_exists('/home/www/erp/data/tmp' . DS . $_SESSION['_prepareJustificacionFondo']['archivo']['file'])) {
                unlink('/home/www/erp/data/tmp' . DS . $_SESSION['_prepareJustificacionFondo']['archivo']['file']);
                $_SESSION['_prepareJustificacionFondo']['size'] -= $_SESSION['_prepareJustificacionFondo']['archivo']['size'];
                unset($_SESSION['_prepareJustificacionFondo']['archivo']);
            }
        }
    }

    public function agregarJustificacion()
    {
        header('Content-Type: application/json');

        if (count($_SESSION['_prepareJustificacionFondo']['archivo']) <= 0) {
            $error['error_falta_archivo'] = 'Seleccione un archivo';
        }

        $size = $_SESSION['_prepareJustificacionFondo']['size'] / 1024;
        $size = $size / 1024;
        if ($size > 3) {
            $error['maxSize'] = 'Solo puede subir hasta 3MB.';
        }

        if (count($error) > 0) {
            echo json_encode(['status' => 1, 'error' => $error]);
            exit();
        }

        $_SESSION['_prepareJustificacionFondo']['archivos'][] = [
            'numero_random'         => rand(),
            //'comentario'            => $_POST['RD_iptComentarioArchivo'],
            'archivo_nombre'        => $_SESSION['_prepareJustificacionFondo']['archivo']['nombre'],
            'archivo_extension'     => $_SESSION['_prepareJustificacionFondo']['archivo']['extension'],
            'archivo_file'          => $_SESSION['_prepareJustificacionFondo']['archivo']['file'],
            'archivo_size'          => $_SESSION['_prepareJustificacionFondo']['archivo']['size']
        ];

        unset($_SESSION['_prepareJustificacionFondo']['archivo']);

        $response = ['status' => 2];
        echo json_encode($response);
        exit();
    }

    public function borrarJustificacion()
    {
        header('Content-Type: application/json');

        if ($_POST['archivo'] != '') {
            if ($_SESSION['_prepareJustificacionFondo']['archivos'] != '') {
                foreach ($_SESSION['_prepareJustificacionFondo']['archivos'] as $key => $item) {
                    if ($_POST['archivo'] == $item['archivo_file']) {
                        //unlink(DIR_FONDOS_FILES_TMP . DS . $item['archivo_file']);
                        unlink('/home/www/erp/data/tmp' . DS . $item['archivo_file']);
                        $_SESSION['_prepareJustificacionFondo']['size'] = $_SESSION['_prepareJustificacionFondo']['size'] - $_SESSION['_prepareJustificacionFondo']['archivos'][$key]['archivo_size'];
                        unset($_SESSION['_prepareJustificacionFondo']['archivos'][$key]);
                    }
                }
            }
        }
    }

    public function quitarJustificacion()
    {
        header('Content-Type: application/json');

        if ($_POST['idArchivo'] != '') {
            $tblFondo = new Fondos_Ds_Fondo();
            $tblFondoArchivo = new Fondos_Ds_FondoArchivo();
            $rsFondoArchivo = $tblFondoArchivo->getRow(['far_id' => $_POST['idArchivo']]);
            $cantidadArchivosAdjuntos = $tblFondoArchivo->getAll(['far_fon_id' => $rsFondoArchivo['far_fon_id'], 'far_estado' => 1]);

            if (count($cantidadArchivosAdjuntos) == 1) {
                $error['eliminar_error'] = 'No se puede eliminar el único archivo que sustente la creación de este fondo.';
                echo json_encode(['status' => 1, 'error' => $error]);
                exit();
            }

            $tblFondoArchivo->update(['far_estado' => 0], ['conditions' => 'far_id = ?', 'bind' => [$_POST['idArchivo']]]);

            $response = ['status' => 2];
            echo json_encode($response);
            exit();
        }
    }
}
