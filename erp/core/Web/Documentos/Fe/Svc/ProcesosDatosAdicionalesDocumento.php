<?php

class Documentos_Fe_Svc_ProcesosDatosAdicionalesDocumento
{
	public function  contenidoBuscarCuentaBancaria()
	{
		echo (new Documentos_Fe_Wgt_ContenidoBuscarCuentaBancaria())->render();
	}

	public function  contenidoBuscarOtrasCuentasBancarias()
	{
		echo (new Documentos_Fe_Wgt_ContenidoBuscarOtrasCuentasBancarias())->render();
	}

	public function  contenidoAgregarCuentaBancaria()
	{
		echo (new Documentos_Fe_Wgt_ContenidoAgregarCuentaBancaria())->render();
	}

	public function  contenidoEditarCuentaBancaria()
	{
		echo (new Documentos_Fe_Wgt_ContenidoEditarCuentaBancaria())->render();
	}

	public function contenidoEditarBancoAsignado()
	{
		echo (new Documentos_Fe_Wgt_ContenidoEditarBancoAsignado())->render();
	}
	
	public function listadoCuentas(){
		
		header('Content-Type: application/json');
		
		$tblCuenta = new Documentos_Ds_DcnCuenta();

		$rsCuentas = $tblCuenta->Listado($_GET,[]);
		
		//$rsCuentas = $tblCuenta->getAll(['cnt_emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']]);
		
		echo json_encode($rsCuentas['rs']);
		
	}

	public function listadoClasesDocumento()
	{
		header('Content-Type: application/json');

		$tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();
		$rsClasesDocumento = $tblDcnClaseDocumento->getAll(['cdo_estado' => 1]);

		echo json_encode($rsClasesDocumento);
	}
	
	public function asignarTypeDocumento(){
		header('Content-Type: application/json');
	
		
		if($_POST['type'] == 0){
			$error['D_Type'] = 'Seleccione el tipo Documento';
		}
		
		if($_POST['cuenta'] == ''){
			$error['D_iptCuenta'] = 'Seleccione la cuenta';
		}
		
		if(count($error) > 0){
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}
		
		$tblDocumento = new Documentos_Ds_DcnDocumento();
		$idDocumento = $_POST['idDocumento'];
		$type = $_POST['type'];
		$data = ["dcu_type"=>$type, "dcu_cnt_id" => $_POST['cuenta']];
		$update=$tblDocumento->update($data, ['conditions' => 'dcu_id = ?', 'bind' => [$idDocumento]]);
		$response = ['status' => 2, 'update'=>$update];
		echo json_encode($response);
		exit();
	}
	
