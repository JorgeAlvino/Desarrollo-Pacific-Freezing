<?php

	class Ventas_Ds_VentaArchivo extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_ARCHIVO;
		private $tableId = 'ven_arc_id';
		private $tableEstado = 'ven_arc_estado';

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
				->from(['_va' => $this->tableName])
				->where('_va.ven_arc_estado != :eliminado', ['eliminado' => 'Eliminado'], true)
				->where('_va.ven_arc__emp_id = :empresa', ['empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true)
				->joinLeft(['_vdir' => TBL_VENTA_DIRECCION], '_vdir.ven_dir_id = _va.ven_arc__ven_dir_id', ['ven_dir_id', 'ven_dir_descripcion'])
				->joinLeft(['_vepq' => TBL_VENTA_EMPAQUE], '_vepq.ven_epq_id = _va.ven_arc__ven_epq_id', ['ven_epq_id', 'ven_epq_descripcion'])
				->joinLeft(['_vop' => TBL_VENTA_ORDEN_PRODUCCION], '_vop.ven_ord_prod__ven_arc_id = _va.ven_arc_id AND _vop.ven_ord_prod_estado != "eliminado"', ['ven_ord_prod_id'])
				->joinLeft(['_vav' => TBL_VENTA_ARCHIVO_VERSION], '_vav.ven_arc_v__ven_arc_id = _va.ven_arc_id and _vav.ven_arc_v_estado != "Eliminado"', ['ven_arc_v_id' => 'GROUP_CONCAT(_vav.ven_arc_v_id ORDER BY _vav.ven_arc_v_id ASC)', 'ven_arc_v_orden' => 'GROUP_CONCAT(_vav.ven_arc_v_orden ORDER BY _vav.ven_arc_v_id ASC)', 'ven_arc_v_estado' => 'GROUP_CONCAT(_vav.ven_arc_v_estado ORDER BY _vav.ven_arc_v_id ASC)'])
				->group('_va.ven_arc_id');

			($datos['tipo']) ? $sql->where('_va.ven_arc_tipo = :tipo', ['tipo' => $datos['tipo']], true) : '';
			($datos['id']) ? $sql->where('_va.ven_arc_id = :id', ['id' =>  $datos['id']], true) : '';

			if($q){

				$sql->where('_va.ven_arc_numero like "%'. $q .'%"', [], false);

			}

			return $this->paramsNuevo('_va.ven_arc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

		public function UltimoCorrelativo($empresa, $id){

			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(['_va' => $this->tableName], ['ven_arc_correlativo'])
				->where('_va.ven_arc_estado != :eliminado', ['eliminado' => 'Eliminado'], true)
				->where('_va.ven_arc__emp_id = :empresa', ['empresa' => $empresa], true)
				->where('_va.ven_arc_id != :id', ['id' => $id], true)
				->order('_va.ven_arc_id desc');

			$sql->prepare();

			return $sql->fetchRow();

		}
	}