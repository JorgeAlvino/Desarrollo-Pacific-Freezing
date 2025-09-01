<?php

class Pedidos_Fe_Wgt_ModificarItemPedido
{
	public function render()
	{
		$idDetalle = $_POST['idPedidoDetalle'];

		$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
		$tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();
		$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

		$rsPedidoDetalle = $tblPedidoDetalle->getRow(array('pdd_id' => $idDetalle));

		if($rsPedidoDetalle['pdd_es_nuevo'] == 1)
		{
			$rsProducto = array('nombreProducto' => $rsPedidoDetalle['pdd_art_nombre'],
													'esNuevo' => 1);
		}
		else
		{
			$rsProducto = $tblArticuloEmpresa->getProductoStock($rsPedidoDetalle['pdd_art_id'], $rsPedidoDetalle['pdd_emp_id_destino'], $rsPedidoDetalle['pdd_emo_id_destino']);
		}
		
		$rsProducto['cantidad'] = $rsPedidoDetalle['pdd_cantidad'];
		$rsProducto['pdd_prs_id'] = $rsPedidoDetalle['pdd_prs_id'];
		$rsProducto['pdd_descontar'] = $rsPedidoDetalle['pdd_descontar'];
		$rsProducto['comentario'] = $rsPedidoDetalle['pdd_comentario'];

		for ($i = 1; $i <= 10; $i++) //ojo con el 6
		{
			if($i == $rsPedidoDetalle['pdd_nro_cuota'])
			{
				$selected = ' selected="selected"';
			}
			else
			{
				$selected = '';
			}

			$options.= '<option value="'.$i.'"'.$selected.'>'.$i.'</option>';
		}

		if($rsPedidoDetalle['pdd_ecc_id'] != '')
		{
			$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($rsPedidoDetalle['pdd_ecc_id']);
		}

		//var_dump($rsProducto);
		$volt= new Volt();

	  $volt->rsProducto = $rsProducto;

	  $volt->idPedidoDetalle = $idDetalle;

	  $volt->optionsNroCuotas = $options;

	  $volt->rsCentroCosto = $rsEmpresaCentroCosto;

	  $volt->test_the_if = true;

	  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_modificar_item_pedido.tpl');

	}
}