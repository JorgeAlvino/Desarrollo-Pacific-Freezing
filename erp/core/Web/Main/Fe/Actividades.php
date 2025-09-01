<?php

class Main_Fe_Actividades
{
  
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');     
    }

    $verActividad = FALSE;

    $idActividad = bmgPrm(3);

    $tblPersonaActividad = new Personas_Ds_PersonaActividad();

		//$verActividad = $tblPersonaActividad->esActividadValido($idActividad);

		$rsActividadVer = $tblPersonaActividad->getActividadAsignado($idActividad, $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);
		
		if(count($rsActividadVer) > 0)
		{
			$verActividad = TRUE;
		}

    $fechaHoy = new DateTime();

    $fechaHoyFormat = $fechaHoy->format('Y/m/d');

    $fechaMesAtras = new DateTime();

    $fechaMesAtras->sub(new DateInterval('P1M'));
    
    $fechaMesAtrasFormat = $fechaMesAtras->format('Y, M, 1');
    
    $volt= new Volt();
    	
    $volt->test_the_if = true;
    $volt->verActividad = $verActividad;
    $volt->idActividad = $idActividad;
    $volt->rsActividadVer = $rsActividadVer;
    $volt->fechaHoyFormat = $fechaHoyFormat;
    $volt->fechaMesAtrasFormat = $fechaMesAtrasFormat;
    
    sendJson($volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'actividades.tpl'));
  }

}