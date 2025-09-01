<?php

class Pedidos_Fe_Wgt_ListaServicioItemDatosAdicionalesEditar
{
	public function render()
	{
		$idItem = $_POST['idItem'];

  	$tblServicioDetalleAdicional = new Pedidos_Ds_ServicioDetalleAdicional();

  	$rsImagenes = $tblServicioDetalleAdicional->getAll(['sda_sed_id' => $idItem]);

  	$volt= new Volt();
  	$volt->test_the_if = true;

  	$volt->rsImagenes = $rsImagenes;
  	$volt->idItem = $idItem;

	  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_servicio_item_datos_adicionales_editar.tpl');

	}
}