<?php

class Fondos_Fe_Wgt_ContenidoPdfRendicion
{
    public function render($idRendicion = '')
    {
        if ($idRendicion != '') {
            $tblFondo = new Fondos_Ds_Fondo();
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
            $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
            $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();
            $tblFondoRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();
            $tblPeriodo = new Main_Ds_Periodo();
            $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
            $tblEmpresa = new Empresas_Ds_Empresa();
            $tblLocalidad = new Main_Ds_Localidad();
            $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
            $tblPrpTipoPago = new Programacion_Ds_PrpTipoPago();
            $tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();
            $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
            $tblPersona = new Personas_Ds_Persona();

            $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_id' => $idRendicion]);

            if ($rsFondoRendicion !== FALSE) {
                $fechaRegistro = new DateTime($rsFondoRendicion['fre_fecha_registro'] . ' ' . $rsFondoRendicion['fre_hora_registro']);
                $rsPeriodoSemanaIso['pdi_fecha_inicio_format'] = $fechaRegistro->format('d/m/Y');
                //$rsPeriodoSemanaIso['pdi_fecha_fin_format'] = $semanaFechaFin->format('d/m/Y');
            }

            $rsFondo = $tblFondo->getRow(['fon_id' => $rsFondoRendicion['fre_fon_id']]);
            $fechaRegistroFondo = new DateTime($rsFondo['fon_fecha_registro'] . ' ' . $rsFondo['fon_hora_registro']);
            $rsFondo['fon_fecha_registro_format'] = $fechaRegistroFondo->format('d/m/Y');
            $totalEntregado = $tblFondoRendicion->getRendicionCantidadItems($idRendicion);
            $totalSustentos = $tblFondoDetalle->getFondoTotalSustentos($rsFondo['fon_id']);
            $totalPorDevolver = bmgToDecimal($totalEntregado['monto_items'] - $totalSustentos['monto_sustentos']);

            $rsFondoRendicionDetalle = $tblFondoRendicionDetalle->getRendicionItems($idRendicion);

            foreach ($rsFondoRendicionDetalle as $item) {
                $rsFondoDetalleHijos = $tblFondoDetalle->getSubItemsFondoDetalle($item['fod_id']);

                if (count($rsFondoDetalleHijos) > 0) {
                    $item['es_padre'] = 1;

                    foreach ($rsFondoDetalleHijos as $item2) {
                        $item['sub_items'][] = $item2;
                    }
                }

                $listadoRendicionDetalle[] = $item;
            }

            if ($rsFondoRendicion['fre_nuevo_fondo'] == 1) {
                $listadoRendicionDetalle = $tblFondoRendicionDetalle->getRendicionItemsNuevo($idRendicion);
                $totalSustentos = $tblFondoDetalle->getFondoTotalSustentosNuevo($rsFondo['fon_id']);
                foreach ($listadoRendicionDetalle as $key => $rendicionDetalle) {
                    if ($rendicionDetalle['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_ANULADO || $rendicionDetalle['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO || $rendicionDetalle['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                        unset($listadoRendicionDetalle[$key]);
                    } else {
                        if ($rendicionDetalle['dcu_importe'] != "") {
                            $listadoRendicionDetalle[$key]['dcu_importe'] = $rendicionDetalle['tim_simbolo'] . " " . $rendicionDetalle['dcu_importe'];
                        } else {
                            $listadoRendicionDetalle[$key]['dcu_importe'] = $rendicionDetalle['tim_simbolo'] . " 00.00";
                        }
                        $listadoRendicionDetalle[$key]['fecha_registro_format'] = (new DateTime($rendicionDetalle['dcu_fecha_registro']))->format('d/m/Y');
                    }
                }

                $rsFondoRendicionArchivo = $tblFondoRendicionArchivo->getArchivosByRendicion($idRendicion);
                $totalEntregado['monto_items'] = 0;
                foreach ($rsFondoRendicionArchivo as $key => $pago) {
                    $rsFondoRendicionArchivo[$key]['fecha_registro_format'] = (new DateTime($pago['rar_fecha_registro']))->format('d/m/Y');
                    $totalEntregado['monto_items'] += $pago['rar_importe_entregado'];

                    $usuario = (array) (new R())->get(TBL_USUARIO, 'usu_id', $pago['rar_usu_id_creador']);
                    $pagoPersonaCreador = $tblPersona->getDatosPersonaById($usuario['usu_prs_id']);
                    $rsFondoRendicionArchivo[$key]['persona_creador'] = $pagoPersonaCreador['prs_nombres'] . ' ' . $pagoPersonaCreador['prs_apellido_paterno'] . ' ' . $pagoPersonaCreador['prs_apellido_materno'];
                }
            }

            $rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getRow(['pdi_id' => $rsFondoRendicion['fre_pdi_id']]);
            if ($rsPeriodoSemanaIso !== FALSE) {
                $semanaFechaInicio = new DateTime($rsPeriodoSemanaIso['pdi_fecha_inicio']);
                $semanaFechaFin = new DateTime($rsPeriodoSemanaIso['pdi_fecha_fin']);
                $rsPeriodoSemanaIso['pdi_fecha_inicio_format'] = $semanaFechaInicio->format('d/m/Y');
                $rsPeriodoSemanaIso['pdi_fecha_fin_format'] = $semanaFechaFin->format('d/m/Y');
            }

            $rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsFondoRendicion['fre_emp_id']]);
            $rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsFondoRendicion['fre_loc_id']]);
            $rsEmpresaArea = $tblEmpresaArea->getRow(['ema_id' => $rsFondoRendicion['fre_ema_id']]);
            $rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsFondo['fon_tim_id']]);
            $rsPersona = $tblPersona->getDatosPersonaById($rsFondo['fon_prs_id_creador']);
            $nombrePersonaFormat = $rsPersona['prs_nombres'] . ' ' . $rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno'];

            $volt = new Volt();
            $volt->test_the_if = true;

            $volt->rsFondoRendicion = $rsFondoRendicion;
            $volt->totalEntregado = $totalEntregado['monto_items'];
            $volt->totalSustentos = $totalSustentos['monto_sustentos'];
            $volt->totalPorDevolver = $totalPorDevolver;
            $volt->rsFondo = $rsFondo;
            $volt->rsFondoDetalle = $listadoRendicionDetalle;
            $volt->listadoSubItemsFondoDetalle = $listadoSubItemsFondoDetalle;
            $volt->rsPeriodoSemanaIso = $rsPeriodoSemanaIso;
            $volt->rsEmpresa = $rsEmpresa;
            $volt->rsLocalidad = $rsLocalidad;
            $volt->rsEmpresaArea = $rsEmpresaArea;
            $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
            $volt->nombrePersonaFormat = $nombrePersonaFormat;
            $volt->rsFondoRendicionArchivo = $rsFondoRendicionArchivo;

            $contenidoPdf = $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_pdf_contenido_rendicion.tpl');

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

            $rsFondoRendicionArchivo = $tblFondoRendicionArchivo->getRow(['rar_fre_id' => $idRendicion, 'rar_tia_id' => 32, 'rar_eliminado' => 0]);

            if ($rsFondoRendicionArchivo === FALSE) // SI ES LA PRIMERA VEZ QUE SE GENERARÁ EL PDF DE LA RENDICIÓN
            {
                $dataArchivo =    [
                    'rar_fre_id'        => $idRendicion,
                    'rar_tia_id'        => 32, // RENDICION
                    'rar_codigo'        => NULL,
                    'rar_observacion'    => 'Pdf generado de la rendicion',
                    'rar_nombre'        => 'rendicion_' . $rsFondoRendicion['fre_id'],
                    'rar_extension'        => 'pdf'
                ];

                $idFondoRendicionArchivo = $tblFondoRendicionArchivo->insert($dataArchivo);

                if ($idFondoRendicionArchivo !== FALSE) {
                    $fileOutput = 'rendicion_' . $rsFondoRendicion['fre_id'];
                    $pdf->Output(constant('DIR_RENDICIONES_EMP_ADJUNTO_' . $rsFondoRendicion['fre_emp_id']) . DS . $fileOutput . '.pdf', 'F');
                }
            } else {
                @unlink(constant('DIR_RENDICIONES_EMP_ADJUNTO_' . $rsFondoRendicion['fre_emp_id']) . DS . 'rendicion_' . $rsFondoRendicion['fre_id'] . '.pdf');

                $fileOutput = 'rendicion_' . $rsFondoRendicion['fre_id'];
                $pdf->Output(constant('DIR_RENDICIONES_EMP_ADJUNTO_' . $rsFondoRendicion['fre_emp_id']) . DS . $fileOutput . '.pdf', 'F');
            }

            return TRUE;
        }

        return FALSE;
    }
}
