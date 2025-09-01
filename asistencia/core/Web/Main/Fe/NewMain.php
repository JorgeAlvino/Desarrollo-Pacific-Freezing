<?php

class Main_Fe_NewMain extends Main_Fe_BasePage
{

  public function mainContent()
  {
  	
  	if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    
    $volt= new Volt();
    $volt->test_the_if = true;

    $volt->ipLocal = $_SESSION['__ip_local'];
    
    
    
    (bmgPrm(2) !== '') ? $localKey = bmgPrm(2) : $localKey = $_SESSION[FE_USER_SESSION]['__localidad']['loc_key'];
    
    
    $volt->keylocalidad = $localKey;
    
    $tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();
    $rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_key' => $localKey, 'loa_estado' => 1]);
    
	$volt->nameLocalidad = $_SESSION[FE_USER_SESSION]['__localidad']['loc_nombre'];
	$volt->nombres = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'].' '. $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'].' '.$_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_materno'];
	$volt->tipoTrabajador = $_SESSION[FE_USER_SESSION]['__persona_tipo_Trabajador']['etr_descripcion'];
	$volt->areaTrabajador = $_SESSION[FE_USER_SESSION]['__persona_area_Trabajador']['ema_area'];
	$volt->codigoAreaTrabajador = $_SESSION[FE_USER_SESSION]['__persona_area_Trabajador']['ema_cod_interno'];
   
    if($rsLocalidadAcceso !== FALSE)
	{
    	return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'new_main.tpl');    
    	
	}else{
		
		bmgRedirect('/main/login');    	
	}


  }


}


/*class Main_Fe_NewMain extends Main_Fe_BasePage
{
  
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $volt= new Volt();
    $volt->test_the_if = true;

    $volt->titulo = APP_TITLE;
    $volt->BASE_WEB_ROOT = BASE_WEB_ROOT;
    $volt->BEUI_ROOT = BEUI_ROOT;
    $volt->JBBRD_CERT = base64_encode($_SESSION['sessionid']);
    $volt->USER_ID = md5($_SESSION[FE_USER_SESSION]['usu_id']);

    $volt->keyStringRand = bmgRandomString(7);

  
    echo $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'new_main.tpl');    

  }


}*/