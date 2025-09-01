<?php

class Main_Fe_Wgt_MenuPrincipal
{
	public function render()
	{
		$rsPersona = $_SESSION[FE_USER_SESSION]['__persona'];
		$rsPersonaEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa'];
		$rsPersonaEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo'];
		$rsPersonaEmpresaOrganizacion = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion'];
		$rsPersonaEmpresaOrganizacionEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo'];
		$rsPersonaEmpresaArea = $_SESSION[FE_USER_SESSION]['__persona_empresa_area'];
		$rsPersonaEmpresaCargo = $_SESSION[FE_USER_SESSION]['__persona_empresa_cargo'];

		if (count($rsPersona) > 0) {
			$rsPersona['prs_nombres'] = ucwords(mb_strtolower($rsPersona['prs_nombres']));
			$rsPersona['prs_apellido_paterno'] = ucwords(mb_strtolower($rsPersona['prs_apellido_paterno']));
		}

		if (count($rsPersonaEmpresaArea) > 0) {
			$rsPersonaEmpresaArea['ema_area'] = ucwords(mb_strtolower($rsPersonaEmpresaArea['ema_area']));
		}

		if (count($rsPersonaEmpresaCargo) > 0) {
			$rsPersonaEmpresaCargo['emc_cargo'] = ucwords(mb_strtolower($rsPersonaEmpresaCargo['emc_cargo']));
		}

		$rsUsuario = (new Usuarios_Ds_Usuario())->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
			$rsModulos = $tblUsuarioModulo->getListaUsuarioModulosActivos($_SESSION[FE_USER_SESSION]['usu_id']);

			$moduloOrdenado = array();
			$auditoria = null;
			foreach ($rsModulos as $key => $modulo) {
				if ($modulo['mod_id'] == 52) { //Módulo auditoría
					$auditoria = $modulo;
				} else {
					array_push($moduloOrdenado, $modulo);
				}
			}

			if ($auditoria != null) {
				$rsModulos = array_merge(array($auditoria), $moduloOrdenado);
			} else {
				$rsModulos = $moduloOrdenado;
			}
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$rsModulos = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getListaUsuarioModulosActivos($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']);
		}

		$baseURL = '#';

		$volt = new Volt();
		$volt->baseURL = $baseURL;

		$volt->persona = $rsPersona;
		$volt->personaEmpresa = $rsPersonaEmpresa;
		$volt->personaEmpresaEntornoTrabajo = $rsPersonaEmpresaEntornoTrabajo;
		$volt->personaEmpresaOrganizacion = $rsPersonaEmpresaOrganizacion;
		$volt->personaEmpresaOrganizacionEntornoTrabajo = $rsPersonaEmpresaOrganizacionEntornoTrabajo;
		$volt->rsPersonaEmpresaArea = $rsPersonaEmpresaArea;
		$volt->rsPersonaEmpresaCargo = $rsPersonaEmpresaCargo;
		$volt->rsModulos = $rsModulos;

		return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_menu_principal.tpl');
	}
}
