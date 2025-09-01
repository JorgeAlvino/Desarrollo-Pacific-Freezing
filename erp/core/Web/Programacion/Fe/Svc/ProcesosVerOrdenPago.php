<?php
	
class Programacion_Fe_Svc_ProcesosVerOrdenPago
{
	public function contenidoVerConstanciaPago()
	{
		echo Programacion_Fe_Wgt_ContenidoVerConstanciaPago::render();
	}

	public function contenidoVouchers()
	{
		echo Programacion_Fe_Wgt_ContenidoVouchers::render();
	}

	public function contenidoAgregarVoucher()
	{
		echo Programacion_Fe_Wgt_ContenidoAgregarVoucher::render();
	}

	public function contenidoEditarVoucher()
	{
		echo Programacion_Fe_Wgt_ContenidoEditarVoucher::render();
	}

	public function contenidoListadoVouchersCargados()
	{
		echo Programacion_Fe_Wgt_ContenidoListadoVouchersCargados::render();
	}

	public function contenidoVerVoucher()
	{
		echo Programacion_Fe_Wgt_ContenidoVerVoucher::render();
	}

	public function listadoOrdenPagoDetalle()
	{
		$idOrdenPago = bmgPrm(4);

		$callback = $_GET['callback'];

		if($_POST['params'] != '')
		{
			$_SESSION['mod_programacion']['listado_orden_pago_detalle']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle;

		$rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getOrdenPagoDetalle($idOrdenPago, $params);
		//print_r($rsPrpOrdenPagoDetalle); exit();

		$listadoPrpOrdenPagoDetalle = array();

		if(count($rsPrpOrdenPagoDetalle['rs']) > 0)
		{
			foreach ($rsPrpOrdenPagoDetalle['rs'] as $item)
			{
				if($item['dcc_id'] != '') // ES UNA CUOTA
				{
					$semanaPago = $item['pdi_numero_cuota'];
					$numeroCuota = $item['dcc_numero'];
					$banco = $item['efi_abreviacion_cuota'];
					$tipoCuenta = $item['tcu_abreviatura_cuota'];
				}
				else
				{
					$semanaPago = $item['pdi_numero'];
					$numeroCuota = '- - -';
					$banco = $item['efi_abreviacion'];
					$tipoCuenta = $item['tcu_abreviatura'];
				}

				$tool = '<a id="tool'.$item['ppd_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$item['ppd_id'].'">';

				if ($item['oda_id'] == '')
				{
					$tool.= '<li class="mdl-menu__item"><a class="VO_linkAgregarVoucher" data-idordenpagoitem="'.$item['ppd_id'].'" href="#"><i class="material-icons">add_box</i> <span>Agregar voucher</span></a></li>';
					$tplVoucher = '- - -';
				}
				else
				{
					$tool.= '<li class="mdl-menu__item"><a class="VO_linkEditarVoucher" data-idvoucher="'.$item['oda_id'].'" href="#"><i class="material-icons">edit</i> <span>Editar voucher</span></a></li>';
					$tplVoucher = '<a class="mdl-button mdl-js-button mdl-button--icon VO_linkVerVoucher" data-idvoucher="'.$item['oda_id'].'" href="#"><i class="material-icons">remove_red_eye</i></a>';
					$tplVoucher.= '<a class="mdl-button mdl-js-button mdl-button--icon VO_linkDescargarVoucher" data-idvoucher="'.$item['oda_id'].'" href="#"><i class="material-icons">get_app</i></a>';
				}

				$tool.= '</ul>';

				if($item['oda_observacion'] != '')
				{
					$tplVoucherObservacion = '<div id="'.$item['oda_observacion'].'" class="icon material-icons">mail</div>
												<div class="mdl-tooltip mdl-tooltip--top mdl-tooltip--large" for="'.$item['oda_observacion'].'">'.$item['oda_observacion'].'</div>';
				}
				else
				{
					$tplVoucherObservacion = '- - -';
				}

				if($item['oda_codigo'] != '')
				{
					$codigoVoucher = $item['oda_codigo'];
				}
				else
				{
					$codigoVoucher = '- - -';
				}

				$listadoPrpOrdenPagoDetalle[] =	[	'id_ordenitem'			=> $item['ppd_id'],
													'tool' 					=> $tool,
													'tipo_documento' 		=> $item['tdo_nombre'],
													'fondo_codigo' 			=> $item['fon_codigo'],
													'f_vencimiento' 		=> $item['dcu_fecha_vencimiento'],
													'nombre_proveedor'		=> ucwords(mb_strtolower($item['dcu_rte_nombre'])),
													'codigo_proveedor' 		=> $item['dcu_rte_numero'],
													'serie_documento' 		=> $item['dcu_serie'],
													'numero_documento' 		=> $item['dcu_numero'],
													'numero_cuota' 			=> $numeroCuota,
													'tipo_pago'				=> $item['ptp_nombre'],
													'forma_pago'			=> $item['pfp_nombre'],
													'tipo_moneda'			=> $item['tim_codigo'],
													'importe' 				=> $item['tim_simbolo'].' '.$item['pgd_monto_pago'],
													'banco' 				=> $banco,
													'tipo_cuenta'			=> $tipoCuenta,
													'semana'				=> $semanaPago,
													'area' 					=> ucwords(mb_strtolower($item['ema_area'])),
													'localidad' 			=> ucwords(mb_strtolower($item['loc_nombre'])),
													'es_adelanto' 			=> 'No',
													'codigo_voucher'		=> $codigoVoucher,
													'tpl_observacion'		=> $tplVoucherObservacion,
													'tpl_voucher'			=> $tplVoucher,
													'f_registro' 			=> $item['pgd_fecha_registro'],
													'h_registro' 			=> $item['pgd_hora_registro']
												];
			}
		}

		$response = ['data' => $listadoPrpOrdenPagoDetalle, 'count' => $rsPrpOrdenPagoDetalle['total']];
		echo $callback . '(' . json_encode($response) . ')';
	}

	public function cargarVoucher()
	{
		unset($_SESSION['_prepareAgregarVouchers']);
		header('Content-Type: application/json');

		$archivo = new Upload($_FILES['VO_iptArchivo']);
		$ramdomString = strtolower(bmgRandomString('6'));

		$file = [];

		if($archivo->uploaded)
		{
			$archivo->file_new_name_body = $ramdomString;
			$archivo->file_new_name_ext = $archivo->file_src_name_ext;
			$archivo->process(DIR_PAGOS_ORDENES_PAGO_VOUCHERS_TMP);

			if($archivo->processed)
			{
				$file =	[	'nombre'	=> $archivo->file_src_name_body,
							'extension' => $archivo->file_src_name_ext,
							'file'		=> $ramdomString.'.'.$archivo->file_src_name_ext
						];

				$archivo->Clean();

				$_SESSION['_prepareAgregarVouchers']['archivos'][] = $file;
			}			  
		}
		echo json_encode($file);
	}

	public function borrarVoucher()
	{
		if($_POST['archivo'] != '')
		{
			if($_SESSION['_prepareAgregarVouchers']['archivos'] != '')
			{
				foreach($_SESSION['_prepareAgregarVouchers']['archivos'] as $key => $item)
				{
					if($_POST['archivo'] == $_SESSION['_prepareAgregarVouchers']['archivos'][$key]['file'])
					{
						unlink(DIR_PAGOS_ORDENES_PAGO_VOUCHERS_TMP.DS.$_SESSION['_prepareAgregarVouchers']['archivos'][$key]['file']);
						unset($_SESSION['_prepareAgregarVouchers']['archivos'][$key]);
					}
				}
			}
		}
	}

	public function agregarVoucher()
	{
		header('Content-Type: application/json');

		$idOrdenPagoItem = $_POST['VO_iptIdOrdenPagoItem'];
		$codigo = $_POST['VO_iptCodigoVoucher'];
		$observacion = $_POST['VO_iptObservacion'];

		if($idOrdenPagoItem == '')
		{
			$error['VO_iptIdOrdenPagoItem'] = 'Item no definido.';
		}

		if($codigo == '')
		{
			$error['VO_iptCodigoVoucher'] = 'Ingrese un codigo.';
		}

		if(count($_SESSION['_prepareAgregarVouchers']['archivos']) == 0)
		{
			$error['error_falta_archivo'] = 'Falta ingresar el archivo del voucher.';
		}

		if(count($error) > 0)
		{
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
		$tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();
		$tblPrpOrdenPagoDetalleArchivo = new Programacion_Ds_PrpOrdenPagoDetalleArchivo();

		$rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getRow(['ppd_id' => $idOrdenPagoItem, 'ppd_eliminado' => 0]);
		$rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $rsPrpOrdenPagoDetalle['ppd_pop_id']]);

		foreach($_SESSION['_prepareAgregarVouchers']['archivos'] as $archivo)
		{
			$dataOrdenPagoDetalleArchivo = [	'oda_ppd_id' 			=> $idOrdenPagoItem,
												'oda_codigo'			=> $codigo,
												'oda_observacion'		=> $observacion,
												'oda_tipo_archivo'		=> 1, // Archivos del tipo voucher
												'oda_nombre_archivo'	=> $archivo['nombre'].'.'.$archivo['extension'],
												'oda_extension' 		=> $archivo['extension'],
												'oda_dir_archivo' 		=> constant('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_'.$rsPrpOrdenPago['pop_emp_id']).DS.$archivo['nombre'].'.'.$archivo['extension']
											];

			$idOrdenPagoDetalleArchivo = $tblPrpOrdenPagoDetalleArchivo->insert($dataOrdenPagoDetalleArchivo);

			if($idOrdenPagoDetalleArchivo !== FALSE)
			{
				@rename(DIR_PAGOS_ORDENES_PAGO_VOUCHERS_TMP.DS.$archivo['file'], constant('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_'.$rsPrpOrdenPago['pop_emp_id']).DS.$archivo['nombre'].'.'.$archivo['extension']);
			}
		}

		echo json_encode(['status' => 2]);
	}

	public function editarVoucher()
	{
		header('Content-Type: application/json');

		$idVoucher = $_POST['VO_iptIdVoucher'];
		$codigo = $_POST['VO_iptEditCodigoVoucher'];
		$observacion = $_POST['VO_iptEditObservacion'];

		if($idVoucher == '')
		{
			$error['VO_iptIdVoucher'] = 'Voucher no definido.';
		}

		if($codigo == '')
		{
			$error['VO_iptEditCodigoVoucher'] = 'Ingrese un codigo.';
		}

		if(count($error) > 0)
		{
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
		$tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();
		$tblPrpOrdenPagoDetalleArchivo = new Programacion_Ds_PrpOrdenPagoDetalleArchivo();

		$rsPrpOrdenPagoDetalleArchivo = $tblPrpOrdenPagoDetalleArchivo->getRow(['oda_id' => $idVoucher, 'oda_tipo_archivo' => 1, 'oda_eliminado' => 0]);
		$rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getRow(['ppd_id' => $rsPrpOrdenPagoDetalleArchivo['oda_ppd_id'], 'ppd_eliminado' => 0]);
		$rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $rsPrpOrdenPagoDetalle['ppd_pop_id']]);

		$dataEditOrdenPagoDetalleArchivo = [	'oda_codigo'			=> $codigo,
												'oda_observacion'		=> $observacion
											];

		if(count($_SESSION['_prepareAgregarVouchers']['archivos']) > 0)
		{
			foreach($_SESSION['_prepareAgregarVouchers']['archivos'] as $archivo)
			{
				unlink(constant('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_'.$rsPrpOrdenPago['pop_emp_id']).DS.$rsPrpOrdenPagoDetalleArchivo['oda_nombre_archivo']);

				$dataEditOrdenPagoDetalleArchivo = [	'oda_nombre_archivo'	=> $archivo['nombre'].'.'.$archivo['extension'],
														'oda_extension' 		=> $archivo['extension'],
														'oda_dir_archivo' 		=> constant('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_'.$rsPrpOrdenPago['pop_emp_id']).DS.$archivo['nombre'].'.'.$archivo['extension']
													];

				@rename(DIR_PAGOS_ORDENES_PAGO_VOUCHERS_TMP.DS.$archivo['file'], constant('DIR_PAGOS_ORDENES_PAGO_VOUCHERS_'.$rsPrpOrdenPago['pop_emp_id']).DS.$archivo['nombre'].'.'.$archivo['extension']);
			}
		}

		$tblPrpOrdenPagoDetalleArchivo->update($dataEditOrdenPagoDetalleArchivo, ['conditions' => 'oda_id = ?', 'bind' => [$idVoucher]]);

		echo json_encode(['status' => 2]);
	}

