<?php

class Usuarios_Fe_ListadoPerfil
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }  

    $volt= new Volt();

    $volt->test_the_if = true;
    
    sendJson ($volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'listado_perfil.tpl'));

  }
}