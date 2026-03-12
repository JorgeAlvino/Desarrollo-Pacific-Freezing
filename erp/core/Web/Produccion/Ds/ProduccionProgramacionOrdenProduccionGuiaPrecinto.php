<?php

	class Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaPrecinto extends Fw_Ds_Ds
	{
		private $tableName = TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO;
		private $tableId = 'prod_prog_ord_prod_gui_pre_id';
		private $tableEstado = 'prod_prog_ord_prod_gui_pre__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'prod_prog_ord_prod_gui_pre_id' => '_ppopgp.prod_prog_ord_prod_gui_pre_id',
				'prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_id' => '_ppopgp.prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_id',
				'prod_prog_ord_prod_gui_pre__edo_id' => '_ppopgp.prod_prog_ord_prod_gui_pre__edo_id',
				'prod_prog_ord_prod_gui_pre_codigo' => '_ppopgp.prod_prog_ord_prod_gui_pre_codigo',

				'prod_prog_ord_prod_gui_pre_id_r' => '_ppopgp.prod_prog_ord_prod_gui_pre_id',
				'prod_prog_ord_prod_gui_pre_codigo_r' => '_ppopgp.prod_prog_ord_prod_gui_pre_codigo',
				'prod_prog_ord_prod_gui_pre__edo_id_r' => '_ppopgp.prod_prog_ord_prod_gui_pre__edo_id',
				
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'programacion_orden_produccion_guia_precinto' => $jsonJoin->programacion_orden_produccion_guia_precinto ?? false,
				'programacion_orden_produccion' => $jsonJoin->programacion_orden_produccion ?? false,
				'programacion_orden_produccion_guia' => $jsonJoin->programacion_orden_produccion_guia ?? false,
				'usuario' => $jsonJoin->usuario ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->fromNuevo(['_ppopgp' => $this->tableName], ['*', 'prod_prog_ord_prod_gui_pre_id_r' => '_ppopgp.prod_prog_ord_prod_gui_pre_id', 'prod_prog_ord_prod_gui_pre_codigo_r' => '_ppopgp.prod_prog_ord_prod_gui_pre_codigo', 'prod_prog_ord_prod_gui_pre_tipo_r' => '_ppopgp.prod_prog_ord_prod_gui_pre_tipo']);

			if($joins['programacion_orden_produccion_guia']){ $sql->joinLeft(['_ppopg' => TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA], '_ppopg.prod_prog_ord_prod_gui_id = _ppopgp.prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_id'); }

			if($joins['programacion_orden_produccion']){ $sql->joinLeft(['_vpop' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION], '_vpop.ven_prog_ord_prod_id = _ppopg.prod_prog_ord_prod_gui__ven_prog_ord_prod_id'); }

			if($joins['programacion_orden_produccion_guia_precinto']){ $sql->joinLeft(['_ppopgp_r' => TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_GUIA_PRECINTO], '_ppopgp_r.prod_prog_ord_prod_gui_pre_id = _ppopgp.prod_prog_ord_prod_gui_pre__prod_prog_ord_prod_gui_pre_id', ['prod_prog_ord_prod_gui_pre_id_r' => '_ppopgp_r.prod_prog_ord_prod_gui_pre_id', 'prod_prog_ord_prod_gui_pre_codigo_r' => '_ppopgp_r.prod_prog_ord_prod_gui_pre_codigo', 'prod_prog_ord_prod_gui_pre_tipo_r' => '_ppopgp_r.prod_prog_ord_prod_gui_pre_tipo']); }

			if($joins['usuario']){ $sql->joinLeft(['_usu' => TBL_USUARIO], '_usu.usu_id = _ppopgp.prod_prog_ord_prod_gui_pre__usu_id'); }	

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _ppopgp.prod_prog_ord_prod_gui_pre__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_ppopgp.prod_prog_ord_prod_gui_pre_id = :id', ['id' =>  $datos['id']], true) : '';

			return $this->paramsNuevo('_ppopgp.prod_prog_ord_prod_gui_pre_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
