<?php

class Documentos_Fe_Wgt_ContenidoCancelarCuota
{
	public function render()
	{
		$idCuota = $_POST['idCuota'];

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->idCuota = $idCuota;  

		echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_cancelar_cuota.tpl');
	}
}