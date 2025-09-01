<?php

class Noticias_Fe_Wgt_ContenidoRegistroItem
{
	public function render()
	{
		$idNoticia = 0;

		if (isset($_POST['idItem'])) {
			$idNoticia = $_POST['idItem'];
		}

		$volt = new Volt();

		$volt->idNoticia = $idNoticia;

		echo $volt->render(NOTICIAS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_agregar_item.tpl');
	}
}
