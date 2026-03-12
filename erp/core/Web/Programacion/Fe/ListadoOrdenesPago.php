<?php

class Programacion_Fe_ListadoOrdenesPago
{
	public function render()
	{
		if (!bmgLogged(FE_USER_SESSION)) {
			bmgRedirect('/main/login');
		}

		$tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();

		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_ORDENES_PAGO);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_ORDENES_PAGO);
		}

		$listadoOrdenesPagoPendientes = $tblPrpOrdenPago->getListadoOrdenesPagoPendientes($_SESSION[FE_USER_SESSION]['usu_id']);

		$listaTipo = $_SESSION['mod_programacion']['listado_ordenes_pago']['lista_tipo'];

		if ($listaTipo == '') {
			$listaTipo = 1;
		}

		if ($listaTipo == 1) {
			$strParams = $_SESSION['mod_programacion']['listado_ordenes_pago']['filters'];
		} elseif ($listaTipo == 2) {
			$strParams = $_SESSION['mod_programacion']['listado_ordenes_pago_detalle']['filters'];
		}

		if ($strParams != '') {
			$objParams = json_decode($strParams);

			if (is_object($objParams[0])) {
				if ($objParams[0]->page != '') {
					$params['page'] = $objParams[0]->page;
				}

				if ($objParams[0]->sort != '') {
					$params['sort'] = json_encode($objParams[0]->sort);
				}

				if ($objParams[0]->filter != '') {
					$params['filter'] = json_encode($objParams[0]->filter);
				}
			}
		}

		$volt = new Volt();

		$volt->listaTipo = $listaTipo;
		$volt->params = $params;
		$volt->listadoOrdenesPagoPendientes = json_encode($listadoOrdenesPagoPendientes);
		$volt->tipoUsuario = $tipoUsuario;
		$volt->usuario = $_SESSION[FE_USER_SESSION]['usu_id'];

		if ($listaTipo == 1) {
			sendJson($volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'listado_ordenes_pago.tpl'));
		} elseif ($listaTipo == 2) {
			sendJson($volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'listado_ordenes_pago_detalle.tpl'));
		}
	}
}
