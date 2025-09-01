<?php

class Pedidos_Fe_Wgt_PdfDocumentoAtencionPedido
{
	public function render($idPedidoAtencion = '')
	{
		
		if($idPedidoAtencion != '')
		{
			$tblPedidoAtencion = new Pedidos_Ds_PedidoAtencion();

			$rsPedidoAtencion = $tblPedidoAtencion->getPedidoAtencion($idPedidoAtencion);

			if($rsPedidoAtencion !== FALSE)
			{
				$tblPedidoAtencionDetalle = new Pedidos_Ds_PedidoAtencionDetalle();
				$tblEmpresa = new Empresas_Ds_Empresa();
	      $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();
	      $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
	      $tblUsuario = new Usuarios_Ds_Usuario();
	      $tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
	      $tblColaborador = new Personas_Ds_Persona();
        $tlbRegistry = new Fw_Ds_Registry();

	      $contieneFiscalizado = false;

	      switch ($rsPedidoAtencion['ped_tipo'])
	      {
          case 1:
            $tipoPedido = 'Normal';
            $classTipoPedido = 'mdl-color-normal-_ext';
            break;
          case 2:
            $tipoPedido = 'Urgencia';
            $classTipoPedido = 'mdl-color-urgencia-_ext';
            break;
          case 3:
            $tipoPedido = 'Emergencia';
            $classTipoPedido = 'mdl-color-emergencia-_ext';
            break;
          default:
            $tipoPedido = '---';
            $classTipoPedido = '';
            break;
        }

        switch ($rsPedidoAtencion['ped_estado'])
        {
          case 0:
            $estadoPedido = 'Registrado';
            break;
          case 1:
            $estadoPedido = 'En aprobación';
            break;
          case 2:
            $estadoPedido = 'Aprobado';
            break;
          case 3:
            $estadoPedido = 'En atención';
            break;
          case 4:
            $estadoPedido = 'Atendido';
            break;
        }

        $rsUsuarioOperador = $tblUsuario->getUsuarioPersona($_SESSION[FE_USER_SESSION]['usu_id']);
        $fechaAtencion = new DateTime($rsPedidoAtencion['pea_fecha_creacion'] . ' ' . $rsPedidoAtencion['pea_hora_creacion']);

        $rsPedidoAtencion['fecha_creacion_format'] = $fechaAtencion->format('d/m/Y');
        $rsPedidoAtencion['hora_creacion_format'] = $fechaAtencion->format('G:i A');

        $rsUsuarioPersona = $tblUsuario->getUsuarioPersona($rsPedidoAtencion['ped_usu_id_creador']);

        if($rsPedidoAtencion['ped_prs_id_supervisor'] != 0)
	      {
	        $rsPersonaEncargado = $tblColaborador->getPersonaOrganizacionAreaCargo($rsPedidoAtencion['ped_prs_id_supervisor']);
	      }
        
        $rsPedidoAtencion['ped_tipo_format'] = $tipoPedido;
        $rsPedidoAtencion['ped_tipo_class'] = $classTipoPedido;
        $rsPedidoAtencion['ped_estado_format'] = $estadoPedido;
        
        $fechaRegistro = new DateTime($rsPedidoAtencion['ped_fecha_registro'] . ' ' . $rsPedidoAtencion['ped_hora_registro']);

        $rsPedidoAtencion['ped_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
        $rsPedidoAtencion['ped_hora_registro_format'] = $fechaRegistro->format('G:i A');

        $rsEmpresaOrigen = $tblEmpresa->getRow(array('emp_id' =>$rsPedidoAtencion['ped_emp_id_origen']));
        $rsEmpresaOrganizacionOrigen = $tblEmpresaOrganizacion->getRow(array('emo_id' => $rsPedidoAtencion['ped_emo_id_origen']));

        $rsEmpresaDestino = $tblEmpresa->getRow(array('emp_id' =>$rsPedidoAtencion['ped_emp_id_destino']));
        $rsEmpresaOrganizacionDestino = $tblEmpresaOrganizacion->getRow(array('emo_id' => $rsPedidoAtencion['ped_emo_id_destino']));

        $rsPedidoAtencionDetalle = $tblPedidoAtencionDetalle->getPedidoAtencionDetalles($rsPedidoAtencion['pea_id']);
        //$rsPedidoDetalle = $tblPedidoDetalle->getPedidoProductos($rsPedidoAtencion['ped_id']);

        $rsPedidoDetalleTmp = array();
        $rsPedidoDetalleAgrupado = array();

        if($rsPedidoAtencionDetalle !== FALSE)
        {
          foreach($rsPedidoAtencionDetalle as $itemDetalle)
          {
            $rsPedidoDetalleTmp[$itemDetalle['pdd_prs_id']]['pedidos'][] = $itemDetalle;
            $rsPedidoDetalleTmp[$itemDetalle['pdd_prs_id']]['det_area'] = $itemDetalle['pdd_ema_id_origen'];
          }
        }

        foreach($rsPedidoDetalleTmp as $kDetalle => $vDetalle)
        {
          if($kDetalle == 0)
          {
            $nombreColaborador = '';            

            /*$rsEmpresaOrganizacion = $tblEmpresaOrganizacion->getRow(array('emo_id' => $vDetalle['pdd_emo_id_origen']));

            if($rsEmpresaOrganizacion !== FALSE)
            {
              $nombreColaborador =ucwords(mb_strtolower($rsEmpresaOrganizacion['emo_organizacion']));
            }*/
            $rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_id' => $vDetalle['det_area']));
            
            if($rsEmpresaArea !== FALSE)
            {
              $nombreColaborador = 'Área: ' . ucwords(mb_strtolower($rsEmpresaArea['ema_area']));
            }
          }
          else
          {         
            $rsColaborador = $tblColaborador->getPersonaById($kDetalle);
            
            if($rsColaborador !== FALSE)
            {
              $nombreColaborador = $rsColaborador['prs_nombres'] . ' ' . $rsColaborador['prs_apellido_paterno'] . ' ' .  $rsColaborador['prs_apellido_materno'];
            }
          }

          $rsPedidoDetalleAgrupado[$kDetalle]['colaborador'] = $nombreColaborador;
          $rsPedidoDetalleAgrupado[$kDetalle]['pedidos'] = $vDetalle['pedidos'];

          foreach($vDetalle['pedidos'] as $itmPedido)
          {
          	if($itmPedido['art_fiscalizado'] == 1)
          	{
          		$contieneFiscalizado = true;
          	}            
          }
        }

        if($contieneFiscalizado)
        {
        	$idPersonaApoderado = $tlbRegistry->getRegistry('REPESENTANTE_LEGAL_EMPRESA_' . $rsPedidoAtencion['ped_emp_id_destino']);

        	if($idPersonaApoderado !== FALSE)
        	{
        		$rsPersonaApoderado = $tblColaborador->getPersonaOrganizacionAreaCargo($idPersonaApoderado);
        	}
        }

        $volt= new Volt();				
			  $volt->test_the_if = true;

	      $volt->rsUsuarioOperador = $rsUsuarioOperador;
			  $volt->rsPedidoAtencion = $rsPedidoAtencion;
	      $volt->rsUsuarioPersona = $rsUsuarioPersona;
	      $volt->rsPersonaEncargado = $rsPersonaEncargado;

	      $volt->rsEmpresaOrigen = $rsEmpresaOrigen;
	      $volt->rsEmpresaOrganizacionOrigen = $rsEmpresaOrganizacionOrigen;

	      $volt->rsEmpresaDestino = $rsEmpresaDestino;
	      $volt->rsEmpresaOrganizacionDestino = $rsEmpresaOrganizacionDestino;

	      $volt->rsPedidoDetalle = $rsPedidoDetalle;
	      $volt->rsPedidoDetalleAgrupado = $rsPedidoDetalleAgrupado;

	      $volt->contieneFiscalizado = $contieneFiscalizado;
	      $volt->rsPersonaApoderado = $rsPersonaApoderado;
				//var_dump($rsPedidoDetalleAgrupado);
			  $htmlContenido = $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'pdf_documento_atencion_pedido.tpl');
				
				//echo $htmlContenido;exit();
				
				// Incluir la clase para crear el pdf				
				//include_once(LIB_ROOT . DS . 'tcpdf' . DS . 'tcpdf.php');				
							
			  $pdf = new MyTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
				
				$pdf->viewLogoHeader = false;
				$pdf->headerTextoIzquierdo = $rsEmpresaOrganizacionDestino['emo_organizacion'];
				$pdf->headerTextoCentral = 'Orden de atención N°: '.$rsPedidoAtencion['pea_codigo'];

				// set document information
				$pdf->SetCreator(PDF_CREATOR);
				$pdf->SetAuthor($rsUsuarioOperador['prs_nombres'].' '.$rsUsuarioOperador['prs_apellido_paterno'].' '.$rsUsuarioOperador['prs_apellido_paterno']);
				$pdf->SetTitle($rsEmpresaDestino['emp_empresa'] . ' - ' . $rsEmpresaOrganizacionDestino['emo_organizacion']);
				$pdf->SetSubject('Orden de atención N°: '.$rsPedidoAtencion['pea_codigo']);
				$pdf->SetKeywords($rsEmpresaDestino['emp_empresa'] . ', ' . $rsEmpresaOrganizacionDestino['emo_organizacion'].'. orden de atención: '. $rsPedidoAtencion['pea_codigo']);
        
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

				$fileOutput = 'oa' . $rsEmpresaOrigen['emp_id'] . '_' . str_replace('-','_',$rsPedidoAtencion['pea_codigo']);
				//Close and output PDF document
				//$pdf->Output(DATA_DIR.DS.'file'.DS.'orden_atencion' . DS . $rsPedidoAtencion['pea_codigo'].'.pdf', 'FI');
				$pdf->Output(DATA_DIR.DS.'file'.DS.'orden_atencion' . DS . $fileOutput.'.pdf', 'F');
				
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