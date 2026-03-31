<?php

	class Ventas_Ds_VentaArchivo extends Fw_Ds_Ds
	{
		protected $tableName = TBL_VENTA_ARCHIVO;
		protected $alias = '_arc';
		protected $tableId = 'ven_arc_id';
		protected $tableEstado = 'ven_arc__edo_id';

		protected $columnasFiltro = ['ven_arc_id', 'ven_arc_numero', 'ven_arc__edo_id', 'ven_arc_tipo', 'ven_arc_fecha_archivo', 'ven_arc__emp_id', 'ven_arc__loc_id', 'ven_arc__usu_id'];
		protected $columnasSelect = ['ven_arc_id', 'ven_arc__edo_id', 'ven_arc_tipo', 'ven_arc_fecha_archivo', 'ven_arc_numero', 'ven_arc_contenedor', 'ven_arc_fecha_envio', 'ven_arc_total_producto', 'ven_arc_total_cantidad_producto', 'ven_arc_total_monto_producto'];

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [
				'estado' => '_va.ven_arc__edo_id',
				'ven_arc_id' => '_va.ven_arc_id',
				'ven_arc_tipo' => '_va.ven_arc_tipo',
				'ven_arc__edo_id' => '_va.ven_arc__edo_id',
				'ven_ord_prod_id' => '_vop.ven_ord_prod_id',
				'ven_arc_numero' => '_va.ven_arc_numero',
				'ven_arc_comprador_nombre' => 'COALESCE(NULLIF(_va.ven_arc_comprador_nombre, ""), _ve_c.ven_emp_nombre)',
				'ven_arc_fecha_archivo' => "DATE_FORMAT( CONVERT_TZ(_va.ven_arc_fecha_archivo, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
				'ven_arc_descarga__ven_prt_id' => '_va.ven_arc_descarga__ven_prt_id',
			];
		
			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'puerto_origen' => $jsonJoin->puerto_origen ?? false,
				'puerto_destino' => $jsonJoin->puerto_destino ?? false,
				'incotermino' => $jsonJoin->incotermino ?? false,
				'empresa_vendedor' => $jsonJoin->empresa_vendedor ?? false,
				'empresa_comprador' => $jsonJoin->empresa_comprador ?? false,
				'detalle' => $jsonJoin->detalle ?? false,
				'cuenta' => $jsonJoin->cuenta ?? false,
				'direccion' => $jsonJoin->direccion ?? false,
				'empaque' => $jsonJoin->empaque ?? false,
				'orden_produccion' => $jsonJoin->orden_produccion ?? false,
				'archivo_version' => $jsonJoin->archivo_version ?? false,
				'estado' => $jsonJoin->estado ?? true
			];


			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_va' => $this->tableName]);

			if($joins['puerto_origen']){ $sql->joinLeft(['_vp_o' => TBL_VENTA_PUERTO], '_vp_o.ven_prt_id = _va.ven_arc_origen__ven_prt_id', ['ven_prt_id_o' => '_vp_o.ven_prt_id', 'ven_prt_nombre_o' => '_vp_o.ven_prt_nombre', 'ven_prt_pais_o' => '_vp_o.ven_prt_pais']); }

			if($joins['puerto_destino']){ $sql->joinLeft(['_vp_d' => TBL_VENTA_PUERTO], '_vp_d.ven_prt_id = _va.ven_arc_descarga__ven_prt_id', ['ven_prt_id_d' => '_vp_d.ven_prt_id', 'ven_prt_nombre_d' => '_vp_d.ven_prt_nombre', 'ven_prt_pais_d' => '_vp_d.ven_prt_pais']); }

			if($joins['incotermino']){ $sql->joinLeft(['_vi' => TBL_VENTA_INCOTERMINO], '_vi.ven_inc_id = _va.ven_arc__ven_inc_id'); }

			if($joins['empresa_vendedor']){

				$sql->joinLeft(['_ve_v' => TBL_VENTA_EMPRESA], '_ve_v.ven_emp_id = _va.ven_arc_vendedor__ven_emp_id', [
					'ven_emp_id_v' => '_ve_v.ven_emp_id',
					'ven_emp_nombre_v' => '_ve_v.ven_emp_nombre',
					'ven_emp_abreviatura_v' => '_ve_v.ven_emp_abreviatura',
					'ven_emp_tipo_identificacion_v' => '_ve_v.ven_emp_tipo_identificacion',
					'ven_emp_numero_identificacion_v' => '_ve_v.ven_emp_numero_identificacion',
					'ven_emp_codigo_postal_v' => '_ve_v.ven_emp_codigo_postal',
					'ven_emp_direccion_v' => '_ve_v.ven_emp_direccion',
					'ven_emp_departamento_v' => '_ve_v.ven_emp_departamento',
					'ven_emp_distrito_v' => '_ve_v.ven_emp_distrito',
					'ven_emp_pais_v' => '_ve_v.ven_emp_pais',
					'ven_emp_telefono_v' => '_ve_v.ven_emp_telefono',
					'ven_emp_contacto_nombre_v' => '_ve_v.ven_emp_contacto_nombre',
					'ven_emp_contacto_correo_v' => '_ve_v.ven_emp_contacto_correo',
					'ven_emp_contacto_nombre_segundo_v' => '_ve_v.ven_emp_contacto_nombre_segundo',
					'ven_emp_contacto_correo_segundo_v' => '_ve_v.ven_emp_contacto_correo_segundo'
				]);

			}

			if($joins['empresa_comprador']){

				$sql->joinLeft(['_ve_c' => TBL_VENTA_EMPRESA], '_ve_c.ven_emp_id = _va.ven_arc_comprador__ven_emp_id', [
					'ven_emp_id_c' => '_ve_c.ven_emp_id',
					'ven_emp_nombre_c' => '_ve_c.ven_emp_nombre',
					'ven_emp_abreviatura_c' => '_ve_c.ven_emp_abreviatura',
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

			if($joins['detalle']){ $sql->joinLeft(['_vd' => TBL_VENTA_DETALLE], '_vd.ven_det_id = _va.ven_arc__ven_det_id', ['ven_det_id', 'ven_det_descripcion']); }

			if($joins['cuenta']){ $sql->joinLeft(['_vc' => TBL_VENTA_CUENTA], '_vc.ven_cuent_id = _va.ven_arc__ven_cuent_id'); }

			if($joins['direccion']){ $sql->joinLeft(['_vdir' => TBL_VENTA_DIRECCION], '_vdir.ven_dir_id = _va.ven_arc__ven_dir_id', ['ven_dir_id', 'ven_dir_descripcion']); }

			if($joins['empaque']){ $sql->joinLeft(['_vepq' => TBL_VENTA_EMPAQUE], '_vepq.ven_epq_id = _va.ven_arc__ven_epq_id', ['ven_epq_id', 'ven_epq_descripcion']); }

			if($joins['orden_produccion']){ $sql->joinLeft(['_vop' => TBL_VENTA_ORDEN_PRODUCCION], '_vop.ven_ord_prod__ven_arc_id = _va.ven_arc_id AND _vop.ven_ord_prod__edo_id != '.ESTADO_ELIMINADO, ['ven_ord_prod_id', 'ven_ord_prod__edo_id']); }

			if($joins['archivo_version']){ $sql->joinLeft(['_vav' => TBL_VENTA_ARCHIVO_VERSION], '_vav.ven_arc_v__ven_arc_id = _va.ven_arc_id', ['ven_arc_v_orden' => 'MAX(_vav.ven_arc_v_orden)'])->group('ven_arc_id'); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _va.ven_arc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }
				
			$sql->where('_va.ven_arc__emp_id = :empresa', ['empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true);

			($datos['id']) ? $sql->where('_va.ven_arc_id = :id', ['id' =>  $datos['id']], true) : '';

			return $this->paramsNuevo('_va.ven_arc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

		public function UltimoCorrelativo($empresa, $id){

			$sql = new Fw_Ds_Select();

			$sql->select()
				->from(['_va' => $this->tableName], ['ven_arc_correlativo'])
				->where('_va.ven_arc__edo_id != :eliminado', ['eliminado' => 7], true)
				->where('_va.ven_arc__emp_id = :empresa', ['empresa' => $empresa], true)
				->where('_va.ven_arc_id != :id', ['id' => $id], true)
				->order('_va.ven_arc_id desc');

			$sql->prepare();

			return $sql->fetchRow();

		}

		protected function procesarRelaciones($sql, $miAlias, &$listaCampos, $joinsSolicitados) {
        
			// Seguridad: Si no mandaron un objeto/array desde el frontend, no hacemos nada
			if (!is_array($joinsSolicitados)) return;
	
			// Recorremos cada llave que mandó el frontend en su JSON
			foreach ($joinsSolicitados as $nombreJoin => $configJoin) {
				
				switch ($nombreJoin) {
					
					case 'archivo_producto':
						$archivoProducto = new Ventas_Ds_VentaArchivoProducto();
						
						$archivoProducto->inyectarJoin($sql, $miAlias, 'ven_arc_id', '_vap', $listaCampos, [ 'columnaDestino' => 'ven_arc_prod__ven_arc_id', 'configJoin'  => $configJoin]);
						break;
	
					case 'puerto_destino':
						$dsPuerto = new Ventas_Ds_VentaPuerto();

						$dsPuerto->inyectarJoin($sql, $miAlias, 'ven_arc_descarga__ven_prt_id', '_vpd', $listaCampos, [ 'columnaDestino' => 'ven_prt_id', 'sufijoFront' => '_destino']);
	
						break;
					case 'puerto_origen':
						$dsPuerto = new Ventas_Ds_VentaPuerto();

						$dsPuerto->inyectarJoin($sql, $miAlias, 'ven_arc_origen__ven_prt_id', '_vpo', $listaCampos, [ 'columnaDestino' => 'ven_prt_id', 'sufijoFront' => '_origen']);
	
						break;
					case 'empresa_comprador':
						$dsEmpresa = new Ventas_Ds_VentaEmpresa();
						
						$dsEmpresa->inyectarJoin($sql, $miAlias, 'ven_arc_comprador__ven_emp_id', '_vec', $listaCampos, [ 'columnaDestino' => 'ven_emp_id', 'sufijoFront' => '_comprador']);
	
						break;

				}
			}
		}
	}