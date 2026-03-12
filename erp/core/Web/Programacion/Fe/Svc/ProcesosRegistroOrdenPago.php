<?php

class Programacion_Fe_Svc_ProcesosRegistroOrdenPago
{

	private $table;

	protected function selectTable($table, $datos){

        $listTable = [
          'DestinatarioCuenta' => new Documentos_Ds_DcnDestinatarioCuenta(),
		  'Localidad' => new Main_Ds_Localidad(),
		  'EmpresaOrganizacion' => new Empresas_Ds_EmpresaOrganizacion(),
		  'PeriodoIso' => new Main_Ds_PeriodoSemanaIso(),
		  'TipoPago' => new Programacion_Ds_PrpTipoPago(),
		  'FormaPago' => new Programacion_Ds_PrpFormaPago(),
		  'TipoMoneda' => new Facturacion_Ds_FctTipoMoneda(),
		  'TipoProceso' => new Programacion_Ds_PrpTipoProceso(),
		  'ProgramacionDetalle' => new Programacion_Ds_PrpProgramacionDetalle(),
        ];

        if (array_key_exists($table, $listTable)) {
            $this->table = $listTable[$table];
        } else {
            http_response_code(400);
            echo json_encode(['status' => 1, 'error' => 'Table no reconocida: ' . $table]);
            exit();
        }

        return $datos;

    }

