<?php

use Greenter\Ws\Services\SoapClient;
use Greenter\Ws\Services\ConsultCdrService;

include LIB_ROOT.'/facturial/vendor/autoload.php';

	class Facturacion_Fe_Svc_Ws
	{
		public function ConfiguracionAgregarCliente()
		{
			echo Facturacion_Fe_Wgt_AgregarCliente::render();
		}

		public function ConfiguracionEditarCliente()
		{
			echo Facturacion_Fe_Wgt_AgregarCliente::render();
		}

		public function configuracionCambiarTipoDocumento()
		{
			echo Facturacion_Fe_Wgt_CambiarTipoDocumento::render();
		}

		public function listaClientesIdentificador()
		{
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$campo = $_GET['campo'];
			$valor = $_GET['valor'];
			
			if(strlen($valor) >= 3)
			{

				$tblCliente = new Fw_Ds_Ruc();

				$rsClientes = $tblCliente->getClientesCodigo($valor);

				echo $callback . '(' .json_encode($rsClientes) . ')';
			}
			else
			{
				echo $callback . '('.json_encode(array()) . ')';
			}
		}

		public function listaPlanCuentaIdentificador()
		{
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$campo = $_GET['campo'];
			$valor = $_GET['valor'];
			
			if(strlen($valor) >= 3)
			{

				$tblPlanCuenta = new Main_Ds_PlanCuentaNacional();

				$rsPlanCuentas = $tblPlanCuenta->getPlanCuentaCodigo($valor);

				echo $callback . '(' .json_encode($rsPlanCuentas) . ')';
			}
			else
			{
				echo $callback . '('.json_encode(array()) . ')';
			}
		}

		public function listaDocumentoIdentificador()
		{
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$idSerie = bmgPrm(3);
			$idMoneda = bmgPrm(4);
			$idCliente = bmgPrm(5);
			$esAnticipo = bmgPrm(6);

			$campo = $_GET['campo'];
			$valor = $_GET['valor'];
			
			if(strlen($valor) >= 3)
			{

				$tblFctDocumento = new Facturacion_Ds_FctDocumento();

				$rsFctDocumentos = $tblFctDocumento->getlistaDocumento($valor, $idSerie, $idMoneda, $idCliente, $esAnticipo);

				echo $callback . '(' .json_encode($rsFctDocumentos) . ')';
			}
			else
			{
				echo $callback . '('.json_encode(array()) . ')';
			}
		}

		public function listaCodigoSunatIdentificador()
		{
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$idSerie = bmgPrm(3);
			$idMoneda = bmgPrm(4);
			$idCliente = bmgPrm(5);
			$esAnticipo = bmgPrm(6);

			$campo = $_GET['campo'];
			$valor = $_GET['valor'];
			
			if(strlen($valor) >= 3)
			{

				$tblFctCodigoProductoSunat = new Facturacion_Ds_FctCodigoProductoSunat();

				$rsFctCodigoProdcutosSunat = $tblFctCodigoProductoSunat->getlistaCodigos($valor);

				echo $callback . '(' .json_encode($rsFctCodigoProdcutosSunat) . ')';
			}
			else
			{
				echo $callback . '('.json_encode(array()) . ')';
			}
		}

		public function configuracionEnviarDocumento()
		{
			echo Facturacion_Fe_Wgt_EnviarDocumento::render();
		}

		public function configuracionConsultarDocumento()
		{
			echo Facturacion_Fe_Wgt_ConsultarDocumento::render();
		}

		public function generarDocumentoXmlZip()
		{
			header('Content-Type: application/json');

			$idDocumento = $_POST['idDocumento'];

			$status = 1;

			if($idDocumento != '')
			{
				$status = 2;

				$tblFctDocumento = new Facturacion_Ds_FctDocumento();

				$rsFctDocumento = $tblFctDocumento->getDocumento($idDocumento);

				if($rsFctDocumento !== FALSE)
				{
					$idEmpresa = $rsFctDocumento['doc_emp_id'];

					//validar si esta definido todo lo necesario para generar y firmar los documentos
					if(defined('RUC_EMP_'.$idEmpresa) && defined('CERT_PRIVATE_PFX_EMP_'.$idEmpresa) && defined('CERT_PRIVATE_PSS_EMP_'.$idEmpresa) && defined('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) && defined('DIR_FACTURACION_EMP_RESP_'.$idEmpresa) && defined('SUNAT_USER_EMP_'.$idEmpresa) && defined('SUNAT_PASS_EMP_'.$idEmpresa))
					{
						$tblEmpresa = new Empresas_Ds_Empresa();

						$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsFctDocumento['doc_emp_id']]);

						if($rsFctDocumento['tdd_codigo'] == SUNAT_COD_FACTURA)
						{
							$SntDocumento = new Facturial\Invoice\DOCFactura();
						}
						elseif($rsFctDocumento['tdd_codigo'] == SUNAT_COD_BOLETA)
						{
							$SntDocumento = new Facturial\Invoice\DOCBoleta();
						}
						elseif($rsFctDocumento['tdd_codigo'] == SUNAT_COD_NOTA_CREDITO)
						{
							$SntDocumento = new Facturial\Invoice\DOCNotaCredito();
						}
						elseif($rsFctDocumento['tdd_codigo'] == SUNAT_COD_NOTA_DEBITO)
						{
							$SntDocumento = new Facturial\Invoice\DOCNotaDebito();
						}

						$infoDocumento =['fecha_emision' => $rsFctDocumento['doc_fecha_emision'],
						                 'moneda_codigo' => $rsFctDocumento['tim_codigo'],
						                 'documento_nro' => $rsFctDocumento['doc_serie_codigo'],
						                 'importe_total_venta' => $rsFctDocumento['doc_total']];

						//agregado para OrderReference
						if($rsFctDocumento['doc_orden_compra_nro'] != '')
						{
							$infoDocumento['orden_referencia'] = $rsFctDocumento['doc_orden_compra_nro'];
						}

						if($rsFctDocumento['tdd_codigo'] == SUNAT_COD_NOTA_CREDITO)
						{
							$rsFctDocumentoAfectado = $tblFctDocumento->getRow(['doc_id' => $rsFctDocumento['doc_doc_id_modifica']]);

							if($rsFctDocumentoAfectado !== FALSE)
							{
								$tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();
								$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();

								$rsFctTipoNotaCredito = $tblFctTipoNotaCredito->getRow(['tnc_id' => $rsFctDocumento['doc_tnc_id']]);
								$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdd_id' => $rsFctDocumentoAfectado['doc_tdd_id']]);

								$infoDocumento['referencia'] = ['documento_tipo' => $rsFctTipoDocumento['tdd_codigo'],
																								'documento_nro' => $rsFctDocumentoAfectado['doc_serie_codigo'],
																								'documento_codigo' => $rsFctTipoNotaCredito['tnc_codigo'],
																								'documento_descripcion' => $rsFctTipoNotaCredito['tnc_descripcion']];
							}
						}

						if($rsFctDocumento['tdd_codigo'] == SUNAT_COD_NOTA_DEBITO)
						{
							$rsFctDocumentoAfectado = $tblFctDocumento->getRow(['doc_id' => $rsFctDocumento['doc_doc_id_modifica']]);

							if($rsFctDocumentoAfectado !== FALSE)
							{
								$tblFctTipoNotaDebito = new Facturacion_Ds_FctTipoNotaDebito();
								$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();

								$rsFctTipoNotaDebito = $tblFctTipoNotaDebito->getRow(['tnd_id' => $rsFctDocumento['doc_tnd_id']]);
								$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdd_id' => $rsFctDocumentoAfectado['doc_tdd_id']]);

								$infoDocumento['referencia'] = ['documento_tipo' => $rsFctTipoDocumento['tdd_codigo'],
																								'documento_nro' => $rsFctDocumentoAfectado['doc_serie_codigo'],
																								'documento_codigo' => $rsFctTipoNotaDebito['tnd_codigo'],
																								'documento_descripcion' => $rsFctTipoNotaDebito['tnd_descripcion']];
							}
						}

						$SntDocumento->setDocumento($infoDocumento);

						$SntDocumento->setEmisor(['razon_social' => ['id' => '6', // tdc_codigo de la tabla ws_fct_tipo_documento_identidad
						                                             'ruc' => $rsEmpresa['emp_ruc'],
						                                             'nombre' => $rsEmpresa['emp_razon_social']],
																      'nombre_comercial' => $rsEmpresa['emp_razon_social'],
																      'domicilio_fiscal' => ['id' => $rsEmpresa['emp_ubigeo'],
																                             'direccion' => $rsEmpresa['emp_direccion'],
																                             'urbanizacion' => $rsEmpresa['emp_urbanizacion'],
																                             'provincia' => $rsEmpresa['emp_provincia'],
																                             'departamento' => $rsEmpresa['emp_departamento'],
																                             'distrito' => $rsEmpresa['emp_distrito'],
																                             'pais' => $rsEmpresa['emp_pais_iso']]]);
					
						$SntDocumento->setCliente(['razon_social' => ['id' => $rsFctDocumento['tdc_codigo'],
	                                             						'ruc' => $rsFctDocumento['tdc_id'] == 1 ? '-' : $rsFctDocumento ['doc_cli_nro_documento'], // cuando es 1 es por es no domiciliado "Exportación"
	                                             						'nombre' => $rsFctDocumento['doc_cli_nombre']]]);
					
						//agregado para guias y otros documentos
						if(count($rsFctDocumento['guias']) > 0)
						{
							foreach ($rsFctDocumento['guias'] as $guia)
							{
								if($guia['dog_tipo'] == FCT_ID_GUIA_REMITENTE)
								{
									$infoGuiaRemision[] = ['guia_nro' => $guia['dog_serie'], 'guia_tipo' => '09']; // 09 id catálogo 01 sunat
								}
								
								if($guia['dog_tipo'] == FCT_ID_GUIA_TRANSPORTISTA)
								{
									$infoGuiaRemision[] = ['guia_nro' => $guia['dog_serie'], 'guia_tipo' => '56']; // 09 id catálogo 01 sunat
								}
								
								if($guia['dog_tipo'] == FCT_ID_OTRO_DOCUMENTO)
								{
									$infoOtroDocumento[] = ['documento_nro' => $guia['dog_serie'], 'documento_tipo' => '99']; // 09 id catálogo 01 sunat
								}
							}

							if(count($infoGuiaRemision) > 0)
							{
								$SntDocumento->setDocumentoGuiaRemision($infoGuiaRemision);
							}

							if(count($infoOtroDocumento) > 0)
							{
								$SntDocumento->setDocumentoOtroDocumento($infoOtroDocumento);
							}
						}

						if(count($rsFctDocumento['detalle']) > 0)
						{
							foreach($rsFctDocumento['detalle'] as $key => $item)
							{
								$SntDocumento->setDocumentoDetalleItem(['nro_orden' => $key + 1,
								                                       'unidad_medida' => $item['tun_codigo'],
								                                       'cantidad' => ftnFormatDecimal($item['dod_cantidad'], 3),
								                                       'producto_codigo' => $item['dod_art_codigo'],
								                                       'producto_descripcion' => $item['dod_art_descripcion'],
								                                       'moneda_codigo' => $rsFctDocumento['tim_codigo'],
								                                       'valor_unitario' => ftnFormatDecimal($item['dod_valor_unitario']), //Valor del item sin incluir ningun tipo de tributo ni cargos globales
								                                       'precio_venta_codigo' => '01', //Código 01 por defecto según manual SUNAT //OJO esto puede variar
								                                       'precio_venta' => ftnFormatDecimal($item['dod_sub_total']), //valor total del item incluidos los tributos y/o descuentos por item
								                                       'valor_referencial_codigo' => '', //código 02 Valor referencial unitario en operaciones no onerosas
								                                       'valor_referencial' => '', //Valor referencial unitario por ítem en operaciones no onerosas
								                                       'valor_venta' => $item['dod_total'], //Valor de la (cantidad x valor_unitario) - descuentos "de existir" **no incluye tributos ni descuentos globales o cargos
								                                       'igv_valor' => $item['dod_igv'], //valor de 18% del valor de venta
								                                       'igv_afectacion_codigo' => $item['tai_codigo'], //Afectación al IGV
								                                       'igv_codigo' => '1000', //Código del tributo **Para el caso según el manual usar 1000
								                                       'igv_nombre' => 'IGV', //Nombre del tributo **Para el caso según el manual usar IGV
								                                       'igv_codigo_internacional' => 'VAT', //Código internacional del tributo ** Para el caso según el manual usar VAT
								                                       /*'isc_valor' => '',
								                                       'isc_tipo' => '', //Tipo del sistema ISC
								                                       'isc_codigo' => '2000', //Código del tributo **Para el caso según el manual usar 2000
								                                       'isc_nombre' => 'ISC', //Nombre del tributo **Para el caso según el manual usar ISC
								                                       'isc_codigo_internacional' => 'EXC'*/]);
							}
						}

						//Sumatoria IGV
				    $SntDocumento->setDocumentoTributo(['moneda_codigo' => $rsFctDocumento['tim_codigo'],
							                                  'tributo_codigo' => '1000',
							                                  'tributo_nombre' => 'IGV',
							                                  'tributo_codigo_internacional' => 'VAT',
							                                  'valor' => $rsFctDocumento['doc_igv']]);

				    //PARA LA LISTA DE ws_fct_otro_concepto_tributario
					  //Total valor de venta - operaciones gravadas
				    if($rsFctDocumento['doc_total_gravadas'] > 0)
				    {
					    $SntDocumento->setDocumentoOtroTributo(['moneda_codigo' => $rsFctDocumento['tim_codigo'],
					                                       			'tributo_codigo' => '1001',
					                                       			'tributo_monto' => $rsFctDocumento['doc_total_gravadas']]);
				    }
				    
				    //Total valor de venta - operaciones inafectas
				    if($rsFctDocumento['doc_total_inafectas'] > 0)
				    {
				    	$SntDocumento->setDocumentoOtroTributo(['moneda_codigo' => $rsFctDocumento['tim_codigo'],
				      	                                 			'tributo_codigo' => '1002',
				        	                               			'tributo_monto' => $rsFctDocumento['doc_total_inafectas']]);
				    }
				    
				    //Total valor de venta - operaciones exoneradas
				    if($rsFctDocumento['doc_total_exoneradas'] > 0)
				    {
					    $SntDocumento->setDocumentoOtroTributo(['moneda_codigo' => $rsFctDocumento['tim_codigo'],
							                                        'tributo_codigo' => '1003',
							                                        'tributo_monto' => $rsFctDocumento['doc_total_exoneradas']]);
				    }
				    
				    //Total valor de venta - operaciones gratuitas
				    if($rsFctDocumento['doc_total_gratuitas'] > 0)
				    {
					    $SntDocumento->setDocumentoOtroTributo(['moneda_codigo' => $rsFctDocumento['tim_codigo'],
						                                          'tributo_codigo' => '1004',
						                                          'tributo_monto' => $rsFctDocumento['doc_total_gratuitas']]);
				    }

				    //Total Descuentos
				    if($rsFctDocumento['doc_dscto_total'] > 0)
				    {
					    $SntDocumento->setDocumentoOtroTributo(['moneda_codigo' => $rsFctDocumento['tim_codigo'],
							                                        'tributo_codigo' => '2005',
							                                        'tributo_monto' => $rsFctDocumento['doc_dscto_total']]);
				    }

				    //Cuanto tiene detracción
				    if($rsFctDocumento['doc_detraccion'] == 1)
				    {
				    	$SntDocumento->setDocumentoOtroTributo(['moneda_codigo' => $rsFctDocumento['tim_codigo'],
				    																					'tributo_codigo' => '2003',
				    																					'tributo_monto' => $rsFctDocumento['doc_detraccion_monto'],
				    																					'tributo_porcentaje' => $rsFctDocumento['doc_detraccion_procentaje'] != '' ? $rsFctDocumento['doc_detraccion_procentaje'] . '' : '',
				    																					'tributo_referencia' => $rsFctDocumento['doc_detraccion_valor_referencial'] > 0 ? $rsFctDocumento['doc_detraccion_valor_referencial'] : '']);
				    }
	   	
					  //PARA LA LISTA DE ws_fct_elemento_adicional_factura_boleta			    
					  $SntDocumento->setDocumentoLeyendaItem(['leyenda_codigo' => '1000',
		                                       					'leyenda_descripcion' => $rsFctDocumento['doc_total_letra']]);
				   

				    if($rsFctDocumento['doc_detraccion'] == 1)
				    {
					    //Detracción: doc_detraccion_codigo_bien_servicio
					    if($rsFctDocumento['doc_detraccion_codigo_bien_servicio'] != '')
					    {
						    $SntDocumento->setDocumentoLeyendaItem(['leyenda_codigo' => '3000',
			                                       						'leyenda_descripcion' => $rsFctDocumento['doc_detraccion_codigo_bien_servicio']]);
					    }
					    
					    //Detracción: doc_detraccion_nro_cuenta
					    if($rsFctDocumento['doc_detraccion_nro_cuenta'] != '')
					    {
						    $SntDocumento->setDocumentoLeyendaItem(['leyenda_codigo' => '3001',
			                                       						'leyenda_descripcion' => $rsFctDocumento['doc_detraccion_nro_cuenta']]);
					    }

					    //Detracción: doc_detraccion_embarcacion
					    if($rsFctDocumento['doc_detraccion_embarcacion'] != '')
					    {
						    $SntDocumento->setDocumentoLeyendaItem(['leyenda_codigo' => '3002',
			                                       						'leyenda_descripcion' => $rsFctDocumento['doc_detraccion_embarcacion']]);
					    }
					    
					    //Detracción: doc_detraccion_tipo_cantidad_especie
					    if($rsFctDocumento['doc_detraccion_tipo_cantidad_especie'] != '')
					    {
						    $SntDocumento->setDocumentoLeyendaItem(['leyenda_codigo' => '3003',
			                                       						'leyenda_descripcion' => $rsFctDocumento['doc_detraccion_tipo_cantidad_especie']]);
					    }

					    //Detracción: doc_detraccion_lugar_descarga
					    if($rsFctDocumento['doc_detraccion_lugar_descarga'] != '')
					    {
						    $SntDocumento->setDocumentoLeyendaItem(['leyenda_codigo' => '3004',
			                                       						'leyenda_descripcion' => $rsFctDocumento['doc_detraccion_lugar_descarga']]);
					    }

					    //Detracción: doc_detraccion_fecha_descarga
					    if($rsFctDocumento['doc_detraccion_fecha_descarga'] != '')
					    {
						    $SntDocumento->setDocumentoLeyendaItem(['leyenda_codigo' => '3005',
			                                       						'leyenda_descripcion' => $rsFctDocumento['doc_detraccion_fecha_descarga']]);
					    }

					    //Detracción: doc_detraccion_nro_mtc
					    if($rsFctDocumento['doc_detraccion_nro_mtc'] != '')
					    {
						    $SntDocumento->setDocumentoLeyendaItem(['leyenda_codigo' => '3006',
			                                       						'leyenda_descripcion' => $rsFctDocumento['doc_detraccion_nro_mtc']]);
					    }

					    //Detracción: doc_detraccion_configuracion_vehicular
					    if($rsFctDocumento['doc_detraccion_configuracion_vehicular'] != '')
					    {
						    $SntDocumento->setDocumentoLeyendaItem(['leyenda_codigo' => '3007',
			                                       						'leyenda_descripcion' => $rsFctDocumento['doc_detraccion_configuracion_vehicular']]);
					    }

					    //Detracción: doc_detraccion_punto_origen
					    if($rsFctDocumento['doc_detraccion_punto_origen'] != '')
					    {
						    $SntDocumento->setDocumentoLeyendaItem(['leyenda_codigo' => '3008',
			                                       						'leyenda_descripcion' => $rsFctDocumento['doc_detraccion_punto_origen']]);
					    }

					    //Detracción: doc_detraccion_punto_destino
					    if($rsFctDocumento['doc_detraccion_punto_destino'] != '')
					    {
						    $SntDocumento->setDocumentoLeyendaItem(['leyenda_codigo' => '3009',
			                                       						'leyenda_descripcion' => $rsFctDocumento['doc_detraccion_punto_destino']]);
					    }
				    }
						
						$strXML = $SntDocumento->getXML();

						if($strXML !== FALSE)
						{
							//ojo en esta parte
							$datos = ['url_private_key' => constant('CERT_PRIVATE_PFX_EMP_'.$idEmpresa),
					              //'url_public_key'  => $certPublic,
					              'es_pfx'          => true,
					              'pass_pfx'        => constant('CERT_PRIVATE_PSS_EMP_'.$idEmpresa),
					              'dir_name'        => constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa),
					              'file_name'       => $rsEmpresa['emp_ruc'].'-'.$rsFctDocumento['tdd_codigo'].'-'.$rsFctDocumento['doc_serie_codigo'],
					              'str_xml'         => $strXML
					             ];
					    
					    $certificador = new Facturial\Invoice\Certificador($datos);
					    
					    $result = $certificador->generar();

					    if($result['status'] == 2)
					    {
					    	$status = 2;

					    	$datosDocumento = ['doc_nombre_archivo' => $rsEmpresa['emp_ruc'].'-'.$rsFctDocumento['tdd_codigo'].'-'.$rsFctDocumento['doc_serie_codigo']];

					    	$tblFctDocumento->update($datosDocumento, ['conditions' => 'doc_id = ?', 'bind' => [$idDocumento]]);

					    	$fechaRegistro = new DateTime();

					    	$tblFctDocumentoCertificacion = new Facturacion_Ds_FctDocumentoCertificacion();

					    	$datosDocumentoCertificacion = ['dcr_emp_id' => $rsEmpresa['emp_id'],
					    																	'dcr_doc_id' => $idDocumento,
					    																	'dcr_nombre_archivo' => $rsEmpresa['emp_ruc'].'-'.$rsFctDocumento['tdd_codigo'].'-'.$rsFctDocumento['doc_serie_codigo'],
					    																	'dcr_dir_xml' => $result['data']['dir_xml'],
					    																	'dcr_dir_zip' => $result['data']['dir_zip'],
					    																	'dcr_fecha_registro' => $fechaRegistro->format('Y-m-d'),
					    																	'dcr_hora_registro' => $fechaRegistro->format('H:i:s'),
					    																	'dcr_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id'],
					    																	'dcr_signature_value' => $result['data']['signatureValue'],
					    																	'dcr_digest_value' => $result['data']['digestValue'],
					    																	'dcr_xml_plain' => $strXML];

					    	$tblFctDocumentoCertificacion->insert($datosDocumentoCertificacion);


		    				//crear PDF del comprobante de pago
		    				Facturacion_Fe_Wgt_PdfDocumento::render($rsFctDocumento['doc_id']);

					    	$volt= new Volt();

						    $volt->test_the_if = true;

						    $volt->nombreArchivo = $rsEmpresa['emp_ruc'].'-'.$rsFctDocumento['tdd_codigo'].'-'.$rsFctDocumento['doc_serie_codigo'];
						    $volt->idEmpresa = $rsEmpresa['emp_id'];

						    $data= $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_certificacion.tpl');
					    }
					    else
					    {
					    	$data = print_r($result['error'], true);
					    	//$data = $result['error'];
					    }
						}
						else
						{
							$data = print_r($SntDocumento->getErrores(), true);					    
							//$data = $SntDocumento->getErrores();
						}
					}
					else
					{
						$data = 'No estan definidos los datos necesarios para el proceso.';
					}
				}
				else
				{
					$data = 'No esta Definido el documento';
				}
			}
			else
			{
				$data = 'No esta Definido el documento';
			}


			$response = ['status' => $status, 'data' => $data];

			echo json_encode($response);

			exit();
		}

		public function enviarDocumentoXmlZip()
		{
			//global $PATHS;

			header('Content-Type: application/json');

			$idDocumento = $_POST['idDocumento'];

			$status = 1;


			if($idDocumento != '')
			{
				$tblFctDocumento = new Facturacion_Ds_FctDocumento();

				$rsFctDocumento = $tblFctDocumento->getRow(['doc_id' => $idDocumento, 'doc_estado' => 3]); //Estado:3 cuando esta aprobado

				if($rsFctDocumento !== FALSE)
				{
					$idEmpresa = $rsFctDocumento['doc_emp_id'];

					//validar si esta definido todo lo necesario para generar y firmar los documentos
					if(defined('RUC_EMP_'.$idEmpresa) && defined('CERT_PRIVATE_PFX_EMP_'.$idEmpresa) && defined('CERT_PRIVATE_PSS_EMP_'.$idEmpresa) && defined('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) && defined('DIR_FACTURACION_EMP_RESP_'.$idEmpresa) && defined('SUNAT_USER_EMP_'.$idEmpresa) && defined('SUNAT_PASS_EMP_'.$idEmpresa))
					{
						$xmlService = new \Sabre\Xml\Service();
				    $xmlService->namespaceMap = ['http://schemas.xmlsoap.org/soap/envelope/' => 'soapenv',
				                                 'http://service.sunat.gob.pe' => 'ser',
				                                 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd' => 'wsse'];

				    $feedSoapContent = (new Facturial\Invoice\FeedSoapContent())
				                            ->setMethod(SUNAT_METHOD_SENDBILL) 
				                            ->setUserName(constant('RUC_EMP_'.$idEmpresa).constant('SUNAT_USER_EMP_'.$idEmpresa))
				                            ->setPassword(constant('SUNAT_PASS_EMP_'.$idEmpresa))
				                            ->setFileName($rsFctDocumento['doc_nombre_archivo'].'.zip')
				                            ->setContentFile(base64_encode(file_get_contents(constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa).DS.$rsFctDocumento['doc_nombre_archivo'].'.zip')));


				    $strXML = $xmlService->write('soapenv:Envelope',$feedSoapContent);
				    //var_dump($strXML); exit();
				    /*$soapCliente = new Facturial\Invoice\FeedSoap(SUNAT_URL_WEBSERVICES, ['trace' => 1, 'exceptions' => 0], $strXML);			    
				    $soapCliente->__soapCall(SUNAT_METHOD_SENDBILL, array());			    
				    $xmlResponse = $soapCliente->getLastReponse();*/

				    $client = new GuzzleHttp\Client([
				    	'headers' => [
				    		'SOAPAction' => 'http://service.sunat.gob.pe/'.SUNAT_METHOD_SENDBILL,
				    		'Content-Type'     => 'text/xml'
				    			]
				    		]
				    	);
				    
				    $stream = GuzzleHttp\Psr7\stream_for($strXML);

						$response = $client->request('POST', SUNAT_URL_WEBSERVICES_POST, ['body' => $stream]);
						
						$xmlResponse = (string)$response->getBody();
				    
				    if($xmlResponse != '')
				    {
				    	$tblFctDocumentoSunat = new Facturacion_Ds_FctDocumentoSunat();

					    $fechaRegistro = new DateTime();

					    $datosDocumentoSunat = ['dsu_emp_id' => $rsFctDocumento['doc_emp_id'],
					    												'dsu_doc_id' => $rsFctDocumento['doc_id'],
					    												'dsu_fecha_envio' => $fechaRegistro->format('Y-m-d'),
					    												'dsu_hora_envio' => $fechaRegistro->format('H:i:s'),
					    												'dsu_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
					    												'dsu_estado' => 0, //enviado
					    												'dsu_response' => $xmlResponse];

					    $idDocumentoSunat = $tblFctDocumentoSunat->insert($datosDocumentoSunat);	

					    /*$service = new Sabre\Xml\Service();
					    //$arrayResponse = $service->parse($xmlResponse);
					    //var_dump($arrayResponse);
					    if(SUNAT_SEND_PRODUCCION_MODE)
					    {
					      $contenidoResponse = $arrayResponse[0]['value'][0]['value'][0]['value'];
					    }
					    else
					    {
					      $contenidoResponse = $arrayResponse[1]['value'][0]['value'][0]['value'];  
					    }*/


						  $domResponse = new DOMDocument();
							$domResponse->loadXML( $xmlResponse  );

					    $faultCode = $domResponse->getElementsByTagName( "faultcode" );

					    if ($faultCode->length > 0) 
							{
								$data = $domResponse->getElementsByTagName("faultstring")->item(0)->nodeValue;
							}
							else
							{
								$contenidoResponse = $domResponse->getElementsByTagName( "applicationResponse" )->item(0)->nodeValue;

						    $datosDocumento = [];
						    $datosDocumentoSunat = [];

						    if($contenidoResponse != '')
						    {
						      $decode = base64_decode($contenidoResponse, true);

						      if($decode === FALSE)
						      {
						      	$data = 'El envío generó una EXCEPCION:' . $contenidoResponse;

						      	$datosDocumento['doc_estado_sunat'] = 1; // enviado pero con excepciones
						      	$datosDocumentoSunat['dsu_estado'] = 1; // enviado pero con excepciones
						      }
						      else
						      {
						      	$datosDocumento['doc_estado_sunat'] = 4; // enviado correctamente
						      	$datosDocumentoSunat['dsu_estado'] = 4; // enviado correctamente

						      	$status = 2;

						      	file_put_contents(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.zip', $decode);

						      	if(file_exists(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.zip'))
						      	{
						      		$zip = new ZipArchive;

						      		if($zip->open(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.zip') === TRUE)
						      		{
						      			$zip->extractTo(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS);
		    								$zip->close();

		    								if(file_exists(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.xml'))
		    								{
		    									$xmlCDR = file_get_contents(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.xml');

		    									$datosDocumentoSunat['dsu_response_cdr'] = $xmlCDR;

		    									//$service = new Sabre\Xml\Service();
		    									//$arrayCDR = $service->parse($xmlCDR);

		    									$xmlNodeCDR = simplexml_load_string($xmlCDR);

		    									//if($arrayCDR != '')
		    									if($xmlNodeCDR !== false)
		    									{
		    										/*if(SUNAT_SEND_PRODUCCION_MODE)
		    										{
		    											$stractCDR = $arrayCDR[11]['value'][0]['value']; //cuando es modo produccion
		    										}
		    										else
		    										{
		    											$stractCDR = $arrayCDR[9]['value'][0]['value']; //cuando es modo prueba 
		    										}

		    										$datosCDR = ['documento' => $stractCDR[0]['value'],
		    																 'codigo' => $stractCDR[1]['value'],
		    																 'descripcion' => $stractCDR[2]['value']];

		    										$codigoError = (int)$stractCDR[1]['value'];*/

		    										$ublCDRRreader = new XmlPathReader($xmlNodeCDR);
			
												    $CDRDocumentoReferencia = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-ref-id']);
												    $CDRCodigoRespuesta = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-codigo']);
												    $CDRDescripcionDespuesta = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-descripcion']);
												    
												    
												    $datosCDR = ['documento' => $CDRDocumentoReferencia,
		    																 'codigo' => $CDRCodigoRespuesta,
		    																 'descripcion' => $CDRDescripcionDespuesta];
		    										
		    										$datosDocumentoSunat['dsu_cdr_respuesta_codigo'] = $CDRCodigoRespuesta;
		    										$datosDocumentoSunat['dsu_cdr_respuesta_descripcion'] = $CDRDescripcionDespuesta;

		    										if($CDRCodigoRespuesta == 0)
		    										{
		    											$datosDocumento['doc_estado_sunat'] = 4; // enviado correctamente
						      						$datosDocumentoSunat['dsu_estado'] = 4; // enviado correctamente
		    										}
		    										if($CDRCodigoRespuesta >= 2000 && $CDRCodigoRespuesta <= 3999)
		    										{
		    											$datosDocumento['doc_estado_sunat'] = 2; // enviado con errores
						      						$datosDocumentoSunat['dsu_estado'] = 2; // enviado con errores
		    										}
		    										elseif($CDRCodigoRespuesta >= 4000)
		    										{    											
		    											$datosDocumento['doc_estado_sunat'] = 3; // enviado con observaciones
						      						$datosDocumentoSunat['dsu_estado'] = 3; // enviado con observaciones
		    										}
		    									}

		    									$datosDocumentoSunat['dsu_nombre_archivo'] = $rsFctDocumento['doc_nombre_archivo']; // enviado con observaciones

		    									$volt = new Volt();

											    $volt->test_the_if = true;

											    $volt->datosCDR = $datosCDR;

											    $volt->nombreArchivo = 'R-'.$rsFctDocumento['doc_nombre_archivo'];
											    $volt->idEmpresa = $rsFctDocumento['doc_emp_id'];

											    $data= $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_envio.tpl');
		    								}
						      		}
						      	}

						      	$tblFctDocumento->update($datosDocumento, ['conditions' => 'doc_id = ?', 'bind' => [$idDocumento]]);
						      	$tblFctDocumentoSunat->update($datosDocumentoSunat, ['conditions' => 'dsu_id = ?', 'bind' => [$idDocumentoSunat]]);

						      	//$data = 'El archivo a sido enviado correctamente';
						      }
						    }
						    else
						    {
						    	$data = 'No se a podido procesar la respuesta del envio Nro:' . $idDocumentoSunat;
						    }							
							}
				    }
				    else
				    {
				    	$data = 'No hubo una respuesta satisfactoria del envio del zip';
				    }
			  	}
			  	else
			  	{
			  		$data = 'No estan definidos los datos necesarios para el proceso.';
			  	}
				}
				else
				{
					$data = 'No esta definido el documento';
				}
			}
			else
			{
				$data = 'No esta definido el Documento';
			}

			$response = ['status' => $status, 'data' => $data];

			echo json_encode($response);

			exit();
		}

		public function consultarCdrOse()
		{
			header('Content-Type: application/json');
	
			/*$rucEmisor = '20600866932';
			$tipoDocumento = '01';
			$serie = 'F001';
			$correlativo = '00000617';
			$idEmpresa = 31;*/
	
			/*if(file_exists(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa) . '/' . 'R-20600866932-01-F001-00000617' . '.zip'))
			{
				header('Content-Description: File Transfer');
				header('Content-Type: application/octet-stream');
				header('Content-Disposition: attachment; filename="'.'R-20600866932-01-F001-00000617' . '.zip"');
				header('Content-Transfer-Encoding: binary');
				header('Cache-Control: must-revalidate');
				header('Content-Length: '.filesize(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa) . '/' . 'R-20600866932-01-F001-00000617' . '.zip'));
				//ob_clean();
				//flush();
				    
				try{
					$page = file_get_contents(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa) . '/' . 'R-20600866932-01-F001-00000617' . '.zip');
					echo $page;
					header('Set-Cookie: fileDownload=true; path=/');
				}catch(Exception $e){
					header('Set-Cookie: fileDownload=false; path=/');	
				}
				exit();
			}
			else
			{
				echo 'fallo';
			}*/
			
			/*$ws = new SoapClient('https://ose.efact.pe/ol-ti-itcpe/billService?wsdl');
	
			$ws->setCredentials(constant('RUC_EMP_'.$idEmpresa), constant('EFACT_PASS_EMP_PRODUCCION_'.$idEmpresa)); // $ruc, 'Hv1MIpC21N'
	
			$service = new ConsultCdrService();
			$service->setClient($ws);
	
			$result = $service->getStatusCdrOse($rucEmisor, $tipoDocumento, $serie, $correlativo);
			//print_r($result); exit();
	
			if($result->isSuccess())
			{
				$cdr = $result->getCdrResponse();
	
				$zipCdr = $result->getCdrZip();
				//print_r($zipCdr); exit();
				$codigoRespuesta = $cdr->getCode();
				$descripcionRespuesta = $cdr->getDescription();
	
				file_put_contents(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.'20600866932-01-F001-00000617'.'.zip', $zipCdr);
			}*/
			
	  	}

		public function consultarCdr() //código en proceso
		{
			header('Content-Type: application/json');

			$idDocumento = $_POST['idDocumento'];

			$status = 1;

			if($idDocumento != '')
			{
				$tblFctDocumento = new Facturacion_Ds_FctDocumento();

				$rsFctDocumento = $tblFctDocumento->getRow(['doc_id' => $idDocumento, 'doc_estado' => 3]); //Estado:3 cuando esta aprobado

				if($rsFctDocumento !== FALSE)
				{
					$idEmpresa = $rsFctDocumento['doc_emp_id'];

					//validar si esta definido todo lo necesario para generar y firmar los documentos
					if(defined('RUC_EMP_'.$idEmpresa) && defined('CERT_PRIVATE_PFX_EMP_'.$idEmpresa) && defined('CERT_PRIVATE_PSS_EMP_'.$idEmpresa) && defined('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) && defined('DIR_FACTURACION_EMP_RESP_'.$idEmpresa) && defined('SUNAT_USER_EMP_'.$idEmpresa) && defined('SUNAT_PASS_EMP_'.$idEmpresa))
					{
						$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();

						$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdd_id' => $rsFctDocumento['doc_tdd_id']]);

						$xmlService = new \Sabre\Xml\Service();
				    $xmlService->namespaceMap = ['http://schemas.xmlsoap.org/soap/envelope/' => 'SOAP-ENV',
				                                 'http://schemas.xmlsoap.org/soap/encoding/' => 'SOAP-ENC',
				                                 'http://www.w3.org/2001/XMLSchema-instance' => 'xsi',
				                                 'http://www.w3.org/2001/XMLSchema' => 'xsd',
				                                 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd' => 'wsse'];

				    $feedSoapConsult = (new Facturial\Invoice\FeedSoapConsult())
				                            ->setUserName(constant('RUC_EMP_'.$idEmpresa).constant('SUNAT_USER_EMP_'.$idEmpresa))
				                            ->setPassword(constant('SUNAT_PASS_EMP_'.$idEmpresa))
				                            ->setRucComprobante(constant('RUC_EMP_'.$idEmpresa))
				                            ->setTipoComprobante($rsFctTipoDocumento['tdd_codigo'])
				                            ->setSerieComprobante($rsFctDocumento['doc_dos_serie'])
				                            ->setNumeroComprobante($rsFctDocumento['doc_codigo']);

				    $strXML = $xmlService->write('SOAP-ENV:Envelope',$feedSoapConsult);
				   
				    $client = new GuzzleHttp\Client([
				    	'headers' => [
				    		'SOAPAction' => 'http://service.sunat.gob.pe/getStatus',
				    		'Content-Type'     => 'text/xml'
				    			]
				    		]
				    	);
				    
				    $stream = GuzzleHttp\Psr7\stream_for($strXML);

						$response = $client->request('POST', SUNAT_URL_WEBSERVICES_CONSULT_POST, ['body' => $stream]);
						
						$xmlResponse = (string)$response->getBody();
				    
				    if($xmlResponse != '')
				    {
				    	$tblFctDocumentoSunat = new Facturacion_Ds_FctDocumentoSunat();

					    $fechaRegistro = new DateTime();

					    $datosDocumentoSunat = ['dsu_emp_id' => $rsFctDocumento['doc_emp_id'],
					    												'dsu_doc_id' => $rsFctDocumento['doc_id'],
					    												'dsu_fecha_envio' => $fechaRegistro->format('Y-m-d'),
					    												'dsu_hora_envio' => $fechaRegistro->format('H:i:s'),
					    												'dsu_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
					    												'dsu_estado' => 0, //enviado
					    												'dsu_response' => $xmlResponse,
					    												'dsu_tipo' => 1];

					    // $idDocumentoSunat = $tblFctDocumentoSunat->insert($datosDocumentoSunat);	

						  $domResponse = new DOMDocument();
							$domResponse->loadXML( $xmlResponse  );
							var_dump($domResponse); exit();
					    $faultCode = $domResponse->getElementsByTagName( "faultcode" );

					    if ($faultCode->length > 0) 
							{
								$data = $domResponse->getElementsByTagName("faultstring")->item(0)->nodeValue;
							}
							else
							{
								$contenidoResponse = $domResponse->getElementsByTagName( "applicationResponse" )->item(0)->nodeValue;

						    $datosDocumento = [];
						    $datosDocumentoSunat = [];

						    if($contenidoResponse != '')
						    {
						      $decode = base64_decode($contenidoResponse, true);

						      if($decode === FALSE)
						      {
						      	$data = 'El envío generó una EXCEPCION:' . $contenidoResponse;

						      	$datosDocumento['doc_estado_sunat'] = 1; // enviado pero con excepciones
						      	$datosDocumentoSunat['dsu_estado'] = 1; // enviado pero con excepciones
						      }
						      else
						      {
						      	$datosDocumento['doc_estado_sunat'] = 4; // enviado correctamente
						      	$datosDocumentoSunat['dsu_estado'] = 4; // enviado correctamente

						      	$status = 2;

						      	file_put_contents(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.zip', $decode);

						      	if(file_exists(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.zip'))
						      	{
						      		$zip = new ZipArchive;

						      		if($zip->open(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.zip') === TRUE)
						      		{
						      			$zip->extractTo(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS);
		    								$zip->close();

		    								if(file_exists(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.xml'))
		    								{
		    									$xmlCDR = file_get_contents(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.xml');

		    									$datosDocumentoSunat['dsu_response_cdr'] = $xmlCDR;

		    									//$service = new Sabre\Xml\Service();
		    									//$arrayCDR = $service->parse($xmlCDR);

		    									$xmlNodeCDR = simplexml_load_string($xmlCDR);

		    									//if($arrayCDR != '')
		    									if($xmlNodeCDR !== false)
		    									{

		    										$ublCDRRreader = new XmlPathReader($xmlNodeCDR);
			
												    $CDRDocumentoReferencia = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-ref-id']);
												    $CDRCodigoRespuesta = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-codigo']);
												    $CDRDescripcionDespuesta = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-descripcion']);
												    
												    
												    $datosCDR = ['documento' => $CDRDocumentoReferencia,
		    																 'codigo' => $CDRCodigoRespuesta,
		    																 'descripcion' => $CDRDescripcionDespuesta];
		    										
		    										$datosDocumentoSunat['dsu_cdr_respuesta_codigo'] = $CDRCodigoRespuesta;
		    										$datosDocumentoSunat['dsu_cdr_respuesta_descripcion'] = $CDRDescripcionDespuesta;

		    										if($CDRCodigoRespuesta == 0)
		    										{
		    											$datosDocumento['doc_estado_sunat'] = 4; // enviado correctamente
						      						$datosDocumentoSunat['dsu_estado'] = 4; // enviado correctamente
		    										}
		    										if($CDRCodigoRespuesta >= 2000 && $CDRCodigoRespuesta <= 3999)
		    										{
		    											$datosDocumento['doc_estado_sunat'] = 2; // enviado con errores
						      						$datosDocumentoSunat['dsu_estado'] = 2; // enviado con errores
		    										}
		    										elseif($CDRCodigoRespuesta >= 4000)
		    										{    											
		    											$datosDocumento['doc_estado_sunat'] = 3; // enviado con observaciones
						      						$datosDocumentoSunat['dsu_estado'] = 3; // enviado con observaciones
		    										}
		    									}

		    									$datosDocumentoSunat['dsu_nombre_archivo'] = $rsFctDocumento['doc_nombre_archivo']; // enviado con observaciones

		    									$volt = new Volt();

											    $volt->test_the_if = true;

											    $volt->datosCDR = $datosCDR;

											    $volt->nombreArchivo = 'R-'.$rsFctDocumento['doc_nombre_archivo'];
											    $volt->idEmpresa = $rsFctDocumento['doc_emp_id'];

											    $data= $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_envio.tpl');
		    								}
						      		}
						      	}

						      	$tblFctDocumento->update($datosDocumento, ['conditions' => 'doc_id = ?', 'bind' => [$idDocumento]]);
						      	$tblFctDocumentoSunat->update($datosDocumentoSunat, ['conditions' => 'dsu_id = ?', 'bind' => [$idDocumentoSunat]]);

						      	//$data = 'El archivo a sido enviado correctamente';
						      }
						    }
						    else
						    {
						    	$data = 'No se a podido procesar la respuesta del envio Nro:' . $idDocumentoSunat;
						    }							
							}
				    }
				    else
				    {
				    	$data = 'No hubo una respuesta satisfactoria del envio del zip';
				    }
			  	}
			  	else
			  	{
			  		$data = 'No estan definidos los datos necesarios para el proceso.';
			  	}
				}
				else
				{
					$data = 'No esta definido el documento';
				}
			}
			else
			{
				$data = 'No esta definido el Documento';
			}

			$response = ['status' => $status, 'data' => $data];

			echo json_encode($response);

			exit();
		}

		public function consultarStatusDocumento()
		{
			header('Content-Type: application/json');

			$idDocumento = $_POST['idDocumento'];
			$ticket = $_POST['ticket'];

			$status = 1;

			if($idDocumento != '')
			{
				$tblFctDocumento = new Facturacion_Ds_FctDocumento();

				$rsFctDocumento = $tblFctDocumento->getRow(['doc_id' => $idDocumento, 'doc_estado' => 3]); //Estado:3 cuando esta aprobado

				if($rsFctDocumento !== FALSE)
				{
					$idEmpresa = $rsFctDocumento['doc_emp_id'];

					//validar si esta definido todo lo necesario para generar y firmar los documentos
					if(defined('RUC_EMP_'.$idEmpresa) && defined('CERT_PRIVATE_PFX_EMP_'.$idEmpresa) && defined('CERT_PRIVATE_PSS_EMP_'.$idEmpresa) && defined('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) && defined('DIR_FACTURACION_EMP_RESP_'.$idEmpresa) && defined('SUNAT_USER_EMP_'.$idEmpresa) && defined('SUNAT_PASS_EMP_'.$idEmpresa))
					{
						if($ticket != '')
						{
							$xmlService = new \Sabre\Xml\Service();
					    $xmlService->namespaceMap = ['http://schemas.xmlsoap.org/soap/envelope/' => 'soapenv',
					                                 'http://service.sunat.gob.pe' => 'ser',
					                                 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd' => 'wsse'];

					    $feedSoapContent = (new Facturial\Invoice\FeedSoapContent())
					                            ->setMethod(SUNAT_METHOD_STATUS) 
					                            ->setUserName(constant('RUC_EMP_'.$idEmpresa).constant('SUNAT_USER_EMP_'.$idEmpresa))
					                            ->setPassword(constant('SUNAT_PASS_EMP_'.$idEmpresa))
					                            ->setTicket($ticket);


					    $strXML = $xmlService->write('soapenv:Envelope',$feedSoapContent);

					    $client = new GuzzleHttp\Client([
					    	'headers' => [
					    		'SOAPAction' => 'http://service.sunat.gob.pe/'.SUNAT_METHOD_STATUS,
					    		'Content-Type'     => 'text/xml'
					    			]
					    		]
					    	);
					    
					    $stream = GuzzleHttp\Psr7\stream_for($strXML);

							$response = $client->request('POST', SUNAT_URL_WEBSERVICES_POST, ['body' => $stream]);
							
							$xmlResponse = (string)$response->getBody();
					    
					    //echo $xmlResponse;

						}
						else
						{
							$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();

							$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdd_id' => $rsFctDocumento['doc_tdd_id']]);

							$xmlService = new \Sabre\Xml\Service();
					    $xmlService->namespaceMap = ['http://schemas.xmlsoap.org/soap/envelope/' => 'SOAP-ENV',
					                                 'http://schemas.xmlsoap.org/soap/encoding/' => 'SOAP-ENC',
					                                 'http://www.w3.org/2001/XMLSchema-instance' => 'xsi',
					                                 'http://www.w3.org/2001/XMLSchema' => 'xsd',
					                                 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd' => 'wsse'];
					                                 
					    $feedSoapConsult = (new Facturial\Invoice\FeedSoapConsult())
				                            ->setUserName(constant('RUC_EMP_'.$idEmpresa).constant('SUNAT_USER_EMP_'.$idEmpresa))
				                            ->setPassword(constant('SUNAT_PASS_EMP_'.$idEmpresa))
				                            ->setRucComprobante(constant('RUC_EMP_'.$idEmpresa))
				                            ->setTipoComprobante($rsFctTipoDocumento['tdd_codigo'])
				                            ->setSerieComprobante($rsFctDocumento['doc_dos_serie'])
				                            ->setNumeroComprobante($rsFctDocumento['doc_codigo']);

					    $strXML = $xmlService->write('SOAP-ENV:Envelope',$feedSoapConsult);

					    //echo $strXML;

							$client = new GuzzleHttp\Client([
					    	'headers' => [
					    		'SOAPAction' => 'http://service.sunat.gob.pe/'.SUNAT_METHOD_STATUS,
					    		'Content-Type'     => 'text/xml'
					    			]
					    		]
					    	);
					    
					    $stream = GuzzleHttp\Psr7\stream_for($strXML);

							$response = $client->request('POST', SUNAT_URL_WEBSERVICES_CONSULT_POST, ['body' => $stream]);
							
							$xmlResponse = (string)$response->getBody();

							//echo $xmlResponse;
						}

				    if($xmlResponse != '')
				    {
				    	$tblFctDocumentoSunat = new Facturacion_Ds_FctDocumentoSunat();

					    $fechaRegistro = new DateTime();

					    $datosDocumentoSunat = ['dsu_emp_id' => $rsFctDocumento['doc_emp_id'],
					    												'dsu_doc_id' => $rsFctDocumento['doc_id'],
					    												'dsu_fecha_envio' => $fechaRegistro->format('Y-m-d'),
					    												'dsu_hora_envio' => $fechaRegistro->format('H:i:s'),
					    												'dsu_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
					    												'dsu_estado' => 0, //enviado
					    												'dsu_response' => $xmlResponse,
					    												'dsu_tipo' => 1];

					    $idDocumentoSunat = $tblFctDocumentoSunat->insert($datosDocumentoSunat);

					    $xml = new SimpleXMLElement($xmlResponse);

					    if($ticket != '')
					    {
								$xml->registerXPathNamespace('ns2', 'http://service.sunat.gob.pe');
								$domResponse = $xml->xpath('//ns2:getStatusResponse');
							}
							else
							{
								$xml->registerXPathNamespace('ns0', 'http://service.sunat.gob.pe');
								$domResponse = $xml->xpath('//ns0:getStatusCdrResponse');								
							}
														
							if($ticket != '')
							{
								$statusResponse = $domResponse[0]->status->statusCode;
								$contenidoResponse = $domResponse[0]->status->content;
							}
							else
							{
								$statusResponse = $domResponse[0]->statusCdr->statusCode;
								$contenidoResponse = $domResponse[0]->statusCdr->content;
							}

							$datosDocumento = [];
						  $datosDocumentoSunat = [];

						  if($contenidoResponse != '')
						  {
						    $decode = base64_decode($contenidoResponse, true);

						    if($decode === FALSE)
						    {
						    	$data = 'El envío generó una EXCEPCION:' . $contenidoResponse;

						    	$datosDocumento['doc_estado_sunat'] = 1; // enviado pero con excepciones
						    	$datosDocumentoSunat['dsu_estado'] = 1; // enviado pero con excepciones
						    }
						    else
						    {
						    	$datosDocumento['doc_estado_sunat'] = 4; // enviado correctamente
						    	$datosDocumentoSunat['dsu_estado'] = 4; // enviado correctamente

						    	$status = 2;

						     	file_put_contents(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.zip', $decode);

						     	if(file_exists(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.zip'))
						     	{
						     		$zip = new ZipArchive;

						     		if($zip->open(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.zip') === TRUE)
						     		{
						     			$zip->extractTo(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS);
		    			
		    							$zip->close();

		    							if(file_exists(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.xml'))
		    							{
		    								$xmlCDR = file_get_contents(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa).DS . 'R-'.$rsFctDocumento['doc_nombre_archivo'].'.xml');

		    								$datosDocumentoSunat['dsu_response_cdr'] = $xmlCDR;

		    								//$service = new Sabre\Xml\Service();
		    								//$arrayCDR = $service->parse($xmlCDR);

		    								$xmlNodeCDR = simplexml_load_string($xmlCDR);

		    								//if($arrayCDR != '')
		    								if($xmlNodeCDR !== false)
		    								{
		    									$ublCDRRreader = new XmlPathReader($xmlNodeCDR);
			
											    $CDRDocumentoReferencia = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-ref-id']);
											    $CDRCodigoRespuesta = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-codigo']);
											    $CDRDescripcionDespuesta = $ublCDRRreader->getPathValue(SUNAT_PATH_CDR['CDR']['respuesta-descripcion']);
							   
											    $datosCDR = ['documento' => $CDRDocumentoReferencia,
		    															 'codigo' => $CDRCodigoRespuesta,
		    															 'descripcion' => $CDRDescripcionDespuesta];
		    										
		    									$datosDocumentoSunat['dsu_cdr_respuesta_codigo'] = $CDRCodigoRespuesta;
		    									$datosDocumentoSunat['dsu_cdr_respuesta_descripcion'] = $CDRDescripcionDespuesta;

		    									if($CDRCodigoRespuesta == 0)
		    									{
		    										$datosDocumento['doc_estado_sunat'] = 4; // enviado correctamente
						     						$datosDocumentoSunat['dsu_estado'] = 4; // enviado correctamente
		    									}
		    			
		    									if($CDRCodigoRespuesta >= 2000 && $CDRCodigoRespuesta <= 3999)
		    									{
		    										$datosDocumento['doc_estado_sunat'] = 2; // enviado con errores
						     						$datosDocumentoSunat['dsu_estado'] = 2; // enviado con errores
		    									}
		    									elseif($CDRCodigoRespuesta >= 4000)
		    									{    											
		    										$datosDocumento['doc_estado_sunat'] = 3; // enviado con observaciones
						     						$datosDocumentoSunat['dsu_estado'] = 3; // enviado con observaciones
		    									}
		    								}

		    								$datosDocumentoSunat['dsu_nombre_archivo'] = $rsFctDocumento['doc_nombre_archivo']; // enviado con observaciones

		    								$volt = new Volt();

										    $volt->test_the_if = true;

										    $volt->datosCDR = $datosCDR;

										    $volt->nombreArchivo = 'R-'.$rsFctDocumento['doc_nombre_archivo'];
										    $volt->idEmpresa = $rsFctDocumento['doc_emp_id'];

										    $data= $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_envio.tpl');
		    							}
						     		}
						     	}

						     	$tblFctDocumento->update($datosDocumento, ['conditions' => 'doc_id = ?', 'bind' => [$idDocumento]]);
						     	$tblFctDocumentoSunat->update($datosDocumentoSunat, ['conditions' => 'dsu_id = ?', 'bind' => [$idDocumentoSunat]]);

						     	//$data = 'El archivo a sido enviado correctamente';
						    }
						  }
						  else
						  {
						   	$data = 'No se a podido procesar la respuesta del envio Nro:' . $idDocumentoSunat;

						   	if($ticket != '')
						   	{
						   		$data.= ' status: ' . $statusResponse;
						   	}
						   	else
						   	{
						   		$data.= ' statusMessage: ' . $domResponse[0]->statusCdr->statusMessage;
						   	}
						  }
				    }
				    else
				    {
				    	$data = 'No hubo una respuesta satisfactoria del envio del zip';
				    }
				  }
			  	else
			  	{
			  		$data = 'No estan definidos los datos necesarios para el proceso.';
			  	}
				}
				else
				{
					$data = 'No esta definido el documento';
				}
			}
			else
			{
				$data = 'No esta definido el Documento y el ticket';
			}

			$response = ['status' => $status, 'data' => $data];

			echo json_encode($response);

			exit();
					
		}

		public function getDocumentoXml()
		{
			$nombreXml = $_POST['nombre_xml'];
			$idEmpresa = $_POST['idEmpresa'];

			if($nombreXml != '' && $idEmpresa != '')
			{
				if(file_exists(constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) . '/' . $nombreXml . '.xml'))
				{
					//echo filesize(constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) . '/' . $nombreXml . '.xml'); exit();
					header('Content-Description: File Transfer');
			    header('Content-Type: application/octet-stream');
			    header('Content-Disposition: attachment; filename="'.$nombreXml . '.xml"');
			    header('Content-Transfer-Encoding: binary');
			    header('Cache-Control: must-revalidate');
			    header('Content-Length: '.filesize(constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) . '/' . $nombreXml . '.xml'));
			    //ob_clean();
			    //flush();
			    
					try{
						$page = file_get_contents(constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) . '/' . $nombreXml . '.xml');
						echo $page;
						header('Set-Cookie: fileDownload=true; path=/');
					}catch(Exception $e){
						header('Set-Cookie: fileDownload=false; path=/');	
					}
				  exit();
				}
				else
				{
					echo 'fallo';
				}
			}
		}

		public function getDocumentoZip()
		{
			$nombreXml = $_POST['nombre_xml'];
			$idEmpresa = $_POST['idEmpresa'];

			if($nombreXml != '' && $idEmpresa != '')
			{
				if(file_exists(constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) . '/' . $nombreXml . '.zip'))
				{
					header('Content-Description: File Transfer');
			    header('Content-Type: application/octet-stream');
			    header('Content-Disposition: attachment; filename="'.$nombreXml . '.zip"');
			    header('Content-Transfer-Encoding: binary');
			    header('Cache-Control: must-revalidate');
			    header('Content-Length: '.filesize(constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) . '/' . $nombreXml . '.zip'));
			    //ob_clean();
			    //flush();
			    
					try{
						$page = file_get_contents(constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) . '/' . $nombreXml . '.zip');
						echo $page;
						header('Set-Cookie: fileDownload=true; path=/');
					}catch(Exception $e){
						header('Set-Cookie: fileDownload=false; path=/');	
					}
				  exit();
				}
				else
				{
					echo 'fallo';
				}
			}
		}
		public function getDocumentoPdf()
		{
			$nombrePdf = $_POST['nombre_pdf'];
			$idEmpresa = $_POST['idEmpresa'];

			if($nombrePdf != '' && $idEmpresa != '')
			{
				if(file_exists(constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) . '/' . $nombrePdf . '.pdf'))
				{
					header('Content-Description: File Transfer');
			    header('Content-Type: application/octet-stream');
			    header('Content-Disposition: attachment; filename="'.$nombrePdf . '.pdf"');
			    header('Content-Transfer-Encoding: binary');
			    header('Cache-Control: must-revalidate');
			    header('Content-Length: '.filesize(constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) . '/' . $nombrePdf . '.pdf'));
			    //ob_clean();
			    //flush();
			    
					try{
						$page = file_get_contents(constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) . '/' . $nombrePdf . '.pdf');
						echo $page;
						header('Set-Cookie: fileDownload=true; path=/');
					}catch(Exception $e){
						header('Set-Cookie: fileDownload=false; path=/');	
					}
				  exit();
				}
				else
				{
					echo 'fallo';
				}
			}
		}

		public function getDocumentoRespuestaZip()
		{
			$nombreXml = $_POST['nombre_xml'];
			$idEmpresa = $_POST['idEmpresa'];

			if($nombreXml != '' && $idEmpresa != '')
			{
				if(file_exists(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa) . '/' . $nombreXml . '.zip'))
				{
					header('Content-Description: File Transfer');
			    header('Content-Type: application/octet-stream');
			    header('Content-Disposition: attachment; filename="'.$nombreXml . '.zip"');
			    header('Content-Transfer-Encoding: binary');
			    header('Cache-Control: must-revalidate');
			    header('Content-Length: '.filesize(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa) . '/' . $nombreXml . '.zip'));
			    //ob_clean();
			    //flush();
			    
					try{
						$page = file_get_contents(constant('DIR_FACTURACION_EMP_RESP_'.$idEmpresa) . '/' . $nombreXml . '.zip');
						echo $page;
						header('Set-Cookie: fileDownload=true; path=/');
					}catch(Exception $e){
						header('Set-Cookie: fileDownload=false; path=/');	
					}
				  exit();
				}
				else
				{
					echo 'fallo';
				}
			}
		}

		//retenciones

		public function getRetencionTxt()
		{
			$nombreTxt = $_POST['nombre_txt'];

			if($nombreTxt != '')
			{
				if(file_exists(DIR_FACTURACION_RETENCIONES . '/' . $nombreTxt . '.txt'))
				{
					header('Content-Description: File Transfer');
			    header('Content-Type: application/octet-stream');
			    header('Content-Disposition: attachment; filename="'.$nombreTxt . '.txt"');
			    header('Content-Transfer-Encoding: binary');
			    header('Cache-Control: must-revalidate');
			    header('Content-Length: '.filesize(DIR_FACTURACION_RETENCIONES . '/' . $nombreTxt . '.txt'));
			    //ob_clean();
			    //flush();
			    
					try{
						$page = file_get_contents(DIR_FACTURACION_RETENCIONES . '/' . $nombreTxt . '.txt');
						echo $page;
						header('Set-Cookie: fileDownload=true; path=/');
					}catch(Exception $e){
						header('Set-Cookie: fileDownload=false; path=/');	
					}
				  exit();
				}
				else
				{
					echo 'asdasd';
				}
			}
		}

		public function getRetencionZip()
		{
			$nombreZip = $_POST['nombre_zip'];

			if($nombreZip != '')
			{
				if(file_exists(DIR_FACTURACION_RETENCIONES . '/' . $nombreZip . '.zip'))
				{
					header('Content-Description: File Transfer');
			    header('Content-Type: application/octet-stream');
			    header('Content-Disposition: attachment; filename="'.$nombreZip . '.zip"');
			    header('Content-Transfer-Encoding: binary');
			    header('Cache-Control: must-revalidate');
			    header('Content-Length: '.filesize(DIR_FACTURACION_RETENCIONES . '/' . $nombreZip . '.zip'));
			    //ob_clean();
			    //flush();
			    
					try{
						$page = file_get_contents(DIR_FACTURACION_RETENCIONES . '/' . $nombreZip . '.zip');
						echo $page;
						header('Set-Cookie: fileDownload=true; path=/');
					}catch(Exception $e){
						header('Set-Cookie: fileDownload=false; path=/');	
					}
				  exit();
				}
				else
				{
					echo 'asdasd';
				}
			}
		}
	}