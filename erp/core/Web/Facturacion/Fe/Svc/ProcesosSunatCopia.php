<?php

use Cpe\Comprobantes\Factura;
use Cpe\Comprobantes\BoletaVenta;
use Cpe\Comprobantes\NotaCredito;
use Cpe\Comprobantes\NotaDebito;
use Cpe\Components\Leyenda;
use Cpe\Components\Cliente;
use Cpe\Components\Emisor;
use Cpe\Components\SubTotalImpuesto;
use Cpe\Components\MontosTotales;
use Cpe\Components\Descuentos;
use Cpe\Components\Item;
use Cpe\Components\Detraccion;
use Cpe\Components\Anticipo;

use Cpe\Services\Firmar;
use Cpe\Services\FeedSoapContent;
use Cpe\Services\FeedSoap;

class Facturacion_Fe_Svc_ProcesosSunat
{
	public function generarDocumentoXmlZip()
	{
		header('Content-Type: application/json');

		$idDocumento = $_POST['idDocumento'];

		$status = 1;

		if($idDocumento != '')
		{
			$status = 2;

			$tlbRegistry = new Fw_Ds_Registry();

			$procentajeIGV = $tlbRegistry->getRegistry('PORCENTAJE_IGV');

      if($procentajeIGV === FALSE)
      {
      	$procentajeIGV = 18;
      }

			$tblFctDocumento = new Facturacion_Ds_FctDocumento();

			$rsFctDocumento = $tblFctDocumento->getDocumento($idDocumento);

			if($rsFctDocumento !== FALSE)
			{
				$idEmpresa = $rsFctDocumento['doc_emp_id'];

				//validar si esta definido todo lo necesario para generar y firmar los documentos
				if(defined('RUC_EMP_'.$idEmpresa) && defined('CERT_PRIVATE_PFX_EMP_'.$idEmpresa) && defined('CERT_PRIVATE_PSS_EMP_'.$idEmpresa) && defined('DIR_FACTURACION_EMP_SEND_'.$idEmpresa) && defined('DIR_FACTURACION_EMP_RESP_'.$idEmpresa) && defined('SUNAT_USER_EMP_'.$idEmpresa) && defined('SUNAT_PASS_EMP_'.$idEmpresa))
				{
					$tblEmpresa = new Empresas_Ds_Empresa();

					$tblTipoTributo = new Facturacion_Ds_FctTipoTributo();

					$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsFctDocumento['doc_emp_id']]);

					if($rsFctDocumento['tdd_codigo'] == SUNAT_COD_FACTURA)
					{
						$codigoTipoTributo = '';

						$sntDocumento = new Factura();

						$sntDocumento->setTipoOperacion($rsFctDocumento['cto_codigo'])
												 ->setSerieCorrelativo($rsFctDocumento['doc_serie_codigo'])
												 ->setFechaEmision($rsFctDocumento['doc_fecha_emision'])
												 ->setHoraEmision($rsFctDocumento['doc_hora_emision'])
												 ->setLeyeneda((new Leyenda())->setCodigo('1000')
																										  ->setDescripcion($rsFctDocumento['doc_total_letra']))
												 ->setTipoMoneda($rsFctDocumento['tim_codigo']);
 
						if(count($rsFctDocumento['guias']) > 0)						
						{
							foreach($rsFctDocumento['guias'] as $itemGuia)
							{
								$codigoGuia = '';

								foreach (SUNAT_TIPOS_GUIA_OTROS as $tipoGuia)
								{
									if($tipoGuia['id'] == $itemGuia['dog_tipo'])
									{
										$codigoGuia = $tipoGuia['codigo'];
									}
								}

								$sntDocumento->setGuias($codigoGuia, $itemGuia['dog_serie']);
							}
						}

						if($rsFctDocumento['doc_orden_compra_nro'] != '')
						{
							$sntDocumento->setNumeroOrdenCompra($rsFctDocumento['doc_orden_compra_nro']);
						}
												
						$sntDocumento->setEmisor((new Emisor())->setCodigoDocumentoIdentidad('6')
																									->setNumeroDocumentoIdentidad($rsEmpresa['emp_ruc'])
																									->setNombreComercial($rsEmpresa['emp_razon_social'])
																									->setRazonSocial($rsEmpresa['emp_razon_social']));

						$sntDocumento->setCliente((new Cliente())->setCodigoDocumentoIdentidad($rsFctDocumento['tdc_codigo'])
																										->setNumeroDocumentoIdentidad($rsFctDocumento['doc_cli_nro_documento'] == '' ? '-' : $rsFctDocumento['doc_cli_nro_documento'])
																										->setNombreComercial($rsFctDocumento['doc_cli_nombre'])
																										->setRazonSocial($rsFctDocumento['doc_cli_nombre']));
						
						//1000	-	Impuesto General a las Ventas
						//1016	-	Impuesto a la Venta Arros Pilado
						//2000	-	Impuesto selectivo al consumo
						//9999	-	Otros tributos
						//sumatoria de estos totales
						$totalImpuestos = 0;

						if($rsFctDocumento['doc_igv'] != '0.00')
						{
							$totalImpuestos += $rsFctDocumento['doc_igv'];
						}						
						//falta suma los otros impuestos

						$sntDocumento->setTotalImpuestos(ftnFormatDecimal(bmgToDecimal($totalImpuestos)));

						//1000 - IGV Impuesto General a las Ventas
						if($rsFctDocumento['doc_total_gravadas'] != '0.00')
						{
							$codigoTipoTributo = '1000';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '1000']);

							$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_gravadas'])))
																																							->setImporteTributo(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_igv']))));
						}

						//1016 - Impuesto a la Venta Arroz Pilado

						//2000 - ISC Impuesto Selectivo al Consumo

						//9995 - Exportación
						if($rsFctDocumento['es_exportacion'])
						{
							if($rsFctDocumento['doc_total_inafectas'] != '0.00')
							{
								$codigoTipoTributo = '9995';

								$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9995']);

								$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																								->setNombreTributo($rsTipoTributo['tit_nombre'])
																																								->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																								->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_inafectas'])))
																																								->setImporteTributo('0.00'));
							}
						}

						//9996 - Gratuito						
						if($rsFctDocumento['doc_total_gratuitas'] != '0.00')
						{
							$codigoTipoTributo = '9996';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9996']);

							$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_gratuitas'])))
																																							->setImporteTributo('0.00'));
						}

