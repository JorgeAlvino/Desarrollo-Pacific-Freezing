<?php

class Programacion_Fe_ListadoProgramacionDetalle
{
	public function render()
  {
  	$idProgramacion = bmgPrm(2);

  	$volt= new Volt();
    $volt->test_the_if = true;

    $tblProgramacion = new Programacion_Ds_PrpProgramacion();

    $rsPrpProgramacion = $tblProgramacion->getDatosGenerales($idProgramacion);

    $strParams = $_SESSION['mod_pagos']['listado_programacion_detalle']['filters'];

    if($strParams != '')
    {
      $objParams = json_decode($strParams);

      if(is_object($objParams[0]))
      {

        if($objParams[0]->page != '')
        {
          $params['page'] = $objParams[0]->page;          
        }

        if($objParams[0]->sort != '')
        {
          $params['sort'] = json_encode($objParams[0]->sort);
        }

        if($objParams[0]->filter != '')
        {
          $params['filter'] = json_encode($objParams[0]->filter);
        }
      }
    }

    $verProgramacion = FALSE;

    if($rsPrpProgramacion !== FALSE)
    {
    	$verProgramacion = TRUE;

    	$volt->rsPrpProgramacion = $rsPrpProgramacion;
    }

    $volt->verProgramacion = $verProgramacion;
    $volt->params = $params;

    sendJson($volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'listado_programacion_detalle.tpl'));
  }
}