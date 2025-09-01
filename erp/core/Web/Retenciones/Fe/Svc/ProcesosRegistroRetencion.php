<?php
	
	class Retenciones_Fe_Svc_ProcesosRegistroRetencion
	{
		public function guardarRetencion()
		{
			header('Content-Type: application/json');

			if(count($_SESSION['_prepareRetencion']['detalle']) <= 0)
			{
				$error = "No estan definido los items de la retención";
			}

			if(count($_SESSION['_prepareRetencion']['cabecera']) <= 0)
			{
				$error = 'No estan definidos los datos de la retención.';
			}

			if($error != '')
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$tblFctComprobanteRetencion = new Retenciones_Ds_FctComprobanteRetencion();
			$tblFctComprobanteRetencionDetalle = new Retenciones_Ds_FctComprobanteRetencionDetalle();

			$tlbRegistry = new Fw_Ds_Registry();

			$tasaRetencion = $tlbRegistry->getRegistry('TASA_RETENCION');

      if($tasaRetencion === FALSE)
      {
      	$tasaRetencion = 3;
      }

			$cabecera = $_SESSION['_prepareRetencion']['cabecera'];
			$detalle = $_SESSION['_prepareRetencion']['detalle'];

			$proveedor = explode(' - ', $cabecera['proveedor']);

			$fechaRegistro = new DateTime();
			$fechaEmision = DateTime::createFromFormat('d/m/Y', $cabecera['fecha_emision']);

			$montoTotalRetenido = 0;
			$importeTotalRetencion = 0;

			foreach($detalle as $item)
			{
				$montoTotalRetenido = $montoTotalRetenido + $item['item_monto_retenido_soles'];
				$importeTotalRetencion = $importeTotalRetencion + $item['item_importe_retencion_soles'];
			}

			$datosRetencion = ['cre_emp_id' => $cabecera['id_empresa'],
												 'cre_loc_id' => $cabecera['id_localidad'],
												 'cre_serie' => $cabecera['serie'],
												 'cre_codigo' => $cabecera['numero'],
												 'cre_serie_codigo' => $cabecera['serie'].'-'.$cabecera['numero'],
												 'cre_fecha_emision' => $fechaEmision->format('Y-m-d'),
												 'cre_cli_id' => $cabecera['id_proveedor'],
												 'cre_cli_nro_documento' => $proveedor[0],
												 'cre_cli_nombre' => $proveedor[1],
												 'cre_tasa_retencion' => bmgToDecimal($tasaRetencion),
												 'cre_importe_total_retenido' => bmgToDecimal(round($montoTotalRetenido, 2)),
												 'cre_importe_total_pagado' => bmgToDecimal(round($importeTotalRetencion, 2)),
												 'cre_tim_id_cambio' => $cabecera['tipo_moneda'],
												 'cre_monto_cambio' => $cabecera['importe_cambio'],
												 'cre_fecha_cambio' => $fechaEmision->format('Y-m-d'),
												 'cre_fecha_registro' => $fechaRegistro->format('Y-m-d'),
												 'cre_hora_registro' => $fechaRegistro->format('H:i:s'),
												 'cre_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']
												 ];
			
			$idComprobanteRetencion = $tblFctComprobanteRetencion->insert($datosRetencion);

			global $scs;

			if($idComprobanteRetencion !== FALSE)
			{
				/*Registrar suceso*/ //
				$scs->registrarSuceso(PROC_FCT_RETENCION, $idComprobanteRetencion, PROC_FCT_RETENCION_CREADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosRetencion);

				foreach($detalle as $item)
				{
					$itemFechaEmision = DateTime::createFromFormat('d/m/Y', $item['item_fecha_emision']);
					$itemFechaPago = DateTime::createFromFormat('d/m/Y', $item['item_fecha_pago']);

					$datosRetencionDetalle = ['crd_cre_id' => $idComprobanteRetencion,
																		'crd_emp_id' => $cabecera['id_empresa'],
																		'crd_loc_id' => $cabecera['id_localidad'],
																		'crd_tdd_id' => $item['item_documento_tipo'],
																		'crd_serie' => $item['item_documento_serie'],
																		'crd_codigo' => $item['item_documento_numero'],
																		'crd_fecha_emision' => $itemFechaEmision->format('Y-m-d'),
																		'crd_importe_total' => $item['item_importe_total'],
																		'crd_tim_id' => $cabecera['tipo_moneda'],
																		'crd_fecha_pago' => $itemFechaPago->format('Y-m-d'),
																		'crd_numero_pago' => $item['item_nro_pago'],
																		'crd_importe_pago' => $item['item_importe_pago'],
																		'crd_tim_id_pago' => $cabecera['tipo_moneda'],
																		'crd_fecha_retencion' => $itemFechaPago->format('Y-m-d'),
																		'crd_importe_soles' => $item['item_monto_retenido_soles'],
																		'crd_importe_total_soles' => $item['item_importe_retencion_soles'],
																		'crd_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																		'crd_hora_registro' => $fechaRegistro->format('H:i:s'),
																		'crd_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']];

					$idRetencionDetalle = $tblFctComprobanteRetencionDetalle->insert($datosRetencionDetalle);

					if($idRetencionDetalle !== FALSE)
					{
						/*Registrar suceso*/
						$scs->registrarSuceso(PROC_FCT_RETENCION_ITEM, $idRetencionDetalle, PROC_FCT_RETENCION_ITEM_AGREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosRetencionDetalle);
					}
				}
			}

			unset($_SESSION['_prepareRetencion']);

			$response = ['status' => 2, 'data' => $data];
			echo json_encode($response);
			exit();

		}

		public function guardarVistaRetencion()
		{
			header('Content-Type: application/json');

			if($_POST['RR_iptEmpresa'] == '0')
			{
				$error['RR_iptEmpresa'] = 'RR_iptEmpresa';
			}
			if($_POST['RR_iptLocalidad'] == '0')
			{
				$error['RR_iptLocalidad'] = 'RR_iptLocalidad';
			}
			if($_POST['RR_iptIdProveedor'] == '')
			{
				$error['RR_iptProveedor'] = 'RR_iptProveedor';
			}
			if($_POST['RR_iptSerie'] == '')
			{
				$error['RR_iptSerie'] = 'RR_iptSerie';
			}
			else
			{
				if(strlen($_POST['RR_iptSerie']) != 4)
				{
					$error['RR_iptSerie'] = 'Se espera 4 caracteres';
				}
			}
			if($_POST['RR_iptNumero'] == '')
			{
				$error['RR_iptNumero'] = 'RR_iptNumero';
			}
			if($_POST['RR_iptFechaEmision'] == '')
			{
				$error['RR_iptFechaEmision'] = 'RR_iptFechaEmision';
			}
			if($_POST['RR_iptTipoMoneda'] != '1')
			{
				if($_POST['RR_iptImporteCambio'] == '')
				{
					$error['RR_iptImporteCambio'] = 'RR_iptImporteCambio';
				}
			}
			if(count($_SESSION['_prepareRetencion']['detalle']) == 0)
			{
				$error['RR_iptSerieDocumentoRelacionado'] = 'RR_iptSerieDocumentoRelacionado';
			}

			if(count($error) > 0)
			{					
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$_SESSION['_prepareRetencion']['cabecera'] = ['id_empresa' => $_POST['RR_iptEmpresa'],
																										'id_localidad' => $_POST['RR_iptLocalidad'],
																										'id_proveedor' => $_POST['RR_iptIdProveedor'],
																										'proveedor' => $_POST['RR_iptProveedor'],
																										'serie' => $_POST['RR_iptSerie'],
																										'numero' => $_POST['RR_iptNumero'],
																										'fecha_emision' => $_POST['RR_iptFechaEmision'],
																										'tipo_moneda' => $_POST['RR_iptTipoMoneda'],
																										'importe_cambio' => $_POST['RR_iptImporteCambio']];
				
			$response = ['status' => 2];
			echo json_encode($response);
			exit();

		}

		public function agregarItemRetencion()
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

			$tasaRetencion = $tlbRegistry->getRegistry('TASA_RETENCION');

      if($tasaRetencion === FALSE)
      {
      	$tasaRetencion = 3;
      }

			$montoRentenido = bmgToDecimal(round(($_POST['RR_iptImportePagoDocumentoRelacionado'] * ($tasaRetencion/100)), 2),2);
			$importeRetencion = bmgToDecimal(round($_POST['RR_iptImportePagoDocumentoRelacionado'] - $montoRentenido, 2), 2);

			if($_POST['RR_iptTipoMoneda'] != '1') // cuando es diferente a la moneda nacional
			{
				$montoRentenidoSoles = bmgToDecimal(round($montoRentenido * $_POST['RR_iptImporteCambio'], 2), 2);
				$importeRetencionSoles = bmgToDecimal(round($importeRetencion * $_POST['RR_iptImporteCambio'], 2), 2);
			}
			else
			{
				$montoRentenidoSoles = $montoRentenido;
				$importeRetencionSoles = $importeRetencion;
			}

			$_SESSION['_prepareRetencion']['detalle'][] = ['item_documento_tipo' => $_POST['RR_iptTipoDocumentoRelacionado'],
																										 'item_documento_serie' => $_POST['RR_iptSerieDocumentoRelacionado'],
																										 'item_documento_numero' => $_POST['RR_iptNumeroDocumentoRelacionado'],
																										 'item_fecha_emision' => $_POST['RR_iptFechaEmisionDocumentoRelacionado'],
																										 'item_importe_total' => bmgToDecimal(round($_POST['RR_iptImporteTotalDocumentoRelacionado'], 2), 2),
																										 'item_monto_retenido' => $montoRentenido,
																										 'item_importe_retencion' => $importeRetencion,
																										 'item_monto_retenido_soles' => $montoRentenidoSoles,
																										 'item_importe_retencion_soles' => $importeRetencionSoles,
																										 'item_fecha_pago' => $_POST['RR_iptFechaPagoDocumentoRelacionado'],
																										 'item_nro_pago' => $_POST['RR_iptNroPagoRelacionado'],
																										 'item_importe_pago' => bmgToDecimal(round($_POST['RR_iptImportePagoDocumentoRelacionado'], 2), 2)];
		
			$response = array('status' => 2);

			echo json_encode($response);

			exit();
		}

		public function listadoItems()
		{
			$callback = $_GET['callback'];

      if($_POST['params'] != '')
      {
        $params = json_decode($_POST['params']);
        //var_dump($params);
      }

      $tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
      $rsFctTipoDocumento = $tblFctTipoDocumento->getAll();

			$items = $_SESSION['_prepareRetencion']['detalle'];

			if(count($items) > 0)
			{
				foreach($items as $key => $item)
				{
					$tool = '<a data-iditem="'.$key.'" class="mdl-button mdl-js-button mdl-button--icon RR_btnEliminarItem">
            				<i class="material-icons">cancel</i>
          				</a>';

          $items[$key]['tool'] = $tool;
          
          foreach ($rsFctTipoDocumento as $itemDocumento)
          {
          	if($item['item_documento_tipo'] == $itemDocumento['tdd_codigo'])
          	{
          		$items[$key]['item_documento_tipo_format'] = $itemDocumento['tdd_nombre'];
          	}          	
          }
				}
			}
			else
			{
				$items = [];
			}

			$response = ['data' => $items, 'count' => count($items)];

			echo $callback . '(' . json_encode($response) . ')';
		}

		public function eliminarItem()
		{
			if($_POST['idRetencion'] != '')
			{
				$detalle = $_SESSION['_prepareRetencion']['detalle'];

				unset($detalle[$_POST['idRetencion']]);

				foreach($detalle as $item)
				{
					$nuevoDetalle[] = $item;
				}

				$_SESSION['_prepareRetencion']['detalle'] = $nuevoDetalle;
			}
		}

		public function calculosTotales()
		{
			header('Content-Type: application/json');

			$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

			$rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $_POST['RR_iptTipoMoneda']]);
			//var_dump($rsFctTipoMoneda);
			if(count($_SESSION['_prepareRetencion']['detalle']) > 0)
			{
				$tipoCambio = 0;

				if($_POST['RR_iptTipoMoneda'] != '1') //cuando es diferente de la moneda nacional
				{
					if($_POST['RR_iptImporteCambio'] != '')
					{
						$tipoCambio = $_POST['RR_iptImporteCambio'];
					}
				}

				foreach ($_SESSION['_prepareRetencion']['detalle'] as $key => $value)
				{
					$total+= $value['item_monto_retenido'];
				}

				$total_cambio = $total * $tipoCambio;

				$aryTotalOperaciones = explode('.', bmgToDecimal($total, 2));

				$totalLetras = new NumberFormatter("es", NumberFormatter::SPELLOUT);
			
				$total_retencion_letras = 'SON: ' . strtoupper($totalLetras->format($aryTotalOperaciones[0])) . ' CON ' . $aryTotalOperaciones[1] . '/100 ' . $rsFctTipoMoneda['tim_terminacion'];
				
			}
			else
			{
				$total = '0.00';
				$total_cambio = '0.00';
				$total_retencion_letras = 'SON: CERO CON 00/100 ' . $rsFctTipoMoneda['tim_terminacion'];
			}

			$datos = ['total_retencion' => bmgToDecimal($total, 2),
								'total_retencion_cambio' => bmgToDecimal($total_cambio, 2),
								'total_letras' =>  $total_retencion_letras];

			$response = array('status' => 2, 'data' => $datos);

			echo json_encode($response);

			exit();
		}
	}