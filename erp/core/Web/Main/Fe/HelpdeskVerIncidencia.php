<?php

class Main_Fe_HelpdeskVerIncidencia
{
  
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');     
    }

    $idIncidencia = bmgPrm(2);

    $tblIncidencia = new Helpdesk_Ds_Incidencia();

    $rsIncidencia = $tblIncidencia->getIncidenciaGeneralCreador($idIncidencia);

    $volt= new Volt();
    
    $volt->test_the_if = true;

    $volt->rsIncidencia = $rsIncidencia;

    
    sendJson($volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'helpdesk_ver_incidencia.tpl'));
  }


}