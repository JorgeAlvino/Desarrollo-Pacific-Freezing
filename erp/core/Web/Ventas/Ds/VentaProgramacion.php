<?php

	class Ventas_Ds_VentaProgramacion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_PROGRAMACION;
		private $tableId = 'ven_prog_id';
		private $tableEstado = 'ven_prog__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'ven_prog_id' => '_vp.ven_prog_id', // id
				'ven_prog__edo_id' => '_vp.ven_prog__edo_id', // estado
				'ven_prog_ord_prod__edo_id' => '_vpop.ven_prog_ord_prod__edo_id', // estado programacion orden produccion
				'ven_prog_ord_prod__ven_ord_prod_id' => '_vpop.ven_prog_ord_prod__ven_ord_prod_id', // programacion orden produccion

				'estado' => '_vp.ven_prog__edo_id',
				'ven_prog_semana_inicio' => "DATE_FORMAT( CONVERT_TZ(_vp.ven_prog_semana_inicio, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
				'ven_prog_semana_final' => "DATE_FORMAT( CONVERT_TZ(_vp.ven_prog_semana_final, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'programacion_orden_produccion' => $jsonJoin->programacion_orden_produccion ?? false,
				'localidad' => $jsonJoin->localidad ?? false,
				'empresa' => $jsonJoin->empresa ?? false,
				'programacion_version' => $jsonJoin->programacion_version ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vp' => $this->tableName]);

			if($joins['programacion_orden_produccion']){ $sql->joinLeft(['_vpop' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION], '_vpop.ven_prog_ord_prod__ven_prog_id = _vp.ven_prog_id'); }

			if($joins['localidad']){ $sql->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _vp.ven_prog__loc_id', ['loc_nombre']); }

			if($joins['empresa']){ $sql->joinLeft(['_emp' => TBL_EMPRESA], '_emp.emp_id = _vp.ven_prog__emp_id', ['emp_abreviatura', 'emp_nombre']); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vp.ven_prog__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			if($joins['programacion_version']){ $sql->joinLeft(['_vpv' => TBL_VENTA_PROGRAMACION_VERSION], '_vpv.ven_prog_v__ven_prog_id = _vp.ven_prog_id', ['ven_prog_v_orden' => 'MAX(_vpv.ven_prog_v_orden)'])->group('ven_prog_id'); }				

			$sql->where('_vp.ven_prog__emp_id = :empresa', ['empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true);

			($datos['id']) ? $sql->where('_vp.ven_prog_id = :id', ['id' => $datos['id']], true) : '';

			return $this->paramsNuevo('_vp.ven_prog_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