	public function getVoucher()
	{
		$tblPrpOrdenPagoDetalleArchivo = new Programacion_Ds_PrpOrdenPagoDetalleArchivo();

		if($_POST['idVoucher'] != '')
		{
			$idVoucher = $_POST['idVoucher'];
			$rsPrpOrdenPagoDetalleArchivo = $tblPrpOrdenPagoDetalleArchivo->getRow(['oda_id' => $idVoucher, 'oda_tipo_archivo' => 1, 'oda_eliminado' => 0]);

			if($rsPrpOrdenPagoDetalleArchivo !== FALSE)
			{
				if(file_exists($rsPrpOrdenPagoDetalleArchivo['oda_dir_archivo']))
				{
					header('Content-Description: File Transfer');
					header('Content-Type: application/octet-stream');
					header('Content-Disposition: attachment; filename="'.$rsPrpOrdenPagoDetalleArchivo['oda_nombre_archivo'].'"');
					header('Content-Transfer-Encoding: binary');
					header('Cache-Control: must-revalidate');
					header('Content-Length: '.filesize($rsPrpOrdenPagoDetalleArchivo['oda_dir_archivo']));
	
					try
					{
						$page = file_get_contents($rsPrpOrdenPagoDetalleArchivo['oda_dir_archivo']);
						echo $page;
						header('Set-Cookie: fileDownload=true; path=/');
					}
					catch(Exception $e)
					{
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
		else
		{
			print_r("Error general"); exit();
		}
	}
}