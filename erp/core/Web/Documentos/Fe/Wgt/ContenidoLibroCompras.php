<?php

class Documentos_Fe_Wgt_ContenidoLibroCompras
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

		$volt= new Volt();
		$volt->test_the_if = true;
		
		$volt->idDocumento = $idDocumento;
		$volt->rsDcnDocumento = $rsDcnDocumento;

		echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_libro_compras.tpl');
	}
}