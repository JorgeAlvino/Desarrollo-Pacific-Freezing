<?php

class Pedidos_Fe_ModificarOrdenAtencion
{
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $idPedido = bmgPrm(2);

    $tblPedido = new Pedidos_Ds_Pedido();
    $tblEmpresa = new Empresas_Ds_Empresa();
    $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
    $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();
    $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

    $rsPedido = $tblPedido->getRow(array('ped_id' => $idPedido));

    $rsEmpresaOrigen = $tblEmpresa->getRow(array('emp_id' => $rsPedido['ped_emp_id_origen']));
    $rsEmpresaAreaOrigen = $tblEmpresaArea->getRow(array('ema_id' => $rsPedido['ped_ema_id_origen']));
    $rsEmpresaDestino = $tblEmpresa->getRow(array('emp_id' => $rsPedido['ped_emp_id_destino']));
    $rsOrganizacionDestino = $tblEmpresaOrganizacion->getRow(array('emo_id' => $rsPedido['ped_emo_id_destino']));

    if($rsPedido['ped_prs_id_supervisor'] != '')
    {
      $rsSupervisor = $tblPersonaEmpresa->getPersonaEmpresaAreaCargo($rsPedido['ped_prs_id_supervisor']);
      //var_dump($rsSupervisor);
      if($rsSupervisor !== FALSE)
      {
        $rsSupervisor['prs_nombres'] = ucwords(mb_strtolower($rsSupervisor['prs_nombres']));
        $rsSupervisor['prs_apellido_paterno'] = ucwords(mb_strtolower($rsSupervisor['prs_apellido_paterno']));
        $rsSupervisor['prs_apellido_materno'] = ucwords(mb_strtolower($rsSupervisor['prs_apellido_materno']));
        $rsSupervisor['ema_area'] = ucwords(mb_strtolower($rsSupervisor['ema_area']));
        $rsSupervisor['emc_cargo'] = ucwords(mb_strtolower($rsSupervisor['emc_cargo']));
      }
    }

    $tblPeriodoSemana = new Main_Ds_PeriodoSemana();
    $rsPeriodoSemanaRestantes = $tblPeriodoSemana->getPeriodoSemanaPosteriores();

    if($rsPeriodoSemanaRestantes !== FALSE)
    {
      foreach($rsPeriodoSemanaRestantes as $key => $item)
      {
        if($item['pds_id'] == $rsPedido['ped_pds_id'])
        {
          $rsPeriodoSemanaRestantes[$key]['selected'] = 1;
        }
        else
        {
          $rsPeriodoSemanaRestantes[$key]['selected'] = 0;
        }
      }
    }

    $volt= new Volt();
    
    $volt->rsPedido = $rsPedido;
    $volt->rsEmpresaOrigen = $rsEmpresaOrigen;
    $volt->rsEmpresaAreaOrigen = $rsEmpresaAreaOrigen;
    $volt->rsEmpresaDestino = $rsEmpresaDestino;
    $volt->rsEmpresaOrganizacionDestino = $rsOrganizacionDestino;
    $volt->rsSupervisor = $rsSupervisor;

    $volt->test_the_if = true;
    
    $volt->rsPeriodoSemanaRestantes = $rsPeriodoSemanaRestantes;

    sendJson ($volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'modificar_orden_atencion.tpl'));

  }
}