<?php

	class Ventas_Ds_VentaArchivoVersion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_ARCHIVO_VERSION;
		private $tableId = 'ven_arc_v_id';
		private $tableEstado = 'ven_arc_v__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'archivo' => $jsonJoin->archivo ?? false,
				'archivo_empresa_comprador' => $jsonJoin->archivo_empresa_comprador ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vav' => $this->tableName]);

			if($joins['archivo']){ $sql->joinLeft(['_va' => TBL_VENTA_ARCHIVO], '_va.ven_arc_id = _vav.ven_arc_v__ven_arc_id'); }

			if($joins['archivo_empresa_comprador']){

				$sql->joinLeft(['_ve_c' => TBL_VENTA_EMPRESA], '_ve_c.ven_emp_id = _va.ven_arc_comprador__ven_emp_id', [
					'ven_emp_id_c' => '_ve_c.ven_emp_id',
					'ven_emp_nombre_c' => '_ve_c.ven_emp_nombre',
					'ven_emp_tipo_identificacion_c' => '_ve_c.ven_emp_tipo_identificacion'
				]);

			}

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vav.ven_arc_v__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['archivo']) ? $sql->where('_vav.ven_arc_v__ven_arc_id = :archivo', ['archivo' => $datos['archivo']], true) : '';
			($datos['id']) ? $sql->where('_vav.ven_arc_v_id = :id', ['id' =>  $datos['id']], true) : '';
			
			return $this->paramsNuevo('_vav.ven_arc_v_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}