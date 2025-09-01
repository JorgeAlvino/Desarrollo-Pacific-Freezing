<?php

class Programacion_Fe_Wgt_ContenidoEditarConstanciaPago
{
	public function render()
	{
		$idArchivo = $_POST['idArchivo'];

		unset($_SESSION['_prepareEjecutarOrdenPago']['archivos']);

		$tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();
		$rsPrpOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->getRow(['poa_id' => $idArchivo]);

		$volt= new Volt();	  
		$volt->test_the_if = true;

		$volt->idArchivo = $idArchivo;
		$volt->rsPrpOrdenPagoArchivo = $rsPrpOrdenPagoArchivo;

		echo $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_editar_constancia_pago.tpl');
	}
}