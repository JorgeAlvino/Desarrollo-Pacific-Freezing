<?php

class Programacion_Fe_ListadoCuentasBancarias
{
	public function render()
	{
		if (!bmgLogged(FE_USER_SESSION)) {
			bmgRedirect('/main/login');
		}

		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_CUENTAS_BANCARIAS);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_CUENTAS_BANCARIAS);
		}

		$strParams = $_SESSION['mod_programacion']['listado_cuentas_bancarias']['filters'];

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

		$volt->test_the_if = true;
		$volt->params = $params;
		$volt->tipoUsuario = $tipoUsuario;

		sendJson($volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'listado_cuentas_bancarias.tpl'));
	}
}
