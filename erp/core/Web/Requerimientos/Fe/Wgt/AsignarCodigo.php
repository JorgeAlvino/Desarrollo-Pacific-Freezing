<?php

class Requerimientos_Fe_Wgt_AsignarCodigo
{
	public function render()
	{
		
		$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

		$rsPedidoDetalle = $tblPedidoDetalle->getRow(array('pdd_id' => $_POST['idPedidoDetalle']));

		$volt= new Volt();

	  $volt->test_the_if = true;

	  $volt->idPedido = $_POST['idPedido'];
	  $volt->idPedidoDetalle = $_POST['idPedidoDetalle'];
	  $volt->idRequerimientoDetalle = $_POST['idRequerimientoDetalle'];
	  $volt->idRequerimientoDetallePedidoDetalle = $_POST['idRequerimientoDetallePedidoDetalle'];
	  $volt->rsPedidoDetalle = $rsPedidoDetalle;

	  echo $volt->render(REQUERIMIENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_asignar_codigo.tpl');
	}
}