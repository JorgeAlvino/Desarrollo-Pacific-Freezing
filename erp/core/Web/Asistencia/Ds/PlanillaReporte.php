<?php
	ini_set('memory_limit', '1024M');

	class Asistencia_Ds_PlanillaReporte extends Fw_Ds_Ds
	{
		private $tableName = TBL_PLANILLA_REPORTE;
        private $tableId = 'pla_rpo_id';
		private $tableEstado = 'pla_rpo__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
        public function Listado($datos){

			$listaCampos = [
				'estado' => '_pr.pla_rpo__edo_id',
				'pla_rpo__edo_id' => '_pr.pla_rpo__edo_id',
				'pla_rpo_id' => '_pr.pla_rpo_id'
			];
		
			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];


			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_pr' => $this->tableName]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _pr.pla_rpo__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			return $this->paramsNuevo('_pr.pla_rpo_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	
	}