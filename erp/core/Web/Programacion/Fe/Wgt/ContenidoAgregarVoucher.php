<?php

class Programacion_Fe_Wgt_ContenidoAgregarVoucher
{
	public function render()
	{
		unset($_SESSION['_prepareAgregarVouchers']);
		$idOrdenPagoItem = $_POST['idOrdenPagoItem'];

		$volt= new Volt();	  
		$volt->test_the_if = true;

		$volt->idOrdenPagoItem = $idOrdenPagoItem;

		echo $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_agregar_voucher.tpl');
	}
}