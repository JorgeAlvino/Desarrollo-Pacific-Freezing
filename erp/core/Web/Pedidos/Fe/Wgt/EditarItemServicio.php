<?php

class Pedidos_Fe_Wgt_EditarItemServicio
{
	public function render()
	{
		$idItem = $_POST['idItem'];

		$listaDetalleServicio = $_SESSION['_prepareServicio']['listaDetalleServicio'];

		$itemServicio = [];

		foreach($listaDetalleServicio as $key => $item)
		{
			if($key == $idItem)
			{
				$itemServicio = $item;
			}
		}

		if($itemServicio['centro_costo'] != '')
		{
			$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

			$rsCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($itemServicio['centro_costo']);
		}

		$tblServicioTipo = new Pedidos_Ds_ServicioTipo();

		$rsServicioTipos = $tblServicioTipo->getAll(['set_estado' => 1]);

		$volt= new Volt();

	  $volt->test_the_if = true;

	  $volt->idItem = $idItem;
	  $volt->itemServicio = $itemServicio;
	  $volt->rsCentroCosto = $rsCentroCosto;
	  $volt->rsServicioTipos = $rsServicioTipos;

	  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_editar_item_servicio.tpl');

	}
}