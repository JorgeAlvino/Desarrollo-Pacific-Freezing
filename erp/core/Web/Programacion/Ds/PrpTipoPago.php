<?php
	
	//Entidad de DB:Webapp Table:ws_prp_tipo_pago

	class Programacion_Ds_PrpTipoPago extends Fw_Ds_Ds
	{
		private $tableName = 'ws_prp_tipo_pago';
		private $tableId = 'ptp_id';
		private $tableEstado = 'ptp_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function Listado($datos){

			$params = json_decode($datos['params']);

			$listaCampos = [
				'ptp_id' => '_ptp.ptp_id',
				'ptp_nombre' => '_ptp.ptp_nombre',
				'ptp_estado' => '_ptp.ptp_estado',
			];

            $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_ptp' => $this->tableName]);
			
			return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}