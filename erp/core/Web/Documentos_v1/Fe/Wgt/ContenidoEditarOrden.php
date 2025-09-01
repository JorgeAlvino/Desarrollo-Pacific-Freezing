<?php

class Documentos_Fe_Wgt_ContenidoEditarOrden
{
	public function render()
	{
		$idOrden = $_POST['idOrden'];
		
		$tblDcnDocumentoOrdenPago = new Documentos_Ds_DcnDocumentoOrdenPago();

		$rsDcnDocumentoOrdenPago = $tblDcnDocumentoOrdenPago->getRow(['op_id' => $idOrden]);

		$volt= new Volt();
		$volt->test_the_if = true;
		
		
		$volt->rsDcnDocumentoOrdenPago = $rsDcnDocumentoOrdenPago;

		echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_editar_orden.tpl');
	}
}