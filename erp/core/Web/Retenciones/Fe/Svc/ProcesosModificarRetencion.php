<?php
	
	class Retenciones_Fe_Svc_ProcesosModificarRetencion
	{

		public function listadoItems()
		{
			$callback = $_GET['callback'];

      if($_POST['params'] != '')
      {
        $params = json_decode($_POST['params']);
        //var_dump($params);
      }

      $tblFctRetencionDetalle = new Retenciones_Ds_FctComprobanteRetencionDetalle();
      $tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
      $rsFctTipoDocumento = $tblFctTipoDocumento->getAll();

      $rsFctRetencionDetalles = $tblFctRetencionDetalle->getRetencionDetalles($params);

			$listaRentecionDetalles = [];
			
			if(count($rsFctRetencionDetalles['rs']) > 0)
			{
				foreach($rsFctRetencionDetalles['rs'] as $item)
				{
					$tool = '<a id="tool'.$item['crd_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
            				<i class="material-icons">more_vert</i>
          				</a>
          				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$item['crd_id'].'">';          
          $tool.= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="RR_lnkModificarRetencionItem" data-iditemretencion="'.$item['crd_id'].'" href="#"><i class="material-icons">edit</i> <span>Modificar Item</span></a></li>';
          $tool.= '<li class="mdl-menu__item"><a class="RR_lnkEliminarRetencionItem" data-iditemretencion="'.$item['crd_id'].'" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
                    
          $tool.= '</ul>';
          
          $tipoMoneda ='';
          $tipoDocumento ='';

          foreach ($rsFctTipoMoneda as $itemMoneda)
          {
          	if($item['crd_tim_id'] == $itemMoneda['tim_id'])
          	{
          		$tipoMoneda = $itemMoneda['tim_codigo'];
          	}
          }

          foreach ($rsFctTipoDocumento as $itemDocumento)
          {
          	if($item['crd_tdd_id'] == $itemDocumento['tdd_id'])
          	{
          		$tipoDocumento = $itemDocumento['tdd_nombre'];
          	}
          }

					$listaRentecionDetalles[] = ['retencion_id'=> $item['crd_cre_id'],
																			 'tool' => $tool,
																			 'item_id' => $item['crd_id'],
																			 'item_documento_tipo_format' => $tipoDocumento,
																			 'item_documento_serie' => $item['crd_serie'],	
																			 'item_documento_numero' => $item['crd_codigo'],
																			 'item_fecha_emision' => $item['crd_fecha_emision'],
																			 'item_importe_total' => $item['crd_importe_total'],	
																			 'item_monto_retenido' => $item['crd_importe_soles'],	
																			 'item_importe_retencion' => $item['crd_importe_total_soles'],	
																			 'item_fecha_pago' => $item['crd_fecha_pago'],	
																			 'item_importe_pago' => $item['crd_importe_pago']
																			];
				}
			}

			$response = ['data' => $listaRentecionDetalles, 'count' => $rsFctRetencionDetalles['total']];

			echo $callback . '(' . json_encode($response) . ')';
		}

		public function calculosTotales()
		{
			header('Content-Type: application/json');

			if($_POST['idRetencion'] != '')
			{
				
				$tblFctRetencion = new Retenciones_Ds_FctComprobanteRetencion();

				$rsFctRetencion = $tblFctRetencion->getRow(['cre_id' => $_POST['idRetencion']]);

				if($rsFctRetencion !== FALSE)
				{
					$total = $rsFctRetencion['cre_importe_total_retenido'];

					if($rsFctRetencion['cre_monto_cambio'] > 0)
					{
						$total_cambio = round($rsFctRetencion['cre_importe_total_retenido'] * $rsFctRetencion['cre_monto_cambio'],2);
					}
					else
					{
						$total_cambio = 0;
					}

					$aryTotalOperaciones = explode('.', bmgToDecimal($rsFctRetencion['cre_importe_total_retenido'], 2));

					$totalLetras = new NumberFormatter("es", NumberFormatter::SPELLOUT);
			
					$total_retencion_letras = 'SON: ' . $totalLetras->format($aryTotalOperaciones[0]) . ' con ' . $aryTotalOperaciones[1] . '/100';				

				}
				else
				{
					$total = '0.00';
					$total_cambio = '0.00';
					$total_retencion_letras = 'SON: Cero con 00/100';
				}
			}
			else
			{
				$total = '0.00';
				$total_cambio = '0.00';
				$total_retencion_letras = 'SON: Cero con 00/100';
			}

			$datos = ['total_retencion' => bmgToDecimal($total, 2),
								'total_retencion_cambio' => bmgToDecimal($total_cambio, 2),
								'total_letras' =>  $total_retencion_letras];

			$response = array('status' => 2, 'data' => $datos);

			echo json_encode($response);

			exit();
		}

		public function guardarRetencion()
		{
			header('Content-Type: application/json');

			if($_POST['RR_iptIdRetencion'] == '')
			{
				$error['RR_iptIdRetencion'] = 'RR_iptIdRetencion';
			}
			if($_POST['RR_iptIdProveedor' == ''])
			{
				$error['RR_iptIdProveedor'] = 'RR_iptIdProveedor';
			}
			if($_POST['RR_iptProveedor' == ''])
			{
				$error['RR_iptProveedor'] = 'RR_iptProveedor';
			}
			if($_POST['RR_iptEmpresa'] == '')
			{
				$error['RR_iptEmpresa'] = 'RR_iptEmpresa';
			}
			if($_POST['RR_iptLocalidad'] == '')
			{
				$error['RR_iptLocalidad'] = 'RR_iptLocalidad';
			}
			if($_POST['RR_iptSerie'] == '')
			{
				$error['RR_iptSerie'] = 'RR_iptSerie';
			}
			if($_POST['RR_iptNumero'] == '')
			{
				$error['RR_iptNumero'] = 'RR_iptNumero';
			}
			if($_POST['RR_iptFechaEmision'] == '')
			{
				$error['RR_iptFechaEmision'] = 'RR_iptFechaEmision';
			}
			if($_POST['RR_iptTipoMoneda'] == '')
			{
				$error['RR_iptTipoMoneda'] = 'RR_iptTipoMoneda';
			}
			if($_POST['RR_iptTipoMoneda'] != '1') //cuando es diferente de la moneda nacional
			{
				if($_POST['RR_iptImporteCambio'] == '')
				{
					$error['RR_iptImporteCambio'] = 'RR_iptImporteCambio';
				}
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$tblFctComprobanteRetencion = new Retenciones_Ds_FctComprobanteRetencion();

			$proveedor = explode(' - ', $_POST['RR_iptProveedor']);

			$fechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RR_iptFechaEmision']);

			$datosRetencion = ['cre_emp_id' => $_POST['RR_iptEmpresa'],
												 'cre_loc_id' => $_POST['RR_iptLocalidad'],
												 'cre_serie' => $_POST['RR_iptSerie'],
												 'cre_codigo' => $_POST['RR_iptNumero'],
												 'cre_serie_codigo' => $_POST['RR_iptSerie'].'-'.$_POST['RR_iptNumero'],
												 'cre_fecha_emision' => $fechaEmision->format('Y-m-d'),
												 'cre_cli_id' => $_POST['RR_iptIdProveedor'],
												 'cre_cli_nro_documento' => $proveedor[0],
												 'cre_cli_nombre' => $proveedor[1],
												 'cre_tim_id_cambio' => $_POST['RR_iptTipoMoneda'],
												 'cre_monto_cambio' => $_POST['RR_iptImporteCambio'],
												 'cre_fecha_cambio' => $fechaEmision->format('Y-m-d'),
												 ];

			$tblFctComprobanteRetencion->update($datosRetencion, ['conditions' => 'cre_id = ?', 'bind' => [$_POST['RR_iptIdRetencion']]]);

			global $scs;

			/*Registrar suceso*/ //
			$scs->registrarSuceso(PROC_FCT_RETENCION, $_POST['RR_iptIdRetencion'], PROC_FCT_RETENCION_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosRetencion);

			$response = ['status' => 2, 'data' => $data];
			echo json_encode($response);
			exit();
		}

		public function agregarItem()
		{
			header('Content-Type: application/json');

			if($_POST['RR_iptTipoDocumentoRelacionado'] == '')
			{
				$error['RR_iptTipoDocumentoRelacionado'] = 'RR_iptTipoDocumentoRelacionado';
			}
			
			if($_POST['RR_iptSerieDocumentoRelacionado'] == '')
			{
				$error['RR_iptSerieDocumentoRelacionado'] = 'RR_iptSerieDocumentoRelacionado';
			}
			else
			{
				if(strlen($_POST['RR_iptSerieDocumentoRelacionado']) != 4)
				{
					$error['RR_iptSerieDocumentoRelacionado'] = 'Se espera 4 caracteres';
				}
			}

			if($_POST['RR_iptNumeroDocumentoRelacionado'] == '')
			{
				$error['RR_iptNumeroDocumentoRelacionado'] = 'RR_iptNumeroDocumentoRelacionado';
			}

			if($_POST['RR_iptFechaEmisionDocumentoRelacionado'] == '')
			{
				$error['RR_iptFechaEmisionDocumentoRelacionado'] = 'RR_iptFechaEmisionDocumentoRelacionado';
			}

			if($_POST['RR_iptImporteTotalDocumentoRelacionado'] == '')
			{
				$error['RR_iptImporteTotalDocumentoRelacionado'] = 'RR_iptImporteTotalDocumentoRelacionado';
			}

			if($_POST['RR_iptFechaPagoDocumentoRelacionado'] == '')
			{
				$error['RR_iptFechaPagoDocumentoRelacionado'] = 'RR_iptFechaPagoDocumentoRelacionado';
			}

			if($_POST['RR_iptNroPagoRelacionado'] == '')
			{
				$error['RR_iptNroPagoRelacionado'] = 'RR_iptFechaPagoDocumentoRelacionado';
			}

			if($_POST['RR_iptImportePagoDocumentoRelacionado'] == '')
			{
				$error['RR_iptImportePagoDocumentoRelacionado'] = 'RR_iptImportePagoDocumentoRelacionado';
			}
			else
			{
				if($_POST['RR_iptImportePagoDocumentoRelacionado'] > $_POST['RR_iptImporteTotalDocumentoRelacionado'])
				{
					$error['RR_iptImportePagoDocumentoRelacionado'] = 'RR_iptImportePagoDocumentoRelacionado';
				}
			}

			if($_POST['RR_iptTipoMoneda'] != '1') //cuando es diferente de la moneda nacional
			{
				if($_POST['RR_iptImporteCambio'] == '')
				{
					$error['RR_iptImporteCambio'] = 'RR_iptImporteCambio';
				}
			}

			if(count($error) > 0)
			{					
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$tlbRegistry = new Fw_Ds_Registry();
			$tblFctRetencion = new Retenciones_Ds_FctComprobanteRetencion();
			$tblFctRetencionDetalle = new Retenciones_Ds_FctComprobanteRetencionDetalle();

			$tasaRetencion = $tlbRegistry->getRegistry('TASA_RETENCION');

      if($tasaRetencion === FALSE)
      {
      	$tasaRetencion = 3;
      }

			$montoRentenido = bmgToDecimal(round(($_POST['RR_iptImportePagoDocumentoRelacionado'] * ($tasaRetencion/100)),2),2);
			$importeRetencion = bmgToDecimal(round($_POST['RR_iptImportePagoDocumentoRelacionado'] - $montoRentenido, 2), 2);

			if($_POST['RR_iptTipoMoneda'] != '1') // cuando es diferente a la moneda nacional
			{
				$montoRentenidoSoles = bmgToDecimal(round($montoRentenido * $_POST['RR_iptImporteCambio'], 2));
				$importeRetencionSoles = bmgToDecimal(round($importeRetencion * $_POST['RR_iptImporteCambio'], 2));
			}
			else
			{
				$montoRentenidoSoles = $montoRentenido;
				$importeRetencionSoles = $importeRetencion;
			}
			
			$rsFctRetencion = $tblFctRetencion->getRow(['cre_id' => $_POST['RR_iptIdRetencion']]);

			if($rsFctRetencion !== FALSE)
			{
				global $scs;

				$fechaRegistro = new DateTime();
				$itemFechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RR_iptFechaEmisionDocumentoRelacionado']);
				$itemFechaPago = DateTime::createFromFormat('d/m/Y', $_POST['RR_iptFechaPagoDocumentoRelacionado']);

				$datosRetencionDetalle = ['crd_cre_id' => $rsFctRetencion['cre_id'],
																	'crd_emp_id' => $rsFctRetencion['cre_emp_id'],
																	'crd_loc_id' => $rsFctRetencion['cre_loc_id'],
																	'crd_tdd_id' => $_POST['RR_iptTipoDocumentoRelacionado'],
																	'crd_serie' => $_POST['RR_iptSerieDocumentoRelacionado'],
																	'crd_codigo' => $_POST['RR_iptNumeroDocumentoRelacionado'],
																	'crd_fecha_emision' => $itemFechaEmision->format('Y-m-d'),
																	'crd_importe_total' => bmgToDecimal(round($_POST['RR_iptImporteTotalDocumentoRelacionado'], 2), 2),
																	'crd_tim_id' => $rsFctRetencion['cre_tim_id_cambio'],
																	'crd_fecha_pago' => $itemFechaPago->format('Y-m-d'),
																	'crd_numero_pago' => $_POST['RR_iptNroPagoRelacionado'],
																	'crd_importe_pago' => bmgToDecimal(round($_POST['RR_iptImportePagoDocumentoRelacionado'], 2), 2),
																	'crd_tim_id_pago' => $rsFctRetencion['cre_tim_id_cambio'],
																	'crd_fecha_retencion' => $itemFechaPago->format('Y-m-d'),
																	'crd_importe_soles' => $montoRentenidoSoles,
																	'crd_importe_total_soles' => $importeRetencionSoles,
																	'crd_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																	'crd_hora_registro' => $fechaRegistro->format('H:i:s'),
																	'crd_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']];
				
				$idRetencionDetalle = $tblFctRetencionDetalle->insert($datosRetencionDetalle);

				if($idRetencionDetalle !== FALSE)
				{
					/*Registrar suceso*/
					$scs->registrarSuceso(PROC_FCT_RETENCION_ITEM, $idRetencionDetalle, PROC_FCT_RETENCION_ITEM_AGREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosRetencionDetalle);
				}

				$rsFctRetencionDetalles = $tblFctRetencionDetalle->getAll(['crd_cre_id' => $_POST['RR_iptIdRetencion'], 'crd_eliminado' => 0]);

				$montoTotalRetenido = 0;
				$importeTotalRetencion = 0;

				if(count($rsFctRetencionDetalles) > 0)
				{
					foreach($rsFctRetencionDetalles as $itemDetalle)
					{
						$montoTotalRetenido = $montoTotalRetenido + $itemDetalle['crd_importe_soles'];
						$importeTotalRetencion = $importeTotalRetencion + $itemDetalle['crd_importe_total_soles'];
					}

					$datosRetencion = ['cre_importe_total_retenido' => bmgToDecimal($montoTotalRetenido),
													   'cre_importe_total_pagado' => bmgToDecimal($importeTotalRetencion)];

					$tblFctRetencion->update($datosRetencion, ['conditions' => 'cre_id = ?', 'bind' => [$_POST['RR_iptIdRetencion']]]);
				}

				$response = ['status' => 2, 'data' => $data];
				echo json_encode($response);
				exit();
			}

			

			

			$response = array('status' => 2);

			echo json_encode($response);

			exit();
		}

		public function editarItem()
		{
			echo Retenciones_Fe_Wgt_RetencionEditarItem::render();
		}

		public function actualizarItem()
		{
			header('Content-Type: application/json');

			if($_POST['RR_iptTipoDocumentoRelacionadoEdit'] == '')
			{
				$error['RR_iptTipoDocumentoRelacionadoEdit'] = 'RR_iptTipoDocumentoRelacionadoEdit';
			}
			
			if($_POST['RR_iptSerieDocumentoRelacionadoEdit'] == '')
			{
				$error['RR_iptSerieDocumentoRelacionadoEdit'] = 'RR_iptSerieDocumentoRelacionadoEdit';
			}
			else
			{
				if(strlen($_POST['RR_iptSerieDocumentoRelacionadoEdit']) != 4)
				{
					$error['RR_iptSerieDocumentoRelacionadoEdit'] = 'Se espera 4 caracteres';
				}
			}

			if($_POST['RR_iptNumeroDocumentoRelacionadoEdit'] == '')
			{
				$error['RR_iptNumeroDocumentoRelacionadoEdit'] = 'RR_iptNumeroDocumentoRelacionadoEdit';
			}

			if($_POST['RR_iptFechaEmisionDocumentoRelacionadoEdit'] == '')
			{
				$error['RR_iptFechaEmisionDocumentoRelacionadoEdit'] = 'RR_iptFechaEmisionDocumentoRelacionadoEdit';
			}

			if($_POST['RR_iptImporteTotalDocumentoRelacionadoEdit'] == '')
			{
				$error['RR_iptImporteTotalDocumentoRelacionadoEdit'] = 'RR_iptImporteTotalDocumentoRelacionadoEdit';
			}

			if($_POST['RR_iptFechaPagoDocumentoRelacionadoEdit'] == '')
			{
				$error['RR_iptFechaPagoDocumentoRelacionadoEdit'] = 'RR_iptFechaPagoDocumentoRelacionadoEdit';
			}

			if($_POST['RR_iptNroPagoRelacionadoEdit'] == '')
			{
				$error['RR_iptNroPagoRelacionadoEdit'] = 'RR_iptNroPagoRelacionadoEdit';
			}

			if($_POST['RR_iptImportePagoDocumentoRelacionadoEdit'] == '')
			{
				$error['RR_iptImportePagoDocumentoRelacionadoEdit'] = 'RR_iptImportePagoDocumentoRelacionadoEdit';
			}
			else
			{
				if($_POST['RR_iptImportePagoDocumentoRelacionadoEdit'] > $_POST['RR_iptImporteTotalDocumentoRelacionadoEdit'])
				{
					$error['RR_iptImportePagoDocumentoRelacionadoEdit'] = 'RR_iptImportePagoDocumentoRelacionadoEdit';
				}
			}

			if($_POST['RR_iptTipoMonedaEdit'] != '1') //cuando es diferente de la moneda nacional
			{
				if($_POST['RR_iptImporteCambioEdit'] == '')
				{
					$error['RR_iptImporteCambioEdit'] = 'RR_iptImporteCambioEdit';
				}
			}

			if(count($error) > 0)
			{					
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$tlbRegistry = new Fw_Ds_Registry();
			$tblFctRetencion = new Retenciones_Ds_FctComprobanteRetencion();
			$tblFctRetencionDetalle = new Retenciones_Ds_FctComprobanteRetencionDetalle();

			$tasaRetencion = $tlbRegistry->getRegistry('TASA_RETENCION');

      if($tasaRetencion === FALSE)
      {
      	$tasaRetencion = 3;
      }

      $montoRentenido = bmgToDecimal(($_POST['RR_iptImportePagoDocumentoRelacionadoEdit'] * ($tasaRetencion/100)),2);
			$importeRetencion = $_POST['RR_iptImportePagoDocumentoRelacionadoEdit'] - $montoRentenido;

			if($_POST['RR_iptTipoMonedaEdit'] != '1') // cuando es diferente a la moneda nacional
			{
				$montoRentenidoSoles = $montoRentenido * $_POST['RR_iptImporteCambioEdit'];
				$importeRetencionSoles = $importeRetencion * $_POST['RR_iptImporteCambioEdit'];
			}
			else
			{
				$montoRentenidoSoles = $montoRentenido;
				$importeRetencionSoles = $importeRetencion;
			}

			$itemFechaEmision = DateTime::createFromFormat('d/m/Y', $_POST['RR_iptFechaEmisionDocumentoRelacionadoEdit']);
			$itemFechaPago = DateTime::createFromFormat('d/m/Y', $_POST['RR_iptFechaPagoDocumentoRelacionadoEdit']);

			$datosRetencionDetalle = ['crd_tdd_id' => $_POST['RR_iptTipoDocumentoRelacionadoEdit'],
																'crd_serie' => $_POST['RR_iptSerieDocumentoRelacionadoEdit'],
																'crd_codigo' => $_POST['RR_iptNumeroDocumentoRelacionadoEdit'],
																'crd_fecha_emision' => $itemFechaEmision->format('Y-m-d'),
																'crd_importe_total' => $_POST['RR_iptImporteTotalDocumentoRelacionadoEdit'],
																'crd_tim_id' => $_POST['RR_iptTipoMonedaEdit'],
																'crd_fecha_pago' => $itemFechaPago->format('Y-m-d'),
																'crd_numero_pago' => $_POST['RR_iptNroPagoRelacionadoEdit'],
																'crd_importe_pago' => $_POST['RR_iptImportePagoDocumentoRelacionadoEdit'],
																'crd_tim_id_pago' => $_POST['RR_iptTipoMonedaEdit'],
																'crd_fecha_retencion' => $itemFechaPago->format('Y-m-d'),
																'crd_importe_soles' => $montoRentenidoSoles,
																'crd_importe_total_soles' => $importeRetencionSoles
																];

			$tblFctRetencionDetalle->update($datosRetencionDetalle, ['conditions' => 'crd_id = ?', 'bind' => [$_POST['RR_iptIdItemEdit']]]);

			global $scs;

			/*Registrar suceso*/
			$scs->registrarSuceso(PROC_FCT_RETENCION_ITEM, $_POST['RR_iptIdItemEdit'], PROC_FCT_RETENCION_ITEM_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosRetencionDetalle);

			$rsFctRetencionDetalles = $tblFctRetencionDetalle->getAll(['crd_cre_id' => $_POST['RR_iptIdRetencion'], 'crd_eliminado' => 0]);

			$montoTotalRetenido = 0;
			$importeTotalRetencion = 0;

			if(count($rsFctRetencionDetalles) > 0)
			{
				foreach($rsFctRetencionDetalles as $itemDetalle)
				{
					$montoTotalRetenido = $montoTotalRetenido + $itemDetalle['crd_importe_soles'];
					$importeTotalRetencion = $importeTotalRetencion + $itemDetalle['crd_importe_total_soles'];
				}

				$datosRetencion = ['cre_importe_total_retenido' => bmgToDecimal($montoTotalRetenido),
												   'cre_importe_total_pagado' => bmgToDecimal($importeTotalRetencion)];

				$tblFctRetencion->update($datosRetencion, ['conditions' => 'cre_id = ?', 'bind' => [$_POST['RR_iptIdRetencion']]]);
			}

			$response = ['status' => 2, 'data' => $data];
			echo json_encode($response);
			exit();
		}

		public function eliminarItem()
		{
			if($_POST['idRetencionItem'] != '')
			{
				$tblFctRetencion = new Retenciones_Ds_FctComprobanteRetencion();
				$tblFctRetencionDetalle = new Retenciones_Ds_FctComprobanteRetencionDetalle();

				$rsFctRetencionDetalle = $tblFctRetencionDetalle->getRow(['crd_id' => $_POST['idRetencionItem']]);

				if($rsFctRetencionDetalle !== FALSE)
				{
					$tblFctRetencionDetalle->update(['crd_eliminado' => 1], ['conditions' => 'crd_id = ?', 'bind' => [$_POST['idRetencionItem']]]);

					$rsFctRetencionDetalles = $tblFctRetencionDetalle->getAll(['crd_cre_id' => $rsFctRetencionDetalle['crd_cre_id'], 'crd_eliminado' => 0]);

					$montoTotalRetenido = 0;
					$importeTotalRetencion = 0;

					if(count($rsFctRetencionDetalles) > 0)
					{
						foreach($rsFctRetencionDetalles as $itemDetalle)
						{
							$montoTotalRetenido = $montoTotalRetenido + $itemDetalle['crd_importe_soles'];
							$importeTotalRetencion = $importeTotalRetencion + $itemDetalle['crd_importe_total_soles'];
						}

						$datosRetencion = ['cre_importe_total_retenido' => bmgToDecimal($montoTotalRetenido),
												   		 'cre_importe_total_pagado' => bmgToDecimal($importeTotalRetencion)];

						$tblFctRetencion->update($datosRetencion, ['conditions' => 'cre_id = ?', 'bind' => [$rsFctRetencionDetalle['crd_cre_id']]]);	
					}

					//registro sucesos
					global $scs;
					/*registrar suceso*/ //ojo con los datos de empresa y almacen
					$scs->registrarSuceso(PROC_FCT_RETENCION_ITEM, $_POST['idRetencionItem'], PROC_FCT_RETENCION_ITEM_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
				}
			}
		}
	}