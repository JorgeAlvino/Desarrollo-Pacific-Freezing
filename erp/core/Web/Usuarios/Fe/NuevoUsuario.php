<?php

class Usuarios_Fe_NuevoUsuario
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }  
    
    $tblEmpresa = new Empresas_Ds_Empresa();

    $rsEmpresasOrganizaciones = $tblEmpresa->getEmpresasOrganizaciones();

    $volt= new Volt();

    $volt->test_the_if = true;
    
    $volt->rsEmpresasOrganizaciones = $rsEmpresasOrganizaciones;

    sendJson ($volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'nuevo_usuario.tpl'));

  }
}