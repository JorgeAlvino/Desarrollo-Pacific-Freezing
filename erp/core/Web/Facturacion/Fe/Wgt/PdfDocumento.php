<?php

//use BigFish\PDF417\PDF417;
//use BigFish\PDF417\Renderers\ImageRenderer;
//use BigFish\PDF417\Renderers\SvgRenderer;	

use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\LabelAlignment;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Response\QrCodeResponse;

class Facturacion_Fe_Wgt_PdfDocumento
{
	public function render($idDocumento = '')
	{
		if($idDocumento != '')
		{
			$tblEmpresa = new Empresas_Ds_Empresa();
			$tblEmpresaLocalidad = new Empresas_Ds_EmpresaLocalidad();
			$tblFctDocumento = new Facturacion_Ds_FctDocumento();
			$tlbRegistry = new Fw_Ds_Registry();
			$tblFctDocumentoGuia = new Facturacion_Ds_FctDocumentoGuia();
			$tblFctDocumentoCertificacion = new Facturacion_Ds_FctDocumentoCertificacion();
			$tblUsuario = new Usuarios_Ds_Usuario();
			$tblFctTipoDocumentoIdentidad = new Facturacion_Ds_FctTipoDocumentoIdentidad();

			$rsFctDocumento = $tblFctDocumento->getDocumento($idDocumento);
			$rsFctTipoDocumentoIdentidad = $tblFctTipoDocumentoIdentidad->getRow(['tdc_id' => $rsFctDocumento['doc_cli_tdc_id'] ]);

			$procentajeIGV = $tlbRegistry->getRegistry('PORCENTAJE_IGV');
			$idTipoDocumento = $tblFctDocumento->getTipoDocumento($idDocumento);		

			$rsUsuarioOperador = $tblUsuario->getUsuarioPersona($_SESSION[FE_USER_SESSION]['usu_id']);
	    
	    if($procentajeIGV === FALSE)
	    {
	    	$procentajeIGV = 18;
	    }

			$cntRowsTotales = 4;
			$cntRowsItems = 14;

			if($rsFctDocumento != '')
			{
				$rsGuias = $tblFctDocumentoGuia->getAll(['dog_doc_id' => $rsFctDocumento['doc_id']]);

				if($rsFctDocumento['doc_total_inafectas'] != '0.00')
				{
					$cntRowsTotales++;
				}
				if($rsFctDocumento['doc_total_exoneradas'] != '0.00')
				{
					$cntRowsTotales++;
				}
				if($rsFctDocumento['doc_total_gratuitas'] != '0.00')
				{
					$cntRowsTotales++;
				}
				if($rsFctDocumento['doc_dscto_total'] != '0.00')
				{
					$cntRowsTotales++;
				}

				if($rsAdicional['doc_otros_cargos'] != '0.00')
				{
					$cntRowsTotales++;
				}
			
				$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsFctDocumento['doc_emp_id']]);

				$rsLocalidadPrincipal = $tblEmpresaLocalidad->getRow(['eml_emp_id' => $rsEmpresa['emp_id'], 'eml_principal' => 1]);

				if($rsFctDocumento['doc_fecha_emision'] != '')
				{
					$fechaEmision = DateTime::createFromFormat('Y-m-d', $rsFctDocumento['doc_fecha_emision']);

					$rsFctDocumento['doc_fecha_emision_format'] = $fechaEmision->format('d/m/Y');
				}

				if($rsFctDocumento['doc_fecha_embarque'] != '')
				{
					$fechaEmbarque = DateTime::createFromFormat('Y-m-d', $rsFctDocumento['doc_fecha_embarque']);

					$rsFctDocumento['doc_fecha_embarque_format'] = $fechaEmbarque->format('d/m/Y');
				}

				if($rsFctDocumento['doc_detraccion_fecha_descarga'] != '')
				{
					$fechaEmbarque = DateTime::createFromFormat('Y-m-d', $rsFctDocumento['doc_detraccion_fecha_descarga']);

					$rsFctDocumento['doc_detraccion_fecha_descarga_format'] = $fechaEmbarque->format('d/m/Y');
				}

				if($rsFctDocumento['doc_detraccion_fecha_consumo'] != '')
				{
					$fechaEmbarque = DateTime::createFromFormat('Y-m-d', $rsFctDocumento['doc_detraccion_fecha_consumo']);

					$rsFctDocumento['doc_detraccion_fecha_consumo_format'] = $fechaEmbarque->format('d/m/Y');
				}


				$esExportacion = FALSE;

				if($rsFctDocumento['detalle'] != '')
				{
					foreach ($rsFctDocumento['detalle'] as $key => $item)
					{
						$rsFctDocumento['detalle'][$key]['dod_cantidad'] = ftnFormatDecimal($item['dod_cantidad']);
						$rsFctDocumento['detalle'][$key]['dod_valor_unitario'] = ftnFormatDecimal($item['dod_valor_unitario']);
						$rsFctDocumento['detalle'][$key]['dod_sub_total'] = ftnFormatDecimal($item['dod_sub_total']);

						if($item['dod_tai_id'] == 18)
						{
							$esExportacion = TRUE;
						}
					}

					$cntRowsItems = $cntRowsItems - count($rsFctDocumento['detalle']);
				}

				$rsFctDocumentoCertificacion = $tblFctDocumentoCertificacion->getUltimo($idDocumento);

				/*$infoBarCode = $rsEmpresa['emp_ruc']."|".
											 $rsFctDocumento['doc_tdd_id']."|".
											 $rsFctDocumento['doc_dos_serie']."|".
											 $rsFctDocumento['doc_codigo']."|".
											 $rsFctDocumento['doc_igv']."|".
											 $rsFctDocumento['doc_total']."|".
											 $rsFctDocumento['doc_fecha_emision']."|".
											 $rsFctDocumento['tdc_codigo']."|".
											 $rsFctDocumento['doc_cli_nro_documento']."|".
											 $rsFctDocumentoCertificacion['dcr_digest_value']."|".
											 $rsFctDocumentoCertificacion['dcr_signature_value']."|";*/

				/*$pdf417 = new PDF417();
				$dataBarCode = $pdf417->encode($infoBarCode);

				// Create a PNG image
		    $renderer = new ImageRenderer([
		      'format' => 'png',
		      'color' => '#000',
		      'bgColor' => '#fff',
		      'ratio' =>1,
		      'scale' => 2,
		      'padding'=>10,
		      'quality'=>100
		    ]);

		    $imageBarCode = $renderer->render($dataBarCode);*/

		    $infoBarCode = $rsEmpresa['emp_ruc']."|".
											 $rsFctDocumento['doc_tdd_id']."|".
											 $rsFctDocumento['doc_dos_serie']."|".
											 $rsFctDocumento['doc_codigo']."|".
											 $rsFctDocumento['doc_igv']."|".
											 $rsFctDocumento['doc_total']."|".
											 $rsFctDocumento['doc_fecha_emision']."|".
											 $rsFctDocumento['tdc_codigo']."|".
											 $rsFctDocumento['doc_cli_nro_documento']."|";

		    $qrCode = new QrCode($infoBarCode);
				$qrCode->setSize(100);

				// Set advanced options
				$qrCode->setWriterByName('png');
				$qrCode->setMargin(10);
				$qrCode->setEncoding('UTF-8');
				$qrCode->setErrorCorrectionLevel(ErrorCorrectionLevel::HIGH);
				$qrCode->setForegroundColor(['r' => 0, 'g' => 0, 'b' => 0, 'a' => 0]);
				$qrCode->setBackgroundColor(['r' => 255, 'g' => 255, 'b' => 255, 'a' => 0]);
				//$qrCode->setLabel('Scan the code', 16, __DIR__.'/../assets/fonts/noto_sans.otf', LabelAlignment::CENTER);
				//$qrCode->setLogoPath(__DIR__.'/../assets/images/symfony.png');
				//$qrCode->setLogoWidth(150);
				//$qrCode->setRoundBlockSize(true);
				$qrCode->setValidateResult(false);

		    $nombreImagenBarCode = $rsEmpresa['emp_ruc'].'-'.$rsFctDocumento['tdd_codigo'].'-'.$rsFctDocumento['doc_serie_codigo'];

		    $imageDataUrlBarCode = '/facturacion/'.$nombreImagenBarCode.'.png';
		    
		    @unlink(PUBLIC_DIR.DS.'facturacion'.DS.$nombreImagenBarCode.".png");
		    
		    //$imageBarCode->save(PUBLIC_DIR.DS.'facturacion'.DS.$nombreImagenBarCode.".png");

		    $qrCode->writeFile(PUBLIC_DIR.DS.'facturacion'.DS.$nombreImagenBarCode.'.png');

				/*$renderer = new ImageRenderer([
				  'format' => 'data-url'
				]);

				$imageBarCode = $renderer->render($dataBarCode);

				$imageDataUrlBarCode = $imageBarCode->encoded;*/
			}

