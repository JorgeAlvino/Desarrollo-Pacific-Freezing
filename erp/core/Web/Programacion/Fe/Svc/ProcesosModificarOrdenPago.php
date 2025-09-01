<?php

class Programacion_Fe_Svc_ProcesosModificarOrdenPago
{
	public function listaPagosOrdenPago()
	{
		$idOrdenPago = bmgPrm(4);

		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_programacion']['listado_detalle_cargo']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle;

		$rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getOrdenPagoDetalle($idOrdenPago, $params);

		$listadoPrpOrdenPagoDetalle = array();

		if (count($rsPrpOrdenPagoDetalle['rs']) > 0) {
			foreach ($rsPrpOrdenPagoDetalle['rs'] as $item) {
				$tool = '<a id="tool' . $item['ppd_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
           				<i class="material-icons">more_vert</i>
         				</a>
         				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['ppd_id'] . '">';

				$tool .= '<li class="mdl-menu__item"><a class="OP_linkVistaItemOrdenPago" data-idpago="' . $item['pgd_id'] . '" href="#"><i class="material-icons">assignment</i> <span>Vista rápida</span></a></li>';
				$tool .= '<li class="mdl-menu__item"><a class="OP_linkQuitarItemOrdenPago" data-idordenpagoitem="' . $item['ppd_id'] . '" href="#"><i class="material-icons">remove_circle</i> <span>Quitar</span></a></li>';

				$tool .= '</ul>';

				if ($item['pgd_op_id'] != '') {
					$idOrPago = $item['pgd_op_id'];
				} else {
					$idOrPago = '- - -';
				}

				$listadoPrpOrdenPagoDetalle[] =	[
					'id_pago' 					=> $item['pgd_id'],
					'tool' 							=> $tool,
					'f_vencimiento' 		=> $item['dcu_fecha_vencimiento'],
					'nombre_proveedor'	=> ucwords(mb_strtolower($item['dcu_rte_nombre'])),
					'codigo_proveedor' 	=> $item['dcu_rte_numero'],
					'serie_documento' 	=> $item['dcu_serie'],
					'numero_documento' 	=> $item['dcu_numero'],
					'tipo_pago'					=> $item['ptp_nombre'],
					'forma_pago'				=> $item['pfp_nombre'],
					'tipo_moneda'				=> $item['tim_codigo'],
					'importe' 					=> $item['pgd_monto_pago'],
					'banco' 						=> $item['efi_abreviacion'],
					'tipo_cuenta'				=> $item['tcu_abreviatura'],
					'semana'						=> $item['pdi_numero'],
					'area' 							=> ucwords(mb_strtolower($item['ema_area'])),
					'localidad' 				=> ucwords(mb_strtolower($item['loc_nombre'])),
					'es_adelanto' 			=> 'No',
					'f_registro' 				=> $item['pgd_fecha_registro'],
					'h_registro' 				=> $item['pgd_hora_registro'],
					//agregado 
					'id_or_pago'               => $idOrPago,
				];
			}
		}


		$response = ['data' => $listadoPrpOrdenPagoDetalle, 'count' => $rsPrpOrdenPagoDetalle['total']];

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function eliminarPagoOrdenPago()
	{
		header('Content-Type: application/json');

		$idOrdenPagoItem = $_POST['idOrdenPagoItem'];

		if ($idOrdenPagoItem != '') {
			$tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle;

			$tblPrpOrdenPagoDetalle->eliminarItemOrdenPago($idOrdenPagoItem);

			echo json_encode(['status' => 2]);
		}
	}

	public function listadoPagosRegistrados()
	{
		$idOrdenPago = $_POST['idOrdenPago'];

		echo Programacion_Fe_Wgt_ListadoPagosParaOrdenPago::render('modificar', $idOrdenPago);
	}

	public function agregarPagoOrdenPago()
	{
		header('Content-Type: application/json');

		if ($_POST['OP_iptIdsPagos'] == '') {
			$error['OP_iptIdsPagos'] = 'Seleccione al menos un opcion de la lista';
		}

		if ($_POST['OP_iptIdOrdenPago'] == '') {
			$error['OP_iptIdOrdenPago'] = 'No está definido el id de la orden de pago';
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle;
		$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle;

		$listaIds = explode(',', $_POST['OP_iptIdsPagos']);

		foreach ($listaIds as $id) {
			$fechaRegistro = new DateTime();

			$datosOrdenPagoDetalle = [
				'ppd_pop_id' 					=> $_POST['OP_iptIdOrdenPago'],
				'ppd_pgd_id' 					=> $id,
				'ppd_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
				'ppd_hora_registro' 	=> $fechaRegistro->format('H:i:s'),
				'ppd_usu_id_creador' 	=> $_SESSION[FE_USER_SESSION]['usu_id'],
				'ppd_prs_id_creador' 	=> $_SESSION[FE_USER_SESSION]['usu_prs_id'],
				'ppd_estado' 					=> 0
			];

			$idOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->insert($datosOrdenPagoDetalle);

			if ($idOrdenPagoDetalle !== FALSE) {
				// Cambiar situación del pago
				$tblPrpProgramacionDetalle->cambiarSituacion($id, DCN_DOCUMENTO_PROGRAMACION_ITEM_SITUACION_DENTRO_ORDEN_PAGO);

				global $scs;
				//registro de suceso
				$scs->registrarSuceso(PROC_PROGRAMACION_ORDEN_PAGO_DETALLE, $idOrdenPagoDetalle, HITO_PROGRAMACION_ORDEN_PAGO_ITEM_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosOrdenPagoDetalle);
			}
		}

		echo json_encode(['status' => 2]);
		exit();
	}

	public function actualizarOrdenPago()
	{
		header('Content-Type: application/json');

		if ($_POST['OP_iptIdOrdenPago'] == '') {
			$error['OP_iptIdOrdenPago'] = 'No esta definido el id de la orden de pago';
		}

		if ($_POST['OP_iptSemanaOrdenPago'] == 0) {
			$error['OP_iptSemanaOrdenPago'] = 'Seleccione una semana';
		}

		if ($_POST['OP_iptLocalidadOrdenPago'] == 0) {
			$error['OP_iptLocalidadOrdenPago'] = 'Seleccione una localidad';
		}

		if ($_POST['OP_iptTipoPago'] == 0) {
			$error['OP_iptTipoPago'] = 'Seleccione un tipo de pago';
		}

		if ($_POST['OP_iptFormaPago'] == 0) {
			$error['OP_iptFormaPago'] = 'Seleccione una forma de pago';
		}

		if ($_POST['OP_iptEntidadFinanciera'] == 0) {
			$error['OP_iptEntidadFinanciera'] = 'Seleccione una entidad financiera';
		} else {
			if ($_POST['OP_iptEntidadFinanciera'] == 5) // Si es BBVA
			{
				if ($_POST['OP_iptTipoProceso'] == 0) {
					$error['OP_iptTipoProceso'] = 'Seleccione un tipo de proceso';
				} elseif ($_POST['OP_iptTipoProceso'] == 2) // Si es hora
				{
					if ($_POST['OP_iptHoraProceso'] == 'A') {
						$error['OP_iptHoraProceso'] = 'Seleccione una hora de proceso';
					}
				} elseif ($_POST['OP_iptTipoProceso'] == 3) {
					if ($_POST['OP_iptFechaProceso'] == '') {
						$error['OP_iptFechaProceso'] = 'Ingrese una fecha de proceso';
					}
				}
			} elseif ($_POST['OP_iptEntidadFinanciera'] == 7) // Si es Interbank
			{
				$error['OP_iptEntidadFinanciera'] = 'Falta hacer este proceso';
			}
		}

		if ($_POST['OP_iptTipoMoneda'] == 0) {
			$error['OP_iptTipoMoneda'] = 'Seleccione una moneda';
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();

		$fechaProceso = DateTime::createFromFormat('d/m/Y', $_POST['OP_iptFechaProceso']);

		$datosUpdateOrdenPago = [
			'pop_pdi_id' 					=> $_POST['OP_iptSemanaOrdenPago'],
			'pop_loc_id' 					=> $_POST['OP_iptLocalidadOrdenPago'],
			'pop_ptp_id' 					=> $_POST['OP_iptTipoPago'],
			'pop_pfp_id' 					=> $_POST['OP_iptFormaPago'],
			'pop_efi_id' 					=> $_POST['OP_iptEntidadFinanciera'],
			'pop_tim_id' 					=> $_POST['OP_iptTipoMoneda'],
			'pop_ddc_id' 					=> $_POST['OP_iptIdCuentaBancaria'],
			'pop_tip_id' 					=> $_POST['OP_iptTipoProceso']
		];

		if ($_POST['OP_iptTipoProceso'] == 1) // Si es inmediato
		{
			$datosUpdateOrdenPago['pop_hora_proceso'] = null;
			$datosUpdateOrdenPago['pop_fecha_proceso'] = null;
		} elseif ($_POST['OP_iptTipoProceso'] == 2) // Si es hora
		{
			$datosUpdateOrdenPago['pop_hora_proceso'] = $_POST['OP_iptHoraProceso'];
			$datosUpdateOrdenPago['pop_fecha_proceso'] = null;
		} elseif ($_POST['OP_iptTipoProceso'] == 3) // Si es fecha
		{
			$datosUpdateOrdenPago['pop_hora_proceso'] = null;
			$datosUpdateOrdenPago['pop_fecha_proceso'] = $fechaProceso->format('Y-m-d');
		}

		$tblPrpOrdenPago->update($datosUpdateOrdenPago, ['conditions' => 'pop_id = ?', 'bind' => [$_POST['OP_iptIdOrdenPago']]]);

		//registrar suceso
		global $scs;
		$scs->registrarSuceso(PROC_PROGRAMACION_ORDEN_PAGO, $_POST['CD_iptIdCargo'], HITO_DOCUMENTO_CARGO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosUpdateOrdenPago);

		echo json_encode(['status' => 2]);
		exit();
	}

	public function vistaDocumento()
	{
		echo Documentos_Fe_Wgt_VistaDocumento::render($_POST['idDocumento']);
	}
}
