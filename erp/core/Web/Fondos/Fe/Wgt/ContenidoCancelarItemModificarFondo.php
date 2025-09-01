<?php

class Fondos_Fe_Wgt_ContenidoCancelarItemModificarFondo
{
	public function render()
	{
		$idItemFondo = $_POST['idItem'];

		$volt= new Volt();
		$volt->test_the_if = true;

	  $volt->idItemFondo = $idItemFondo;  

	  echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_cancelar_item_modificar_fondo.tpl');
	}
}