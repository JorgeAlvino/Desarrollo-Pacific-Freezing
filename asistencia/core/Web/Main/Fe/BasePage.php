<?php

abstract class Main_Fe_BasePage extends Dom_HTMLDocument
{
  public function __construct($title = NULL,
                              $render_type = Dom_Engine::HTML5,
                              $indent_style = Dom_Engine::INDENT_NICE)
  {

    /*$tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();

    if(!$tblLocalidadAcceso->validarIPAcceso())
    {
      exit();
    }

    $tblUsuario = new Main_Ds_Usuario();
    $tblUsuario->autoLogin();*/

    parent::__construct($title, $render_type, $indent_style);
    parent::set_charset('utf-8');

    $keyStringRand = bmgRandomString(7);

    parent::add_css_link(BASE_WEB_ROOT . '/be/aui/css/aui.css');
    parent::add_css_link(BASE_WEB_ROOT . '/be/aui/css/aui-experimental.css');
    parent::add_css_link(BASE_WEB_ROOT . '/be/fonts/source_sans_pro.css');
    parent::add_css_link(BASE_WEB_ROOT . '/be/fonts/material_icons.css');

    parent::add_css_link(BASE_WEB_ROOT . '/assets/windows/css/asistencia-mdl-1.2.css');
    parent::add_css_link(BASE_WEB_ROOT . '/assets/windows/css/extended-mdl.css?' . $keyStringRand);
    parent::add_css_link(BASE_WEB_ROOT . '/be/perfect-scrollbar/css/perfect-scrollbar.min.css');

    parent::add_js_link(BASE_WEB_ROOT. '/be/js/LAB.min.js');


    parent::add_head_js('var BASE_WEB_ROOT="'.BASE_WEB_ROOT.'";');
    parent::add_head_js('var BEUI_ROOT="'.BEUI_STATIC.'";');
    parent::add_head_js('var STATUS_OK=2;');
    parent::add_head_js('var STATUS_FAIL=1;');
    parent::add_head_js('var ISLOGOUT=9;');
    parent::add_head_js('var ROOTPAGE="";');
    //parent::add_head_js('var USER_ID = '.USER_ID.';');

    parent::add_js_link(BASE_WEB_ROOT. '/be/mdl/1.1.3/material.min.js');
    parent::add_js_link(BASE_WEB_ROOT. '/be/js/jquery-2.1.4.min.js');
    parent::add_js_link(BASE_WEB_ROOT. '/be/perfect-scrollbar/js/perfect-scrollbar.jquery.min.js');
    parent::add_js_link(BASE_WEB_ROOT. '/be/js/app_ini.js?'. $keyStringRand);
    parent::add_js_link(BASE_WEB_ROOT. '/be/aui/js/aui.js');
    parent::add_js_link(BASE_WEB_ROOT. '/be/aui/js/aui-experimental.js');

    /*
    parent::add_head_js('
var BP_DialogEditMediumSuccess = false;

      $LAB
        
        .script("/be/mdl/1.1.3/material.min.js")
        
        .script("/be/js/jquery-2.1.4.min.js")
        
        .script("/be/js/underscore-min.js").wait()
        //.script("/be/js/backbone-min.js").wait()
        
        .script("/be/kendoui/js/kendo.web.min.js").wait()
        .script("/be/kendoui/js/kendo.timezones.min.js").wait()
        .script("/be/kendoui/js/cultures/kendo.culture.es-PE.min.js").wait()
        .script("/be/messenger/js/messenger.js")
        
        .script("/be/perfect-scrollbar/js/perfect-scrollbar.jquery.min.js")
        .script("/be/js/jquery.fileDownload.js")
       
        .script("/be/chartjs/Chart.bundle.min.js")
        
        .script("/be/js/app_ini.js?'. $keyStringRand . '").wait(function(){
          init();        
        })
        
        .script("/be/js/jquery.form.min.js")
        
        .script("/be/aui/js/aui.js")
        .script("/be/aui/js/aui-experimental.js")
        //.script("/be/js/jquery.hotkeys.js")
        .script("/be/js/shortcut.js")
        ;

    ');*/

  }

  public function render()
  {
    global $db;
    
    $volt= new Volt();

    $volt->test_the_if = true;
    
    $volt->maincontent = $this->mainContent();
	
    $this->add($volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'basepage.tpl'));

    echo parent::render();
    

  }



  abstract protected function mainContent();

}