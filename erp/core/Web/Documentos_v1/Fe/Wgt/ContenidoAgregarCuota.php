<?php

class Documentos_Fe_Wgt_ContenidoAgregarCuota
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$tblDcnDocumentoCuota = new Documentos_Ds_DcnDocumentoCuota();
		$tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();

		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
		$rsDcnDocumentoCuota = $tblDcnDocumentoCuota->getAll(['dcc_dcu_id' => $idDocumento, 'dcc_eliminado' => 0]);
		$numeroCuota = count($rsDcnDocumentoCuota) + 1;
		$rsPeriodoSemanaIsoRestantes = $tblPeriodoSemanaIso->getPeriodoSemanaPosteriores();

		$volt= new Volt();
		$volt->test_the_if = true;
		
		$volt->rsDcnDocumento = $rsDcnDocumento;
		$volt->rsPeriodoSemanaIsoRestantes = $rsPeriodoSemanaIsoRestantes;
		$volt->rsDcnDocumentoCuota = $rsDcnDocumentoCuota;
		$volt->numeroCuota = $numeroCuota;

		echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_agregar_cuota.tpl');
	}
}