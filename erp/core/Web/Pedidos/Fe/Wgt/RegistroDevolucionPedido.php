<?php

class Pedidos_Fe_Wgt_RegistroDevolucionPedido
{
	public function render()
	{
		
		$volt= new Volt();

		
		echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_registro_devolucion_pedido.tpl');

	}
}