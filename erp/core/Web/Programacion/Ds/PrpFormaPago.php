<?php
	
	//Entidad de DB:Webapp Table:ws_prp_forma_pago

	class Programacion_Ds_PrpFormaPago extends Fw_Ds_Ds
	{
		private $tableName = 'ws_prp_forma_pago';
		private $tableId = 'pfp_id';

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
				'pfp_id' => '_pfp.pfp_id',
				'pfp_ptp_id' => '_pfp.pfp_ptp_id',
				'pfp_nombre' => '_ptp.pfp_nombre',
			];

            $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'tipo_pago' => $jsonJoin->tipo_pago ?? false,
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_pfp' => $this->tableName]);

			if($joins['tipo_pago']){ $sql->joinLeft(['_ptp' => 'ws_prp_tipo_pago'], '_ptp.ptp_id = _pfp.pfp_ptp_id'); }
			
			return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}