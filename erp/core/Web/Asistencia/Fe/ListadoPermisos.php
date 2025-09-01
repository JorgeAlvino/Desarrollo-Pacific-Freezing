<?php

class Asistencia_Fe_ListadoPermisos
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $verVentanaAccion = false;
        $tipAccion = bmgPrm(2);
        $idPermiso = bmgPrm(3);

        if ($tipAccion == 'accion-permiso' && $idPermiso != '') {

            $tblUsuario = new Usuarios_Ds_Usuario();
            $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
            if ($rsUsuario['usu_nuevo_permiso'] == 0) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_PERMISOS);
            } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_PERMISOS);
            }

            if ($tipoUsuario == 3) { //cuando es Supervisor/Administrador
                $verVentanaAccion = true;
            } else {
                $tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
                $verVentanaAccion = $tblPersonaPermiso->validarAccionPersonaPermiso($idPermiso);
            }
        }

        $strParams = $_SESSION['mod_asistencia']['listado_permisos']['filters'];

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

        $volt->params = $params;
        $volt->verVentanaAccion = $verVentanaAccion;
        $volt->idPermiso = $idPermiso;
        
        
        $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 
        																						MOD_SUB_LISTADO_PERMISOS);
        																						
		$tblUsuarioTipo = new Usuarios_Ds_UsuarioTipo();
        $tipoUsuarioFormat = $tblUsuarioTipo->getRow(['ust_id' => $tipoUsuario]);
        
        $volt->SessionPermiso = $tipoUsuarioFormat['ust_nombre'];
		$volt->SessionSubModulo = 'Listado Permisos';
		$volt->SessionModulo = 'Asistencia';

        sendJson($volt->render(ASISTENCIA_FE_DIR . DS . 'tpl' . DS . 'listado_permisos.tpl'));
    }
}
