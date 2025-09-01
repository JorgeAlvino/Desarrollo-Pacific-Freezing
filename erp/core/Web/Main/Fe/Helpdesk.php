<?php

class Main_Fe_Helpdesk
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