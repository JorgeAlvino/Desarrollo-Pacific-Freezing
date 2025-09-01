<?php

class Facturacion_Fe_Wgt_CambiarTipoDocumento
{
	public function render()
	{
		$idTipoDocumento = $_SESSION['_prepareDocumento']['tipo_documento'];

		$volt= new Volt();

		$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();

		$rsFctTipoDocumento = $tblFctTipoDocumento->getAll(['tdd_estado' => 1]);

    $volt->test_the_if = true;

    $volt->idTipoDocumento = $idTipoDocumento;
    $volt->rsFctTipoDocumento = $rsFctTipoDocumento;

    echo $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_cambiar_tipo_documento.tpl');
	}
}