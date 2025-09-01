<?php

class Documentos_Fe_Wgt_ContenidoVerArchivo
{
	public function render()
	{
		$idArchivo = $_POST['idArchivo'];

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$tblDcnDocumentoArchivo = new Documentos_Ds_DcnDocumentoArchivo();
		
		$rsDcnDocumentoArchivo = $tblDcnDocumentoArchivo->getRow(['dca_id' => $idArchivo, 'dca_estado' => 1]);
		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $rsDcnDocumentoArchivo['dca_dcu_id']]);

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->rsDcnDocumentoArchivo = $rsDcnDocumentoArchivo;
		$volt->rsDcnDocumento = $rsDcnDocumento;  

		echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_archivo.tpl');
	}
}