			$volt = new Volt();				
			$volt->test_the_if = true;
			
			$volt->tipo = 1;
			$volt->rsEmpresa = $rsEmpresa;
			$volt->rsLocalidadPrincipal = $rsLocalidadPrincipal;
			$volt->esExportacion = $esExportacion;
			$volt->rsGuias = $rsGuias;

			$volt->rsFctDocumento = $rsFctDocumento;
			$volt->rsFctTipoDocumentoIdentidad = $rsFctTipoDocumentoIdentidad;
			$volt->procentajeIGV = $procentajeIGV;
			$volt->cntRowsTotales = $cntRowsTotales;
			$volt->cntRowsItems = $cntRowsItems;
			$volt->imageDataUrlBarCode = $imageDataUrlBarCode;

			$volt->sunatUrlConsulta = constant('SUNAT_URL_CONSULTA_'. $rsEmpresa['emp_id']);
			$volt->sunatAutorizacionResolucion = constant('SUNAT_AUTORIZACION_RESOLUCION_'. $rsEmpresa['emp_id']);
			
			switch ($idTipoDocumento)
			{
				case 1: //FACTURA
					$contenidoPdf = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_pdf_contenido_factura.tpl');
					break;
				
				case 2: //BOLETA
					$contenidoPdf = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_pdf_contenido_boleta.tpl');
					break;
				
				case 3: //NOTA CREDITO

					$cntRowsItems = 10;

					$volt->cntRowsItems = $cntRowsItems;

					$tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();

					$rsFctDocumentoAfectado = $tblFctDocumento->getRow(['doc_id' => $rsFctDocumento['doc_doc_id_modifica']]);

					if($rsFctDocumentoAfectado !== FALSE)
					{
						$fechaEmision = new DateTime($rsFctDocumentoAfectado['doc_fecha_emision']);
						$rsFctDocumentoAfectado['doc_fecha_emision_format'] = $fechaEmision->format('d/m/Y');
					}

					$rsFctTipoNotaCredito = $tblFctTipoNotaCredito->getRow(['tnc_id' => $rsFctDocumento['doc_tnc_id']]);

					$volt->rsFctDocumentoAfectado = $rsFctDocumentoAfectado;

					$volt->rsFctTipoNotaCredito = $rsFctTipoNotaCredito;
					
					$contenidoPdf = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_pdf_contenido_nota_credito.tpl');
					break;
				
				case 4: //NOTA DEBITO

					$cntRowsItems = 10;

					$volt->cntRowsItems = $cntRowsItems;

					$tblFctTipoNotaDebito = new Facturacion_Ds_FctTipoNotaDebito();

					$rsFctDocumentoAfectado = $tblFctDocumento->getRow(['doc_id' => $rsFctDocumento['doc_doc_id_modifica']]);

					if($rsFctDocumentoAfectado !== FALSE)
					{
						$fechaEmision = new DateTime($rsFctDocumentoAfectado['doc_fecha_emision']);
						$rsFctDocumentoAfectado['doc_fecha_emision_format'] = $fechaEmision->format('d/m/Y');
					}

					$rsFctTipoNotaDebito = $tblFctTipoNotaDebito->getRow(['tnd_id' => $rsFctDocumento['doc_tnd_id']]);

					$volt->rsFctDocumentoAfectado = $rsFctDocumentoAfectado;

					$volt->rsFctTipoNotaDebito = $rsFctTipoNotaDebito;
					
					$contenidoPdf = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_pdf_contenido_nota_debito.tpl');
					break;
				
				default:
					$contenidoPdf = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_pdf_contenido_factura.tpl');
					break;
			}

