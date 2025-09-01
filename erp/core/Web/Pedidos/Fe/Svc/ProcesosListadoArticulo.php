<?php

class Pedidos_Fe_Svc_ProcesosListadoArticulo
{
	public function listadoArticulos()
	{
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_pedidos']['listado_pedido']['filters'] = $_POST['params'];

			$params = json_decode($_POST['params']);
			//var_dump($params);
		}

		$tblArticulo = new Articulos_Ds_Articulo();

		$rsArticulos = $tblArticulo->getArticulosStock();

		$listadoArticulo = [];

		$response = array('data' => $listadoArticulo, 'count' => $rsArticulos['total']);

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function contenidoSincronizacion()
	{
		(new Pedidos_Fe_Wgt_SincronizarArticulo())->render();
	}

	public function sincronizarArticulo()
	{
		header('Content-Type: application/json');

		if ($_POST['codigoArticulo'] == '') {
			$error['codigoArticulo'] = 'Ingrese el código de artículo';
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idAlmacen = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];

		unset($output);
		//echo 'php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSincronizarArticulo.php ".$_POST['codigoArticulo'] . " " . $idEmpresa . " " . $idAlmacen; exit();
		exec('php -f ' . DOC_ROOT . DS . 'crud' . DS . "crudSincronizarArticulo.php " . $_POST['codigoArticulo'] . " " . $idEmpresa . " " . $idAlmacen, $output, $status);

		$response = json_decode($output[1]);

		$tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

		if ($response->status == 2) {
			$rsArticulo = $tblArticuloEmpresa->getProductosStockAlamacenesPorId($response->articulo_id, $idEmpresa);
			
		}
		
		$valores = $tblArticuloEmpresa->getValidStockNuevo($_POST['codigoArticulo'],$response->articulo_id);
		

		$volt = new Volt();
		$volt->test_the_if = true;

		$volt->rsArticulo = $rsArticulo;
		$volt->msj_status = $response->msj;
		$volt->status = $response->status;

		$html_response =  $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_informacion_articulo_sincronizacion.tpl');

		echo json_encode(['status' => $response->status, 'html' => $html_response, 'data' => $rsArticulo]);
	}
	
	
	public function sincronizarArticuloNuevo()
	{
		header('Content-Type: application/json');

		if ($_POST['codigoArticulo'] == '') {
			$error['codigoArticulo'] = 'Ingrese el código de artículo';
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idAlmacen = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];

		unset($output);
		//echo 'php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSincronizarArticulo.php ".$_POST['codigoArticulo'] . " " . $idEmpresa . " " . $idAlmacen; exit();
		exec('php -f ' . DOC_ROOT . DS . 'crud' . DS . "crudSincronizarArticulo.php " . $_POST['codigoArticulo'] . " " . $idEmpresa . " " . $idAlmacen, $output, $status);

		$response = json_decode($output[1]);
		
		$tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

		if ($response->status == 2) {
			//$rsArticulo = $tblArticuloEmpresa->getProductosStockAlamacenesPorId($response->articulo_id, $idEmpresa);
			//var_dump($rsArticulo);
			
			$articulo = $tblArticuloEmpresa->getValidStockNuevo($_POST['codigoArticulo'],$response->articulo_id);
		}
		
		echo json_encode(['data' => $articulo]);
	}
	
	public function sincronizarArticuloPedido()
	{
		header('Content-Type: application/json');

		if ($_POST['codigoArticulo'] == '') {
			$error['codigoArticulo'] = 'Ingrese el código de artículo';
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idAlmacen = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];

		unset($output);
		//echo 'php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSincronizarArticulo.php ".$_POST['codigoArticulo'] . " " . $idEmpresa . " " . $idAlmacen; exit();
		exec('php -f ' . DOC_ROOT . DS . 'crud' . DS . "crudSincronizarArticulo.php " . $_POST['codigoArticulo'] . " " . $idEmpresa . " " . $idAlmacen, $output, $status);

		$response = json_decode($output[1]);

		//var_dump($response->articulo_id);
		
		$tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

		if ($response->status == 2) {
			//$rsArticulo = $tblArticuloEmpresa->getProductosStockAlamacenesPorId($response->articulo_id, $idEmpresa);
			//var_dump($rsArticulo);
			
			$articulo = $tblArticuloEmpresa->getValidStockNuevo($_POST['codigoArticulo'],$response->articulo_id);
		}
		
		
		
		R::update(TBL_PEDIDO_DETALLE, ['pdd_art_id' => $articulo['art_id']], 'pdd_id', $_POST['codigoPedidoDetalle']);
		
		echo json_encode(['status' => 2]);
	}

