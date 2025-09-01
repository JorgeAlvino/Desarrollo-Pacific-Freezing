<?php

class Documentos_Fe_ListadoDocumentosNuevos
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $listaTipo = $_SESSION['mod_documentos']['listado_documentos_financieros_nuevo']['lista_tipo'];

        if ($listaTipo == '') {
            $listaTipo = 1;
        }

        if ($listaTipo == 1) {
            $strParams = $_SESSION['mod_documentos']['listado_documentos_financieros_nuevo']['filters'];
        } elseif ($listaTipo == 2) {
            $strParams = $_SESSION['mod_documentos']['listado_documentos_internos_nuevo']['filters'];
        } elseif ($listaTipo == 3) {
            $strParams = $_SESSION['mod_documentos']['listado_documentos_servicios_publicos_nuevo']['filters'];
        } elseif ($listaTipo == 4) {
            $strParams = $_SESSION['mod_documentos']['listado_documentos_otros_nuevo']['filters'];
        } elseif ($listaTipo == 5) {
            $strParams = $_SESSION['mod_documentos']['listado_documentos_notas_nuevo']['filters'];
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

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_nuevo_permiso'] == 0) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
        } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
            $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
        }

        $tblUsuarioTipo = new Usuarios_Ds_UsuarioTipo();
        $tipoUsuarioFormat = $tblUsuarioTipo->getRow(['ust_id' => $tipoUsuario]);

        $tblUsuario = new Usuarios_Ds_Usuario();
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        if ($rsUsuario['usu_config_list_documentos'] != '') {
            $config = json_decode($rsUsuario['usu_config_list_documentos']);
            $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['documentos'] = $deDocumentos = $config->documentos;
            $_SESSION['modulo_documentos']['listado_documentos_financieros_nuevo']['fondos'] = $deFondos = $config->fondos;
        }

        $volt = new Volt();

        $token = uniqid();
        $volt->token = $token;

        $volt->test_the_if = true;
        $volt->listaTipo = $listaTipo;
        $volt->params = $params;
        $volt->listadoDocumentosPendientes = json_encode($listadoDocumentosPendientes);
        $volt->tipoUsuario = $tipoUsuario;
        $volt->tipoUsuarioFormat = $tipoUsuarioFormat;
        $volt->deDocumentos = $deDocumentos;
        $volt->deFondos = $deFondos;

        //Agregado para inhabilitar el registro en marcampo y farms antiguo
        if ($_SESSION['app']['__persona_empresa_entorno_trabajo']['emp_id'] == 11 || $_SESSION['app']['__persona_empresa_entorno_trabajo']['emp_id'] == 39) {
            $volt->inhabilitar = true;
        }
        
        $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 
        																						MOD_SUB_DOCUMENTO);
        																						
		$tblUsuarioTipo = new Usuarios_Ds_UsuarioTipo();
        $tipoUsuarioFormat = $tblUsuarioTipo->getRow(['ust_id' => $tipoUsuario]);
        
        $volt->SessionPermiso = $tipoUsuarioFormat['ust_nombre'];
        $volt->SessionModulo = 'Documentos';

        if ($listaTipo == 1) {
        	$volt->SessionSubModulo = 'Listado Documentos Financieros (Nuevos)';
            sendJson($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'listado_documentos_financieros_nuevos.tpl'));
        } elseif ($listaTipo == 2) {
        	$volt->SessionSubModulo = 'Listado Documentos Internos (Nuevos)';
            sendJson($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'listado_documentos_internos_nuevos.tpl'));
        } elseif ($listaTipo == 3) {
        	$volt->SessionSubModulo = 'Listado Documentos Servicios Publicos (Nuevos)';
            sendJson($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'listado_documentos_servicios_publicos_nuevos.tpl'));
        } elseif ($listaTipo == 4) {
        	$volt->SessionSubModulo = 'Listado Documentos Otros (Nuevos)';
            sendJson($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'listado_documentos_otros_nuevos.tpl'));
        } elseif ($listaTipo == 5) {
        	$volt->SessionSubModulo = 'Listado Documentos Notas (Nuevos)';
            sendJson($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'listado_documentos_notas_nuevos.tpl'));
        }
    }
}
