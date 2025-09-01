<?php

class Requerimientos_Fe_Wgt_PriorizarItem
{
	public function render()
	{
		$tblPeriodoSemana = new Main_Ds_PeriodoSemana();

		$rsPeriodoSemana = $tblPeriodoSemana->getPeriodoSemanaPriorizar();

		$rsPeriodoSemanaTrabajo = $tblPeriodoSemana->getPeriodoSemanaActual();
		
		$volt= new Volt();

	  $volt->test_the_if = true;

	  $volt->rsPeriodoSemana = $rsPeriodoSemana;
	  $volt->rsPeriodoSemanaTrabajo = $rsPeriodoSemanaTrabajo;

	  $volt->idPedido = $_POST['idPedido'];
	  $volt->idPedidoDetalle = $_POST['idPedidoDetalle'];

	  echo $volt->render(REQUERIMIENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_priorizar_item.tpl');
	}
}