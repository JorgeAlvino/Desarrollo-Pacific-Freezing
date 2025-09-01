<?php

	class Ventas_Ds_VentaProgramacionOrdenProduccion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION;
		private $tableId = 'ven_prog_ord_prod_id';
		private $tableEstado = 'ven_prog_ord_prod_estado';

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
				->from(['_vpop' => $this->tableName])
                ->joinLeft(['_vp' => TBL_VENTA_PROGRAMACION], '_vp.ven_prog_id = _vpop.ven_prog_ord_prod__ven_prog_id')
				->joinLeft(['_vop' => TBL_VENTA_ORDEN_PRODUCCION], '_vop.ven_ord_prod_id = _vpop.ven_prog_ord_prod__ven_ord_prod_id')
				->joinLeft(['_va' => TBL_VENTA_ARCHIVO], '_va.ven_arc_id = _vop.ven_ord_prod__ven_arc_id')
                ->where('_vpop.ven_prog_ord_prod_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			($datos['id']) ? $sql->where('_vpop.ven_prog_ord_prod_id = :id', ['id' => $datos['id']], true) : '';
			($datos['programacion']) ? $sql->where('_vpop.ven_prog_ord_prod__ven_prog_id = :programacion', ['programacion' => $datos['programacion']], true) : '';
			($datos['ordenProduccion']) ? $sql->where('_vpop.ven_prog_ord_prod__ven_ord_prod_id = :ordenProduccion', ['ordenProduccion' => $datos['ordenProduccion']], true) : '';
			($datos['ordenProducciones']) ? $sql->where('_vpop.ven_prog_ord_prod__ven_ord_prod_id in ('.$datos['ordenProducciones'].')', [], false) : '';

			return $this->params('_vpop.ven_prog_ord_prod_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
