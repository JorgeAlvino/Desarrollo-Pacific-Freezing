<?php

class Helpdesk_Fe_GestionActivos
{
  
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');     
    }

    $volt= new Volt();
    
    $volt->test_the_if = true;
    
    sendJson($volt->render(HELPDESK_FE_DIR . DS . 'tpl' . DS . 'gestion_activos.tpl'));
  }


}