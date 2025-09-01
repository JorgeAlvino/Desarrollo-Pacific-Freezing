<?php

	class Facturacion_Fe_Svc_ProcesosModificarDocumento
	{
		public function obtenerListadoItems()
		{
			echo Facturacion_Fe_Wgt_DocumentoListadoItems::render();
		}

		public function asignarCliente()
		{
			if($_POST['RD_iptIdDocumento'] != '' && $_POST['RD_iptIdCliente'] != '')
			{
				$tblCliente = new Main_Ds_Cliente();

				$tblFctDocumento = new Facturacion_Ds_FctDocumento();

				$rsCliente = $tblCliente->getRow(['cli_id' => $_POST['RD_iptIdCliente']]);

				if($rsCliente !== FALSE)
				{
					$datosDocumentoCliente = ['doc_cli_id' => $rsCliente['cli_id'],
																		'doc_cli_nombre' => $rsCliente['cli_razon_social'],
																		'doc_cli_tdc_id' => $rsCliente['cli_tdi_id'],
																		'doc_cli_nro_documento' => $rsCliente['cli_tdi_numero'],
																		'doc_cli_email' => $rsCliente['cli_email'],
																		'doc_cli_direccion' => $rsCliente['cli_direccion']];

					$tblFctDocumento->update($datosDocumentoCliente, ['conditions' => 'doc_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);
				}
			}
		}

		public function guardarDatosCliente()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptIdDocumento'] == '')
			{
				$error['RD_iptIdDocumento'] = 'No esta definido el documento';
			}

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
					elseif($_POST['RD_iptTipoDocumentoIdentidad'] == '2')// cuando esdocumentod de identidad
					{
						if(!preg_match("/^[0-9]{8}$/", $_POST['RD_iptNroDocumentoIdentidad']))
						{
							$error['RD_iptNroDocumentoIdentidad'] = 'Ingrese los 8 dígitos necesarios';
						}
					}
					elseif($_POST['RD_iptTipoDocumentoIdentidad'] == '4')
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

			$tblFctDocumento = new Facturacion_Ds_FctDocumento();

			if($_POST['idCliente'] == '')
			{
				$idCliente = 0;
			}
			else
			{
				$idCliente = $_POST['idCliente'];
			}

			$datosDocumentoCliente = ['doc_cli_id' => $idCliente,
															  'doc_cli_nombre' => trim($_POST['RD_iptEmpresaPersona']),
														    'doc_cli_tdc_id' => $_POST['RD_iptTipoDocumentoIdentidad'],
														    'doc_cli_nro_documento' => trim($_POST['RD_iptNroDocumentoIdentidad']),
														    'doc_cli_email' => trim($_POST['RD_iptEmail']),
														    'doc_cli_direccion' => trim($_POST['RD_iptDireccion'])];

			$tblFctDocumento->update($datosDocumentoCliente	, ['conditions' => 'doc_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

			if(isset($_POST['RD_iptGuardarDatos']) && $_POST['RD_iptGuardarDatos'] == 1)
			{
				$datosCliente = ['cli_tdi_id' => $_POST['RD_iptTipoDocumentoIdentidad'],
												 'cli_direccion' => $_POST['RD_iptDireccion'],
												 'cli_email' => $_POST['RD_iptEmail']
												];

				$tblCliente->update($datosCliente, ['conditions' => 'cli_id = ?', 'bind' => [$_POST['RD_iptIdRsCliente']]]);
			}

			$response = array('status' => 2, 'type' => 2, 'data' => ['cliente' => $_POST['RD_iptNroDocumentoIdentidad'] . ' - ' . $_POST['RD_iptEmpresaPersona'], 'id' => $idCliente]);
			echo json_encode($response);
			exit();
		}

		public function agregarItemDocumento()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptIdDocumento'] == '')
			{
				$error['RD_iptIdDocumento'] = 'No esta definido el documento';
			}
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

			$tblFctDocumentoDetalle = new Facturacion_Ds_FctDocumentoDetalle();

			$fechaRegistro = new DateTime();

			$datosDocumentoDetalle = ['dod_doc_id' => $_POST['RD_iptIdDocumento'],
																'dod_emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
																'dod_art_id' => $item['id'], //OJO
																'dod_art_codigo' => $_POST['RD_iptItemCodigo'],
																'dod_art_descripcion' => $_POST['RD_iptItemProductoServicio'],
																'dod_tun_id' => $_POST['RD_iptItemUnidadMedida'],
																'dod_tai_id' => $_POST['RD_iptItemTipoAfectacionIgv'],
																'dod_cantidad' => $_POST['RD_iptItemCantidad'],
																'dod_valor_unitario' => $_POST['RD_iptItemValorUnitario'],
																'dod_sub_total' => $_POST['RD_iptItemSubTotal'],
																'dod_igv' => $_POST['RD_iptItemIgv'],
																'dod_total' => $_POST['RD_iptItemTotal'],
																'dod_adicional' => $_POST['RD_iptItemDetalleAdicional'],
																'dod_estado' => 0,
																'dod_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																'dod_hora_registro' => $fechaRegistro->format('H:i:s'),
																'dod_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']
																];

			if($_POST['RD_iptItemIdCodigoSunat'] != '')
			{
				$tblFctCodigoProductoSunat = new Facturacion_Ds_FctCodigoProductoSunat();

				$rsFctCodigoProductoSunat = $tblFctCodigoProductoSunat->getRow(['cps_id' => $_POST['RD_iptItemIdCodigoSunat']]);

				if($rsFctCodigoProductoSunat !== FALSE)
				{
					$datosDocumentoDetalle['dod_cps_id'] = $rsFctCodigoProductoSunat['cps_id'];
					$datosDocumentoDetalle['dod_cps_codigo_producto'] = $rsFctCodigoProductoSunat['cps_codigo_producto'];
				}
			}

			$idDocumentoDetalle = $tblFctDocumentoDetalle->insert($datosDocumentoDetalle);

			if($idDocumentoDetalle !== FALSE)
			{

				$this->reCalculosTotales($_POST['RD_iptIdDocumento']);
				//registro sucesos
				global $scs;
				/*registrar suceso*/ //ojo con los datos de empresa y almacen
				$scs->registrarSuceso(PROC_FCT_DOCUMENTO_ITEM, $idDocumentoDetalle, HITO_FCT_DOCUMENTO_ITEM_AGREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDocumentoDetalle);
			}

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function reCalculosTotales($idFctDocumento = '')
		{
			if($idFctDocumento != '')
			{
				$tblFctDocumento = new Facturacion_Ds_FctDocumento();
				$tblFctDocumentoDetalle = new Facturacion_Ds_FctDocumentoDetalle();
				$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
				$tblFctDocumentoAnticipo = new Facturacion_Ds_FctDocumentoAnticipo();

				$rsFctDocumento = $tblFctDocumento->getRow(['doc_id' => $idFctDocumento]);

				$rsFctDocumentoDetalle = $tblFctDocumentoDetalle->getAll(['dod_doc_id' => $idFctDocumento, 'dod_eliminado' => 0]);

				if($rsFctDocumentoDetalle !== FALSE && $rsFctDocumento !== FALSE)
				{
					$tblFctTipoAfectacionIgv = new Facturacion_Ds_FctTipoAfectacionIgv();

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

					foreach ($rsFctDocumentoDetalle as $item)
					{
						if($item['dod_tai_id'] != '')
						{
							$rsFctTipoAfectacionIgv = $tblFctTipoAfectacionIgv->getRow(['tai_id' => $item['dod_tai_id']]);

							if($rsFctTipoAfectacionIgv !== FALSE)
							{
								if($rsFctTipoAfectacionIgv['tai_grupo'] == 1) //Operaciones Gravadas
								{
									$totalOperacionesGravadas = $totalOperacionesGravadas + $item['dod_sub_total'];
								}
								if($rsFctTipoAfectacionIgv['tai_grupo'] == 2) //Operaciones Inafectas
								{
									$totalOperacionesInafectas = $totalOperacionesInafectas + $item['dod_sub_total'];
								}
								if($rsFctTipoAfectacionIgv['tai_grupo'] == 3) //Operaciones Exoneradas
								{
									$totalOperacionesExoneradas = $totalOperacionesExoneradas + $item['dod_sub_total'];
								}
								if($rsFctTipoAfectacionIgv['tai_grupo'] == 4) //Operaciones Gratuitas
								{
									$totalOperacionesGratuitas = $totalOperacionesGratuitas + $item['dod_sub_total'];
								}
							}
						}

						$totalOperacionesIgv = $totalOperacionesIgv + $item['dod_igv'];
					}

					if($rsFctDocumento['doc_dscto_procentaje'] > 0)
					{
						if($totalOperacionesGravadas > 0)
						{
							$dsctoOperacionesGravadas = ($rsFctDocumento['doc_dscto_procentaje'] * $totalOperacionesGravadas) / 100;
							$totalOperacionesGravadas = $totalOperacionesGravadas - $dsctoOperacionesGravadas;
						}

						if($totalOperacionesInafectas > 0)
						{
							$dsctoOperacionesInafectas = ($rsFctDocumento['doc_dscto_procentaje'] * $totalOperacionesInafectas) / 100;
							$totalOperacionesInafectas = $totalOperacionesInafectas - $dsctoOperacionesInafectas;
						}

						if($totalOperacionesExoneradas > 0)
						{
							$dsctoOperacionesExoneradas = ($rsFctDocumento['doc_dscto_procentaje'] * $totalOperacionesExoneradas) / 100;
							$totalOperacionesExoneradas = $totalOperacionesExoneradas - $dsctoOperacionesExoneradas;
						}

						$totalOperacionesDsctoTotal = $dsctoOperacionesGravadas + $dsctoOperacionesInafectas + $dsctoOperacionesExoneradas;

						if($totalOperacionesIgv > 0)
						{
							$dsctoOperacionesIgv = ($rsFctDocumento['doc_dscto_procentaje'] * $totalOperacionesIgv) / 100;
							$totalOperacionesIgv = $totalOperacionesIgv - $dsctoOperacionesIgv;
						}
					}

					if($rsFctDocumento['doc_otros_cargos'] != '')
					{
						$otrosCargos = $rsFctDocumento['doc_otros_cargos'];
					}
					else
					{
						$otrosCargos = 0;
					}

					if($rsFctDocumento['doc_tim_id'] != '')
					{
						$rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsFctDocumento['doc_tim_id']]);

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

					if($rsFctDocumento['doc_deduccion_anticipo'] == 1)
					{
						$rsFctDocumentoAnticipos = $tblFctDocumentoAnticipo->getAll(['doa_doc_id' => $rsFctDocumento['doc_id'], 'doa_eliminado' => 0]);

						if(count($rsFctDocumentoAnticipos) > 0)
						{
							foreach ($rsFctDocumentoAnticipos as $itemDocumentoAnticipo)
							{
								$totalOperacionesAnticipos = $totalOperacionesAnticipos + $itemDocumentoAnticipo['doa_monto_anticipo'];
							}
						}
					}

					$totalOperacionesDocumento = ($totalOperacionesGravadas + $totalOperacionesInafectas + $totalOperacionesExoneradas + $totalOperacionesIgv + $otrosCargos) - $totalOperacionesAnticipos;

					$aryTotalOperaciones = explode('.', bmgToDecimal($totalOperacionesDocumento, 2));

					$numeroFormato = new NumberFormatter("es", NumberFormatter::SPELLOUT);

					$totalOperacionesLetras = $numeroFormato->format($aryTotalOperaciones[0]) . ' con ' . $aryTotalOperaciones[1] . '/100 ' . $terminacionMoneda;

					$datosUpateDocumento = ['doc_total_gravadas' => bmgToDecimal($totalOperacionesGravadas, 2),
																	'doc_total_anticipos' => bmgToDecimal($totalOperacionesAnticipos, 2),
									 								'doc_total_inafectas' => bmgToDecimal($totalOperacionesInafectas, 2),
									 								'doc_total_exoneradas' => bmgToDecimal($totalOperacionesExoneradas, 2),
									 								'doc_total_gratuitas' => bmgToDecimal($totalOperacionesGratuitas, 2),
									 								'doc_igv' => bmgToDecimal($totalOperacionesIgv, 2),
									 								'doc_dscto_total' => bmgToDecimal($totalOperacionesDsctoTotal, 2),
																 	'doc_total' => bmgToDecimal($totalOperacionesDocumento, 2),
									 								'doc_total_letra' => mb_strtoupper($totalOperacionesLetras)];

					$tblFctDocumento->update($datosUpateDocumento, ['conditions' => 'doc_id = ?', 'bind' => [$idFctDocumento]]);

					/*$data = ['operaciones_gravadas' => bmgToDecimal($totalOperacionesGravadas, 2),
									 'operaciones_inafectas' => bmgToDecimal($totalOperacionesInafectas, 2),
									 'operaciones_exoneradas' => bmgToDecimal($totalOperacionesExoneradas, 2),
									 'operaciones_gratuitas' => bmgToDecimal($totalOperacionesGratuitas, 2),
									 'operaciones_igv' => bmgToDecimal($totalOperacionesIgv, 2),
									 'operaciones_dscto_total' => bmgToDecimal($totalOperacionesDsctoTotal, 2),
									 'operaciones_total' => bmgToDecimal($totalOperacionesDocumento, 2),
									 'operaciones_total_letras' => mb_strtoupper($totalOperacionesLetras)];*/
				}
			}
		}

		public function obtenerCalculosTotales()
		{
			header('Content-Type: application/json');

			$idFctDocumento = $_POST['idDocumento'];

			$totalOperacionesGravadas = 0;
			$totalOperacionesInafectas = 0;
			$totalOperacionesExoneradas = 0;
			$totalOperacionesGratuitas = 0;
			$totalOperacionesIgv = 0;
			$totalOperacionesDsctoTotal = 0;
			$totalOperacionesDocumento = 0;
			$totalOperacionesAnticipos = 0;
			$totalOperacionesLetras = '';

			if($idFctDocumento != '')
			{
				$tblFctDocumento = new Facturacion_Ds_FctDocumento();

				$rsFctDocumento = $tblFctDocumento->getRow(['doc_id' => $idFctDocumento]);

				$totalOperacionesGravadas = $rsFctDocumento['doc_total_gravadas'] == '' ? 0 : $rsFctDocumento['doc_total_gravadas'];
				$totalOperacionesInafectas =  $rsFctDocumento['doc_total_inafectas'] == '' ? 0 : $rsFctDocumento['doc_total_inafectas'];
				$totalOperacionesExoneradas =  $rsFctDocumento['doc_total_exoneradas'] == '' ? 0 : $rsFctDocumento['doc_total_exoneradas'];
				$totalOperacionesGratuitas =  $rsFctDocumento['doc_total_gratuitas'] == '' ? 0 : $rsFctDocumento['doc_total_gratuitas'];
				$totalOperacionesIgv =  $rsFctDocumento['doc_igv'] == '' ? 0 : $rsFctDocumento['doc_igv'];
				$totalOperacionesDsctoTotal =  $rsFctDocumento['doc_dscto_total'] == '' ? 0 : $rsFctDocumento['doc_dscto_total'];
				$totalOperacionesDocumento =  $rsFctDocumento['doc_total'] == '' ? 0 : $rsFctDocumento['doc_total'];
				$totalOperacionesAnticipos =  $rsFctDocumento['doc_total_anticipos'] == '' ? 0 : $rsFctDocumento['doc_total_anticipos'];
				$totalOperacionesLetras = $rsFctDocumento['doc_total_letra'];

				$data = ['operaciones_gravadas' => bmgToDecimal($totalOperacionesGravadas, 2),
								 'operaciones_inafectas' => bmgToDecimal($totalOperacionesInafectas, 2),
								 'operaciones_exoneradas' => bmgToDecimal($totalOperacionesExoneradas, 2),
								 'operaciones_gratuitas' => bmgToDecimal($totalOperacionesGratuitas, 2),
								 'operaciones_igv' => bmgToDecimal($totalOperacionesIgv, 2),
								 'operaciones_dscto_total' => bmgToDecimal($totalOperacionesDsctoTotal, 2),
								 'operaciones_total' => bmgToDecimal($totalOperacionesDocumento, 2),
								 'operaciones_anticipos' => bmgToDecimal($totalOperacionesAnticipos, 2),
								 'operaciones_total_letras' => mb_strtoupper($totalOperacionesLetras)];

			}

			$response = ['status' => 2, 'data' => $data];
			echo json_encode($response);
			exit();
		}

		public function editarItem()
		{
			echo Facturacion_Fe_Wgt_DocumentoEditarItem::render();
		}

		public function calculosItemEdit()
		{
			header('Content-Type: application/json');

			$tlbRegistry = new Fw_Ds_Registry();

			$procentajeIGV = $tlbRegistry->getRegistry('PORCENTAJE_IGV');

      if($procentajeIGV === FALSE)
      {
      	$procentajeIGV = 18;
      }

			if($_POST['RD_iptItemTipoAfectacionIgvEdit'] != '' && $_POST['RD_iptItemCantidadEdit'] != '' && $_POST['RD_iptItemValorUnitarioEdit'] != '')
			{

				$tblFctTipoAfectacionIgv = new Facturacion_Ds_FctTipoAfectacionIgv();

				$rsFctTipoAfectacionIgv = $tblFctTipoAfectacionIgv->getRow(['tai_id' => $_POST['RD_iptItemTipoAfectacionIgvEdit']]);

				if($rsFctTipoAfectacionIgv !== FALSE)
				{
					$subTotal = $_POST['RD_iptItemCantidadEdit'] * $_POST['RD_iptItemValorUnitarioEdit'];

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

		public function actualizarItem()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptIdItemEdit'] == '')
			{
				$error['RD_iptIdItemEdit'] = 'No esta definido el item del Documento';
			}
			if($_POST['RD_iptIdDocumentoEdit'] == '')
			{
				$error['RD_iptIdDocumentoEdit'] = 'No esta definido el Documento';
			}
			if($_POST['RD_iptItemProductoServicioEdit'] == '')
			{
				$error['RD_iptItemProductoServicioEdit'] = 'Ingrese el producto/servicio';
			}
			if($_POST['RD_iptItemTipoAfectacionIgvEdit'] == '0')
			{
				$error['RD_iptItemTipoAfectacionIgvEdit'] = 'Seleccione el tipo de afectación';
			}
			elseif($_POST['RD_iptItemTipoAfectacionIgvEdit'] == '18')
			{
				if($_POST['RD_iptItemIdCodigoSunatEdit'] == '')
				{
					$error['RD_iptItemCodigoSunatEdit'] = 'Seleccione un código';
				}
			}
			if($_POST['RD_iptItemUnidadMedidaEdit'] == '')
			{
				$error['RD_iptItemUnidadMedidaEdit'] = 'Seleccione unidad de medida';
			}
			if($_POST['RD_iptItemCantidadEdit'] == '')
			{
				$error['RD_iptItemCantidadEdit'] = 'Ingrese la cantidad';
			}
			else
			{
				if(!is_numeric($_POST['RD_iptItemCantidadEdit']) || (float)$_POST['RD_iptItemCantidadEdit'] < 0)
				{
					$error['RD_iptItemCantidadEdit'] = 'Ingrese la cantidad';
				}
			}
			if($_POST['RD_iptItemValorUnitarioEdit'] == '')
			{
				$error['RD_iptItemValorUnitarioEdit'] = 'Ingrese el valor unitario';
			}
			else
			{
				if(!is_numeric($_POST['RD_iptItemValorUnitarioEdit']) || (float)$_POST['RD_iptItemValorUnitarioEdit'] < 0)
				{
					$error['RD_iptItemValorUnitarioEdit'] = 'Ingrese la cantidad';
				}
			}
			if($_POST['RD_iptItemSubTotalEdit'] == '')
			{
				$error['RD_iptItemSubTotalEdit'] = 'Ingrese el sub total';
			}
			else
			{
				if(!is_numeric($_POST['RD_iptItemSubTotalEdit']) || (float)$_POST['RD_iptItemSubTotalEdit'] < 0)
				{
					$error['RD_iptItemSubTotalEdit'] = 'Ingrese la cantidad';
				}
			}
			if($_POST['RD_iptItemTotalEdit'] == '')
			{
				$error['RD_iptItemTotalEdit'] = 'Ingrese el total';
			}
			else
			{
				if(!is_numeric($_POST['RD_iptItemTotalEdit']) || (float)$_POST['RD_iptItemTotalEdit'] < 0)
				{
					$error['RD_iptItemTotalEdit'] = 'Ingrese la cantidad';
				}
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$tblFctDocumentoDetalle = new Facturacion_Ds_FctDocumentoDetalle();

			$datosDocumentoDetalle = ['dod_art_codigo' => $_POST['RD_iptItemCodigoEdit'],
																'dod_art_descripcion' => $_POST['RD_iptItemProductoServicioEdit'],
																'dod_tun_id' => $_POST['RD_iptItemUnidadMedidaEdit'],
																'dod_tai_id' => $_POST['RD_iptItemTipoAfectacionIgvEdit'],
																'dod_cantidad' => $_POST['RD_iptItemCantidadEdit'],
																'dod_valor_unitario' => $_POST['RD_iptItemValorUnitarioEdit'],
																'dod_sub_total' => $_POST['RD_iptItemSubTotalEdit'],
																'dod_igv' => $_POST['RD_iptItemIgvEdit'],
																'dod_total' => $_POST['RD_iptItemTotalEdit'],
																'dod_adicional' => $_POST['dod_adicional']];

			if($_POST['RD_iptItemIdCodigoSunatEdit'] != '')
			{
				$tblFctCodigoProductoSunat = new Facturacion_Ds_FctCodigoProductoSunat();

				$rsFctCodigoProductoSunat = $tblFctCodigoProductoSunat->getRow(['cps_id' => $_POST['RD_iptItemIdCodigoSunatEdit']]);

				if($rsFctCodigoProductoSunat !== FALSE)
				{
					$datosDocumentoDetalle['dod_cps_id'] = $rsFctCodigoProductoSunat['cps_id'];
					$datosDocumentoDetalle['dod_cps_codigo_producto'] = $rsFctCodigoProductoSunat['cps_codigo_producto'];
				}
			}

			$tblFctDocumentoDetalle->update($datosDocumentoDetalle, ['conditions' => 'dod_id = ? AND dod_doc_id = ?', 'bind' => [$_POST['RD_iptIdItemEdit'], $_POST['RD_iptIdDocumentoEdit']]]);

			$this->reCalculosTotales($_POST['RD_iptIdDocumentoEdit']);

			//registro sucesos
			global $scs;
			/*registrar suceso*/ //ojo con los datos de empresa y almacen
			$scs->registrarSuceso(PROC_FCT_DOCUMENTO_ITEM, $_POST['RD_iptIdDocumentoEdit'], HITO_FCT_DOCUMENTO_ITEM_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDocumentoDetalle);

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function quitarItem()
		{
			if($_POST['idItem'] != '' && $_POST['idDocumento'] != '')
			{
				$tblFctDocumentoDetalle = new Facturacion_Ds_FctDocumentoDetalle();

				$datosUpdateDocumentoDetalle = ['dod_eliminado' => 1];

				$tblFctDocumentoDetalle->update($datosUpdateDocumentoDetalle, ['conditions' => 'dod_id = ?', 'bind' => [$_POST['idItem']]]);

				$this->reCalculosTotales($_POST['idDocumento']);

				//registro sucesos
				global $scs;
				/*registrar suceso*/ //ojo con los datos de empresa y almacen
				$scs->registrarSuceso(PROC_FCT_DOCUMENTO_ITEM, $_POST['idItem'], HITO_FCT_DOCUMENTO_ITEM_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

			}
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

			if($_POST['RD_iptIdDocumento'] == '')
			{
				$error['RD_iptIdDocumento'] = 'Documento no definido';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$tblFctDocumento = new Facturacion_Ds_FctDocumento();

			$rsFctDocumento = $tblFctDocumento->getRow(['doc_id' => $_POST['RD_iptIdDocumentoAnticipo']]);

			if($rsFctDocumento)
			{
				$tblFctDocumentoAnticipo = new Facturacion_Ds_FctDocumentoAnticipo();

				$datosDocumentoAnticipo = ['doa_doc_id' => $_POST['RD_iptIdDocumento'],
																	 'doa_doc_id_anticipo' => $_POST['RD_iptIdDocumentoAnticipo'],
																	 'doa_doc_tdd_id' => $rsFctDocumento['doc_tdd_id'],
																	 'doa_doc_serie_codigo' => $rsFctDocumento['doc_serie_codigo'],
																	 'doa_doc_total' => $rsFctDocumento['doc_total'],
																	 'doa_monto_anticipo' => $_POST['RD_iptMontoDocumentoAnticipo']
																	];

				$idDocumentoAnticipo = $tblFctDocumentoAnticipo->insert($datosDocumentoAnticipo);

				$this->reCalculosTotales($_POST['RD_iptIdDocumento']);

				//registro sucesos
				global $scs;

				/*Registrar suceso*/
				$scs->registrarSuceso(PROC_FCT_DOCUMENTO_ANTICIPO, $idDocumentoAnticipo, HITO_FCT_DOCUMENTO_ANTICIPO_AGREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDocumentoAnticipo);

				$response = ['status' => 2];
				echo json_encode($response);
				exit();
			}

			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		public function quitarDocumentoAnticipo()
		{
			if($_POST['idDocumento'] != '' && $_POST['idDocumentoAnticipo'] != '')
			{
				$tblFctDocumentoAnticipo = new Facturacion_Ds_FctDocumentoAnticipo();

				$datosUpdateDocumentoAnticipo = ['doa_eliminado' => 1];

				$tblFctDocumentoAnticipo->update($datosUpdateDocumentoAnticipo, ['conditions' => 'doa_id = ?', 'bind' => [$_POST['idDocumentoAnticipo']]]);

				$this->reCalculosTotales($_POST['idDocumento']);

				//registro sucesos
				global $scs;
				/*registrar suceso*/ //ojo con los datos de empresa y almacen
				$scs->registrarSuceso(PROC_FCT_DOCUMENTO_ANTICIPO, $_POST['idDocumentoAnticipo'], HITO_FCT_DOCUMENTO_ANTICIPO_AGREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

			}

			$response = ['status' => 2, 'data' => $data];
			echo json_encode($response);
			exit();
		}

		public function agregarGuia()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptIdDocumento'] == '')
			{
				$error['RD_iptIdDocumento'] = 'No esta definido el documento';
			}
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

			$tblFctDocumentoGuia = new Facturacion_Ds_FctDocumentoGuia();

			$datosDocumentoGuia = ['dog_doc_id' => $_POST['RD_iptIdDocumento'],
														 'dog_tipo' => $_POST['RD_iptTipoGuia'],
														 'dog_serie' => $_POST['RD_iptNroGuia']];

			$idDocumentoGuia = $tblFctDocumentoGuia-> insert($datosDocumentoGuia);

			//registro sucesos
			global $scs;
			/*registrar suceso*/ //ojo con los datos de empresa y almacen
			$scs->registrarSuceso(PROC_FCT_DOCUMENTO_GUIA, $idDocumentoGuia, HITO_FCT_DOCUMENTO_GUIA_AGREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDocumentoGuia);

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function quitarGuia()
		{
			if($_POST['idGuia'] != '' && $_POST['idDocumento'] != '')
			{
				$tblFctDocumentoGuia = new Facturacion_Ds_FctDocumentoGuia();

				$tblFctDocumentoGuia->delete('dog_id = ' . $_POST['idGuia'] . ' AND dog_doc_id = ' . $_POST['idDocumento']);
			}

			//registro sucesos
			global $scs;
			/*registrar suceso*/ //ojo con los datos de empresa y almacen
			$scs->registrarSuceso(PROC_FCT_DOCUMENTO_GUIA, $_POST['idGuia'], HITO_FCT_DOCUMENTO_GUIA_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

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

		public function agregarDsctoTotal()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptIdDocumento'] == '')
			{
				$error['RD_iptIdDocumento'] = 'No esta definido el Documento';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1];
				echo json_encode($response);
				exit();
			}

			if($_POST['RD_iptDescuento'] != '')
			{
				$valorDscto = $_POST['RD_iptDescuento'];
			}
			else
			{
				$valorDscto = 0;
			}

			$tblFctDocumento = new Facturacion_Ds_FctDocumento();

			$datosDocumento = ['doc_dscto_procentaje' => $_POST['RD_iptDescuento']];

			$tblFctDocumento->update($datosDocumento, ['conditions' => 'doc_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

			$this->reCalculosTotales($_POST['RD_iptIdDocumento']);

			//registro sucesos
			global $scs;
			/*registrar suceso*/ //ojo con los datos de empresa y almacen
			$scs->registrarSuceso(MOD_FACTURACION, $_POST['RD_iptIdDocumento'], HITO_FCT_DOCUMENTO_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDocumento);

			$response = ['status' => 2, 'data' => $data];
			echo json_encode($response);
			exit();
		}

		public function agregarOtrosCargos()
		{
			header('Content-Type: application/json');

			if($_POST['RD_iptIdDocumento'] == '')
			{
				$error['RD_iptIdDocumento'] = 'No esta definido el Documento';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1];
				echo json_encode($response);
				exit();
			}

			if($_POST['RD_iptOtrosCargos'] != '')
			{
				$otrosCargos = $_POST['RD_iptOtrosCargos'];
			}
			else
			{
				$otrosCargos = 0;
			}

			$tblFctDocumento = new Facturacion_Ds_FctDocumento();

			$datosDocumento = ['doc_otros_cargos' => $_POST['RD_iptOtrosCargos']];

			$tblFctDocumento->update($datosDocumento, ['conditions' => 'doc_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

			$this->reCalculosTotales($_POST['RD_iptIdDocumento']);

			//registro sucesos
			global $scs;
			/*registrar suceso*/ //ojo con los datos de empresa y almacen
			$scs->registrarSuceso(MOD_FACTURACION, $_POST['RD_iptIdDocumento'], HITO_FCT_DOCUMENTO_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDocumento);


			$response = ['status' => 2, 'data' => $data];
			echo json_encode($response);
			exit();
		}

		public function actualizarDocumento()
		{

			header('Content-Type: application/json');

			//var_dump($_POST); exit();

			if($_POST['RD_iptIdDocumento'] == '')
			{
				$error['RD_iptIdDocumento'] = 'No esta definido documento';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$tblFctDocumento = new Facturacion_Ds_FctDocumento();
			$tblFctDocumentoSerie = new Facturacion_Ds_FctDocumentoSerie();

			$fechaRegistro = new DateTime();

			$datosDocumento = [/*'doc_dos_id' => $idSerie,
												 'doc_dos_serie' => $nroSerie,*/
												 'doc_tim_id' => $_POST['RD_iptMoneda'],
												 'doc_tipo_cambio' => $_POST['RD_iptTipoCambio'],
												 'doc_cfs_id' => $_POST['RD_iptClasificacion'],
												 'doc_pcn_id' => $_POST['RD_iptPlanCuenta'] == '' ? NULL : $_POST['RD_iptPlanCuenta'],
												 'doc_cto_id' => $_POST['RD_iptTipoOperacion'],
												 'doc_comision' => $_POST['RD_iptComision'] == 1 ? 1 : 0,
												 //'doc_detraccion' => $_POST['RD_iptDetraccion'] == 1 ? 1 : 0,
												 'doc_orden_compra_nro' => $_POST['RD_iptNroOrden'],
												 'doc_nro_contenedor' => $_POST['RD_iptNroContenedor'],
												 'doc_condicion_venta' => $_POST['RD_iptCondicionVenta'],
												 'doc_peso_neto' => $_POST['RD_iptPesoNeto'] > 0 ? $_POST['RD_iptPesoNeto'] : 0.00,
												 'doc_peso_bruto' => $_POST['RD_iptPesoBruto'] > 0 ? $_POST['RD_iptPesoBruto'] : 0.00,
												 'doc_empaque' => $_POST['RD_iptEmpaque'],
												 'doc_vapor' => $_POST['RD_iptVapor'],
												 'doc_total_letra' => $_POST['RD_iptTotalLetras'],
												 'doc_observacion' => $_POST['RD_iptObservaciones'],
												];

			if($_POST['RD_iptNroSerie'] != '')
			{
				$rsDocumentoSerie = $tblFctDocumentoSerie->getRow(['dos_id' => $_POST['RD_iptNroSerie']]);

				if($rsDocumentoSerie !== FALSE)
				{
					/*$idSerie = $rsDocumentoSerie['dos_id'];
					$nroSerie = $rsDocumentoSerie['dos_serie'];*/

					$datosDocumento['doc_dos_id'] = $rsDocumentoSerie['dos_id'];
					$datosDocumento['doc_dos_serie'] = $rsDocumentoSerie['dos_serie'];
				}
				else
				{
					/*$idSerie = 0;
					$nroSerie = '';*/

					$datosDocumento['doc_dos_id'] = 0;
					$datosDocumento['doc_dos_serie'] = '';
				}
			}


			if($_POST['RD_iptFechaOrden'] != '')
			{
				$fechaOrdenCompra = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaOrden']);

				$datosDocumento['doc_orden_compra_fecha'] = $fechaOrdenCompra->format('Y-m-d');
			}
			else
			{
				$datosDocumento['doc_orden_compra_fecha'] = NULL;
			}

			if($_POST['RD_iptFechaEmbarque'] != '')
			{
				$fechaEmbarque = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaEmbarque']);

				$datosDocumento['doc_fecha_embarque'] = $fechaEmbarque->format('Y-m-d');
			}
			else
			{
				$datosDocumento['doc_fecha_embarque'] = NULL;
			}

      $datosDocumento['doc_codigo_local'] = (string)$_POST['RD_iptCodigoLocal'];

			if($_POST['RD_iptDocumentoAfectado'] != '')
			{
				$rsFctDocumentoAfectado = $tblFctDocumento->getRow(['doc_id' => $_POST['RD_iptDocumentoAfectado']]);

				if($rsFctDocumentoAfectado !== FALSE)
				{
					$datosDocumento['doc_cli_id'] = $rsFctDocumentoAfectado['doc_cli_id'];
					$datosDocumento['doc_cli_nombre'] = $rsFctDocumentoAfectado['doc_cli_nombre'];
					$datosDocumento['doc_cli_tdc_id'] = $rsFctDocumentoAfectado['doc_cli_tdc_id'];
					$datosDocumento['doc_cli_nro_documento'] = $rsFctDocumentoAfectado['doc_cli_nro_documento'];
					$datosDocumento['doc_cli_email'] = $rsFctDocumentoAfectado['doc_cli_email'];
					$datosDocumento['doc_cli_direccion'] = $rsFctDocumentoAfectado['doc_cli_direccion'];
					$datosDocumento['doc_doc_id_modifica'] = $_POST['RD_iptDocumentoAfectado'];
				}
			}

			if($_POST['RD_iptTipoNotaCredito'] != '')
			{
				$datosDocumento['doc_tnc_id'] = $_POST['RD_iptTipoNotaCredito'];
			}

			if($_POST['RD_iptTipoNotaDebito'] != '')
			{
				$datosDocumento['doc_tnd_id'] = $_POST['RD_iptTipoNotaDebito'];
			}

			if($_POST['RD_iptTipoOperacion'] == 24 || $_POST['RD_iptTipoOperacion'] == 25 || $_POST['RD_iptTipoOperacion'] == 26 || $_POST['RD_iptTipoOperacion'] == 27)
			{
				$datosDocumento['doc_detraccion'] = 1;

				if($_POST['RD_iptCodigoBienesServiciosDetraccion'] != '')
				{
					$tblFctCodigoBienServicio = new Facturacion_Ds_FctCodigoBienServicio();

					$rsFctCodigoBienServicio = $tblFctCodigoBienServicio->getRow(['cbs_id' => $_POST['RD_iptCodigoBienesServiciosDetraccion']]);

					$datosDocumento['doc_detraccion_cbs_id'] = $_POST['RD_iptCodigoBienesServiciosDetraccion'];
					$datosDocumento['doc_detraccion_codigo_bien_servicio'] = $rsFctCodigoBienServicio['cbs_codigo'];
				}
				else
				{
					$datosDocumento['doc_detraccion_cbs_id'] = NULL;
					$datosDocumento['doc_detraccion_codigo_bien_servicio'] = NULL;
				}

				$datosDocumento['doc_detraccion_porcentaje'] = ($_POST['RD_iptPorcentajeDetraccion'] != '') ? $_POST['RD_iptPorcentajeDetraccion'] : NULL;
				$datosDocumento['doc_detraccion_monto'] = ($_POST['RD_iptMontoDetraccion'] != '') ? $_POST['RD_iptMontoDetraccion'] : NULL;
				$datosDocumento['doc_detraccion_nro_cuenta'] = ($_POST['RD_iptNroCtaBancoNacion'] != '') ? $_POST['RD_iptNroCtaBancoNacion'] : NULL;
				$datosDocumento['doc_detraccion_matricula_embarcacion'] = ($_POST['RD_iptMatriculaEmbarcacion'] != '') ? $_POST['RD_iptMatriculaEmbarcacion'] : NULL;
				$datosDocumento['doc_detraccion_nombre_embarcacion'] = ($_POST['RD_iptNombreEmbarcacion'] != '') ? $_POST['RD_iptNombreEmbarcacion'] : NULL;
				$datosDocumento['doc_detraccion_descripcion_especie'] = ($_POST['RD_iptDescripcionEspecieVendida'] != '') ? $_POST['RD_iptDescripcionEspecieVendida'] : NULL;
				$datosDocumento['doc_detraccion_cantidad_especie'] = ($_POST['RD_iptCantidadEspecie'] != '') ? $_POST['RD_iptCantidadEspecie'] : NULL;

				if($_POST['RD_iptFechaDescarga'] != '')
				{
					$fechaDescarga = DateTime::createFromFormat('d/m/Y', $_POST['RD_iptFechaDescarga']);
					$datosDocumento['doc_detraccion_fecha_descarga'] = $fechaDescarga->format('Y-m-d');
				}
				else
				{
					$datosDocumento['doc_detraccion_fecha_descarga'] = NULL;
				}

				$datosDocumento['doc_detraccion_lugar_descarga'] = ($_POST['RD_iptLugarDescargaEspecie'] != '') ? $_POST['RD_iptLugarDescargaEspecie'] : NULL;
				$datosDocumento['doc_detraccion_ubigeo_punto_origen'] = ($_POST['RD_iptPuntoOrigenUbigeo'] != '') ? $_POST['RD_iptPuntoOrigenUbigeo'] : NULL;
				$datosDocumento['doc_detraccion_punto_origen'] = ($_POST['RD_iptPuntoOrigenDireccion'] != '') ? $_POST['RD_iptPuntoOrigenDireccion'] : NULL;
				$datosDocumento['doc_detraccion_ubigeo_punto_destino'] = ($_POST['RD_iptPuntoDestinoUbigeo'] != '') ? $_POST['RD_iptPuntoDestinoUbigeo'] : NULL;
				$datosDocumento['doc_detraccion_punto_destino'] = ($_POST['RD_iptPuntoDestinoDireccion'] != '') ? $_POST['RD_iptPuntoDestinoDireccion'] : NULL;
				$datosDocumento['doc_detraccion_detalle_viaje'] = ($_POST['RD_iptDetalleViaje'] != '') ? $_POST['RD_iptDetalleViaje'] : NULL;
				$datosDocumento['doc_detraccion_valref_servicio_transporte'] = ($_POST['RD_iptValorReferencialServicioTransporte'] != '') ? $_POST['RD_iptValorReferencialServicioTransporte'] : NULL;
				$datosDocumento['doc_detraccion_valref_carga_efectiva'] = ($_POST['RD_iptValorReferencialCargaEfectiva'] != '') ? $_POST['RD_iptValorReferencialCargaEfectiva'] : NULL;
				$datosDocumento['doc_detraccion_valref_carga_util_nominal'] = ($_POST['RD_iptValorReferencialCargaUtilNominal'] != '') ? $_POST['RD_iptValorReferencialCargaUtilNominal'] : NULL;
				$datosDocumento['doc_detraccion_configuracion_vehicular'] = ($_POST['RD_iptConfiguracionVehicular'] != '') ? $_POST['RD_iptConfiguracionVehicular'] : NULL;
				$datosDocumento['doc_detraccion_carga_util_tm'] = ($_POST['RD_iptCargaUtilVehiculo'] != '') ? $_POST['RD_iptCargaUtilVehiculo'] : NULL;
				$datosDocumento['doc_detraccion_carga_efectiva_tm'] = ($_POST['RD_iptCargaEfectivaVehiculo'] != '') ? $_POST['RD_iptCargaEfectivaVehiculo'] : NULL;
				$datosDocumento['doc_detraccion_valor_referencial_tm'] = ($_POST['RD_iptValorReferencialTm'] != '') ? $_POST['RD_iptValorReferencialTm'] : NULL;
			}
			else
			{
				$datosDocumento['doc_detraccion'] = 0;
				$datosDocumento['doc_detraccion_cbs_id'] = NULL;
				$datosDocumento['doc_detraccion_codigo_bien_servicio'] = NULL;
				$datosDocumento['doc_detraccion_porcentaje'] = NULL;
				$datosDocumento['doc_detraccion_monto'] = NULL;
				$datosDocumento['doc_detraccion_nro_cuenta'] = NULL;
				$datosDocumento['doc_detraccion_matricula_embarcacion'] = NULL;
				$datosDocumento['doc_detraccion_nombre_embarcacion'] = NULL;
				$datosDocumento['doc_detraccion_descripcion_especie'] = NULL;
				$datosDocumento['doc_detraccion_cantidad_especie'] = NULL;
				$datosDocumento['doc_detraccion_fecha_descarga'] = NULL;
				$datosDocumento['doc_detraccion_lugar_descarga'] = NULL;
				$datosDocumento['doc_detraccion_ubigeo_punto_origen'] = NULL;
				$datosDocumento['doc_detraccion_punto_origen'] = NULL;
				$datosDocumento['doc_detraccion_ubigeo_punto_destino'] = NULL;
				$datosDocumento['doc_detraccion_punto_destino'] = NULL;
				$datosDocumento['doc_detraccion_detalle_viaje'] = NULL;
				$datosDocumento['doc_detraccion_valref_servicio_transporte'] = NULL;
				$datosDocumento['doc_detraccion_valref_carga_efectiva'] = NULL;
				$datosDocumento['doc_detraccion_valref_carga_util_nominal'] = NULL;
				$datosDocumento['doc_detraccion_configuracion_vehicular'] = NULL;
				$datosDocumento['doc_detraccion_carga_util_tm'] = NULL;
				$datosDocumento['doc_detraccion_carga_efectiva_tm'] = NULL;
				$datosDocumento['doc_detraccion_valor_referencial_tm'] = NULL;
			}

			$tblFctDocumento->update($datosDocumento, ['conditions' => 'doc_id = ?', 'bind' => [$_POST['RD_iptIdDocumento']]]);

			$this->reCalculosTotales($_POST['RD_iptIdDocumento']);

			//registro sucesos
			global $scs;
			/*registrar suceso*/ //ojo con los datos de empresa y almacen
			$scs->registrarSuceso(MOD_FACTURACION, $_POST['RD_iptIdDocumento'], HITO_FCT_DOCUMENTO_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDocumento);

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}
	}
