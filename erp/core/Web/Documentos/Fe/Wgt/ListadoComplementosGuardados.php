<?php

class Documentos_Fe_Wgt_ListadoComplementosGuardados
{
	public function render($idDocumento = '')
	{
		$volt= new Volt();
	  
	  $volt->test_the_if = true;

	  if($idDocumento != '')
	  {
	  	$tblDcnDocumentoDcnComplemento = new Documentos_Ds_DcnDocumentoDcnComplemento();

	  	$rsDocumentoComplementos = $tblDcnDocumentoDcnComplemento->getDocumentosComplementos($idDocumento);	  	
	  }

	  $volt->rsDocumentoComplementos = $rsDocumentoComplementos;
	  
	  return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_listado_complementos_guardados.tpl');

	}
}