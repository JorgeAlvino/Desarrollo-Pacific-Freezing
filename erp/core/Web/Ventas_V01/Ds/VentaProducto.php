<?php
	
	//Entidad de DB:Webapp Table:ws_tarjeta_asistencia

	class Ventas_Ds_VentaProducto extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_PRODUCTO;
		private $tableId = 'ven_prod_id';
		private $tableEstado = 'ven_prod_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos, $q){
			
			$listaCampos = [
				'ven_prod_titulo' => 'concat_ws(" ", _vp.ven_prod_titulo, _art.art_codigo)',
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vp' => $this->tableName])
				->joinLeft(['_are' => TBL_ARTICULO_EMPRESA], '_are.are_art_id = _vp.ven_prod__art_id and _are.are_emp_id = :empresa', ['are_id'])
				->joinLeft(['_art' => TBL_ARTICULO], '_art.art_id = _vp.ven_prod__art_id', ['art_id', 'art_codigo', 'art_nombre' => 'concat_ws(" ", _art.art_codigo, IFNULL(_art.art_nombre, _are.are_alias))'])
				->where('_vp.ven_prod_estado != :eliminado', ['eliminado' => 'Eliminado', 'empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true);

			($datos['id']) ? $sql->where('_vp.ven_prod_id = :id', ['id' => $datos['id']], true) : '';


			if($q){

				$sql->where('_vp.ven_prod_titulo like "%'. $q .'%" or _vp.ven_prod_nombre like "%'. $q .'%"', [], false);

			}
			
			return $this->paramsNuevo('_vp.ven_prod_titulo asc, _vp.ven_prod_talla asc ', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}