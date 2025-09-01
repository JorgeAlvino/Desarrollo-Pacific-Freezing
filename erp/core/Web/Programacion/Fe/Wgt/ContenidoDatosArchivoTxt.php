<?php

class Programacion_Fe_Wgt_ContenidoDatosArchivoTxt
{
	public function render($idOrdenPago = '')
	{
		$volt= new Volt();

    $volt->test_the_if = true;

		if($idOrdenPago != '')
		{
			$tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();
			$rsPrpOrdenPagoArchivoTxt = $tblPrpOrdenPagoArchivo->getRow(['poa_pop_id' => $idOrdenPago, 'poa_tipo_archivo' => 1]); // Tipo archivo txt

			if($rsPrpOrdenPagoArchivoTxt !== FALSE)
			{
    		$volt->rsPrpOrdenPagoArchivoTxt = $rsPrpOrdenPagoArchivoTxt;
			}
		}

    return $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_archivo_txt.tpl');
	}
}