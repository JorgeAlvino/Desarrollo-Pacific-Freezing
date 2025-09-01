<?php

class Helpdesk_Fe_Wgt_ContenidoEditarCategoria
{
	public function render()
	{
		$tblCategoria = new Helpdesk_Ds_Categoria();

		$rsCategoria = $tblCategoria->getRow(['hca_id' => $_POST['idCategoria']]);

		$rsCategorias = $tblCategoria->getAll(['hca_padre' => 0, 'hca_eliminado' => 0]);

		$volt= new Volt();

	  $volt->rsCategoria = $rsCategoria;
	  $volt->rsCategorias = $rsCategorias;

	  $volt->test_the_if = true;

	  echo $volt->render(HELPDESK_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_editar_categoria.tpl');

	}
}