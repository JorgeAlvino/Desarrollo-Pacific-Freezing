<?php

class Requerimientos_Fe_Wgt_PosponerGrupoItems
{
	public function render()
	{
		$volt= new Volt();

	  $volt->test_the_if = true;

	  $volt->idRequerimientoDetalle = $_POST['idRequerimientoDetalle'];

	  echo $volt->render(REQUERIMIENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_posponer_grupo_items.tpl');
	}
}