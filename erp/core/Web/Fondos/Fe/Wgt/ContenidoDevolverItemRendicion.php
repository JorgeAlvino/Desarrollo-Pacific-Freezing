<?php

class Fondos_Fe_Wgt_ContenidoDevolverItemRendicion
{
	public function render()
	{
		$idItemRendicion = $_POST['idItemRendicion'];

		$volt= new Volt();
		$volt->test_the_if = true;

		$tblRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();

		$rsRendicionDetalle = $tblRendicionDetalle->getRow(['frd_id' => $idItemRendicion]);

	  $volt->idItemRendicion = $idItemRendicion;
	  $volt->rsRendicionDetalle = $rsRendicionDetalle;

	  echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_devolver_item_rendicion.tpl');
	}
}