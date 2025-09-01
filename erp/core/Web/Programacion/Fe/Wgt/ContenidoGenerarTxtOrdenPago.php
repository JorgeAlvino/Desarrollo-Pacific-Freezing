<?php

class Programacion_Fe_Wgt_ContenidoGenerarTxtOrdenPago
{
    public function render()
    {
        $idOrdenPago = $_POST['idOrdenPago'];

        $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
        $tblPrpOrdenPagoArchivo = new Programacion_Ds_PrpOrdenPagoArchivo();

        $rsPrpOrdenPago = $tblPrpOrdenPago->getRow(['pop_id' => $idOrdenPago]);
        $wgtContenidoArchivoTxt = Programacion_Fe_Wgt_ContenidoDatosArchivoTxt::render($idOrdenPago);

        $rsPrpOrdenPagoArchivo = $tblPrpOrdenPagoArchivo->getRow(['poa_pop_id' => $idOrdenPago, 'poa_tipo_archivo' => 1]); // Tipo archivo txt

        $volt = new Volt();
        $volt->test_the_if = true;

        $volt->rsPrpOrdenPago = $rsPrpOrdenPago;
        $volt->wgtContenidoArchivoTxt = $wgtContenidoArchivoTxt;

        echo $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_generar_txt_orden_pago.tpl');
    }
}
