<?php

class Main_Fe_Calendario
{
  
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');     
    }

    $volt= new Volt();

    $volt->test_the_if = true;

    $volt->calendario = Main_Fe_Wgt_CalendarioSemanasTrabajo::render();
    
    sendJson($volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'calendario.tpl'));
  }


}