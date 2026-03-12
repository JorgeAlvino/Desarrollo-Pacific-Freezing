<?php

class Programacion_Fe_Svc_ProcesosListadoProgramacionDetalle
{
	public function verProgramacionItem()
	{
		echo (new Programacion_Fe_Wgt_ContenidoResumenProgramacionItem())->render();
	}

	public function contenidoCambiarProgramacionPago()
	{
		(new Programacion_Fe_Wgt_ContenidoCambiarProgramacionPago())->render();
	}

	public function listadoDocumentosProgramados()
	{
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_pagos']['listado_programacion_detalle']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();
		$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_ORDENES_PAGO);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_ORDENES_PAGO);
		}

		$rsPrpProgramacionDetalle = $tblPrpProgramacionDetalle->getListaProgramacionDetalle($params);
		$listaProgramacionDetalle = array();

		if (count($rsPrpProgramacionDetalle['rs']) > 0) {
			foreach ($rsPrpProgramacionDetalle['rs'] as $key => $item) {

				$tool = '<a id="tool' . $item['pgd_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['pgd_id'] . '">';

				$tool .= '<li class="mdl-menu__item"><a class="LP_linkVerProgramacionItem" data-idprogramacionitem="' . $item['pgd_id'] . '"><i class="material-icons">assignment</i> <span>Ver pago</span></a></li>';

				if ($item['pgd_estado'] == DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PENDIENTE) {
					$estado = DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_PENDIENTE;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lviolet-_ext"></i> ' . DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_PENDIENTE;

					if ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_GERENCIAL) {
						$tool .= '<li class="mdl-menu__item"><a class="LP_linkCambiarProgramacion" data-idprogramacionitem="' . $item['pgd_id'] . '" href="#"><i class="material-icons">input</i> <span>Cambiar programación</span></a></li>';
					}
				} elseif ($item['pgd_estado'] == DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_EN_PROCESO) {
					$estado = DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_EN_PROCESO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-oreange-_ext"></i> ' . DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_EN_PROCESO;
				} elseif ($item['pgd_estado'] == DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PAGADO) {
					$estado = DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_PAGADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lgreen-_ext"></i> ' . DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_PAGADO;
				} elseif ($item['pgd_estado'] == DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_REPROGRAMADO) {
					$estado = DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_REPROGRAMADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-violetl-_ext"></i> ' . DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_REPROGRAMADO;

					if ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_GERENCIAL) {
						$tool .= '<li class="mdl-menu__item"><a class="LP_linkCambiarProgramacion" data-idprogramacionitem="' . $item['pgd_id'] . '" href="#"><i class="material-icons">input</i> <span>Cambiar programación</span></a></li>';
					}
				}

				if ($item['dcc_id'] != '') // ES UNA CUOTA
				{
					$numeroCuota = $item['dcc_numero'];
				} else {
					$numeroCuota = '- - -';
				}

				if ($item['drc_por_defecto'] == 1) // SI EL PROVEEDOR TIENE UNA CUENTA POR DEFECTO
				{
					$banco = $item['efi_abreviacion'];
					//$tipoCuenta = $item['tcu_abreviatura'];
				} else {
					if ($item['dcc_id'] != '') // ES UNA CUOTA
					{
						$banco = $item['efi_abreviacion_cuota'];
						//$tipoCuenta = $item['tcu_abreviatura_cuota'];
					} else {
						$banco = $item['efi_abreviacion'];
						//$tipoCuenta = $item['tcu_abreviatura'];
					}
				}

				$tool .= '</ul>';

				if ($item['dcu_version'] == '2') {
					$rsOrdenPago = $tblDcnDocumentoOrdenPago->getRow(['op_id' => $item['pgd_op_id']]);
					$rsOrdenPago['op_tipo_regimen'] == 3 ? $retencion = $rsOrdenPago['op_importe_retenido'] : $retencion = '- - -';
				} else {
					$retencion = $item['retencion'];
				}


				$listaProgramacionDetalle[$key] =	[
					'id_item' 			=> $item['pgd_id'],
					'tool' 				=> $tool,
					'estado' 			=> $estado,
					'tpl_estado' 		=> $tplEstado,
					'f_vencimiento' 	=> $item['dcu_fecha_vencimiento'],
					'nombre_proveedor' 	=> ucwords(mb_strtolower($item['dcu_rte_nombre'])),
					'codigo_proveedor' 	=> $item['dcu_rte_numero'],
					'tipo_documento' 	=> $item['tdo_nombre'],
					'serie_documento' 	=> $item['dcu_serie'],
					'numero_documento' 	=> $item['dcu_numero'],
					//'es_letra' 			=> '- - -',
					'contiene'             => $item['dcu_contiene'],
					'numero_cuota' 		=> $numeroCuota,
					'tipo_pago' 		=> $item['ptp_nombre'],
					'forma_pago' 		=> $item['pfp_nombre'],
					'tipo_moneda' 		=> $item['tim_codigo'],
					//'importe' 			=> $item['pgd_monto_pago'],
					'importe' 			=> $item['op_importe'],
					'detraccion' 		=> $item['detraccion'],
					'retencion' 		=> $retencion,
					'banco' 			=> $banco,
					'area' 				=> $item['ema_area'],
					'localidad' 		=> $item['loc_nombre'],
					'f_registro' 		=> $item['pgd_fecha_registro'],
					'h_registro' 		=> $item['pgd_hora_registro'],
					'importe_nc'            => 0,
                    'importe_nd'            => 0,
					'importe_neto'          => 0
				];

				if($item['dcu_nota_dcu_id']){

                    $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

                    $item['dcu_nota_dcu_id'] = explode(',',str_replace(["[", "]", '"'], "", $item['dcu_nota_dcu_id']));

                    foreach($item['dcu_nota_dcu_id'] as $nota){

                        $rsNota = $tblDcnDocumento->getRow(['dcu_id' => $nota]);

                        if (in_array($rsNota['dcu_tdo_id'], [15, 16])) { // 15: nota de credito electronico | 16: nota de credito manual

                            $item['dcu_importe_neto'] += $rsNota['dcu_importe_aplicado'];
                            $listaProgramacionDetalle[$key]['importe_nc'] += $rsNota['dcu_importe_aplicado'];
                        }

                        if (in_array($rsNota['dcu_tdo_id'], [17, 18])) { // 17: nota de debito electronico | 18: nota de debito manual

                            $item['dcu_importe_neto'] -= $rsNota['dcu_importe_aplicado'];

                            $listaProgramacionDetalle[$key]['importe_nd'] += $rsNota['dcu_importe_aplicado'];
                            
                        }

                    }

                    $listaProgramacionDetalle[$key]['importe_neto'] = $item['tim_simbolo'] . ' ' . $item['dcu_importe_neto'];
                    $listaProgramacionDetalle[$key]['importe_nc'] = $item['tim_simbolo'] . ' ' . $listaProgramacionDetalle[$key]['importe_nc'];
                    $listaProgramacionDetalle[$key]['importe_nd'] = $item['tim_simbolo'] . ' ' . $listaProgramacionDetalle[$key]['importe_nd'];

                }
			}
		}

		$response = ['data' => $listaProgramacionDetalle, 'count' => $rsPrpProgramacionDetalle['total']];
		echo $callback . '(' . json_encode($response) . ')';
	}

	public function cambiarProgramacionPago()
	{
		header('Content-Type: application/json');

		if ($_POST['LP_iptIdProgramacionItem'] == '') {
			$error['LP_iptIdProgramacionItem'] = 'Item no definido';
		}

		if ($_POST['LP_iptPeriodoSemana'] == 0) {
			$error['LP_iptPeriodoSemana'] = 'Seleccione una semana';
		}

		if ($_POST['LP_iptMotivo'] == '') {
			$error['LP_iptMotivo'] = 'Ingrese un motivo';
		}

		$tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
		$tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
		$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();
		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
		$tblOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

		$rsPeriodoSemanaIso = $tblPeriodoSemanaIso->getRow(['pdi_id' => $_POST['LP_iptPeriodoSemana']]);
		$rsPrpProgramacionDetalle = $tblPrpProgramacionDetalle->getRow(['pgd_id' => $_POST['LP_iptIdProgramacionItem']]);

		$rsPrpProgramacion = $tblPrpProgramacion->getsetProgramacionEmpresaPeriodoSemana($rsPrpProgramacionDetalle['pgd_emp_id'], $rsPrpProgramacionDetalle['pgd_loc_id'], $rsPeriodoSemanaIso['pdi_prd_id'], $rsPeriodoSemanaIso['pdi_id']);

		if ($rsPrpProgramacion !== FALSE) {
			$tblPrpProgramacionDetalle->update(['pgd_prg_id' => $rsPrpProgramacion['prg_id'], 'pgd_pdi_id' => $rsPeriodoSemanaIso['pdi_id'], 'pgd_estado' => DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_REPROGRAMADO], ['conditions' => 'pgd_id = ?', 'bind' => [$rsPrpProgramacionDetalle['pgd_id']]]);

			if ($rsPrpProgramacionDetalle['pgd_dcc_id'] != '') // SI ES CUOTA
			{
				$tblDcnDocumentoCuota->actualizarEstado($rsPrpProgramacionDetalle['pgd_dcc_id'], DCN_DOCUMENTO_CUOTA_ESTADO_ID_REPROGRAMADO, $_POST['LP_iptMotivo']);
				$tblDcnDocumentoCuota->update(['dcc_pdi_id' => $rsPeriodoSemanaIso['pdi_id']], ['conditions' => 'dcc_id = ?', 'bind' => [$rsPrpProgramacionDetalle['pgd_dcc_id']]]);
			} else {
				$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $rsPrpProgramacionDetalle['pgd_dcu_id']]);
				if ($rsDcnDocumento['dcu_cdo_id'] == 1 && $rsDcnDocumento['dcu_version'] == 2) {
					$tblOrdenPago->actualizarEstadoNuevo($rsPrpProgramacionDetalle['pgd_op_id'], DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO, $_POST['LP_iptMotivo']);
					$tblOrdenPago->update(['op_pdi_id' => $rsPeriodoSemanaIso['pdi_id']], ['conditions' => 'op_id = ?', 'bind' => [$rsPrpProgramacionDetalle['pgd_op_id']]]);
				} else {
					$tblDcnDocumento->actualizarEstado($rsPrpProgramacionDetalle['pgd_dcu_id'], DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO, $_POST['LP_iptMotivo']);
					$tblDcnDocumento->update(['dcu_pdi_id' => $rsPeriodoSemanaIso['pdi_id']], ['conditions' => 'dcu_id = ?', 'bind' => [$rsPrpProgramacionDetalle['pgd_dcu_id']]]);
				}
			}

			echo json_encode(['status' => 2]);
			exit();
		}
	}

	public function validarProgramacion()
	{
		header('Content-Type: application/json');

		$status = 1;
		$error = '';

		if ($_POST['idProgramacion'] != '' && $_POST['idDocumento'] != '' && $_POST['idPeriodoSemana'] != '') {
			$tblPeriodo = new Main_Ds_Periodo();
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
			$tblDcnProgramacion = new Documentos_Ds_DcnProgramacion();
			$tblDcnProgramacionDetalle = new Documentos_Ds_DcnProgramacionDetalle();

			//$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['idDocumento']]);
			$rsDcnProgramacion = $tblDcnProgramacion->getRow(['dpr_id' => $_POST['idProgramacion']]);

			if ($rsDcnProgramacion !== FALSE) {
				$nuevoIdProgramacion = $tblDcnProgramacion->getProgramacionEmpresaPeriodoSemana($rsDcnProgramacion['dpr_empp_id'], $rsDcnProgramacion['dpr_prd_id'], $_POST['idPeriodoSemana']);

				if ($nuevoIdProgramacion !== FALSE) {
					if ($rsDcnProgramacion['dpr_id'] != $nuevoIdProgramacion) {
						$rsNuevaDcnProgramacion = $tblDcnProgramacion->getRow(['dpr_id' => $nuevoIdProgramacion]);

						if ($rsNuevaDcnProgramacion['dpr_estado'] == 1) {
							$status = 2;
						} else {
							$error = 'programación ya esta atendida';
						}
					} else {
						$error = 'Es la misma semana de programación';
					}
				} else {
					$status = 2;
					$error = 'No hay programación para la semana que selecciono, ¿Desea crearlo?';
				}
			}
		}

		echo json_encode(['status' => $status, 'error' => $error]);
	}

	public function prepararImportacionPagos()
	{
		echo Programacion_Fe_Wgt_ContenidoImportacionPagos::render();
	}

	public function validarArchivoPagos()
	{
		header('Content-Type: application/json');

		$status = 1;

		if (is_array($_SESSION['_prepareListaPago']['archivo_xls'])) {
			$archivoXls = $_SESSION['_prepareListaPago']['archivo_xls']['file_tmp'];

			$tipoPago = $_SESSION['_prepareListaPago']['tipo_pago'];

			if (file_exists(DATA_DIR . DS . 'file' . DS . 'tmp' . DS . $archivoXls)) {
				$abcOrdIni = 65;
				$abcOrdFin = 90;

				if ($tipoPago == 1) // Cuando es productos
				{
					$composeList = [];
					$abcList = [];
					$infoList = [];

					// Columnas válidas del excel
					$listColumnValid = [
						'A' 	=> 'area',
						'B' 	=> 'pedido',
						'C' 	=> 'codigo',
						'D' 	=> 'descripcion',
						'E' 	=> 'especificaciones',
						'G' 	=> 'cantidad_solicitado',
						'R' 	=> 'cantidad_autorizado',
						'T' 	=> 'proveedor',
						'AI' 	=> 'lugar_medio_pago',
						'AJ' 	=> 'moneda',
						'AK' 	=> 'importe',
						'AP' 	=> 'neto_pagar',
						'AQ' 	=> 'forma_pago',
						'AR' 	=> 'tipo_pago'
					];

					$listMedioPago = ['caja', 'banco'];
					$tipoMoneda = ['s/.', 'us$'];
					$tipoPago = ['crédito', 'contado'];

					$inputFileName = DATA_DIR . DS . 'file' . DS . 'tmp' . DS . $archivoXls;

					$objPHPExcel = PHPExcel_IOFactory::load($inputFileName);

					// Busca la columna más alta y la fila más alta
					$infoRowsCols = $objPHPExcel->setActiveSheetIndex(0)->getHighestRowAndColumn();

					// Evalúa si es un array
					if (is_array($infoRowsCols)) {
						// Recorre las columnas del excel
						for ($i = 0; $i < strlen($infoRowsCols['column']); $i++) {
							for ($k = $abcOrdIni; $k <= ord($infoRowsCols['column']{
								$i}); $k++) {
								$composeList[$i][] = chr($k);
							}
						}
					}

					if (is_array($composeList)) {

						if (count($composeList) == 1) {
							$abcList = $composeList[0];
						} elseif (count($composeList) == 2) {
							for ($i = $abcOrdIni; $i <= $abcOrdFin; $i++) {
								$abcList[] = chr($i);
							}

							foreach ($composeList[0] as $key => $value) {
								if ((count($composeList[0]) - 1) == $key) {
									foreach ($composeList[1] as $sKey => $sValue) {
										$abcList[] = $value . $sValue;
									}
								} else {
									for ($i = $abcOrdIni; $i <= $abcOrdFin; $i++) {
										$abcList[] = $value . chr($i);
									}
								}
							}
						}
					}

					for ($i = 5; $i <= $infoRowsCols['row']; $i++) {
						$infoList[$i]['nro'] = $i;

						foreach ($listColumnValid as $key => $value) {
							$infoList[$i][$value] = $objPHPExcel->getActiveSheet()->getCell($key . ($i + 1))->getCalculatedValue();
						}
					}

					$contadorDeErrores = 0;
					$contadorDeValidos = 0;

					$newInfoList = [];

					$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
					$tblLocalidad = new Main_Ds_Localidad();
					$tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();

					$listObservaciones = [];

					foreach ($infoList as $lKey => $lVal) {
						$infoObservacion = [];

						// Validación de campos nulos o vacíos
						if ((!is_null($lVal['area']) || $lVal['area'] != '') && (!is_null($lVal['lugar_medio_pago']) || $lVal['lugar_medio_pago'] != '') && (!is_null($lVal['moneda']) || $lVal['moneda'] != '') && (!is_null($lVal['importe']) && $lVal['importe'] != '') && (!is_null($lVal['neto_pagar']) || $lVal['neto_pagar'] != '') && (!is_null($lVal['forma_pago']) && $lVal['forma_pago']) && (!is_null($lVal['tipo_pago']) && $lVal['tipo_pago'] != '')) {
							$rsEmpresaArea = $tblEmpresaArea->getAreaPorNombre($lVal['area']);

							if (!$rsEmpresaArea) {
								$infoObservacion['area'] = 'No se encuentra el área: ' . $lVal['area'];
							} {
								$lVal['id_area'] = $rsEmpresaArea['ema_id'];
							}

							$lugarMedioPago = explode(' ', $lVal['lugar_medio_pago']);

							if (count($lugarMedioPago) > 1) {
								$errorLugarMedioPago = '';

								if (!in_array(strtolower($lugarMedioPago[0]), $listMedioPago)) {
									$errorLugarMedioPago .= 'No esta definido el medio de pago: ' . $lugarMedioPago[0];
								} else {
									$lVal['id_medio_pago'] = array_search(strtolower($lugarMedioPago[0]), $listMedioPago) + 1;
								}

								$rsLocalidad = $tblLocalidad->getLocalidadPorNombre($lugarMedioPago[1]);

								if (!$rsLocalidad) {
									$errorLugarMedioPago .= 'No esta definido el lugar: ' . $lugarMedioPago[1];
								} else {
									$lVal['id_localidad'] = $rsLocalidad['loc_id'];
								}

								if ($errorLugarMedioPago != '') {
									$infoObservacion['lugar_medio_pago'] = $errorLugarMedioPago;
								}
							} else {
								$infoObservacion['lugar_medio_pago'] = 'No este definido correctamente el lugar y medio de pago';
							}

							if (!in_array(strtolower($lVal['moneda']), $tipoMoneda)) {
								$infoObservacion['moneda'] = 'No esta definido correctamente la moneda: ' . $lVal['moneda'];
							} else {
								$lVal['id_moneda'] = array_search(strtolower($lVal['moneda']), $tipoMoneda) + 1;
							}

							if ($lVal['importe'] <= 0) {
								$infoObservacion['importe'] = 'El importe tiene que ser mayor a 0';
							}

							if ($lVal['neto_pagar'] <= 0) {
								$infoObservacion['neto_pagar'] = 'El neto a pagar tiene que ser mayor a 0';
							}

							if (!in_array(strtolower($lVal['tipo_pago']), $tipoPago)) {
								$infoObservacion['tipo_pago'] = 'No esta definido el tipo de pago: ' . $lVal['tipo_pago'];
							}

							if (count($infoObservacion) > 0) {
								$listObservaciones[$lKey + 1] = $infoObservacion;
							} else {
								$newInfoList[] = $lVal;
							}

							$contadorDeValidos++;
						} else {
							$contadorDeErrores++;
						}
					}

					$_SESSION['_prepareListaPago']['lista_datos_validados'] = $newInfoList;

					if (count($listObservaciones) > 0) {
						$status = 3;
					} else {
						if ($contadorDeErrores == 0) {
							$status = 2;
						} else {
							$status = 3;
						}
					}
				} elseif ($tipoPago == 2) // Cuando es servicios
				{
				}

				echo json_encode(['status' => $status, 'nro_errores' => $contadorDeErrores, 'nro_validos' => $contadorDeValidos, 'nro_observaciones' => count($listObservaciones), 'observaciones' => $listObservaciones, 'archivo_tmp' => $archivoXls]);

				exit();
			} else {
				$errorGeneral = 'No esta definido el archivo a validar';
			}
		} else {
			$errorGeneral = 'No esta definido los datos para validación';
		}

		echo json_encode(['status' => $status, 'error' => $errorGeneral, 'source' => $_SESSION['_prepareListaPago']]);
	}

	public function guardarImportacionPagos()
	{
		header('Content-Type: application/json');

		if ($_POST['IP_iptIdProgramacion'] == '') {
			$error['IP_iptIdProgramacion'] = 'No esta definido el tipo de listado';
		}

		if ($_POST['IP_iptTipoListadoPago'] == '') {
			$error['IP_iptTipoListadoPago'] = 'No esta definido el tipo de listado';
		}

		if ($_POST['IP_iptNombreXlsTmp'] == '') {
			$error['IP_iptNombreXlsTmp'] = 'El archivo de importación no esta definido';
		} else {
			$archivoXls = $_SESSION['_prepareListaPago']['archivo_xls']['file_tmp'];

			$listaDatosValidos = $_SESSION['_prepareListaPago']['lista_datos_validados'];

			if (!file_exists(DATA_DIR . DS . 'file' . DS . 'tmp' . DS . $archivoXls)) {
				$error['IP_iptDocumentoXls'] = 'No esta definido el archivo de importación.';
			}

			if (count($listaDatosValidos) <= 0) {
				$error['IP_iptDocumentoXls'] .= ' No esta definido la validación de los datos.';
			}
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$tipoPago = $_SESSION['_prepareListaPago']['tipo_pago'];

		if (count($listaDatosValidos) > 0) {
			$status = 2;

			$tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
			$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();
			$tblPrpProgramacionDetallePedido = new Programacion_Ds_PrpProgramacionDetallePedido();
			$tblPedido = new Pedidos_Ds_Pedido();
			$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
			$tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

			$rsPrpProgramacion = $tblPrpProgramacion->getRow(['prg_id' => $_POST['IP_iptIdProgramacion']]);

			$fechaRegistro = new DateTime();

			if ($tipoPago == 1) {
				foreach ($listaDatosValidos as $item) {
					$dataProgramacionDetalle = [
						'pgd_prg_id' => $_POST['IP_iptIdProgramacion'],
						//'pgd_dcu_id' => '', //id_documento
						'pgd_prd_id' => $rsPrpProgramacion['prg_prd_id'], //id_periodo
						'pgd_pdi_id' => $rsPrpProgramacion['prg_pdi_id'], //id_periodo_semana_iso
						'pgd_semana' => $rsPrpProgramacion['prg_semana'], //
						'pgd_emp_id' => $rsPrpProgramacion['prg_emp_id'],
						'pgd_ema_id' => $item['id_area'],
						'pgd_loc_id' => $item['id_localidad'],
						//'pgd_rte_id' => '',
						//'pgd_rte_tdc_id' => '',
						//'pgd_rte_numero' => '',
						//'pgd_rte_nombre' => '',
						//'pgd_rte_direccion' => '',
						//'pgd_rte_estado' => '',
						//'pgd_rte_condicion' => '',
						'pgd_ptp_id' => 1,
						'pgd_pfp_id' => $item['id_medio_pago'],
						'pgd_tim_id' => $item['id_moneda'],
						//'pgd_es_adelanto' => '',
						//'pgd_forma_adelanto' => '',
						//'pgd_porcentaje' => '',
						'pgd_monto_pago' => $item['importe'],
						'pgd_condicion_pago' => $item['forma_pago'],
						//'pgd_anotacion' => '',
						//'pgd_estado' => '',
						//'pgd_eliminado' => '',
						'pgd_fecha_registro' => $fechaRegistro->format('Y-m-d'),
						'pgd_hora_registro' => $fechaRegistro->format('H:i:s'),
						'pgd_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id'],
						'pgd_prs_id_creador' => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
						//'pgd_pgd_id_padre' => ''
					];

					$idPrpProgramacionDetalle = $tblPrpProgramacionDetalle->insert($dataProgramacionDetalle);

					if ($idPrpProgramacionDetalle !== FALSE) {
						if ($item['pedido'] != '' && $item['descripcion'] != '') {
							$dataProgramacionDetallePedido = [
								'pgp_pgd_id' => $idPrpProgramacionDetalle,
								'pgp_art_codigo' => trim($item['codigo']),
								'pgp_art_nombre' => trim($item['descripcion']),
								'pgp_descripcion' => trim($item['especificaciones']),
								'pgp_cantidad_solicitado' => $item['cantidad_solicitado'],
								'pgp_cantidad_aprobado' => $item['cantidad_autorizado']
							];

							$rsPedido = $tblPedido->getRow(['ped_codigo' => trim($item['pedido']), 'ped_emp_id_origen' => $rsPrpProgramacion['prg_emp_id']]);

							if ($rsPedido !== FALSE) {
								$dataProgramacionDetallePedido['pgp_ped_id'] = $rsPedido['ped_id'];
								$dataProgramacionDetallePedido['pgp_ped_codigo'] = $rsPedido['ped_codigo'];

								$rsArticuloEmpresa = $tblArticuloEmpresa->getProductosStock(trim($item['codigo']), $rsPrpProgramacion['prg_emp_id']);

								if ($rsArticuloEmpresa[0] !== NULL) {
									$rsPedidoDetalle = $tblPedidoDetalle->getRow(['pdd_ped_id' => $rsPedido['ped_id'], 'pdd_art_id' => $rsArticuloEmpresa['id']]);

									if ($rsPedidoDetalle !== FALSE) {
										$dataProgramacionDetallePedido['pgp_pdd_id'] = $rsPedidoDetalle['pdd_id'];
										$dataProgramacionDetallePedido['pgp_pdd_art_id'] = $rsPedidoDetalle['pdd_art_id'];
									}
								}
							}

							$tblPrpProgramacionDetallePedido->insert($dataProgramacionDetallePedido);
						}
					}
				}
			}
		} else {
			$status = 1;
			$error['general'] = 'No esta definido la lista de datos validados';
		}

		echo json_encode(['status' => $status, 'error' => $error]);
		exit();
	}

	public function jsonBancos()
	{
		header('Content-Type: application/json');

		$jsonBanco[] = ['id' => '0', 'name' => 'No asignado'];
		$jsonBanco[] = ['id' => '2', 'name' => 'BCP'];
		$jsonBanco[] = ['id' => '5', 'name' => 'BBVA'];
		$jsonBanco[] = ['id' => '7', 'name' => 'Interbank'];
		$jsonBanco[] = ['id' => '9', 'name' => 'Scotiabank'];

		echo json_encode($jsonBanco);
	}

	public function jsonEstados()
	{
		header('Content-Type: application/json');

		$jsonEstado[] = ['id' => '0', 'name' => 'Pendiente'];
		$jsonEstado[] = ['id' => '1', 'name' => 'En proceso'];
		$jsonEstado[] = ['id' => '2', 'name' => 'Pagado'];

		echo json_encode($jsonEstado);
	}

	public function jsonTiposDocumento()
	{
		header('Content-Type: application/json');

		$jsonEstado[] = ['id' => '2', 'name' => 'Factura'];
		$jsonEstado[] = ['id' => '4', 'name' => 'Boleta'];
		$jsonEstado[] = ['id' => '8', 'name' => 'Nota de crédito'];

		echo json_encode($jsonEstado);
	}

	/*
	public function validarArchivoPagos()
	{
		header('Content-Type: application/json');

		$status = 1; 

		if(is_array($_SESSION['_prepareListaPago']['archivo_xls']))
		{
			$archivoXls = $_SESSION['_prepareListaPago']['archivo_xls']['file_tmp'];

			$tipoPago = $_SESSION['_prepareListaPago']['tipo_pago'];

			if(file_exists(DATA_DIR.DS.'file'.DS.'tmp'.DS.$archivoXls))
			{
				$abcOrdIni = 65;
				$abcOrdFin = 90;

				if($tipoPago == 1) // Cuando es productos
				{
					$composeList = [];
					$abcList = [];
					$infoList = [];

					// Columnas válidas del excel
					$listColumnValid = ['A' 	=> 'area',
															'B' 	=> 'pedido',
															'C' 	=> 'codigo',
															'D' 	=> 'descripcion',
															'E' 	=> 'especificaciones',
															'G' 	=> 'cantidad_solicitado',
															'R' 	=> 'cantidad_autorizado',
															'T' 	=> 'proveedor',
															'AI' 	=> 'lugar_medio_pago',
															'AJ' 	=> 'moneda',
															'AK' 	=> 'importe',
															'AP' 	=> 'neto_pagar',
															'AQ' 	=> 'forma_pago',
															'AR' 	=> 'tipo_pago'];

					$listMedioPago = ['caja', 'banco'];
					$tipoMoneda = ['s/.', 'us$'];
					$tipoPago = ['crédito', 'contado'];

					$inputFileName = DATA_DIR.DS.'file'.DS.'tmp'.DS.$archivoXls;

					$objPHPExcel = PHPExcel_IOFactory::load($inputFileName);

					// Busca la columna más alta y la fila más alta
					$infoRowsCols = $objPHPExcel->setActiveSheetIndex(0)->getHighestRowAndColumn();

					// Evalúa si es un array
					if(is_array($infoRowsCols))
					{
						// Recorre las columnas del excel
						for($i = 0; $i < strlen($infoRowsCols['column']); $i++)
						{
							for($k = $abcOrdIni; $k <= ord($infoRowsCols['column']{$i}); $k++)
							{
								$composeList[$i][] = chr($k);								
							}
						}
					}

					if(is_array($composeList))
					{

						if(count($composeList) == 1)
						{
							$abcList = $composeList[0];	
						}
						elseif(count($composeList) == 2)
						{
							for($i = $abcOrdIni; $i<= $abcOrdFin; $i++)
							{
								$abcList[] = chr($i);
							}

							foreach($composeList[0] as $key => $value)
							{
								if((count($composeList[0]) - 1) == $key)
								{
									foreach ($composeList[1] as $sKey => $sValue)
									{
										$abcList[] = $value . $sValue;
									}
								}
								else
								{
									for($i = $abcOrdIni; $i<= $abcOrdFin; $i++)
									{
										$abcList[] = $value . chr($i);
									}
								}					
							}
						}
					}

					for($i = 5; $i <= $infoRowsCols['row']; $i++)
					{
						$infoList[$i]['nro'] = $i;

						foreach ($listColumnValid as $key => $value)
						{
							$infoList[$i][$value] = $objPHPExcel->getActiveSheet()->getCell($key.($i + 1))->getCalculatedValue();
						}
					}

					$contadorDeErrores = 0;
					$contadorDeValidos = 0;

					$newInfoList = [];

					$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
					$tblLocalidad = new Main_Ds_Localidad();
					$tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();

					$listObservaciones = [];

					foreach($infoList as $lKey => $lVal)
					{
						$infoObservacion = [];

						// Validación de campos nulos o vacíos
						if( (!is_null($lVal['area']) || $lVal['area'] != '') && (!is_null($lVal['lugar_medio_pago']) || $lVal['lugar_medio_pago'] != '') && (!is_null($lVal['moneda']) || $lVal['moneda'] != '') && (!is_null($lVal['importe']) && $lVal['importe'] != '') && (!is_null($lVal['neto_pagar']) || $lVal['neto_pagar'] != '') && (!is_null($lVal['forma_pago']) && $lVal['forma_pago']) && (!is_null($lVal['tipo_pago']) && $lVal['tipo_pago'] != '') )
						{
							$rsEmpresaArea = $tblEmpresaArea->getAreaPorNombre($lVal['area']);

							if(!$rsEmpresaArea)
							{
								$infoObservacion['area'] = 'No se encuentra el área: ' . $lVal['area'];
							}
							{
								$lVal['id_area'] = $rsEmpresaArea['ema_id'];
							}

							$lugarMedioPago = explode(' ', $lVal['lugar_medio_pago']);

							if(count($lugarMedioPago) > 1)
							{
								$errorLugarMedioPago = '';

								if(!in_array(strtolower($lugarMedioPago[0]), $listMedioPago))
								{
									$errorLugarMedioPago.= 'No esta definido el medio de pago: ' . $lugarMedioPago[0];
								}
								else
								{
									$lVal['id_medio_pago'] = array_search(strtolower($lugarMedioPago[0]), $listMedioPago) + 1;
								}

								$rsLocalidad = $tblLocalidad->getLocalidadPorNombre($lugarMedioPago[1]);

								if(!$rsLocalidad)
								{
									$errorLugarMedioPago.= 'No esta definido el lugar: ' . $lugarMedioPago[1];
								}
								else
								{
									$lVal['id_localidad'] = $rsLocalidad['loc_id'];
								}

								if($errorLugarMedioPago != '')
								{
									$infoObservacion['lugar_medio_pago'] = $errorLugarMedioPago;
								}
							}
							else
							{
								$infoObservacion['lugar_medio_pago'] = 'No este definido correctamente el lugar y medio de pago';
							}

							if(!in_array(strtolower($lVal['moneda']), $tipoMoneda))
							{
								$infoObservacion['moneda'] = 'No esta definido correctamente la moneda: ' . $lVal['moneda'];
							}
							else
							{
								$lVal['id_moneda'] = array_search(strtolower($lVal['moneda']), $tipoMoneda) + 1;
							}

							if($lVal['importe'] <= 0)
							{
								$infoObservacion['importe'] = 'El importe tiene que ser mayor a 0';
							}

							if($lVal['neto_pagar'] <= 0)
							{
								$infoObservacion['neto_pagar'] = 'El neto a pagar tiene que ser mayor a 0';
							}

							if(!in_array(strtolower($lVal['tipo_pago']), $tipoPago))
							{
								$infoObservacion['tipo_pago'] = 'No esta definido el tipo de pago: ' . $lVal['tipo_pago'];
							}

							if(count($infoObservacion) > 0)
							{
								$listObservaciones[$lKey + 1] = $infoObservacion;
							}
							else
							{
								$newInfoList[] = $lVal;							
							}

							$contadorDeValidos++;
						}
						else
						{
							$contadorDeErrores++;
						}
					}

					$_SESSION['_prepareListaPago']['lista_datos_validados'] = $newInfoList;

					if(count($listObservaciones) > 0)
					{
						$status = 3;
					}
					else
					{
						if($contadorDeErrores == 0)
						{
							$status = 2;
						}
						else
						{						
							$status = 3;
						}
					}
				}
				elseif($tipoPago == 2) // Cuando es servicios
				{

				}

				echo json_encode(['status' => $status, 'nro_errores' => $contadorDeErrores, 'nro_validos' => $contadorDeValidos, 'nro_observaciones' => count($listObservaciones), 'observaciones' => $listObservaciones, 'archivo_tmp' => $archivoXls]);

				exit();
			}
			else
			{
				$errorGeneral = 'No esta definido el archivo a validar';
			}
		}
		else
		{
			$errorGeneral = 'No esta definido los datos para validación';
		}

		echo json_encode(['status' => $status, 'error' => $errorGeneral, 'source' => $_SESSION['_prepareListaPago']]);
	}
	*/
}
