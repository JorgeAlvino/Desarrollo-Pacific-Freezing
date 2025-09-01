<?php

//Entidad de DB:Webapp Table:ws_articulo_ws_empresa
//Dependencias: ws_articulo y ws_empresa

ini_set('memory_limit', '1024M');
ini_set('max_execution_time', '300');

class Articulos_Ds_ArticuloEmpresa extends Fw_Ds_Ds
{
	protected $tableName = TBL_ARTICULO_EMPRESA;
	protected $depPrimary = TBL_ARTICULO;
	protected $depSecondary = TBL_EMPRESA;
	protected $depThid = TBL_ARTICULO_STOCK;

	private $tableId = 'are_id';
	private $tableEstado = '';

	public function getTable() {
		return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
	}

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function Listado($datos, $q){

		$listaCampos = [
			'art_nombre' => 'concat_ws(" - ", _art.art_codigo, IFNULL(_art.art_nombre, _are.are_alias))'
		];
		
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['_are' => $this->tableName])
			->joinLeft(['_art' => TBL_ARTICULO], '_are.are_art_id = _art.art_id', ['art_codigo','art_id', 'art_nombre' => 'concat_ws(" - ", _art.art_codigo, IFNULL(_art.art_nombre, _are.are_alias ))'])
			->where('_are.are_emp_id = :emp_id', ['emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], TRUE)
			->where('_art.art_estado = :art_estado', ['art_estado' => 1], TRUE)
			->group('_art.art_codigo');

		return $this->paramsNuevo('_are.are_id asc', $sql , json_decode($datos['params']) , $listaCampos);

	}

	protected function _prepare($type = '', $listDatos = [])
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(array('ae' => $this->tableName), array('are_id', 'are_alias'))
			->joinInner(array('ar' => $this->depPrimary), 'ae.are_art_id = ar.art_id', array('art_id', 'art_codigo', 'art_nombre'))
			->joinInner(array('em' => $this->depSecondary), 'ae.are_emp_id = em.emp_id', array('emp_id', 'emp_nombre'));

		if (is_array($listDatos)) {
			foreach ($listDatos as $key => $val) {
				$sql->where($key . ' = ?', $val);
			}
		}

		$sql->prepare();

		switch ($type) {
			case 'val':
				if ($sql->fetchRow()) {
					return true;
				} else {
					return false;
				}
				break;

			case 'row':
				return $sql->fetchRow();
				break;

			case 'all':
				return $sql->fetchAll();
				break;

			default:
				return false;
				break;
		}
	}

	public function rowExists($listDatos)
	{
		return $this->_prepare('val', $listDatos);
	}

	/*public function getRow($listDatos)
	{
		return $this->_prepare('row', $listDatos);
	}*/

	public function getProductosCodigo()
	{
		$listDatos = array('emp_id' => 6);

		$rsRecods = $this->_prepare('all', $listDatos);

		$dataFormat = array();

		if ($rsRecods !== FALSE) {
			foreach ($rsRecods as $item) {
				$dataFormat[] = array(
					'id' => $item['art_id'],
					'search' => $item['art_codigo'] . ' - ' . $item['art_nombre'],
					'codigo' => $item['art_codigo'],
					'nombre' => $item['art_nombre']
				);
			}
		}

		return $dataFormat;
	}

