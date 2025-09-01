<?php

class Documentos_Fe_Wgt_ContenidoDesaprobarAdmDocumentoNuevo
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->idDocumento = $idDocumento;  

		echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_desaprobar_adm_documento_nuevo.tpl');
	}
}