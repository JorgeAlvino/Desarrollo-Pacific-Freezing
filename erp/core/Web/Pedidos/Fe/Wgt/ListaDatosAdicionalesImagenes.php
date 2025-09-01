<?php

class Pedidos_Fe_Wgt_ListaDatosAdicionalesImagenes
{
	public function render()
	{
		$idProducto = $_POST['idProducto'];
		$idColaborador	 = $_POST['idColaborador'];
		//var_dump($_SESSION['_preparePedido']['listaDetallePedido']);
		foreach($_SESSION['_preparePedido']['listaDetallePedido'][$idColaborador] as $pKey => $pVal)
		{
			if($pVal['idProducto'] == $_POST['idProducto'])
			{
				$datosProducto = $pVal;		
			}					
		}

		$volt= new Volt();
		
		$volt->idProducto = $idProducto;
		$volt->idColaborador = $idColaborador;
		$volt->datosProducto = $datosProducto;

	  $volt->test_the_if = true;

	  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_datos_adicionales_imagenes.tpl');

	}
}