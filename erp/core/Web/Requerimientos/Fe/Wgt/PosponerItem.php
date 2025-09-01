<?php

class Requerimientos_Fe_Wgt_PosponerItem
{
	public function render()
	{
		$volt= new Volt();

	  $volt->test_the_if = true;

	  $volt->idRequerimientoDetallePedidoDetalle = $_POST['idRequerimientoDetallePedidoDetalle'];

	  echo $volt->render(REQUERIMIENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_posponer_item.tpl');
	}
}