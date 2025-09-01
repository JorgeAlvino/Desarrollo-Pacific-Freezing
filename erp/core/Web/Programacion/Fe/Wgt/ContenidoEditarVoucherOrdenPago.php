<?php

class Programacion_Fe_Wgt_ContenidoEditarVoucherOrdenPago
{
	public function render()
	{
		$idVoucher = $_POST['idVoucher'];

		unset($_SESSION['_prepareAgregarVouchersOrdenPago']['archivos']);

		$tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();
		$rsPrpOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->getRow(['poa_id' => $idVoucher, 'poa_tipo_archivo' => 3, 'poa_eliminado' => 0]);

		$volt= new Volt();	  
		$volt->test_the_if = true;

		$volt->idVoucher = $idVoucher;
		$volt->rsPrpOrdenPagoArchivo = $rsPrpOrdenPagoArchivo;

		echo $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_editar_voucher_orden_pago.tpl');
	}
}