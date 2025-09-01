<?php

class Pedidos_Fe_Wgt_ModificarItemServicio
{
	public function render()
	{
		$idItem = $_POST['idItem'];

		$tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();

		$itemServicio = $tblServicioDetalle->getRow(['sed_id' => $idItem]);

		$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

		$rsCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($itemServicio['sed_ecc_id']);

		$volt= new Volt();

	  $volt->idItem = $idItem;
	  $volt->itemServicio = $itemServicio;
	  $volt->rsCentroCosto = $rsCentroCosto;

	  $volt->test_the_if = true;

	  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_modificar_item_servicio.tpl');
	}
}