<?php

class Facturacion_Fe_Wgt_ContenidoDatosCertificacion
{
	public function render($idDocumento = '')
	{
		$volt= new Volt();

    $volt->test_the_if = true;

		if($idDocumento != '')
		{
			$tblFctDocumentoCertificacion = new Facturacion_Ds_FctDocumentoCertificacion();
			$rsFctDocumentoCertificacion = $tblFctDocumentoCertificacion->getUltimo($idDocumento);

			if($rsFctDocumentoCertificacion !== FALSE)
			{
    		$volt->nombreArchivo = $rsFctDocumentoCertificacion['dcr_nombre_archivo'];
    		$volt->idEmpresa = $rsFctDocumentoCertificacion['dcr_emp_id'];
			}
		}

    return $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_datos_certificacion.tpl');
	}
}