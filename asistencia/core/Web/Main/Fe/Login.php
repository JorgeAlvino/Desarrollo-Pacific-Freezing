<?php

class Main_Fe_Login
{
	
  public function render()
  {
    $tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();

    //$tokken = $tblLocalidadAcceso->validarIP();
    //$tokken = $tblLocalidadAcceso->validarKeyAcceso();

  	if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest')
    {
			sendJson('');
			exit();
		}

    $data = array('titulo' => APP_TITLE,
                  'datoas' => '');

    $volt= new Volt();
    $volt->titulo = APP_TITLE;
    $volt->test_the_if = true;

    if($tokken !== FALSE)
    {
      //$volt->tokken = $tokken; // ESTO ESTABA COMENTADO, SE QUITÓ EL 08/09/2020
    }

    $volt->keyStringRand = bmgRandomString(7);

    echo $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'login.tpl');

  }


  public function loginControl()
  {		
		if(!bmgLogged(FE_USER_SESSION))
		{
      $obj = new Main_Fe_Login();
      $obj->render();
      exit();
    }
  }
}