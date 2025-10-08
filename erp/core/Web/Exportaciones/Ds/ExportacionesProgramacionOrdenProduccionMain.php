<?php

	class Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMain extends Fw_Ds_Ds
	{
		private $tableName = TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_MAIN;
		private $tableId = 'exp_prog_ord_prod_m_id';
		private $tableEstado = 'exp_prog_ord_prod_m__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'exp_prog_ord_prod_m_id' => '_epopm.exp_prog_ord_prod_m_id', // id
				'exp_prog_ord_prod_m__edo_id' => '_epopm.exp_prog_ord_prod_m__edo_id', // estado
				'exp_prog_ord_prod_m__ven_prog_ord_prod_id' => '_epopm.exp_prog_ord_prod_m__ven_prog_ord_prod_id', // programacion orden produccion
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'usuario' => $jsonJoin->usuario ?? false,
				'persona' => $jsonJoin->persona ?? false,
				'programacion_orden_produccion' => $jsonJoin->programacion_orden_produccion ?? false,
				'orden_produccion' => $jsonJoin->orden_produccion ?? false,
				'orden_produccion_destino' => $jsonJoin->orden_produccion_destino ?? false,
				'orden_produccion_embarque' => $jsonJoin->orden_produccion_embarque ?? false,
				'archivo' => $jsonJoin->archivo ?? false,
				'incotermino' => $jsonJoin->incotermino ?? false,
				'archivo_detalle' => $jsonJoin->archivo_detalle ?? false,
				'archivo_puerto_origen' => $jsonJoin->archivo_puerto_origen ?? false,
				'archivo_puerto_descarga' => $jsonJoin->archivo_puerto_descarga ?? false,
				'archivo_empresa_comprador' => $jsonJoin->archivo_empresa_comprador ?? false,
				'localidad_llenado' => $jsonJoin->localidad_llenado ?? false,
				'exportaciones_nave' => $jsonJoin->exportaciones_nave ?? false,
				'exportaciones_st' => $jsonJoin->exportaciones_st ?? false,
				'exportaciones_agente' => $jsonJoin->exportaciones_agente ?? false,
				'exportaciones_cntr_r' => $jsonJoin->exportaciones_cntr_r ?? false,
				'exportaciones_cntr_i' => $jsonJoin->exportaciones_cntr_i ?? false,
				'exportaciones_paquete' => $jsonJoin->exportaciones_paquete ?? false,
				'exportaciones_main' => $jsonJoin->exportaciones_main ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_epopm' => $this->tableName]);

			if($joins['programacion_orden_produccion']){ $sql->joinLeft(['_vpop' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION], '_vpop.ven_prog_ord_prod_id = _epopm.exp_prog_ord_prod_m__ven_prog_ord_prod_id'); }

			if($joins['orden_produccion']){ $sql->joinLeft(['_vop' => TBL_VENTA_ORDEN_PRODUCCION], '_vop.ven_ord_prod_id = _vpop.ven_prog_ord_prod__ven_ord_prod_id'); }

			if($joins['orden_produccion_destino']){ $sql->joinLeft(['_vp_od' => TBL_VENTA_PUERTO], '_vp_od.ven_prt_id = _vop.ven_ord_prod_destino__ven_prt_id', ['ven_prt_id_od' => '_vp_od.ven_prt_id', 'ven_prt_nombre_od' => '_vp_od.ven_prt_nombre', 'ven_prt_pais_od' => '_vp_od.ven_prt_pais']); }
 
			if($joins['orden_produccion_embarque']){ $sql->joinLeft(['_vp_oe' => TBL_VENTA_PUERTO], '_vp_oe.ven_prt_id = _vop.ven_ord_prod_embarque_ven_prt_id', ['ven_prt_id_oe' => '_vp_oe.ven_prt_id', 'ven_prt_nombre_oe' => '_vp_oe.ven_prt_nombre', 'ven_prt_pais_oe' => '_vp_oe.ven_prt_pais']); }

			if($joins['archivo']){ $sql->joinLeft(['_va' => TBL_VENTA_ARCHIVO], '_va.ven_arc_id = _vop.ven_ord_prod__ven_arc_id'); }

			if($joins['incotermino']){ $sql->joinLeft(['_vi' => TBL_VENTA_INCOTERMINO], '_vi.ven_inc_id = _va.ven_arc__ven_inc_id'); }

			if($joins['archivo_detalle']){ $sql->joinLeft(['_vd' => TBL_VENTA_DETALLE], '_vd.ven_det_id = _va.ven_arc__ven_det_id', ['ven_det_id', 'ven_det_descripcion']); }

			if($joins['archivo_puerto_descarga']){ $sql->joinLeft(['_vp_d' => TBL_VENTA_PUERTO], '_vp_d.ven_prt_id = _va.ven_arc_descarga__ven_prt_id', ['ven_prt_id_d' => '_vp_d.ven_prt_id', 'ven_prt_nombre_d' => '_vp_d.ven_prt_nombre', 'ven_prt_pais_d' => '_vp_d.ven_prt_pais']); }

			if($joins['archivo_puerto_origen']){ $sql->joinLeft(['_vp_o' => TBL_VENTA_PUERTO], '_vp_o.ven_prt_id = _va.ven_arc_origen__ven_prt_id', ['ven_prt_id_o' => '_vp_o.ven_prt_id', 'ven_prt_nombre_o' => '_vp_o.ven_prt_nombre', 'ven_prt_pais_o' => '_vp_o.ven_prt_pais']); }

			if($joins['archivo_empresa_comprador']){

				$sql->joinLeft(['_ve_c' => TBL_VENTA_EMPRESA], '_ve_c.ven_emp_id = _va.ven_arc_comprador__ven_emp_id', [
					'ven_emp_id_c' => '_ve_c.ven_emp_id',
					'ven_emp_nombre_c' => '_ve_c.ven_emp_nombre',
					'ven_emp_tipo_identificacion_c' => '_ve_c.ven_emp_tipo_identificacion',
					'ven_emp_numero_identificacion_c' => '_ve_c.ven_emp_numero_identificacion',
					'ven_emp_codigo_postal_c' => '_ve_c.ven_emp_codigo_postal',
					'ven_emp_direccion_c' => '_ve_c.ven_emp_direccion',
					'ven_emp_departamento_c' => '_ve_c.ven_emp_departamento',
					'ven_emp_distrito_c' => '_ve_c.ven_emp_distrito',
					'ven_emp_pais_c' => '_ve_c.ven_emp_pais',
					'ven_emp_telefono_c' => '_ve_c.ven_emp_telefono',
					'ven_emp_contacto_nombre_c' => '_ve_c.ven_emp_contacto_nombre',
					'ven_emp_contacto_correo_c' => '_ve_c.ven_emp_contacto_correo',
					'ven_emp_contacto_nombre_segundo_c' => '_ve_c.ven_emp_contacto_nombre_segundo',
					'ven_emp_contacto_correo_segundo_c' => '_ve_c.ven_emp_contacto_correo_segundo'
				]);

			}

			if($joins['localidad_llenado']){ $sql->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _vpop.ven_prog_ord_prod_llenado__loc_id'); }

			if($joins['exportaciones_nave']){ $sql->joinLeft(['_en' => TBL_EXPORTACIONES_NAVE], '_en.exp_nav_id = _vpop.ven_prog_ord_prod__exp_nav_id'); }

			if($joins['exportaciones_st']){ $sql->joinLeft(['_es' => TBL_EXPORTACIONES_ST], '_es.exp_st_id = _vpop.ven_prog_ord_prod__exp_st_id'); }

			if($joins['exportaciones_agente']){ $sql->joinLeft(['_ea' => TBL_EXPORTACIONES_AGENTE], '_ea.exp_agn_id = _vpop.ven_prog_ord_prod__exp_agn_id'); }

			if($joins['exportaciones_cntr_r']){ $sql->joinLeft(['_ecr' => TBL_EXPORTACIONES_CNTR], '_ecr.exp_cntr_id = _vpop.ven_prog_ord_prod_retiro__exp_cntr_id', ['exp_cntr_id_r' => '_ecr.exp_cntr_id', 'exp_cntr_descripcion_r' => '_ecr.exp_cntr_descripcion']); }

			if($joins['exportaciones_cntr_i']){ $sql->joinLeft(['_eci' => TBL_EXPORTACIONES_CNTR], '_eci.exp_cntr_id = _vpop.ven_prog_ord_prod_ingreso__exp_cntr_id', ['exp_cntr_id_i' => '_eci.exp_cntr_id', 'exp_cntr_descripcion_i' => '_eci.exp_cntr_descripcion']); }

			if($joins['exportaciones_paquete']){ $sql->joinLeft(['_ep' => TBL_EXPORTACIONES_PAQUETE], '_ep.exp_pqt_id = _vpop.ven_prog_ord_prod__exp_pqt_id'); }

			if($joins['usuario']){ $sql->joinLeft(['_usu' => TBL_USUARIO], '_usu.usu_id = _epopm.exp_prog_ord_prod_m__usu_id', ['usu_id', 'usu_usuario']); }

			if($joins['persona']){ $sql->joinLeft(['_prs' => TBL_PERSONA], '_prs.prs_id = _epopm.exp_prog_ord_prod_m__prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno']); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _epopm.exp_prog_ord_prod_m__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_epopm.exp_prog_ord_prod_m_id = :id', ['id' => $datos['id']], true) : '';
			($datos['programacionOrdenProduccion']) ? $sql->where('_epopm.exp_prog_ord_prod_m__ven_prog_ord_prod_id = :programacionOrdenProduccion', ['programacionOrdenProduccion' => $datos['programacionOrdenProduccion']], true) : '';

			return $this->paramsNuevo('_epopm.exp_prog_ord_prod_m_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

	}