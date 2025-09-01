<?php

class Pedidos_Fe_Wgt_EditarMotivoPedido
{
	public function render()
	{
		$volt= new Volt();

	  $volt->test_the_if = true;

	  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_editar_motivo_pedido.tpl');

	}
}