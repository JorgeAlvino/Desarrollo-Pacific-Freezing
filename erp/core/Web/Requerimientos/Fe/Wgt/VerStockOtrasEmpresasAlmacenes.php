<?php

class Requerimientos_Fe_Wgt_VerStockOtrasEmpresasAlmacenes
{
	public function render()
	{
		$idPedidoDetalle = $_POST['idPedidoDetalle'];

		$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

		$rsPedidoDetalle = $tblPedidoDetalle->getPedidoDetalleProductoEmpresaAlmacen($idPedidoDetalle);

		//var_dump($rsPedidoDetalle);

		$volt= new Volt();

	  $volt->test_the_if = true;

	  $volt->rsPedidoDetalle = $rsPedidoDetalle;
	  //$volt->idRequerimientoDetallePedidoDetalle = $_POST['idRequerimientoDetallePedidoDetalle'];

	  echo $volt->render(REQUERIMIENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_ver_stock_otras_empresas_almacenes.tpl');
	}
}