<?php

	class Ventas_Ds_VentaOrdenProduccionVersion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_ORDEN_PRODUCCION_VERSION;
		private $tableId = 'ven_ord_prod_v_id';
		private $tableEstado = 'ven_ord_prod_v_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos, $q){

			$listaCampos = [];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vopv' => $this->tableName])
				->joinLeft(['_vop' => TBL_VENTA_ORDEN_PRODUCCION], '_vopv.ven_ord_prod_v__ven_ord_prod_id = _vop.ven_ord_prod_id')
				->joinLeft(['_va' => TBL_VENTA_ARCHIVO], '_va.ven_arc_id = _vop.ven_ord_prod__ven_arc_id', ['ven_arc_id', 'ven_arc_tipo', 'ven_arc_idioma', 'ven_arc_numero'])
				->where('_vopv.ven_ord_prod_v_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['ordenProduccion']) ? $sql->where('_vopv.ven_ord_prod_v__ven_ord_prod_id = :ordenProduccion', ['ordenProduccion' => $datos['ordenProduccion']], true) : '';
			($datos['id']) ? $sql->where('_vopv.ven_ord_prod_v_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_vopv.ven_ord_prod_v_nombre "%'. $q .'%"', [], false);
			}
			
			return $this->params('_vopv.ven_ord_prod_v_id desc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}