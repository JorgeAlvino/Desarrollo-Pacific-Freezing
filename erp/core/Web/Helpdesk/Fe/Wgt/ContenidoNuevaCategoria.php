<?php

class Helpdesk_Fe_Wgt_ContenidoNuevaCategoria
{
	public function render()
	{
		$tblCategoria = new Helpdesk_Ds_Categoria();

		$rsCategorias = $tblCategoria->getAll(['hca_padre' => 0, 'hca_eliminado' => 0]);

		$volt= new Volt();

	  $volt->rsCategorias = $rsCategorias;

	  $volt->test_the_if = true;

	  echo $volt->render(HELPDESK_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_nueva_categoria.tpl');

	}
}