	public function ListadoDatos(){
		
		header('Content-Type: application/json');
			
		$callback = $_GET['callback'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
           $datos = $_POST;
        } elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET)) {
           $datos = $_GET;
        } else {
            echo json_encode(['status' => 1, 'error' => 'No se recibieron datos o el método no es POST/GET.']);
            exit();
        }

        $this->selectTable(($_POST['table']) ? $_POST['table'] : $_GET['table'], '');
		
		$rsListado = $this->table->Listado($datos, $_GET['q']);

		if($_GET['q']){

			echo json_encode(['data' => $rsListado['rs'], 'count' => $rsListado['total'] ]);
			exit();

		}
			
		echo $callback . '(' . json_encode(['data' => $rsListado['rs'], 'count' => $rsListado['total'] ]) . ')';
		
	}



	public function listadoPagosRegistrados()
	{
		echo (new Programacion_Fe_Wgt_ListadoPagosParaOrdenPago())->render();
	}

	public function contenidoAgregarCuentaBancaria()
	{
		echo (new Programacion_Fe_Wgt_ContenidoAgregarCuentaBancaria())->render();
	}

	public function contenidoBuscarCuentaBancaria()
	{
		echo (new Programacion_Fe_Wgt_ContenidoBuscarCuentaBancaria())->render();
	}

	public function listaPagosPendientes()
	{
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_programacion']['ordenes_pago_listado_pagos_pendientes']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();

		$rsPagosPendientes = $tblPrpOrdenPago->getPagosPendientes($params);

		$listaPagosPendientes = [];

		if (count($rsPagosPendientes['rs']) > 0) {
			foreach ($rsPagosPendientes['rs'] as $key => $item) {
				if ($item['dcc_id']) { // ES UNA CUOTA
					$semanaPago = $item['pdi_numero_cuota'];
					$numeroCuota = $item['dcc_numero'];
				} else {

					$semanaPago = $item['_do_pdi_numero'];
					$numeroCuota = '- - -';
				}

				if ($item['drc_por_defecto'] == 1) { // SI EL PROVEEDOR TIENE UNA CUENTA POR DEFECTO
					$banco = $item['efi_abreviacion'];
					$tipoCuenta = $item['tcu_abreviatura'];
				} else {
					if ($item['dcc_id'] != '') { // ES UNA CUOTA
						$banco = $item['efi_abreviacion_cuota'];
						$tipoCuenta = $item['tcu_abreviatura_cuota'];
					} else {
						$banco = $item['efi_abreviacion'];
						$tipoCuenta = $item['tcu_abreviatura'];
					}
				}
				if ($item['pgd_op_id'] != '') {
					$idOrPago = $item['pgd_op_id'];
				} else {
					$idOrPago = '- - -';
				}

				$tplBanco = $banco . '
					<i class="material-icons action-icon ROP_btnEditarCuenta" role="button" data-id="' . $item['dcu_id'] . '" title="Editar banco">edit</i>
				';

				$listaPagosPendientes[$key] =	[
					'id_pago' 				=> $item['pgd_id'],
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
					//'importe' 				=> $item['tim_simbolo'] . ' ' . $item['pgd_monto_pago'],
					'importe' 				=> $item['tim_simbolo'] . ' ' . $item['op_importe'],
					'banco' 				=> $banco,
					'tpl_banco'				=> $tplBanco,
					'tipo_cuenta'			=> $tipoCuenta,
					'semana'				=> $semanaPago,
					'area' 					=> ucwords(mb_strtolower($item['ema_area'])),
					'localidad' 			=> ucwords(mb_strtolower($item['loc_nombre'])),
					'es_adelanto' 			=> 'No',
					'f_registro' 			=> $item['pgd_fecha_registro'],
					'h_registro' 			=> $item['pgd_hora_registro'],
					//agregado para n.modulo
					'id_or_pago'			=> $idOrPago,
					'doc_bloqueo'			=> $item['dcu_bloqueo'],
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
                            $listaPagosPendientes[$key]['importe_nc'] += $rsNota['dcu_importe_aplicado'];
                        }

                        if (in_array($rsNota['dcu_tdo_id'], [17, 18])) { // 17: nota de debito electronico | 18: nota de debito manual

                            $item['dcu_importe_neto'] -= $rsNota['dcu_importe_aplicado'];

                            $listaPagosPendientes[$key]['importe_nd'] += $rsNota['dcu_importe_aplicado'];
                            
                        }

                    }

                    $listaPagosPendientes[$key]['importe_neto'] = $item['tim_simbolo'] . ' ' . $item['dcu_importe_neto'];
                    $listaPagosPendientes[$key]['importe_nc'] = $item['tim_simbolo'] . ' ' . $listaPagosPendientes[$key]['importe_nc'];
                    $listaPagosPendientes[$key]['importe_nd'] = $item['tim_simbolo'] . ' ' . $listaPagosPendientes[$key]['importe_nd'];

                }
			}
		}

		$response = ['data' => $listaPagosPendientes, 'count' => $rsPagosPendientes['total']];

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function listaPagosOrdenPagoPrepare()
	{
		$callback = $_GET['callback'];

		$tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();

		$rsPagosPrepare = $tblPrpOrdenPago->getPagosPrepare($_SESSION['_preparePagosOrdenPago']['detalle'], $params);

		$listaPagosPrepare = array();

		if (count($rsPagosPrepare['rs']) > 0) {
			foreach ($rsPagosPrepare['rs'] as $item) {
				if ($item['dcc_id'] != '') // ES UNA CUOTA
				{
					$semanaPago = $item['pdi_numero_cuota'];
					$numeroCuota = $item['dcc_numero'];
				} else {
					$semanaPago = $item['pdi_numero'];
					$numeroCuota = '- - -';
				}

				if ($item['drc_por_defecto'] == 1) // SI EL PROVEEDOR TIENE UNA CUENTA POR DEFECTO
				{
					$banco = $item['efi_abreviacion'];
					$tipoCuenta = $item['tcu_abreviatura'];
				} else {
					if ($item['dcc_id'] != '') // ES UNA CUOTA
					{
						$banco = $item['efi_abreviacion_cuota'];
						$tipoCuenta = $item['tcu_abreviatura_cuota'];
					} else {
						$banco = $item['efi_abreviacion'];
						$tipoCuenta = $item['tcu_abreviatura'];
					}
				}
				if ($item['pgd_op_id'] != '') {
					$idOrPago = $item['pgd_op_id'];
				} else {
					$idOrPago = '- - -';
				}


				$tool = '<a id="tool' . $item['pgd_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['pgd_id'] . '">';

				$tool .= '<li class="mdl-menu__item"><a class="OP_linkVistaPago" data-idpago="' . $item['pgd_id'] . '" href="#"><i class="material-icons">assignment</i> <span>Vista rápida</span></a></li>';
				$tool .= '<li class="mdl-menu__item"><a class="OP_linkQuitarPago" data-idpago="' . $item['pgd_id'] . '" href="#"><i class="material-icons">remove_circle</i> <span>Quitar pago</span></a></li>';

				$tool .= '</ul>';

				$listaPagosPrepare[] =	[
					'id_pago' 			=> $item['pgd_id'],
					'tool' 				=> $tool,
					'tipo_documento' 	=> $item['tdo_nombre'],
					'fondo_codigo' 		=> $item['fon_codigo'],
					'f_vencimiento' 	=> $item['dcu_fecha_vencimiento'],
					'nombre_proveedor'	=> ucwords(mb_strtolower($item['dcu_rte_nombre'])),
					'codigo_proveedor' 	=> $item['dcu_rte_numero'],
					'serie_documento' 	=> $item['dcu_serie'],
					'numero_documento' 	=> $item['dcu_numero'],
					'numero_cuota' 		=> $numeroCuota,
					'tipo_pago'			=> $item['ptp_nombre'],
					'forma_pago'		=> $item['pfp_nombre'],
					'tipo_moneda'		=> $item['tim_codigo'],
					//'importe' 			=> $item['tim_simbolo'] . ' ' . $item['pgd_monto_pago'],
					'importe' 			=> $item['tim_simbolo'] . ' ' . $item['op_importe'],
					'banco' 			=> $banco,
					'tipo_cuenta'		=> $tipoCuenta,
					'semana'			=> $semanaPago,
					'area' 				=> ucwords(mb_strtolower($item['ema_area'])),
					'localidad' 		=> ucwords(mb_strtolower($item['loc_nombre'])),
					'es_adelanto' 		=> 'No',
					'f_registro' 		=> $item['pgd_fecha_registro'],
					'h_registro' 		=> $item['pgd_hora_registro'],
					//agregado para n.modulo
					'id_or_pago'			=> $idOrPago,
				];
			}
		}

		$response = ['data' => $listaPagosPrepare, 'count' => $rsPagosPrepare['total']];

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function agregarPagoOrdenPago()
	{
		header('Content-Type: application/json');

		if ($_POST['OP_iptIdsPagos'] == '') {
			$error['OP_iptIdsPagos'] = 'Seleccione al menos un opcion de la lista';
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();

		$listaIds = explode(',', $_POST['OP_iptIdsPagos']);

		$listaPagosOrdenPago = $_SESSION['_preparePagosOrdenPago']['detalle'];

		foreach ($listaIds as $id) {
			$idExiste = false;

			foreach ($listaPagosOrdenPago as $item) {
				if ($id == $item) {
					$idExiste = true;
				}
			}

			if (!$idExiste) {
				$_SESSION['_preparePagosOrdenPago']['detalle'][] = $id;

				$tblPrpProgramacionDetalle->cambiarSituacion($id, 2); // Está en proceso
				// Control de usuario
			}
		}

		echo json_encode(['status' => 2]);
		exit();
	}

	public function quitarPagoOrdenPago()
	{
		if ($_POST['idPago'] != '') {
			foreach ($_SESSION['_preparePagosOrdenPago']['detalle'] as $key => $value) {
				if ($_POST['idPago'] == $value) {
					unset($_SESSION['_preparePagosOrdenPago']['detalle'][$key]);
				}
			}

			$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();

			$tblPrpProgramacionDetalle->cambiarSituacion($_POST['idPago'], 1); // Fuera orden de pago
		}
	}

	public function guardarOrdenPago()
	{
		header('Content-Type: application/json');
		
		$datos = json_decode($_POST['datos']);

		$data = [];

		foreach ($datos as $item) {
			$data[$item->name] = $item->value;
		}

		$tblPeriodo = new Main_Ds_Periodo();
		$tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();

		$rsPeriodo = $tblPeriodo->getPeriodoActual();
		$correlativo = $tblPrpOrdenPago->getCorrelativo($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']);
		
		$codigoOrdenPago = $rsPeriodo['prd_periodo'] . '-' . str_pad((int)$correlativo + 1, 8, "0", STR_PAD_LEFT);
		$fechaRegistro = new DateTime();
		$fechaProceso = DateTime::createFromFormat('d/m/Y', $_POST['OP_iptFechaProceso']);

		$datosOrdenPago = [
			'pop_prd_id' 					=> $rsPeriodo['prd_id'],
			'pop_pdi_id' 					=> $data['semana_orden'],
			'pop_correlativo' 				=> (int)$correlativo + 1,
			'pop_codigo' 					=> $codigoOrdenPago,
			'pop_emp_id' 					=> $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
			'pop_loc_id' 					=> $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],
			'pop_ptp_id' 					=> $data['tipo_pago'],
			'pop_pfp_id' 					=> $data['forma_pago'],
			'pop_efi_id' 					=> $data['entidad_financiera'],
			'pop_tim_id' 					=> $data['tipo_moneda'],
			'pop_ddc_id' 					=> $data['cuenta_debito'],
			'pop_comentario' 				=> $data['comentario'],
			'pop_fecha_registro' 			=> $fechaRegistro->format('Y-m-d'),
			'pop_hora_registro' 			=> $fechaRegistro->format('H:i:s'),
			'pop_usu_id_creador' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
			'pop_prs_id_creador' 			=> $_SESSION[FE_USER_SESSION]['usu_prs_id'],
			'pop_estado' 					=> 0,
			'pop_tip_id'					=> $data['tipo_proceso'],
			'pop_hora_proceso'				=> isset($data['hora_proceso']) ? $data['hora_proceso'] : null,
			'pop_fecha_proceso'				=> isset($data['fecha_proceso']) ? DateTime::createFromFormat('d/m/Y', $data['fecha_proceso'])->format('Y-m-d') : null,	
		];

		// if ($_POST['OP_iptTipoProceso'] == 2) // Si es hora
		// {
		// 	$datosOrdenPago['pop_hora_proceso'] = $_POST['OP_iptHoraProceso'];
		// } elseif ($_POST['OP_iptTipoProceso'] == 3) // Si es fecha
		// {
		// 	$datosOrdenPago['pop_fecha_proceso'] = $fechaProceso->format('Y-m-d');
		// }

		$idOrdenPago = $tblPrpOrdenPago->insert($datosOrdenPago);
		
		// try {
		// 	//Completar tarea de registrado
        //     $tblTarea = new Tareas_Ds_Tarea();
		// 	$tblTarea->crearTarea($idOrdenPago,'', HITO_PROGRAMACION_ORDEN_PAGO_REGISTRADO, MOD_SUB_ORDENES_PAGO);

		// 	var_dump('id');
		// 	exit();
        // } catch (\Throwable $th) {
		// 	$fd = fopen(DOC_ROOT . DS . 'tarea.log', "a");	
		// 	$str = $th->getMessage();
		// 	fwrite($fd, $th->getMessage() . "\n\n");
		// 	fclose($fd);
        	
        // }

		if ($idOrdenPago !== FALSE) {
			global $scs;

			$tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();

			//registro de suceso
			$scs->registrarSuceso(PROC_PROGRAMACION_ORDEN_PAGO, $idOrdenPago, HITO_PROGRAMACION_ORDEN_PAGO_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosOrdenPago);

			$tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();

			foreach ($data['pagos'] as $item) {
				$datosOrdenPagoDetalle = [
					'ppd_pop_id' 					=> $idOrdenPago,
					'ppd_pgd_id' 					=> $item,
					'ppd_fecha_registro' 			=> $fechaRegistro->format('Y-m-d'),
					'ppd_hora_registro' 			=> $fechaRegistro->format('H:i:s'),
					'ppd_usu_id_creador' 			=> $_SESSION[FE_USER_SESSION]['usu_id'],
					'ppd_prs_id_creador' 			=> $_SESSION[FE_USER_SESSION]['usu_prs_id'],
					'ppd_estado' 					=> 0
				];

				$idOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->insert($datosOrdenPagoDetalle);

				if ($idOrdenPagoDetalle !== FALSE) {
					// Cambiar de situación del pago
					$tblPrpProgramacionDetalle->cambiarSituacion($item, DCN_DOCUMENTO_PROGRAMACION_ITEM_SITUACION_DENTRO_ORDEN_PAGO); // Está dentro de orden pago

					// Registro de suceso
					$scs->registrarSuceso(PROC_PROGRAMACION_ORDEN_PAGO_DETALLE, $idOrdenPagoDetalle, HITO_PROGRAMACION_ORDEN_PAGO_ITEM_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosOrdenPagoDetalle);
				}
			}
		}

		$response = array('status' => 2);

		echo json_encode($response);

		exit();
	}

	public function agregarCuentaDebito()
	{
		header('Content-Type: application/json');

		if ($_POST['OP_iptIdEmpresa'] == '') {
			$error['OP_iptIdEmpresa'] = 'Empresa no definida';
		}

		if ($_POST['OP_iptLocalidad'] == '0') {
			$error['OP_iptLocalidad'] = 'Seleccione una localidad';
		}

		if ($_POST['OP_iptEntidadFinanciera'] == '0') {
			$error['OP_iptEntidadFinanciera'] = 'Seleccione una entidad financiera';
		}

		if ($_POST['OP_iptTipoCuenta'] == '0') {
			$error['OP_iptTipoCuenta'] = 'Seleccione un tipo de cuenta';
		}

		if ($_POST['OP_iptTipoMoneda'] == '0') {
			$error['OP_iptTipoMoneda'] = 'Seleccione un tipo de moneda';
		}

		if ($_POST['OP_iptNumeroCuenta'] == '') {
			$error['OP_iptNumeroCuenta'] = 'Ingrese un numero de cuenta';
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$tblDcnDestinatarioCuenta = new Documentos_Ds_DcnDestinatarioCuenta();

		$datosDestinatarioCuenta = [
			'ddc_emp_id' 				=> $_POST['OP_iptIdEmpresa'],
			'ddc_loc_id' 				=> $_POST['OP_iptLocalidad'],
			'ddc_efi_id' 				=> $_POST['OP_iptEntidadFinanciera'],
			'ddc_tcu_id' 				=> $_POST['OP_iptTipoCuenta'],
			'ddc_tim_id' 				=> $_POST['OP_iptTipoMoneda'],
			'ddc_numero_cuenta' => $_POST['OP_iptNumeroCuenta'],
			'ddc_codigo_cuenta_interbancaria' => $_POST['OP_iptCodigoCuentaInterbancaria'],
			'ddc_observacion' 	=> $_POST['OP_iptObservacion']
		];

		$tblDcnDestinatarioCuenta->insert($datosDestinatarioCuenta);

		echo json_encode(['status' => 2]);
		exit();
	}

	public function listadoCuentaBancariaAsignada()
	{
		if ($_POST['idCuenta'] != '') {
			echo Programacion_Fe_Wgt_ContenidoCuentaBancariaAsignada::render($_POST['idCuenta']);
		}
	}

	public function jsonLocalidades()
	{
		header('Content-Type: application/json');

		$jsonEstado[] = ['id' => '1', 'name' => 'Lima'];
		$jsonEstado[] = ['id' => '2', 'name' => 'Paita'];
		$jsonEstado[] = ['id' => '3', 'name' => 'Sullana'];
		$jsonEstado[] = ['id' => '4', 'name' => 'Chalacala'];

		echo json_encode($jsonEstado);
	}

	public function jsonTiposPago()
	{
		header('Content-Type: application/json');

		$jsonEstado[] = ['id' => '1', 'name' => 'Contado'];
		$jsonEstado[] = ['id' => '2', 'name' => 'Crédito'];

		echo json_encode($jsonEstado);
	}

	public function jsonFormasPago()
	{
		header('Content-Type: application/json');

		$jsonEstado[] = ['id' => '1', 'name' => 'Efectivo'];
		$jsonEstado[] = ['id' => '2', 'name' => 'Transferencia'];
		$jsonEstado[] = ['id' => '3', 'name' => 'Cheque'];

		echo json_encode($jsonEstado);
	}

	public function jsonMonedas()
	{
		header('Content-Type: application/json');

		$jsonEstado[] = ['id' => '1', 'name' => 'PEN'];
		$jsonEstado[] = ['id' => '2', 'name' => 'USD'];

		echo json_encode($jsonEstado);
	}
}
