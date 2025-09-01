<?php

	class Main_Ds_Estado extends Fw_Ds_Ds
	{
		private $tableName = TBL_ESTADO;
		private $tableId = 'edo_id';
		private $tableEstado = 'edo_estado';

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
				->from(['_edo' => $this->tableName])
				->where('_edo.edo_estado != :estado', ['estado' => 'Activo'], true);

            if($datos['id']){  // Consulta por Id
                
                $sql->where('_edo.edo_id = :id', ['id' => $datos['id']], true);

            }
			
			return $this->paramsNuevo('_edo.edo_id asc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}