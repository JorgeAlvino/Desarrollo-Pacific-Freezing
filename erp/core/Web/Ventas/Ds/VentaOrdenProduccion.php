<?php

	class Ventas_Ds_VentaOrdenProduccion extends Fw_Ds_Ds
	{
		protected $tableName = TBL_VENTA_ORDEN_PRODUCCION;
		protected $alias = '_vop';
		protected $tableId = 'ven_ord_prod_id';
		protected $tableEstado = 'ven_ord_prod__edo_id';

		protected $columnasFiltro = ['ven_ord_prod_id', 'ven_ord_prod__ven_arc_id', 'ven_ord_prod__edo_id', 'ven_ord_prod_fecha', 'ven_ord_prod__emp_id', 'ven_ord_prod__loc_id', 'ven_ord_prod__usu_id'];
		protected $columnasSelect = ['ven_ord_prod_id', 'ven_ord_prod__edo_id', 'ven_ord_prod_cliente_abreviatura', 'ven_ord_prod_total_producto', 'ven_ord_prod_total_cantidad_producto'] ;

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){
			
			$listaCampos = [
				'ven_ord_prod_id' => '_vop.ven_ord_prod_id',
				'estado' => '_vop.ven_ord_prod__edo_id',
				'ven_ord_prod_cliente' => 'COALESCE(NULLIF(_vop.ven_ord_prod_cliente, ""), NULLIF(_va.ven_arc_comprador_nombre, ""), _ve_c.ven_emp_nombre)',
				'ven_ord_prod__edo_id' => '_vop.ven_ord_prod__edo_id',
				'ven_arc_numero' => '_va.ven_arc_numero',
				'ven_ord_prod_destino__ven_prt_id' => 'COALESCE(NULLIF(_vop.ven_ord_prod_destino__ven_prt_id, ""), _vp_d.ven_prt_id)',
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'orden_produccion_destino' => $jsonJoin->orden_produccion_destino ?? false,
				'orden_produccion_embarque' => $jsonJoin->orden_produccion_embarque ?? false,
				'archivo' => $jsonJoin->archivo ?? false,
				'archivo_puerto_origen' => $jsonJoin->archivo_puerto_origen ?? false,
				'archivo_puerto_descarga' => $jsonJoin->archivo_puerto_descarga ?? false,
				'archivo_empresa_vendedor' => $jsonJoin->archivo_empresa_vendedor ?? false,
				'archivo_empresa_comprador' => $jsonJoin->archivo_empresa_comprador ?? false,
				'orden_produccion_version' => $jsonJoin->orden_produccion_version ?? false,
				'orden_produccion_producto' => $jsonJoin->orden_produccion_producto ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vop' => $this->tableName]);

			if($joins['orden_produccion_destino']){ $sql->joinLeft(['_vp_od' => TBL_VENTA_PUERTO], '_vp_od.ven_prt_id = _vop.ven_ord_prod_destino__ven_prt_id', ['ven_prt_id_od' => '_vp_od.ven_prt_id', 'ven_prt_nombre_od' => '_vp_od.ven_prt_nombre', 'ven_prt_pais_od' => '_vp_od.ven_prt_pais']); }
 
			if($joins['orden_produccion_embarque']){ $sql->joinLeft(['_vp_oe' => TBL_VENTA_PUERTO], '_vp_oe.ven_prt_id = _vop.ven_ord_prod_embarque_ven_prt_id', ['ven_prt_id_oe' => '_vp_oe.ven_prt_id', 'ven_prt_nombre_oe' => '_vp_oe.ven_prt_nombre', 'ven_prt_pais_oe' => '_vp_oe.ven_prt_pais']); }

			if($joins['archivo']){ $sql->joinLeft(['_va' => TBL_VENTA_ARCHIVO], '_va.ven_arc_id = _vop.ven_ord_prod__ven_arc_id'); }

			if($joins['archivo_puerto_origen']){ $sql->joinLeft(['_vp_o' => TBL_VENTA_PUERTO], '_vp_o.ven_prt_id = _va.ven_arc_origen__ven_prt_id',  ['ven_prt_id_o' => '_vp_o.ven_prt_id', 'ven_prt_nombre_o' => '_vp_o.ven_prt_nombre', 'ven_prt_pais_o' => '_vp_o.ven_prt_pais']); }

			if($joins['archivo_puerto_descarga']){ $sql->joinLeft(['_vp_d' => TBL_VENTA_PUERTO], '_vp_d.ven_prt_id = _va.ven_arc_descarga__ven_prt_id', ['ven_prt_id_d' => '_vp_d.ven_prt_id', 'ven_prt_nombre_d' => '_vp_d.ven_prt_nombre', 'ven_prt_pais_d' => '_vp_d.ven_prt_pais']); }

			if($joins['archivo_empresa_vendedor']){

				$sql->joinLeft(['_ve_v' => TBL_VENTA_EMPRESA], '_ve_v.ven_emp_id = _va.ven_arc_vendedor__ven_emp_id', [
					'ven_emp_id_v' => '_ve_v.ven_emp_id',
					'ven_emp_nombre_v' => '_ve_v.ven_emp_nombre',
					'ven_emp_abreviatura_v' => '_ve_v.ven_emp_abreviatura',
					'ven_emp_tipo_identificacion_v' => '_ve_v.ven_emp_tipo_identificacion',
					'ven_emp_numero_identificacion_v' => '_ve_v.ven_emp_numero_identificacion'
				]);

			}

			if($joins['archivo_empresa_comprador']){

				$sql->joinLeft(['_ve_c' => TBL_VENTA_EMPRESA], '_ve_c.ven_emp_id = _va.ven_arc_comprador__ven_emp_id', [
					'ven_emp_id_c' => '_ve_c.ven_emp_id',
					'ven_emp_nombre_c' => '_ve_c.ven_emp_nombre',
					'ven_emp_abreviatura_c' => '_ve_c.ven_emp_abreviatura',
					'ven_emp_tipo_identificacion_c' => '_ve_c.ven_emp_tipo_identificacion',
					'ven_emp_numero_identificacion_c' => '_ve_c.ven_emp_numero_identificacion'
				]);

			}

			if($joins['orden_produccion_producto']){ $sql->joinLeft(['_vopp' => TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO], '_vopp.ven_ord_prod_prodc__ven_ord_prod_id = _vop.ven_ord_prod_id '); }

			if($joins['orden_produccion_version']){ $sql->joinLeft(['_vopv' => TBL_VENTA_ORDEN_PRODUCCION_VERSION], '_vopv.ven_ord_prod_v__ven_ord_prod_id = _vop.ven_ord_prod_id ', ['ven_ord_prod_v_orden' => 'MAX(_vopv.ven_ord_prod_v_orden)'])->group('ven_ord_prod_id'); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vop.ven_ord_prod__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			$sql->where('_vop.ven_ord_prod__emp_id = :empresa', ['empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true);

			($datos['tipo']) ? $sql->where('_vop.ven_ord_prod_tipo = :tipo', ['tipo' => $datos['tipo']], true) : '';
			($datos['id']) ? $sql->where('_vop.ven_ord_prod_id = :id', ['id' => $datos['id']], true) : '';
			
			return $this->paramsNuevo('_vop.ven_ord_prod_id desc', $sql , json_decode($datos['params']) , $listaCampos);
		}

		public function ListadoNuevo($datos){

			$listaCampos = $this->generarMapaCampos($this->alias, $this->columnasFiltro);

			$sql = new Fw_Ds_Select();
			
			$sql->select()->from([$this->alias => $this->tableName], $this->columnasSelect);

			$joins = $this->parsearJoins($datos['joins'] ?? []);

			$this->procesarRelaciones($sql, $this->alias, $listaCampos, $joins);

			return $this->paramsNuevoRefactorizado('', $sql , json_decode($datos['params']) , $listaCampos);

		}

		protected function procesarRelaciones($sql, $miAlias, &$listaCampos, $joinsSolicitados) {
        
			if (!is_array($joinsSolicitados)) return;
	
			foreach ($joinsSolicitados as $nombreJoin => $configJoin) {
				
				switch ($nombreJoin) {
					case 'programacion_orden_produccion':

						$dsProgOrdProd = new Ventas_Ds_VentaProgramacionOrdenProduccion();

						$dsProgOrdProd->inyectarJoin($sql, $miAlias, 'ven_ord_prod_id', '_vpop', $listaCampos, ['columnaDestino' => 'ven_prog_ord_prod__ven_ord_prod_id', 'configJoin'  => $configJoin]);

						break;
					case 'orden_produccion_producto':

						$dsOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

						$dsOrdenProduccionProducto->inyectarJoin($sql, $miAlias, 'ven_ord_prod_id', '_vopp', $listaCampos, [ 'columnaDestino' => 'ven_ord_prod_prodc__ven_ord_prod_id',  'configJoin'  => $configJoin]);

						break;
					case 'archivo':

						$dsArchivo = new Ventas_Ds_VentaArchivo();

						$dsArchivo->inyectarJoin($sql, $miAlias, 'ven_ord_prod__ven_arc_id', '_arc', $listaCampos, ['columnaDestino' => 'ven_arc_id',  'configJoin'  => $configJoin]);
						
						break;
					case 'programacion_orden_produccion_concat':

						$dsProgOrdProd = new Ventas_Ds_VentaProgramacionOrdenProduccion();

						$dsProgOrdProd->inyectarJoin($sql, $miAlias, 'ven_ord_prod_id', '_vpop', $listaCampos, [
							'columnaDestino' => 'ven_prog_ord_prod__ven_ord_prod_id',
							'selectPersonalizado' => [ "OP_prog" => "GROUP_CONCAT(_vpop.ven_prog_ord_prod__ven_prog_id)"]
						]);

						$sql->group('ven_ord_prod_prodc_id');

						break;

				}
			}
		}
	}