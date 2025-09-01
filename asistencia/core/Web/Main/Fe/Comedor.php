<?php

class Main_Fe_Comedor extends Main_Fe_BasePage
{

  public function mainContent()
  {
  	
    $volt= new Volt();
    $volt->test_the_if = true;

    $volt->ipLocal = $_SESSION['__ip_local'];
    
    $volt->keylocalidad = bmgPrm(2);
    
    $tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();
    $rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_key' => bmgPrm(2), 'loa_estado' => 1]);
    
    $tblLocalidad = new Main_Ds_Localidad();
    $rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsLocalidadAcceso['loa_loc_id']]);
    
    $tblPersonaConcesionario = new Main_Ds_PersonaConcesionario();
    
    $rsPersonaConcesionario = $tblPersonaConcesionario->getRow(['prscn_id_localidad' => $rsLocalidad['loc_id'], 'prscn_estado' => 1]);
    
    $_SESSION[FE_USER_SESSION]['__persona'] = $rsPersonaConcesionario;
    
    $volt->comedor = 1;
    $volt->idLocalidad = $rsLocalidad['loc_id'];
    $volt->nameLocalidad = $rsLocalidad['loc_nombre'];
    
	$volt->nombres = $rsPersonaConcesionario['prscn_nombre'];
	$volt->tipoTrabajador = 'Concesionario';
	$volt->areaTrabajador = 'Concesionario';
    
    if($rsLocalidadAcceso !== FALSE)
	{


    	return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'comedor.tpl');    
    	
	}


  }


}

/*
class Main_Fe_Main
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

  
    echo $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'base_page.tpl');    

  }


}*/