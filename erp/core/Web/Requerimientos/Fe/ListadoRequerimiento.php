<?php

class Requerimientos_Fe_ListadoRequerimiento
{
  
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }
    
    $volt= new Volt();

    $volt->test_the_if = true;
    
    sendJson ($volt->render(REQUERIMIENTOS_FE_DIR . DS . 'tpl' . DS . 'listado_requerimiento.tpl'));

  }

}