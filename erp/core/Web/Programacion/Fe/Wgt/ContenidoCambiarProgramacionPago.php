<?php

class Programacion_Fe_Wgt_ContenidoCambiarProgramacionPago
{
	public function render()
	{
		$idProgramacionItem = $_POST['idProgramacionItem'];

		$volt= new Volt();	  
	  $volt->test_the_if = true;

	  $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
	  $tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();

	  $rsSemanaPosteriores = $tblPeriodoSemanaIso->getPeriodoSemanaActualyPosteriores();
	  $rsPrpProgramacionDetalle = $tblPrpProgramacionDetalle->getRow(['pgd_id' => $idProgramacionItem]);
	  
	  $volt->idProgramacionItem = $idProgramacionItem;
	  $volt->rsSemanaPosteriores = $rsSemanaPosteriores;
	  $volt->rsPrpProgramacionDetalle = $rsPrpProgramacionDetalle;

	  echo $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_cambiar_programacion_pago.tpl');
	}
}