<?php

class Programacion_Fe_Svc_ProcesosListadoCuentasBancarias
{
	public function  contenidoAgregarCuentaBancariaRemitente()
	{
		echo (new Programacion_Fe_Wgt_ContenidoAgregarCuentaBancariaRemitente())->render();
	}

	public function  contenidoEditarCuentaBancaria()
	{
		echo (new Programacion_Fe_Wgt_ContenidoEditarCuentaBancaria())->render();
	}

	public function agregarCuenta()
	{
		header('Content-Type: application/json');

		$tblDcnRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();

		if (!isset($_POST['LC_iptCuentaTieneRuc'])) {
			if ($_POST['LC_iptNombreCuenta'] == '') {
				$error['LC_iptNombreCuenta'] = 'Ingrese el nombre de la cuenta';
			}
		} else {
			if ($_POST['LC_iptRuc'] == '') {
				$error['LC_iptRuc'] = 'Ingrese el ruc del proveedor';
			}
		}

		if ($_POST['LC_iptEntidadFinanciera'] == '0') {
			$error['LC_iptEntidadFinanciera'] = 'Seleccione una entidad';
		} else {
			if (
				$_POST['LC_iptEntidadFinanciera'] == ID_BCP || $_POST['LC_iptEntidadFinanciera'] == ID_BBVA_CONTINENTAL || $_POST['LC_iptEntidadFinanciera'] == ID_CITIBANK_PERU ||
				$_POST['LC_iptEntidadFinanciera'] == ID_INTERBANK || $_POST['LC_iptEntidadFinanciera'] == ID_SCOTIABANK_PERU
			) {
				if ($_POST['LC_iptTipoCuenta'] == '0') {
					$error['LC_iptTipoCuenta'] = 'Seleccione un tipo';
				} else {
					if ($_POST['LC_iptTipoCuenta'] != '4') // Si es distinto de cuenta recaudadora
					{
						if ($_POST['LC_iptNroCuenta'] == '') {
							$error['LC_iptNroCuenta'] = 'Ingrese el numero de cuenta';
						}
					}
				}
			} else {
				if ($_POST['LC_iptCodCtaInterbancaria'] == '') {
					$error['LC_iptCodCtaInterbancaria'] = 'Ingrese un codigo de cuenta interbancario.';
				}
			}
		}

		if ($_POST['LC_iptTipoMonenda'] == '0') {
			$error['LC_iptTipoMonenda'] = 'Seleccione una tipo';
		} else {
			if ($_POST['LC_iptTipoMonenda'] == 1) // SOLES
			{
				if (isset($_POST['LC_iptRuc']) && $_POST['LC_iptCuentaPorDefecto'] == 1) {
					$validarCuentaDefectoSoles = $tblDcnRemitenteCuenta->getCuentaDefectoSolesPorRuc($_POST['LC_iptRuc']);

					if ($validarCuentaDefectoSoles['cuentas'] == 1) {
						$error['error_cuenta_por_defecto'] = 'Este proveedor ya tiene asignada una cuenta por defecto en soles.';
					}
				}
			} elseif ($_POST['LC_iptTipoMonenda'] == 2) // DÓLARES
			{
				if (isset($_POST['LC_iptRuc']) && $_POST['LC_iptCuentaPorDefecto'] == 1) {
					$validarCuentaDefectoDolares = $tblDcnRemitenteCuenta->getCuentaDefectoDolaresPorRuc($_POST['LC_iptRuc']);

					if ($validarCuentaDefectoDolares['cuentas'] == 1) {
						$error['error_cuenta_por_defecto'] = 'Este proveedor ya tiene asignada una cuenta por defecto en dolares.';
					}
				}
			}
		}

		if (count($error) > 0) {
			echo json_encode(['status' => STATUS_FAIL, 'error' => $error]);
			exit();
		}

		$datosRemitenteCuenta = [
			'drc_ws_ruc'						=> $_POST['LC_iptRuc'],
			'drc_nombre_cuenta'					=> $_POST['LC_iptNombreCuenta'],
			'drc_efi_id'						=> $_POST['LC_iptEntidadFinanciera'],
			'drc_tcu_id'						=> $_POST['LC_iptTipoCuenta'],
			'drc_tim_id'						=> $_POST['LC_iptTipoMonenda'],
			'drc_numero_cuenta' 				=> $_POST['LC_iptNroCuenta'],
			'drc_codigo_cuenta_interbancaria'	=> $_POST['LC_iptCodCtaInterbancaria'],
			'drc_observacion' 					=> $_POST['LC_iptObservacion'],
			'drc_por_defecto' 					=> $_POST['LC_iptCuentaPorDefecto']
		];

		$idRemitenteCuenta = $tblDcnRemitenteCuenta->insert($datosRemitenteCuenta);

		if ($idRemitenteCuenta !== FALSE) {
			echo json_encode(['status' => STATUS_OK]);
			exit();
		}
	}

