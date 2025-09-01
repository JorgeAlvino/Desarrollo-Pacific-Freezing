<?php

class Documentos_Fe_ListadoMisGuias
{
    public function render()
    {
        $volt = new Volt();
       	$tbl_guias = new Documentos_Ds_DcnDocumentoGuia();

        $volt->rsMisGuias = $tbl_guias->getMisGuias($_SESSION[FE_USER_SESSION]['usu_id'],true);
        
        
        $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 
        																						MOD_SUB_DOCUMENTO_GUIA);
        																						
		$tblUsuarioTipo = new Usuarios_Ds_UsuarioTipo();
        $tipoUsuarioFormat = $tblUsuarioTipo->getRow(['ust_id' => $tipoUsuario]);
        
        $volt->SessionPermiso = $tipoUsuarioFormat['ust_nombre'];
		$volt->SessionSubModulo = 'Listado Mis Guias';
		$volt->SessionModulo = 'Documentos';
        
        sendJson($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'listado_guias.tpl'));
    }
}