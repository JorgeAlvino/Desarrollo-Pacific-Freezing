<?php

	class Main_Ds_Accion extends Fw_Ds_Ds
	{
		private $tableName = TBL_ACCION;
		private $tableId = 'acc_id';
		private $tableEstado = 'acc__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos, $q){

			$listaCampos = [
				'acc_id' => '_acc.acc_id',
				'acc__edo_id' => '_acc.acc__edo_id',
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_acc' => $this->tableName]);

            if($datos['id']){  // Consulta por Id
                
                $sql->where('_acc.acc_id = :id', ['id' => $datos['id']], true);

            }
			
			return $this->paramsNuevo('_acc.acc_id asc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}