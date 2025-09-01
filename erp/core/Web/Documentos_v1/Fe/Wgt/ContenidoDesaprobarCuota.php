<?php

class Documentos_Fe_Wgt_ContenidoDesaprobarCuota
{
	public function render()
	{
		$idCuota = $_POST['idCuota'];

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->idCuota = $idCuota;  

		echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_desaprobar_cuota.tpl');
	}
}