<?php

	class Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMainVersion extends Fw_Ds_Ds
	{
		private $tableName = TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_MAIN_VERSION;
		private $tableId = 'exp_prog_ord_prod_m_v_id';
		private $tableEstado = 'exp_prog_ord_prod_m_v__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'exp_prog_ord_prod_m_v_id' => '_epopmv.exp_prog_ord_prod_m_v_id', // id
                'exp_prog_ord_prod_m_v__exp_prog_ord_prod_m_id' => '_epopmv.exp_prog_ord_prod_m_v__exp_prog_ord_prod_m_id', // exportaciones programacion orden produccion main
                'exp_prog_ord_prod_m_v__edo_id' => '_epopmv.exp_prog_ord_prod_m_v__edo_id' // estado
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'programacion_orden_produccion_main' => $jsonJoin->programacion_orden_produccion_main ?? false
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_epopmv' => $this->tableName]);

			if($joins['programacion_orden_produccion_main']){ $sql->joinLeft(['_epopm' => TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_MAIN], '_epopm.exp_prog_ord_prod_m_id = _epopmv.exp_prog_ord_prod_m_v__exp_prog_ord_prod_m_id'); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _epopmv.exp_prog_ord_prod_m_v__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			return $this->paramsNuevo('_epopmv.exp_prog_ord_prod_m_v_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

	}