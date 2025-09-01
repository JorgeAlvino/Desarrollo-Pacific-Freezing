<?php

class Pedidos_Fe_PedidoDescuento
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $idPeriodo = bmgPrm(2);    

    $tblPeriodoSemana = new Main_Ds_PeriodoSemana();

    $rsPeriodoSemanaActual = $tblPeriodoSemana->getPeriodoSemanaActual($idPeriodo);

    $rsPeridosSemana = $tblPeriodoSemana->getListOptions($rsPeriodoSemanaActual['pds_id']);

    $tblPedidoDetallePersonaDescuento = new Pedidos_Ds_PedidoDetallePersonaDescuento();

    $rsPersonasDescuentos = $tblPedidoDetallePersonaDescuento->getDescuentosSemana($rsPeriodoSemanaActual['pds_id']);

    $volt= new Volt();

    $volt->test_the_if = true;

    $volt->rsPeriodoSemanaActual = $rsPeriodoSemanaActual;
    $volt->rsPersonasDescuentos = $rsPersonasDescuentos;
    $volt->rsPeridosSemana = $rsPeridosSemana;

    sendJson($volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'pedido_descuento.tpl'));

  }
}