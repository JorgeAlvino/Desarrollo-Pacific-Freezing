<?php

	class Ventas_Ds_VentaOrdenProduccionProducto extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO;
		private $tableId = 'ven_ord_prod_prodc_id';
        private $tableEstado = 'ven_ord_prod_prodc_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos, $q){
			
			$listaCampos = [
				'ven_arc_prod_nombre' => '_vap.ven_arc_prod_nombre',
				'ven_arc_prod_titulo' => '_vap.ven_arc_prod_titulo',
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vopp' => $this->tableName])
				->joinLeft(['_vap' => TBL_VENTA_ARCHIVO_PRODUCTO], '_vap.ven_arc_prod_id = _vopp.ven_ord_prod_prodc__ven_arc_prod_id')
				->joinLeft(['_vp' => TBL_VENTA_PRODUCTO], '_vp.ven_prod_id = _vopp.ven_ord_prod_prodc__ven_prod_id',['ven_prod_id'])
				->joinLeft(['_art' => TBL_ARTICULO], '_art.art_id = _vp.ven_prod__art_id', ['art_id', 'art_codigo'])
				->where('_vopp.ven_ord_prod_prodc_estado != :eliminado', ['eliminado' => 'Eliminado'], true);
			
			($datos['ordenProduccion']) ? $sql->where('_vopp.ven_ord_prod_prodc__ven_ord_prod_id = :ordenProduccion', ['ordenProduccion' => $datos['ordenProduccion']], true) : '';
			($datos['id']) ? $sql->where('_vopp.ven_ord_prod_prodc_id = :id', ['id' => $datos['id']], true) : '';

			($datos['ordenesProducciones']) ? $sql->where('_vopp.ven_ord_prod_prodc__ven_ord_prod_id in ('.$datos['ordenesProducciones'].')', [], false) : '';

			if($q){

				$sql->where('_vopp.ven_ord_prod_prodc_nombre "%'. $q .'%"', [], false);
			}
			
			return $this->paramsNuevo('_vopp.ven_ord_prod_prodc_orden asc, _vopp.ven_ord_prod_prodc_id asc ', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}