<?php

class Personas_Fe_Wgt_HtmlListaFotocheck
{
    public function render()
    {
        //$_POST['idEmpresa'] = 20;

        if ($_POST['idEmpresa'] != '') {
            $tblPersona = new Personas_Ds_Persona();

            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

            $rsPersonas = $tblPersonaEmpresa->getPersonasEmpresaPrincipalEmpleado($_POST['idEmpresa'], $_POST['idLocalidad'], $_POST['idsPersonas']);
            

            if (count($rsPersonas) > 0) {
                foreach ($rsPersonas as $key => $persona) {
                    $rsPersonas[$key]['fotocheck_html'] = $tblPersona->generarFotoCheckHtml($persona['prs_id']);
                }

                $volt = new Volt();
                $volt->test_the_if = true;

                $volt->rsPersonas = $rsPersonas;
                $volt->randomString = bmgRandomString(4);


                $htmlContenido = $volt->render(PERSONAS_FE_DIR . DS . 'tpl' . DS . 'wgt_html_lista_fotocheck.tpl');

                if ($_POST['idLocalidad'] != '' && $_POST['idLocalidad'] != 0) {
                    $prefix = '_' . $_POST['idLocalidad'];
                } else {
                    $prefix = '_all';
                }

                $fechaAhora = new DateTime();
                $prefix .= '_' . $fechaAhora->getTimestamp();

                $fileOutput = 'lf_' . $_POST['idEmpresa'] . $prefix;

                file_put_contents(DATA_DIR . DS . 'img' . DS . 'fotocheck' . DS . 'descargas' . DS . $fileOutput . '.html', $htmlContenido);

                return $fileOutput . '.html';

                exit();

                //echo $htmlContenido;
                //exit();

                $pdf = new MyTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

                $pdf->viewLogoHeader = false;
                /*$pdf->headerTextoIzquierdo = $rsEmpresaOrganizacionDestino['emo_organizacion'];
				$pdf->headerTextoCentral = 'Orden de atención N°: '.$rsPedidoAtencion['pea_codigo'];*/

                // set document information
                $pdf->SetCreator(PDF_CREATOR);
                //$pdf->SetAuthor($rsUsuarioOperador['prs_nombres'].' '.$rsUsuarioOperador['prs_apellido_paterno'].' '.$rsUsuarioOperador['prs_apellido_paterno']);
                //$pdf->SetTitle($rsEmpresaDestino['emp_empresa'] . ' - ' . $rsEmpresaOrganizacionDestino['emo_organizacion']);
                //$pdf->SetSubject('Orden de atención N°: '.$rsPedidoAtencion['pea_codigo']);
                //$pdf->SetKeywords($rsEmpresaDestino['emp_empresa'] . ', ' . $rsEmpresaOrganizacionDestino['emo_organizacion'].'. orden de atención: '. $rsPedidoAtencion['pea_codigo']);

                // set default header data				idPedidoAtencion
                //$pdf->SetHeaderData('', '', 'Orden de Atención'.' 048', '');
                $pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

                // set header and footer fonts
                //$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN)); 
                $pdf->setHeaderFont(array('helvetica', '', 10, '', 'default', false)); //courier
                //$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
                $pdf->setPrintFooter(false);

                // set default monospaced font
                $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

                // set margins
                //$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
                $pdf->SetMargins('2', '17', '2');
                $pdf->SetHeaderMargin('4');
                $pdf->SetFooterMargin('4');

                // set auto page breaks
                $pdf->SetAutoPageBreak(TRUE, '1');

                // set image scale factor
                $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

                // set some language-dependent strings (optional)
                if (@file_exists(dirname(__FILE__) . '/lang/spa.php')) {
                    require_once(dirname(__FILE__) . '/lang/spa.php');
                    $pdf->setLanguageArray($l);
                }

                // set font
                //$pdf->SetFont('helvetica', 'B', 20);				
                $pdf->SetFont('helvetica', '', 10, '', 'default', false);

                // add a page
                $pdf->AddPage('P', 'RP_OA_PF');
                //$pdf->AddPage('P', 'RA4');
                //$pdf->AddPage('P', 'A4');

                //$pdf->Write(0, 'Example of HTML tables', '', 0, 'L', true, 0, false, false, 0);

                //$pdf->SetFont('helvetica', '', 8);

                $html = <<<EOD
				$htmlContenido
EOD;

                //$pdf->Image('/svc/img//fotocheck_fc-3.png', 15, 140, 75, 113, 'PNG', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);
                //$pdf->Image('/img/fotocheck-main.png', 1, 1	, 325, 204, 'PNG', '', '', false, 150, '', false, false, 1, false, false, false);
                //$pdf->Image('/img/fotocheck-main.png', 10, 20, 325, 204, 'PNG', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);

                //$pdf->Image('http://www.erp.dev/svc/img//fotocheck_fc-3.png', 50, 50, '85,99', '53,975', '', '', '', false, 300);

                // force print dialog
                //$js = 'print(true);';

                // set javascript
                //$pdf->IncludeJS($js);

                $pdf->writeHTML($html, true, false, false, false, '');

                // -----------------------------------------------------------------------------
                ob_end_clean();

                $fileOutput = 'lf' . $_POST['idEmpresa'] . '_all';
                //Close and output PDF document
                //$pdf->Output(DATA_DIR.DS.'file'.DS.'orden_atencion' . DS . $rsPedidoAtencion['pea_codigo'].'.pdf', 'FI');
                $pdf->Output(DATA_DIR . DS . 'img' . DS . 'fotocheck' . DS . 'descargas' . DS . $fileOutput . '.pdf', 'F');

                return $fileOutput . '.pdf';
            }
        }
    }
}
