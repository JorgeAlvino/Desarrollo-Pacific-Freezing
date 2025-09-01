<?php

class Documentos_Fe_Wgt_ContenidoAplicarRetencionCuota
{
	public function render()
	{
		$idCuota = $_POST['idCuota'];

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
		$tblFctTipoMonedaCambio = new Facturacion_Ds_FctTipoMonedaCambio();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

		$rsDcnDocumentoCuota = $tblDcnDocumentoCuota->getRow(['dcc_id' => $idCuota]);
		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $rsDcnDocumentoCuota['dcc_dcu_id']]);
		$valorTipoCambio = $tblFctTipoMonedaCambio->getTipoCambioFecha($rsDcnDocumento['dcu_fecha_emision']);
		$rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsDcnDocumento['dcu_tim_id']]);
		$rsTiposMonedas = $tblFctTipoMoneda->getAll();

		$volt= new Volt();	  
		$volt->test_the_if = true;

		$volt->idCuota = $idCuota;
		$volt->rsDcnDocumento = $rsDcnDocumento;
		$volt->rsDcnDocumentoCuota = $rsDcnDocumentoCuota;
		$volt->valorTipoCambio = $valorTipoCambio;
		$volt->rsTipoMoneda = $rsTipoMoneda;
		$volt->rsTiposMonedas = $rsTiposMonedas;

		echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_aplicar_retencion_cuota.tpl');
	}
}