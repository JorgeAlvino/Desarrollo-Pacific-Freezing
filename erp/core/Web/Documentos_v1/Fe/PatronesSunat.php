<?php

class Documentos_Fe_PatronesSunat
{
    public function render()
    {
        $volt = new Volt();
        
        
        $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 
        																						MOD_SUB_PATRONES_SUNAT);
        																						
		$tblUsuarioTipo = new Usuarios_Ds_UsuarioTipo();
        $tipoUsuarioFormat = $tblUsuarioTipo->getRow(['ust_id' => $tipoUsuario]);
        
        $volt->SessionPermiso = $tipoUsuarioFormat['ust_nombre'];
		$volt->SessionSubModulo = 'Patrones Sunat';
		$volt->SessionModulo = 'Documentos';
        
        sendJson($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'patrones_sunat.tpl'));
    }
}