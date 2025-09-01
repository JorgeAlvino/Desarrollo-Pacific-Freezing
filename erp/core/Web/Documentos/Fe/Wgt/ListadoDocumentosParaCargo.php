<?php

class Documentos_Fe_Wgt_ListadoDocumentosParaCargo	
{
	public function render($tipo = 'nuevo', $idDocumentoCargo = '')
	{
		$volt= new Volt();
	  
	  $volt->test_the_if = true;

	  $volt->tipo = $tipo;
	  $volt->idDocumentoCargo = $idDocumentoCargo;
  
	  return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_listado_documentos_para_cargo.tpl');

	}
}