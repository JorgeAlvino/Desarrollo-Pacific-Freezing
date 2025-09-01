<?php

class Pedidos_Fe_Wgt_PdfDocumentoPedidoSolicitud
{
	public function render($idPedidoSolicitud = '')
	{
		
		if($idPedidoSolicitud != '')
		{
			$tblPedidoSolicitud = new Pedidos_Ds_PedidoSolicitud();

			$rsPedidoSolicitud = $tblPedidoSolicitud->getPedidoSolicitud($idPedidoSolicitud);
			//var_dump($rsPedidoSolicitud);
			if($rsPedidoSolicitud !== FALSE)
			{
				$tblPedidoSolicitudDetalle = new Pedidos_Ds_PedidoSolicitudDetalle();
				$tblEmpresa = new Empresas_Ds_Empresa();
	      $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();
	      $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
	      $tblUsuario = new Usuarios_Ds_Usuario();
	      $tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
	      $tblColaborador = new Personas_Ds_Persona();
	      $tblPersonaPersona = new Personas_Ds_PersonaPersona();
	      $tblPersona = new Personas_Ds_Persona();
	      $tblPedidoAprobacion = new Pedidos_Ds_PedidoAprobacion();

	      switch ($rsPedidoSolicitud['ped_tipo'])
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

        switch ($rsPedidoSolicitud['ped_estado'])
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
        $fechaAtencion = new DateTime($rsPedidoSolicitud['pes_fecha_creacion'] . ' ' . $rsPedidoSolicitud['pes_hora_creacion']);

        $rsPedidoSolicitud['fecha_creacion_format'] = $fechaAtencion->format('d/m/Y');
        $rsPedidoSolicitud['hora_creacion_format'] = $fechaAtencion->format('G:i A');

        $rsUsuarioPersona = $tblUsuario->getUsuarioPersona($rsPedidoSolicitud['ped_usu_id_creador']);
        $rsUsuarioPersonaColector = $tblPersona->getPersonaOrganizacionAreaCargo($rsPedidoSolicitud['pes_prs_id_colector']);

        $listIdPersonasSup = $tblPersonaPersona->getIdsPersonaSup($rsUsuarioPersona['prs_id']);

        $rsPedidoAprobacion = $tblPedidoAprobacion->getAll(array('peb_ped_id' => $rsPedidoSolicitud['ped_id']));

        $rsPersonasSup = array();

        if($listIdPersonasSup !== FALSE)
        {
          foreach ($listIdPersonasSup as $item)
          {
            if($rsPedidoAprobacion !== FALSE)
            {
             foreach ($rsPedidoAprobacion as $itemAprobacion)
             {
                $rsPersonaSupervisor = $tblPersona->getPersonaOrganizacionAreaCargo($item);

                if($itemAprobacion['peb_usu_id'] == $rsPersonaSupervisor['usu_id'])
                {
                  $fechaAprobacion = new DateTime($itemAprobacion['peb_fecha_registro'] . ' ' . $itemAprobacion['peb_hora_registro']);
                  
                  $rsPersonaSupervisor['aprobacion_fecha_format'] = $fechaAprobacion->format('d/m/Y');
                  $rsPersonaSupervisor['aprobacion_hora_format'] = $fechaAprobacion->format('G:i A');
                  
                  $rsPersonasSup[] = $rsPersonaSupervisor;
                }
              } 
            }
          }
        }

        if($rsPedidoSolicitud['ped_prs_id_supervisor'] != 0)
	      {
	        $rsPersonaEncargado = $tblColaborador->getPersonaOrganizacionAreaCargo($rsPedidoSolicitud['ped_prs_id_supervisor']);
	      }
        
        $rsPedidoSolicitud['ped_tipo_format'] = $tipoPedido;
        $rsPedidoSolicitud['ped_tipo_class'] = $classTipoPedido;
        $rsPedidoSolicitud['ped_estado_format'] = $estadoPedido;
        
        $fechaRegistro = new DateTime($rsPedidoSolicitud['ped_fecha_registro'] . ' ' . $rsPedidoSolicitud['ped_hora_registro']);

        $rsPedidoSolicitud['ped_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
        $rsPedidoSolicitud['ped_hora_registro_format'] = $fechaRegistro->format('G:i A');

        $rsEmpresaOrigen = $tblEmpresa->getRow(array('emp_id' =>$rsPedidoSolicitud['ped_emp_id_origen']));
        $rsEmpresaOrganizacionOrigen = $tblEmpresaOrganizacion->getRow(array('emo_id' => $rsPedidoSolicitud['ped_emo_id_origen']));

        $rsEmpresaDestino = $tblEmpresa->getRow(array('emp_id' =>$rsPedidoSolicitud['ped_emp_id_destino']));
        $rsEmpresaOrganizacionDestino = $tblEmpresaOrganizacion->getRow(array('emo_id' => $rsPedidoSolicitud['ped_emo_id_destino']));

        $rsPedidoSolicitudDetalle = $tblPedidoSolicitudDetalle->getPedidoSolicitudDetalles($rsPedidoSolicitud['pes_id']);
        //$rsPedidoDetalle = $tblPedidoDetalle->getPedidoProductos($rsPedidoSolicitud['ped_id']);

        $rsPedidoDetalleTmp = array();
        $rsPedidoDetalleAgrupado = array();

        if($rsPedidoSolicitudDetalle !== FALSE)
        {
          foreach($rsPedidoSolicitudDetalle as $itemDetalle)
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
        }

        $volt= new Volt();				
			  $volt->test_the_if = true;

	      $volt->rsUsuarioOperador = $rsUsuarioOperador;
			  $volt->rsPedidoSolicitud = $rsPedidoSolicitud;
	      $volt->rsUsuarioPersona = $rsUsuarioPersona;
	      $volt->rsUsuarioPersonaColector = $rsUsuarioPersonaColector;
	      $volt->rsPersonasSup = $rsPersonasSup;
	      $volt->rsPersonaEncargado = $rsPersonaEncargado;

	      $volt->rsEmpresaOrigen = $rsEmpresaOrigen;
	      $volt->rsEmpresaOrganizacionOrigen = $rsEmpresaOrganizacionOrigen;

	      $volt->rsEmpresaDestino = $rsEmpresaDestino;
	      $volt->rsEmpresaOrganizacionDestino = $rsEmpresaOrganizacionDestino;

	      $volt->rsPedidoDetalle = $rsPedidoDetalle;
	      $volt->rsPedidoDetalleAgrupado = $rsPedidoDetalleAgrupado;
				//var_dump($rsPedidoDetalleAgrupado);
			  $htmlContenido = $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'pdf_documento_pedido_solicitud.tpl');
				
				//echo $htmlContenido;exit();
				
				// Incluir la clase para crear el pdf				
				//include_once(LIB_ROOT . DS . 'tcpdf' . DS . 'tcpdf.php');				
							
			  $pdf = new MyTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
				
				$pdf->viewLogoHeader = false;
				$pdf->headerTextoIzquierdo = $rsEmpresaOrganizacionDestino['emo_organizacion'];
				$pdf->headerTextoCentral = 'Solicitud de atención N°: '.$rsPedidoSolicitud['pes_codigo'];

				// set document information
				$pdf->SetCreator(PDF_CREATOR);
				$pdf->SetAuthor($rsUsuarioOperador['prs_nombres'].' '.$rsUsuarioOperador['prs_apellido_paterno'].' '.$rsUsuarioOperador['prs_apellido_paterno']);
				$pdf->SetTitle($rsEmpresaDestino['emp_empresa'] . ' - ' . $rsEmpresaOrganizacionDestino['emo_organizacion']);
				$pdf->SetSubject('Solicitud de atención N°: '.$rsPedidoSolicitud['pes_codigo']);
				$pdf->SetKeywords($rsEmpresaDestino['emp_empresa'] . ', ' . $rsEmpresaOrganizacionDestino['emo_organizacion'].'. solicitud de atención: '. $rsPedidoSolicitud['pes_codigo']);
        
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

				$fileOutput = 'sa' . $rsEmpresaOrigen['emp_id'] . '_' . str_replace('-','_',$rsPedidoSolicitud['pes_codigo']);
				//Close and output PDF document
				//$pdf->Output(DATA_DIR.DS.'file'.DS.'orden_atencion' . DS . $rsPedidoSolicitud['pea_codigo'].'.pdf', 'FI');
				$pdf->Output(DATA_DIR.DS.'file'.DS.'solicitud_atencion' . DS . $fileOutput.'.pdf', 'F');
				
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