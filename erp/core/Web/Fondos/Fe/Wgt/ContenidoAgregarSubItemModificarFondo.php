 <?php

class Fondos_Fe_Wgt_ContenidoAgregarSubItemModificarFondo
{
	public function render()
	{
		$idItem = $_POST['idItem'];

		$tblFondoDetalle = new Fondos_Ds_FondoDetalle();

		$itemFondo = $tblFondoDetalle->getRow(['fod_id' => $idItem]);

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->idItem = $idItem;
		$volt->itemFondo = $itemFondo;

		echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_agregar_sub_item_modificar_fondo.tpl');
	}
}