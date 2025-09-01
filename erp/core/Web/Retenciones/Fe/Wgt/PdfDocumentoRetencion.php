<?php

class Retenciones_Fe_Wgt_PdfDocumentoRetencion
{
	public function render($idRetencion = '')
	{
		if($idRetencion != '')
		{
			$tblUsuario = new Usuarios_Ds_Usuario();
			$rsUsuarioOperador = $tblUsuario->getUsuarioPersona($_SESSION[FE_USER_SESSION]['usu_id']);

			$tblEmpresa = new Empresas_Ds_Empresa();
			$tblEmpresaLocalidad = new Empresas_Ds_EmpresaLocalidad();
	    $tblFctRetencion = new Retenciones_Ds_FctComprobanteRetencion();
	    $tblFctRetencionDetalle = new Retenciones_Ds_FctComprobanteRetencionDetalle();

			$rsRetencion = $tblFctRetencion->getRow(['cre_id' => $idRetencion]);

			$idsTipoDocumento = [1, 3, 4, 6];

			$tblProveedor = new Main_Ds_Proveedor();
			$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
	    $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

	    $rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsRetencion['cre_emp_id']]);
	    
	    $rsLocalidadPrincipal = $tblEmpresaLocalidad->getRow(['eml_emp_id' => $rsRetencion['cre_emp_id'], 'eml_principal' => 1]);
	    
	    if($rsRetencion['cre_loc_id'] != $rsLocalidadPrincipal['eml_loc_id'])
	    {
	    	$rsLocalidadSucursal = $tblEmpresaLocalidad->getRow(['eml_emp_id' => $rsRetencion['cre_emp_id'], 'eml_loc_id' => $rsRetencion['cre_loc_id']]);
	    }

	    $fechaEmision = DateTime::createFromFormat('Y-m-d', $rsRetencion['cre_fecha_emision']);

	    $rsRetencion['cre_fecha_emision_format']['d'] = $fechaEmision->format('d');
	    $rsRetencion['cre_fecha_emision_format']['m'] = $fechaEmision->format('m');
	    $rsRetencion['cre_fecha_emision_format']['y'] = $fechaEmision->format('Y');

	    $rsProveedor = $tblProveedor->getRow(['prv_id' => $rsRetencion['cre_cli_id']]);

	    //$rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsRetencion['cre_tim_id_cambio']]);
	    $rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => 1]);

	    $rsTipoMonedaDefecto = $tblFctTipoMoneda->getRow(['tim_id' => 1]);
	    
	    $listadoItems = $tblFctRetencionDetalle->getAll(['crd_cre_id' => $idRetencion, 'crd_eliminado' => 0]);

	    $totalRegistros = count($listadoItems);

	    if($totalRegistros > 0)
	    {
	    	$pieDocumento = [];

	    	foreach($listadoItems as $key => $value)
	    	{
	    		$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdd_id' => $value['crd_tdd_id']]);

	        $fechaEmision = DateTime::createFromFormat('Y-m-d', $value['crd_fecha_emision']);

	        $listadoItems[$key]['crd_fecha_emision_format'] = $fechaEmision->format('d/m/Y');

	    		if($rsFctTipoDocumento !== FALSE)
	    		{
	    			$listadoItems[$key]['crd_tdd_codigo'] = $rsFctTipoDocumento['tdd_codigo'];
	    		}

	        if($value['crd_tim_id_pago'] != 1) // cuando es diferente de soles
	        {
	          $listadoItems[$key]['crd_importe_bruto_soles'] = bmgToDecimal(($value['crd_importe_pago'] * $rsRetencion['cre_monto_cambio']), 2);
	        }
	        else
	        {
	          $listadoItems[$key]['crd_importe_bruto_soles'] = $value['crd_importe_pago'];
	        }
	    	}

	    	$aryTotalOperaciones = explode('.', bmgToDecimal($rsRetencion['cre_importe_total_retenido'], 2));

				$totalLetras = new NumberFormatter("es", NumberFormatter::SPELLOUT);
				
				$total_retencion_letras = strtoupper($totalLetras->format($aryTotalOperaciones[0])) . ' CON ' . $aryTotalOperaciones[1] . '/100 ' . $rsTipoMonedaDefecto['tim_terminacion'];

	    	$rsRetencion['cre_importe_total_retenido_letras'] = $total_retencion_letras;
	    }

	    if ($totalRegistros < 10)
	    {
	    	$totalRestantes = 10 - $totalRegistros;
	    }
	    else
	    {
	    	$totalRestantes = 0;
	    }
	    //$totalRestantes = 10;
			$volt= new Volt();
			$volt->test_the_if = true;

			$volt->rsEmpresa = $rsEmpresa;
			$volt->rsLocalidadPrincipal = $rsLocalidadPrincipal;
			$volt->rsLocalidadSucursal = $rsLocalidadSucursal;
	    $volt->listaTipoDocumentos = $listaTipoDocumentos;
	    $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
	    $volt->rsProveedor = $rsProveedor;
	    $volt->rsRetencion = $rsRetencion;
	    $volt->listadoItems = $listadoItems;
	    $volt->rsTipoMoneda = $rsTipoMoneda;
	    $volt->pieRetencion = $pieRetencion;
	    $volt->totalRestantes = $totalRestantes;
	    $volt->totalRegistros = $totalRegistros;
		    
		  $htmlContenido = $volt->render(RETENCIONES_FE_DIR . DS . 'tpl' . DS . 'pdf_documento_retencion.tpl');

		  //echo $htmlContenido;exit();

		  $pdf = new MyTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
				
			// set document information
			$pdf->SetCreator(PDF_CREATOR);
			$pdf->SetAuthor($rsUsuarioOperador['prs_nombres'].' '.$rsUsuarioOperador['prs_apellido_paterno'].' '.$rsUsuarioOperador['prs_apellido_paterno']);
			$pdf->SetTitle($rsEmpresa['emp_empresa']);
			$pdf->SetSubject('Comprobante de Retención N°: '.$rsPedido['cre_serie_codigo']);
			$pdf->SetKeywords($rsEmpresa['emp_empresa'].'. Comprobante de Retención N°: '. $rsRetencion['cre_serie_codigo']);
        
			// set header and footer fonts
				
			$pdf->setPrintHeader(false);
			$pdf->setPrintFooter(false);
				
			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

			// set margins
			//$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
			$pdf->SetMargins('15', '25', '15');
			$pdf->SetHeaderMargin('25');
			$pdf->SetFooterMargin('25');

			// set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, '25');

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
			$htmlContenido
EOD;
				
			// force print dialog
			$js = 'print(true);';

			// set javascript
			$pdf->IncludeJS($js);

			$pdf->writeHTML($html, true, false, false, false, '');

			// -----------------------------------------------------------------------------
			ob_end_clean();

			$fileOutput = 'cr' . $rsEmpresa['emp_id'] . '_' . str_replace('-','_',$rsRetencion['cre_serie_codigo']);
			//Close and output PDF document
			//$pdf->Output(DATA_DIR.DS.'file'.DS.'orden_atencion' . DS . $rsPedidoAtencion['pea_codigo'].'.pdf', 'FI');
			$pdf->Output(DATA_DIR.DS.'facturacion'.DS.'retenciones'.DS.'print'.DS.$fileOutput.'.pdf', 'F');
				
			return $fileOutput.'.pdf';
		}
	}
}