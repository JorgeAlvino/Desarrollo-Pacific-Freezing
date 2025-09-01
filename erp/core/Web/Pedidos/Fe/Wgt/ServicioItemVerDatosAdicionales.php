<?php

class Pedidos_Fe_Wgt_ServicioItemVerDatosAdicionales
{
	public function render()
	{
		$idServicioDetalle = $_POST['idServicioDetalle'];

		$tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();
		$rsServicioDetalle = $tblServicioDetalle->getRow(['sed_id' => $idServicioDetalle]);

		$tblPedidoDetalleAdicional = new Pedidos_Ds_ServicioDetalleAdicional();
		$rsServicioDetalleAdicional = $tblPedidoDetalleAdicional->getAll(['sda_sed_id' => $idServicioDetalle]);

		$volt= new Volt();
		
	  $volt->test_the_if = true;

		$volt->rsServicioDetalle = $rsServicioDetalle;
		$volt->rsServicioDetalleAdicional = $rsServicioDetalleAdicional;

	  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_servicio_item_ver_datos_adicionales.tpl');

	}
}