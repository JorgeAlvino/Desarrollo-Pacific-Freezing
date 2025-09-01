<?php

class Programacion_Fe_Wgt_ContenidoEjecutarOrdenPago
{
	public function render()
	{
		$idOrdenPago = $_POST['idOrdenPago'];

		$volt= new Volt();
		$volt->test_the_if = true;

	  $volt->idOrdenPago = $idOrdenPago;

	  echo $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ejecutar_orden_pago.tpl');
	}
}