<?php

class Programacion_Fe_Wgt_ContenidoVouchers
{
	public function render()
	{
		$idOrdenPago = $_POST['idOrdenPago'];

		$tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
		$tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();
		
		$rsPrpOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->getRow(['poa_id' => $idArchivo, 'poa_eliminado' => 0]);
		$rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $rsPrpOrdenPagoArchivo['poa_pop_id']]);

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->idOrdenPago = $idOrdenPago;
		$volt->rsPrpOrdenPagoArchivo = $rsPrpOrdenPagoArchivo;
		$volt->rsPrpOrdenPago = $rsPrpOrdenPago;

		echo $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_vouchers.tpl');
	}
}