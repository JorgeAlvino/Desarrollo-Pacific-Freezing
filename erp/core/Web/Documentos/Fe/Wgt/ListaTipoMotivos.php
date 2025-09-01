<?php

class Documentos_Fe_Wgt_ListaTipoMotivos
{
	public function render()
	{
		$idTipoDocumento = $_POST['idTipoDocumento'];

		$tblDcnTipoMotivo = new Documentos_Ds_DcnTipoMotivo();

		$rsDcnTipoMotivo = $tblDcnTipoMotivo->getAllInOrder(['dtm_tdo_id' => $idTipoDocumento], 'dtm_descripcion');

		$volt= new Volt();	  
		$volt->test_the_if = true;

		$volt->rsDcnTipoMotivo = $rsDcnTipoMotivo;

		return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_tipos_motivo.tpl');

	}
}