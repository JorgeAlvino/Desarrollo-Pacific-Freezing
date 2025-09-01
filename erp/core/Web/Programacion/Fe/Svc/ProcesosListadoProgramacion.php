<?php

class Programacion_Fe_Svc_ProcesosListadoProgramacion
{
	public function listadoProgramacion()
	{
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_programacion']['listado_programacion']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
		$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();

		$rsPrpProgramacion = $tblPrpProgramacion->getProgramacion($params);

		$listaProgramacion = [];

		if (count($rsPrpProgramacion['rs']) > 0) {
			foreach ($rsPrpProgramacion['rs'] as $item) {
				$tool = '<a id="tool' . $item['prg_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">expand_more</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['prg_id'] . '">';

				$tool .= '<li class="mdl-menu__item"><a class="LG_lnkVerProgramacion" data-idprogramacion="' . $item['prg_id'] . '" href="#programacion/listado-programacion-detalle/' . $item['prg_id'] . '"><i class="material-icons">assignment</i> <span>Ver programación</span></a></li>';

				$tool .= '</ul>';

				switch ($item['prg_estado']) {
					case DCN_DOCUMENTO_PROGRAMACION_ID_REGISTRADO:
						$estado = DCN_DOCUMENTO_PROGRAMACION_FORMAT_REGISTRADO;
						$tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_PROGRAMACION_FORMAT_REGISTRADO . '</p></div> ';
						break;
					case DCN_DOCUMENTO_PROGRAMACION_ID_EN_PROCESO:
						$estado = DCN_DOCUMENTO_PROGRAMACION_FORMAT_EN_PROCESO;
						$tplEstado = '<div class="mdl-status-box mdl-color-mustard-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_PROGRAMACION_FORMAT_EN_PROCESO . '</p></div> ';
						break;
					case DCN_DOCUMENTO_PROGRAMACION_ID_COMPLETADO:
						$estado = DCN_DOCUMENTO_PROGRAMACION_FORMAT_COMPLETADO;
						$tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_PROGRAMACION_FORMAT_COMPLETADO . '</p></div> ';
						break;
					default:
						$estado = DCN_DOCUMENTO_PROGRAMACION_FORMAT_REGISTRADO;
						$tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . DCN_DOCUMENTO_PROGRAMACION_FORMAT_REGISTRADO . '</p></div> ';
						break;
				}

				$listaProgramacion[] = [
					'id_programacion'			=> $item['prg_id'],
					'tool'						=> $tool,
					'periodo'					=> $item['prg_periodo'],
					'semana'					=> $item['prg_semana'],
					'empresa'					=> $item['emp_abreviatura'],
					'estado'					=> $estado,
					'tpl_estado'				=> $tplEstado,
					'id_estado'					=> $item['prg_estado'],
					'numero_total'				=> $item['numero_total'],
					'numero_soles'				=> $item['numero_soles'],
					'numero_soles_pendientes'	=> $item['numero_soles_pendientes'],
					'numero_soles_pagados'		=> $item['numero_soles_pagados'],
					'numero_dolares'			=> $item['numero_dolares'],
					'numero_dolares_pendientes'	=> $item['numero_dolares_pendientes'],
					'numero_dolares_pagados'	=> $item['numero_dolares_pagados'],
					'f_registro'				=> $item['prg_fecha_registro'],
					'h_registro'				=> $item['prg_hora_registro']
				];
			}
		}

		$programacionFueraFecha = $tblPrpProgramacion->getProgramacionFueraFecha();
		$tool = '
			<a id="tool' . $programacionFueraFecha['prg_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
				<i class="material-icons">expand_more</i>
			</a>
			<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $programacionFueraFecha['prg_id'] . '">
				<li class="mdl-menu__item">
					<a class="LG_lnkVerProgramacion" data-idprogramacion="' . $programacionFueraFecha['prg_id'] . '" href="#programacion/listado-programacion-detalle/' . $programacionFueraFecha['prg_id'] . '">
						<i class="material-icons">assignment</i> <span>Ver programación</span>
					</a>
				</li>
			</ul>';
		$estado = 'FUERA FECHA';
		$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
		$dataProgramacionFueraFecha = [[
			'id_programacion'			=> 'X',
			'tool'						=> $tool,
			'periodo'					=> 'XXXX',
			'semana'					=> 'XX',
			'empresa'					=> $programacionFueraFecha['emp_abreviatura'],
			'estado'					=> $estado,
			'tpl_estado'				=> $tplEstado,
			'id_estado'					=> $programacionFueraFecha['prg_estado'],
			'numero_total'				=> $programacionFueraFecha['numero_total'],
			'numero_soles'				=> $programacionFueraFecha['numero_soles'],
			'numero_soles_pendientes'	=> $programacionFueraFecha['numero_soles_pendientes'],
			'numero_soles_pagados'		=> $programacionFueraFecha['numero_soles_pagados'],
			'numero_dolares'			=> $programacionFueraFecha['numero_dolares'],
			'numero_dolares_pendientes'	=> $programacionFueraFecha['numero_dolares_pendientes'],
			'numero_dolares_pagados'	=> $programacionFueraFecha['numero_dolares_pagados'],
			'f_registro'				=> $programacionFueraFecha['prg_fecha_registro'],
			'h_registro'				=> $programacionFueraFecha['prg_hora_registro']
		]];

		$listaProgramacion = array_merge($dataProgramacionFueraFecha, $listaProgramacion);

		$response = ['data' => $listaProgramacion, 'count' => $rsPrpProgramacion['total']];

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function listadoProgramacionDetalle()
	{
		$callback = $_GET['callback'];
		$idProgramacion = $_POST['idProgramacion'];

		$tblPrgProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();

		$rsPrgProgramacionDetalle = $tblPrgProgramacionDetalle->getListaDocumentosDetalle([], $idProgramacion);

		$listadoDetalle = [];

		foreach ($rsPrgProgramacionDetalle['rs'] as $item) {
			switch ($item['dpd_estado']) {
				case DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_INGRESADO:
					$estado = DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_INGRESADO;
					break;
				case DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_APROBADO:
					$estado = DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_APROBADO;
					break;
				case DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_PROCESADO:
					$estado = DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_PROCESADO;
					break;
				case DCN_DOCUMENTO_PROGRAMACION_ITEM_ID_RECHAZADO:
					$estado = DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_RECHAZADO;
					break;
				default:
					$estado = DCN_DOCUMENTO_PROGRAMACION_ITEM_FORMAT_INGRESADO;
					break;
			}

			$listadoDetalle[] =	[
				'id_documento'		=> $item['dcu_id'],
				'tool'				=> $tool,
				'serie'				=> $item['dcu_serie'],
				'codigo'			=> $item['dcu_numero'],
				'empresa'			=> ucwords(mb_strtolower($item['emp_nombre'])),
				'area'				=> ucwords(mb_strtolower($item['ema_area'])),
				'localidad'			=> ucwords(mb_strtolower($item['loc_nombre'])),
				'f_registro'		=> $item['dcu_fecha_registro'],
				'h_registro'		=> $item['dcu_hora_registro'],
				'estado'			=> $estado,
				'id_estado'			=> $item['dpd_estado'],
				'ruc_dni'			=> $item['dcu_rte_numero'],
				'persona'			=> ucwords(mb_strtolower($item['dcu_rte_nombre'])),
				'moneda'			=> $item['tim_simbolo'],
				'importe_pagar'		=> $item['dpd_monto_pago'],
				'importe_neto'		=> $item['dcu_importe_neto'],
				'importe_pagado'	=> $item['dcu_importe_neto_pagado']
			];
		}

		$response = ['data' => $listadoDetalle, 'count' => $rsDcnProgramacionDetalle['total']];

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function  prepararProgramacionDocumento()
	{
		echo (new Programacion_Fe_Wgt_ContenidoPrepararProgramacionDocumento())->render();
	}

	public function registrarItemProgramacion()
	{
		header('Content-Type: application/json');

		if ($_POST['PD_iptIdDocumento'] == '') {
			$error['PD_iptIdDocumento'] = 'No esta definido el documento';
		}

		if ($_POST['PD_iptSemana'] == '0') {
			$error['PD_iptSemana'] = 'Seleccione la semana correspondiente';
		}

		if ($_POST['PD_iptAplicarAdelanto'] == 1) {
			if ($_POST['PD_iptMontoPorcentaje'] == '') {
				$error['PD_iptMontoPorcentaje'] = 'Ingrese un monto';
			}
		}

		if (count($error) > 0) {
			echo json_encode(['status' => STATUS_FAIL, 'error' => $error]);
			exit();
		}

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
		$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();
		$tblPeriodo = new Main_Ds_Periodo();

		$rsPeriodo = $tblPeriodo->getPeriodoActual();

		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['PD_iptIdDocumento']]);

		if ($rsDcnDocumento !== FALSE) {
			$rsPrpProgramacion = $tblPrpProgramacion->getsetProgramacionEmpresaPeriodoSemana($rsDcnDocumento['dcu_emp_id'], $rsPeriodo['prd_id'], $_POST['PD_iptSemana']);

			if ($rsPrpProgramacion !== FALSE) {
				$fechaRegistro = new DateTime();

				$datosItemProgramacion =	[
					'pgd_prg_id'			=> $rsPrpProgramacion['prg_id'],
					'pgd_dcu_id'			=> $_POST['PD_iptIdDocumento'],
					'pgd_prd_id'			=> $rsPeriodo['prd_id'],
					'pgd_pdi_id'			=> $_POST['PD_iptSemana'],
					'pgd_fecha_registro'	=> $fechaRegistro->format('Y-m-d'),
					'pgd_hora_registro'		=> $fechaRegistro->format('H:i:s'),
					'pgd_usu_id_creador'	=> $_SESSION[FE_USER_SESSION]['usu_id'],
					'pgd_prs_id_creador'	=> $_SESSION[FE_USER_SESSION]['usu_prs_id'],
					'pgd_anotacion'			=> $_POST['PD_iptAnotacion']
				];

				if ($_POST['PD_iptAplicarAdelanto'] == 1) {
					$datosItemProgramacion['pgd_es_adelanto'] = 1;
					$datosItemProgramacion['pgd_forma_adelanto'] = $_POST['PD_iptFormaAdelanto'];

					if ($_POST['PD_iptFormaAdelanto'] == 1) {
						$montoPago = $_POST['PD_iptMontoPorcentaje'];
					} else {
						$montoPago = bmgToDecimal(($_POST['PD_iptMontoPorcentaje'] / 100) * ($rsDcnDocumento['dcu_importe_neto'] - $rsDcnDocumento['dcu_importe_neto_pagado']), 2);

						$datosItemProgramacion['pgd_porcentaje'] = $_POST['PD_iptMontoPorcentaje'];
					}
				} else {
					$montoPago = $rsDcnDocumento['dcu_importe_neto'] - $rsDcnDocumento['dcu_importe_neto_pagado'];
				}

				$datosItemProgramacion['pgd_monto_pago'] = $montoPago;

				$idItemDetalle = $tblPrpProgramacionDetalle->insert($datosItemProgramacion);

				if ($idItemDetalle !== FALSE) {
					$tblDcnDocumento->cambiarEstado($rsDcnDocumento['dcu_id'], DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO);
				}

				echo json_encode(['status' => STATUS_OK]);
				exit();
			}
		}

		echo json_encode(['status' => STATUS_FAIL, 'error' => ['PD_iptGeneral' => 'Error general: no esta definido el documento a programar']]);
		exit();
	}

	public function programarDocumento()
	{
		header('Content-Type: application/json');

		$idDocumento = $_POST['idDocumento'];

		if ($idDocumento != '') {
			$tblProgramacion = new Documentos_Ds_DcnProgramacion();

			// Asignar el documento a la programación correspondiente segun su fecha de vencimiento
			if ($tblProgramacion->asignarDocumentoProgramacion($idDocumento)) {
				$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

				$tblDcnDocumento->cambiarEstado($idDocumento, DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO);
			}
		}

		echo json_encode(['status' => STATUS_OK]);
	}
}
