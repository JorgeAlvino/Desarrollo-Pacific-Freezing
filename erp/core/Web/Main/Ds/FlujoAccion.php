<?php

	class Main_Ds_FlujoAccion extends Fw_Ds_Ds
	{
		private $tableName = TBL_FLUJO_ACCION;
		private $tableId = 'flu_acc_id';
		private $tableEstado = 'flu_acc__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'id' => '_facc.flu_acc_id',
				'estado' => '_facc.flu_acc__edo_id',
				'modulo' => '_facc.flu_acc__mod_id',
				'accion' => '_facc.flu_acc__acc_id',
				'estado_actual' => '_facc.flu_acc_act__edo_id',
				'estado_siguiente' => '_facc.flu_acc_sig__edo_id'
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_facc' => $this->tableName])
				->joinLeft(['_acc' => TBL_ACCION], '_acc.acc_id = _facc.flu_acc__acc_id');

            if($datos['id']){  // Consulta por Id
                
                $sql->where('_facc.flu_acc_id = :id', ['id' => $datos['id']], true);

            }

			//($datos['id']) ? $sql->where('_facc.flu_acc_id = :id', ['id' => $datos['id']], true) : '';
			//($datos['estado']) ? $sql->where('_facc.flu_acc__edo_id = :estado', ['estado' => $datos['estado']], true) : '';
			
			return $this->paramsNuevo('_facc.flu_acc_id asc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}