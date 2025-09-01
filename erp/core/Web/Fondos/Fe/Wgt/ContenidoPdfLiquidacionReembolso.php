<?php

class Fondos_Fe_Wgt_ContenidoPdfLiquidacionReembolso
{
    public function render($idFondo = '')
    {
        if ($idFondo != '') {
            $tblEmpresa = new Empresas_Ds_Empresa();
            $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
            $tblFondo = new Fondos_Ds_Fondo();
            $tblFondoArchivo = new Fondos_Ds_FondoArchivo();
            $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

            $rsFondo = $tblFondo->getRow(['fon_id' => $idFondo, 'fon_nuevo' => 1]);
            if ($rsFondo != null) {
                $rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsFondo['fon_emp_id']]);
                $rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsFondo['fon_tim_id']]);

                $rsFondoDetalle = $tblFondoDetalle->getAll(['fod_fon_id' => $idFondo, 'fod_eliminado' => 0]);
                $montoTotalDocumentos = 0;
                foreach ($rsFondoDetalle as $key => $fondoDetalle) {
                    $documento = $tblDcnDocumento->getRow(['dcu_fod_id' => $fondoDetalle['fod_id'], 'dcu_fondo_nuevo' => 1, 'dcu_version' => 1, 'dcu_eliminado' => 0]);
                    $documento['fod_motivo'] = $fondoDetalle['fod_motivo'];
                    $documento['dcu_fecha_registro'] = (new DateTime($documento['dcu_fecha_registro']))->format('d/m/Y');

                    if ($documento['dcu_serie'] == null) {
                        $documento['dcu_serie_numero'] = $documento['dcu_numero'];
                    } elseif ($documento['dcu_numero'] == null) {
                        $documento['dcu_serie_numero'] = $documento['dcu_serie'];
                    }

                    $rsDocumento[] = $documento;
                    $montoTotalDocumentos += $documento['dcu_importe_neto'];
                }

                $volt = new Volt();
                $volt->rsFondo = $rsFondo;
                $volt->rsEmpresa = $rsEmpresa;
                $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
                $volt->rsDocumento = $rsDocumento;
                $volt->montoTotalDocumentos = $montoTotalDocumentos;
                $contenidoPdf = $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_pdf_contenido_pdf_liquidacion_reembolso.tpl');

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
                $pdf->SetMargins('5', '10', '5');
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

                $pdf->SetFont('helvetica', '', 7, '', 'default', false);
                $pdf->AddPage('P', 'Letter');

                $html = <<<EOD
$contenidoPdf
EOD;

                $pdf->writeHTML($html, true, false, false, false, '');
                ob_end_clean();


                $rsFondoArchivo = $tblFondoArchivo->getRow(['far_fon_id' => $idFondo, 'far_tipo' => 3, 'far_eliminado' => 0]);

                if ($rsFondoArchivo === false) { // SI ES LA PRIMERA VEZ QUE SE GENERARÁ EL PDF DE LA RENDICIÓN
                    $dataLiquidacion =    [
                        'far_fon_id'            => $idFondo,
                        'far_nombre'            => 'Liquidación ' . $rsFondo['fon_codigo'],
                        'far_extension'         => 'pdf',
                        'far_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                        'far_tipo'              => 3,
                    ];


                    $idFondoArchivo = $tblFondoArchivo->insert($dataLiquidacion);

                    if ($idFondoArchivo !== FALSE) {
                        $fileOutput = 'archivo_' . $idFondoArchivo;
                        $pdf->Output('/home/www/erp/data/fondos/' . $fileOutput . '.pdf', 'F');
                    }
                } else {
                    @unlink('/home/www/erp/data/fondos/archivo_' . $rsFondoArchivo['far_id'] . '.pdf');

                    $fileOutput = 'archivo_' . $rsFondoArchivo['far_id'];
                    $pdf->Output('/home/www/erp/data/fondos/' . $fileOutput . '.pdf', 'F');
                }

                return TRUE;
            } else {
                return false;
            }
        }

        return FALSE;
    }
}