	public function contenidoAsingarPrecio()
	{
		(new Pedidos_Fe_Wgt_SincronizarArticuloAsignarPrecio())->render();
	}

	public function buscarArticulo()
	{
		header('Content-Type: application/json');

		if ($_POST['codigoArticulo'] == '') {
			$error['codigoArticulo'] = 'Ingrese el código de artículo';
		}

		if (count($error) > 0) {
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idAlmacen = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];

		$tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

		$rsArticulo = $tblArticuloEmpresa->getProductosStockAlamacenesPorCodigo($_POST['codigoArticulo'], $idEmpresa);

		if (count($rsArticulo) > 0) {
			$status = 2;
		} else {
			$status = 1;
		}

		$volt = new Volt();
		$volt->test_the_if = true;

		$volt->rsArticulo = $rsArticulo;

		$html_response =  $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_informacion_articulo_buscado.tpl');

		echo json_encode(['status' => $status, 'html' => $html_response]);
	}

	public function actualizarPrecioVenta()
	{
		header('Content-Type: application/json');

		if (count($_POST['LA_iptIdArticuloStock']) > 0) {
			$error['LA_iptIdArticuloStock'] = 'No esta definido los datos';
		}

		if (count($error) > 0) {
			$status = 1;
		}

		$tblArticuloStock = new Articulos_Ds_ArticuloStock();
		$tblArticuloCambioPrecio = new Articulos_Ds_ArticuloCambioPrecio();

		foreach ($_POST['LA_iptIdArticuloStock'] as $item) {
			
			$rsArticuloPrecioAntiguo = $tblArticuloStock->getRow(['ars_id' => $item]);
			
			$datos['ars_precio_venta'] = $_POST['LA_iptArticuloPrecioVenta' . $item];

			$tblArticuloStock->update($datos, ['conditions' => 'ars_id = ?', 'bind' => [$item]]);
			
			if($rsArticuloPrecioAntiguo['ars_precio_venta'] != $_POST['LA_iptArticuloPrecioVenta' . $item]){
				
				$data = [
					'artcp_ars_id' => $item,
					'artcp_art_id' => $rsArticuloPrecioAntiguo['ars_art_id'],
					'artcp_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
					'artcp_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
					'artcp_precio_antiguo' => $rsArticuloPrecioAntiguo['ars_precio_venta'],
					'artcp_precio_nuevo' => $_POST['LA_iptArticuloPrecioVenta' . $item],
					'artcp_emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
					'artcp_loc_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],
					];
				
				$tblArticuloCambioPrecio->insert($data);
				
			}
			
			
		}

		$status = 2;

		$response = ['status' => $status];

		echo json_encode($response);
	}

	public function listadoArticuloFamilia()
	{
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_pedidos']['listado_articulo_familia']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblArticuloFamilia = new Articulos_Ds_ArticuloFamiliaEmpresa();
		$rsArticuloFamilia = $tblArticuloFamilia->getArticuloFamiliaEmpresa($params);

		$listadoArticuloFamilia = [];
		foreach ($rsArticuloFamilia['rs'] as $articuloFamilia) {
			$listadoArticuloFamilia[] = [
				'afe_id'	=> $articuloFamilia['afe_id'],
				'codigo'	=> $articuloFamilia['afa_codigo'],
				'nombre'	=> $articuloFamilia['afa_nombre'],
				'empresa'	=> $articuloFamilia['emp_razon_social'],
				'alias'		=> $articuloFamilia['afe_alias'],
			];
		}

		$response = array('data' => $listadoArticuloFamilia, 'count' => $rsArticuloFamilia['total']);

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function sincronizarArticuloFamilia()
	{
		unset($output);
		exec('php -f ' . DOC_ROOT . DS . 'sync' . DS . "syncArticuloFamilia.php", $output, $status);
		var_dump("OUTPUT");
		var_dump($output);
		var_dump("STATUS");
		var_dump($status);
		exit();
	}
}