			//return $contenidoPdf;
			//exit();
			$pdf = new MyTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
				
			// set document information
			$pdf->SetCreator(PDF_CREATOR);
			$pdf->SetAuthor($rsUsuarioOperador['prs_nombres'].' '.$rsUsuarioOperador['prs_apellido_paterno'].' '.$rsUsuarioOperador['prs_apellido_paterno']);
			$pdf->SetTitle($rsEmpresa['emp_empresa']);
			$pdf->SetSubject('Comprobante N°: '.$rsFctDocumento['doc_serie_codigo']);
			$pdf->SetKeywords($rsEmpresa['emp_empresa'].'. Comprobante  N°: '. $rsFctDocumento['doc_serie_codigo']);
        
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
			if (@file_exists(dirname(__FILE__).'/lang/spa.php'))
			{
			  require_once(dirname(__FILE__).'/lang/spa.php');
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
				
			// force print dialog
			//$js = 'print(true);';

			// set javascript
			//$pdf->IncludeJS($js);

			$pdf->writeHTML($html, true, false, false, false, '');

			// -----------------------------------------------------------------------------
			ob_end_clean();

			$fileOutput = $rsEmpresa['emp_ruc'].'-'.$rsFctDocumento['tdd_codigo'].'-'.$rsFctDocumento['doc_serie_codigo'];
			//Close and output PDF document
			//$pdf->Output(DATA_DIR.DS.'file'.DS.'orden_atencion' . DS . $rsPedidoAtencion['pea_codigo'].'.pdf', 'FI');
			$pdf->Output(constant('DIR_FACTURACION_EMP_SEND_'.$rsEmpresa['emp_id']).DS.$fileOutput.'.pdf', 'F');

			return TRUE;
		}

		return FALSE;
	}
}