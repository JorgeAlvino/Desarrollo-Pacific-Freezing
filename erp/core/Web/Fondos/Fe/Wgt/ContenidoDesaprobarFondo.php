<?php

class Fondos_Fe_Wgt_ContenidoDesaprobarFondo
{
	public function render()
	{
		$idFondo = $_POST['idFondo'];

		$volt= new Volt();
		$volt->test_the_if = true;

	  $volt->idFondo = $idFondo;  

	  echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_desaprobar_fondo.tpl');
	}
}