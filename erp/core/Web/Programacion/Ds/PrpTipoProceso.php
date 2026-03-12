<?php
	
	//Entidad de DB:Webapp Table:ws_prp_tipo_proceso

	class Programacion_Ds_PrpTipoProceso extends Fw_Ds_Ds
	{
		private $tableName = TBL_PRP_TIPO_PROCESO;
		private $tableId = 'tip_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function Listado($datos){

			$params = json_decode($datos['params']);

			$listaCampos = [
				'tip_id' => '_tip.tip_id',
				'tip_nombre' => '_tip.tip_nombre',
				'tip_abreviacion' => '_tip.tip_abreviacion',
				'tip_eliminado' => '_tip.tip_eliminado',
			];

            $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_tip' => $this->tableName]);
			
			return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}