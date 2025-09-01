<?php

	class Ventas_Ds_VentaOrdenProduccion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_ORDEN_PRODUCCION;
		private $tableId = 'ven_ord_prod_id';
		private $tableEstado = 'ven_ord_prod_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos, $q){
			
			$listaCampos = [
				'ven_arc_numero' => '_va.ven_arc_numero',
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vop' => $this->tableName])
				->joinLeft(['_va' => TBL_VENTA_ARCHIVO], '_va.ven_arc_id = _vop.ven_ord_prod__ven_arc_id', ['ven_arc_id', 'ven_arc_tipo', 'ven_arc_idioma', 'ven_arc_numero', 'ven_arc_contenedor'])
				->joinLeft(['_vopv' => TBL_VENTA_ORDEN_PRODUCCION_VERSION], '_vopv.ven_ord_prod_v__ven_ord_prod_id = _vop.ven_ord_prod_id and _vopv.ven_ord_prod_v_estado != "Eliminado"', ['ven_ord_prod_v_id' => 'GROUP_CONCAT(_vopv.ven_ord_prod_v_id ORDER BY _vopv.ven_ord_prod_v_id ASC)', 'ven_ord_prod_v_orden' => 'GROUP_CONCAT(_vopv.ven_ord_prod_v_orden ORDER BY _vopv.ven_ord_prod_v_id ASC)', 'ven_ord_prod_v_estado' => 'GROUP_CONCAT(_vopv.ven_ord_prod_v_estado ORDER BY _vopv.ven_ord_prod_v_id ASC)'])
				->where('_vop.ven_ord_prod__emp_id = :empresa', ['empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true)
				->where('_vop.ven_ord_prod_estado != :eliminado', ['eliminado' => 'Eliminado'], true)
				->group('_vop.ven_ord_prod_id');

			($datos['tipo']) ? $sql->where('_vop.ven_ord_prod_tipo = :tipo', ['tipo' => $datos['tipo']], true) : '';
			($datos['id']) ? $sql->where('_vop.ven_ord_prod_id = :id', ['id' => $datos['id']], true) : '';
			($datos['estado']) ? $sql->where('_vop.ven_ord_prod_estado = :estado', ['estado' => $datos['estado']], true) : '';


			if($q){

				$sql->where('_vop.ven_ord_prod_numero like "%'. $q .'%"', [], false);
			}
			
			return $this->paramsNuevo('_vop.ven_ord_prod_id desc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}