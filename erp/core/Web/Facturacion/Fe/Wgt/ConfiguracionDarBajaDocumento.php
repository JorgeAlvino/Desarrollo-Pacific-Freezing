<?php

class Facturacion_Fe_Wgt_ConfiguracionDarBajaDocumento
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];

		$volt = new Volt();
		
    $volt->test_the_if = true;

		if($idDocumento != '')
		{
			$tblFctDocumento = new Facturacion_Ds_FctDocumento();

			$rsFctDocumento = $tblFctDocumento->getRow(['doc_id' => $idDocumento]);

			$volt->rsFctDocumento = $rsFctDocumento;
		}
		else
		{
			$volt->msjError = 'No esta establecido el documento a aprobar';
		}
    
    echo $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_configuracion_dar_baja_documento.tpl');
	}
}