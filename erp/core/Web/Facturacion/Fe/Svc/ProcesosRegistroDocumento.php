<?php

	class Facturacion_Fe_Svc_ProcesosRegistroDocumento
	{
		public function guardarTipoDocumento()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptTipoDocumento'] == '0')
			{
				$error['RD_iptTipoDocumento'] = 'Seleccione el tipo de documento';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$type = 2;

			if($_POST['RD_iptTipoDocumento'] == $_SESSION['_prepareDocumento']['tipo_documento'])
			{
				$type = 1;
			}
			else
			{
				$_SESSION['_prepareDocumento']['tipo_documento'] = $_POST['RD_iptTipoDocumento'];
			}

			$response = ['status' => 2, 'type' => $type];
			echo json_encode($response);
			exit();
		}

		public function asignarMonedaTipoCambio()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptMoneda'] != '')
			{
				$_SESSION['_prepareDocumento']['cabecera']['moneda'] = $_POST['RD_iptMoneda'];
				$_SESSION['_prepareDocumento']['cabecera']['tipo_cambio'] = $_POST['RD_iptTipoCambio'];
			}

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function guardarDatosCliente()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptEmpresaPersona'] == '')
			{
				$error['RD_iptEmpresaPersona'] = 'Ingrese el cliente';
			}

			if($_POST['RD_iptTipoDocumentoIdentidad'] == '0')
			{
				$error['RD_iptTipoDocumentoIdentidad'] = 'Seleccione el tipo de documento';
			}
			else
			{
				if($_POST['RD_iptTipoDocumentoIdentidad'] != '1')
				{
					if($_POST['RD_iptNroDocumentoIdentidad'] == '')
					{
						$error['RD_iptNroDocumentoIdentidad'] = 'Ingrese el número de documento';
					}
					elseif($_POST['RD_iptTipoDocumentoIdentidad'] == '2')// cuando es documento de identidad
					{
						if(!preg_match("/^[0-9]{8}$/", $_POST['RD_iptNroDocumentoIdentidad']))
						{
							$error['RD_iptNroDocumentoIdentidad'] = 'Ingrese los 8 dígitos necesarios';
						}
					}
					elseif($_POST['RD_iptTipoDocumentoIdentidad'] == '4')// cuando es RUC
					{
						if(!preg_match("/^[0-9]{11}$/", $_POST['RD_iptNroDocumentoIdentidad']))
						{
							$error['RD_iptNroDocumentoIdentidad'] = 'Ingrese los 11 dígitos necesarios';
						}
					}
				}
			}

			/*if($_POST['RD_iptEmail'] == '')
			{
				$error['RD_iptEmail'] = 'Ingrese el E-mail';
			}*/

			if($_POST['RD_iptDireccion'] == '')
			{
				$error['RD_iptDireccion'] = 'Ingrese la Dirección';
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			if(isset($_POST['RD_iptGuardarDatos']) && $_POST['RD_iptGuardarDatos'] == 1)
			{
				$type = 1;
				//guardar en la db;
				$tblCliente = new Main_Ds_Cliente();

				if($_POST['RD_iptIdRsCliente'] != '')
				{
					$datosDocumento = ['cli_tdi_id' => $_POST['RD_iptTipoDocumentoIdentidad'],
														 'cli_direccion' => $_POST['RD_iptDireccion'],
														 'cli_email' => $_POST['RD_iptEmail']
														];

					$tblCliente->update($datosDocumento, ['conditions' => 'cli_id = ?', 'bind' => [$_POST['RD_iptIdRsCliente']]]);

					$idCliente = $_POST['RD_iptIdRsCliente'];
				}
				else
				{
					$fechaRegistro = new DateTime();

					$datosDocumento = ['cli_emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
														 'cli_razon_social' => trim($_POST['RD_iptEmpresaPersona']),
														 'cli_tdi_id' => $_POST['RD_iptTipoDocumentoIdentidad'],
														 'cli_tdi_numero' => trim($_POST['RD_iptNroDocumentoIdentidad']),
														 'cli_direccion' => trim($_POST['RD_iptDireccion']),
														 'cli_email' => trim($_POST['RD_iptEmail']),
														 'cli_fecha_registro' => $fechaRegistro->format('Y-m-d'),
														 'cli_hora_registro' => $fechaRegistro->format('H:i:s')
														];

					$idCliente = $tblCliente->insert($datosDocumento);
				}

				$_SESSION['_prepareDocumento']['cliente'] = ['id' => $idCliente,
																										 'cliente' => $_POST['RD_iptEmpresaPersona'],
																										 'tipo_documento_identidad' => $_POST['RD_iptTipoDocumentoIdentidad'],
																										 'nro_documento_identidad' => $_POST['RD_iptNroDocumentoIdentidad'],
																										 'email' => $_POST['RD_iptEmail'],
																										 'direccion' => $_POST['RD_iptDireccion'],
																										 'tipo' => 1
																										];

			}
			else
			{
				$type = 2;

				$_SESSION['_prepareDocumento']['cliente'] = ['id' => $_POST['RD_iptIdRsCliente'],
																										 'cliente' => $_POST['RD_iptEmpresaPersona'],
																										 'tipo_documento_identidad' => $_POST['RD_iptTipoDocumentoIdentidad'],
																										 'nro_documento_identidad' => $_POST['RD_iptNroDocumentoIdentidad'],
																										 'email' => $_POST['RD_iptEmail'],
																										 'direccion' => $_POST['RD_iptDireccion'],
																										 'tipo' => 2
																										];
			}

			$response = array('status' => 2, 'type' => $type, 'data' => ['cliente' => $_POST['RD_iptNroDocumentoIdentidad'] . ' - ' . $_POST['RD_iptEmpresaPersona']]);
			echo json_encode($response);
			exit();
		}

		public function agregarItemDocumento()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptItemProductoServicio'] == '')
			{
				$error['RD_iptItemProductoServicio'] = 'Ingrese el producto/servicio';
			}
			if($_POST['RD_iptItemTipoAfectacionIgv'] == '0')
			{
				$error['RD_iptItemTipoAfectacionIgv'] = 'Seleccione el tipo de afectación';
			}
			elseif($_POST['RD_iptItemTipoAfectacionIgv'] == '18')
			{
				if($_POST['RD_iptItemIdCodigoSunat'] == '')
				{
					$error['RD_iptItemCodigoSunat'] = 'Seleccione un código';
				}
			}
			if($_POST['RD_iptItemUnidadMedida'] == '')
			{
				$error['RD_iptItemUnidadMedida'] = 'Seleccione unidad de medida';
			}
			if($_POST['RD_iptItemCantidad'] == '')
			{
				$error['RD_iptItemCantidad'] = 'Ingrese la cantidad';
			}
			else
			{
				if(!is_numeric($_POST['RD_iptItemCantidad']) || (float)$_POST['RD_iptItemCantidad'] < 0)
				{
					$error['RD_iptItemCantidad'] = 'Ingrese la cantidad';
				}
			}
			if($_POST['RD_iptItemValorUnitario'] == '')
			{
				$error['RD_iptItemValorUnitario'] = 'Ingrese el valor unitario';
			}
			else
			{
				if(!is_numeric($_POST['RD_iptItemValorUnitario']) || (float)$_POST['RD_iptItemValorUnitario'] < 0)
				{
					$error['RD_iptItemValorUnitario'] = 'Ingrese la cantidad';
				}
			}
			if($_POST['RD_iptItemSubTotal'] == '')
			{
				$error['RD_iptItemSubTotal'] = 'Ingrese el sub total';
			}
			else
			{
				if(!is_numeric($_POST['RD_iptItemSubTotal']) || (float)$_POST['RD_iptItemSubTotal'] < 0)
				{
					$error['RD_iptItemSubTotal'] = 'Ingrese la cantidad';
				}
			}
			if($_POST['RD_iptItemTotal'] == '')
			{
				$error['RD_iptItemTotal'] = 'Ingrese el total';
			}
			else
			{
				if(!is_numeric($_POST['RD_iptItemTotal']) || (float)$_POST['RD_iptItemTotal'] < 0)
				{
					$error['RD_iptItemTotal'] = 'Ingrese la cantidad';
				}
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$_SESSION['_prepareDocumento']['cabecera']['moneda'] = $_POST['RD_iptMoneda'];
			$_SESSION['_prepareDocumento']['cabecera']['tipo_cambio'] = $_POST['RD_iptTipoCambio'];


			$_SESSION['_prepareDocumento']['detalle'][] = ['item_codigo' => $_POST['RD_iptItemCodigo'],
																										 'item_id_codigo_sunat' => $_POST['RD_iptItemIdCodigoSunat'],
																										 'item_producto_servicio' => $_POST['RD_iptItemProductoServicio'],
																										 'item_detalle_adicional' => $_POST['RD_iptItemDetalleAdicional'],
																										 'item_unidad_medida' => $_POST['RD_iptItemUnidadMedida'],
																										 'item_afectacion_igv' => $_POST['RD_iptItemTipoAfectacionIgv'],
																										 'item_cantidad' => $_POST['RD_iptItemCantidad'],
																										 'item_valor_unitario' => $_POST['RD_iptItemValorUnitario'],
																										 'item_sub_total' => $_POST['RD_iptItemSubTotal'],
																										 'item_igv' => $_POST['RD_iptItemIgv'],
																										 'item_total' => $_POST['RD_iptItemTotal']];

			$response = array('status' => 2);

			echo json_encode($response);

			exit();
		}

		public function agregarDsctoTotal()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptDescuento'] != '')
			{
				$valorDscto = $_POST['RD_iptDescuento'];
			}
			else
			{
				$valorDscto = 0;
			}

			$_SESSION['_prepareDocumento']['adicional']['porcentaje_dscto_total'] = $valorDscto;

			$response = ['status' => 2, 'data' => $data];
			echo json_encode($response);
			exit();
		}

		public function agregarOtrosCargos()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptOtrosCargos'] != '')
			{
				$otrosCargos = $_POST['RD_iptOtrosCargos'];
			}
			else
			{
				$otrosCargos = 0;
			}

			$_SESSION['_prepareDocumento']['adicional']['otros_cargos'] = bmgToDecimal($otrosCargos, 2);

			$response = ['status' => 2, 'data' => $data];
			echo json_encode($response);
			exit();
		}

		public function agregarDocumentoAnticipo()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptIdDocumentoAnticipo'] == '')
			{
				$error['RD_iptIdDocumentoAnticipo'] = 'Ingrese el número de documento';
			}

			if($_POST['RD_iptMontoDocumentoAnticipo'] == '')
			{
				$error['RD_iptMontoDocumentoAnticipo'] = 'Ingrese el monto anticipado';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$_SESSION['_prepareDocumento']['anticipos'][] = ['id_documento' => $_POST['RD_iptIdDocumentoAnticipo'],
																											 'serie' => $_POST['RD_iptSerieDocumentoAnticipo'],
																											 'moneda' => $_POST['RD_iptMonedaDocumentoAnticipo'],
																											 'monto' => $_POST['RD_iptMontoDocumentoAnticipo']];

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function quitarDocumentoAnticipo()
		{
			if($_POST['idDocumentoAnticipo'] != '')
			{
				foreach ($_SESSION['_prepareDocumento']['anticipos'] as $key => $value)
				{
					if($key == $_POST['idDocumentoAnticipo'])
					{
						unset($_SESSION['_prepareDocumento']['anticipos'][$key]);
					}
				}
			}

			$response = ['status' => 2, 'data' => $data];
			echo json_encode($response);
			exit();
		}

		public function agregarGuia()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptNroGuia'] == '')
			{
				$error['RD_iptNroGuia'] = 'Ingrese el número de guía';
			}

			if($_POST['RD_iptTipoGuia'] == '')
			{
				$error['RD_iptTipoGuia'] = 'Seleccione el tipo de guía';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$_SESSION['_prepareDocumento']['guias'][] = ['guia' => $_POST['RD_iptNroGuia'], 'tipo' => $_POST['RD_iptTipoGuia']];

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function quitarGuia()
		{
			if($_POST['idGuia'] != '')
			{
				foreach ($_SESSION['_prepareDocumento']['guias'] as $key => $value)
				{
					if($key == $_POST['idGuia'])
					{
						unset($_SESSION['_prepareDocumento']['guias'][$key]);
					}
				}
			}

			$response = ['status' => 2, 'data' => $data];
			echo json_encode($response);
			exit();
		}

		public function obtenerListadoAnticipos()
		{
			echo Facturacion_Fe_Wgt_DocumentoListadoAnticipos::render();
		}

		public function obtenerListadoGuias()
		{
			echo Facturacion_Fe_Wgt_DocumentoListadoGuias::render();
		}

		public function quitarItem()
		{
			if($_POST['idItem'] != '')
			{
				foreach ($_SESSION['_prepareDocumento']['detalle'] as $key => $value)
				{
					//if($key == ($_POST['idItem'] - 1))
					if($key == $_POST['idItem'])
					{
						unset($_SESSION['_prepareDocumento']['detalle'][$key]);
					}
				}
			}

			$response = ['status' => 2, 'data' => $data];
			echo json_encode($response);
			exit();
		}

		public function obtenerListadoItems()
		{
			echo Facturacion_Fe_Wgt_DocumentoListadoItems::render();
		}

		public function calculosItem()
		{
			header('Content-Type: application/json');

			$tlbRegistry = new Fw_Ds_Registry();

			$procentajeIGV = $tlbRegistry->getRegistry('PORCENTAJE_IGV');

      if($procentajeIGV === FALSE)
      {
      	$procentajeIGV = 18;
      }

			if($_POST['RD_iptItemTipoAfectacionIgv'] != '' && $_POST['RD_iptItemCantidad'] != '' && $_POST['RD_iptItemValorUnitario'] != '')
			{

				$tblFctTipoAfectacionIgv = new Facturacion_Ds_FctTipoAfectacionIgv();

				$rsFctTipoAfectacionIgv = $tblFctTipoAfectacionIgv->getRow(['tai_id' => $_POST['RD_iptItemTipoAfectacionIgv']]);

				if($rsFctTipoAfectacionIgv !== FALSE)
				{
					$subTotal = $_POST['RD_iptItemCantidad'] * $_POST['RD_iptItemValorUnitario'];

					if($rsFctTipoAfectacionIgv['tai_aplica'] == '1')
					{
						$valorIgv = $subTotal * ($procentajeIGV/100); //OJO con el IGV
					}
					elseif($rsFctTipoAfectacionIgv['tai_aplica'] == '2')
					{
						$valorIgv = 0;
					}

					$totalItem = $subTotal + $valorIgv;

					$status = 2;

					$data = ['item_sub_total' => ftnFormatDecimal($subTotal), 'item_igv' => bmgToDecimal($valorIgv, 2), 'item_total' => bmgToDecimal($totalItem, 2)];
				}
				else
				{
					$status = 1;
				}


			}
			else
			{
				$status = 1;
			}

			$response = array('status' => $status, 'data' => $data);
			echo json_encode($response);

			exit();
		}

		public function calculosTotales()
		{

			header('Content-Type: application/json');

			$tblFctTipoAfectacionIgv = new Facturacion_Ds_FctTipoAfectacionIgv();

			$listadoItems = $_SESSION['_prepareDocumento']['detalle'];

			$totalOperacionesGravadas = 0;
			$totalOperacionesInafectas = 0;
			$totalOperacionesExoneradas = 0;
			$totalOperacionesGratuitas = 0;
			$totalOperacionesIgv = 0;
			$totalOperacionesDsctoTotal = 0;
			$totalOperacionesDocumento = 0;
			$totalOperacionesAnticipos = 0;

			$dsctoOperacionesGravadas = 0;
			$dsctoOperacionesInafectas = 0;
			$dsctoOperacionesExoneradas = 0;
			$dsctoOperacionesGratuitas = 0;
			$dsctoOperacionesIgv = 0;


			if($listadoItems != '')
			{
				foreach($listadoItems as $item)
				{
					if($item['item_afectacion_igv'] != '')
					{
						$rsFctTipoAfectacionIgv = $tblFctTipoAfectacionIgv->getRow(['tai_id' => $item['item_afectacion_igv']]);

						if($rsFctTipoAfectacionIgv !== FALSE)
						{
							if($rsFctTipoAfectacionIgv['tai_grupo'] == 1) //Operaciones Gravadas
							{
								$totalOperacionesGravadas = $totalOperacionesGravadas + $item['item_sub_total'];
							}
							if($rsFctTipoAfectacionIgv['tai_grupo'] == 2) //Operaciones Inafectas
							{
								$totalOperacionesInafectas = $totalOperacionesInafectas + $item['item_sub_total'];
							}
							if($rsFctTipoAfectacionIgv['tai_grupo'] == 3) //Operaciones Exoneradas
							{
								$totalOperacionesExoneradas = $totalOperacionesExoneradas + $item['item_sub_total'];
							}
							if($rsFctTipoAfectacionIgv['tai_grupo'] == 4) //Operaciones Gratuitas
							{
								$totalOperacionesGratuitas = $totalOperacionesGratuitas + $item['item_sub_total'];
							}
						}
					}

					$totalOperacionesIgv = $totalOperacionesIgv + $item['item_igv'];
				}
			}

			if($_SESSION['_prepareDocumento']['adicional']['porcentaje_dscto_total'] > 0)
			{
				if($totalOperacionesGravadas > 0)
				{
					$dsctoOperacionesGravadas = ($_SESSION['_prepareDocumento']['adicional']['porcentaje_dscto_total'] * $totalOperacionesGravadas) / 100;
					$totalOperacionesGravadas = $totalOperacionesGravadas - $dsctoOperacionesGravadas;
				}

				if($totalOperacionesInafectas > 0)
				{
					$dsctoOperacionesInafectas = ($_SESSION['_prepareDocumento']['adicional']['porcentaje_dscto_total'] * $totalOperacionesInafectas) / 100;
					$totalOperacionesInafectas = $totalOperacionesInafectas - $dsctoOperacionesInafectas;
				}

				if($totalOperacionesExoneradas > 0)
				{
					$dsctoOperacionesExoneradas = ($_SESSION['_prepareDocumento']['adicional']['porcentaje_dscto_total'] * $totalOperacionesExoneradas) / 100;
					$totalOperacionesExoneradas = $totalOperacionesExoneradas - $dsctoOperacionesExoneradas;
				}

				$totalOperacionesDsctoTotal = $dsctoOperacionesGravadas + $dsctoOperacionesInafectas + $dsctoOperacionesExoneradas;

				if($totalOperacionesIgv > 0)
				{
					$dsctoOperacionesIgv = ($_SESSION['_prepareDocumento']['adicional']['porcentaje_dscto_total'] * $totalOperacionesIgv) / 100;
					$totalOperacionesIgv = $totalOperacionesIgv - $dsctoOperacionesIgv;
				}
			}

			if($_SESSION['_prepareDocumento']['adicional']['otros_cargos'] != '')
			{
				$otrosCargos = $_SESSION['_prepareDocumento']['adicional']['otros_cargos'];
			}
			else
			{
				$otrosCargos = 0;
			}

			if($_SESSION['_prepareDocumento']['anticipos'] != '')
			{
				foreach ($_SESSION['_prepareDocumento']['anticipos'] as $itemAnticipo)
				{
					$totalOperacionesAnticipos = $totalOperacionesAnticipos + $itemAnticipo['monto'];
				}
			}
			else
			{
				$totalOperacionesAnticipos = 0;
			}

			$totalOperacionesDocumento = ($totalOperacionesGravadas + $totalOperacionesInafectas + $totalOperacionesExoneradas + $totalOperacionesIgv + $otrosCargos) - $totalOperacionesAnticipos;

			$aryTotalOperaciones = explode('.', bmgToDecimal($totalOperacionesDocumento, 2));

			$numeroFormato = new NumberFormatter("es", NumberFormatter::SPELLOUT);

			if($_SESSION['_prepareDocumento']['cabecera']['moneda'] != '')
			{
				$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

				$rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $_SESSION['_prepareDocumento']['cabecera']['moneda']]);

				if($rsTipoMoneda !== FALSE)
				{
					$terminacionMoneda = $rsTipoMoneda['tim_terminacion'];
				}
				else
				{
					$terminacionMoneda = 'SOLES';
				}
			}
			else
			{
				$terminacionMoneda = 'SOLES';
			}

			$totalOperacionesLetras = $numeroFormato->format($aryTotalOperaciones[0]) . ' con ' . $aryTotalOperaciones[1] . '/100 ' . $terminacionMoneda;

			$data = ['operaciones_gravadas' => bmgToDecimal($totalOperacionesGravadas, 2),
							 'operaciones_inafectas' => bmgToDecimal($totalOperacionesInafectas, 2),
							 'operaciones_exoneradas' => bmgToDecimal($totalOperacionesExoneradas, 2),
							 'operaciones_gratuitas' => bmgToDecimal($totalOperacionesGratuitas, 2),
							 'operaciones_igv' => bmgToDecimal($totalOperacionesIgv, 2),
							 'operaciones_dscto_total' => bmgToDecimal($totalOperacionesDsctoTotal, 2),
							 'operaciones_anticipos' => bmgToDecimal($totalOperacionesAnticipos, 2),
							 'operaciones_total' => bmgToDecimal($totalOperacionesDocumento, 2),
							 'operaciones_total_letras' => mb_strtoupper($totalOperacionesLetras)];

			$_SESSION['_prepareDocumento']['totales'] = $data;

			$response = ['status' => 2, 'data' => $data];

			echo json_encode($response);

			exit();
		}

		public function guardarVistaDocumento()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptIdTipoDocumento'] == 1 || $_POST['RD_iptIdTipoDocumento'] == 2)
			{
				if($_POST['RD_iptIdCliente'] == '')
				{
					if($_SESSION['_prepareDocumento']['cliente'] == '')
					{
						$error['cliente'] = 'No esta definido los clientes';
					}
				}

				if($_POST['RD_iptTipoOperacion'] == '0')
				{
					$error['RD_iptTipoOperacion'] = 'Seleccione el tipo de operación';
				}

				if($_POST['RD_iptTipoOperacion'] == 24 || $_POST['RD_iptTipoOperacion'] == 25 || $_POST['RD_iptTipoOperacion'] == 26 || $_POST['RD_iptTipoOperacion'] == 27)
				{
					$hayDetraccion = 1;

					if($_POST['RD_iptCodigoBienesServiciosDetraccion'] == '0')
					{
						$error['RD_iptCodigoBienesServiciosDetraccion'] = 'Seleccione un dato';
					}

					if($_POST['RD_iptPorcentajeDetraccion'] == '')
					{
						$error['RD_iptPorcentajeDetraccion'] = 'Ingrese el porcentaje';
					}

					if($_POST['RD_iptMontoDetraccion'] == '')
					{
						$error['RD_iptMontoDetraccion'] = 'Ingrese el monto';
					}

					/*if($_POST['RD_iptValorReferencialDetraccion'] == '')
					{
						$error['RD_iptValorReferencialDetraccion'] = 'Ingrese el valor';
					}*/

					/*if($_POST['RD_iptNroCtaBancoNacion'] == '')
					{
						$error['RD_iptNroCtaBancoNacion'] = 'Ingrese la cuenta';
					}

					if($_POST['RD_iptFechaDescarga'] != '')
					{
						if(!validarFecha($_POST['RD_iptFechaDescarga'], 'd/m/Y'))
						{
							$error['RD_iptFechaDescarga'] = 'ingrese una fecha correcta';
						}
					}

					if($_POST['RD_iptFechaConsumo'] != '')
					{
						if(!validarFecha($_POST['RD_iptFechaConsumo'], 'd/m/Y'))
						{
							$error['RD_iptFechaConsumo'] = 'ingrese una fecha correcta';
						}
					}*/
				}
				else
				{
					$hayDetraccion = 0;
				}

				if($_POST['RD_iptFechaOrden'] != '')
				{
					if(!validarFecha($_POST['RD_iptFechaOrden'], 'd/m/Y'))
					{
						$error['RD_iptFechaOrden'] = 'Ingrese una fecha correcta';
					}
				}

				if($_POST['RD_iptFechaEmbarque'] != '')
				{
					if(!validarFecha($_POST['RD_iptFechaEmbarque'], 'd/m/Y'))
					{
						$error['RD_iptFechaEmbarque'] = 'Ingrese una fecha correcta';
					}
				}

			}
			elseif($_POST['RD_iptIdTipoDocumento'] == 3 || $_POST['RD_iptIdTipoDocumento'] == 4)
			{
				if($_POST['RD_iptDocumentoAfectado'] == '')
				{
					$error['documento'] = 'No esta definido el documento a afectar';
				}

				if($_POST['RD_iptIdTipoDocumento'] == 3)
				{
					if($_POST['RD_iptTipoNotaCredito'] == '0')
					{
						$error['RD_iptTipoNotaCredito'] = 'No esta definido la nota de crédito';
					}
				}
			}

			/*if($_SESSION['_prepareDocumento']['cabecera'] == '')
			{
				$error['cabecera'] = 'No esta definido datos necesarios de la factura';
			}*/

			if($_SESSION['_prepareDocumento']['detalle'] == '')
			{
				$error['detalle'] = 'No estan definidos items para el documento';
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			if($_POST['RD_iptIdCliente'] != '')
			{
				$_SESSION['_prepareDocumento']['cliente']['id'] = $_POST['RD_iptIdCliente'];
			}

			if($_POST['RD_iptDocumentoAfectado'] != '')
			{
				$_SESSION['_prepareDocumento']['documento_afectado'] = $_POST['RD_iptDocumentoAfectado'];

			}

			$_SESSION['_prepareDocumento']['tipo_documento'] = $_POST['RD_iptIdTipoDocumento'];

			$documentoCabecera  = ['nro_serie' => $_POST['RD_iptNroSerie'],
														 'clasificacion' => $_POST['RD_iptClasificacion'],
														 'plan_cuenta' => $_POST['RD_iptPlanCuenta'],
														 'moneda' => $_POST['RD_iptMoneda'],
														 'tipo_cambio' => $_POST['RD_iptTipoCambio'],
														 'comision' => $_POST['RD_iptComision'],
														 'tipo_operacion' => $_POST['RD_iptTipoOperacion'],
														 'detraccion' => $hayDetraccion,
														 'tipo_nota_credito' => $_POST['RD_iptTipoNotaCredito'],
														 'tipo_nota_debito' => $_POST['RD_iptTipoNotaDebito']
														];

    		$documentoCabecera['codigo_local'] = (string)$_POST['RD_iptCodigoLocal'];

			if($_POST['RD_iptPagoAnticipo'] == 1)
			{
				$documentoCabecera['pago_anticipado'] = 1;
			}
			if($_POST['RD_iptAnticipo'] == 1)
			{
				$documentoCabecera['deduccion_anticipo'] = 1;
			}

			$_SESSION['_prepareDocumento']['cabecera'] = $documentoCabecera;

			if($hayDetraccion == 1)
			{
				$tblFctCodigoBienServicio = new Facturacion_Ds_FctCodigoBienServicio();

				$rsFctCodigoBienServicio = $tblFctCodigoBienServicio->getRow(['cbs_id' => $_POST['RD_iptCodigoBienesServiciosDetraccion']]);

				/*$documentoDetraccion = ['id_bienes_servicios_detraccion' => $_POST['RD_iptCodigoBienesServiciosDetraccion'],
																'codigo_bienes_servicios_detraccion' => $rsFctCodigoBienServicio['cbs_codigo'],
																'procentaje_detraccion' => $_POST['RD_iptPorcentajeDetraccion'],
																'monto_detraccion' => $_POST['RD_iptMontoDetraccion'],
																'nro_cta_banco_nacion' => $_POST['RD_iptNroCtaBancoNacion'],
																'matricula_embarcacion' => $_POST['RD_iptMatriculaEmbarcacion'],
																'nombre_embarcacion' => $_POST['RD_iptNombreEmbarcacion'],
																'decripcion_especie_vendida' => $_POST['RD_iptDescripcionEspecieVendida'],
																'cantidad_especie' => $_POST['RD_iptCantidadEspecie'],
																'fecha_descarga' => $_POST['RD_iptFechaDescarga'],
																'lugar_descarga' => $_POST['RD_iptLugarDescargaEspecie'],
																'po_origen_ubigeo' => $_POST['RD_iptPuntoOrigenUbigeo'],
																'po_origen_direccion' => $_POST['RD_iptPuntoOrigenDireccion'],
																'po_destino_ubigeo' => $_POST['RD_iptPuntoDestinoUbigeo'],
																'po_destino_direccion' => $_POST['RD_iptPuntoDestinoDireccion'],
																'detalle_viaje' => $_POST['RD_iptDetalleViaje'],
																'vr_servicio_transporte' => $_POST['RD_iptValorReferencialServicioTransporte'],
																'vr_carga_efectiva' => $_POST['RD_iptValorReferencialCargaEfectiva'],
																'vr_carga_util_nominal' => $_POST['RD_iptValorReferencialCargaUtilNominal'],
																'configuracion_vehicular' => $_POST['RD_iptConfiguracionVehicular'],
																'carga_util_vehiculo' => $_POST['RD_iptCargaUtilVehiculo'],
																'carga_efectiva_vehiculo' => $_POST['RD_iptCargaEfectivaVehiculo']
															];*/

				if($_POST['RD_iptTipoOperacion'] == 24) //detracción principal
				{
					$documentoDetraccion = ['id_bienes_servicios_detraccion' => $_POST['RD_iptCodigoBienesServiciosDetraccion'],
																	'codigo_bienes_servicios_detraccion' => $rsFctCodigoBienServicio['cbs_codigo'],
																	'porcentaje_detraccion' => $_POST['RD_iptPorcentajeDetraccion'],
																	'monto_detraccion' => $_POST['RD_iptMontoDetraccion'],
																	'nro_cta_banco_nacion' => $_POST['RD_iptNroCtaBancoNacion']
																];
				}

				if($_POST['RD_iptTipoOperacion'] == 25) //detracción de productos hidrobiologicos
				{
					$documentoDetraccion = ['id_bienes_servicios_detraccion' => $_POST['RD_iptCodigoBienesServiciosDetraccion'],
																	'codigo_bienes_servicios_detraccion' => $rsFctCodigoBienServicio['cbs_codigo'],
																	'porcentaje_detraccion' => $_POST['RD_iptPorcentajeDetraccion'],
																	'monto_detraccion' => $_POST['RD_iptMontoDetraccion'],
																	'nro_cta_banco_nacion' => $_POST['RD_iptNroCtaBancoNacion'],
																	'matricula_embarcacion' => $_POST['RD_iptMatriculaEmbarcacion'],
																	'nombre_embarcacion' => $_POST['RD_iptNombreEmbarcacion'],
																	'decripcion_especie_vendida' => $_POST['RD_iptDescripcionEspecieVendida'],
																	'cantidad_especie' => $_POST['RD_iptCantidadEspecie'],
																	'fecha_descarga' => $_POST['RD_iptFechaDescarga'],
																	'lugar_descarga' => $_POST['RD_iptLugarDescargaEspecie']
																];
				}

				if($_POST['RD_iptTipoOperacion'] == 26 || $_POST['RD_iptTipoOperacion'] == 27) //detracción transporte de carga
				{
					$documentoDetraccion = ['id_bienes_servicios_detraccion' => $_POST['RD_iptCodigoBienesServiciosDetraccion'],
																	'codigo_bienes_servicios_detraccion' => $rsFctCodigoBienServicio['cbs_codigo'],
																	'porcentaje_detraccion' => $_POST['RD_iptPorcentajeDetraccion'],
																	'monto_detraccion' => $_POST['RD_iptMontoDetraccion'],
																	'nro_cta_banco_nacion' => $_POST['RD_iptNroCtaBancoNacion'],
																	'po_origen_ubigeo' => $_POST['RD_iptPuntoOrigenUbigeo'],
																	'po_origen_direccion' => $_POST['RD_iptPuntoOrigenDireccion'],
																	'po_destino_ubigeo' => $_POST['RD_iptPuntoDestinoUbigeo'],
																	'po_destino_direccion' => $_POST['RD_iptPuntoDestinoDireccion'],
																	'detalle_viaje' => $_POST['RD_iptDetalleViaje'],
																	'vr_servicio_transporte' => $_POST['RD_iptValorReferencialServicioTransporte'],
																	'vr_carga_efectiva' => $_POST['RD_iptValorReferencialCargaEfectiva'],
																	'vr_carga_util_nominal' => $_POST['RD_iptValorReferencialCargaUtilNominal'],
																	'configuracion_vehicular' => $_POST['RD_iptConfiguracionVehicular'],
																	'carga_util_vehiculo' => $_POST['RD_iptCargaUtilVehiculo'],
																	'carga_efectiva_vehiculo' => $_POST['RD_iptCargaEfectivaVehiculo'],
																	'carga_efectiva_referencial' => $_POST['RD_iptValorReferencialTm']
																];
				}

				$_SESSION['_prepareDocumento']['detraccion'] = $documentoDetraccion;

			}

			$documentoPie = ['nro_orden' => $_POST['RD_iptNroOrden'],
											 'orden_fecha' => $_POST['RD_iptFechaOrden'],
											 'nro_contenedor' => $_POST['RD_iptNroContenedor'],
											 'condicion_venta' => $_POST['RD_iptCondicionVenta'],
											 'fecha_embarque' => $_POST['RD_iptFechaEmbarque'],
											 'peso_neto' => $_POST['RD_iptPesoNeto'],
											 'peso_bruto' => $_POST['RD_iptPesoBruto'],
											 'empaque' => $_POST['RD_iptEmpaque'],
											 'vapor' => $_POST['RD_iptVapor'],
											 'total_letras' => $_POST['RD_iptTotalLetras'],
											 'observaciones' => $_POST['RD_iptObservaciones']];

			$_SESSION['_prepareDocumento']['pie'] = $documentoPie;

			$response = ['status' => 2];

			echo json_encode($response);

			exit();
		}

		public function guardarDocumento()
		{
			header('Content-Type: application/json');

			$tipoDocumento = $_SESSION['_prepareDocumento']['tipo_documento'];
			$idDocumentoAfectado = $_SESSION['_prepareDocumento']['documento_afectado'];
			$rsDocCliente = $_SESSION['_prepareDocumento']['cliente'];
			$rsDocCabecera = $_SESSION['_prepareDocumento']['cabecera'];
			$rsDetraccion = $_SESSION['_prepareDocumento']['detraccion'];
			$rsDocAdicional = $_SESSION['_prepareDocumento']['adicional'];
			$rsDocDetalle = $_SESSION['_prepareDocumento']['detalle'];
			$rsDocPie = $_SESSION['_prepareDocumento']['pie'];
			$rsDocTotales = $_SESSION['_prepareDocumento']['totales'];
			$rsDocGuias = $_SESSION['_prepareDocumento']['guias'];
			$rsDocAnticipos = $_SESSION['_prepareDocumento']['anticipos'];

			if($_SESSION['_prepareDocumento']['tipo_documento'] == '')
			{
				$error['documento'] = 'No esta definido el tipo de documento';
			}

			if($tipoDocumento == 1 || $tipoDocumento == 2)
			{
				if($rsDocCliente == '')
				{
					$error['cliente'] = 'No esta definido el cliente';
				}
			}
			elseif($tipoDocumento == 3 || $tipoDocumento == 4)
			{
				if($idDocumentoAfectado == '')
				{
					$error['documento'] = 'No esta definido el documento afectado';
				}
			}

			if($rsDocCabecera == '')
			{
				$error['cabecera'] = 'No esta definido los valores necesario de la factura';
			}
			if($rsDocDetalle == '')
			{
				$error['detalle'] = 'No esta definido los items para el documento';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$tblFctDocumento = new Facturacion_Ds_FctDocumento();
			$tblFctDocumentoSerie = new Facturacion_Ds_FctDocumentoSerie();

			if($idDocumentoAfectado != '')
			{
				$rsFctDocumentoAfectado = $tblFctDocumento->getRow(['doc_id' => $idDocumentoAfectado]);
			}

			if($tipoDocumento == 1 || $tipoDocumento == 2)
			{
				if($rsDocCliente['id'] != '')
				{
					$tblRuc = new Fw_Ds_Ruc();

					//$rsCliente = $tblCliente->getRow(['cli_id' => $rsDocCliente['id']]);
					$rsCliente = $tblRuc->getEmpresaRuc($rsDocCliente['id']);

					if($rsCliente !== FALSE)
					{
						if($rsDocCliente['cliente'] == '')
						{
							$rsDocCliente['cliente'] = $rsCliente['razon_social'];
						}

						if($rsDocCliente['tipo_documento_identidad'] == '')
						{
							$rsDocCliente['tipo_documento_identidad'] = 4;
						}

						if($rsDocCliente['nro_documento_identidad'] == '')
						{
							$rsDocCliente['nro_documento_identidad'] = $rsCliente['ruc'];
						}

						if($rsDocCliente['email'] == '')
						{
							$rsDocCliente['email'] = '';
						}

						if($rsDocCliente['direccion'] == '')
						{
							$rsDocCliente['direccion'] = $rsCliente['direccion'];
						}
					}
				}
			}
			elseif($tipoDocumento == 3 || $tipoDocumento == 4)
			{
				if($rsFctDocumentoAfectado !== FALSE)
				{
					$rsDocCliente['id'] = $rsFctDocumentoAfectado['doc_cli_id'];
					$rsDocCliente['cliente'] = $rsFctDocumentoAfectado['doc_cli_nombre'];
					$rsDocCliente['tipo_documento_identidad'] = $rsFctDocumentoAfectado['doc_cli_tdc_id'];
					$rsDocCliente['nro_documento_identidad'] = $rsFctDocumentoAfectado['doc_cli_nro_documento'];
					$rsDocCliente['email'] = $rsFctDocumentoAfectado['doc_cli_email'];
					$rsDocCliente['direccion'] = $rsFctDocumentoAfectado['doc_cli_direccion'];
					$rsDocCliente['codigo_local'] = $rsFctDocumentoAfectado['doc_codigo_local'];
				}
			}

			$fechaRegistro = new DateTime();

			$tblPeriodo = new Main_Ds_Periodo();

			$tblFctCodigoBienServicio = new Facturacion_Ds_FctCodigoBienServicio();

			$rsFctCodigoBienServicio = $tblFctCodigoBienServicio->getRow(['cbs_id' => $_POST['RD_iptCodigoBienesServiciosDetraccion']]);

			$rsPeriodo = $tblPeriodo->getPeriodoActual();

			$rsDocumentoSerie = $tblFctDocumentoSerie->getRow(['dos_id' => $rsDocCabecera['nro_serie']]);
			//$rsDocumentoSerie = $tblFctDocumentoSerie->getSerie($rsDocCabecera['nro_serie']);

			if($rsDocumentoSerie !== FALSE)
			{
				$idSerie = $rsDocumentoSerie['dos_id'];
				$nroSerie = $rsDocumentoSerie['dos_serie'];
			}
			else
			{
				$idSerie = 0;
				$nroSerie = '';
			}

			$tblLocalidad = new Main_Ds_Localidad();

			$idLocalidad = $tblLocalidad->getLocalidadPorIp($_SESSION[FE_USER_SESSION]['__ip_local']);

			$datosDocumento = ['doc_periodo' => $rsPeriodo['prd_periodo'],
												 'doc_tdd_id' => $_SESSION['_prepareDocumento']['tipo_documento'], //Tipo documento
												 'doc_dos_id' => $idSerie,
												 'doc_dos_serie' => $nroSerie,
												 'doc_emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
												 'doc_tim_id' => $rsDocCabecera['moneda'],
												 'doc_tipo_cambio' => $rsDocCabecera['tipo_cambio'] == '' ? 0 : $rsDocCabecera['tipo_cambio'],
												 'doc_cfs_id' => $rsDocCabecera['clasificacion'],
												 'doc_pcn_id' => $rsDocCabecera['plan_cuenta'] == '' ? NULL : $rsDocCabecera['plan_cuenta'],
												 'doc_cto_id' => $rsDocCabecera['tipo_operacion'],
                        						 'doc_codigo_local' => $rsDocCabecera['codigo_local'],
												 //'doc_cli_id' => $rsDocCliente['id'] == '' ? 0 : $rsDocCliente['id'],
												 'doc_cli_id' => 0,
												 'doc_cli_nombre' => trim($rsDocCliente['cliente']),
												 'doc_cli_tdc_id' => $rsDocCliente['tipo_documento_identidad'],
												 'doc_cli_nro_documento' => trim($rsDocCliente['nro_documento_identidad']),
												 'doc_cli_email' => trim($rsDocCliente['email']),
												 'doc_cli_direccion' => trim($rsDocCliente['direccion']),
												 'doc_orden_compra_nro' => $rsDocPie['nro_orden'],
												 'doc_nro_contenedor' => $rsDocPie['nro_contenedor'],
												 'doc_condicion_venta' => $rsDocPie['condicion_venta'],
												 'doc_empaque' => $rsDocPie['empaque'],
												 'doc_vapor' => $rsDocPie['vapor'],
												 'doc_total_letra' => $rsDocPie['total_letras'],
												 'doc_observacion' => $rsDocPie['observaciones'],
												 'doc_estado' => 0,
												 'doc_fecha_registro' => $fechaRegistro->format('Y-m-d'),
												 'doc_hora_registro' => $fechaRegistro->format('H:i:s'),
												 'doc_prs_id_creador' => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
												 'doc_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id'],
												 'doc_loc_id' => $idLocalidad, // es id IP
												 'doc_ip' => $_SESSION[FE_USER_SESSION]['__ip_local']
												];

			if($rsDocCabecera['comision'] == 1)
			{
				$datosDocumento['doc_comision'] = 1;
			}
			if($rsDocCabecera['detraccion'] == 1)
			{
				$datosDocumento['doc_detraccion'] = 1;

				if(count($rsDetraccion) > 0)
				{
					$tblFctCodigoBienServicio = new Facturacion_Ds_FctCodigoBienServicio();

					$rsFctCodigoBienServicio = $tblFctCodigoBienServicio->getRow(['cbs_id' => $rsDetraccion['codigo_bienes_servicios_detraccion']]);

					if($rsDetraccion['id_bienes_servicios_detraccion'] != '')
					{
						$datosDocumento['doc_detraccion_cbs_id'] = $rsDetraccion['id_bienes_servicios_detraccion'];
					}
					if($rsDetraccion['codigo_bienes_servicios_detraccion'] != '')
					{
						$datosDocumento['doc_detraccion_codigo_bien_servicio'] = $rsDetraccion['codigo_bienes_servicios_detraccion'];
					}
					if($rsDetraccion['porcentaje_detraccion'] != '')
					{
						$datosDocumento['doc_detraccion_porcentaje'] = $rsDetraccion['porcentaje_detraccion'];
					}
					if($rsDetraccion['monto_detraccion'] != '')
					{
						$datosDocumento['doc_detraccion_monto'] = $rsDetraccion['monto_detraccion'];
					}
					if($rsDetraccion['nro_cta_banco_nacion'] != '')
					{
						$datosDocumento['doc_detraccion_nro_cuenta'] = $rsDetraccion['nro_cta_banco_nacion'];
					}
					if($rsDetraccion['matricula_embarcacion'] != '')
					{
						$datosDocumento['doc_detraccion_matricula_embarcacion'] = $rsDetraccion['matricula_embarcacion'];
					}
					if($rsDetraccion['nombre_embarcacion'] != '')
					{
						$datosDocumento['doc_detraccion_nombre_embarcacion'] = $rsDetraccion['nombre_embarcacion'];
					}
					if($rsDetraccion['decripcion_especie_vendida'] != '')
					{
						$datosDocumento['doc_detraccion_descripcion_especie'] = $rsDetraccion['decripcion_especie_vendida'];
					}
					if($rsDetraccion['cantidad_especie'] != '')
					{
						$datosDocumento['doc_detraccion_cantidad_especie'] = $rsDetraccion['cantidad_especie'];
					}
					if($rsDetraccion['fecha_descarga'] != '')
					{
						$fechaDescarga = DateTime::createFromFormat('d/m/Y', $rsDetraccion['fecha_descarga']);
						//$datosDocumento['doc_detraccion_fecha_descarga'] = $rsDetraccion['cantidad_especie'];
						$datosDocumento['doc_detraccion_fecha_descarga'] = $fechaDescarga->format('Y-m-d');
					}
					if($rsDetraccion['lugar_descarga'] != '')
					{
						$datosDocumento['doc_detraccion_lugar_descarga'] = $rsDetraccion['lugar_descarga'];
					}
					if($rsDetraccion['po_origen_ubigeo'] != '')
					{
						$datosDocumento['doc_detraccion_ubigeo_punto_origen'] = $rsDetraccion['po_origen_ubigeo'];
					}
					if($rsDetraccion['po_origen_direccion'] != '')
					{
						$datosDocumento['doc_detraccion_punto_origen'] = $rsDetraccion['po_origen_direccion'];
					}
					if($rsDetraccion['po_destino_ubigeo'] != '')
					{
						$datosDocumento['doc_detraccion_ubigeo_punto_destino'] = $rsDetraccion['po_destino_ubigeo'];
					}
					if($rsDetraccion['po_destino_direccion'] != '')
					{
						$datosDocumento['doc_detraccion_punto_destino'] = $rsDetraccion['po_destino_direccion'];
					}
					if($rsDetraccion['detalle_viaje'] != '')
					{
						$datosDocumento['doc_detraccion_detalle_viaje'] = $rsDetraccion['detalle_viaje'];
					}
					if($rsDetraccion['vr_servicio_transporte'] != '')
					{
						$datosDocumento['doc_detraccion_valref_servicio_transporte'] = $rsDetraccion['vr_servicio_transporte'];
					}
					if($rsDetraccion['vr_carga_efectiva'] != '')
					{
						$datosDocumento['doc_detraccion_valref_carga_efectiva'] = $rsDetraccion['vr_carga_efectiva'];
					}
					if($rsDetraccion['vr_carga_util_nominal'] != '')
					{
						$datosDocumento['doc_detraccion_valref_carga_util_nominal'] = $rsDetraccion['vr_carga_util_nominal'];
					}
					if($rsDetraccion['configuracion_vehicular'] != '')
					{
						$datosDocumento['doc_detraccion_configuracion_vehicular'] = $rsDetraccion['configuracion_vehicular'];
					}
					if($rsDetraccion['carga_util_vehiculo'] != '')
					{
						$datosDocumento['doc_detraccion_carga_util_tm'] = $rsDetraccion['carga_util_vehiculo'];
					}
					if($rsDetraccion['carga_efectiva_vehiculo'] != '')
					{
						$datosDocumento['doc_detraccion_carga_efectiva_tm'] = $rsDetraccion['carga_efectiva_vehiculo'];
					}
					if($rsDetraccion['carga_efectiva_referencial'] != '')
					{
						$datosDocumento['doc_detraccion_valor_referencial_tm'] = $rsDetraccion['carga_efectiva_referencial'];
					}


					/*if($rsDetraccion['procentaje_detraccion'] != '')
					{
						$datosDocumento['doc_detraccion_procentaje'] = $rsDetraccion['procentaje_detraccion'];
					}
					if($rsDetraccion['monto_detraccion'] != '')
					{
						$datosDocumento['doc_detraccion_monto'] = $rsDetraccion['monto_detraccion'];
					}
					if($rsDetraccion['valor_referencial_detraccion'] != '')
					{
						$datosDocumento['doc_detraccion_valor_referencial'] = $rsDetraccion['valor_referencial_detraccion'];
					}
					if($rsDetraccion['valor_referencial_detraccion'] != '')
					{
						$datosDocumento['doc_detraccion_valor_referencial'] = $rsDetraccion['valor_referencial_detraccion'];
					}
					if($rsDetraccion['codigo_bienes_servicios_detraccion'] != '')
					{
						$datosDocumento['doc_detraccion_cbs_id'] = $rsFctCodigoBienServicio['cbs_id'];

						//$datosDocumento['doc_detraccion_codigo_bien_servicio'] = $rsDetraccion['codigo_bienes_servicios_detraccion'];
						$datosDocumento['doc_detraccion_codigo_bien_servicio'] = $rsFctCodigoBienServicio['cbs_codigo'];
					}
					if($rsDetraccion['nro_cta_banco_nacion'] != '')
					{
						$datosDocumento['doc_detraccion_nro_cuenta'] = $rsDetraccion['nro_cta_banco_nacion'];
					}
					if($rsDetraccion['nombre_matricula_embarcacion'] != '')
					{
						$datosDocumento['doc_detraccion_embarcacion'] = $rsDetraccion['nombre_matricula_embarcacion'];
					}
					if($rsDetraccion['tipo_cantidad_especie_vendida'] != '')
					{
						$datosDocumento['doc_detraccion_tipo_cantidad_especie'] = $rsDetraccion['tipo_cantidad_especie_vendida'];
					}
					if($rsDetraccion['lugar_descarga'] != '')
					{
						$datosDocumento['doc_detraccion_lugar_descarga'] = $rsDetraccion['lugar_descarga'];
					}
					if($rsDetraccion['fecha_descarga'] != '')
					{
						$fechaDescargaDetraccion = DateTime::createFromFormat('d/m/Y', $rsDetraccion['fecha_descarga']);
						$datosDocumento['doc_detraccion_fecha_descarga'] = $fechaDescargaDetraccion->format('Y-m-d');
					}
					if($rsDetraccion['nro_registro_mtc'] != '')
					{
						$datosDocumento['doc_detraccion_nro_mtc'] = $rsDetraccion['nro_registro_mtc'];
					}
					if($rsDetraccion['configuracion_vehicular'] != '')
					{
						$datosDocumento['doc_detraccion_configuracion_vehicular'] = $rsDetraccion['configuracion_vehicular'];
					}
					if($rsDetraccion['punto_origen'] != '')
					{
						$datosDocumento['doc_detraccion_punto_origen'] = $rsDetraccion['punto_origen'];
					}
					if($rsDetraccion['punto_destino'] != '')
					{
						$datosDocumento['doc_detraccion_punto_destino'] = $rsDetraccion['punto_destino'];
					}*/
				}
			}
			if($rsDocCabecera['pago_anticipado'] == 1)
			{
				$datosDocumento['doc_pago_anticipado'] = 1;
			}
			if($rsDocCabecera['deduccion_anticipo'] == 1)
			{
				$datosDocumento['doc_deduccion_anticipo'] = 1;
				//$datosDocumento['doc_anticipo_doc_serie_codigo'] = $rsAnticipo
			}

			if($rsDocPie['orden_fecha'] != '')
			{
				$fechaOrdenCompra = DateTime::createFromFormat('d/m/Y', $rsDocPie['orden_fecha']);

				$datosDocumento['doc_orden_compra_fecha'] = $fechaOrdenCompra->format('Y-m-d');
			}

			if($rsDocPie['fecha_embarque'] != '')
			{
				//$fechaEmbarque = new DateTime();
				//$fechaEmbarque->createFromFormat('d/m/Y', $rsDocPie['fecha_embarque']);
				$fechaEmbarque = DateTime::createFromFormat('d/m/Y', $rsDocPie['fecha_embarque']);

				$datosDocumento['doc_fecha_embarque'] = $fechaEmbarque->format('Y-m-d');
			}

			if($rsDocPie['peso_neto'] != '')
			{
				$datosDocumento['doc_peso_neto'] = $rsDocPie['peso_neto'];
			}
			if($rsDocPie['peso_bruto'] != '')
			{
				$datosDocumento['doc_peso_bruto'] = $rsDocPie['peso_bruto'];
			}

			if($rsDocAdicional['porcentaje_dscto_total'] != '')
			{
				$datosDocumento['doc_dscto_procentaje'] = $rsDocAdicional['porcentaje_dscto_total'];
			}
			if($rsDocTotales['operaciones_dscto_total'] != '')
			{
				$datosDocumento['doc_dscto_total'] = $rsDocTotales['operaciones_dscto_total'];
			}

			if($rsDocTotales['operaciones_gravadas'] != '')
			{
				$datosDocumento['doc_total_gravadas'] = $rsDocTotales['operaciones_gravadas'];
			}
			if($rsDocTotales['operaciones_inafectas'] != '')
			{
				$datosDocumento['doc_total_inafectas'] = $rsDocTotales['operaciones_inafectas'];
			}
			if($rsDocTotales['operaciones_exoneradas'] != '')
			{
				$datosDocumento['doc_total_exoneradas'] = $rsDocTotales['operaciones_exoneradas'];
			}
			if($rsDocTotales['operaciones_gratuitas'] != '')
			{
				$datosDocumento['doc_total_gratuitas'] = $rsDocTotales['operaciones_gratuitas'];
			}

			if($rsDocAdicional['otros_cargos'] != '')
			{
				$datosDocumento['doc_otros_cargos'] = $rsDocAdicional['otros_cargos'];
			}

			if($rsDocTotales['operaciones_igv'] != '')
			{
				$datosDocumento['doc_igv'] = $rsDocTotales['operaciones_igv'];
			}
			if($rsDocTotales['operaciones_total'] != '')
			{
				$datosDocumento['doc_total'] = $rsDocTotales['operaciones_total'];
			}

			if($rsFctDocumentoAfectado !== FALSE)
			{
				$datosDocumento['doc_doc_id_modifica'] = $rsFctDocumentoAfectado['doc_id'];
			}

			if($rsDocCabecera['tipo_nota_credito'] != '')
			{
				$datosDocumento['doc_tnc_id'] = $rsDocCabecera['tipo_nota_credito'];
			}

			if($rsDocCabecera['tipo_nota_debito'] != '')
			{
				$datosDocumento['doc_tnd_id'] = $rsDocCabecera['tipo_nota_debito'];
			}

			$idDocumento = $tblFctDocumento->insert($datosDocumento);

			global $scs;

			if($idDocumento !== FALSE)
			{
				/*Registrar suceso*/ //
				$scs->registrarSuceso(PROC_FCT_DOCUMENTO, $idDocumento, HITO_FCT_DOCUMENTO_CREADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDocumento);

				$tblFctDocumentoDetalle = new Facturacion_Ds_FctDocumentoDetalle();

				foreach ($rsDocDetalle as $item)
				{
					$datosDocumentoDetalle = ['dod_doc_id' => $idDocumento,
																		'dod_emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
																		'dod_art_id' => $item['id'], //OJO
																		//'dod_cps_id' => $item['item_id_codigo_sunat'],
																		'dod_cps_id' => $item['item_id_codigo_sunat'] == '' ? NULL : $item['item_id_codigo_sunat'],
																		//'dod_cps_codigo_producto' => $item['item_codigo_sunat'],
																		'dod_cps_codigo_producto' => $item['item_codigo_sunat'] == '' ? NULL : $item['item_codigo_sunat'],
																		'dod_art_codigo' => $item['item_codigo'],
																		'dod_art_descripcion' => $item['item_producto_servicio'],
																		'dod_tun_id' => $item['item_unidad_medida'],
																		'dod_tai_id' => $item['item_afectacion_igv'],
																		'dod_cantidad' => $item['item_cantidad'],
																		'dod_valor_unitario' => $item['item_valor_unitario'],
																		'dod_sub_total' => $item['item_sub_total'],
																		'dod_igv' => $item['item_igv'],
																		'dod_total' => $item['item_total'],
																		'dod_adicional' => $item['item_detalle_adicional'],
																		'dod_estado' => 0,
																		'dod_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																		'dod_hora_registro' => $fechaRegistro->format('H:i:s'),
																		'dod_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']
																		];

					$idDocumentoDetalle = $tblFctDocumentoDetalle->insert($datosDocumentoDetalle);

					if($idDocumentoDetalle !== FALSE)
					{
						/*Registrar suceso*/
						$scs->registrarSuceso(PROC_FCT_DOCUMENTO_ITEM, $idDocumentoDetalle, HITO_FCT_DOCUMENTO_ITEM_AGREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDocumentoDetalle);
					}
				}

				//registro de guias
				$tblFctDocumentoGuia = new Facturacion_Ds_FctDocumentoGuia();

				if(is_array($rsDocGuias))
				{
					foreach($rsDocGuias as $guia)
					{
						$datosDocumentoGuia = ['dog_doc_id' => $idDocumento,
																	 'dog_tipo' => $guia['tipo'],
																	 'dog_serie' => $guia['guia']
																	];

						$idDocumentoGuia = $tblFctDocumentoGuia->insert($datosDocumentoGuia);

						/*Registrar suceso*/
						$scs->registrarSuceso(PROC_FCT_DOCUMENTO_GUIA, $idDocumentoGuia, HITO_FCT_DOCUMENTO_GUIA_AGREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDocumentoGuia);
					}
				}

				//registro de anticipos
				$tblFctDocumentoAnticipo = new Facturacion_Ds_FctDocumentoAnticipo();

				if(is_array($rsDocAnticipos))
				{
					foreach($rsDocAnticipos as $anticipo)
					{
						$datosDocumentoAnticipo = ['doa_doc_id' => $idDocumento,
																			 'doa_doc_serie_codigo' => $anticipo['serie'],
																			 'doa_doc_total' => $anticipo['total'],
																			 'doa_doc_id_anticipo' => $anticipo['id_documento'],
																			 'doa_monto_anticipo' => $anticipo['monto']
																			];

						$idDocumentoAnticipo = $tblFctDocumentoAnticipo->insert($datosDocumentoAnticipo);

						/*Registrar suceso*/
						$scs->registrarSuceso(PROC_FCT_DOCUMENTO_ANTICIPO, $idDocumentoAnticipo, HITO_FCT_DOCUMENTO_ANTICIPO_AGREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDocumentoAnticipo);
					}
				}
				unset($_SESSION['_prepareDocumento']);
			}

			$response = array('status' => 2);

			echo json_encode($response);

			exit();
		}
	}
