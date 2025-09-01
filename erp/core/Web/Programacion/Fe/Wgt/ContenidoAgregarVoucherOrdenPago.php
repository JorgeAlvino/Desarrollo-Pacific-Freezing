<?php

class Programacion_Fe_Wgt_ContenidoAgregarVoucherOrdenPago
{
	public function render()
	{
		unset($_SESSION['_prepareAgregarVouchersOrdenPago']);
		$idOrdenPago = $_POST['idOrdenPago'];

		$volt= new Volt();	  
		$volt->test_the_if = true;

		$volt->idOrdenPago = $idOrdenPago;

		echo $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_agregar_voucher_orden_pago.tpl');
	}
}