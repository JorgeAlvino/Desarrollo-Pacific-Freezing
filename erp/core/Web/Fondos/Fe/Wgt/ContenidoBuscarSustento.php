<?php

class Fondos_Fe_Wgt_ContenidoBuscarSustento
{
	public function render()
	{
		$idFondoDetalle = $_POST['idItem'];

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$rsDcnDocumento = $tblDcnDocumento->getDocumentos();

		$tblFondoDetalle = new Fondos_Ds_FondoDetalle();
		$rsFondoDetalle = $tblFondoDetalle->getRow(['fod_id' => $idFondoDetalle]);

		$tblFondo = new Fondos_Ds_Fondo();
		$rsFondo = $tblFondo->getRow(['fon_id' => $rsFondoDetalle['fod_fon_id']]);

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->idFondoDetalle = $idFondoDetalle;
		$volt->rsFondo = $rsFondo;
		$volt->rsDcnDocumento = $rsDcnDocumento;

		echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_buscar_sustento.tpl');
	}
}