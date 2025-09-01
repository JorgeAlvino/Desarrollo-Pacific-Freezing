<?php

class Helpdesk_Fe_Incidencias
{
  
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');     
    }

    $volt= new Volt();
    
    $volt->test_the_if = true;
    
    sendJson($volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'helpdesk.tpl'));
  }


}