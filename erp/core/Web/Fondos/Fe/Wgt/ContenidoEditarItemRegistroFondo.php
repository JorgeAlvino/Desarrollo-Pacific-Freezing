 <?php

class Fondos_Fe_Wgt_ContenidoEditarItemRegistroFondo
{
	public function render()
	{
		$idItem = $_POST['idItem'];

		$listaFondoDetalle = $_SESSION['_prepareFondo']['listaFondoDetalle'];

		$itemFondo = [];

		foreach($listaFondoDetalle as $key => $item)
		{
			if($key == $idItem)
			{
				$itemFondo = $item;
			}
		}

		$volt= new Volt();

	  $volt->test_the_if = true;

	  $volt->idItem = $idItem;
	  $volt->itemFondo = $itemFondo;

	  echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_editar_item_registro_fondo.tpl');

	}
}