<?php

class Requerimientos_Fe_RegistroRequerimiento
{
  
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $tblPeriodoSemana = new Main_Ds_PeriodoSemana();

    $rsPeriodoSemanaActual = $tblPeriodoSemana->getPeriodoSemanaActual();
    //var_dump($rsPeriodoSemanaActual);
    $volt= new Volt();

    $volt->test_the_if = true;

    $volt->rsPeriodoSemanaActual = $rsPeriodoSemanaActual;
    
    sendJson ($volt->render(REQUERIMIENTOS_FE_DIR . DS . 'tpl' . DS . 'registro_requerimiento.tpl'));

  }

}