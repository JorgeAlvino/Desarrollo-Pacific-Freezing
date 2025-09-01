<?php

class Facturacion_Fe_Wgt_ConsultarDocumento
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];

		$volt= new Volt();

		$tblFctDocumento = new Facturacion_Ds_FctDocumento();/*
		$tblFctDocumentoCertificacion = new Facturacion_Ds_FctDocumentoCertificacion();
		$tblFctDocumentoSunat = new Facturacion_Ds_FctDocumentoSunat();*/

		$rsFctDocumento = $tblFctDocumento->getDocumentoCabecera($idDocumento);
		$wgtContenidoDatosCertificacion = Facturacion_Fe_Wgt_ContenidoDatosCertificacion::render($idDocumento);
		$wgtContenidoDatosEnvio = Facturacion_Fe_Wgt_ContenidoDatosEnvio::render($idDocumento);

    $volt->test_the_if = true;

    $volt->rsFctDocumento = $rsFctDocumento;
    $volt->wgtContenidoDatosCertificacion = $wgtContenidoDatosCertificacion;
    $volt->wgtContenidoDatosEnvio = $wgtContenidoDatosEnvio;

    echo $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_consultar_documento.tpl');
	}
}