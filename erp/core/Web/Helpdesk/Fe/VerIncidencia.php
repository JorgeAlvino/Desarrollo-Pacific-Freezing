<?php

class Helpdesk_Fe_VerIncidencia
{
  
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');     
    }

    $idIncidencia = bmgPrm(2);

    $tblIncidencia = new Helpdesk_Ds_Incidencia();
    $tblEstado = new Helpdesk_Ds_Estado();

    $rsIncidencia = $tblIncidencia->getIncidenciaGeneralAdministrador($idIncidencia);
    $rsEstados = $tblEstado->getListaEstados();

    $volt= new Volt();
    
    $volt->test_the_if = true;

    $volt->rsIncidencia = $rsIncidencia;
    $volt->rsEstados = $rsEstados;

    
    sendJson($volt->render(HELPDESK_FE_DIR . DS . 'tpl' . DS . 'ver_incidencia.tpl'));
  }


}