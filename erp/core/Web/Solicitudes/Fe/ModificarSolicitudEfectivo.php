<?php

class Solicitudes_Fe_ModificarSolicitudEfectivo
{
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $idSolicitudEfectivo = bmgPrm(2);

    $tblSolSolicitudEfectivo = new Solicitudes_Ds_SolSolicitudEfectivo(); 
    $tblEmpresa = new Empresas_Ds_Empresa();
    $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
    $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();
    $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
    $tblLocalidades = new Main_Ds_Localidad();
    $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();    
    $tblPeriodoSemana = new Main_Ds_PeriodoSemana();

    $rsSolicitudEfectivo = $tblSolSolicitudEfectivo->getRow(['sef_id' => $idSolicitudEfectivo]);
    $rsEmpresaOrigen = $tblEmpresa->getRow(array('emp_id' => $rsSolicitudEfectivo['sef_emp_id_origen']));
    $rsEmpresaOrganizacionOrigen = $tblEmpresaOrganizacion->getRow(array('emo_id' => $rsSolicitudEfectivo['sef_emo_id_origen']));
    $rsEmpresaAreaOrigen = $tblEmpresaArea->getRow(array('ema_id' => $rsSolicitudEfectivo['sef_ema_id_origen']));    
    $rsPeriodoSemanaActual = $tblPeriodoSemana->getPeriodoSemanaActual();    
    $rsTipoMoneda = $tblFctTipoMoneda->getAll();
    $rsLocalidades = $tblLocalidades->getAll();

    if(count($rsLocalidades) > 0)
    {
      foreach($rsLocalidades as $key => $item)
      {
        if($item['loc_id'] == $rsSolicitudEfectivo['sef_loc_id'])
        {
          $rsLocalidades[$key]['selected'] = 1;
        }
        else
        {
          $rsLocalidades[$key]['selected'] = 0; 
        }
      }
    }

    $volt= new Volt();
    $volt->test_the_if = true;
    
    $volt->rsSolicitudEfectivo = $rsSolicitudEfectivo;
    $volt->rsEmpresaOrigen = $rsEmpresaOrigen;
    $volt->rsEmpresaAreaOrigen = $rsEmpresaAreaOrigen;
    $volt->rsEmpresaDestino = $rsEmpresaDestino;
    $volt->rsEmpresaOrganizacionOrigen = $rsEmpresaOrganizacionOrigen;
    $volt->rsLocalidades = $rsLocalidades;
    $volt->rsTipoMoneda = $rsTipoMoneda;
    $volt->rsPeriodoSemanaActual = $rsPeriodoSemanaActual;
    
    sendJson ($volt->render(SOLICITUDES_FE_DIR . DS . 'tpl' . DS . 'modificar_solicitud_efectivo.tpl'));

  }
}