<?php

class Programacion_Fe_Wgt_ContenidoVerVoucher
{
	public function render()
	{
		$idVoucher = $_POST['idVoucher'];

		$tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
		$tblPrpOrdenPagoDetalle = new Programacion_Ds_PrpOrdenPagoDetalle();
		$tblPrpOrdenPagoDetalleArchivo = new Programacion_Ds_PrpOrdenPagoDetalleArchivo();
		
		$rsPrpOrdenPagoDetalleArchivo = $tblPrpOrdenPagoDetalleArchivo->getRow(['oda_id' => $idVoucher, 'oda_tipo_archivo' => 1, 'oda_eliminado' => 0]);
		$rsPrpOrdenPagoDetalle = $tblPrpOrdenPagoDetalle->getRow(['ppd_id' => $rsPrpOrdenPagoDetalleArchivo['oda_ppd_id']]);
		$rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $rsPrpOrdenPagoDetalle['ppd_pop_id']]);

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->rsPrpOrdenPagoDetalleArchivo = $rsPrpOrdenPagoDetalleArchivo;
		$volt->rsPrpOrdenPagoDetalle = $rsPrpOrdenPagoDetalle;
		$volt->rsPrpOrdenPago = $rsPrpOrdenPago;

		echo $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_voucher.tpl');
	}
}