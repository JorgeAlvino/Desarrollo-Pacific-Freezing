<?php

class Transportes_Fe_GestionRutas
{
    public function render()
    {

        $volt = new Volt();
        
        $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 
        																						MOD_SUB_GESTION_RUTAS);
        																						
		$tblUsuarioTipo = new Usuarios_Ds_UsuarioTipo();
        $tipoUsuarioFormat = $tblUsuarioTipo->getRow(['ust_id' => $tipoUsuario]);
        
        $volt->SessionPermiso = $tipoUsuarioFormat['ust_nombre'];
		$volt->SessionSubModulo = 'Gestión de Rutas';
		$volt->SessionModulo = 'Transportes';
        
        sendJson($volt->render(TRANSPORTES_FE_DIR . DS . 'tpl' . DS . 'gestion_rutas.tpl'));
    }
}
