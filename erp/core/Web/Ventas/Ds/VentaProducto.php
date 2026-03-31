<?php
	
	//Entidad de DB:Webapp Table:ws_tarjeta_asistencia

	class Ventas_Ds_VentaProducto extends Fw_Ds_Ds
	{
		protected $tableName = TBL_VENTA_PRODUCTO;
		protected $tableId = 'ven_prod_id';
		protected $tableEstado = 'ven_prod__edo_id';

		protected $alias = '_vp';
		protected $columnasFiltro = ['ven_prod_id', 'ven_prod__edo_id'];
		protected $columnasSelect = ['ven_prod_id', 'ven_prod_titulo', 'ven_prod_nombre', 'ven_prod_titulo_op', 'ven_prod_codigo_op'];

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){
			
			$listaCampos = [
				'ven_prod_id' => '_vp.ven_prod_id',
				'ven_prod__edo_id' => '_vp.ven_prod__edo_id',
				'ven_prod_titulo' => 'concat_ws(" ", _vp.ven_prod_titulo, _art.art_codigo, _vp.ven_prod_codigo_op)',
				//'ven_prod_titulo' => '_vp.ven_prod_titulo',
				'ven_prod_nombre' => '_vp.ven_prod_nombre',
				'ven_prod_talla' => '_vp.ven_prod_talla',
				'art_codigo' => '_art.art_codigo'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'articulo_empresa' => $jsonJoin->articulo_empresa ?? false,
				'articulo' => $jsonJoin->articulo ?? false,
				'estado' => $jsonJoin->estado ?? true
			];

			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vp' => $this->tableName]);

			if($joins['articulo']){ $sql->joinLeft(['_art' => TBL_ARTICULO], '_art.art_id = _vp.ven_prod__art_id', ['art_id', 'art_codigo', 'art_nombre']); }

			if($joins['articulo_empresa']){ $sql->joinLeft(['_are' => TBL_ARTICULO_EMPRESA], '_are.are_art_id = _art.art_id' , ['are_id']); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vp.ven_prod__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_vp.ven_prod_id = :id', ['id' => $datos['id']], true) : '';
			
			return $this->paramsNuevo('_vp.ven_prod_titulo desc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}