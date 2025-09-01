<?php

class Pedidos_Fe_ListadoArticulos
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }  

    $volt= new Volt();
    $volt->test_the_if = true;
    
    if($_SESSION[FE_USER_SESSION]['usu_id'] == 3 || $_SESSION[FE_USER_SESSION]['usu_id'] == 1){
    	$volt->accesoPrecio = 1;
    }

    sendJson ($volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'listado_articulos.tpl'));
  }
}