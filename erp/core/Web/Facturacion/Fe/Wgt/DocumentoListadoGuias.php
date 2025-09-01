<?php

class Facturacion_Fe_Wgt_DocumentoListadoGuias
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];

		$volt= new Volt();
    $volt->test_the_if = true;

    if($idDocumento != '')
    {
    	$tblFctDocumentoGuia = new Facturacion_Ds_FctDocumentoGuia();

    	$rsFctDocumentoGuias  = $tblFctDocumentoGuia->getAll(['dog_doc_id' => $idDocumento]);

    	$volt->listadoGuias = $rsFctDocumentoGuias;

    	$volt->modificacion = 1;
    }
		else
		{
			$listadoGuias = $_SESSION['_prepareDocumento']['guias'];

    	$volt->listadoGuias = $listadoGuias;
			
			$volt->modificacion = 0;
		}

    return $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_documento_listado_guias.tpl');
	}
}