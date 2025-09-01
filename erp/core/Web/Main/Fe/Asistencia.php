<?php

class Main_Fe_Asistencia
{
  
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');     
    }

    $verPermiso = FALSE;
    $tipoAccion = bmgPrm(2);
    $idAccion = bmgPrm(3);

    if($tipoAccion == 'ver-permiso' && $idAccion != '')
    {
      $tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

      $verPermiso = $tblPersonaPermiso->validarVerPersonaPermiso($idAccion);
    }
    elseif($tipoAccion == 'ver-comision' && $idAccion != '')
    {
      $tblAsistenciaComision = new Asistencia_Ds_PersonaAsistenciaComision();

      $verComision = $tblAsistenciaComision->validarVerAsistenciaComision($idAccion);
    }

    $fechaHoy = new DateTime();

    $fechaHoyFormat = $fechaHoy->format('Y/m/d');

    $fechaMesAtras = new DateTime();

    $fechaMesAtras->sub(new DateInterval('P1M'));

    $fechaMesAtrasFormat = $fechaMesAtras->format('Y, M, 1');

    $volt= new Volt();
    
    $volt->test_the_if = true;
    $volt->verPermiso = $verPermiso;
    $volt->verComision = $verComision;
    $volt->idAccion = $idAccion;
    $volt->fechaHoyFormat = $fechaHoyFormat;
    $volt->fechaMesAtrasFormat = $fechaMesAtrasFormat;
    
    sendJson($volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'asistencia.tpl'));
  }


}