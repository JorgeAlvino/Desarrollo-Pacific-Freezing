<?php

class Main_Fe_ComisionesPermisos
{
  
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');     
    }

    $verPermiso = FALSE;
    $tipoAccion = bmgPrm(1);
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
    $fechaHoyFormatPe = $fechaHoy->format('d/m/Y');

    $fechaMesAtras = new DateTime();

    $fechaMesAtras->sub(new DateInterval('P1M'));

    $fechaMesAtrasFormat = $fechaMesAtras->format('Y, M, 1');

    $volt= new Volt();
    
    ($_GET['id']) ? $volt->id = $_GET['id'] : '';
    
    $volt->verPermiso = $verPermiso;
    $volt->verComision = $verComision;
    $volt->idAccion = $idAccion;
    $volt->fechaHoyFormat = $fechaHoyFormat;
    $volt->fechaMesAtrasFormat = $fechaMesAtrasFormat;
    $volt->fechaHoyFormatPe = $fechaHoyFormatPe;
    
    if($_SESSION[FE_USER_SESSION]['usu_id'] == 1){
    	sendJson($volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'comisiones_permisos_nuevo.tpl'));
    }else{
    	//sendJson($volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'comisiones_permisos.tpl'));
    	sendJson($volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'comisiones_permisos_nuevo.tpl'));
    }
    
    
  }


}