	<?php

	class Ventas_Ds_VentaProgramacionOrdenProduccion extends Fw_Ds_Ds
	{
		protected $tableName = TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION;
		protected $tableId = 'ven_prog_ord_prod_id';
		protected $tableEstado = 'ven_prog_ord_prod__edo_id';
		
		protected $alias = '_vpop';
		protected $columnasFiltro = ['ven_prog_ord_prod_id', 'ven_prog_ord_prod__edo_id'];
		protected $columnasSelect = ['ven_prog_ord_prod_id', 'ven_prog_ord_prod_contenedor'];

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'ven_prog_ord_prod_id' => '_vpop.ven_prog_ord_prod_id', // id
				'ven_prog_ord_prod__edo_id' => '_vpop.ven_prog_ord_prod__edo_id', // estado
				'ven_prog_ord_prod__ven_prog_id' => '_vpop.ven_prog_ord_prod__ven_prog_id', // programacion
				'ven_prog__edo_id' => '_vp.ven_prog__edo_id', // estado programacion
				'ven_prog_ord_prod__ven_ord_prod_id' => '_vpop.ven_prog_ord_prod__ven_ord_prod_id', // orden produccion
				
				'programacion' => '_vpop.ven_prog_ord_prod__ven_prog_id',
				'ven_arc_numero' => '_va.ven_arc_numero',
				'ven_arc_tipo' => '_va.ven_arc_tipo',
				'loc_nombre' => '_vpop.ven_prog_ord_prod_llenado__loc_id'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'programacion' => $jsonJoin->programacion ?? false,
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
				'programacion_orden_produccion_destino' => $jsonJoin->programacion_orden_produccion_destino ?? false,
				'exportaciones_nave' => $jsonJoin->exportaciones_nave ?? false,
				'exportaciones_st' => $jsonJoin->exportaciones_st ?? false,
				'exportaciones_agente' => $jsonJoin->exportaciones_agente ?? false,
				'exportaciones_cntr_r' => $jsonJoin->exportaciones_cntr_r ?? false,
				'exportaciones_cntr_i' => $jsonJoin->exportaciones_cntr_i ?? false,
				'exportaciones_paquete' => $jsonJoin->exportaciones_paquete ?? false,
				'exportaciones_main' => $jsonJoin->exportaciones_main ?? false,
				'produccion_version' => $jsonJoin->produccion_version ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vpop' => $this->tableName]);

			if($joins['programacion']){ $sql->joinLeft(['_vp' => TBL_VENTA_PROGRAMACION], '_vp.ven_prog_id = _vpop.ven_prog_ord_prod__ven_prog_id'); }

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

			if($joins['programacion_orden_produccion_destino']){ $sql->joinLeft(['_vp_pod' => TBL_VENTA_PUERTO], '_vp_pod.ven_prt_id = _vpop.ven_prog_ord_prod_destino__ven_prt_id', ['ven_prt_id_pod' => '_vp_pod.ven_prt_id', 'ven_prt_nombre_pod' => '_vp_pod.ven_prt_nombre', 'ven_prt_pais_pod' => '_vp_pod.ven_prt_pais']); }

			if($joins['exportaciones_nave']){ $sql->joinLeft(['_en' => TBL_EXPORTACIONES_NAVE], '_en.exp_nav_id = _vpop.ven_prog_ord_prod__exp_nav_id'); }

			if($joins['exportaciones_st']){ $sql->joinLeft(['_es' => TBL_EXPORTACIONES_ST], '_es.exp_st_id = _vpop.ven_prog_ord_prod__exp_st_id'); }

			if($joins['exportaciones_agente']){ $sql->joinLeft(['_ea' => TBL_EXPORTACIONES_AGENTE], '_ea.exp_agn_id = _vpop.ven_prog_ord_prod__exp_agn_id'); }

			if($joins['exportaciones_cntr_r']){ $sql->joinLeft(['_ecr' => TBL_EXPORTACIONES_CNTR], '_ecr.exp_cntr_id = _vpop.ven_prog_ord_prod_retiro__exp_cntr_id', ['exp_cntr_id_r' => '_ecr.exp_cntr_id', 'exp_cntr_descripcion_r' => '_ecr.exp_cntr_descripcion']); }

			if($joins['exportaciones_cntr_i']){ $sql->joinLeft(['_eci' => TBL_EXPORTACIONES_CNTR], '_eci.exp_cntr_id = _vpop.ven_prog_ord_prod_ingreso__exp_cntr_id', ['exp_cntr_id_i' => '_eci.exp_cntr_id', 'exp_cntr_descripcion_i' => '_eci.exp_cntr_descripcion']); }

			if($joins['exportaciones_paquete']){ $sql->joinLeft(['_ep' => TBL_EXPORTACIONES_PAQUETE], '_ep.exp_pqt_id = _vpop.ven_prog_ord_prod__exp_pqt_id'); }

			//if($joins['exportaciones_main']){ $sql->joinLeft(['_em' => TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_MAIN], '_em.exp_prog_ord_prod_m__ven_prog_ord_prod_id = _vpop.ven_prog_ord_prod_id', ['exp_prog_ord_prod_m_id' => 'MAX(_em.exp_prog_ord_prod_m_id)'])->where('_em.exp_prog_ord_prod_m__edo_id != '. ESTADO_ELIMINADO .' OR _em.exp_prog_ord_prod_m__edo_id is null' , [], false)->group('exp_prog_ord_prod_m_id'); }
			if($joins['exportaciones_main']){ $sql->joinLeft(['_em' => TBL_EXPORTACIONES_PROGRAMACION_ORDEN_PRODUCCION_MAIN], '_em.exp_prog_ord_prod_m__ven_prog_ord_prod_id = _vpop.ven_prog_ord_prod_id', ['exp_prog_ord_prod_m_id']); }

			if($joins['produccion_version']){ $sql->joinLeft(['_pv' => TBL_PRODUCCION_PROGRAMACION_ORDEN_PRODUCCION_VERSION], '_pv.prod_prog_ord_prodc_v__ven_prog_ord_prod_id = _vpop.ven_prog_ord_prod_id')->where('_pv.prod_prog_ord_prodc_v__edo_id != '. ESTADO_ELIMINADO .' OR _pv.prod_prog_ord_prodc_v_id is null' , [], false)->order('prod_prog_ord_prodc_v_id desc'); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vpop.ven_prog_ord_prod__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_vpop.ven_prog_ord_prod_id = :id', ['id' => $datos['id']], true) : '';
			($datos['programacion']) ? $sql->where('_vpop.ven_prog_ord_prod__ven_prog_id = :programacion', ['programacion' => $datos['programacion']], true) : '';
			($datos['ordenProduccion']) ? $sql->where('_vpop.ven_prog_ord_prod__ven_ord_prod_id = :ordenProduccion', ['ordenProduccion' => $datos['ordenProduccion']], true) : '';
			($datos['ordenProducciones']) ? $sql->where('_vpop.ven_prog_ord_prod__ven_ord_prod_id in ('.$datos['ordenProducciones'].')', [], false) : '';

			return $this->paramsNuevo('_vpop.ven_prog_ord_prod_id asc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
