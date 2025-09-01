<?php

class Programacion_Fe_Wgt_ContenidoVerVoucherOrdenPago
{
	public function render()
	{
		$idVoucher = $_POST['idVoucher'];

		$tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
		$tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();
		
		$rsPrpOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->getRow(['poa_id' => $idVoucher]);
		$rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $rsPrpOrdenPagoArchivo['poa_pop_id']]);

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->rsPrpOrdenPagoArchivo = $rsPrpOrdenPagoArchivo;
		$volt->rsPrpOrdenPago = $rsPrpOrdenPago;

		echo $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_voucher_orden_pago.tpl');
	}
}