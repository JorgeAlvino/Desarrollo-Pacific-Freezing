<?php

	class Pedidos_Fe_Svc_ProcesosAtencionPedido
	{
		public function obtenerPedido()
		{
			$codigoPedido = $_POST['codigoPedido'];
			$idEmpresaDestino = $_POST['idEmpresaDestino'];
			$idEmpresaOrganizacionDestino = $_POST['idEmpresaOrganizacionDestino'];

			if($codigoPedido != '')
			{
				if(strlen($codigoPedido) == 13)
				{
					$codigoBusqueda = $codigoPedido;
				}
				else
				{
					$arrayCodigo = explode('-', $codigoPedido);

					if(count($arrayCodigo) == 2)
					{
						$codigoBusqueda = $arrayCodigo[0] . '-' . str_pad($arrayCodigo[1], 8, '0', STR_PAD_LEFT);
					}
					else
					{
						$tblPeriodo = new Main_Ds_Periodo();

						$rsPeriodoActual = $tblPeriodo->getPeriodoActual();

						if($rsPeriodoActual !== FALSE)
						{
							$codigoBusqueda = $rsPeriodoActual['prd_periodo'].'-'.str_pad($arrayCodigo[0], 8, '0', STR_PAD_LEFT); //ojo con el 2016
						}
						else
						{
							$codigoBusqueda = '2016-' . str_pad($arrayCodigo[0], 8, '0', STR_PAD_LEFT); //ojo con el 2016
						}

					}
				}

				if($codigoBusqueda != '')
				{
					$tblPedido = new Pedidos_Ds_Pedido();

					$rsPedido = $tblPedido->getPedidoPorCodigoAtencion($codigoBusqueda, $idEmpresaDestino, $idEmpresaOrganizacionDestino);

					if($rsPedido !== FALSE)
					{
						Pedidos_Fe_Wgt_AtencionPedido::render($rsPedido);
					}
				}
			}
		}

		public function atenderPedido()
		{
			$status = 1;

			if(isset($_POST['AP_iptIdDetalle']) && $_POST['AP_iptIdDetalle'] != '' && $_POST['AP_idPedido'] != '')				
			{
				$tblPedido = new Pedidos_Ds_Pedido();

				$rsPedido = $tblPedido->getPedidoPorIdAtencion($_POST['AP_idPedido']);

				if($rsPedido !== FALSE)
				{
					$atencion = TRUE;

					$listPedidoDetalle = array();

					if($rsPedido['ped_estado'] == 2 || $rsPedido['ped_estado'] == 3)
					{
						$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
						$tblArticuloStock = new Articulos_Ds_ArticuloStock();
						$tblPedidoDetallePersonaDescuento = new Pedidos_Ds_PedidoDetallePersonaDescuento();

						foreach($_POST['AP_iptIdDetalle'] as $item)
						{
							$rsPedidoDetalle = $tblPedidoDetalle->getPedidoDetalleItemIdAtencion($item);							
							
							if($rsPedidoDetalle !== FALSE)
							{
								if($rsPedidoDetalle['pdd_art_id'] == 0 && $rsPedidoDetalle['pdd_art_id_asignado'] > 0)
								{
									$idArticulo = $rsPedidoDetalle['pdd_art_id_asignado'];
								}
								else
								{
									$idArticulo = $rsPedidoDetalle['pdd_art_id'];
								}
									
								if($rsPedidoDetalle['pdd_estado'] == 2 || $rsPedidoDetalle['pdd_estado'] == 3)
								{
									$rsArticuloStock = $tblArticuloStock->verificarStock($idArticulo, $rsPedidoDetalle['pdd_emp_id_destino'], $rsPedidoDetalle['pdd_emo_id_destino']);
									
									if($rsArticuloStock !== FALSE)
									{
										if($rsPedidoDetalle['pdd_es_reposicion'] == 1)
										{
											if($_POST['AP_iptCantAtencion'][$item] > 0)
											{
												if(bmgToDecimal($rsPedidoDetalle['pdd_cantidad'], 4) >= bmgToDecimal(($_POST['AP_iptCantAtencion'][$item] + $rsPedidoDetalle['pdd_cantidad_atendido']), 4))
												{
													$rsPedidoDetalle['cantidad_atender'] = $_POST['AP_iptCantAtencion'][$item];

													$rsPedidoDetalle['id_articulo_stock'] = $rsArticuloStock['ars_id'];

													$listPedidoDetalle[] = $rsPedidoDetalle;
												}
												else
												{
													$atencion = FALSE;
													$errorAtencion = 'La cantidad que quieres atender es mayor al que se requiere';
													break;
												}
											}
											else
											{
												$atencion = FALSE;
												$errorAtencion = 'La cantidad que quieres atender debe de ser mayor a 0 (cero)';
												break;
											}
										}
										else
										{
											if($_POST['AP_iptCantAtencion'][$item] > 0)
											{
												if(bmgToDecimal($rsArticuloStock['ars_disponible'], 4) >= bmgToDecimal($_POST['AP_iptCantAtencion'][$item], 4))
												{
													if(bmgToDecimal($rsPedidoDetalle['pdd_cantidad'], 4) >= bmgToDecimal(($_POST['AP_iptCantAtencion'][$item] + $rsPedidoDetalle['pdd_cantidad_atendido']), 4))
													{
														$rsPedidoDetalle['cantidad_atender'] = $_POST['AP_iptCantAtencion'][$item];

														$rsPedidoDetalle['id_articulo_stock'] = $rsArticuloStock['ars_id'];

														$listPedidoDetalle[] = $rsPedidoDetalle;
													}
													else
													{
														$atencion = FALSE;
														$errorAtencion = 'La cantidad que quieres atender es mayor al que se requiere';
														break;
													}
												}
												else
												{
													$atencion = FALSE;
													$errorAtencion = 'El stock disponible es menor a la cantidad que se quiere atender';
													break;
												}
											}
											else
											{
												$atencion = FALSE;
												$errorAtencion = 'La cantidad que quieres atender debe de ser mayor a 0 (cero)';
												break;
											}
										}
									}
									else
									{
										$atencion = FALSE;
										$errorAtencion = 'No se encuentra el stock para el articulo, contáctese con el administrador del sistema';
										break;
									}
								}
								else
								{
									$atencion = FALSE;
									$errorAtencion = 'Los items ya fueron atendidos';
									break;
								}
							}
							else
							{
								$atencion = FALSE;
								$errorAtencion = 'No hay items disponibles para la atención';
								break;
							}
						}
						
						if($atencion)
						{
							//registro sucesos
							global $scs;

							//registro notificacion
							global $ntf;

							$tblPedidoAtencion = new Pedidos_Ds_PedidoAtencion();
							$correlativo = $tblPedidoAtencion->getCorrelativo($rsPedido['ped_emp_id_destino']);

							$fechaRegistro = new DateTime();

							$tblPeriodo = new Main_Ds_Periodo();
							$rsPeriodo = $tblPeriodo->getPeriodoActual();
							$codigoPedidoAtencion = $rsPeriodo['prd_periodo'] . '-' . str_pad((int)$correlativo + 1, 8, "0", STR_PAD_LEFT);

							$datosPedidoAtencion = array('pea_ped_id' => $rsPedido['ped_id'],
																					 'pea_periodo' => $rsPeriodo['prd_periodo'],
																					 'pea_correlativo' => (int)$correlativo + 1,
																					 'pea_codigo' => $codigoPedidoAtencion,
																					 'pea_emp_id_origen' => $rsPedido['ped_emp_id_origen'],
																					 'pea_emo_id_origen' => $rsPedido['ped_emo_id_origen'],
																					 'pea_emp_id_destino' => $rsPedido['ped_emp_id_destino'],
																					 'pea_emo_id_destino' => $rsPedido['ped_emo_id_destino'],
																					 'pea_fecha_creacion' =>  $fechaRegistro->format('Y-m-d'),
																					 'pea_hora_creacion' => $fechaRegistro->format('H:i:s'),
																					 'pea_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']);
						
							$idPedidoAtencion = $tblPedidoAtencion->insert($datosPedidoAtencion);

							if($idPedidoAtencion !== FALSE)
							{
								$tblPedidoAtencionDetalle = new Pedidos_Ds_PedidoAtencionDetalle();

								foreach($listPedidoDetalle as $itemDetalle)
								{
									$datosPedidoAtencionDetalle = array('pad_ped_id' => $rsPedido['ped_id'],
																											'pad_pea_id' => $idPedidoAtencion,
																											'pad_pdd_id' => $itemDetalle['pdd_id'],
																											'pad_emp_id_origen' => $itemDetalle['pdd_emp_id_origen'],
																											'pad_emo_id_origen' => $itemDetalle['pdd_emo_id_origen'],
																											'pad_emp_id_destino' => $itemDetalle['pdd_emp_id_destino'],
																											'pad_emo_id_destino' => $itemDetalle['pdd_emo_id_destino'],
																											'pad_pdd_cantidad' => $itemDetalle['pdd_cantidad'], 
																											'pad_pdd_atendido' => $itemDetalle['cantidad_atender'],
																											'pad_fecha_creacion' => $fechaRegistro->format('Y-m-d'),
																											'pad_hora_creacion' => $fechaRegistro->format('H:i:s'),
																											'pad_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']);

									$idPedidoAtencionDetalle = $tblPedidoAtencionDetalle->insert($datosPedidoAtencionDetalle);

									if($idPedidoAtencionDetalle !== FALSE)
									{
										$cantidadAtendido = $itemDetalle['cantidad_atender'] + $itemDetalle['pdd_cantidad_atendido'];

										$datosUptPedidoDetalle = array('pdd_cantidad_atendido' => $cantidadAtendido);

										if($cantidadAtendido == $itemDetalle['pdd_cantidad'])
										{
											$datosUptPedidoDetalle['pdd_estado'] = 4; // item atendido;
											$hitoPedidoItem = HITO_PEDIDO_ITEM_ATENDIDO;

											//Actualizar los descuentos en cobro y asignar las semanas de descuento;
											$tblPedidoDetallePersonaDescuento->enCobroListaDescuentos($rsPedido['ped_id'], $itemDetalle['pdd_id'], $itemDetalle['pdd_prs_id']);
										}
										else
										{
											$datosUptPedidoDetalle['pdd_estado'] = 3; // item en atención;
											$hitoPedidoItem = HITO_PEDIDO_ITEM_ATENDIENDO;
										}

										$tblPedidoDetalle->update($datosUptPedidoDetalle, array('conditions' => 'pdd_id = ?', 'bind' => array($itemDetalle['pdd_id'])));

										$datosPedidoAtencionDetalle['pad_id'] = $idPedidoAtencionDetalle;
										/*registrar suceso*/ //ojo con los datos de empresa y almacen
										$scs->registrarSuceso(PROC_PEDIDO_ITEM, $itemDetalle['pdd_id'], $hitoPedidoItem, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosPedidoAtencionDetalle);
			
										//actualizar el stock /* procedimiento delicado OJO*/
										if($itemDetalle['pdd_es_reposicion'] == 0) //solo se descontara el stock cuando no es reposicion
										{
											if($itemDetalle['id_articulo_stock'] != '')
											{
												$tblArticuloStock->actualizarStock($itemDetalle['id_articulo_stock'], $itemDetalle['cantidad_atender']);
											}
										}
									}
								}

								$datoRespuesta = $tblPedidoDetalle->vefificarItemsAtendidos($rsPedido['ped_id']);

								if($datoRespuesta)
								{
									$datosUptPedido['ped_estado'] = 4; //pedido atendido;
									$hitoPedido = HITO_PEDIDO_ATENDIDO;
								}
								else
								{
									$datosUptPedido['ped_estado'] = 3; //pedido en atención;
									$hitoPedido = HITO_PEDIDO_ATENDIENDO;
								}

								$tblPedido->update($datosUptPedido, array('conditions' => 'ped_id = ?', 'bind' => array($rsPedido['ped_id'])));

								$datosPedidoAtencion['pea_id'] = $idPedidoAtencion;

								if(($rsPedido['ped_estado'] == 2 && $datosUptPedido['ped_estado'] == 3) || $datosUptPedido['ped_estado'] == 4)
								{
									/*registrar suceso*/ //ojo con los datos de empresa y almacen
									$idSuceso = $scs->registrarSuceso(PROC_PEDIDO, $rsPedido['ped_id'], $hitoPedido, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosPedidoAtencion);

									if($datosUptPedido['ped_estado'] == 4)
									{
										$ntf->notificarAtencionPedido($idSuceso, $rsPedido['ped_id']);
									}
								}

								$status = 2;

								$nombrePdf = Pedidos_Fe_Wgt_PdfDocumentoAtencionPedido::render($idPedidoAtencion);

								if($nombrePdf !== FALSE)
								{
									$datos['file'] = $nombrePdf;
								}

								$datos['idAtencion'] = $idPedidoAtencion;
							}
							else
							{
								$status = 1;
								$error = 'No se ha procesado correctamente la atención del pedido';
							}
						}
						else
						{
							$status = 1;
							//$error = 'Los items elegidos para la atención no cumplen con los parámetros establecidos';
							$error = $errorAtencion;
						}
					}
					else
					{
						$status = 1;
						$error = 'El pedido no se puede procesar por que esta en los parámetros establecidos';
					}
				}
				else
				{
					$status = 1;
					$error = 'El pedido no se puede procesar';
				}
			}
			else
			{
				$status = 1;
				$error = 'No hay datos necesarios para procesar la acción';
			}

			$response = array('status' => $status, 'error' => $error, 'datos' => $datos);
			echo json_encode($response);
			exit();
		}
		
		public function reImpresionDocumentoAtencionPedido()
		{
			header('Content-Type: application/json');
			
			$idPedido = $_POST['idPedido'];

			$status = 1;

			if($idPedido !== FALSE)
			{
				$tblPedidoAtencion = new Pedidos_Ds_PedidoAtencion();
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('pa' => TBL_PEDIDO_ATENCION),array('pea_id'))
						->where('pea_ped_id = ?', $idPedido)
						->order('pea_fecha_creacion DESC')
						->order('pea_hora_creacion DESC');

				$sql->prepare();

				//$rsPedidoAtencion = $tblPedidoAtencion->getRow(array('pea_ped_id' => $idPedido));
				$rsPedidoAtencion = $sql->fetchRow();

				if($rsPedidoAtencion !== FALSE)
				{
					$status = 2;

					$nombrePdf = Pedidos_Fe_Wgt_PdfDocumentoAtencionPedido::render($rsPedidoAtencion['pea_id']);

					if($nombrePdf !== FALSE)
					{
						$datos['file'] = $nombrePdf;
					}

					$datos['idAtencion'] = $idPedidoAtencion;
					
				}
			}

			$response = array('status' => $status, 'error' => $error, 'datos' => $datos);
			echo json_encode($response);
			exit();
		}
		
		public function generarDocumentoAtencionPedido()
		{
			//header('Content-Type: application/json');
			$_POST['idPedidoAtencion'] = 1;
			$status = 1;

			if($_POST['idPedidoAtencion'] != '')
			{
				$nombreFile = Pedidos_Fe_Wgt_PdfDocumentoAtencionPedido::render($_POST['idPedidoAtencion']);

				if($nombreFile !== FALSE)
				{
					$status = 2;
				}
			}

			$response = array('status' => $status, 'file' => $nombreFile);
			echo json_encode($response);
			exit();
		}
	}