	public function agregarCuenta()
	{
		header('Content-Type: application/json');

		if ($_POST['DA_iptIdDocumento'] == '') {
			$error['DA_iptIdDocumento'] = 'Documento no definido';
		}

		if ($_POST['DA_iptRucRemitente'] == '') {
			$error['DA_iptRucRemitente'] = 'RUC no definido';
		}

		if ($_POST['DA_iptEntidadFinanciera'] == '0') {
			$error['DA_iptEntidadFinanciera'] = 'Seleccione una entidad';
		}

		if ($_POST['DA_iptTipoCuenta'] == '0') {
			$error['DA_iptTipoCuenta'] = 'Seleccione un tipo';
		} else {
			if ($_POST['DA_iptTipoCuenta'] != '4') // Si es distinto de cuenta recaudadora
			{
				if ($_POST['DA_iptNroCuenta'] == '') {
					$error['DA_iptNroCuenta'] = 'Ingrese el numero de cuenta';
				}
			}
		}

		if ($_POST['DA_iptTipoMonenda'] == '0') {
			$error['DA_iptTipoMonenda'] = 'Seleccione una tipo';
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$tblRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();

		$datosRemitenteCuenta = [
			'drc_ws_ruc'						=> $_POST['DA_iptRucRemitente'],
			'drc_efi_id'						=> $_POST['DA_iptEntidadFinanciera'],
			'drc_tcu_id'						=> $_POST['DA_iptTipoCuenta'],
			'drc_tim_id'						=> $_POST['DA_iptTipoMonenda'],
			'drc_numero_cuenta' 				=> $_POST['DA_iptNroCuenta'],
			'drc_codigo_cuenta_interbancaria'	=> $_POST['DA_iptCodCtaInterbancaria'],
			'drc_observacion' 					=> $_POST['DA_iptObservacion'],
			'drc_por_defecto' 					=> $_POST['DA_iptCuentaPorDefecto']
		];

		$idRemitenteCuenta = $tblRemitenteCuenta->insert($datosRemitenteCuenta);

		if ($idRemitenteCuenta !== FALSE && $_POST['DA_iptCuentaPorDefecto'] != '') {
			$tblDcnDocumentoDcrRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();

			$datosDcnDocumentoDcnRemitenteCuenta =	[
				'dre_dcu_id' 	=> $_POST['DA_iptIdDocumento'],
				'dre_drc_id' 	=> $idRemitenteCuenta,
				'dre_tipo' 		=> 1
			];

			$tblDcnDocumentoDcrRemitenteCuenta->insert($datosDcnDocumentoDcnRemitenteCuenta);
		}

		echo json_encode(['status' => 2]);
		exit();
	}

	public function editarCuentaBancaria()
	{
		header('Content-Type: application/json');

		if ($_POST['DA_iptIdRemitenteCuentaEdit'] == '') {
			$error['DA_iptIdRemitenteCuentaEdit'] = 'Cuenta no definida';
		}

		if ($_POST['DA_iptNroCuentaEdit'] == '') {
			$error['DA_iptNroCuentaEdit'] = 'Ingrese un numero de cuenta';
		}

		if (count($error) > 0) {
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$tblRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();

		$datosEditCuentaRemitente = [
			'drc_numero_cuenta' => $_POST['DA_iptNroCuentaEdit'],
			'drc_codigo_cuenta_interbancaria' => $_POST['DA_iptCodCtaInterbancariaEdit'],
			'drc_observacion' => $_POST['DA_iptObservacionEdit'],
			'drc_por_defecto' => $_POST['DA_iptCuentaPorDefectoEdit']
		];

		$tblRemitenteCuenta->update($datosEditCuentaRemitente, ['conditions' => 'drc_id = ?', 'bind' => [$_POST['DA_iptIdRemitenteCuentaEdit']]]);

		$response = ['status' => 2];
		echo json_encode($response);
		exit();
	}

	public function asignarCuentaDocumento()
	{
		header('Content-Type: application/json');
		//print_r($_POST); exit();

		if ($_POST['idCuota'] != '') // PAGO EN CUOTAS
		{
			if ($_POST['idDocumento'] != '' && $_POST['idCuenta'] != '' && $_POST['tipoCuenta'] != '') {
				$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
				$tblDcnDocumentoDcrRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();

				$rsDcnDocumentoDcnRemitenteCuenta = $tblDcnDocumentoDcrRemitenteCuenta->getRow(['dre_dcu_id' => $_POST['idDocumento'], 'dre_drc_id' => $_POST['idCuenta']]);

				if ($rsDcnDocumentoDcnRemitenteCuenta === FALSE) {
					$datosDcnDocumentoDcnRemitenteCuenta =	[
						'dre_dcu_id' => $_POST['idDocumento'],
						'dre_dcc_id' => $_POST['idCuota'],
						'dre_drc_id' => $_POST['idCuenta'],
						'dre_tipo' => $_POST['tipoCuenta']
					];

					$tblDcnDocumentoDcrRemitenteCuenta->insert($datosDcnDocumentoDcnRemitenteCuenta);

					echo json_encode(['status' => 2]);
					exit();
				} else {
					echo json_encode(['status' => 1, 'error' => 'Ya esta asignado la cuenta al documento']);
					exit();
				}
			}

			echo json_encode(['status' => 1, 'error' => 'No estan definido los datos']);
			exit();
		} else {
			if ($_POST['idDocumento'] != '' && $_POST['idCuenta'] != '' && $_POST['tipoCuenta'] != '') {
				$tblDcnDocumentoDcrRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();

				$rsDcnDocumentoDcnRemitenteCuenta = $tblDcnDocumentoDcrRemitenteCuenta->getRow(['dre_dcu_id' => $_POST['idDocumento'], 'dre_drc_id' => $_POST['idCuenta']]);

				if ($rsDcnDocumentoDcnRemitenteCuenta === FALSE) {
					$datosDcnDocumentoDcnRemitenteCuenta =	[
						'dre_dcu_id' => $_POST['idDocumento'],
						'dre_drc_id' => $_POST['idCuenta'],
						'dre_tipo' => $_POST['tipoCuenta']
					];

					$tblDcnDocumentoDcrRemitenteCuenta->insert($datosDcnDocumentoDcnRemitenteCuenta);

					echo json_encode(['status' => 2]);
					exit();
				} else {
					echo json_encode(['status' => 1, 'error' => 'Ya esta asignado la cuenta al documento']);
					exit();
				}
			}

			echo json_encode(['status' => 1, 'error' => 'No estan definido los datos']);
			exit();
		}
	}

	public function quitarCuentaBancaria()
	{
		header('Content-Type: application/json');

		if ($_POST['idDocumentoCuenta'] != '') {
			$tblDcnDocumentoDcrRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();

			$tblDcnDocumentoDcrRemitenteCuenta->delete('dre_id = ' . $_POST['idDocumentoCuenta']);
		}

		echo json_encode(['status' => 2]);
		exit();
	}

	public function eliminarCuentaBancaria()
	{
		header('Content-Type: application/json');

		if ($_POST['idDocumentoCuenta'] != '') {
			$tblDcnDocumentoDcrRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();
			$tblDcnRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();

			$rsDcnDocumentoDcrRemitenteCuenta = $tblDcnDocumentoDcrRemitenteCuenta->getRow(['dre_id' => $_POST['idDocumentoCuenta']]);
			$rsDcnRemitenteCuenta = $tblDcnRemitenteCuenta->getRow(['drc_id' => $rsDcnDocumentoDcrRemitenteCuenta['dre_drc_id']]);

			$tblDcnDocumentoDcrRemitenteCuenta->delete('dre_id = ' . $_POST['idDocumentoCuenta']);
			$tblDcnRemitenteCuenta->update(['drc_eliminado' => 1], ['conditions' => 'drc_id = ?', 'bind' => [$rsDcnRemitenteCuenta['drc_id']]]);
		}

		echo json_encode(['status' => 2]);
		exit();
	}

	public function listadoCuentaBancariaAsignadas()
	{
		echo (new Documentos_Fe_Wgt_ContenidoCuentasBancariasAsignadas())->render();
	}

	public function calculosDetraccion()
	{
		header('Content-Type: application/json');

		if (isset($_POST['DA_iptTipoMoneda'])) // Si es dólares
		{
			if ($_POST['DA_iptImporteDet'] != '' && $_POST['DA_iptPorcentajeDet'] != '') {
				$montoPorcentaje = bmgToDecimal($_POST['DA_iptImporteDet'] * ($_POST['DA_iptPorcentajeDet'] / 100), 2);
				$importePago = bmgToDecimal($_POST['DA_iptImporteDet'] - $montoPorcentaje, 2);

				$data = ['monto_porcentaje' => $montoPorcentaje, 'importe_pago' => $importePago];

				if ($_POST['DA_iptValorCambioDet'] != '' && $_POST['DA_iptValorCambioDet'] > 0) {
					$data['monto_porcentaje_cambio'] = bmgToDecimal($montoPorcentaje * $_POST['DA_iptValorCambioDet'], 2);
					$data['importe_pago_cambio'] = bmgToDecimal($importePago * $_POST['DA_iptValorCambioDet'], 2);
				}
				$status = 2;
			}
		} else // Si es soles
		{
			if ($_POST['DA_iptImporteDet'] != '' && $_POST['DA_iptPorcentajeDet'] != '') {
				$montoPorcentaje = bmgToDecimal($_POST['DA_iptImporteDet'] * ($_POST['DA_iptPorcentajeDet'] / 100), 0);
				$importePago = bmgToDecimal($_POST['DA_iptImporteDet'] - $montoPorcentaje, 2);

				$data = ['monto_porcentaje' => $montoPorcentaje, 'importe_pago' => $importePago];
				$status = 2;
			}
		}

		$response = array('status' => $status, 'data' => $data);
		echo json_encode($response);
		exit();
	}

	public function calculosPercepcion()
	{
		header('Content-Type: application/json');

		$status = 1;

		if (isset($_POST['DA_iptTipoMoneda'])) // Si es dólares
		{
			if ($_POST['DA_iptImporteDet'] != '' && $_POST['DA_iptMontoDet'] != '') {
				$monto = $_POST['DA_iptImporteDet'] + $_POST['DA_iptMontoDet'];

				$data = ['monto_porcentaje' => bmgToDecimal($_POST['DA_iptMontoDet'], 2), 'importe_pago' => bmgToDecimal($monto, 2)];

				if ($_POST['DA_iptValorCambioDet'] != '' && $_POST['DA_iptValorCambioDet'] > 0) {
					$data['monto_porcentaje_cambio'] = bmgToDecimal($_POST['DA_iptMontoDet'] * $_POST['DA_iptValorCambioDet'], 2);
					$data['importe_pago_cambio'] = bmgToDecimal($monto * $_POST['DA_iptValorCambioDet'], 2);
				}

				$status = 2;
			}
		} else // Si es soles
		{
			if ($_POST['DA_iptImporteDet'] != '' && $_POST['DA_iptMontoDet'] != '') {
				$monto = $_POST['DA_iptImporteDet'] + $_POST['DA_iptMontoDet'];

				$data = ['monto_porcentaje' => bmgToDecimal($_POST['DA_iptMontoDet'], 2), 'importe_pago' => bmgToDecimal($monto, 2)];

				$status = 2;
			}
		}

		$response = array('status' => $status, 'data' => $data);
		echo json_encode($response);

		exit();
	}

	public function calculosRetencion()
	{
		header('Content-Type: application/json');

		if ($_POST['idDocumento'] != '') {
			$error['idDocumento'] = 'No esta definido el documento.';
		}

		if ($_POST['DA_iptMontoPagoRet'] > $_POST['DA_iptImporteRet']) {
			$error['error_monto'] = 'El monto ingresado supera el monto del documento.';
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['DA_iptIdDocumento']]);

		if ($rsDcnDocumento['dcu_tdo_id'] == 1 || $rsDcnDocumento['dcu_tdo_id'] == 2 || $rsDcnDocumento['dcu_tdo_id'] == 3) // FACTURA ELECTRÓNICA, MANUAL O POR REGULARIZAR
		{
			if ($_POST['DA_iptImporteRet'] != '' && $_POST['DA_iptMontoPagoRet'] != '') {
				$tlbRegistry = new Fw_Ds_Registry();
				$tasaRetencion = $tlbRegistry->getRegistry('TASA_RETENCION');

				if ($tasaRetencion === FALSE) {
					$tasaRetencion = 3;
				}

				$montoRentenido = bmgToDecimal(round(($_POST['DA_iptMontoPagoRet'] * ($tasaRetencion / 100)), 2), 2);
				$importePago = bmgToDecimal(round($_POST['DA_iptMontoPagoRet'] - $montoRentenido, 2), 2);

				$data = ['tipo_documento' => $rsDcnDocumento['dcu_tdo_id'], 'porcentaje_retenido' => $tasaRetencion, 'monto_retenido' => $montoRentenido, 'importe_pago' => $importePago];

				if ($_POST['DA_iptValorCambioRet'] != '' && $_POST['DA_iptValorCambioRet'] > 0) {
					$data['monto_pago_cambio'] = bmgToDecimal($_POST['DA_iptMontoPagoRet'] * $_POST['DA_iptValorCambioRet']);
					$data['monto_rentenido_cambio'] = bmgToDecimal($montoRentenido * $_POST['DA_iptValorCambioRet']);
					$data['importe_pago_cambio'] = bmgToDecimal($importePago * $_POST['DA_iptValorCambioRet']);
				}

				$status = 2;
			}
		} elseif ($rsDcnDocumento['dcu_tdo_id'] == 13) // FACTURA NO DOMOCILIADA
		{
			if ($_POST['DA_iptImporteRet'] != '' && $_POST['DA_iptMontoPagoRet'] != '' && $_POST['DA_iptPorcentajeRet'] != '') {
				$tasaRetencion = $_POST['DA_iptPorcentajeRet'];

				$montoRentenido = bmgToDecimal(round(($_POST['DA_iptMontoPagoRet'] * ($tasaRetencion / 100)), 2), 2);
				$importePago = bmgToDecimal(round($_POST['DA_iptMontoPagoRet'] - $montoRentenido, 2), 2);

				$data = ['tipo_documento' => $rsDcnDocumento['dcu_tdo_id'], 'porcentaje_retenido' => $tasaRetencion, 'monto_retenido' => $montoRentenido, 'importe_pago' => $importePago];

				if ($_POST['DA_iptValorCambioRet'] != '' && $_POST['DA_iptValorCambioRet'] > 0) {
					$data['monto_pago_cambio'] = bmgToDecimal($_POST['DA_iptMontoPagoRet'] * $_POST['DA_iptValorCambioRet']);
					$data['monto_rentenido_cambio'] = bmgToDecimal($montoRentenido * $_POST['DA_iptValorCambioRet']);
					$data['importe_pago_cambio'] = bmgToDecimal($importePago * $_POST['DA_iptValorCambioRet']);
				}

				$status = 3;
			}
		}

		$response = array('status' => $status, 'data' => $data);
		echo json_encode($response);

		exit();
	}

	/*public function calculosPercepcion()
		{
			header('Content-Type: application/json');

			$status = 1;

			if($_POST['DA_iptImportePer'] != '' && $_POST['DA_iptPorcentajePer'] != '')
			{
				$montoPorcentaje = $_POST['DA_iptImportePer'] * ($_POST['DA_iptPorcentajePer']/100);

				$importePago = $_POST['DA_iptImportePer'] - $montoPorcentaje;

				$data = ['monto_porcentaje' => bmgToDecimal($montoPorcentaje, 2), 'importe_pago' => bmgToDecimal($importePago, 2)];

				$status = 2;
			}

			$response = array('status' => $status, 'data' => $data);
			echo json_encode($response);

			exit();
		}*/

	//Modificado para Listado nuevo
	public function guardarDatosAdicionales()
	{
		header('Content-Type: application/json');

		$error = [];

		if ($_POST['DA_iptIdDocumento'] == '') {
			$error['DA_iptIdDocumento'] = 'No esta definido el documento';
		} else {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['DA_iptIdDocumento']]);
		}