	public function editarCuentaBancaria()
	{
		header('Content-Type: application/json');

		if ($_POST['LC_iptIdCuentaBancaria'] == '') {
			$error['LC_iptIdCuentaBancaria'] = 'Cuenta no definida';
		}

		if ($_POST['LC_iptNroCuentaEdit'] == '') {
			$error['LC_iptNroCuentaEdit'] = 'Ingrese un numero de cuenta';
		}

		if (count($error) > 0) {
			$response = ['status' => STATUS_FAIL, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$tblRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();

		$datosEditCuentaRemitente = [
			'drc_numero_cuenta' 				=> $_POST['LC_iptNroCuentaEdit'],
			'drc_codigo_cuenta_interbancaria'	=> $_POST['LC_iptCodCtaInterbancariaEdit'],
			'drc_observacion'					=> $_POST['LC_iptObservacionEdit'],
			'drc_por_defecto'					=> $_POST['LC_iptCuentaPorDefectoEdit']
		];

		$tblRemitenteCuenta->update($datosEditCuentaRemitente, ['conditions' => 'drc_id = ?', 'bind' => [$_POST['LC_iptIdCuentaBancaria']]]);

		$response = ['status' => STATUS_OK];
		echo json_encode($response);
		exit();
	}

	public function listadoCuentasBancarias()
	{
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_programacion']['listado_cuentas_bancarias']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblDcnRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();

		// Obtengo el tipo de usuario
		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_PAGOS);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_ORDENES_PAGO);
		}

		if ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
			$rsCuentasBancarias = $tblDcnRemitenteCuenta->getCuentasBancarias($params);
		}

		$listaCuentasBancarias = array();

		if (count($rsCuentasBancarias['rs']) > 0) {
			foreach ($rsCuentasBancarias['rs'] as $item) {
				$tool = '<a id="tool' . $item['drc_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['drc_id'] . '">';

				if ($item['drc_estado'] == 1) {
					$estado = 'ACTIVO';
					$tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';

					if ($tipoUsuario == ID_USUARIO_FINANCIERO || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
						$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkEditarCuenta" data-idcuenta="' . $item['drc_id'] . '"><i class="material-icons">edit</i> <span>Editar cuenta</span></a></li>';
						$tool .= '<li class="mdl-menu__item"><a href="#" class="LC_linkEliminarCuenta" data-idcuenta="' . $item['drc_id'] . '"><i class="material-icons">delete</i> <span>Eliminar cuenta</span></a></li>';
					}
				}

				$tool .= '</ul>';

				if ($item['drc_ws_ruc'] != '') {
					//$dataEmpresa = ruc($item['drc_ws_ruc']);
					$dataEmpresa = (new Api_Ruc())->get($item['drc_ws_ruc']);

					$ruc = $item['drc_ws_ruc'];
					$nombre = $dataEmpresa->razon_social;
					$nombreCuenta = '- - -';
				} else {
					$ruc = '- - -';
					$nombre = '- - -';
					$nombreCuenta = $item['drc_nombre_cuenta'];
				}

				if ($item['drc_codigo_cuenta_interbancaria'] != '') {
					$cci = $item['drc_codigo_cuenta_interbancaria'];
				} else {
					$cci = '- - -';
				}

				if ($item['drc_por_defecto'] == 1) {
					$porDefecto = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . 'SI' . '</p></div> ';
				} else {
					$porDefecto = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . 'NO' . '</p></div> ';
				}

				$listaCuentasBancarias[] =	[
					'id_cuenta' 			=> $item['drc_id'],
					'tool' 					=> $tool,
					'proveedor_ruc'			=> $ruc,
					'proveedor_nombre'		=> $nombre,
					'nombre_cuenta'			=> $nombreCuenta,
					'numero_cuenta'			=> $item['drc_numero_cuenta'],
					'cci' 					=> $cci,
					'moneda' 				=> $item['tim_codigo'],
					'tipo_cuenta'			=> $item['tcu_nombre'],
					'banco'					=> $item['efi_nombre_comercial'],
					'tpl_estado' 			=> $tplEstado,
					'tpl_por_defecto'		=> $porDefecto
				];
			}
		}

		$response = ['data' => $listaCuentasBancarias, 'count' => $rsCuentasBancarias['total']];

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function eliminarCuentaBancaria()
	{
		header('Content-Type: application/json');

		if ($_POST['idCuenta'] != '') {
			$tblDcnRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();

			$rsDcnRemitenteCuenta = $tblDcnRemitenteCuenta->getRow(['drc_id' => $_POST['idCuenta']]);

			if ($rsDcnRemitenteCuenta !== FALSE) {
				$tblDcnRemitenteCuenta->update(['drc_eliminado' => 1], ['conditions' => 'drc_id = ?', 'bind' => [$rsDcnRemitenteCuenta['drc_id']]]);
				echo json_encode(['status' => STATUS_OK]);
				exit();
			}
		}

		echo json_encode(['status' => STATUS_FAIL, 'message' => 'Error']);
		exit();
	}

	public function jsonTiposCuenta()
	{
		header('Content-Type: application/json');

		$jsonTipoCuenta[] = ['id' => '1', 'name' => 'Cuenta corriente'];
		$jsonTipoCuenta[] = ['id' => '2', 'name' => 'Cuenta de ahorros'];
		$jsonTipoCuenta[] = ['id' => '3', 'name' => 'Cuenta maestra'];
		$jsonTipoCuenta[] = ['id' => '4', 'name' => 'Cuenta recaudadora'];

		echo json_encode($jsonTipoCuenta);
	}
}
