<?php

class Pedidos_Fe_Wgt_PdfDocumentoServicio
{
	public function render($idServicio = '')
	{
		
		if($idServicio != '')
		{
			$tblServicio = new Pedidos_Ds_Servicio();

   		$rsServicio = $tblServicio->getRow(['ser_id' => $idServicio]);
			
			if($rsServicio !== FALSE)
			{
				$tblEmpresa = new Empresas_Ds_Empresa();
	      $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
	      $tblUsuario = new Usuarios_Ds_Usuario();
	      $tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();
	      $tblColaborador = new Personas_Ds_Persona();
	      $tblPersonaPersona = new Personas_Ds_PersonaPersona();
	      $tblPersona = new Personas_Ds_Persona();
	      $tblPeriodoSemana = new Main_Ds_PeriodoSemana();
	      $tblServicioAccion = new Pedidos_Ds_ServicioAccion();

	      switch ($rsServicio['ser_estado'])
	    	{
	        case SERVICIO_ESTADO_REGISTRADO:
	          $estadoServicio = 'Registrado';
	          break;
	        case SERVICIO_ESTADO_INGRESADO:
	          $estadoServicio = 'Ingresado';
	          break;
	        case SERVICIO_ESTADO_APROBADO:
	          $estadoServicio = 'Aprobado';
	          break;
	        case SERVICIO_ESTADO_EN_PROCESO:
	          $estadoServicio = 'En proceso';
	          break;
	        case SERVICIO_ESTADO_CONFORME:
	        	$estadoServicio = 'Conforme';
	      }

        $rsServicio['ser_estado_format'] = $estadoServicio;

        $idPersona = $tblUsuario->getIdPersonaByIdUsuario($rsServicio['ser_usu_id_creador']);
          
        $rsUsuarioPersona = $tblPersona->getPersonaOrganizacionAreaCargo($idPersona);

        $fechaRegistro = new DateTime($rsServicio['ser_fecha_registro'] . ' ' . $rsServicio['ser_hora_registro']);

        $rsServicio['ser_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
        $rsServicio['ser_hora_registro_format'] = $fechaRegistro->format('G:i A');

        $rsEmpresaOrigen = $tblEmpresa->getRow(array('emp_id' =>$rsServicio['ser_emp_id_origen']));
        $rsEmpresaAreaOrigen = $tblEmpresaArea->getRow(array('ema_id' => $rsServicio['ser_ema_id_origen']));
        
        if($rsServicio['ser_pds_id'] > 0)
        {
          $rsPeriodoSemana = $tblPeriodoSemana->getPeriodoSemanaActual($rsServicio['ser_pds_id']);        
        }

        $rsServicioDetalle = $tblServicioDetalle->getServicioItems($rsServicio['ser_id']);

        if(count($rsServicioDetalle) > 0)
        {
          $tblServicioDetalleAdicional = new Pedidos_Ds_ServicioDetalleAdicional();
          
          $rsServicioDetalleAdicional = [];

          foreach ($rsServicioDetalle as $itemDetalleKey => $itemDetalleValue)
          {
            $rsServicioDetalleAdicional = $tblServicioDetalleAdicional->getAll(['sda_sed_id' => $itemDetalleValue['sed_id']]);


            if(count($rsServicioDetalleAdicional))
            {
              $rsServicioDetalle[$itemDetalleKey]['adicionales'] = 1;
            }
            else
            {
              $rsServicioDetalle[$itemDetalleKey]['adicionales'] = 0; 
            }
          }
        }

        $rsServicioAcciones = $tblServicioAccion->getAll(['sea_ser_id' => $rsServicio['ser_id']]);

        $listaPersonaAcciones = [];

        if(count($rsServicioAcciones) > 0)
        {
          foreach($rsServicioAcciones as $itemAccion)
          {
            $rsPersona = $tblUsuario->getUsuarioPersona($itemAccion['sea_usu_id']);

            $fechaAccion = new DateTime($itemAccion['sea_fecha_registro'] . ' ' . $itemAccion['sea_hora_registro']);

            $rsPersona['sea_fecha_registro_format'] = $fechaAccion->format('d/m/Y');
            $rsPersona['sea_hora_registro_format'] = $fechaAccion->format('H:i:s');

            if($itemAccion['sea_tipo'] == 2)
            {
              $rsPersona['sea_tipo_format'] = 'Aprobado';
            }

            if($itemAccion['sea_tipo'] == 3)
            {
              $rsPersona['sea_tipo_format'] = 'Validado';
            }

            $listaPersonaAcciones[] = $rsPersona;
          }
        }

        $volt= new Volt();				
			  $volt->test_the_if = true;

	      $volt->rsServicio = $rsServicio;
	      $volt->rsEmpresaOrigen = $rsEmpresaOrigen;    
	      $volt->rsEmpresaAreaOrigen = $rsEmpresaAreaOrigen;
	      $volt->rsUsuarioPersona = $rsUsuarioPersona;
	      $volt->rsServicioDetalle = $rsServicioDetalle;
	      $volt->rsPeriodoSemana = $rsPeriodoSemana;
	      $volt->listaPersonaAcciones = $listaPersonaAcciones;

				//var_dump($rsPedidoDetalleAgrupado);
			  $htmlContenido = $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'pdf_documento_servicio.tpl');
				
				//echo $htmlContenido;exit();
				
				// Incluir la clase para crear el pdf				
				//include_once(LIB_ROOT . DS . 'tcpdf' . DS . 'tcpdf.php');				
							
			  $pdf = new MyTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
				
				$pdf->viewLogoHeader = false;
				//$pdf->headerTextoIzquierdo = $rsEmpresaAreaOrigen['ema_area'];
				//$pdf->headerTextoCentral = 'Solicitud orden de servicio N°: '.$rsServicio['ser_codigo'];

				// set document information
				$pdf->SetCreator(PDF_CREATOR);
				$pdf->SetAuthor($rsUsuarioPersona['prs_nombres'].' '.$rsUsuarioPersona['prs_apellido_paterno'].' '.$rsUsuarioPersona['prs_apellido_paterno']);
				$pdf->SetTitle($rsEmpresaOrigen['emp_empresa'] . ' - ' . $rsEmpresaAreaOrigen['ema_area']);
				$pdf->SetSubject('Solicitud orden de servicio N°: '.$rsServicio['ser_codigo']);
				$pdf->SetKeywords($rsEmpresaOrigen['emp_empresa'] . ', ' . $rsEmpresaAreaOrigen['ema_area'].'. solicitud orden servicio: '. $rsServicio['ser_codigo']);
        
        // set default header data				idPedidoAtencion
				//$pdf->SetHeaderData('', '', 'Orden de Atención'.' 048', '');
				$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

				// set header and footer fonts
				//$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN)); 
				$pdf->setHeaderFont(Array('helvetica', '', 10, '', 'default', false)); //courier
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
				if (@file_exists(dirname(__FILE__).'/lang/spa.php'))
				{
				  require_once(dirname(__FILE__).'/lang/spa.php');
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
				
				// force print dialog
				$js = 'print(true);';

				// set javascript
				$pdf->IncludeJS($js);

				$pdf->writeHTML($html, true, false, false, false, '');

				// -----------------------------------------------------------------------------
				ob_end_clean();

				$fileOutput = 'ss' . $rsEmpresaOrigen['emp_id'] . '_' . str_replace('-','_',$rsServicio['ser_codigo']);
				//Close and output PDF document
				//$pdf->Output(DATA_DIR.DS.'file'.DS.'orden_atencion' . DS . $rsPedidoSolicitud['pea_codigo'].'.pdf', 'FI');
				$pdf->Output(DATA_DIR.DS.'file'.DS.'solicitud_servicio' . DS . $fileOutput.'.pdf', 'F');
				
				return $fileOutput.'.pdf';

				/*
				$fileHtml = fopen(DATA_DIR.DS.'file'.DS.'orden_atencion' . DS . $fileOutput . '.html', 'w');
				//$txt = "Contenido completo en HTML...";
				fwrite($fileHtml, $htmlContenido);
				fclose($fileHtml);

				//return $fileOutput.'.html';*/

			}
		}

		return FALSE;
	}
}