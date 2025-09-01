<?php

	class Ventas_Ds_VentaProgramacionAccion extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_PROGRAMACION_ACCION;
		private $tableId = 'ven_prog_acc_id';
		private $tableEstado = 'ven_prog_acc__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function Listado($datos){

			$listaCampos = [
				'ven_prog_acc_id' => '_vpa.ven_prog_acc_id',
				'ven_prog_acc__edo_id' => '_vpa.ven_prog_acc__edo_id',
				'ven_prog_acc__ven_prog_id' => '_vpa.ven_prog_acc__ven_prog_id',
				'ven_prog_acc__ven_prog_ord_prod_id' => '_vpa.ven_prog_acc__ven_prog_ord_prod_id',
				'ven_prog_acc__ven_prog_ord_prod_prodc_id' => '_vpa.ven_prog_acc__ven_prog_ord_prod_prodc_id'
				// 'ven_prog_acc_fecha_created_' => '_vpa.ven_prog_acc_fecha_created_',
				// 'ven_prog_acc_id' => '_vpa.ven_prog_acc_id',
				// 'ven_prog_acc__ven_prog_ord_prod_id' => '_vpa.ven_prog_acc__ven_prog_ord_prod_id',
				// 'ven_prog_acc__ven_prog_ord_prod_prodc_id' => '_vpa.ven_prog_acc__ven_prog_ord_prod_prodc_id'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'programacion_accion' => $jsonJoin->programacion_accion ?? false,
				'programacion' => $jsonJoin->programacion ?? false,
				'programacion_orden_produccion' => $jsonJoin->programacion_orden_produccion ?? false,
				'orden_produccion' => $jsonJoin->orden_produccion ?? false,
				'archivo' => $jsonJoin->archivo ?? false,
				'programacion_orden_produccion_producto' => $jsonJoin->programacion_orden_produccion_producto ?? false,
				'orden_produccion_producto' => $jsonJoin->orden_produccion_producto ?? false,
				'producto' => $jsonJoin->producto ?? false,
				'usuario' => $jsonJoin->usuario ?? false,
				'localidad' => $jsonJoin->localidad ?? false,
				'empresa' => $jsonJoin->empresa ?? false,
				'persona' => $jsonJoin->persona ?? false,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			

			//--------- Aun falta modificar esta consulta para que no muestre info sensible ya que ahora msimo muestra todo de la bd ---------------//

			$sql->select()
				->fromNuevo(['_vpa' => $this->tableName]);

			if($joins['programacion']){ $sql->joinLeft(['_vp' => TBL_VENTA_PROGRAMACION], '_vp.ven_prog_id = _vpa.ven_prog_acc__ven_prog_id'); }

			if($joins['programacion_orden_produccion']){ $sql->joinLeft(['_vpop' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION], '_vpop.ven_prog_ord_prod_id = _vpa.ven_prog_acc__ven_prog_ord_prod_id'); }

			if($joins['orden_produccion']){ $sql->joinLeft(['_vop' => TBL_VENTA_ORDEN_PRODUCCION], '_vop.ven_ord_prod_id = _vpop.ven_prog_ord_prod__ven_ord_prod_id'); }

			if($joins['archivo']){ $sql->joinLeft(['_va' => TBL_VENTA_ARCHIVO], '_va.ven_arc_id = _vop.ven_ord_prod__ven_arc_id'); }

			if($joins['programacion_orden_produccion_producto']){ $sql->joinLeft(['_vpopp' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION_PRODUCTO], '_vpopp.ven_prog_ord_prod_prodc_id = _vpa.ven_prog_acc__ven_prog_ord_prod_prodc_id'); }

			if($joins['orden_produccion_producto']){ $sql->joinLeft(['_vopp' => TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO], '_vopp.ven_ord_prod_prodc_id = _vpopp.ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id'); }

			if($joins['producto']){ $sql->joinLeft(['_vprod' => TBL_VENTA_PRODUCTO], '_vprod.ven_prod_id = _vpopp.ven_prog_ord_prod_prodc__ven_prod_id'); }

			if($joins['programacion_accion']){ $sql->joinLeft(['_vpavpa' => $this->tableName], '_vpavpa.ven_prog_acc_id = _vpa.ven_prog_acc__ven_prog_acc_id', ['ven_prog_acc_json_data_out' => '_vpavpa.ven_prog_acc_json_data']); }

			if($joins['persona']){ $sql->joinLeft(['_prs' => TBL_PERSONA], '_prs.prs_id = _vpa.ven_prog_acc__prs_id',['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno']); }

			if($joins['empresa']){ $sql->joinLeft(['_emp' => TBL_EMPRESA], '_emp.emp_id = _vpa.ven_prog_acc__emp_id', ['emp_id', 'emp_nombre']); }

			if($joins['localidad']){ $sql->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _vpa.ven_prog_acc__loc_id', ['loc_id', 'loc_nombre']); }

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vpa.ven_prog_acc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }
		

			($datos['id']) ? $sql->where('_vpa.ven_prog_acc_id = :id', ['id' => $datos['id']], true) : $sql;
			($datos['programacion']) ? $sql->where('_vpa.ven_prog_acc__ven_prog_id = :programacion', ['programacion' => $datos['programacion']], true) : $sql;
			($datos['programacionOrdenProduccion']) ? $sql->where('_vpa.ven_prog_acc__ven_prog_ord_prod_id = :programacionOrdenProduccion', ['programacionOrdenProduccion' => $datos['programacionOrdenProduccion']], true) : $sql;
			($datos['programacionOrdenProduccionProducto']) ? $sql->where('_vpa.ven_prog_acc__ven_prog_ord_prod_prodc_id = :programacionOrdenProduccionProducto', ['programacionOrdenProduccionProducto' => $datos['programacionOrdenProduccionProducto']], true) : $sql;
		
			//return $this->paramsNuevo('_vpa.ven_prog_acc_id desc', $sql , json_decode($datos['params']) , $listaCampos);


			$rsDatos = $this->paramsNuevo('_vpa.ven_prog_acc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

			foreach($rsDatos['rs'] as $key => $datos){

				$rsDatos['rs'][$key]['ven_prog_acc_json_data'] = ($datos['ven_prog_acc_json_data']) ? json_decode($datos['ven_prog_acc_json_data']) : null;
				$rsDatos['rs'][$key]['ven_prog_acc_json_data_out'] = ($datos['ven_prog_acc_json_data_out']) ? json_decode($datos['ven_prog_acc_json_data_out']) : null;
			}

			return $rsDatos;


		}
		
		// public function Listado($datos, $q){

		// 	$listaCampos = [
		// 		'ven_prog_acc_fecha_created_' => '_vpa.ven_prog_acc_fecha_created_',
		// 		'ven_prog_acc_id' => '_vpa.ven_prog_acc_id',
		// 		'ven_prog_acc__ven_prog_ord_prod_id' => '_vpa.ven_prog_acc__ven_prog_ord_prod_id',
		// 		'ven_prog_acc__ven_prog_ord_prod_prodc_id' => '_vpa.ven_prog_acc__ven_prog_ord_prod_prodc_id'
		// 	];

		// 	$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

		// 	$joins = [
		// 		'localidad' => $jsonJoin->localidad ?? false,
		// 		'empresa' => $jsonJoin->empresa ?? false,
		// 		'programacion_version' => $jsonJoin->programacion_version ?? false,
		// 		'estado' => $jsonJoin->estado ?? true
		// 	];
			
		// 	$sql = new Fw_Ds_Select();
			

		// 	//--------- Aun falta modificar esta consulta para que no muestre info sensible ya que ahora msimo muestra todo de la bd ---------------//

		// 	$sql->select()
		// 		->fromNuevo(['_vpa' => $this->tableName]);

		// 	if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vpa.ven_prog_acc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }
			
		// 	$sql->select()
		// 		->fromNuevo(['_vpa' => $this->tableName])
		// 		->joinLeft(['_vpavpa' => $this->tableName], '_vpavpa.ven_prog_acc_id = _vpa.ven_prog_acc__ven_prog_acc_id', ['ven_prog_acc_json_data_out' => '_vpavpa.ven_prog_acc_json_data'])
		// 		->joinLeft(['_vp' => TBL_VENTA_PROGRAMACION], '_vp.ven_prog_id = _vpa.ven_prog_acc__ven_prog_id')
		// 		->joinLeft(['_vpop' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION], '_vpop.ven_prog_ord_prod_id = _vpa.ven_prog_acc__ven_prog_ord_prod_id')
		// 		->joinLeft(['_vop' => TBL_VENTA_ORDEN_PRODUCCION], '_vop.ven_ord_prod_id = _vpop.ven_prog_ord_prod__ven_ord_prod_id')
		// 		->joinLeft(['_va' => TBL_VENTA_ARCHIVO], '_va.ven_arc_id = _vop.ven_ord_prod__ven_arc_id')
		// 		->joinLeft(['_vpopp' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION_PRODUCTO], '_vpopp.ven_prog_ord_prod_prodc_id = _vpa.ven_prog_acc__ven_prog_ord_prod_prodc_id')
		// 		->joinLeft(['_vopp' => TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO], '_vopp.ven_ord_prod_prodc_id = _vpopp.ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id')
		// 		->joinLeft(['_prs' => TBL_PERSONA], '_prs.prs_id = _vpa.ven_prog_acc__prs_id',['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno'])
		// 		->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _vpa.ven_prog_acc__loc_id', ['loc_id', 'loc_nombre'])
		// 		->joinLeft(['_emp' => TBL_EMPRESA], '_emp.emp_id = _vpa.ven_prog_acc__emp_id', ['emp_id', 'emp_nombre'])
		// 		->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _vpa.ven_prog_acc__edo_id', ['edo_id', 'edo_nombre', 'edo_color']);

		// 	($datos['id']) ? $sql->where('_vpa.ven_prog_acc_id = :id', ['id' => $datos['id']], true) : $sql;
		// 	($datos['programacion']) ? $sql->where('_vpa.ven_prog_acc__ven_prog_id = :programacion', ['programacion' => $datos['programacion']], true) : $sql;
		// 	($datos['programacionOrdenProduccion']) ? $sql->where('_vpa.ven_prog_acc__ven_prog_ord_prod_id = :programacionOrdenProduccion', ['programacionOrdenProduccion' => $datos['programacionOrdenProduccion']], true) : $sql;
		// 	($datos['programacionOrdenProduccionProducto']) ? $sql->where('_vpa.ven_prog_acc__ven_prog_ord_prod_prodc_id = :programacionOrdenProduccionProducto', ['programacionOrdenProduccionProducto' => $datos['programacionOrdenProduccionProducto']], true) : $sql;
		
		// 	$rsDatos = $this->paramsNuevo('_vpa.ven_prog_acc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		// 	foreach($rsDatos['rs'] as $key => $datos){

		// 		$rsDatos['rs'][$key]['ven_prog_acc_json_data'] = json_decode($datos['ven_prog_acc_json_data']);
		// 		$rsDatos['rs'][$key]['ven_prog_acc_json_data_out'] = json_decode($datos['ven_prog_acc_json_data_out']);

		// 	}

		// 	return $rsDatos;

		// }
	}
