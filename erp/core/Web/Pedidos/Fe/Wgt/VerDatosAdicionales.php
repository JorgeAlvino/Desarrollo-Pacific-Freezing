<?php

class Pedidos_Fe_Wgt_VerDatosAdicionales
{
	public function render()
	{
		$idPedidoDetalle = $_POST['idPedidoDetalle'];

		$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
		$rsPedidoDetalle = $tblPedidoDetalle->getRow(array('pdd_id' => $idPedidoDetalle));

		$tblPedidoDetalleAdicional = new Pedidos_Ds_PedidoDetalleAdicional();
		$rsPedidoDetalleAdicional = $tblPedidoDetalleAdicional->getAll(array('pda_pdd_id' => $rsPedidoDetalle['pdd_id']));

		foreach($rsPedidoDetalleAdicional as $item)
		{
			if($item['pda_tipo'] == 1)
			{
				$listaImagenes[] = $item;
			}
			else
			{
				$listaArchivos[] = $item;
			}
		}

		$volt= new Volt();
		
		$volt->rsPedidoDetalle = $rsPedidoDetalle;
		$volt->listaImagenes = $listaImagenes;
		$volt->listaArchivos = $listaArchivos;

	  $volt->test_the_if = true;

	  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_ver_datos_adicionales.tpl');

	}
}