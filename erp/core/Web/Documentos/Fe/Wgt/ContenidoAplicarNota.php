<?php

class Documentos_Fe_Wgt_ContenidoAplicarNota
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];
		$idNota = $_POST['idNota'];

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
		$rsDcnDocumentoNota = $tblDcnDocumento->getRow(['dcu_id' => $idNota]);

		$volt= new Volt();
		$volt->test_the_if = true;
		
		$volt->rsDcnDocumento = $rsDcnDocumento;
		$volt->rsDcnDocumentoNota = $rsDcnDocumentoNota;

		echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_aplicar_nota.tpl');
	}
}