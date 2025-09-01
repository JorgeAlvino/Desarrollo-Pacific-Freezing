<?php

class Requerimientos_Fe_Main
{
  
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $volt= new Volt();
    $volt->titulo = APP_TITLE;
    $volt->BASE_WEB_ROOT = BASE_WEB_ROOT;
    $volt->BEUI_ROOT = BEUI_ROOT;
    
    $volt->test_the_if = true;
    
    echo $volt->render(REQUERIMIENTOS_FE_DIR . DS . 'tpl' . DS . 'main.tpl');    

  }


}