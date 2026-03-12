<?php

	class Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaAccion extends Fw_Ds_Ds
	{
		private $tableName = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_ACCION;
		private $tableId = 'prog_ord_prod_gui_acc_id';
		private $tableEstado = 'prog_ord_prod_gui_acc__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'orderId' => '_ppopga.prog_ord_prod_gui_acc_id',
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'usuario' => $jsonJoin->usuario ?? true,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_ppopga' => $this->tableName]);

			if($joins['usuario']){ $sql->joinLeft(['_usu' => TBL_USUARIO], '_usu.usu_id = _ppopga.prog_ord_prod_gui_acc__usu_id', ['usu_id', 'usu_usuario']); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _ppopga.prog_ord_prod_gui_acc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			$sql->where('_ppopga.prog_ord_prod_gui_acc__usu_id = 7', [], false);

			return $this->paramsNuevo('_ppopga.prog_ord_prod_gui_acc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
