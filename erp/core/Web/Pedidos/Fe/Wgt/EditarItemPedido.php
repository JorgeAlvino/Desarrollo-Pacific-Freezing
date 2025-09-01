<?php

class Pedidos_Fe_Wgt_EditarItemPedido
{
	public function render()
	{
		$idProducto = $_POST['idProducto'];
		$idColaborador = $_POST['idColaborador'];

		$tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

		$listaDetallePedido = $_SESSION['_preparePedido']['listaDetallePedido'];

		$itemProducto = array();

		foreach($listaDetallePedido[$idColaborador] as $item)
		{
			if($item['idProducto'] == $idProducto)
			{
				$itemProducto = $item;
			}
		}

		if($itemProducto['esNuevo'] == 0)
		{
			$rsProducto = $tblArticuloEmpresa->getProductoStock($idProducto);
		}
		
		if($itemProducto['centroCosto'] != '')
		{
			$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

			$rsCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($itemProducto['centroCosto']);
		}

		for ($i = 0; $i <= 10; $i++) //ojo con el 10
		{
			if($i == $itemProducto['nro_cuota'])
			{
				$selected = ' selected="selected"';
			}
			else
			{
				$selected = '';
			}

			$options.= '<option value="'.$i.'"'.$selected.'>'.$i.'</option>';
		}

		//var_dump($itemProducto);

		$volt= new Volt();

	  $volt->rsProducto = $rsProducto;
	  $volt->itemProducto = $itemProducto;
	  $volt->optionsNroCuotas = $options;
	  $volt->idColaborador = $idColaborador;
	  $volt->rsCentroCosto = $rsCentroCosto;

	  $volt->test_the_if = true;

	  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_editar_item_pedido.tpl');

	}
}