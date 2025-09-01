<?php

class Pedidos_Fe_AtencionPedido
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $codigoPedido = bmgPrm(2);
    $idEmpresaDestino = bmgPrm(3);
    $idEmpresaOrganizacionDestino = bmgPrm(4);

    $volt= new Volt();

    $volt->test_the_if = true;

    $volt->codigoPedido = $codigoPedido;
    $volt->idEmpresaDestino = $idEmpresaDestino;
    $volt->idEmpresaOrganizacionDestino = $idEmpresaOrganizacionDestino;
    
    sendJson ($volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'atencion_pedido.tpl'));

  }
} 