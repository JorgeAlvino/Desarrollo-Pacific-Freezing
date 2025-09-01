<?php

class Documentos_Fe_Wgt_ContenidoPrepararProgramacionDocumento
{
	public function render()
	{
		$volt = new Volt();
	  $volt->test_the_if = true;


	  $idDocumento = $_POST['idDocumento'];

	  $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

	  $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

	  if($rsDcnDocumento !== FALSE)
	  {
	  	$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
	  	$tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();

	  	$rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsDcnDocumento['dcu_tim_id']]);

	  	$rsDcnDocumento['dcu_importe_neto_pagado'] = bmgToDecimal($rsDcnDocumento['dcu_importe_neto_pagado'], 2);

	  	$rsDcnDocumento['importe_restante'] = bmgToDecimal(($rsDcnDocumento['dcu_importe_neto'] - $rsDcnDocumento['dcu_importe_neto_pagado']), 2);

	  	$rsPeriodoSemanaIsoRestantes = $tblPeriodoSemanaIso->getPeriodoSemanaPosteriores();

	  	$volt->rsDcnDocumento = $rsDcnDocumento;
	  	$volt->rsTipoMoneda = $rsTipoMoneda;
	  	$volt->rsPeriodoSemanaIsoRestantes = $rsPeriodoSemanaIsoRestantes;
	  }

	  return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_preparar_programacion_documento.tpl');
	}
}