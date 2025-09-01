<?php

class Asistencia_Fe_GestionPlanillas
{
	
	public function render()
	{
		if(!bmgLogged(FE_USER_SESSION))
		{
			bmgRedirect('/main/login');    	
			
		}  
		
        //$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_COMEDOR);
            
        $volt= new Volt();
        
        $volt->test_the_if = true;
        
        //$volt->tipoUser = $tipoUsuario;
        
        $volt->idUser = $_SESSION[FE_USER_SESSION]['usu_id'];
        
        $volt->idLocalidadSession = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
        
        sendJson ($volt->render(ASISTENCIA_FE_DIR . DS . 'tpl' . DS . 'interfaz_gestion_planilla.tpl'));

  }
}