<?php
	
	//Entidad de DB:Webapp Table:ws_pedido_detalle_persona_descuento

	class Pedidos_Ds_PedidoDetallePersonaDescuento extends Fw_Ds_Ds
	{
		private $tableName = 'ws_pedido_detalle_persona_descuento';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function Listado($datos){

			$listaCampos = [
			];
		
			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];

			$inicio = new DateTime(preg_replace('/ \(.*\)$/', '', $datos['inicio']));
			$inicio->setTimezone(new DateTimeZone('America/Lima'));
			
			$final = new DateTime(preg_replace('/ \(.*\)$/', '', $datos['final']));
			$final->setTimezone(new DateTimeZone('America/Lima'));

			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(array('pc' => $this->tableName))
				->joinLeft(array('ps' => TBL_PERSONA), 'pc.pdc_prs_id = ps.prs_id', array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'))
				->joinLeft(array('pe' => TBL_PEDIDO), 'pc.pdc_ped_id = pe.ped_id', array('ped_id', 'ped_codigo', 'ped_fecha_registro', 'ped_hora_registro', 'ped_prs_id_supervisor'))
				->joinLeft(array('pd' => TBL_PEDIDO_DETALLE), 'pc.pdc_pdd_id = pd.pdd_id', array('pdd_id', 'pdd_cantidad', 'pdd_precio'))
				->joinLeft(array('eo' => TBL_EMPRESA_ORGANIZACION), 'pd.pdd_emo_id_destino = eo.emo_id', array('emo_loc_id'))
				->joinLeft(array('ar' => TBL_ARTICULO), 'pd.pdd_art_id = ar.art_id', array('art_id', 'art_codigo', 'art_nombre'))
				->joinLeft(array('art' => TBL_ARTICULO_STOCK), 'ar.art_id = art.ars_art_id', array('ars_id', 'ars_precio', 'ars_precio_venta'))
				->joinLeft(array('ae' => TBL_ARTICULO_EMPRESA), 'ar.art_id = ae.are_art_id', array('are_id', 'are_alias'))
				->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))						
				//->where('ae.are_emp_id = :empresa2', ['empresa2' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']] , true )
				//->where('pe.ped_emp_id_origen = :origen', ['origen' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true)
				->where('pc.pdc_estado <> :estado', ['estado' => 3], true)
				//->where('art.ars_emp_id = :empresa', ['empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true )
				//->where('art.ars_emo_id = :organizacion', ['organizacion' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id']], true )
				->where('art.ars_inactivo = :inactivo', ['inactivo' => 0], true)
				->where('DATE(pc.pdc_fecha_registro) BETWEEN :f_inicio AND :f_final', ['f_inicio' => $inicio->format('Y-m-d'), 'f_final' => $final->format('Y-m-d')], true);

				// if($_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'] != '')
				// {
				// 	$sql->where('eo.emo_loc_id = :localidad', ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']], true );
				// }

			return $this->paramsNuevo('pc.pdc_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

		public function generarListaDescuentos($idPedido, $idPedidoDetalle, $idPersona) //genera la lista de descuentos
		{
			if($idPedido != '' && $idPedidoDetalle != '' && $idPersona != '')
			{
				$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

				$rsPedidoDetalle = $tblPedidoDetalle->getRow(array('pdd_id' => $idPedidoDetalle, 'pdd_ped_id' => $idPedido, 'pdd_prs_id' => $idPersona, 'pdd_eliminado' => 0, 'pdd_descontar' => 1));
				
				if($rsPedidoDetalle !== FALSE)
				{
					// ojo con el precio de descuento

					$nPrecio = bmgTruncateFloat(($rsPedidoDetalle['pdd_precio'] * $rsPedidoDetalle['pdd_cantidad']), 1);
					
					if($rsPedidoDetalle['pdd_nro_cuota'] > 0)
					{
						if($rsPedidoDetalle['pdd_nro_cuota'] == 1)
						{
							$listaCuotas[] = array('nro_cuota' => 1,
																	   'monto_cuota' => $nPrecio);

						}
						else
						{
							$montoDescuento = bmgTruncateFloat(($nPrecio / $rsPedidoDetalle['pdd_nro_cuota']), 1);
							
							$montoTotalDescuento = 0;

							for($i = 1; $i <= $rsPedidoDetalle['pdd_nro_cuota']; $i++)
							{
								$montoTotalDescuento = $montoTotalDescuento + $montoDescuento;

								$listaMontos[] = $montoDescuento;
							}

							if($montoTotalDescuento < $nPrecio)
							{
								$listaMontos[0] = $listaMontos[0] + ($nPrecio - $montoTotalDescuento);
							}

							foreach ($listaMontos as $key => $value)
							{
								$listaCuotas[] = array('nro_cuota' => $key + 1,
																			 'monto_cuota' => $value);
							}
						}
							
						$fechaRegistro = new DateTime();

						foreach ($listaCuotas as $item)
						{
							$listaDatosInsert = array('pdc_ped_id' => $idPedido,
																				'pdc_pdd_id' => $idPedidoDetalle,
																				'pdc_prs_id' => $idPersona,
																				//'pdc_pds_id' =>  // ojo con este dato aun no se registra.
																				'pdc_nro_cuota_total' => $rsPedidoDetalle['pdd_nro_cuota'],
																				'pdc_nro_cuota' => $item['nro_cuota'],
																				'pdc_monto_dscto' => $item['monto_cuota'],
																				'pdc_estado' => 0,
																				'pdc_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																				'pdc_hora_registro' => $fechaRegistro->format('H:i:s')
																				);

							$this->insert($listaDatosInsert);
						}

						return TRUE;
					}
				}
			}

			return false;
		}

		public function anularListaDescuentos($idPedido, $idPedidoDetalle, $idPersona) //anula la lista de descuentos
		{
			if($idPedido != '' && $idPedidoDetalle != '' && $idPersona != '')
			{
				$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

				$rsPedidoDetalle = $tblPedidoDetalle->getRow(array('pdd_id' => $idPedidoDetalle, 'pdd_ped_id' => $idPedido, 'pdd_prs_id' => $idPersona, 'pdd_eliminado' => 0, 'pdd_descontar' => 1));

				if($rsPedidoDetalle !== FALSE)
				{
					$sql = new Fw_Ds_Select();

					$sql->select()
							->from(array('pc' => $this->tableName))
							->where('pdc_ped_id = ?', $idPedido)
							->where('pdc_pdd_id = ?', $idPedidoDetalle)
							->where('pdc_prs_id = ?', $idPersona)
							->where('pdc_estado = ?', 0)
							->order('pdc_id ASC');

					$sql->prepare();
					
					$rsPersonaDescuentos = $sql->fetchAll();

					if($rsPersonaDescuentos !== FALSE)
					{
						foreach($rsPersonaDescuentos as $itemDescuento)
						{
							$this->update(array('pdc_estado' => 3), array('conditions' => 'pdc_id = ?', 'bind' => array($itemDescuento['pdc_id'])));
						}
					}
				}
			}
		}

		public function enCobroListaDescuentos($idPedido, $idPedidoDetalle, $idPersona) //actualiza la lista de descuentos
		{
			if($idPedido != '' && $idPedidoDetalle != '' && $idPersona != '')
			{
				$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

				$rsPedidoDetalle = $tblPedidoDetalle->getRow(array('pdd_id' => $idPedidoDetalle, 'pdd_ped_id' => $idPedido, 'pdd_prs_id' => $idPersona, 'pdd_eliminado' => 0, 'pdd_descontar' => 1));

				if($rsPedidoDetalle !== FALSE)
				{
					$sql = new Fw_Ds_Select();

					$sql->select()
							->from(array('pc' => $this->tableName))
							->where('pdc_ped_id = ?', $idPedido)
							->where('pdc_pdd_id = ?', $idPedidoDetalle)
							->where('pdc_prs_id = ?', $idPersona)
							->where('pdc_estado = ?', 0)
							->order('pdc_id ASC');

					$sql->prepare();
					
					$rsPersonaDescuentos = $sql->fetchAll();

					if($rsPersonaDescuentos !== FALSE)
					{
						$fechaHoy = new DateTime();

						foreach($rsPersonaDescuentos as $itemDescuento)
						{
							$sql->select()
									->from(array('ps' => TBL_PERIODO_SEMANA))
									->where('pds_fecha_inicio <= ?', $fechaHoy->format('Y-m-d'))
									->where('pds_fecha_fin >= ?', $fechaHoy->format('Y-m-d'));
								
							$sql->prepare();

							$rsSemanaDescuento = $sql->fetchRow();

							if($rsSemanaDescuento !== FALSE)
							{
								$this->update(array('pdc_estado' => 1, 'pdc_pds_id' => $rsSemanaDescuento['pds_id']), array('conditions' => 'pdc_id = ?', 'bind' => array($itemDescuento['pdc_id'])));

								$fechaHoy->add(new DateInterval('P7D'));
							}
						}
					}
				}
			}
		}

		public function generarListaRecalculoDescuentos($listaIdsDscuentos, $idPersona, $nroCuotas, $idPeriodo) // genera nueva lista de descuentos en base a una o unas existentes
		{
			if(count($listaIdsDscuentos) > 0 && $idPersona != '' && $nroCuotas != '' && $idPeriodo != '')
			{
				$montoTotalDscto = 0;

				$idPedido = 0;
				$idPedidoDetalle = 0;

				foreach($listaIdsDscuentos as $itemId)
				{
					$rsItemDscto = $this->getRow(array('pdc_id' => $itemId, 'pdc_prs_id' => $idPersona));

					if($rsItemDscto !== FALSE)
					{
						$montoTotalDscto = $montoTotalDscto + $rsItemDscto['pdc_monto_dscto'];
						$idPedido = $rsItemDscto['pdc_ped_id'];
						$idPedidoDetalle = $rsItemDscto['pdc_pdd_id'];
					}
				}

				if($montoTotalDscto > 0 && $nroCuotas > 0 && $idPedido != 0 && $idPedidoDetalle != 0)					
				{
					$$montoTotalDscto = bmgTruncateFloat($montoTotalDscto, 1);

					if($nroCuotas == 1)
					{
						$listaCuotas[] = array('nro_cuota' => 1,
																	 'monto_cuota' => $montoTotalDscto);
					}
					else
					{
						$montoDescuento = bmgTruncateFloat(($montoTotalDscto / $nroCuotas), 1);
							
						$montoTotalDescuento = 0;

						for($i = 1; $i <= $nroCuotas; $i++)
						{
							$montoTotalDescuento = $montoTotalDescuento + $montoDescuento;

							$listaMontos[] = $montoDescuento;
						}

						if($montoTotalDescuento < $montoTotalDscto)
						{
							$listaMontos[0] = $listaMontos[0] + ($montoTotalDscto - $montoTotalDescuento);
						}

						/*
						$montoDescuento = round(($montoTotalDscto / $nroCuotas), 1, PHP_ROUND_HALF_UP);
						
						for($i = 1; $i <= $nroCuotas; $i++)
						{
							$listaMontos[] = $montoDescuento;
						}*/

						foreach ($listaMontos as $key => $value)
						{
							$listaCuotas[] = array('nro_cuota' => $key + 1,
																		 'monto_cuota' => $value);
						}
					}
							
					$fechaRegistro = new DateTime();

					$tblPeriodoSemana = new Main_Ds_PeriodoSemana();

					$rsPeriodoSemana = $tblPeriodoSemana->getRow(array('pds_id' => $idPeriodo));

					if($rsPeriodoSemana !== FALSE)
					{
						$fechaHoy = new DateTime($rsPeriodoSemana['pds_fecha_inicio']);
					}
					else
					{
						$fechaHoy = new DateTime();
					}

					$sql = new Fw_Ds_Select();

					foreach ($listaCuotas as $item)
					{
						$sql->select()
								->from(array('ps' => TBL_PERIODO_SEMANA))
								->where('pds_fecha_inicio <= ?', $fechaHoy->format('Y-m-d'))
								->where('pds_fecha_fin >= ?', $fechaHoy->format('Y-m-d'));
								
						$sql->prepare();

						$rsSemanaDescuento = $sql->fetchRow();

						if($rsSemanaDescuento !== FALSE)
						{
							//$this->update(array('pdc_estado' => 1, 'pdc_pds_id' => $rsSemanaDescuento['pds_id']), array('conditions' => 'pdc_id = ?', 'bind' => array($itemDescuento['pdc_id'])));
							$idPeriodoSemana = $rsSemanaDescuento['pds_id'];
							$estadoDscto = 1;
						}
						else
						{
							$idPeriodoSemana = 0;
							$estadoDscto = 0;
						}

						$listaDatosInsert = array('pdc_ped_id' => $idPedido,
																			'pdc_pdd_id' => $idPedidoDetalle,
																			'pdc_prs_id' => $idPersona,
																			'pdc_pds_id' => $idPeriodoSemana,
																			'pdc_nro_cuota_total' => $nroCuotas,
																			'pdc_nro_cuota' => $item['nro_cuota'],
																			'pdc_monto_dscto' => $item['monto_cuota'],
																			'pdc_estado' => $estadoDscto,
																			'pdc_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																			'pdc_hora_registro' => $fechaRegistro->format('H:i:s'),
																			'pdc_ids_referencia' => json_encode($listaIdsDscuentos)
																			);

						$this->insert($listaDatosInsert);
					
						$fechaHoy->add(new DateInterval('P7D'));
					}

					foreach($listaIdsDscuentos as $itemId)// actualizamos los antiguos descuentos a recalculados
					{
						$this->update(array('pdc_estado' => 3), array('conditions' => 'pdc_id = ?', 'bind' => array($itemId)));
					}

					return TRUE;
				}
			}

			return FALSE;
		}

		public function getDescuentosSemana($idPeriodoSemana)
		{
			if($idPeriodoSemana != '')
			{
				$tblPersona = new Personas_Ds_Persona();

				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('pc' => $this->tableName))
						->joinLeft(array('ps' => TBL_PERSONA), 'pc.pdc_prs_id = ps.prs_id', array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'))
						->joinLeft(array('pe' => TBL_PEDIDO), 'pc.pdc_ped_id = pe.ped_id', array('ped_id', 'ped_codigo', 'ped_fecha_registro', 'ped_hora_registro', 'ped_prs_id_supervisor'))
						->joinLeft(array('pd' => TBL_PEDIDO_DETALLE), 'pc.pdc_pdd_id = pd.pdd_id', array('pdd_id', 'pdd_cantidad', 'pdd_precio'))
						->joinLeft(array('eo' => TBL_EMPRESA_ORGANIZACION), 'pd.pdd_emo_id_destino = eo.emo_id', array('emo_loc_id'))
						->joinLeft(array('ar' => TBL_ARTICULO), 'pd.pdd_art_id = ar.art_id', array('art_id', 'art_codigo', 'art_nombre'))
						->joinLeft(array('art' => TBL_ARTICULO_STOCK), 'ar.art_id = art.ars_art_id', array('ars_id', 'ars_precio', 'ars_precio_venta'))
						->joinLeft(array('ae' => TBL_ARTICULO_EMPRESA), 'ar.art_id = ae.are_art_id', array('are_id', 'are_alias'))
						->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))						
						->where('ae.are_emp_id = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'])
						->where('pe.ped_emp_id_origen = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'])
						->where('pc.pdc_pds_id = ?', $idPeriodoSemana)
						->where('pc.pdc_estado <> ?', 3)
						->where('art.ars_emp_id = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'])
						->where('art.ars_emo_id = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'])
						->where('art.ars_inactivo = ?', 0)
						->order('ps.prs_apellido_paterno ASC, ps.prs_apellido_materno ASC');

				if($_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'] != '')
				{
					$sql->where('eo.emo_loc_id = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']);
				}

				$sql->prepare();
				//echo $sql->query();
				$rsDescuentos = $sql->fetchAll();

				if($rsDescuentos !== FALSE)
				{
					foreach ($rsDescuentos as $key => $item)
					{
						$rsSupervisor = $tblPersona->getRow(array('prs_id' => $item['ped_prs_id_supervisor']));

						$fechaRegistroPedido = new DateTime($item['ped_fecha_registro']);

						$rsDescuentos[$key]['ped_fecha_registro_format'] = $fechaRegistroPedido->format('d/m/Y');
						$rsDescuentos[$key]['prs_apellido_paterno'] = ucwords(mb_strtolower($item['prs_apellido_paterno']));
						$rsDescuentos[$key]['prs_apellido_materno'] = ucwords(mb_strtolower($item['prs_apellido_materno']));
						$rsDescuentos[$key]['prs_nombres'] = ucwords(mb_strtolower($item['prs_nombres']));
						$rsDescuentos[$key]['art_nombre'] = ucwords(mb_strtolower($item['are_alias'] != '' ? $item['are_alias'] : $item['art_nombre']));

						if($rsSupervisor !== FALSE)
						{
							$rsDescuentos[$key]['sup_apellido_paterno'] = ucwords(mb_strtolower($rsSupervisor['prs_apellido_paterno']));
							$rsDescuentos[$key]['sup_apellido_materno'] = ucwords(mb_strtolower($rsSupervisor['prs_apellido_materno']));
							$rsDescuentos[$key]['sup_nombres'] = ucwords(mb_strtolower($rsSupervisor['prs_nombres']));
						}
					}
				}

				return $rsDescuentos;
			}

			return FALSE;
		}

		public function getDescuentosPedidoDetallePersona($idPedido, $idPedidoDetalle, $idPersona)
		{
			if($idPedido != '' && $idPedidoDetalle != '' && $idPersona != '')
			{
				/*$tblPedido = new Pedidos_Ds_Pedido();

				$rsPedido = $tblPedido->getRow(array('ped_id' => $idPedido));*/

				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('pc' => $this->tableName))
						->joinLeft(array('pm' => TBL_PERIODO_SEMANA), 'pc.pdc_pds_id = pm.pds_id',array('pds_id', 'pds_numero', 'pds_fecha_inicio', 'pds_fecha_fin'))
						->joinLeft(array('ps' => TBL_PERSONA), 'pc.pdc_prs_id = ps.prs_id', array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'))
						->joinLeft(array('pe' => TBL_PEDIDO), 'pc.pdc_ped_id = pe.ped_id', array('ped_id', 'ped_codigo', 'ped_fecha_registro', 'ped_hora_registro','ped_emp_id_origen', 'ped_ema_id_origen'))
						->joinLeft(array('pd' => TBL_PEDIDO_DETALLE), 'pc.pdc_pdd_id = pd.pdd_id', array('pdd_id', 'pdd_cantidad', 'pdd_precio'))
						->joinLeft(array('ar' => TBL_ARTICULO), 'pd.pdd_art_id = ar.art_id', array('art_id', 'art_codigo', 'art_nombre'))
						->joinLeft(array('ae' => TBL_ARTICULO_EMPRESA), 'ar.art_id = ae.are_art_id AND ae.are_emp_id = pe.ped_emp_id_destino', array('are_id', 'are_alias'))
						->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))
						->where('pc.pdc_estado <> ?', 3)
						->where('pe.ped_id = ?', $idPedido)
						->where('pd.pdd_id = ?', $idPedidoDetalle)
						->where('pc.pdc_prs_id = ?', $idPersona);

				$sql->prepare();

				$rsDescuentos = $sql->fetchAll();

				if($rsDescuentos !== FALSE)
				{
					foreach ($rsDescuentos as $key => $item)
					{
						$fechaRegistroPedido = new DateTime($item['ped_fecha_registro']);
						$fechaSemanaInicio = new DateTime($item['pds_fecha_inicio']);
						$fechaSemanaFin = new DateTime($item['pds_fecha_fin']);

						$rsDescuentos[$key]['ped_fecha_registro_format'] = $fechaRegistroPedido->format('d/m/Y');
						$rsDescuentos[$key]['pds_fecha_inicio_format'] = $fechaSemanaInicio->format('d/m/Y');
						$rsDescuentos[$key]['pds_fecha_fin_format'] = $fechaSemanaFin->format('d/m/Y');
						$rsDescuentos[$key]['prs_apellido_paterno'] = ucwords(mb_strtolower($item['prs_apellido_paterno']));
						$rsDescuentos[$key]['prs_apellido_materno'] = ucwords(mb_strtolower($item['prs_apellido_materno']));
						$rsDescuentos[$key]['prs_nombres'] = ucwords(mb_strtolower($item['prs_nombres']));
						$rsDescuentos[$key]['art_nombre'] = ucwords(mb_strtolower($item['are_alias'] != '' ? $item['are_alias'] : $item['art_nombre']));
					}
				}

				return $rsDescuentos;
			}

			return FALSE;
		}

		//descuentos semana empleados
		public function getDescuentosSemanaEmpleado($idPeriodoSemana)
		{
			if($idPeriodoSemana != '')
			{
				$tblPersona = new Personas_Ds_Persona();

				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('pd' => TBL_PEDIDO_DETALLE), array('pdd_estado', 'pdd_tipo_asignacion', 'pdd_precio'))
						->joinLeft(array('pe' => TBL_PEDIDO), 'pd.pdd_ped_id = pe.ped_id', array('ped_id', 'ped_codigo', 'ped_fecha_registro', 'ped_hora_registro', 'ped_prs_id_supervisor', 'ped_estado'))
						->joinLeft(array('ps' => TBL_PERSONA), 'pd.pdd_prs_id = ps.prs_id', array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'))
						->joinLeft(array('eo' => TBL_EMPRESA_ORGANIZACION), 'pd.pdd_emo_id_destino = eo.emo_id', array('emo_loc_id'))
						->joinLeft(array('ar' => TBL_ARTICULO), 'pd.pdd_art_id = ar.art_id', array('art_id', 'art_codigo', 'art_nombre'))
						->joinLeft(array('ac' => TBL_ARTICULO_STOCK), 'pd.pdd_art_id = ac.ars_art_id AND pd.pdd_emp_id_destino = ac.ars_emp_id AND pd.pdd_emo_id_destino = ac.ars_emo_id', array('ars_disponible', 'ars_precio'))
						->joinLeft(array('ae' => TBL_ARTICULO_EMPRESA), 'ar.art_id = ae.are_art_id', array('are_id', 'are_alias'))
						->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))
						->where('pd.pdd_estado >= ?', 4)
						->where('pd.pdd_equipo_emergencia = ?', 2)
						->where('pd.pdd_tipo_asignacion = ?', 1)
						->where('pd.pdd_prs_id > ?', 0)
						/*->where('ac.ars_emp_id > ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'])
						->where('ac.ars_emo_id > ?', 91)*/
						->where('ae.are_emp_id = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'])
						->where('pd.pdd_emp_id_origen = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'])
						->where('pd.pdd_emo_id_origen = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'])
						->order('ps.prs_apellido_paterno ASC, ps.prs_apellido_materno ASC');
				

				if($_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'] != '')
				{
					$sql->where('eo.emo_loc_id = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']);
				}

				$sql->prepare();
				echo $sql->query();
				$rsDescuentos = $sql->fetchAll();
			}
		}



		//Funcion solo para casos especiales ROOT
		public function getDescuentosSemanaCustom($idPeriodoSemana)
		{
			if($idPeriodoSemana != '')
			{
				$tblPersona = new Personas_Ds_Persona();

				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('pc' => $this->tableName))
						->joinLeft(array('ps' => TBL_PERSONA), 'pc.pdc_prs_id = ps.prs_id', array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'))
						->joinLeft(array('pe' => TBL_PEDIDO), 'pc.pdc_ped_id = pe.ped_id', array('ped_id', 'ped_codigo', 'ped_fecha_registro', 'ped_hora_registro', 'ped_prs_id_supervisor'))
						->joinLeft(array('pd' => TBL_PEDIDO_DETALLE), 'pc.pdc_pdd_id = pd.pdd_id', array('pdd_id', 'pdd_cantidad', 'pdd_precio'))
						->joinLeft(array('eo' => TBL_EMPRESA_ORGANIZACION), 'pd.pdd_emo_id_destino = eo.emo_id', array('emo_loc_id'))
						->joinLeft(array('ar' => TBL_ARTICULO), 'pd.pdd_art_id = ar.art_id', array('art_id', 'art_codigo', 'art_nombre'))
						->joinLeft(array('ae' => TBL_ARTICULO_EMPRESA), 'ar.art_id = ae.are_art_id', array('are_id', 'are_alias'))
						->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))						
						->where('ae.are_emp_id = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'])
						->where('pe.ped_emp_id_origen = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'])
						->where('pc.pdc_pds_id = ?', $idPeriodoSemana)
						//->where('pc.pdc_estado <> ?', 3)
						->where('pc.pdc_estado = ?', 0)
						->order('ps.prs_apellido_paterno ASC, ps.prs_apellido_materno ASC');

				if($_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'] != '')
				{
					$sql->where('eo.emo_loc_id = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']);
				}

				$sql->prepare();
				//echo $sql->query();
				$rsDescuentos = $sql->fetchAll();

				if($rsDescuentos !== FALSE)
				{
					foreach ($rsDescuentos as $key => $item)
					{
						$rsSupervisor = $tblPersona->getRow(array('prs_id' => $item['ped_prs_id_supervisor']));

						$fechaRegistroPedido = new DateTime($item['ped_fecha_registro']);

						$rsDescuentos[$key]['ped_fecha_registro_format'] = $fechaRegistroPedido->format('d/m/Y');
						$rsDescuentos[$key]['prs_apellido_paterno'] = ucwords(mb_strtolower($item['prs_apellido_paterno']));
						$rsDescuentos[$key]['prs_apellido_materno'] = ucwords(mb_strtolower($item['prs_apellido_materno']));
						$rsDescuentos[$key]['prs_nombres'] = ucwords(mb_strtolower($item['prs_nombres']));
						$rsDescuentos[$key]['art_nombre'] = ucwords(mb_strtolower($item['are_alias'] != '' ? $item['are_alias'] : $item['art_nombre']));

						if($rsSupervisor !== FALSE)
						{
							$rsDescuentos[$key]['sup_apellido_paterno'] = ucwords(mb_strtolower($rsSupervisor['prs_apellido_paterno']));
							$rsDescuentos[$key]['sup_apellido_materno'] = ucwords(mb_strtolower($rsSupervisor['prs_apellido_materno']));
							$rsDescuentos[$key]['sup_nombres'] = ucwords(mb_strtolower($rsSupervisor['prs_nombres']));
						}
					}
				}

				return $rsDescuentos;
			}

			return FALSE;
		}
	}