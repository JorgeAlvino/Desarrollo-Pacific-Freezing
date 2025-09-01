<?php

class Pedidos_Fe_Wgt_PdfDocumentoCargoPedido
{
	public function render($idPedido = '')
	{
		if($idPedido != '')
		{
			$tblPedido = new Pedidos_Ds_Pedido();
	    $tblEmpresa = new Empresas_Ds_Empresa();
	    $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
	    $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();
	    $tblUsuario = new Usuarios_Ds_Usuario();
	    $tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
	    $tblColaborador = new Personas_Ds_Persona();
	    $tblPersonaPersona = new Personas_Ds_PersonaPersona();
	    $tblPersona = new Personas_Ds_Persona();
	    $tblPedidoAprobacion = new Pedidos_Ds_PedidoAprobacion();

	    $rsPedido = $tblPedido->getRow(array('ped_id' => $idPedido));

	    if($rsPedido !== FALSE)
	    {	      

	      $idPersona = $tblUsuario->getIdPersonaByIdUsuario($rsPedido['ped_usu_id_creador']);
	      	      
	      $fechaRegistro = new DateTime($rsPedido['ped_fecha_registro'] . ' ' . $rsPedido['ped_hora_registro']);

	      $rsPedido['ped_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
	      $rsPedido['ped_hora_registro_format'] = $fechaRegistro->format('G:i A');

	      if($rsPedido['ped_usu_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_id'])
	      {
	        $rsPedido['ped_es_creador'] = 1;
	      }
	      else
	      {
	        $rsPedido['ped_es_creador'] = 0; 
	      }

	      if($rsPedido['ped_prs_id_supervisor'] != 0)
	      {
	        $rsPersonaEncargado = $tblPersona->getPersonaOrganizacionAreaCargo($rsPedido['ped_prs_id_supervisor']);
	      }

	      $rsEmpresaOrigen = $tblEmpresa->getRow(array('emp_id' =>$rsPedido['ped_emp_id_origen']));
	      $rsEmpresaAreaOrigen = $tblEmpresaArea->getRow(array('ema_id' => $rsPedido['ped_ema_id_origen']));
	      //$rsEmpresaOrganizacionOrigen = $tblEmpresaOrganizacion->getRow(array('emo_id' => $rsPedido['ped_emo_id_origen']));

	      $rsEmpresaDestino = $tblEmpresa->getRow(array('emp_id' =>$rsPedido['ped_emp_id_destino']));
	      $rsEmpresaOrganizacionDestino = $tblEmpresaOrganizacion->getRow(array('emo_id' => $rsPedido['ped_emo_id_destino']));

	      $rsPedidoDetalle = $tblPedidoDetalle->getPedidoProductos($rsPedido['ped_id']);

	      $rsPedidoDetalleTmp = array();
	      $rsPedidoDetalleAgrupadoSituacionEnPrueba = array();
	      $rsPedidoDetalleAgrupadoSituacionImprimir = array();

	      if($rsPedidoDetalle !== FALSE)
	      {
	        foreach($rsPedidoDetalle as $itemDetalle)
	        {
	          $rsPedidoDetalleTmp[$itemDetalle['det_persona_id']]['pedidos'][] = $itemDetalle;
	          $rsPedidoDetalleTmp[$itemDetalle['det_persona_id']]['det_ema_id_origen'] = $itemDetalle['det_ema_id_origen'];
	        }
	      }

	      foreach($rsPedidoDetalleTmp as $kDetalle => $vDetalle)
	      {
	        if($kDetalle == 0)
	        {
	          $nombreColaborador = '';
	          $nroDocumentoIdentidad = '';
	          $situacion = 2;
	          
	          $rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_id' => $vDetalle['det_ema_id_origen']));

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
	            //$nombreColaborador = $rsColaborador['prs_nombres'] . ' ' . $rsColaborador['prs_apellido_paterno'] . ' ' .  $rsColaborador['prs_apellido_materno'];
	            $nombreColaborador =  $rsColaborador['prs_apellido_paterno'] . ' ' .  $rsColaborador['prs_apellido_materno'] . ' ' . $rsColaborador['prs_nombres'];
	            $nroDocumentoIdentidad = $rsColaborador['prs_doi_numero'];
	            $situacion = $rsColaborador['prs_situacion'];
	          }
	        }

	        if($situacion == 2)
	        {
		        $rsPedidoDetalleAgrupadoSituacionImprimir[$kDetalle]['colaborador'] = $nombreColaborador;
		        $rsPedidoDetalleAgrupadoSituacionImprimir[$kDetalle]['nro_dni'] = $nroDocumentoIdentidad;
		        $rsPedidoDetalleAgrupadoSituacionImprimir[$kDetalle]['pedidos'] = $vDetalle['pedidos'];
	        }
	        else
	        {
		        $rsPedidoDetalleAgrupadoSituacionEnPrueba[$kDetalle]['colaborador'] = $nombreColaborador;
		        $rsPedidoDetalleAgrupadoSituacionEnPrueba[$kDetalle]['nro_dni'] = $nroDocumentoIdentidad;
		        $rsPedidoDetalleAgrupadoSituacionEnPrueba[$kDetalle]['pedidos'] = $vDetalle['pedidos'];
	        }
	      }

	      if(count($rsPedidoDetalleAgrupadoSituacionImprimir) <= 0)
	      {
	      	$rsPedidoDetalleAgrupadoSituacionImprimir = $rsPedidoDetalleAgrupadoSituacionEnPrueba;

	      	unset($rsPedidoDetalleAgrupadoSituacionEnPrueba);
	      }

	      //var_dump($rsPedidoDetalleTmp);

	      $fechaHoy = new DateTime();

	      //$fechaEntrega = $fechaHoy->format('d/m/Y');
	      $fechaEntrega = $fechaRegistro->format('d/m/Y');

		    $volt= new Volt();

		    $volt->rsPedido = $rsPedido;
		    $volt->rsPersonaEncargado = $rsPersonaEncargado;

		    $volt->rsEmpresaOrigen = $rsEmpresaOrigen;    
		    $volt->rsEmpresaAreaOrigen = $rsEmpresaAreaOrigen;

		    $volt->rsEmpresaDestino = $rsEmpresaDestino;
		    $volt->rsEmpresaOrganizacionDestino = $rsEmpresaOrganizacionDestino;

		    $volt->rsPedidoDetalle = $rsPedidoDetalle;
		    //$volt->rsPedidoDetalleAgrupado = $rsPedidoDetalleAgrupado;
		    //Para personal en situacion Imprimir		    
		    $volt->rsPedidoDetalleAgrupado = $rsPedidoDetalleAgrupadoSituacionImprimir;
		    $volt->fechaEntrega = $fechaEntrega;

		    $volt->test_the_if = true;
		    
		    $htmlContenido = $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'pdf_documento_cargo_pedido.tpl');
					
				//echo $htmlContenido;exit();

				$pdf = new MyTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
				
				// set document information
				$pdf->SetCreator(PDF_CREATOR);
				$pdf->SetAuthor($rsUsuarioOperador['prs_nombres'].' '.$rsUsuarioOperador['prs_apellido_paterno'].' '.$rsUsuarioOperador['prs_apellido_paterno']);
				$pdf->SetTitle($rsEmpresaDestino['emp_empresa'] . ' - ' . $rsEmpresaOrganizacionDestino['emo_organizacion']);
				$pdf->SetSubject('Cargo del Pedido N°: '.$rsPedido['ped_codigo']);
				$pdf->SetKeywords($rsEmpresaDestino['emp_empresa'] . ', ' . $rsEmpresaOrganizacionDestino['emo_organizacion'].'. cargo del pedido: '. $rsPedido['ped_codigo']);
        
				// set header and footer fonts
				
				$pdf->setPrintHeader(false);
				//$pdf->setPrintFooter(false);
				
				// set default monospaced font
				$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

				// set margins
				//$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
				$pdf->SetMargins('6', '6', '6');
				$pdf->SetHeaderMargin('6');
				$pdf->SetFooterMargin('10');

				// set auto page breaks
				$pdf->SetAutoPageBreak(TRUE, '6');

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
				$pdf->AddPage('P', 'A4');

				$html = <<<EOD
				$htmlContenido
EOD;
				
				// force print dialog
				$js = 'print(true);';

				// set javascript
				$pdf->IncludeJS($js);

				$pdf->writeHTML($html, true, false, false, false, '');

				//Cuando hay personal en prueba

				if(count($rsPedidoDetalleAgrupadoSituacionEnPrueba) > 0)
				{
					$fechaHoy = new DateTime();

		      //$fechaEntrega = $fechaHoy->format('d/m/Y');
		      $fechaEntrega = $fechaRegistro->format('d/m/Y');

			    $volt= new Volt();

			    $volt->rsPedido = $rsPedido;
			    $volt->rsPersonaEncargado = $rsPersonaEncargado;

			    $volt->rsEmpresaOrigen = $rsEmpresaOrigen;    
			    $volt->rsEmpresaAreaOrigen = $rsEmpresaAreaOrigen;

			    $volt->rsEmpresaDestino = $rsEmpresaDestino;
			    $volt->rsEmpresaOrganizacionDestino = $rsEmpresaOrganizacionDestino;

			    $volt->rsPedidoDetalle = $rsPedidoDetalle;
			    //$volt->rsPedidoDetalleAgrupado = $rsPedidoDetalleAgrupado;
			    //Para personal en situacion Imprimir		    
			    $volt->rsPedidoDetalleAgrupado = $rsPedidoDetalleAgrupadoSituacionEnPrueba;
			    $volt->fechaEntrega = $fechaEntrega;

			    $volt->test_the_if = true;
			    
			    $htmlContenidoSituacionEnPrueba = $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'pdf_documento_cargo_pedido.tpl');

			    $pdf->AddPage('P', 'A4');

			    $html = <<<EOD
				$htmlContenidoSituacionEnPrueba
EOD;
					$pdf->writeHTML($html, true, false, false, false, '');

					$pdf->lastPage();
				}


				// -----------------------------------------------------------------------------
				ob_end_clean();

				$fileOutput = 'cp' . $rsEmpresaOrigen['emp_id'] . '_' . str_replace('-','_',$rsPedido['ped_codigo']);
				//Close and output PDF document
				//$pdf->Output(DATA_DIR.DS.'file'.DS.'orden_atencion' . DS . $rsPedidoAtencion['pea_codigo'].'.pdf', 'FI');
				$pdf->Output(DATA_DIR.DS.'file'.DS.'cargo_pedido' . DS . $fileOutput.'.pdf', 'F');
				
				return $fileOutput.'.pdf';
	  	}
	  }
	}
}