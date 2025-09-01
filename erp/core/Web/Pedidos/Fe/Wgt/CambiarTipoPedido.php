<?php

class Pedidos_Fe_Wgt_CambiarTipoPedido
{
	public function render()
	{
		$idPedido = $_POST['idPedido'];
		$idTipo = $_POST['idTipo'];

		$tblPedido = new Pedidos_Ds_Pedido();

		$rsPedido = $tblPedido->getRow(array('ped_id' => $idPedido));

		if($idTipo == 1)//tipo normal
		{
			$motivoPedido = '';
		}
		else
		{
			$motivoPedido = $rsPedido['ped_motivo'];
		}	

		$volt= new Volt();

		$volt->motivoPedido = $motivoPedido;

		$volt->tipoPedido = $idTipo;

		$volt->idPedido = $idPedido;

	  $volt->test_the_if = true;

	  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_cambiar_tipo_pedido.tpl');

	}
}