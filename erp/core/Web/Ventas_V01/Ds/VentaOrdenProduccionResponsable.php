<?php

	class Ventas_Ds_VentaOrdenProduccionResponsable extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_ORDEN_PRODUCCION_RESPONSABLE;
		private $tableId = 'ven_ord_prod_resp_id';
		private $tableEstado = 'ven_ord_prod_resp_estado';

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
				->from(['_vopr' => $this->tableName])
				->where('_vopr.ven_ord_prod_resp_estado != :eliminado', ['eliminado' => 'Eliminado'], true);


			//$sql->where('_vopr.ven_ord_prod_resp__ven_ord_prod_id = :ordenProduccion', ['ordenProduccion' => ($datos['ordenProduccion']) ? $datos['ordenProduccion'] : 0], true);

			($datos['ordenProduccion']) ? $sql->where('_vopr.ven_ord_prod_resp__ven_ord_prod_id = :ordenProduccion', ['ordenProduccion' => $datos['ordenProduccion']], true) : '';

			($datos['id']) ? $sql->where('_vopr.ven_ord_prod_resp_id = :id', ['id' => $datos['id']], true) : '';

			if($q){

				$sql->where('_vopr.ven_ord_prod_resp_descripcion "%'. $q .'%"', [], false);
			}
			
			return $this->params('_vopr.ven_ord_prod_resp_orden asc, _vopr.ven_ord_prod_resp_id asc ', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}