<?php

class Main_Fe_Agenda
{
  
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');     
    }

    $verEvento = FALSE;

    $idEvento = bmgPrm(3);

    $tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

		$verEvento = $tblPersonaAgenda->esEventoAgendaValido($idEvento);

    $fechaHoy = new DateTime();

    $fechaHoyFormat = $fechaHoy->format('Y/m/d');

    $fechaMesAtras = new DateTime();

    $fechaMesAtras->sub(new DateInterval('P1M'));

    $fechaMesAtrasFormat = $fechaMesAtras->format('Y, M, 1');

    $volt= new Volt();
    
    $volt->test_the_if = true;
    $volt->verEvento = $verEvento;
    $volt->idEvento = $idEvento;
    $volt->fechaHoyFormat = $fechaHoyFormat;
    $volt->fechaMesAtrasFormat = $fechaMesAtrasFormat;
    
    sendJson($volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'agenda.tpl'));
  }


}