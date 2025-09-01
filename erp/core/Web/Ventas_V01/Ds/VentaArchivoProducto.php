<?php

	class Ventas_Ds_VentaArchivoProducto extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_ARCHIVO_PRODUCTO;
        private $tableId = 'ven_arc_prod_id';
        private $tableEstado = 'ven_arc_prod_estado';

        public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos, $q){
			
			$listaCampos = [
				'ven_prod_titulo_op' => 'concat_ws(" ", _vap.ven_arc_prod_titulo, _art.art_codigo)',
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vap' => $this->tableName])
				->joinLeft(['_vp' => TBL_VENTA_PRODUCTO], '_vp.ven_prod_id = _vap.ven_arc_prod__ven_prod_id')
				->joinLeft(['_art' => TBL_ARTICULO], '_art.art_id = _vp.ven_prod__art_id', ['art_id', 'art_codigo'])
				->where('_vap.ven_arc_prod_estado != :eliminado', ['eliminado' => 'Eliminado'], true);
			
			($datos['archivo']) ? $sql->where('_vap.ven_arc_prod__ven_arc_id = :archivo', ['archivo' =>  $datos['archivo']], true) : '';
			($datos['id']) ? $sql->where('_vap.ven_arc_prod_id = :id', ['id' =>  $datos['id']], true) : '';

			if($q){

				$sql->where('_vap.ven_arc_prod_titulo "%'. $q .'%"', [], false);
			}
			
			return $this->paramsNuevo('_vap.ven_arc_prod_orden asc, _vap.ven_arc_prod_id asc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}