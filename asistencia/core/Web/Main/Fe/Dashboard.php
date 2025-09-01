<?php

class Main_Fe_Dashboard
{
	public function render()
	{
		if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    //var_dump($_SESSION[FE_USER_SESSION]['__localidad']);

    $volt= new Volt();
    $volt->test_the_if = true;

    $rsPersona = $_SESSION[FE_USER_SESSION]['__persona'];
    $rsPersonaEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa'];
    $rsPersonaEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo'];
    $rsPersonaEmpresaOrganizacion = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion'];
    $rsPersonaEmpresaOrganizacionEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo'];
    $rsPersonaEmpresaArea = $_SESSION[FE_USER_SESSION]['__persona_empresa_area'];
    $rsPersonaEmpresaCargo = $_SESSION[FE_USER_SESSION]['__persona_empresa_cargo'];

    if(count($rsPersona) > 0)
    {
      $rsPersona['prs_nombres'] = ucwords(mb_strtolower($rsPersona['prs_nombres']));
      $rsPersona['prs_apellido_paterno'] = ucwords(mb_strtolower($rsPersona['prs_apellido_paterno']));
    }

    if(count($rsPersonaEmpresaArea) > 0)
    {
      $rsPersonaEmpresaArea['ema_area'] = ucwords(mb_strtolower($rsPersonaEmpresaArea['ema_area']));
    }

    if(count($rsPersonaEmpresaCargo) > 0)
    {
      $rsPersonaEmpresaCargo['emc_cargo'] = ucwords(mb_strtolower($rsPersonaEmpresaCargo['emc_cargo']));
    }

    $volt->persona = $rsPersona;
    $volt->personaEmpresa = $rsPersonaEmpresa; 
    $volt->personaEmpresaEntornoTrabajo = $rsPersonaEmpresaEntornoTrabajo; 
    $volt->personaEmpresaOrganizacion = $rsPersonaEmpresaOrganizacion; 
    $volt->personaEmpresaOrganizacionEntornoTrabajo = $rsPersonaEmpresaOrganizacionEntornoTrabajo;
    $volt->rsPersonaEmpresaArea = $rsPersonaEmpresaArea; 
    $volt->rsPersonaEmpresaCargo = $rsPersonaEmpresaCargo;

    sendJson($volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'dashboard.tpl'));
	}
}