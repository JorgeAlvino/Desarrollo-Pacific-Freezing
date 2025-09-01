<?php

class Compras_Fe_Wgt_ListaDetalleSolicitudEfectivo
{
	public function render()
	{
		//$idServicio = $_POST['idServicio'];

		//$tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();
		//$rsServicioDetalle = $tblServicioDetalle->getServicioItems($idServicio);

		$volt= new Volt();
			
		//$volt->idServicio = $idServicio;
		//$volt->rsServicioDetalle = $rsServicioDetalle;

	  $volt->test_the_if = true;

	  echo $volt->render(COMPRAS_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_detalle_solicitud_efectivo.tpl');
	}
}