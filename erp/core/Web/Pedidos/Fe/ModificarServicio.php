<?php

class Pedidos_Fe_ModificarServicio
{
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $idServicio = bmgPrm(2);

    $tblServicio = new Pedidos_Ds_Servicio();
    $tblEmpresa = new Empresas_Ds_Empresa();
    $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
    $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();
    $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

    $rsServicio = $tblServicio->getRow(['ser_id' => $idServicio]);

    $rsEmpresaOrigen = $tblEmpresa->getRow(array('emp_id' => $rsServicio['ser_emp_id_origen']));
    $rsEmpresaAreaOrigen = $tblEmpresaArea->getRow(array('ema_id' => $rsServicio['ser_ema_id_origen']));
    $rsEmpresaDestino = $tblEmpresa->getRow(array('emp_id' => $rsServicio['ser_emp_id_destino']));
    $rsOrganizacionDestino = $tblEmpresaOrganizacion->getRow(array('emo_id' => $rsServicio['ser_emo_id_destino']));

    $tblPeriodoSemana = new Main_Ds_PeriodoSemana();
    $rsPeriodoSemanaRestantes = $tblPeriodoSemana->getPeriodoSemanaPosteriores();

    if($rsPeriodoSemanaRestantes !== FALSE)
    {
      foreach($rsPeriodoSemanaRestantes as $key => $item)
      {
        if($item['pds_id'] == $rsServicio['ser_pds_id'])
        {
          $rsPeriodoSemanaRestantes[$key]['selected'] = 1;
        }
        else
        {
          $rsPeriodoSemanaRestantes[$key]['selected'] = 0;
        }
      }
    }

    $tblLocalidades = new Main_Ds_Localidad();
    $rsLocalidades = $tblLocalidades->getAll();

    $tblServicioTipos = new Pedidos_Ds_ServicioTipo();
    $rsServiciosTipos = $tblServicioTipos->getAll(['set_estado' => 1]);

    if(count($rsLocalidades) > 0)
    {
      foreach($rsLocalidades as $key => $item)
      {
        if($item['loc_id'] == $rsServicio['ser_loc_id'])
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
    
    $volt->rsServicio = $rsServicio;
    $volt->rsEmpresaOrigen = $rsEmpresaOrigen;
    $volt->rsEmpresaAreaOrigen = $rsEmpresaAreaOrigen;
    $volt->rsEmpresaDestino = $rsEmpresaDestino;
    $volt->rsEmpresaOrganizacionDestino = $rsOrganizacionDestino;
    $volt->rsLocalidades = $rsLocalidades;
    $volt->rsServiciosTipos = $rsServiciosTipos;

    $volt->test_the_if = true;
    
    $volt->rsPeriodoSemanaRestantes = $rsPeriodoSemanaRestantes;

    sendJson ($volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'modificar_servicio.tpl'));

  }
}