<?php

  include_once('lib.defines.php');
  //include_once('lib.functions.php');

  include_once(LIB_ROOT . DS . 'Engine.php');

  $engine = new Engine();

  $engine->addModule('Fw');
  /*$engine->addModule('Usuarios');
  $engine->addModule('Personas');*/

  $engine->addReserved('test');
  $engine->addReserved('preview-avatar');
  $engine->addReserved('auto-login');
  $engine->addReserved('set-ip-local');

  $engine->setAutoLoad();

  //$engine->enablePublicAuth('Main_Fe_Login');

  $engine->addLanguage('es', 'es', 'es', 1, 'es_PE');

  $engine->setStartLanguage('es');

  $engine->loadLanguage();

  function sendJson($data)
  {
    if(bmgLogged(FE_USER_SESSION))
    {
      $tblUsuarioModulo = new Main_Ds_UsuarioModulo();

      if($tblUsuarioModulo->persimoModulo())
      {
        $ret=array('status'=>DB_TRUE,'html'=>$data);
      }
      else
      {
        $view=new Rain\View();
        $ret=array('status'=>DB_TRUE,'html'=>$view->render(MAIN_FE_DIR.DS.'tpl'.DS.'permiso_denegado.tpl'));
      }
    }
    else
    {
      $view=new Rain\View();
      $ret=array('status'=>ISLOGOUT,'html'=>$view->render(MAIN_FE_DIR.DS.'tpl'.DS.'sesion_cerrada.tpl'));

    }

    header('Content-Type: application/json');
    echo json_encode($ret,JSON_UNESCAPED_UNICODE);
  }
