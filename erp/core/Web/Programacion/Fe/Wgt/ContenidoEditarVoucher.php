<?php

class Programacion_Fe_Wgt_ContenidoEditarVoucher
{
	public function render()
	{
		$idVoucher = $_POST['idVoucher'];

		unset($_SESSION['_prepareAgregarVouchers']['archivos']);

		$tblPrpOrdenPagoDetalleArchivo = new Programacion_Ds_PrpOrdenPagoDetalleArchivo();
		$rsPrpOrdenPagoDetalleArchivo = $tblPrpOrdenPagoDetalleArchivo->getRow(['oda_id' => $idVoucher, 'oda_tipo_archivo' => 1, 'oda_eliminado' => 0]);

		$volt= new Volt();	  
		$volt->test_the_if = true;

		$volt->idVoucher = $idVoucher;
		$volt->rsPrpOrdenPagoDetalleArchivo = $rsPrpOrdenPagoDetalleArchivo;
		$volt->listadoVouchersGuardados = $listadoVouchersGuardados;

		echo $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_editar_voucher.tpl');
	}
}