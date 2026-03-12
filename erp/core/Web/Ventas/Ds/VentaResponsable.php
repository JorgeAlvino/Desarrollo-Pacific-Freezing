<?php

	class Ventas_Ds_VentaResponsable extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_RESPONSABLE;
		private $tableId = 'ven_resp_id';
		private $tableEstado = 'ven_resp__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){
			
			$listaCampos = [
				'ven_resp_id' => '_vr.ven_resp_id',
				'ven_resp__edo_id' => '_vr.ven_resp__edo_id',
				//'prs_nombre_completo' => 'CONCAT_WS(" ", _p.prs_nombres, _p.prs_apellido_paterno, _p.prs_apellido_materno)',
				'ven_resp_descripcion' => '_vr.ven_resp_descripcion',
				'ven_resp_area' => '_vr.ven_resp_area'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'persona_empresa' => $jsonJoin->persona_empresa ?? false,
				'persona' => $jsonJoin->persona ?? false,
				'empresa_area' => $jsonJoin->area ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vr' => $this->tableName], ['ven_resp_id', 'ven_resp__phe_id', 'ven_resp_nombre', 'ven_resp_apellido_paterno', 'ven_resp_apellido_materno', 'ven_resp_area', 'ven_resp__edo_id', 'ven_resp_descripcion']);

			if($joins['persona_empresa']){ $sql->joinLeft(['_phe' => TBL_PERSONA_EMPRESA], '_phe.phe_id = _vr.ven_resp__phe_id', ['phe_etr_id', 'phe_id']); }

			if($joins['persona']){ $sql->joinLeft(['_p' => TBL_PERSONA], '_phe.phe_prs_id = _p.prs_id', ['prs_id', 'prs_nombre_completo' => 'CONCAT_WS(" ", _p.prs_nombres, _p.prs_apellido_paterno, _p.prs_apellido_materno)', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno' ,'prs_doi_numero', 'prs_estado', 'prs_gro_id']); }

			if($joins['empresa_area']){ $sql->joinLeft(['_ema' => TBL_EMPRESA_AREA], '_phe.phe_ema_id = _ema.ema_id', ['ema_id', 'ema_area']); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vr.ven_resp__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_vr.ven_resp_id = :id', ['id' => $datos['id']], true) : '';
			
			return $this->paramsNuevo('_vr.ven_resp_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}