<?php
	
	//Entidad de DB:Webapp Table:ws_requerimiento

	class Requerimientos_Ds_Requerimiento extends Fw_Ds_Ds
	{
		private $tableName = TBL_REQUERIMIENTO;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getListadoRequerimientos()
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('re' => TBL_REQUERIMIENTO))
					->joinLeft(array('ps' => TBL_PERIODO_SEMANA), 're.req_pds_id = ps.pds_id')
					->joinLeft(array('pt' => TBL_PERIODO_SEMANA), 're.req_pds_id_trabajo = pt.pds_id', array('pds_numero_t' => 'pt.pds_numero', 'pds_fecha_inicio_t' => 'pt.pds_fecha_inicio', 'pds_fecha_fin_t' => 'pt.pds_fecha_fin'))
					->where('re.req_emp_id = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'])
					->where('re.req_eliminado = ?', 0)
					->order('ps.pds_id DESC');

			$sql->prepare();

			$rsRequerimientos = $sql->fetchAll();

			if(count($rsRequerimientos) > 0)
			{
				return $rsRequerimientos;
			}

			return FALSE;
		}

		public function getRequerimientoCompleto($idRequerimiento = '', $idEmpresa = '')
		{
			if($idRequerimiento != '' AND $idEmpresa != '')
			{
				$sql = new Fw_Ds_Select();
				$tblPedidoDetalleAdicional = new Pedidos_Ds_PedidoDetalleAdicional();

				$sql->select()
						->from(array('rq' => $this->tableName))
						->joinLeft(array('ps' => TBL_PERIODO_SEMANA), 'rq.req_pds_id = ps.pds_id', array('pds_id', 'pds_numero', 'pds_fecha_inicio', 'pds_hora_inicio', 'pds_fecha_fin', 'pds_hora_fin'))
						->where('rq.req_id = ?', $idRequerimiento)
						->where('rq.req_emp_id = ?', $idEmpresa);

				$sql->prepare();

				$rsRequerimiento = $sql->fetchRow();
				
				if($rsRequerimiento !== FALSE)
				{
					$tblPeriodoSemana = new Main_Ds_PeriodoSemana();

					$rsPeriodoSemanaTrabajo = $tblPeriodoSemana->getRow(array('pds_id' => $rsRequerimiento['req_pds_id_trabajo']));

					$fechaSemanaInicio = new DateTime($rsPeriodoSemanaTrabajo['pds_fecha_inicio']);
					$fechaSemanaFin = new DateTime($rsPeriodoSemanaTrabajo['pds_fecha_fin']);

					$rsRequerimiento['pds_fecha_inicio_trabajo_format'] = $fechaSemanaInicio->format('d/m/Y');
					$rsRequerimiento['pds_fecha_fin_trabajo_format'] = $fechaSemanaFin->format('d/m/Y');
					$rsRequerimiento['pds_numero_trabajo'] = $rsPeriodoSemanaTrabajo['pds_numero'];

					$sql->select()
							->from(array('rd' => TBL_REQUERIMIENTO_DETALLE))
							->joinLeft(array('eo' => TBL_EMPRESA_ORGANIZACION), 'rd.rqd_emo_id = eo.emo_id', array('emo_id', 'emo_organizacion'))
							->joinLeft(array('ar' => TBL_ARTICULO), 'rd.rqd_art_id = ar.art_id', array('art_id', 'art_codigo', 'art_nombre', 'art_precio'))
							->joinLeft(array('ae' => TBL_ARTICULO_EMPRESA), 'ae.are_art_id = ar.art_id AND ae.are_emp_id = rd.rqd_emp_id', array('are_id','are_alias', 'are_emp_id'))
							->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))
							->joinLeft(array('mo' => TBL_MONEDA), 'ar.art_mon_id = mo.mon_id', array('mon_id', 'mon_nombre'))
							->where('rd.rqd_req_id = ?', $rsRequerimiento['req_id'])
							->where('rd.rqd_estado = ?', 0)
							->where('rd.rqd_eliminado = ?', 0);

					$sql->prepare();
					//echo $sql->query();
					$rsRequerimientoDetalle = $sql->fetchAll();
					
				

					if(count($rsRequerimientoDetalle) > 0)
					{
						foreach($rsRequerimientoDetalle as $key => $item)
						{

							if($item['are_alias'] != '')
							{
								$rsRequerimientoDetalle[$key]['art_nombre'] = $item['are_alias'];
							}

							$sql->select()
									->from(array('at' => TBL_ARTICULO_STOCK))
									->where('ars_art_id = ?', $item['art_id'])
									->where('ars_emo_id = ?', $item['emo_id']);

							$sql->prepare();
							
							$rsStock = $sql->fetchRow();

							if($rsStock !== FALSE)
							{
								$rsRequerimientoDetalle[$key]['ars_stock'] = $rsStock['ars_disponible'];
								$rsRequerimientoDetalle[$key]['ars_precio'] = $rsStock['ars_precio'];
							}

							if($item['rqd_art_id_asignado'] != '' AND $item['rqd_art_id_asignado'] != 0)
							{
								$sql->select()
										->from(array('ar' => TBL_ARTICULO))
										->joinLeft(array('ae' => TBL_ARTICULO_EMPRESA), 'ar.art_id = ae.are_art_id', array('are_id','are_alias'))
										->joinLeft(array('ac' => TBL_ARTICULO_STOCK), 'ac.ars_art_id = ar.art_id')
										->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))
										->joinLeft(array('mo' => TBL_MONEDA), 'ar.art_mon_id = mo.mon_id', array('mon_id', 'mon_nombre'))							
										->where('are_emp_id = ?', $item['rqd_emp_id'])
										->where('ars_emp_id = ?', $item['rqd_emp_id'])
										->where('ars_emo_id = ?', $item['rqd_emo_id'])
										->where('ars_art_id = ?', $item['rqd_art_id_asignado']);

								$sql->prepare();

								$rsArticuloNuevo = $sql->fetchRow();

								if($rsArticuloNuevo !== FALSE)
								{
									if($rsArticuloNuevo['are_alias'] != '')
									{
										$rsArticuloNuevo['art_nombre'] = $rsArticuloNuevo['are_alias'];
									}

									$rsRequerimientoDetalle[$key]['articulo_nuevo'] = $rsArticuloNuevo;								
								}

							}

							$sql->select()
									->from(array('dp' => TBL_REQUERIMIENTO_DETALLE_PEDIDO_DETALLE))
									->joinLeft(array('ar' => TBL_ARTICULO), 'dp.rdp_art_id = ar.art_id', array('art_id', 'art_codigo', 'art_nombre', 'art_precio'))
									->joinLeft(array('ac' => TBL_ARTICULO_STOCK), 'ac.ars_art_id = ar.art_id', array('ars_disponible'))
									->joinLeft(array('pd' => TBL_PEDIDO_DETALLE), 'dp.rdp_pdd_id = pd.pdd_id', array('pdd_id', 'pdd_comentario','pdd_es_nuevo', 'pdd_cantidad', 'pdd_cantidad_requerimiento','pdd_tipo_item'))
									->joinLeft(array('cc' => TBL_EMPRESA_CENTRO_COSTO), 'pd.pdd_ecc_id = cc.ecc_id', array('ecc_id', 'ecc_codigo', 'ecc_descripcion'))
									->joinLeft(array('pe' => TBL_PEDIDO), 'dp.rdp_ped_id = pe.ped_id', array('ped_id', 'ped_codigo', 'ped_fecha_registro', 'ped_hora_registro', 'ped_tipo'))
									->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pe.ped_ema_id_origen = ea.ema_id', array('ema_id', 'ema_area'))
									->joinLeft(array('us' => TBL_USUARIO), 'pd.pdd_usu_id_creador = us.usu_id', array('usu_prs_id', 'usu_usuario'))
									->joinLeft(array('ps' => TBL_PERSONA), 'us.usu_prs_id = ps.prs_id', array('prs_apellido_paterno', 'prs_apellido_materno', 'prs_nombres'))
									->where('pe.ped_eliminado = ?', 0);
									
									if($item['rqd_art_id_asignado'] != '' AND $item['rqd_art_id_asignado'] != 0 || $item['rqd_art_id'] != '' AND $item['rqd_art_id'] != 0){
									$sql->where('ac.ars_emo_id = ?', $item['rqd_emo_id']);	
										
									}
									
								$sql->where('dp.rdp_req_id = ?', $rsRequerimiento['req_id'])
									->where('dp.rdp_rqd_id = ?', $item['rqd_id'])
									->where('dp.rdp_estado = ?', 0);

							$sql->prepare();
							//echo $sql->query();
							$rsRequerimientoDetallePedidoDetalle = $sql->fetchAll();
							
							if(count($rsRequerimientoDetallePedidoDetalle) > 0)
							{
								foreach ($rsRequerimientoDetallePedidoDetalle as $dpKey => $dpItem)
								{
									$rsCountDetalleAdicional = $tblPedidoDetalleAdicional->existeAdicional($dpItem['pdd_id']);

									if($rsCountDetalleAdicional !== FALSE)
									{
										$itemDatosAdicionales = 1;
									}
									else
									{
										$itemDatosAdicionales = 0;
									}

									$rsRequerimientoDetallePedidoDetalle[$dpKey]['pdd_dato_adicional'] = $itemDatosAdicionales;

									$fechaPedido = new DateTime($dpItem['ped_fecha_registro']);

									$rsRequerimientoDetallePedidoDetalle[$dpKey]['ped_fecha_registro_format'] = $fechaPedido->format('d/m/Y');

									if($dpItem['ped_tipo'] = 1)
									{
										$rsRequerimientoDetallePedidoDetalle[$dpKey]['ped_tipo_format'] = 'Urgencia';
									}
									elseif($dpItem['ped_tipo'] = 2)
									{
										$rsRequerimientoDetallePedidoDetalle[$dpKey]['ped_tipo_format'] = 'Emergencia';
									}
									else
									{
										$rsRequerimientoDetallePedidoDetalle[$dpKey]['ped_tipo_format'] = 'Normal';
									}
								}

								$rsRequerimientoDetalle[$key]['pedido_detalle'] = $rsRequerimientoDetallePedidoDetalle;
							}
						}

						$rsRequerimiento['requerimiento_detalle'] = $rsRequerimientoDetalle;
					}
				}
				
				

				return $rsRequerimiento;
			}
		}

	}