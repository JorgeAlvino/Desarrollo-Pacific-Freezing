<?php

class Pedidos_Fe_Wgt_ListaDatosModificarAdicionalesArchivos
{
	public function render()
	{
		$idDetalle = $_POST['idDetalle'];

		$tblPedidoDetalleAdicional = new Pedidos_Ds_PedidoDetalleAdicional();
		$rsPedidoDetalleAdicional = $tblPedidoDetalleAdicional->getAll(array('pda_pdd_id' => $idDetalle, 'pda_tipo' => 2));

		$volt= new Volt();
		
		$volt->idDetalle = $idDetalle;
		$volt->listaArchivos = $rsPedidoDetalleAdicional;

	  $volt->test_the_if = true;

	  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_modificar_datos_adicionales_archivos.tpl');

	}
}