<?php

class Usuarios_Fe_NuevoPerfil
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }  
    
    $tblModulos = new Fw_Ds_Modulo();

    $rsModulos = $tblModulos->getListaModulos();

    $volt= new Volt();

    $volt->rsModulos = $rsModulos;
    
    $volt->test_the_if = true;
    
    sendJson ($volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'nuevo_perfil.tpl'));

  }
}