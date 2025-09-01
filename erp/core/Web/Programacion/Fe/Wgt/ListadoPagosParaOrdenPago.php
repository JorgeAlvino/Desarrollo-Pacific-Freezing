<?php

class Programacion_Fe_Wgt_ListadoPagosParaOrdenPago
{
	public function render($tipo = 'nuevo', $idOrdenPago = '')
	{
		if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $strParams = $_SESSION['mod_programacion']['ordenes_pago_listado_pagos_pendientes']['filters'];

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

		$volt= new Volt();	  
	  $volt->test_the_if = true;

	  $volt->params = $params;
	  $volt->tipo = $tipo;
	  $volt->idOrdenPago = $idOrdenPago;
  
	  return $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_listado_pagos_para_orden_pago.tpl');

	}
}