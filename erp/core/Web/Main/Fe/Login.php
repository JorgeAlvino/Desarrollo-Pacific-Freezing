<?php

class Main_Fe_Login
{
	
  public function render()
  {
  	if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest')
    {
			sendJson('');
			exit();
		}

		//$x = get_client_ip_server();
    //echo json_encode($x);

    $data = array('titulo' => APP_TITLE,
                  'datoas' => '');

    $volt= new Volt();
    $volt->titulo = APP_TITLE;
    $volt->test_the_if = true;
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