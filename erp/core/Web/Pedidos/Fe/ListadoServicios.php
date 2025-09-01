<?php

class Pedidos_Fe_ListadoServicios
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $volt= new Volt();
    $volt->test_the_if = true;

    $strParams = $_SESSION['mod_pedidos']['listado_servicios']['filters'];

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

    $volt->params = $params;
  
    sendJson ($volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'listado_servicios.tpl'));

  }
}