<?php

	class Ventas_Ds_VentaOrdenProduccionProducto extends Fw_Ds_Ds
	{
		protected $tableName = TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO;
		protected $alias = '_vopp';
		protected $tableId = 'ven_ord_prod_prodc_id';
        protected $tableEstado = 'ven_ord_prod_prodc__edo_id';

		protected $columnasFiltro = ['ven_ord_prod_prodc_id', 'ven_ord_prod_prodc__edo_id', 'ven_ord_prod_prodc__ven_ord_prod_id'];
		protected $columnasSelect = ['ven_ord_prod_prodc_id', 'ven_ord_prod_prodc_unidad', 'ven_ord_prod_prodc_cantidad'];


		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){
			
			$listaCampos = [
				'ven_ord_prod_prodc_id' => '_vopp.ven_ord_prod_prodc_id',
				'ven_prog_ord_prod_prodc_id' => '_vopp.ven_ord_prod_prodc_id',
				'ven_ord_prod_prodc__edo_id' => '_vopp.ven_ord_prod_prodc__edo_id',
				'ven_ord_prod_prodc__ven_ord_prod_id' => '_vopp.ven_ord_prod_prodc__ven_ord_prod_id',

				'ven_ord_prod__edo_id' => '_vop.ven_ord_prod__edo_id',

				'ven_arc__edo_id' => '_va.ven_arc__edo_id',
				'ven_arc__emp_id' => '_va.ven_arc__emp_id',

				
				'ven_arc_prod_nombre' => '_vap.ven_arc_prod_nombre',
				'ven_arc_prod_titulo' => '_vap.ven_arc_prod_titulo',
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'programacion_orden_produccion' => $jsonJoin->programacion_orden_produccion ?? false,
				'programacion' => $jsonJoin->programacion ?? false,
				'orden_produccion' => $jsonJoin->orden_produccion ?? false,
				'orden_produccion_destino' => $jsonJoin->orden_produccion_destino ?? false,
				'archivo' => $jsonJoin->archivo ?? false,
				'archivo_puerto_descarga' => $jsonJoin->archivo_puerto_descarga ?? false,
				'archivo_producto' => $jsonJoin->archivo_producto ?? false,
				'archivo_empresa_comprador' => $jsonJoin->archivo_empresa_comprador ?? false,
				'producto' => $jsonJoin->producto ?? false,
				'articulo' => $jsonJoin->articulo ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_vopp' => $this->tableName]);

			if($joins['orden_produccion']){ $sql->joinLeft(['_vop' => TBL_VENTA_ORDEN_PRODUCCION], '_vop.ven_ord_prod_id = _vopp.ven_ord_prod_prodc__ven_ord_prod_id'); }

			if($joins['orden_produccion_destino']){ $sql->joinLeft(['_vp_od' => TBL_VENTA_PUERTO], '_vp_od.ven_prt_id = _vop.ven_ord_prod_destino__ven_prt_id', ['ven_prt_id_od' => '_vp_od.ven_prt_id', 'ven_prt_nombre_od' => '_vp_od.ven_prt_nombre', 'ven_prt_pais_od' => '_vp_od.ven_prt_pais']); }

			//if($joins['programacion_orden_produccion']){ $sql->joinLeft(['_vpop' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION], '_vpop.ven_prog_ord_prod__ven_ord_prod_id = _vop.ven_ord_prod_id', ['ven_prog_ord_prod_id', 'ven_prog_ord_prod__edo_id']); }

			//if($joins['programacion']){ $sql->joinLeft(['_vpg' => TBL_VENTA_PROGRAMACION], '_vpg.ven_prog_id = _vpop.ven_prog_ord_prod__ven_prog_id', ['ven_prog_id', 'ven_prog__edo_id', 'ven_prog_semana']); }

			if($joins['archivo']){ $sql->joinLeft(['_va' => TBL_VENTA_ARCHIVO], '_va.ven_arc_id = _vop.ven_ord_prod__ven_arc_id'); }

			if($joins['archivo_puerto_descarga']){ $sql->joinLeft(['_vp_d' => TBL_VENTA_PUERTO], '_vp_d.ven_prt_id = _va.ven_arc_descarga__ven_prt_id', ['ven_prt_id_d' => '_vp_d.ven_prt_id', 'ven_prt_nombre_d' => '_vp_d.ven_prt_nombre', 'ven_prt_pais_d' => '_vp_d.ven_prt_pais']); }

			if($joins['archivo_producto']){ $sql->joinLeft(['_vap' => TBL_VENTA_ARCHIVO_PRODUCTO], '_vap.ven_arc_prod_id = _vopp.ven_ord_prod_prodc__ven_arc_prod_id'); }

			if($joins['archivo_empresa_comprador']){

				$sql->joinLeft(['_ve_c' => TBL_VENTA_EMPRESA], '_ve_c.ven_emp_id = _va.ven_arc_comprador__ven_emp_id', [
					'ven_emp_id_c' => '_ve_c.ven_emp_id',
					'ven_emp_nombre_c' => '_ve_c.ven_emp_nombre',
					'ven_emp_abreviatura_c' => '_ve_c.ven_emp_abreviatura',
					'ven_emp_tipo_identificacion_c' => '_ve_c.ven_emp_tipo_identificacion',
					'ven_emp_numero_identificacion_c' => '_ve_c.ven_emp_numero_identificacion'
				]);

			}

			if($joins['producto']){ $sql->joinLeft(['_vp' => TBL_VENTA_PRODUCTO], '_vp.ven_prod_id = _vap.ven_arc_prod__ven_prod_id'); }

			if($joins['articulo']){ $sql->joinLeft(['_art' => TBL_ARTICULO], '_art.art_id = _vp.ven_prod__art_id', ['art_id', 'art_codigo', 'art_nombre']); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vopp.ven_ord_prod_prodc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }
			
			($datos['ordenProduccion']) ? $sql->where('_vopp.ven_ord_prod_prodc__ven_ord_prod_id = :ordenProduccion', ['ordenProduccion' => $datos['ordenProduccion']], true) : '';
			($datos['id']) ? $sql->where('_vopp.ven_ord_prod_prodc_id = :id', ['id' => $datos['id']], true) : '';

			($datos['ordenesProducciones']) ? $sql->where('_vopp.ven_ord_prod_prodc__ven_ord_prod_id in ('.$datos['ordenesProducciones'].')', [], false) : '';
			
			return $this->paramsNuevo('_vopp.ven_ord_prod_prodc_orden asc, _vopp.ven_ord_prod_prodc_id asc ', $sql , json_decode($datos['params']) , $listaCampos);
		}

		public function ListadoNuevo($datos){
			
			$listaCampos = $this->generarMapaCampos($this->alias, $this->columnasFiltro);

			$sql = new Fw_Ds_Select();
			
			$sql->select()->from([$this->alias => $this->tableName], $this->columnasSelect);

			$joins = $this->parsearJoins($datos['joins'] ?? []);

			$this->procesarRelaciones($sql, $this->alias, $listaCampos, $joins);

			return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);
		}

		protected function procesarRelaciones($sql, $miAlias, &$listaCampos, $joinsSolicitados) {
        
			if (!is_array($joinsSolicitados)) return;
	
			foreach ($joinsSolicitados as $nombreJoin => $configJoin) {
				
				switch ($nombreJoin) {
					case 'programacion_orden_produccion_producto':

						$dsProgOrdProdProdc = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();
						
						$dsProgOrdProdProdc->inyectarJoin($sql, $miAlias, 'ven_ord_prod_prodc_id', '_vpopp', $listaCampos, ['columnaDestino' => 'ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id', 'configJoin'  => $configJoin]);

						break;
					
					case 'archivo_producto':
						$dsProd = new Ventas_Ds_VentaArchivoProducto();
						
						$dsProd->inyectarJoin($sql, $miAlias, 'ven_ord_prod_prodc__ven_arc_prod_id', '_vap', $listaCampos, ['columnaDestino' => 'ven_arc_prod_id']);

						break;
					case 'producto':
						$dsProducto = new Ventas_Ds_VentaProducto();
						
						$dsProducto->inyectarJoin($sql, $miAlias, 'ven_ord_prod_prodc__ven_prod_id', '_vp', $listaCampos, ['columnaDestino' => 'ven_prod_id', 'selectPersonalizado' => ['ven_prod_titulo_op','ven_prod_codigo_op']]);

						break;
					case 'programacion_orden_produccion_producto_concat': 

						/* join realizado especificamente para el sub modulo del control de OP del modulo de ventas */

						$dsProgOrdProdProdc = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();
						
						$dsProgOrdProdProdc->inyectarJoin($sql, $miAlias, 'ven_ord_prod_prodc_id', '_vpopp', $listaCampos, [
							'columnaDestino' => 'ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id',
							'selectPersonalizado' => [ "cantidad_programada" => "GROUP_CONCAT( CONCAT(_vpg.ven_prog_semana,':', _vpopp.ven_prog_ord_prod_prodc_cantidad) SEPARATOR '|' )"],
						]);

						(new Ventas_Ds_VentaProgramacionOrdenProduccion())->inyectarJoin($sql, '_vpopp', 'ven_prog_ord_prod_prodc__ven_prog_ord_prod_id', '_vpop', $listaCampos, ['columnaDestino' => 'ven_prog_ord_prod_id']);

						(new Ventas_Ds_VentaProgramacion())->inyectarJoin($sql, '_vpop', 'ven_prog_ord_prod__ven_prog_id', '_vpg', $listaCampos, ['columnaDestino' => 'ven_prog_id']);

						$sql->group('ven_ord_prod_prodc_id');

						break;

				}
			}
		}

	}