<?php

class Pedidos_Fe_Wgt_ListaServicioItemDatosAdicionales
{
	public function render()
	{
		$idItem = $_POST['idItem'];

	  $listaImagenes = $_SESSION['_prepareServicio']['listaDetalleServicio'][$idItem]['imagenes'];

		$volt= new Volt();
	  $volt->test_the_if = true;

	  $volt->listaImagenes = $listaImagenes;

	  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_servicio_item_datos_adicionales.tpl');

	}
}