	public function getProductosStock($datoValor, $idEmpresa = '', $idEmpresaOrganizacion = '')
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(array('ae' => $this->tableName), array('are_id', 'are_alias'))
			->joinInner(array('ar' => TBL_ARTICULO), 'ae.are_art_id = ar.art_id', array('art_id', 'art_codigo', 'art_nombre'))
			->joinInner(array('em' => TBL_EMPRESA), 'ae.are_emp_id = em.emp_id', array('emp_id'))
			->joinLeft(array('at' => TBL_ARTICULO_STOCK), 'ar.art_id = at.ars_art_id', array('ars_id', 'ars_disponible', 'ars_precio', 'ars_ultimo', 'ars_precio_venta'))
			->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))
			->where('ar.art_estado = :art_estado', array('art_estado' => 1), TRUE)
			->where('at.ars_inactivo = :ars_inactivo', array('ars_inactivo' => 0), TRUE);
		/*if(is_array($datoValor))
			{
				if(key($datoValor) == 'codigo')
				{
					$sql->where('art_codigo LIKE :codigo', array('codigo' => '%'.$datoValor[key($datoValor)].'%'), TRUE);
				}
				elseif(key($datoValor) == 'nombre')
				{
					$sql->where('art_nombre LIKE :nombre', array('nombre' => '%'.$datoValor[key($datoValor)].'%'), TRUE);
				}
			}*/

		if ($datoValor != '') {
			$sql->where("CONCAT_WS(' ',art_codigo, IF(are_alias != '', are_alias, art_nombre)) LIKE :valor", array('valor' => '%' . $datoValor . '%'), TRUE);
		}
		
		/*if ($datoValor != '') {
			$sql->where("ar.art_codigo LIKE :valor", array('valor' => '%' . $datoValor . '%'), TRUE);
		}*/

		/*if ($idEmpresa == '') {
			$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		}*/

		if ($idEmpresa == '') {
			//$sql->where('emp_id = ?', (int)$rsEmpresa['emp_id']);
			$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
			
			$sql->where('emp_id = :emp_id', array('emp_id' => (int)$idEmpresa), TRUE);

			if ($idEmpresaOrganizacion == '') {
				$idEmpresaOrganizacion = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];
			}

			if ($idEmpresaOrganizacion) {
				$sql->where('ars_emo_id = :ars_emo_id', array('ars_emo_id' => (int)$idEmpresaOrganizacion), TRUE);
			}
			/*var_dump($idEmpresa);
				var_dump($idEmpresaOrganizacion);
				echo $sql->query();*/
			$sql->prepare();

			$rsProductosStock = $sql->fetchAll();
			
			//var_dump($rsProductosStock);

			$rsFormated = array();

			if ($rsProductosStock !== FALSE) {
				foreach ($rsProductosStock as $item) {
					
					$nuevoStock = '';
					
					$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

					$reservado = $tblPedidoDetalle->StockReservado($item['art_id'], $idEmpresa, $idEmpresaOrganizacion);

					if ((float)$reservado <= $item['ars_disponible']) {
						$nuevoStock =  (float)$item['ars_disponible'] - (float)$reservado;
					} else {
						$nuevoStock = '0.000000';
					}
					
				//	if($item['ars_disponible'] != '0.000000' || $nuevoStock != '0.000000'){
						
						$rsFormated[] = array(
						'id'					=> $item['art_id'],
						'id_stock'				=> $item['ars_id'],
						'codigo'				=> $item['art_codigo'],
						'codigo_nombre'			=> $item['art_codigo'] . ' - ' . ucwords(mb_strtolower($item['are_alias'] != '' ? $item['are_alias'] : $item['art_nombre'])),
						'nombre'				=> ucwords(mb_strtolower($item['are_alias'] != '' ? $item['are_alias'] : $item['art_nombre'])),
						'disponible'			=> (float)$nuevoStock,
						'disponible_almacen'	=> $item['ars_disponible'],
						'precio'				=> $item['ars_precio_venta'],
						'ultimo'				=> $item['ars_ultimo'],
						'medida'				=> $item['unm_nombre'],
						'reservado'				=> $reservado
						);
					//}

					
				}

				return $rsFormated;
			}
		}

		return array();
	}

	public function getProductoStock($idProducto = '', $idEmpresa = '', $idEmpresaOrganizacion = '')
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(array('ae' => $this->tableName), array('are_id', 'are_alias'))
			->joinInner(array('ar' => TBL_ARTICULO), 'ae.are_art_id = ar.art_id', array('art_id', 'art_codigo', 'art_nombre'))
			->joinInner(array('em' => TBL_EMPRESA), 'ae.are_emp_id = em.emp_id', array('emp_id'))
			->joinLeft(array('at' => TBL_ARTICULO_STOCK), 'ar.art_id = at.ars_art_id', array('ars_id', 'ars_disponible', 'ars_precio', 'ars_ultimo', 'ars_precio_venta'))
			->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))
			->where('art_id = :art_id', array('art_id' => (int)$idProducto), TRUE);

		if ($idEmpresa == '') {
			$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		}

		if ($idEmpresa != '') {
			$sql->where('emp_id = :emp_id', array('emp_id' => (int)$idEmpresa), TRUE);

			if ($idEmpresaOrganizacion == '') {
				$idEmpresaOrganizacion = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];
			}

			if ($idEmpresaOrganizacion) {
				$sql->where('ars_emo_id = :ars_emo_id', array('ars_emo_id' => (int)$idEmpresaOrganizacion), TRUE);
			}

			$sql->prepare();

			$rsProductoStock = $sql->fetchRow();

			$rsFormated = array();

			if ($rsProductoStock !== FALSE) {

				if ($rsProductoStock['are_alias'] != '') {
					$alias = '<br/><i>' . ucwords(mb_strtolower($rsProductoStock['are_alias'])) . '</i>';
				} else {
					$alias = '';
				}

				// Verificar los pendientes de atención
				$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

				$reservado = $tblPedidoDetalle->StockReservado($rsProductoStock['art_id'], $idEmpresa, $idEmpresaOrganizacion);

				if ((float)$reservado <= $rsProductoStock['ars_disponible']) {
					$nuevoStock = bmgToDecimal(($rsProductoStock['ars_disponible'] - $reservado), 6);
				} else {
					$nuevoStock = '0.000000';
				}

				$rsFormated = array(
					'id' => $rsProductoStock['art_id'],
					'id_stock' => $rsProductoStock['ars_id'],
					'codigo' => $rsProductoStock['art_codigo'],
					'nombre' => htmlentities(ucwords(mb_strtolower($rsProductoStock['are_alias'] != '' ? $rsProductoStock['are_alias'] : $rsProductoStock['art_nombre']))),
					'disponible' => $nuevoStock,
					'disponible_almacen' => $rsProductoStock['ars_disponible'],
					'precio' => $rsProductoStock['ars_precio_venta'],
					'ultimo' => $rsProductoStock['ars_ultimo'],
					'medida' => $rsProductoStock['unm_nombre'],
					'reservado' => $reservado
				);

				return $rsFormated;
			}
		}

		return array();
	}
	
	public function getValidStockNuevo($codigo, $idvalido){
		
		
		$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
		$idAlmacen = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];
		
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['at' => TBL_ARTICULO_STOCK]);
			
		$sql->where("at.ars_art_codigo = :valor", array('valor' => $codigo), TRUE);
		$sql->where("at.ars_emp_id = :emp", array('emp' => $idEmpresa),TRUE);
		$sql->where("at.ars_emo_id = :emo", array('emo' => $idAlmacen),TRUE);
		
		$sql->prepare();
		
		$data = $sql->fetchAll();
		
		foreach($data as $item){
			
			if($item['ars_art_id'] != $idvalido){
				
				R::update(TBL_ARTICULO_STOCK, ['ars_inactivo' => 1], 'ars_id', $item['ars_id']);	
			}else{
				R::update(TBL_ARTICULO_STOCK, ['ars_inactivo' => 0], 'ars_id', $item['ars_id']);	
			}
		}
		
		$art = new Fw_Ds_Select();

		$art->select()
			->from(['at' => TBL_ARTICULO_STOCK], ['ars_id', 'ars_art_id', 'ars_disponible', 'ars_precio', 'ars_ultimo', 'ars_precio_venta'])
			->joinLeft(['ae' => TBL_ARTICULO], 'at.ars_art_id = ae.art_id', ['art_id', 'art_codigo', 'art_nombre'])
			->joinLeft(['em' => TBL_EMPRESA], 'at.ars_emp_id = em.emp_id', ['emp_id', 'emp_nombre'])
			->joinLeft(['eo' => TBL_EMPRESA_ORGANIZACION], 'at.ars_emo_id = eo.emo_id', ['emo_id', 'emo_organizacion'])
			->joinLeft(['un' => TBL_UNIDAD_MEDIDA], 'ae.art_unm_id = un.unm_id', ['unm_id', 'unm_nombre']);
			
		$art->where("at.ars_art_id = :valor", array('valor' => $idvalido), TRUE);
		$art->where("at.ars_emp_id = :emp", array('emp' => $idEmpresa),TRUE);
		$art->where("at.ars_emo_id = :emo", array('emo' => $idAlmacen),TRUE);
		$art->where("at.ars_inactivo = :inact", array('inact' => 0),TRUE);
			
		$art->prepare();
		
		$articulo = $art->fetchRow();
		
		return $articulo;
	}

	public function getProductosStockAlamacenesPorId($datoValor, $idEmpresa = '')
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['at' => TBL_ARTICULO_STOCK], ['ars_id', 'ars_disponible', 'ars_precio', 'ars_ultimo', 'ars_precio_venta'])
			->joinLeft(['ae' => TBL_ARTICULO], 'at.ars_art_id = ae.art_id', ['art_id', 'art_codigo', 'art_nombre'])
			->joinLeft(['em' => TBL_EMPRESA], 'at.ars_emp_id = em.emp_id', ['emp_id', 'emp_nombre'])
			->joinLeft(['eo' => TBL_EMPRESA_ORGANIZACION], 'at.ars_emo_id = eo.emo_id', ['emo_id', 'emo_organizacion']);

		/*$sql->select()
					->from(array('ae' => $this->tableName), array('are_id','are_alias'))
					->joinInner(array('ar' => TBL_ARTICULO), 'ae.are_art_id = ar.art_id', array('art_id', 'art_codigo', 'art_nombre'))
					->joinInner(array('em' => TBL_EMPRESA), 'ae.are_emp_id = em.emp_id',array('emp_id', 'emp_nombre'))
					->joinLeft(array('at' => TBL_ARTICULO_STOCK), 'ar.art_id = at.ars_art_id', array('ars_id', 'ars_disponible', 'ars_precio', 'ars_ultimo', 'ars_precio_venta'))
					->joinLeft(array('eo' => TBL_EMPRESA_ORGANIZACION), 'at.ars_emo_id = eo.emo_id', array('emo_id', 'emo_organizacion'))
					->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'));				*/

		/*if(is_array($datoValor))
			{
				if(key($datoValor) == 'codigo')
				{
					$sql->where('art_codigo LIKE :codigo', array('codigo' => '%'.$datoValor[key($datoValor)].'%'), TRUE);
				}
				elseif(key($datoValor) == 'nombre')
				{
					$sql->where('art_nombre LIKE :nombre', array('nombre' => '%'.$datoValor[key($datoValor)].'%'), TRUE);
				}
			}*/

		if ($datoValor != '') {
			$sql->where("art_id = :valor", array('valor' => $datoValor), TRUE);

			//$sql->where('emp_id = ?', (int)$rsEmpresa['emp_id']);
			//$sql->where('emp_id = :emp_id', array('emp_id' => (int)$idEmpresa), TRUE);

			/*var_dump($idEmpresa);
				var_dump($idEmpresaOrganizacion);
				echo $sql->query();*/
			$sql->prepare();

			$rsProductosStock = $sql->fetchAll();
			
			
			$rsFormated = array();

			if ($rsProductosStock !== FALSE) {
				if ($idEmpresa != '') {
					$rsArticuloEmpresa = $this->getRow(['are_emp_id' => $idEmpresa, 'are_art_id' => $datoValor]);
				}

				foreach ($rsProductosStock as $item) {

					$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

					$reservado = $tblPedidoDetalle->StockReservado($item['art_id'], $idEmpresa, $idEmpresaOrganizacion);
					

					if ((float)$reservado <= $item['ars_disponible']) {
						$nuevoStock =  (float)$item['ars_disponible'] - (float)$reservado;
					} else {
						$nuevoStock = '0.000000';
					}

					$rsFormated[] = array(
						'id'                    => $item['art_id'],
						'id_stock'              => $item['ars_id'],
						'codigo'                => $item['art_codigo'],
						'codigo_nombre'         => $item['art_codigo'] . ' - ' . ucwords(mb_strtolower($rsArticuloEmpresa['are_alias'] != '' ? $rsArticuloEmpresa['are_alias'] : $item['art_nombre'])),
						'nombre'                => ucwords(mb_strtolower($item['are_alias'] != '' ? $item['are_alias'] : $item['art_nombre'])),
						'disponible'            => (float)$nuevoStock,
						'disponible_almacen'    => $item['ars_disponible'],
						'precio'                => $item['ars_precio_venta'],
						'ultimo'                => $item['ars_ultimo'],
						//'medida'              => $item['unm_nombre'],
						'reservado'             => $reservado,
						'empresa'               => ucwords(mb_strtolower($item['emp_nombre'])),
						'almacen'               => ucwords(mb_strtolower($item['emo_organizacion']))
					);
				}

				return $rsFormated;
			}
		}

		return array();
	}

	public function getProductosStockAlamacenesPorCodigo($datoValor, $idEmpresa = '')
	{
		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(['at' => TBL_ARTICULO_STOCK], ['ars_id', 'ars_disponible', 'ars_precio', 'ars_ultimo', 'ars_precio_venta'])
			->joinLeft(['ae' => TBL_ARTICULO], 'at.ars_art_id = ae.art_id', ['art_id', 'art_codigo', 'art_nombre'])
			->joinLeft(['em' => TBL_EMPRESA], 'at.ars_emp_id = em.emp_id', ['emp_id', 'emp_nombre'])
			->joinLeft(['eo' => TBL_EMPRESA_ORGANIZACION], 'at.ars_emo_id = eo.emo_id', ['emo_id', 'emo_organizacion'])
			->joinLeft(['am' => TBL_ARTICULO_EMPRESA], 'ae.art_id = am.are_art_id and at.ars_emp_id = am.are_emp_id', ['are_alias'])
			->where('ae.art_estado = :art_estado', array('art_estado' => 1), TRUE);

		if ($datoValor != '') {
			$sql->where("art_codigo = :valor", array('valor' => $datoValor), TRUE);

			/*var_dump($idEmpresa);
				var_dump($idEmpresaOrganizacion);
				echo $sql->query();*/
			$sql->prepare();

			$rsProductosStock = $sql->fetchAll();
			//var_dump($datoValor);
			$rsFormated = array();

			if ($rsProductosStock !== FALSE) {
				if ($idEmpresa != '') {
					$rsArticuloEmpresa = $this->getRow(['are_emp_id' => $idEmpresa, 'are_art_id' => $datoValor]);
				}

				foreach ($rsProductosStock as $item) {

					$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

					$reservado = $tblPedidoDetalle->StockReservado($item['art_id'], $idEmpresa, $idEmpresaOrganizacion);

					if ((float)$reservado <= $item['ars_disponible']) {
						$nuevoStock =  (float)$item['ars_disponible'] - (float)$reservado;
					} else {
						$nuevoStock = '0.000000';
					}

					if ($item['ars_precio_venta'] != '') {
						$precioVenta = $item['ars_precio_venta'];
					} else {
						$precioVenta = '0.00';
					}

					$rsFormated[] = array(
						'id' => $item['art_id'],
						'id_stock' => $item['ars_id'],
						'codigo' => $item['art_codigo'],
						'codigo_nombre' => $item['art_codigo'] . ' - ' . ucwords(mb_strtolower($item['are_alias'] != '' ? $item['are_alias'] : $item['art_nombre'])),
						'nombre' => ucwords(mb_strtolower($item['are_alias'] != '' ? $item['are_alias'] : $item['art_nombre'])),
						'disponible' => (float)$nuevoStock,
						'disponible_almacen' => $item['ars_disponible'],
						'precio' => $precioVenta,
						'ultimo' => $item['ars_ultimo'],
						//'medida' => $item['unm_nombre'],
						'reservado' => $reservado,
						'empresa' => ucwords(mb_strtolower($item['emp_nombre'])),
						'almacen' => ucwords(mb_strtolower($item['emo_organizacion']))
					);
				}

				return $rsFormated;
			}
		}

		return array();
	}

	public function getArticulosStock($params = '')
	{
		$listaCampos = [
			'codigo'		=> 'ar.art_codigo',
			'nombre'      	=> 'ar.nombre',
			'unidad_medida' => 'un.unm_id',
			'estado'      	=> 'ar.art_estado',
			'f_registro'  	=> 'ar.art_fecha_registro'
		];

		$listaOperadores = [
			'eq' 				=> ['expr' => '%s = :%s', 						'val' => '%s'],
			'neq' 				=> ['expr' => '%s != :%s',						'val' => '%s'],
			'isnull' 			=> ['expr' =>	'%s IS NULL', 					'val' => '%s'],
			'isnotnull' 		=> ['expr' =>	'%s IS NOT NULL', 			'val' => '%s'],
			'lt' 				=> ['expr' =>	'%s < :%s', 						'val' => '%s'],
			'lte' 				=> ['expr' =>	'%s <= :%s', 						'val' => '%s'],
			'gt' 				=> ['expr' =>	'%s > :%s', 						'val' => '%s'],
			'gte' 				=> ['expr' =>	'%s >= :%s', 						'val' => '%s'],
			'startswith' 		=> ['expr' =>	'%s LIKE :%s', 					'val' => '%s%%'],
			'endswith' 			=> ['expr' =>	'%s LIKE :%s', 					'val' => '%%%s'],
			'contains'			=> ['expr' =>	'%s LIKE :%s', 						'val' => '%%%s%%'],
			'doesnotcontain'	=> ['expr' =>	'%s NOT LIKE :%s', 			'val' => '%%%s%%'],
			'isempty' 			=> ['expr' =>	'TRIM(%s) IS NULL', 		'val' => ''],
			'isnotempty' 		=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']
		];

		$sql = new Fw_Ds_Select();

		$sql->select()
			->from(array('ae' => $this->tableName), array('are_id', 'are_alias'))
			->joinInner(array('ar' => TBL_ARTICULO), 'ae.are_art_id = ar.art_id', array('art_id', 'art_codigo', 'art_nombre', 'art_estado', 'art_fecha_registro'))
			->joinInner(array('em' => TBL_EMPRESA), 'ae.are_emp_id = em.emp_id', array('emp_id'))
			->joinLeft(array('at' => TBL_ARTICULO_STOCK), 'ar.art_id = at.ars_art_id', array('ars_id', 'ars_disponible', 'ars_precio', 'ars_ultimo', 'ars_precio_venta'))
			->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))
			->where('em.emp_id = :emp_id', array('emp_id' => (int)$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']), TRUE)
			->where('at.ars_emo_id = :ars_emo_id', array('ars_emo_id' => (int)$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id']), TRUE)
			->where('ar.art_estado = :art_estado', array('art_estado' => 1), TRUE);

		$order = 'ar.art_id DESC';

		if ($params != '' && is_array($params)) { //para aplicacion de filtros y ordenes segun envio del kendo
			if (is_object($params[0]->filter)) { //echo count($params[0]->filter->filters);

				if (count($params[0]->filter->filters) <= 2) {
					$where = [];
					$valWhere = [];

					foreach ($params[0]->filter->filters as $key => $filter) {
						if (count($filter->filters) == 2) {
							$iWhere = [];
							$iValWhere = [];

							foreach ($filter->filters as $iKey => $iFilter) {
								if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
								{
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} else {
									$iValFilter = $iFilter->value;
								}

								$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
								$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
							}

							$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

							$sql->where($iExpWhere, $iValWhere, TRUE);
						} else {
							if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} else {
								$valFilter = $filter->value;
							}

							$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
							$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
						}
					}

					$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

					$sql->where($expWhere, $valWhere, TRUE);
				} else {
					$where = [];
					$valWhere = [];

					foreach ($params[0]->filter->filters as $key => $filter) {
						if (count($filter->filters) == 2) {
							$iWhere = [];
							$iValWhere = [];

							foreach ($filter->filters as $iKey => $iFilter) {
								if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
								{
									if ($iFilter->value != '') {
										$fechaFiltro = new DateTime($iFilter->value);
										$iValFilter = $fechaFiltro->format('Y-m-d');
									} else {
										$iValFilter = $iFilter->value;
									}
								} else {
									$iValFilter = $iFilter->value;
								}

								$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
								$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
							}
							$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
							//var_dump($iValWhere);
							$sql->where($iExpWhere, $iValWhere, TRUE);
						} else {
							if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
							{
								if ($filter->value != '') {
									$fechaFiltro = new DateTime($filter->value);
									$valFilter = $fechaFiltro->format('Y-m-d');
								} else {
									$valFilter = $filter->value;
								}
							} else {
								$valFilter = $filter->value;
							}

							$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
							$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
						}
					}

					$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

					$sql->where($expWhere, $valWhere, TRUE);
				}
			}

			if (is_array($params[0]->sort)) {
				$orders = [];

				foreach ($params[0]->sort as $sort) {
					$orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
				}

				if (count($orders) > 0) {
					$sql->order(implode(', ', $orders));
				} else {
					$sql->order($order);
				}
			} else {
				$sql->order($order);
			}
		} else {
			$sql->order($order);
		}

		$sql->prepare();

		//echo $sql->query();
		//var_dump($sql->debug());

		$TotalRegistros = count($sql->fetchAll());

		if ($params != '' && is_array($params)) {
			if (is_object($params[0])) {
				$sql->limit($params[0]->skip, $params[0]->pageSize);
			}
		}

		$sql->prepare();

		return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
	}
}
