<?php

class Pedidos_Fe_Wgt_ListaDetalleServicioProcesamiento
{
	public function render()
	{
		$idServicio = $_POST['idServicio'];

		$tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();
		$rsServicioDetalle = $tblServicioDetalle->getServicioItems($idServicio);

		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
    $rsFctTiposMoneda = $tblFctTipoMoneda->getAll();

		$volt= new Volt();
			
		$volt->idServicio = $idServicio;
		$volt->rsServicioDetalle = $rsServicioDetalle;
		$volt->rsFctTiposMoneda = $rsFctTiposMoneda;

	  $volt->test_the_if = true;

	  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_detalle_servicio_procesamiento.tpl');

	}
}