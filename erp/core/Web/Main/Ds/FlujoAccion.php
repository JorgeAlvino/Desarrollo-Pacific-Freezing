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

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado_actual' => $jsonJoin->estado_actual ?? false,
				'estado_siguiente' => $jsonJoin->estado_siguiente ?? false,
				'accion' => $jsonJoin->accion ?? true,
				'modulo' => $jsonJoin->modulo ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_facc' => $this->tableName]);

			if($joins['estado_actual']){ $sql->joinLeft(['_act_edo' => TBL_ESTADO], '_act_edo.edo_id = _facc.flu_acc_act__edo_id', ['act_edo_id' => '_act_edo.edo_id', 'act_edo_nombre' => '_act_edo.edo_nombre', 'act_edo_color' => '_act_edo.edo_color']); }

			if($joins['estado_siguiente']){ $sql->joinLeft(['_sig_edo' => TBL_ESTADO], '_sig_edo.edo_id = _facc.flu_acc_sig__edo_id', ['sig_edo_id' => '_sig_edo.edo_id', 'sig_edo_nombre' => '_sig_edo.edo_nombre', 'sig_edo_color' => '_sig_edo.edo_color']); }

			if($joins['accion']){ $sql->joinLeft(['_acc' => TBL_ACCION], '_acc.acc_id = _facc.flu_acc__acc_id'); }

			if($joins['modulo']){ $sql->joinLeft(['_mod' => TBL_MODULO], '_mod.mod_id = _facc.flu_acc__mod_id'); }

            if($datos['id']){  // Consulta por Id
                
                $sql->where('_facc.flu_acc_id = :id', ['id' => $datos['id']], true);

            }

			//($datos['id']) ? $sql->where('_facc.flu_acc_id = :id', ['id' => $datos['id']], true) : '';
			//($datos['estado']) ? $sql->where('_facc.flu_acc__edo_id = :estado', ['estado' => $datos['estado']], true) : '';
			
			return $this->paramsNuevo('_facc.flu_acc_id asc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}