						//9997 - Exonerado						
						if($rsFctDocumento['doc_total_exoneradas'] != '0.00')
						{
							$codigoTipoTributo = '9997';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9997']);

							$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_exoneradas'])))
																																							->setImporteTributo('0.00'));
						}

						//9998 - Inafecto						
						if(!$rsFctDocumento['es_exportacion'])
						{
							$codigoTipoTributo = '9998';

							if($rsFctDocumento['doc_total_inafectas'] != '0.00')
							{
								$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9998']);

								$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																								->setNombreTributo($rsTipoTributo['tit_nombre'])
																																								->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																								->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_inafectas'])))
																																								->setImporteTributo('0.00'));
							}
						}

						//9999 - Otros tributos						
						if($rsFctDocumento['doc_otros_cargos'] != '0.00' || $rsFctDocumento['doc_otros_cargos'] != NULL)
						{
							$codigoTipoTributo = '9999';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9999']);

							/*$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal($rsFctDocumento['doc_otros_cargos']))
																																							->setImporteTributo('0.00'));*/
						}

						//Totales
						$montosTotales = new MontosTotales();

						$montosTotales->setTotalValorVenta(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['total_valor_venta'])));
						$montosTotales->setTotalPrecioVenta(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total'])));
						$montosTotales->setImporteTotal(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total'])));

						if($rsFctDocumento['doc_deduccion_anticipo'] == 1)
						{
							$montosTotales->setMontoPrepagado(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_anticipos'])));

							foreach ($rsFctDocumento['anticipos'] as $itemAnticipo)
							{
								if($itemAnticipo['doa_doc_tdd_id'] == 1)
								{
									$identificadorPago = '02';
								}
								elseif($itemAnticipo['doa_doc_tdd_id'] == 2)
								{
									$identificadorPago = '03';
								}

								$sntDocumento->setAnticipo((new Anticipo())->setIdentificadorPago($identificadorPago)
																													 ->setMontoAnticipado(ftnFormatDecimal(bmgToDecimal($itemAnticipo['doa_monto_anticipo'])))
																													 ->setSerieNumeroComprobante($itemAnticipo['doa_doc_serie_codigo'])
																													 ->setTipoDocumentoEmisor('6')
																													 ->setNumeroDocumentoEmisor($rsEmpresa['emp_ruc']));
							}
						}

						$sntDocumento->setMontosTotales($montosTotales);

						/*$sntDocumento->setMontosTotales((new MontosTotales())->setTotalValorVenta(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['total_valor_venta'])))
																																 ->setTotalPrecioVenta(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total'])))
																																 ->setImporteTotal(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total']))));*/

						$sntDocumento->setNumeroItem($rsFctDocumento['nro_items']);

						$correlativo = 1;

						// si hay detracción
						if($rsFctDocumento['doc_detraccion'] == 1)
						{
							$sntDocumento->setLeyeneda((new Leyenda())->setCodigo('2006')
																										    ->setDescripcion('Operación sujeta a detracción'));

							$detraccion = new Detraccion();

							if($rsFctDocumento['doc_cto_id'] == 24) //detracción principal
							{
								$detraccion->setCodigo($rsFctDocumento['doc_detraccion_codigo_bien_servicio'])
													 ->setNroCuentaBancaria($rsFctDocumento['doc_detraccion_nro_cuenta'])
													 ->setPorcentaje($rsFctDocumento['doc_detraccion_porcentaje'])
													 ->setMonto($rsFctDocumento['doc_detraccion_monto']);
							}
							elseif($rsFctDocumento['doc_cto_id'] == 25) //detracción de productos hidrobiologicos
							{
								$detraccion->setCodigo($rsFctDocumento['doc_detraccion_codigo_bien_servicio'])
													 ->setNroCuentaBancaria($rsFctDocumento['doc_detraccion_nro_cuenta'])
													 ->setPorcentaje($rsFctDocumento['doc_detraccion_porcentaje'])
													 ->setMonto($rsFctDocumento['doc_detraccion_monto'])
													 ->setMatriculaEmbarcacionPesquera($rsFctDocumento['doc_detraccion_matricula_embarcacion'])
													 ->setNombreEmbarcacionPesquera($rsFctDocumento['doc_detraccion_nombre_embarcacion'])
													 ->setTipoEspecieVendida($rsFctDocumento['doc_detraccion_descripcion_especie'])
													 ->setLugarDescarga($rsFctDocumento['doc_detraccion_lugar_descarga'])
													 ->setFechaDescarga($rsFctDocumento['doc_detraccion_fecha_descarga'])
													 ->setCantidadEspecieVendida($rsFctDocumento['doc_detraccion_cantidad_especie']);
							}
							elseif($rsFctDocumento['doc_cto_id'] == 26 || $rsFctDocumento['doc_cto_id'] == 27) //detracción transporte de carga
							{
								$detraccion->setCodigo($rsFctDocumento['doc_detraccion_codigo_bien_servicio'])
													 ->setNroCuentaBancaria($rsFctDocumento['doc_detraccion_nro_cuenta'])
													 ->setPorcentaje($rsFctDocumento['doc_detraccion_porcentaje'])
													 ->setMonto($rsFctDocumento['doc_detraccion_monto'])
													 ->setUbigeoPuntoOrigen($rsFctDocumento['doc_detraccion_ubigeo_punto_origen'])
													 ->setDireccionPuntoOrigen($rsFctDocumento['doc_detraccion_punto_origen'])
													 ->setUbigeoPuntoDestino($rsFctDocumento['doc_detraccion_ubigeo_punto_destino'])
													 ->setDireccionPuntoDestino($rsFctDocumento['doc_detraccion_punto_destino'])
													 ->setDetalleViaje($rsFctDocumento['doc_detraccion_detalle_viaje'])
													 ->setValRefServicioTransporte($rsFctDocumento['doc_detraccion_valref_servicio_transporte'])
													 ->setValRefCargaEfectiva($rsFctDocumento['doc_detraccion_valref_carga_efectiva'])
													 ->setValRefCargaUtil($rsFctDocumento['doc_detraccion_valref_carga_util_nominal'])
													 ->setConfiguracionVehicular($rsFctDocumento['doc_detraccion_configuracion_vehicular'])
													 ->setCargaUtilVehiculo($rsFctDocumento['doc_detraccion_carga_util_tm'])
													 ->setCargaEfectivaVehiculo($rsFctDocumento['doc_detraccion_carga_efectiva_tm'])
													 ->setValorReferencial($rsFctDocumento['doc_detraccion_valor_referencial_tm']);
							}

							$sntDocumento->setDetraccion($detraccion);
						}

						foreach ($rsFctDocumento['detalle'] as $item)
						{
							if($item['tai_codigo'] == 10) //cuando es Gravado - Operación Onerosa
							{
								$tasaTributo = $procentajeIGV;
							}
							else
							{
								$tasaTributo = '0.00';
							}

							if($item['tributo']['tit_codigo'] == '9996')
							{
								$valorUnitario = '0.00';
								$valorVenta = '0.00';
								$montoTotal = '0.00';
							}
							else
							{
								$valorUnitario = $item['dod_valor_unitario'];
								$valorVenta = ftnFormatDecimal(bmgToDecimal($item['dod_sub_total']));
								$montoTotal = $item['dod_igv'];
							}

							$sntDocumentoItem = new Item();
							$sntDocumentoItem->setNumeroItem($correlativo)
															 ->setCodigoUnidadMedida($item['tun_codigo'])
															 ->setCantidad(ftnFormatDecimal($item['dod_cantidad']))
															 ->setCodigoProducto($item['dod_art_codigo'])
															 ->setCodigoProductoSunat($item['cps_codigo_producto'])
															 ->setDescripcion($item['dod_art_descripcion'])
															 ->setValorUnitario($valorUnitario)
															 ->setPrecioVentaUnitario($item['dod_valor_unitario'])
															 ->setCodigoTipoPrecio($item['tpv_codigo'])
															 ->setValorVenta($valorVenta)
															 ->setMontoTotal($montoTotal)
															 ->setTaxSubTotal((new SubTotalImpuesto())->setCodigoTributo($item['tributo']['tit_codigo'])
																																	  		->setNombreTributo($item['tributo']['tit_nombre'])
																																	  		->setCodigoInternacionalTributo($item['tributo']['tit_un_ece'])
																																	  		->setTotalValor(ftnFormatDecimal(bmgToDecimal($item['dod_sub_total'])))
																																	  		->setImporteTributo($item['dod_igv'])
																																	  		->setTasaTributo($tasaTributo)
																												 					  		->setCodigoAfectacionTributo($item['tai_codigo']));
							
							if($rsFctDocumento['doc_detraccion'] == 1 && $correlativo == 1)
							{
								$sntDocumentoItem->setDetraccion($detraccion);
							}

							$sntDocumento->setItem($sntDocumentoItem);

							$correlativo++;
						}						

						$strXML = $sntDocumento->getDocumentoXml();
					}
					elseif($rsFctDocumento['tdd_codigo'] == SUNAT_COD_BOLETA)
					{
						$sntDocumento = new BoletaVenta();

						$sntDocumento->setTipoOperacion($rsFctDocumento['cto_codigo'])
												 ->setSerieCorrelativo($rsFctDocumento['doc_serie_codigo'])
												 ->setFechaEmision($rsFctDocumento['doc_fecha_emision'])
												 ->setHoraEmision($rsFctDocumento['doc_hora_emision'])
												 ->setLeyeneda((new Leyenda())->setCodigo('1000')
																										  ->setDescripcion($rsFctDocumento['doc_total_letra']))
												 ->setTipoMoneda($rsFctDocumento['tim_codigo']);
 
						if(count($rsFctDocumento['guias']) > 0)						
						{
							foreach($rsFctDocumento['guias'] as $itemGuia)
							{
								$sntDocumento->setGuias($itemGuia['tdd_codigo'], $itemGuia['dog_serie']);
							}
						}

						if($rsFctDocumento['doc_orden_compra_nro'] != '')
						{
							$sntDocumento->setNumeroOrdenCompra($rsFctDocumento['doc_orden_compra_nro']);
						}
												
						$sntDocumento->setEmisor((new Emisor())->setCodigoDocumentoIdentidad('6')
																									->setNumeroDocumentoIdentidad($rsEmpresa['emp_ruc'])
																									->setNombreComercial($rsEmpresa['emp_razon_social'])
																									->setRazonSocial($rsEmpresa['emp_razon_social']));

						$sntDocumento->setCliente((new Cliente())->setCodigoDocumentoIdentidad($rsFctDocumento['tdc_codigo'])
																										->setNumeroDocumentoIdentidad($rsFctDocumento['doc_cli_nro_documento'] == '' ? '-' : $rsFctDocumento['doc_cli_nro_documento'])
																										->setNombreComercial($rsFctDocumento['doc_cli_nombre'])
																										->setRazonSocial($rsFctDocumento['doc_cli_nombre']));
						
						//1000	-	Impuesto General a las Ventas
						//1016	-	Impuesto a la Venta Arros Pilado
						//2000	-	Impuesto selectivo al consumo
						//9999	-	Otros tributos
						//sumatoria de estos totales
						$totalImpuestos = 0;

						if($rsFctDocumento['doc_igv'] != '0.00')
						{
							$totalImpuestos += $rsFctDocumento['doc_igv'];
						}						
						//falta suma los otros impuestos

						$sntDocumento->setTotalImpuestos(ftnFormatDecimal(bmgToDecimal($totalImpuestos)));

						//1000 - IGV Impuesto General a las Ventas
						if($rsFctDocumento['doc_total_gravadas'] != '0.00')
						{
							$codigoTipoTributo = '1000';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '1000']);

							$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_gravadas'])))
																																							->setImporteTributo(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_igv']))));
						}

						//1016 - Impuesto a la Venta Arroz Pilado

						//2000 - ISC Impuesto Selectivo al Consumo

						//9995 - Exportación
						if($rsFctDocumento['es_exportacion'])
						{							
							if($rsFctDocumento['doc_total_inafectas'] != '0.00')
							{
								$codigoTipoTributo = '9995';

								$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9995']);

								$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																								->setNombreTributo($rsTipoTributo['tit_nombre'])
																																								->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																								->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_inafectas'])))
																																								->setImporteTributo('0.00'));
							}
						}

						//9996 - Gratuito						
						if($rsFctDocumento['doc_total_gratuitas'] != '0.00')
						{
							$codigoTipoTributo = '9996';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9996']);

							$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_gratuitas'])))
																																							->setImporteTributo('0.00'));
						}

						//9997 - Exonerado						
						if($rsFctDocumento['doc_total_exoneradas'] != '0.00')
						{
							$codigoTipoTributo = '9997';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9997']);

							$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_exoneradas'])))
																																							->setImporteTributo('0.00'));
						}

						//9998 - Inafecto						
						if(!$rsFctDocumento['es_exportacion'])
						{
							$codigoTipoTributo = '9998';

							if($rsFctDocumento['doc_total_inafectas'] != '0.00')
							{
								$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9998']);

								$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																								->setNombreTributo($rsTipoTributo['tit_nombre'])
																																								->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																								->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_inafectas'])))
																																								->setImporteTributo('0.00'));
							}
						}

						//9999 - Otros tributos						
						if($rsFctDocumento['doc_otros_cargos'] != '0.00' || $rsFctDocumento['doc_otros_cargos'] != NULL)
						{
							$codigoTipoTributo = '9999';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9999']);

							/*$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal($rsFctDocumento['doc_otros_cargos']))
																																							->setImporteTributo('0.00'));*/
						}

						//Totales
						$montosTotales = new MontosTotales();

						$montosTotales->setTotalValorVenta(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['total_valor_venta'])));
						$montosTotales->setTotalPrecioVenta(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total'])));
						$montosTotales->setImporteTotal(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total'])));

						if($rsFctDocumento['doc_deduccion_anticipo'] == 1)
						{
							$montosTotales->setMontoPrepagado(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_anticipos'])));

							foreach ($rsFctDocumento['anticipos'] as $itemAnticipo)
							{
								if($itemAnticipo['doa_doc_tdd_id'] == 1)
								{
									$identificadorPago = '02';
								}
								elseif($itemAnticipo['doa_doc_tdd_id'] == 2)
								{
									$identificadorPago = '03';
								}

								$sntDocumento->setAnticipo((new Anticipo())->setIdentificadorPago($identificadorPago)
																													 ->setMontoAnticipado(ftnFormatDecimal(bmgToDecimal($itemAnticipo['doa_monto_anticipo'])))
																													 ->setSerieNumeroComprobante($itemAnticipo['doa_doc_serie_codigo'])
																													 ->setTipoDocumentoEmisor('6')
																													 ->setNumeroDocumentoEmisor($rsEmpresa['emp_ruc']));
							}
						}

						$sntDocumento->setMontosTotales($montosTotales);

						/*$sntDocumento->setMontosTotales((new MontosTotales())->setTotalValorVenta(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['total_valor_venta'])))
																																 ->setTotalPrecioVenta(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total'])))
																																 ->setImporteTotal(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total']))));*/

						$sntDocumento->setNumeroItem($rsFctDocumento['nro_items']);

						$correlativo = 1;

						// si hay detracción
						if($rsFctDocumento['doc_detraccion'] == 1)
						{
							$sntDocumento->setLeyeneda((new Leyenda())->setCodigo('2006')
																										    ->setDescripcion('Operación sujeta a detracción'));

							$detraccion = new Detraccion();

							if($rsFctDocumento['doc_cto_id'] == 24) //detracción principal
							{
								$detraccion->setCodigo($rsFctDocumento['doc_detraccion_codigo_bien_servicio'])
													 ->setNroCuentaBancaria($rsFctDocumento['doc_detraccion_nro_cuenta'])
													 ->setPorcentaje($rsFctDocumento['doc_detraccion_porcentaje'])
													 ->setMonto($rsFctDocumento['doc_detraccion_monto']);
							}
							elseif($rsFctDocumento['doc_cto_id'] == 25) //detracción de productos hidrobiologicos
							{
								$detraccion->setCodigo($rsFctDocumento['doc_detraccion_codigo_bien_servicio'])
													 ->setNroCuentaBancaria($rsFctDocumento['doc_detraccion_nro_cuenta'])
													 ->setPorcentaje($rsFctDocumento['doc_detraccion_porcentaje'])
													 ->setMonto($rsFctDocumento['doc_detraccion_monto'])
													 ->setMatriculaEmbarcacionPesquera($rsFctDocumento['doc_detraccion_matricula_embarcacion'])
													 ->setNombreEmbarcacionPesquera($rsFctDocumento['doc_detraccion_nombre_embarcacion'])
													 ->setTipoEspecieVendida($rsFctDocumento['doc_detraccion_descripcion_especie'])
													 ->setLugarDescarga($rsFctDocumento['doc_detraccion_lugar_descarga'])
													 ->setFechaDescarga($rsFctDocumento['doc_detraccion_fecha_descarga'])
													 ->setCantidadEspecieVendida($rsFctDocumento['doc_detraccion_cantidad_especie']);
							}
							elseif($rsFctDocumento['doc_cto_id'] == 26 || $rsFctDocumento['doc_cto_id'] == 27) //detracción transporte de carga
							{
								$detraccion->setCodigo($rsFctDocumento['doc_detraccion_codigo_bien_servicio'])
													 ->setNroCuentaBancaria($rsFctDocumento['doc_detraccion_nro_cuenta'])
													 ->setPorcentaje($rsFctDocumento['doc_detraccion_porcentaje'])
													 ->setMonto($rsFctDocumento['doc_detraccion_monto'])
													 ->setUbigeoPuntoOrigen($rsFctDocumento['doc_detraccion_ubigeo_punto_origen'])
													 ->setDireccionPuntoOrigen($rsFctDocumento['doc_detraccion_punto_origen'])
													 ->setUbigeoPuntoDestino($rsFctDocumento['doc_detraccion_ubigeo_punto_destino'])
													 ->setDireccionPuntoDestino($rsFctDocumento['doc_detraccion_punto_destino'])
													 ->setDetalleViaje($rsFctDocumento['doc_detraccion_detalle_viaje'])
													 ->setValRefServicioTransporte($rsFctDocumento['doc_detraccion_valref_servicio_transporte'])
													 ->setValRefCargaEfectiva($rsFctDocumento['doc_detraccion_valref_carga_efectiva'])
													 ->setValRefCargaUtil($rsFctDocumento['doc_detraccion_valref_carga_util_nominal'])
													 ->setConfiguracionVehicular($rsFctDocumento['doc_detraccion_configuracion_vehicular'])
													 ->setCargaUtilVehiculo($rsFctDocumento['doc_detraccion_carga_util_tm'])
													 ->setCargaEfectivaVehiculo($rsFctDocumento['doc_detraccion_carga_efectiva_tm'])
													 ->setValorReferencial($rsFctDocumento['doc_detraccion_valor_referencial_tm']);
							}

							$sntDocumento->setDetraccion($detraccion);
						}

						foreach ($rsFctDocumento['detalle'] as $item)
						{
							if($item['tai_codigo'] == 10) //cuando es Gravado - Operación Onerosa
							{
								$tasaTributo = $procentajeIGV;
							}
							else
							{
								$tasaTributo = '0.00';
							}

							if($item['tributo']['tit_codigo'] == '9996')
							{
								$valorUnitario = '0.00';
								$valorVenta = '0.00';
								$montoTotal = '0.00';
							}
							else
							{
								$valorUnitario = $item['dod_valor_unitario'];
								$valorVenta = ftnFormatDecimal(bmgToDecimal($item['dod_sub_total']));
								$montoTotal = $item['dod_igv'];
							}

							$sntDocumentoItem = new Item();
							$sntDocumentoItem->setNumeroItem($correlativo)
															 ->setCodigoUnidadMedida($item['tun_codigo'])
															 ->setCantidad(ftnFormatDecimal($item['dod_cantidad']))
															 ->setCodigoProducto($item['dod_art_codigo'])
															 ->setCodigoProductoSunat($item['cps_codigo_producto'])
															 ->setDescripcion($item['dod_art_descripcion'])
															 ->setValorUnitario($valorUnitario)
															 ->setPrecioVentaUnitario($item['dod_valor_unitario'])
															 ->setCodigoTipoPrecio($item['tpv_codigo'])
															 ->setValorVenta($valorVenta)
															 ->setMontoTotal($montoTotal)
															 ->setTaxSubTotal((new SubTotalImpuesto())->setCodigoTributo($item['tributo']['tit_codigo'])
																																	  		->setNombreTributo($item['tributo']['tit_nombre'])
																																	  		->setCodigoInternacionalTributo($item['tributo']['tit_un_ece'])
																																	  		->setTotalValor(ftnFormatDecimal(bmgToDecimal($item['dod_sub_total'])))
																																	  		->setImporteTributo($item['dod_igv'])
																																	  		->setTasaTributo($tasaTributo)
																												 					  		->setCodigoAfectacionTributo($item['tai_codigo']));
							
							if($rsFctDocumento['doc_detraccion'] == 1 && $correlativo == 1)
							{
								$sntDocumentoItem->setDetraccion($detraccion);
							}

							$sntDocumento->setItem($sntDocumentoItem);

							$correlativo++;
						}						

						$strXML = $sntDocumento->getDocumentoXml();
					}
					elseif($rsFctDocumento['tdd_codigo'] == SUNAT_COD_NOTA_CREDITO)
					{
						$tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();

						$rsFctTipoNotaCredito = $tblFctTipoNotaCredito->getRow(['tnc_id' => $rsFctDocumento['doc_tnc_id']]);

						$sntDocumento = new NotaCredito();

						$sntDocumento->setTipoOperacion($rsFctDocumento['cto_codigo'])
												 ->setSerieCorrelativo($rsFctDocumento['doc_serie_codigo'])
												 ->setFechaEmision($rsFctDocumento['doc_fecha_emision'])
												 ->setHoraEmision($rsFctDocumento['doc_hora_emision'])
												 ->setLeyeneda((new Leyenda())->setCodigo('1000')
																										  ->setDescripcion($rsFctDocumento['doc_total_letra']))
												 ->setNotaCredito($rsFctTipoNotaCredito['tnc_codigo'], $rsFctTipoNotaCredito['tnc_descripcion'])
												 ->setTipoMoneda($rsFctDocumento['tim_codigo']);
 						
						$rsFctDocumentoModifica = $tblFctDocumento->getDocumento($rsFctDocumento['doc_doc_id_modifica']);

						$sntDocumento->setDocumentoModifica($rsFctDocumentoModifica['tdd_codigo'], $rsFctDocumentoModifica['doc_serie_codigo']);

						if(count($rsFctDocumento['guias']) > 0)						
						{
							foreach($rsFctDocumento['guias'] as $itemGuia)
							{
								$sntDocumento->setGuias($itemGuia['tdd_codigo'], $itemGuia['dog_serie']);
							}
						}
												
						$sntDocumento->setEmisor((new Emisor())->setCodigoDocumentoIdentidad('6')
																									->setNumeroDocumentoIdentidad($rsEmpresa['emp_ruc'])
																									->setNombreComercial($rsEmpresa['emp_razon_social'])
																									->setRazonSocial($rsEmpresa['emp_razon_social']));

						$sntDocumento->setCliente((new Cliente())->setCodigoDocumentoIdentidad($rsFctDocumento['tdc_codigo'])
																										->setNumeroDocumentoIdentidad($rsFctDocumento['doc_cli_nro_documento'] == '' ? '-' : $rsFctDocumento['doc_cli_nro_documento'])
																										->setNombreComercial($rsFctDocumento['doc_cli_nombre'])
																										->setRazonSocial($rsFctDocumento['doc_cli_nombre']));
						
						//1000	-	Impuesto General a las Ventas
						//1016	-	Impuesto a la Venta Arros Pilado
						//2000	-	Impuesto selectivo al consumo
						//9999	-	Otros tributos
						//sumatoria de estos totales
						$totalImpuestos = 0;

						if($rsFctDocumento['doc_igv'] != '0.00')
						{
							$totalImpuestos += $rsFctDocumento['doc_igv'];
						}						
						//falta suma los otros impuestos

						$sntDocumento->setTotalImpuestos(ftnFormatDecimal(bmgToDecimal($totalImpuestos)));

						//1000 - IGV Impuesto General a las Ventas
						if($rsFctDocumento['doc_total_gravadas'] != '0.00')
						{
							$codigoTipoTributo = '1000';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '1000']);

							$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_gravadas'])))
																																							->setImporteTributo(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_igv']))));
						}

						//1016 - Impuesto a la Venta Arroz Pilado

						//2000 - ISC Impuesto Selectivo al Consumo

						//9995 - Exportación
						if($rsFctDocumento['es_exportacion'])
						{							
							if($rsFctDocumento['doc_total_inafectas'] != '0.00')
							{
								$codigoTipoTributo = '9995';

								$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9995']);

								$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																								->setNombreTributo($rsTipoTributo['tit_nombre'])
																																								->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																								->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_inafectas'])))
																																								->setImporteTributo('0.00'));
							}
						}

						//9996 - Gratuito						
						if($rsFctDocumento['doc_total_gratuitas'] != '0.00')
						{
							$codigoTipoTributo = '9996';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9996']);

							$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_gratuitas'])))
																																							->setImporteTributo('0.00'));
						}

						//9997 - Exonerado						
						if($rsFctDocumento['doc_total_exoneradas'] != '0.00')
						{
							$codigoTipoTributo = '9997';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9997']);

							$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_exoneradas'])))
																																							->setImporteTributo('0.00'));
						}

						//9998 - Inafecto						
						if(!$rsFctDocumento['es_exportacion'])
						{							
							if($rsFctDocumento['doc_total_inafectas'] != '0.00')
							{
								$codigoTipoTributo = '9998';

								$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9998']);

								$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																								->setNombreTributo($rsTipoTributo['tit_nombre'])
																																								->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																								->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_inafectas'])))
																																								->setImporteTributo('0.00'));
							}
						}

						//9999 - Otros tributos						
						if($rsFctDocumento['doc_otros_cargos'] != '0.00' || $rsFctDocumento['doc_otros_cargos'] != NULL)
						{
							$codigoTipoTributo = '9999';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9999']);

							/*$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal($rsFctDocumento['doc_otros_cargos']))
																																							->setImporteTributo('0.00'));*/
						}

						//Totales
						$montosTotales = new MontosTotales();

						$montosTotales->setTotalValorVenta(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['total_valor_venta'])));
						$montosTotales->setTotalPrecioVenta(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total'])));
						$montosTotales->setImporteTotal(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total'])));
						
						$sntDocumento->setMontosTotales($montosTotales);

						$correlativo = 1;

						foreach ($rsFctDocumento['detalle'] as $item)
						{
							if($item['tai_codigo'] == 10) //cuando es Gravado - Operación Onerosa
							{
								$tasaTributo = $procentajeIGV;
							}
							else
							{
								$tasaTributo = '0.00';
							}

							if($item['tributo']['tit_codigo'] == '9996')
							{
								$valorUnitario = '0.00';
								$valorVenta = '0.00';
								$montoTotal = '0.00';
							}
							else
							{
								$valorUnitario = $item['dod_valor_unitario'];
								$valorVenta = ftnFormatDecimal(bmgToDecimal($item['dod_sub_total']));
								$montoTotal = $item['dod_igv'];
							}

							$sntDocumentoItem = new Item();
							$sntDocumentoItem->setNumeroItem($correlativo)
															 ->setCodigoUnidadMedida($item['tun_codigo'])
															 ->setCantidad(ftnFormatDecimal($item['dod_cantidad']))
															 ->setCodigoProducto($item['dod_art_codigo'])
															 ->setCodigoProductoSunat('73131600')
															 ->setDescripcion($item['dod_art_descripcion'])
															 ->setValorUnitario($valorUnitario)
															 ->setPrecioVentaUnitario($item['dod_valor_unitario'])
															 ->setCodigoTipoPrecio($item['tpv_codigo'])
															 ->setValorVenta($valorVenta)
															 ->setMontoTotal($montoTotal)
															 ->setTaxSubTotal((new SubTotalImpuesto())->setCodigoTributo($item['tributo']['tit_codigo'])
																																	  		->setNombreTributo($item['tributo']['tit_nombre'])
																																	  		->setCodigoInternacionalTributo($item['tributo']['tit_un_ece'])
																																	  		->setTotalValor(ftnFormatDecimal(bmgToDecimal($item['dod_sub_total'])))
																																	  		->setImporteTributo($item['dod_igv'])
																																	  		->setTasaTributo($tasaTributo)
																												 					  		->setCodigoAfectacionTributo($item['tai_codigo']));
							
							$sntDocumento->setItem($sntDocumentoItem);

							$correlativo++;
						}						

						$strXML = $sntDocumento->getDocumentoXml();
					}
					elseif($rsFctDocumento['tdd_codigo'] == SUNAT_COD_NOTA_DEBITO)
					{
						$tblFctTipoNotaDebito = new Facturacion_Ds_FctTipoNotaDebito();

						$rsFctTipoNotaDebito = $tblFctTipoNotaDebito->getRow(['tnd_id' => $rsFctDocumento['doc_tnd_id']]);

						$sntDocumento = new NotaDebito();

						$sntDocumento->setSerieCorrelativo($rsFctDocumento['doc_serie_codigo'])
												 ->setFechaEmision($rsFctDocumento['doc_fecha_emision'])
												 ->setHoraEmision($rsFctDocumento['doc_hora_emision'])
												 ->setLeyeneda((new Leyenda())->setCodigo('1000')
																										  ->setDescripcion($rsFctDocumento['doc_total_letra']))
												 ->setNotaDedito($rsFctTipoNotaDebito['tnd_codigo'], $rsFctTipoNotaDebito['tnd_descripcion'])
												 ->setTipoMoneda($rsFctDocumento['tim_codigo']);
 						
						$rsFctDocumentoModifica = $tblFctDocumento->getDocumento($rsFctDocumento['doc_doc_id_modifica']);

						$sntDocumento->setDocumentoModifica($rsFctDocumentoModifica['tdd_codigo'], $rsFctDocumentoModifica['doc_serie_codigo']);

						if(count($rsFctDocumento['guias']) > 0)						
						{
							foreach($rsFctDocumento['guias'] as $itemGuia)
							{
								$sntDocumento->setGuias($itemGuia['tdd_codigo'], $itemGuia['dog_serie']);
							}
						}
												
						$sntDocumento->setEmisor((new Emisor())->setCodigoDocumentoIdentidad('6')
																									->setNumeroDocumentoIdentidad($rsEmpresa['emp_ruc'])
																									->setNombreComercial($rsEmpresa['emp_razon_social'])
																									->setRazonSocial($rsEmpresa['emp_razon_social']));

						$sntDocumento->setCliente((new Cliente())->setCodigoDocumentoIdentidad($rsFctDocumento['tdc_codigo'])
																										->setNumeroDocumentoIdentidad($rsFctDocumento['doc_cli_nro_documento'] == '' ? '-' : $rsFctDocumento['doc_cli_nro_documento'])
																										->setNombreComercial($rsFctDocumento['doc_cli_nombre'])
																										->setRazonSocial($rsFctDocumento['doc_cli_nombre']));
						
						//1000	-	Impuesto General a las Ventas
						//1016	-	Impuesto a la Venta Arros Pilado
						//2000	-	Impuesto selectivo al consumo
						//9999	-	Otros tributos
						//sumatoria de estos totales
						$totalImpuestos = 0;

						if($rsFctDocumento['doc_igv'] != '0.00')
						{
							$totalImpuestos += $rsFctDocumento['doc_igv'];
						}						
						//falta suma los otros impuestos

						$sntDocumento->setTotalImpuestos(ftnFormatDecimal(bmgToDecimal($totalImpuestos)));

						//1000 - IGV Impuesto General a las Ventas
						if($rsFctDocumento['doc_total_gravadas'] != '0.00')
						{
							$codigoTipoTributo = '1000';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '1000']);

							$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_gravadas'])))
																																							->setImporteTributo(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_igv']))));
						}

						//1016 - Impuesto a la Venta Arroz Pilado

						//2000 - ISC Impuesto Selectivo al Consumo

						//9995 - Exportación
						if($rsFctDocumento['es_exportacion'])
						{							
							if($rsFctDocumento['doc_total_inafectas'] != '0.00')
							{
								$codigoTipoTributo = '9995';

								$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9995']);

								$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																								->setNombreTributo($rsTipoTributo['tit_nombre'])
																																								->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																								->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_inafectas'])))
																																								->setImporteTributo('0.00'));
							}
						}

						//9996 - Gratuito						
						if($rsFctDocumento['doc_total_gratuitas'] != '0.00')
						{
							$codigoTipoTributo = '9996';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9996']);

							$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_gratuitas'])))
																																							->setImporteTributo('0.00'));
						}

						//9997 - Exonerado						
						if($rsFctDocumento['doc_total_exoneradas'] != '0.00')
						{
							$codigoTipoTributo = '9997';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9997']);

							$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_exoneradas'])))
																																							->setImporteTributo('0.00'));
						}

						//9998 - Inafecto						
						if(!$rsFctDocumento['es_exportacion'])
						{							
							if($rsFctDocumento['doc_total_inafectas'] != '0.00')
							{
								$codigoTipoTributo = '9998';

								$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9998']);

								$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																								->setNombreTributo($rsTipoTributo['tit_nombre'])
																																								->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																								->setTotalValor(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total_inafectas'])))
																																								->setImporteTributo('0.00'));
							}
						}

						//9999 - Otros tributos						
						if($rsFctDocumento['doc_otros_cargos'] != '0.00' || $rsFctDocumento['doc_otros_cargos'] != NULL)
						{
							$codigoTipoTributo = '9999';

							$rsTipoTributo = $tblTipoTributo->getRow(['tit_codigo' => '9999']);

							/*$sntDocumento->setSubTotalImpuesto((new SubTotalImpuesto())->setCodigoTributo($rsTipoTributo['tit_codigo'])
																																							->setNombreTributo($rsTipoTributo['tit_nombre'])
																																							->setCodigoInternacionalTributo($rsTipoTributo['tit_un_ece'])
																																							->setTotalValor(ftnFormatDecimal($rsFctDocumento['doc_otros_cargos']))
																																							->setImporteTributo('0.00'));*/
						}

						//Totales
						$montosTotales = new MontosTotales();

						$montosTotales->setImporteTotal(ftnFormatDecimal(bmgToDecimal($rsFctDocumento['doc_total'])));
						
						$sntDocumento->setMontosTotales($montosTotales);

						$correlativo = 1;

						foreach ($rsFctDocumento['detalle'] as $item)
						{
							if($item['tai_codigo'] == 10) //cuando es Gravado - Operación Onerosa
							{
								$tasaTributo = $procentajeIGV;
							}
							else
							{
								$tasaTributo = '0.00';
							}

							if($item['tributo']['tit_codigo'] == '9996')
							{
								$valorUnitario = '0.00';
								$valorVenta = '0.00';
								$montoTotal = '0.00';
							}
							else
							{
								$valorUnitario = $item['dod_valor_unitario'];
								$valorVenta = ftnFormatDecimal(bmgToDecimal($item['dod_sub_total']));
								$montoTotal = $item['dod_igv'];
							}

							$sntDocumentoItem = new Item();
							$sntDocumentoItem->setNumeroItem($correlativo)
															 ->setCodigoUnidadMedida($item['tun_codigo'])
															 ->setCantidad(ftnFormatDecimal($item['dod_cantidad']))
															 ->setCodigoProducto($item['dod_art_codigo'])
															 ->setCodigoProductoSunat('73131600')
															 ->setDescripcion($item['dod_art_descripcion'])
															 ->setValorUnitario($valorUnitario)
															 ->setPrecioVentaUnitario($item['dod_valor_unitario'])
															 ->setCodigoTipoPrecio($item['tpv_codigo'])
															 ->setValorVenta($valorVenta)
															 ->setMontoTotal($montoTotal)
															 ->setTaxSubTotal((new SubTotalImpuesto())->setCodigoTributo($item['tributo']['tit_codigo'])
																																	  		->setNombreTributo($item['tributo']['tit_nombre'])
																																	  		->setCodigoInternacionalTributo($item['tributo']['tit_un_ece'])
																																	  		->setTotalValor(ftnFormatDecimal(bmgToDecimal($item['dod_sub_total'])))
																																	  		->setImporteTributo($item['dod_igv'])
																																	  		->setTasaTributo($tasaTributo)
																												 					  		->setCodigoAfectacionTributo($item['tai_codigo']));
							
							$sntDocumento->setItem($sntDocumentoItem);

							$correlativo++;
						}						

						$strXML = $sntDocumento->getDocumentoXml();
					}

					if($strXML !== FALSE)
					{
						$datos = ['signature' 		=> $rsEmpresa['emp_ruc'],
											'url_cert_key' 		=> constant('CERT_PRIVATE_PFX_EMP_'.$idEmpresa),
				              'es_pfx'          => true,
				              'pass_pfx'        => constant('CERT_PRIVATE_PSS_EMP_'.$idEmpresa),
				              'dir_name'        => constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa),
				              'file_name'       => $rsEmpresa['emp_ruc'].'-'.$rsFctDocumento['tdd_codigo'].'-'.$rsFctDocumento['doc_serie_codigo'],
				              'str_xml'         => $strXML
				             ];
    
				    $firma = new Firmar($datos);
				    
				    $result = $firma->generar();
				    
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
		header('Content-Type: application/json');

		$idDocumento = $_POST['idDocumento'];

		$status = 1;

		if($idDocumento != '')
		{
			$tblFctDocumento = new Facturacion_Ds_FctDocumento();

			$rsFctDocumento = $tblFctDocumento->getRow(['doc_id' => $idDocumento, 'doc_estado' => 3]); // Estado:3 cuando esta aprobado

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

			    $feedSoapContent = (new FeedSoapContent())
			                            ->setMethod(SUNAT_METHOD_SENDBILL) 
			                            ->setUserName(constant('RUC_EMP_'.$idEmpresa).constant('SUNAT_USER_EMP_'.$idEmpresa))
			                            ->setPassword(constant('SUNAT_PASS_EMP_'.$idEmpresa))
			                            ->setFileName($rsFctDocumento['doc_nombre_archivo'].'.zip')
			                            ->setContentFile(base64_encode(file_get_contents(constant('DIR_FACTURACION_EMP_SEND_'.$idEmpresa).DS.$rsFctDocumento['doc_nombre_archivo'].'.zip')));

			    $strXML = $xmlService->write('soapenv:Envelope',$feedSoapContent);
			    //var_dump($strXML); exit();

			    /*$soapCliente = new FeedSoap(SUNAT_URL_WEBSERVICES, ['trace' => 1, 'exceptions' => 0], $strXML);			    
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

					      	$datosDocumento['doc_estado_sunat'] = 1; // Enviado pero con excepciones
					      	$datosDocumentoSunat['dsu_estado'] = 1; // Enviado pero con excepciones
					      }
					      else
					      {
					      	$datosDocumento['doc_estado_sunat'] = 4; // Enviado correctamente
					      	$datosDocumentoSunat['dsu_estado'] = 4; // Enviado correctamente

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
					                                 
					    /*$feedSoapConsult = (new Facturial\Invoice\FeedSoapConsult())
					                            ->setUserName(constant('RUC_EMP_'.$idEmpresa).constant('SUNAT_USER_EMP_'.$idEmpresa))
					                            ->setPassword(constant('SUNAT_PASS_EMP_'.$idEmpresa))
					                            ->setRucComprobante((constant('RUC_EMP_'.$idEmpresa))
					                            ->setTipoComprobante($rsFctTipoDocumento['tdd_codigo'])
					                            ->setSerieComprobante($rsFctDocumento['doc_dos_serie'])
					                            ->setNumeroComprobante($rsFctDocumento['doc_codigo']);*/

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
}