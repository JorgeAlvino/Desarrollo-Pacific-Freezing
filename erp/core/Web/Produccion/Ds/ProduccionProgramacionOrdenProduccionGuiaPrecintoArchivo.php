<?php

	class Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaPrecintoArchivo extends Fw_Ds_Ds
	{
		private $tableName = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO_ARCHIVO;
		private $tableId = 'prod_prog_ord_prod_gui_pre_arc_id';
		private $tableEstado = 'prod_prog_ord_prod_gui_pre_arc__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'prod_prog_ord_prod_gui_pre_arc_id' => '_ppopgpa.prod_prog_ord_prod_gui_pre_arc_id',
				'prod_prog_ord_prod_gui_pre_arc__prod_prog_ord_prod_gui_pre_id' => '_ppopgpa.prod_prog_ord_prod_gui_pre_arc__prod_prog_ord_prod_gui_pre_id',
				'prod_prog_ord_prod_gui_pre_arc__edo_id' => '_ppopgpa.prod_prog_ord_prod_gui_pre_arc__edo_id',
				
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'programacion_orden_produccion_guia_precinto' => $jsonJoin->programacion_orden_produccion_guia_precinto ?? false,
				'programacion_orden_produccion_guia' => $jsonJoin->programacion_orden_produccion_guia ?? false,
				'programacion_orden_produccion' => $jsonJoin->programacion_orden_produccion ?? false,
				'usuario' => $jsonJoin->usuario ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_ppopgpa' => $this->tableName]);

			if($joins['programacion_orden_produccion_guia_precinto']){ $sql->joinLeft(['_ppopgp' => TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO], '_ppopgp.prod_prog_ord_prod_gui_pre_id = _ppopgpa.prod_prog_ord_prod_gui_pre_arc__prod_prog_ord_prod_gui_pre_id'); }

			if($joins['programacion_orden_produccion_guia']){ $sql->joinLeft(['_ppopg' => TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA], '_ppopg.prod_prog_ord_prod_gui_id = _ppopgp.prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_id'); }

			if($joins['programacion_orden_produccion']){ $sql->joinLeft(['_vpop' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION], '_vpop.ven_prog_ord_prod_id = _ppopg.prod_prog_ord_prod_gui__ven_prog_ord_prod_id'); }

			if($joins['usuario']){ $sql->joinLeft(['_usu' => TBL_USUARIO], '_usu.usu_id = _ppopgpa.prod_prog_ord_prod_gui_pre_arc__usu_id'); }	

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _ppopgpa.prod_prog_ord_prod_gui_pre_arc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_ppopgpa.prod_prog_ord_prod_gui_pre_arc_id = :id', ['id' =>  $datos['id']], true) : '';

			return $this->paramsNuevo('_ppopgpa.prod_prog_ord_prod_gui_pre_arc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