		switch ($_POST['DA_iptTipoRegimen']) {
			case 2: // Detracción
				if ($_POST['DA_iptImporteDet'] == '') {
					$error['DA_iptImporteDet'] = 'Importe no definido';
				}
				if ($_POST['DA_iptPorcentajeDet'] == '') {
					$error['DA_iptPorcentajeDet'] = 'Ingrese un porcentaje';
				}
				if ($_POST['DA_iptMontoDet'] == '') {
					$error['DA_iptMontoDet'] = 'Monto no definido';
				}
				if ($_POST['DA_iptImporteTotalDet'] == '') {
					$error['DA_iptImporteTotalDet'] = 'Importe no definido';
				}

				if ($_POST['DA_iptTipoMonedaDet'] != '') {
					if ($_POST['DA_iptValorCambioDet'] == '') {
						$error['DA_iptValorCambioDet'] = 'Valor no definido';
					}
					if ($_POST['DA_iptMontoCambioDet'] == '') {
						$error['DA_iptMontoCambioDet'] = 'Monto no definido';
					}
					if ($_POST['DA_iptImporteCambioDet'] == '') {
						$error['DA_iptImporteCambioDet'] = 'No esta definido el importe';
					}
				}

				if (count($error) == 0) {
					$importeNetoPago = $_POST['DA_iptImporteTotalDet'];

					$datosRegimen = [
						'dcr_tipo_regimen' => $_POST['DA_iptTipoRegimen'],
						'drc_importe' => $_POST['DA_iptImporteDet'],
						'drc_nro_pago' => 0, //solo para retenciones
						'drc_monto_pago' => NULL, // solo para retenciones
						'drc_pct' => $_POST['DA_iptPorcentajeDet'],
						'drc_monto_pct' => $_POST['DA_iptMontoDet'],
						'drc_importe_total' => $_POST['DA_iptImporteTotalDet']
					];

					if ($_POST['DA_iptTipoMonedaDet'] != '') {
						$datosRegimen['drc_tim_id'] = $_POST['DA_iptTipoMonedaDet'];
						$datosRegimen['drc_valor_cambio'] = $_POST['DA_iptValorCambioDet'];
						$datosRegimen['drc_importe_cambio'] = NULL;
						$datosRegimen['drc_monto_pago_cambio'] = NULL;
						$datosRegimen['drc_monto_pct_cambio'] = $_POST['DA_iptMontoCambioDet'];
						$datosRegimen['drc_importe_total_cambio'] = $_POST['DA_iptImporteCambioDet'];
					} else {
						$datosRegimen['drc_tim_id'] = NULL;
						$datosRegimen['drc_valor_cambio'] = NULL;
						$datosRegimen['drc_importe_cambio'] = NULL;
						$datosRegimen['drc_monto_pago_cambio'] = NULL;
						$datosRegimen['drc_monto_pct_cambio'] = NULL;
						$datosRegimen['drc_importe_total_cambio'] = NULL;
					}
				}

				break;

			case 3: // Retención
				if ($_POST['DA_iptImporteRet'] == '') {
					$error['DA_iptImporteRet'] = 'Importe no definido';
				}
				if ($_POST['DA_iptNroPagoRet'] == '') {
					$error['DA_iptNroPagoRet'] = 'Seleccione una opción';
				}
				if ($_POST['DA_iptMontoPagoRet'] == '') {
					$error['DA_iptMontoPagoRet'] = 'Ingrese un monto';
				}
				if ($_POST['DA_iptMontoRet'] == '') {
					$error['DA_iptMontoRet'] = 'Ingrese un monto';
				}
				if ($_POST['DA_iptImportePagoRet'] == '') {
					$error['DA_iptImportePagoRet'] = 'Ingrsee un importe';
				}

				if ($_POST['DA_iptTipoMonedaRet'] != '') {
					if ($_POST['DA_iptValorCambioRet'] == '') {
						$error['DA_iptValorCambioRet'] = 'Valor no definido';
					}
					if ($_POST['DA_iptMontoPagoCambioRet'] == '') {
						$error['DA_iptMontoPagoCambioRet'] = 'Valor no definido';
					}
					if ($_POST['DA_iptMontoCambioRet'] == '') {
						$error['DA_iptMontoCambioRet'] = 'valor no definido';
					}
					if ($_POST['DA_iptImportePagoCambioRet'] == '') {
						$error['DA_iptImportePagoCambioRet'] = 'valor no definido';
					}
				}

				if (count($error) == 0) {
					$tasaRetencion = $_POST['DA_iptPorcentajeRet'];
					$importeNetoPago = $_POST['DA_iptImportePagoRet'];

					$datosRegimen = [
						'dcr_tipo_regimen'	=> $_POST['DA_iptTipoRegimen'],
						'drc_importe'		=> $_POST['DA_iptImporteRet'],
						'drc_nro_pago'		=> $_POST['DA_iptNroPagoRet'], //solo para retenciones
						'drc_monto_pago'	=> $_POST['DA_iptMontoPagoRet'], // solo para retenciones
						'drc_pct'			=> $tasaRetencion,
						'drc_monto_pct' 	=> $_POST['DA_iptMontoRet'],
						'drc_importe_total' => $_POST['DA_iptImportePagoRet']
					];

					if ($_POST['DA_iptTipoMonedaRet'] != '') {
						$datosRegimen['drc_tim_id'] = $_POST['DA_iptTipoMonedaRet'];
						$datosRegimen['drc_valor_cambio'] = $_POST['DA_iptValorCambioRet'];
						$datosRegimen['drc_importe_cambio'] = NULL;
						$datosRegimen['drc_monto_pago_cambio'] = $_POST['DA_iptMontoPagoCambioRet'];
						$datosRegimen['drc_monto_pct_cambio'] = $_POST['DA_iptMontoCambioRet'];
						$datosRegimen['drc_importe_total_cambio'] = $_POST['DA_iptImportePagoCambioRet'];
					} else {
						$datosRegimen['drc_tim_id'] = NULL;
						$datosRegimen['drc_valor_cambio'] = NULL;
						$datosRegimen['drc_importe_cambio'] = NULL;
						$datosRegimen['drc_monto_pago_cambio'] = NULL;
						$datosRegimen['drc_monto_pct_cambio'] = NULL;
						$datosRegimen['drc_importe_total_cambio'] = NULL;
					}
				}
				break;

			case 4: //Percepión
				if ($_POST['DA_iptPorcentajePer'] == '') {
					$error['DA_iptPorcentajePer'] = 'Ingrese el porcentaje';
				}
				if ($_POST['DA_iptMontoPer'] == '') {
					$error['DA_iptMontoPer'] = 'Monto no definido';
				}
				if ($_POST['DA_iptImportePagoPer'] == '') {
					$error['DA_iptImportePagoPer'] = 'Importe no definido';
				}

				if (count($error) == 0) {
					$importeNetoPago = $_POST['DA_iptImportePagoPer'];

					$datosRegimen = [
						'dcr_tipo_regimen' => $_POST['DA_iptTipoRegimen'],
						'drc_importe' => $_POST['DA_iptImportePer'],
						'drc_nro_pago' => 0, //solo para retenciones
						'drc_monto_pago' => NULL, // solo para retenciones
						'drc_pct' => $_POST['DA_iptPorcentajePer'],
						'drc_monto_pct' => $_POST['DA_iptMontoPer'],
						'drc_importe_total' => $_POST['DA_iptImportePagoPer'],
						'drc_tim_id' => NULL,
						'drc_valor_cambio' => NULL,
						'drc_importe_cambio' => NULL,
						'drc_monto_pago_cambio' => NULL,
						'drc_monto_pct_cambio' => NULL,
						'drc_importe_total_cambio' => NULL
					];
				}
				break;

			default:

				if ($rsDcnDocumento !== FALSE) {
					$importeNetoPago = $rsDcnDocumento['dcu_importe'];
				} else {
					$importeNetoPago = 0;
				}

				$datosRegimen = [
					'dcr_tipo_regimen' => $_POST['DA_iptTipoRegimen'],
					'drc_importe' => $importeNetoPago,
					'drc_nro_pago' => 0, //solo para retenciones
					'drc_monto_pago' => NULL, // solo para retenciones
					'drc_pct' => NULL,
					'drc_monto_pct' => NULL,
					'drc_importe_total' => NULL,
					'drc_tim_id' => NULL,
					'drc_valor_cambio' => NULL,
					'drc_importe_cambio' => NULL,
					'drc_monto_pago_cambio' => NULL,
					'drc_monto_pct_cambio' => NULL,
					'drc_importe_total_cambio' => NULL
				];
				break;
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$datosRegimen['dcr_dcu_id'] = $_POST['DA_iptIdDocumento'];

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$tblDcnDocumentoRegimen = new Documentos_Ds_DcnDocumentoRegimen();
		$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

		$rsDcnDocumentoRegimen = $tblDcnDocumentoRegimen->getRow(['dcr_dcu_id' => $_POST['DA_iptIdDocumento']]);
		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['DA_iptIdDocumento']]);

		//AGREGANDO
		if ($rsDcnDocumento['dcu_cdo_id'] == 1 && $rsDcnDocumento['dcu_version'] == 2) {
			$valor = 0;
			$contador = 0;

			$tblOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
			$rsDataFilt = (new Select())->from(['op' => 'ws_orden_pago'])
				->where('op.op_dcu_id = ' . $_POST['DA_iptIdDocumento'] . '')
				->order('op.op_importe ASC')
				->fetchAll();

			foreach ($rsDataFilt as $item) {
				if ($item->op_estado == 0 && $item->op_eliminado == 0) {
					$valor = $valor + $item->op_importe;
					$importe_total = $item->op_importe_total;
					$contador++;
				}
			}

			//$importe_no_tocado = $importe_total - $valor;
			$retenido = $importe_total - $importeNetoPago;

			if ($retenido > $valor) {
				//print('No se puede realizar esta operacion');
				exit();
			} elseif ($retenido < $valor) {
				if ($contador == 0) {
					//No se puede aplicar regimen
					exit();
				} elseif ($contador == 1) {
					foreach ($rsDataFilt as $item) {
						if ($item->op_estado == 0 && $item->op_eliminado == 0) {
							(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe' => $item->op_importe - $retenido, 'op_importe_total' => $importeNetoPago], 'op_id', $item->op_id);
						} else {
							(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $importeNetoPago], 'op_id', $item->op_id);
						}
					}
				} elseif ($contador > 1) {
					$rsdato =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
						->where('dop.op_dcu_id = ' . $_POST['DA_iptIdDocumento'] . '')
						->order('dop.op_estado desc')
						->fetchAll();

					$rsdatoFecha =  (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
						->where('dop.op_dcu_id = ' . $_POST['DA_iptIdDocumento'] . '')
						->where('dop.op_estado != 5')
						->where('dop.op_eliminado != 1')
						->order('dop.op_importe asc')
						->fetchAll();

					$sem_pdi_id = $rsdato[count($rsdatoFecha) - 1]->op_pdi_id + 1;

					$rsSemana = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
						->where('pdi_id = ' . $sem_pdi_id . '')
						->fetchRow();

					$periodoSemana = $rsSemana->pdi_id;

					$listaguardado = [
						'op_dcu_id'            => $_POST['DA_iptIdDocumento'],
						'op_pdi_id'            => $periodoSemana,
						'op_fecha_venc'        => $rsSemana->pdi_fecha_fin,
						'op_importe'           => $valor - $retenido,
						'op_estado'            => 0,
						'op_importe_total'     => $importeNetoPago,
						'op_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
						'op_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_prs_id'],
					];

					foreach ($rsDataFilt as $item) {
						if ($item->op_estado == 0 && $item->op_eliminado == 0) {
							(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_eliminado' => 1, 'op_importe_total' => $importeNetoPago], 'op_id', $item->op_id);
						} else {
							(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $importeNetoPago], 'op_id', $item->op_id);
						}
					}
					$tblOrdenPago->insert($listaguardado);
				}
			}
		}
		//FIN

		$validezMantenimiento = $tblDcnDocumentoRegimen->mantenimientoRegimen($datosRegimen, $_POST['DA_iptIdDocumento']);


		if ($validezMantenimiento) {
			$tblDcnDocumento->update(['dcu_importe_neto' => $importeNetoPago, 'dcu_importe_aplicable' => $importeNetoPago, 'dcu_tipo_regimen' => $_POST['DA_iptTipoRegimen']], ['conditions' => 'dcu_id  = ? ', 'bind' => [$_POST['DA_iptIdDocumento']]]);
		}

		echo json_encode(['status' => 2]);
		exit();
	}

	//Agregado para las ordenes
	public function guardarDatosAdicionalesDetraccion()
	{
		header('Content-Type: application/json');

		$error = [];

		if ($_POST['DA_iptIdDocumento'] == '') {
			$error['DA_iptIdDocumento'] = 'No esta definido el documento';
		} else {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['DA_iptIdDocumento']]);
		}

		switch ($_POST['DA_iptTipoRegimen']) {
			case 2: // Detracción
				if ($_POST['DA_iptImporteDet'] == '') {
					$error['DA_iptImporteDet'] = 'Importe no definido';
				}
				if ($_POST['DA_iptPorcentajeDet'] == '') {
					$error['DA_iptPorcentajeDet'] = 'Ingrese un porcentaje';
				}
				if ($_POST['DA_iptMontoDet'] == '') {
					$error['DA_iptMontoDet'] = 'Monto no definido';
				}
				if ($_POST['DA_iptImporteTotalDet'] == '') {
					$error['DA_iptImporteTotalDet'] = 'Importe no definido';
				}

				if ($_POST['DA_iptTipoMonedaDet'] != '') {
					if ($_POST['DA_iptValorCambioDet'] == '') {
						$error['DA_iptValorCambioDet'] = 'Valor no definido';
					}
					if ($_POST['DA_iptMontoCambioDet'] == '') {
						$error['DA_iptMontoCambioDet'] = 'Monto no definido';
					}
					if ($_POST['DA_iptImporteCambioDet'] == '') {
						$error['DA_iptImporteCambioDet'] = 'No esta definido el importe';
					}
				}

				if (count($error) == 0) {
					$importeNetoPago = $_POST['DA_iptImporteTotalDet'];

					$datosRegimen = [
						'dcr_tipo_regimen' => $_POST['DA_iptTipoRegimen'],
						'drc_importe' => $_POST['DA_iptImporteDet'],
						'drc_nro_pago' => 0, //solo para retenciones
						'drc_monto_pago' => NULL, // solo para retenciones
						'drc_pct' => $_POST['DA_iptPorcentajeDet'],
						'drc_monto_pct' => $_POST['DA_iptMontoDet'],
						'drc_importe_total' => $_POST['DA_iptImporteTotalDet']
					];

					if ($_POST['DA_iptTipoMonedaDet'] != '') {
						$datosRegimen['drc_tim_id'] = $_POST['DA_iptTipoMonedaDet'];
						$datosRegimen['drc_valor_cambio'] = $_POST['DA_iptValorCambioDet'];
						$datosRegimen['drc_importe_cambio'] = NULL;
						$datosRegimen['drc_monto_pago_cambio'] = NULL;
						$datosRegimen['drc_monto_pct_cambio'] = $_POST['DA_iptMontoCambioDet'];
						$datosRegimen['drc_importe_total_cambio'] = $_POST['DA_iptImporteCambioDet'];
					} else {
						$datosRegimen['drc_tim_id'] = NULL;
						$datosRegimen['drc_valor_cambio'] = NULL;
						$datosRegimen['drc_importe_cambio'] = NULL;
						$datosRegimen['drc_monto_pago_cambio'] = NULL;
						$datosRegimen['drc_monto_pct_cambio'] = NULL;
						$datosRegimen['drc_importe_total_cambio'] = NULL;
					}
				}

				break;

			case 3: // Retención
				if ($_POST['DA_iptImporteRet'] == '') {
					$error['DA_iptImporteRet'] = 'Importe no definido';
				}
				if ($_POST['DA_iptNroPagoRet'] == '') {
					$error['DA_iptNroPagoRet'] = 'Seleccione una opción';
				}
				if ($_POST['DA_iptMontoPagoRet'] == '') {
					$error['DA_iptMontoPagoRet'] = 'Ingrese un monto';
				}
				if ($_POST['DA_iptMontoRet'] == '') {
					$error['DA_iptMontoRet'] = 'Ingrese un monto';
				}
				if ($_POST['DA_iptImportePagoRet'] == '') {
					$error['DA_iptImportePagoRet'] = 'Ingrsee un importe';
				}

				if ($_POST['DA_iptTipoMonedaRet'] != '') {
					if ($_POST['DA_iptValorCambioRet'] == '') {
						$error['DA_iptValorCambioRet'] = 'Valor no definido';
					}
					if ($_POST['DA_iptMontoPagoCambioRet'] == '') {
						$error['DA_iptMontoPagoCambioRet'] = 'Valor no definido';
					}
					if ($_POST['DA_iptMontoCambioRet'] == '') {
						$error['DA_iptMontoCambioRet'] = 'valor no definido';
					}
					if ($_POST['DA_iptImportePagoCambioRet'] == '') {
						$error['DA_iptImportePagoCambioRet'] = 'valor no definido';
					}
				}

				if (count($error) == 0) {
					$tasaRetencion = $_POST['DA_iptPorcentajeRet'];
					$importeNetoPago = $_POST['DA_iptImportePagoRet'];

					$datosRegimen = [
						'dcr_tipo_regimen'	=> $_POST['DA_iptTipoRegimen'],
						'drc_importe'		=> $_POST['DA_iptImporteRet'],
						'drc_nro_pago'		=> $_POST['DA_iptNroPagoRet'], //solo para retenciones
						'drc_monto_pago'	=> $_POST['DA_iptMontoPagoRet'], // solo para retenciones
						'drc_pct'			=> $tasaRetencion,
						'drc_monto_pct' 	=> $_POST['DA_iptMontoRet'],
						'drc_importe_total' => $_POST['DA_iptImportePagoRet']
					];

					if ($_POST['DA_iptTipoMonedaRet'] != '') {
						$datosRegimen['drc_tim_id'] = $_POST['DA_iptTipoMonedaRet'];
						$datosRegimen['drc_valor_cambio'] = $_POST['DA_iptValorCambioRet'];
						$datosRegimen['drc_importe_cambio'] = NULL;
						$datosRegimen['drc_monto_pago_cambio'] = $_POST['DA_iptMontoPagoCambioRet'];
						$datosRegimen['drc_monto_pct_cambio'] = $_POST['DA_iptMontoCambioRet'];
						$datosRegimen['drc_importe_total_cambio'] = $_POST['DA_iptImportePagoCambioRet'];
					} else {
						$datosRegimen['drc_tim_id'] = NULL;
						$datosRegimen['drc_valor_cambio'] = NULL;
						$datosRegimen['drc_importe_cambio'] = NULL;
						$datosRegimen['drc_monto_pago_cambio'] = NULL;
						$datosRegimen['drc_monto_pct_cambio'] = NULL;
						$datosRegimen['drc_importe_total_cambio'] = NULL;
					}
				}
				break;

			case 4: //Percepión
				if ($_POST['DA_iptPorcentajePer'] == '') {
					$error['DA_iptPorcentajePer'] = 'Ingrese el porcentaje';
				}
				if ($_POST['DA_iptMontoPer'] == '') {
					$error['DA_iptMontoPer'] = 'Monto no definido';
				}
				if ($_POST['DA_iptImportePagoPer'] == '') {
					$error['DA_iptImportePagoPer'] = 'Importe no definido';
				}

				if (count($error) == 0) {
					$importeNetoPago = $_POST['DA_iptImportePagoPer'];

					$datosRegimen = [
						'dcr_tipo_regimen' => $_POST['DA_iptTipoRegimen'],
						'drc_importe' => $_POST['DA_iptImportePer'],
						'drc_nro_pago' => 0, //solo para retenciones
						'drc_monto_pago' => NULL, // solo para retenciones
						'drc_pct' => $_POST['DA_iptPorcentajePer'],
						'drc_monto_pct' => $_POST['DA_iptMontoPer'],
						'drc_importe_total' => $_POST['DA_iptImportePagoPer'],
						'drc_tim_id' => NULL,
						'drc_valor_cambio' => NULL,
						'drc_importe_cambio' => NULL,
						'drc_monto_pago_cambio' => NULL,
						'drc_monto_pct_cambio' => NULL,
						'drc_importe_total_cambio' => NULL
					];
				}
				break;

			default:

				if ($rsDcnDocumento !== FALSE) {
					$importeNetoPago = $rsDcnDocumento['dcu_importe'];
				} else {
					$importeNetoPago = 0;
				}

				$datosRegimen = [
					'dcr_tipo_regimen' => $_POST['DA_iptTipoRegimen'],
					'drc_importe' => $importeNetoPago,
					'drc_nro_pago' => 0, //solo para retenciones
					'drc_monto_pago' => NULL, // solo para retenciones
					'drc_pct' => NULL,
					'drc_monto_pct' => NULL,
					'drc_importe_total' => NULL,
					'drc_tim_id' => NULL,
					'drc_valor_cambio' => NULL,
					'drc_importe_cambio' => NULL,
					'drc_monto_pago_cambio' => NULL,
					'drc_monto_pct_cambio' => NULL,
					'drc_importe_total_cambio' => NULL
				];
				break;
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$datosRegimen['dcr_dcu_id'] = $_POST['DA_iptIdDocumento'];

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$tblDcnDocumentoRegimen = new Documentos_Ds_DcnDocumentoRegimen();
		$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

		$rsDcnDocumentoRegimen = $tblDcnDocumentoRegimen->getRow(['dcr_dcu_id' => $_POST['DA_iptIdDocumento']]);
		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['DA_iptIdDocumento']]);
		$rsDcnDocumentoOrdenPago = $tblDcnDocumentoOrdenPago->getRow(['op_id' => $_POST['DA_iptIdOrdenPago']]);

		//AGREGANDO
		if ($rsDcnDocumento['dcu_cdo_id'] == 1 && $rsDcnDocumento['dcu_version'] == 2) {
			$retenido = $_POST['DA_iptMontoDet'];


			if ($rsDcnDocumentoOrdenPago['op_importe'] > $retenido) {

				$importeMomentaneo = $rsDcnDocumentoOrdenPago['op_importe'] - $retenido;

				(new R())->update('ws_orden_pago', ['op_importe' => $importeMomentaneo, 'op_tipo_regimen' => 2], ['op_id' => $_POST['DA_iptIdOrdenPago']]);

				$rsdato = (new Select())->from(['op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
					->where('op.op_dcu_id = ' . $_POST['DA_iptIdDocumento'] . '')
					->fetchAll();

				$importeNuevo = $rsDcnDocumentoOrdenPago['op_importe_total'] - $retenido;

				foreach ($rsdato as $item) {
					(new R())->update('ws_orden_pago', ['op_importe_total' => $importeNuevo], ['op_id' => $item->op_id]);
				}
			} else {
				//el monto neto sobre pasa el importe de la orden
				exit();
			}
		}
		//FIN

		$validezMantenimiento = $tblDcnDocumentoRegimen->mantenimientoRegimen($datosRegimen, $_POST['DA_iptIdDocumento']);


		if ($validezMantenimiento) {
			$tblDcnDocumento->update(['dcu_importe_neto' => $importeNetoPago, 'dcu_importe_aplicable' => $importeNetoPago, 'dcu_tipo_regimen' => $_POST['DA_iptTipoRegimen']], ['conditions' => 'dcu_id  = ? ', 'bind' => [$_POST['DA_iptIdDocumento']]]);
		}

		echo json_encode(['status' => 2]);
		exit();
	}

	public function guardarDatosAdicionalesPercepcion()
	{
		header('Content-Type: application/json');

		$error = [];

		if ($_POST['DA_iptIdDocumento'] == '') {
			$error['DA_iptIdDocumento'] = 'No esta definido el documento';
		} else {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['DA_iptIdDocumento']]);
		}

		if ($_POST['DA_iptMontoDet'] == '') {
			$error['DA_iptMontoDet'] = 'Monto no definido';
		}
		if ($_POST['DA_iptImporteDet'] == '') {
			$error['DA_iptImporteDet'] = 'Importe no definido';
		}

		if ($_POST['DA_iptTipoMonedaDet'] != '') {
			if ($_POST['DA_iptValorCambioDet'] == '') {
				$error['DA_iptValorCambioDet'] = 'Valor no definido';
			}
			if ($_POST['DA_iptMontoCambioDet'] == '') {
				$error['DA_iptMontoCambioDet'] = 'Monto no definido';
			}
			if ($_POST['DA_iptImporteCambioDet'] == '') {
				$error['DA_iptImporteCambioDet'] = 'No esta definido el importe';
			}
		}

		if (count($error) == 0) {
			$importeNetoPago = $_POST['DA_iptImporteTotalDet'];

			$datosRegimen = [
				'dcr_tipo_regimen' => $_POST['DA_iptTipoRegimen'],
				'drc_importe' => $_POST['DA_iptImporteDet'],
				'drc_nro_pago' => 0, //solo para retenciones
				'drc_monto_pago' => NULL, // solo para retenciones
				'drc_pct' => NULL,
				'drc_monto_pct' => $_POST['DA_iptMontoDet'],
				'drc_importe_total' => $_POST['DA_iptImporteTotalDet']
			];

			if ($_POST['DA_iptTipoMonedaDet'] != '') {
				$datosRegimen['drc_tim_id'] = $_POST['DA_iptTipoMonedaDet'];
				$datosRegimen['drc_valor_cambio'] = $_POST['DA_iptValorCambioDet'];
				$datosRegimen['drc_importe_cambio'] = NULL;
				$datosRegimen['drc_monto_pago_cambio'] = NULL;
				$datosRegimen['drc_monto_pct_cambio'] = $_POST['DA_iptMontoCambioDet'];
				$datosRegimen['drc_importe_total_cambio'] = $_POST['DA_iptImporteCambioDet'];
			} else {
				$datosRegimen['drc_tim_id'] = NULL;
				$datosRegimen['drc_valor_cambio'] = NULL;
				$datosRegimen['drc_importe_cambio'] = NULL;
				$datosRegimen['drc_monto_pago_cambio'] = NULL;
				$datosRegimen['drc_monto_pct_cambio'] = NULL;
				$datosRegimen['drc_importe_total_cambio'] = NULL;
			}
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$datosRegimen['dcr_dcu_id'] = $_POST['DA_iptIdDocumento'];

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$tblDcnDocumentoRegimen = new Documentos_Ds_DcnDocumentoRegimen();
		$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['DA_iptIdDocumento']]);
		$rsDcnDocumentoOrdenPago = $tblDcnDocumentoOrdenPago->getRow(['op_id' => $_POST['DA_iptIdOrdenPago']]);

		//AGREGANDO
		if ($rsDcnDocumento['dcu_cdo_id'] == 1 && $rsDcnDocumento['dcu_version'] == 2) {

			$tblOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
			$rsDato = (new Select())->from(['op' => 'ws_orden_pago'])
				->where('op.op_dcu_id = ' . $_POST['DA_iptIdDocumento'] . '')
				->fetchAll();

			foreach ($rsDato as $item) {
				(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe_total' => $importeNetoPago], 'op_id', $item->op_id);
			}

			(new R())->update(TBL_DCN_DOCUMENTO_ORDEN_PAGO, ['op_importe' => $item->op_importe + $_POST['DA_iptMontoDet'], 'op_importe_total' => $importeNetoPago, 'op_tipo_regimen' => 4], 'op_id', $item->op_id);
		}
		//FIN

		$validezMantenimiento = $tblDcnDocumentoRegimen->mantenimientoRegimen($datosRegimen, $_POST['DA_iptIdDocumento']);


		if ($validezMantenimiento) {
			$tblDcnDocumento->update(['dcu_importe_neto' => $importeNetoPago, 'dcu_importe_aplicable' => $importeNetoPago, 'dcu_tipo_regimen' => $_POST['DA_iptTipoRegimen']], ['conditions' => 'dcu_id  = ? ', 'bind' => [$_POST['DA_iptIdDocumento']]]);
		}

		echo json_encode(['status' => 2]);
		exit();
	}

	public function guardarDatosAdicionalesNuevo()
	{
		header('Content-Type: application/json');

		$error = [];

		if ($_POST['DA_iptIdDocumento'] == '') {
			$error['DA_iptIdDocumento'] = 'No esta definido el documento';
		} else {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['DA_iptIdDocumento']]);
		}

		switch ($_POST['DA_iptTipoRegimen']) {
			case 2: // Detracción
				if ($_POST['DA_iptImporteDet'] == '') {
					$error['DA_iptImporteDet'] = 'Importe no definido';
				}
				if ($_POST['DA_iptPorcentajeDet'] == '') {
					$error['DA_iptPorcentajeDet'] = 'Ingrese un porcentaje';
				}
				if ($_POST['DA_iptMontoDet'] == '') {
					$error['DA_iptMontoDet'] = 'Monto no definido';
				}
				if ($_POST['DA_iptImporteTotalDet'] == '') {
					$error['DA_iptImporteTotalDet'] = 'Importe no definido';
				}

				if ($_POST['DA_iptTipoMonedaDet'] != '') {
					if ($_POST['DA_iptValorCambioDet'] == '') {
						$error['DA_iptValorCambioDet'] = 'Valor no definido';
					}
					if ($_POST['DA_iptMontoCambioDet'] == '') {
						$error['DA_iptMontoCambioDet'] = 'Monto no definido';
					}
					if ($_POST['DA_iptImporteCambioDet'] == '') {
						$error['DA_iptImporteCambioDet'] = 'No esta definido el importe';
					}
				}

				if (count($error) == 0) {
					$importeNetoPago = $_POST['DA_iptImporteTotalDet'];

					$datosRegimen = [
						'dcr_tipo_regimen' => $_POST['DA_iptTipoRegimen'],
						'drc_importe' => $_POST['DA_iptImporteDet'],
						'drc_nro_pago' => 0, //solo para retenciones
						'drc_monto_pago' => NULL, // solo para retenciones
						'drc_pct' => $_POST['DA_iptPorcentajeDet'],
						'drc_monto_pct' => $_POST['DA_iptMontoDet'],
						'drc_importe_total' => $_POST['DA_iptImporteTotalDet']
					];

					if ($_POST['DA_iptTipoMonedaDet'] != '') {
						$datosRegimen['drc_tim_id'] = $_POST['DA_iptTipoMonedaDet'];
						$datosRegimen['drc_valor_cambio'] = $_POST['DA_iptValorCambioDet'];
						$datosRegimen['drc_importe_cambio'] = NULL;
						$datosRegimen['drc_monto_pago_cambio'] = NULL;
						$datosRegimen['drc_monto_pct_cambio'] = $_POST['DA_iptMontoCambioDet'];
						$datosRegimen['drc_importe_total_cambio'] = $_POST['DA_iptImporteCambioDet'];
					} else {
						$datosRegimen['drc_tim_id'] = NULL;
						$datosRegimen['drc_valor_cambio'] = NULL;
						$datosRegimen['drc_importe_cambio'] = NULL;
						$datosRegimen['drc_monto_pago_cambio'] = NULL;
						$datosRegimen['drc_monto_pct_cambio'] = NULL;
						$datosRegimen['drc_importe_total_cambio'] = NULL;
					}
				}

				break;

			case 3: // Retención
				if ($_POST['DA_iptImporteRet'] == '') {
					$error['DA_iptImporteRet'] = 'Importe no definido';
				}
				if ($_POST['DA_iptNroPagoRet'] == '') {
					$error['DA_iptNroPagoRet'] = 'Seleccione una opción';
				}
				if ($_POST['DA_iptMontoPagoRet'] == '') {
					$error['DA_iptMontoPagoRet'] = 'Ingrese un monto';
				}
				if ($_POST['DA_iptMontoRet'] == '') {
					$error['DA_iptMontoRet'] = 'Ingrese un monto';
				}
				if ($_POST['DA_iptImportePagoRet'] == '') {
					$error['DA_iptImportePagoRet'] = 'Ingrsee un importe';
				}

				if ($_POST['DA_iptTipoMonedaRet'] != '') {
					if ($_POST['DA_iptValorCambioRet'] == '') {
						$error['DA_iptValorCambioRet'] = 'Valor no definido';
					}
					if ($_POST['DA_iptMontoPagoCambioRet'] == '') {
						$error['DA_iptMontoPagoCambioRet'] = 'Valor no definido';
					}
					if ($_POST['DA_iptMontoCambioRet'] == '') {
						$error['DA_iptMontoCambioRet'] = 'valor no definido';
					}
					if ($_POST['DA_iptImportePagoCambioRet'] == '') {
						$error['DA_iptImportePagoCambioRet'] = 'valor no definido';
					}
				}

				if (count($error) == 0) {
					$tasaRetencion = $_POST['DA_iptPorcentajeRet'];
					$importeNetoPago = $_POST['DA_iptImportePagoRet'];

					$datosRegimen = [
						'dcr_tipo_regimen'	=> $_POST['DA_iptTipoRegimen'],
						'drc_importe'		=> $_POST['DA_iptImporteRet'],
						'drc_nro_pago'		=> $_POST['DA_iptNroPagoRet'], //solo para retenciones
						'drc_monto_pago'	=> $_POST['DA_iptMontoPagoRet'], // solo para retenciones
						'drc_pct'			=> $tasaRetencion,
						'drc_monto_pct' 	=> $_POST['DA_iptMontoRet'],
						'drc_importe_total' => $_POST['DA_iptImportePagoRet']
					];

					if ($_POST['DA_iptTipoMonedaRet'] != '') {
						$datosRegimen['drc_tim_id'] = $_POST['DA_iptTipoMonedaRet'];
						$datosRegimen['drc_valor_cambio'] = $_POST['DA_iptValorCambioRet'];
						$datosRegimen['drc_importe_cambio'] = NULL;
						$datosRegimen['drc_monto_pago_cambio'] = $_POST['DA_iptMontoPagoCambioRet'];
						$datosRegimen['drc_monto_pct_cambio'] = $_POST['DA_iptMontoCambioRet'];
						$datosRegimen['drc_importe_total_cambio'] = $_POST['DA_iptImportePagoCambioRet'];
					} else {
						$datosRegimen['drc_tim_id'] = NULL;
						$datosRegimen['drc_valor_cambio'] = NULL;
						$datosRegimen['drc_importe_cambio'] = NULL;
						$datosRegimen['drc_monto_pago_cambio'] = NULL;
						$datosRegimen['drc_monto_pct_cambio'] = NULL;
						$datosRegimen['drc_importe_total_cambio'] = NULL;
					}
				}
				break;

			case 4: //Percepión
				if ($_POST['DA_iptPorcentajePer'] == '') {
					$error['DA_iptPorcentajePer'] = 'Ingrese el porcentaje';
				}
				if ($_POST['DA_iptMontoPer'] == '') {
					$error['DA_iptMontoPer'] = 'Monto no definido';
				}
				if ($_POST['DA_iptImportePagoPer'] == '') {
					$error['DA_iptImportePagoPer'] = 'Importe no definido';
				}

				if (count($error) == 0) {
					$importeNetoPago = $_POST['DA_iptImportePagoPer'];

					$datosRegimen = [
						'dcr_tipo_regimen' => $_POST['DA_iptTipoRegimen'],
						'drc_importe' => $_POST['DA_iptImportePer'],
						'drc_nro_pago' => 0, //solo para retenciones
						'drc_monto_pago' => NULL, // solo para retenciones
						'drc_pct' => $_POST['DA_iptPorcentajePer'],
						'drc_monto_pct' => $_POST['DA_iptMontoPer'],
						'drc_importe_total' => $_POST['DA_iptImportePagoPer'],
						'drc_tim_id' => NULL,
						'drc_valor_cambio' => NULL,
						'drc_importe_cambio' => NULL,
						'drc_monto_pago_cambio' => NULL,
						'drc_monto_pct_cambio' => NULL,
						'drc_importe_total_cambio' => NULL
					];
				}
				break;

			default:

				if ($rsDcnDocumento !== FALSE) {
					$importeNetoPago = $rsDcnDocumento['dcu_importe'];
				} else {
					$importeNetoPago = 0;
				}

				$datosRegimen = [
					'dcr_tipo_regimen' => $_POST['DA_iptTipoRegimen'],
					'drc_importe' => $importeNetoPago,
					'drc_nro_pago' => 0, //solo para retenciones
					'drc_monto_pago' => NULL, // solo para retenciones
					'drc_pct' => NULL,
					'drc_monto_pct' => NULL,
					'drc_importe_total' => NULL,
					'drc_tim_id' => NULL,
					'drc_valor_cambio' => NULL,
					'drc_importe_cambio' => NULL,
					'drc_monto_pago_cambio' => NULL,
					'drc_monto_pct_cambio' => NULL,
					'drc_importe_total_cambio' => NULL,
				];
				break;
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$retenido = $_POST['DA_iptMontoPagoRet'] - $importeNetoPago;
		$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();
		$rsDcnDocumentoOrdenPago = $tblDcnDocumentoOrdenPago->getRow(['op_id' => $_POST['DA_iptIdOrdenPago']]);
		(new R())->update('ws_orden_pago', ['op_importe' => $importeNetoPago, 'op_importe_retenido' => $retenido, 'op_tipo_regimen' => 3], ['op_id' => $_POST['DA_iptIdOrdenPago']]);

		$rsdato = (new Select())->from(['op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
			->where('op.op_dcu_id = ' . $_POST['DA_iptIdDocumento'] . '')
			->fetchAll();

		$importeNuevo = $rsDcnDocumentoOrdenPago['op_importe_total'] - $retenido;

		foreach ($rsdato as $item) {
			(new R())->update('ws_orden_pago', ['op_importe_total' => $importeNuevo], ['op_id' => $item->op_id]);
		}

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$tblDcnDocumento->update(['dcu_importe_neto' => $importeNuevo, 'dcu_importe_aplicable' => $importeNuevo], ['conditions' => 'dcu_id  = ? ', 'bind' => [$_POST['DA_iptIdDocumento']]]);

		echo json_encode(['status' => 2]);
		exit();
	}

	public function validarFecha()
	{
		header('Content-Type: application/json');

		$status = 1;

		$tblPeriodoSemana = new Main_Ds_PeriodoSemanaIso();

		$data = $tblPeriodoSemana->getPeriodoSemanaActual();



		if ($_POST['DA_iptFechaVencimiento'] != '') {

			$data['pdi_fecha_inicio_format'] = DateTime::createFromFormat('d/m/Y', $data['pdi_fecha_inicio_format']);
			$data['pdi_fecha_fin_format'] = DateTime::createFromFormat('d/m/Y', $data['pdi_fecha_fin_format']);
			$_POST['DA_iptFechaVencimiento'] = DateTime::createFromFormat('d/m/Y', $_POST['DA_iptFechaVencimiento']);

			if (($data['pdi_fecha_inicio_format']->format('Y-m-d') <= $_POST['DA_iptFechaVencimiento']->format('Y-m-d')) && ($_POST['DA_iptFechaVencimiento']->format('Y-m-d') <= $data['pdi_fecha_fin_format']->format('Y-m-d'))) {
				$status = 2;
			}
		}

		$response = array('status' => $status);
		echo json_encode($response);
		exit();
	}

	public function asignarCuentaDocumentoNuevo()
	{
		header('Content-Type: application/json');

		if ($_POST['idCuota'] != '') // PAGO EN CUOTAS
		{
			if ($_POST['idDocumento'] != '' && $_POST['idCuenta'] != '' && $_POST['tipoCuenta'] != '') {
				$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
				$tblDcnDocumentoDcrRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();

				$rsDcnDocumentoDcnRemitenteCuenta = $tblDcnDocumentoDcrRemitenteCuenta->getRow(['dre_dcu_id' => $_POST['idDocumento'], 'dre_drc_id' => $_POST['idCuenta']]);

				if ($rsDcnDocumentoDcnRemitenteCuenta === FALSE) {
					$datosDcnDocumentoDcnRemitenteCuenta =	[
						'dre_dcu_id' => $_POST['idDocumento'],
						'dre_dcc_id' => $_POST['idCuota'],
						'dre_drc_id' => $_POST['idCuenta'],
						'dre_tipo' => $_POST['tipoCuenta']
					];

					$tblDcnDocumentoDcrRemitenteCuenta->insert($datosDcnDocumentoDcnRemitenteCuenta);

					echo json_encode(['status' => 2]);
					exit();
				} else {
					echo json_encode(['status' => 1, 'error' => 'Ya esta asignado la cuenta al documento']);
					exit();
				}
			}

			echo json_encode(['status' => 1, 'error' => 'No estan definido los datos']);
			exit();
		} else {
			if ($_POST['idDocumento'] != '' && $_POST['idCuenta'] != '' && $_POST['tipoCuenta'] != '' && $_POST['idOrden'] != '') {
				$tblDcnDocumentoDcrRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();

				$rsDcnDocumentoDcnRemitenteCuenta = $tblDcnDocumentoDcrRemitenteCuenta->getRow(['dre_dcu_id' => $_POST['idDocumento'], 'dre_drc_id' => $_POST['idCuenta'], 'dre_op_id' => $_POST['idOrden']]);

				if ($rsDcnDocumentoDcnRemitenteCuenta === FALSE) {
					$datosDcnDocumentoDcnRemitenteCuenta =	[
						'dre_dcu_id' => $_POST['idDocumento'],
						'dre_op_id'  => $_POST['idOrden'],
						'dre_drc_id' => $_POST['idCuenta'],
						'dre_tipo'   => $_POST['tipoCuenta'],
					];

					$tblDcnDocumentoDcrRemitenteCuenta->insert($datosDcnDocumentoDcnRemitenteCuenta);

					echo json_encode(['status' => 2]);
					exit();
				} else {
					echo json_encode(['status' => 1, 'error' => 'Ya esta asignado la cuenta al documento']);
					exit();
				}
			}

			echo json_encode(['status' => 1, 'error' => 'No estan definido los datos']);
			exit();
		}
	}
}
