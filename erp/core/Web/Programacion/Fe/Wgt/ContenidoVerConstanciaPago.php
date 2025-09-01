<?php

class Programacion_Fe_Wgt_ContenidoVerConstanciaPago
{
	public function render()
	{
		$idArchivo = $_POST['idArchivo'];

		$tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
		$tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();
		
		$rsPrpOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->getRow(['poa_id' => $idArchivo, 'poa_eliminado' => 0]);
		$rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $rsPrpOrdenPagoArchivo['poa_pop_id']]);

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->rsPrpOrdenPagoArchivo = $rsPrpOrdenPagoArchivo;
		$volt->rsPrpOrdenPago = $rsPrpOrdenPago;  

		echo $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_constancia_pago.tpl');
	}
}