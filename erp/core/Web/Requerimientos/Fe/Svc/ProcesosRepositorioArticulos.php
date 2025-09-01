<?php
	/* Class que agrupa procesos */

	class Requerimientos_Fe_Svc_ProcesosRepositorioArticulos
	{
		public function listadoRepositorioArticulos()
		{
			$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

			$rsListadoRepositorio = $tblPedidoDetalle->getListadoRepositorio();
			
			$listaDatosRepositorio = array();
			
			foreach($rsListadoRepositorio as $item)
			{
				$tblEmpresa = new Empresas_Ds_Empresa();

				$rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $item['det_emp_id_origen']));
				//var_dump($rsEmpresa);
				if($rsEmpresa !== FALSE)
				{
					//$nombreEmpresa = ucwords(mb_strtolower($rsEmpresa['emp_nombre']));
					$nombreEmpresa = $rsEmpresa['emp_nombre'];
				}
				else
				{
					$nombreEmpresa = '---';
				}

				if($item['det_persona_id'] == 0)
				{
					$tblEmpresaArea = new Empresas_Ds_EmpresaArea();

					$rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_id' => $item['det_ema_id_origen']));

					if($rsEmpresaArea !== FALSE)
					{
						$nombreColaborador =ucwords(mb_strtolower($rsEmpresaArea['ema_area']));
					}
				}
				else
				{					
					$tblColaborador = new Personas_Ds_Persona();

					$rsColaborador = $tblColaborador->getPersonaById($item['det_persona_id']);
					
					if($rsColaborador !== FALSE)
					{
						$nombreColaborador = $rsColaborador['prs_nombres'] . ' ' . $rsColaborador['prs_apellido_paterno'] . ' ' .  $rsColaborador['prs_apellido_materno'];
					}
				}

				if($item['det_es_nuevo'] == 1)
				{
					$codigo = '---';
					$nombre = $item['det_articulo_nombre'];
					$precio = '---';
					$medida = '---';
				}
				else
				{
					$codigo = $item['articulo_codigo'];
					$nombre = $item['articulo_nombre'];
					$precio = $item['articuli_precio'];
					$medida = $item['articulo_medida'];
				}

				if($item['det_tipo_pedido'] == 1)
        {
        	$tipoPedido = 'Normal';
        }
        elseif($item['det_tipo_pedido'] == 2)
        {
        	$tipoPedido = 'Urgencia';
        }
        elseif($item['det_tipo_pedido'] == 3)
        {
        	$tipoPedido = 'Emergencia';
        }

        $tool = '<a id="toold'.$item['det_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
				            <i class="material-icons">more_vert</i>
				          </a>
				          <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="toold'.$item['det_id'].'">
				          	<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LP_lnkVerPedido" data-idpedido="'.$item['det_id_pedido'].'" data-idpedidodetalle="'.$item['det_id'].'" href="#"><i class="material-icons">assignment</i> <span>Ver Pedido</span></a></li>
				          	<li class="mdl-menu__item"><a class="LP_lnkProprizarItem" data-idpedido="'.$item['det_id_pedido'].'" data-idpedidodetalle="'.$item['det_id'].'" href="#"><i class="material-icons">assignment_turned_in</i> <span>Priorizar item</span></a></li>
				          </ul>';

				$listaDatosRepositorio[] = array('id_producto' => $item['det_articulo_id'],
																						 'tool' => $tool,
																						 'id_detalle' => $item['det_id'],
																						 'codigo' => $codigo,
																						 'nombre' => $nombre,
																						 'cantidad' => $item['det_cantidad_requerimiento'],
																						 'precio' => $precio,
																						 'medida' => $medida,
																						 'descuento' => $tieneDescuento,
																						 'nro_cuota' => $item['det_nro_cuota'],
																						 'id_colaborador' => $item['det_persona_id'],
																						 'colaborador' => $nombreColaborador,
																						 'cc_codigo' => $item['det_cc_codigo'],
																						 'cc_descripcion' => $item['det_cc_descripcion'],
																						 'id_empresa' => $item['det_emp_id_origen'],
																						 'empresa' => $nombreEmpresa,
																						 'tipo_pedido' => $tipoPedido,
																						 'comentario' => $item['det_comentario']);
				
			}

			$response = array('data' => $listaDatosRepositorio, 'count' => count($listaDatosRepositorio));

			echo $_GET['callback'] . '(' . json_encode($response) . ')';
		}

		public function verPedido()
		{
			Pedidos_Fe_Wgt_VerPedidoDetallado::render();
		}

		public function priorizarItem()
		{
			Requerimientos_Fe_Wgt_PriorizarItem::render();
		}

		public function priorizarItemAsignar()
		{
			header('Content-Type: application/json');

			if($_POST['RR_iptMotivoPrioridad'] == '')
			{
				$error['RR_iptMotivoPrioridad'] = 'Ingrese el motivo';
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
			$tblPeriodoSemana = new Main_Ds_PeriodoSemana();
			$tblRequerimiento = new Requerimientos_Ds_Requerimiento();
			$tblRequerimientoDetalle = new Requerimientos_Ds_RequerimientoDetalle();
			$tblRequerimientoDetallePedidoDetalle = new Requerimientos_Ds_RequerimientoDetallePedidoDetalle();

			$itemPedidoDetalle = $tblPedidoDetalle->getRow(array('pdd_id' => $_POST['RR_iptIdPedidoDetalle']));

			$status = 1;

			if($itemPedidoDetalle !== FALSE)
			{
				$fechaActual = new DateTime();

				$rsRequerimiento = $tblRequerimiento->getRow(array('req_emp_id' => $itemPedidoDetalle['pdd_emp_id_destino'], 'req_pds_id' => $_POST['RR_iptIdPeriodo'], 'req_estado' => 0, 'req_eliminado' => 0)); // 0 estado registrado

				if($rsRequerimiento === FALSE)
				{
					$rsSemanaRequerimiento = $tblPeriodoSemana->getPeriodoSemanaPasadaRequerimiento();
					$rsSemanaActualRequerimiento = $tblPeriodoSemana->getPeriodoSemanaActualRequerimiento();

					if($rsSemanaRequerimiento !== FALSE)
					{
						$datosNuevoRequerimiento = array('req_emp_id' => $itemPedidoDetalle['pdd_emp_id_destino'],
																						 'req_pds_id' => $rsSemanaRequerimiento['pds_id'],
																						 'req_pds_id_trabajo' => $rsSemanaActualRequerimiento['pds_id'],
																						 'req_fecha_registro' => $fechaActual->format('Y-m-d'),
																						 'req_hora_registro' => $fechaActual->format('H:i:s'),
																						 'req_estado' => 0);

						$idRequerimiento = $tblRequerimiento->insert($datosNuevoRequerimiento);

						if($idRequerimiento)
						{
							$rsRequerimiento = $tblRequerimiento->getRow(array('req_id' => $idRequerimiento));
						}
					}
				}

				if($rsRequerimiento !== FALSE)
				{
					$idRequerimiento = $rsRequerimiento['req_id'];

					$rsRequerimientoDetalle = FALSE;

					if($itemPedidoDetalle['pdd_es_nuevo'] == 0)
					{
						$rsRequerimientoDetalle = $tblRequerimientoDetalle->getRow(array('rqd_req_id' => $idRequerimiento, 'rqd_art_id' => $itemPedidoDetalle['pdd_art_id'], 'rqd_emo_id' => $itemPedidoDetalle['pdd_emo_id_destino'], 'rqd_emp_id' => $itemPedidoDetalle['pdd_emp_id_destino'], 'rqd_estado' => 0));
					}

					if($rsRequerimientoDetalle !== FALSE)
					{
						$datosNuevoRequerimientoDetallePedidoDetalle = array('rdp_req_id' => $idRequerimiento,
																																 'rdp_rqd_id' => $rsRequerimientoDetalle['rqd_id'],
																																 'rdp_ped_id' => $itemPedidoDetalle['pdd_ped_id'],
																																 'rdp_pdd_id' => $itemPedidoDetalle['pdd_id'],
																																 'rdp_art_id' => $itemPedidoDetalle['pdd_art_id'],
																																 'rdp_cantidad_requerimiento' => $itemPedidoDetalle['pdd_cantidad_requerimiento'],
																																 'rdp_motivo_priorizar' => $_POST['RR_iptMotivoPrioridad']);
							
						$tblRequerimientoDetallePedidoDetalle->insert($datosNuevoRequerimientoDetallePedidoDetalle);

						$datosUpdateRequerimientoDetalle = array('rqd_cantidad_estimada' => $rsRequerimientoDetalle['rqd_cantidad_estimada'] + $itemPedidoDetalle['pdd_cantidad_requerimiento']);

						$tblRequerimientoDetalle->update($datosUpdateRequerimientoDetalle, array('conditions' => 'rqd_id = ?', 'bind' => array($rsRequerimientoDetalle['rqd_id'])));

						$datosPedidoDetalle = array('pdd_estado_requerimiento' => 2);

						$tblPedidoDetalle->update($datosPedidoDetalle, array('conditions' => 'pdd_id = ?', 'bind' => array($itemPedidoDetalle['pdd_id'])));
					}
					else
					{
						$datosNuevoRequerimientoDetalle = array('rqd_req_id' => $idRequerimiento,
																										'rqd_emp_id' => $itemPedidoDetalle['pdd_emp_id_destino'],
																										'rqd_emo_id' => $itemPedidoDetalle['pdd_emo_id_destino'],
																									  'rqd_art_id' => $itemPedidoDetalle['pdd_art_id'],
																									  'rqd_es_nuevo' => $itemPedidoDetalle['pdd_es_nuevo'],
																									  'rqd_cantidad_estimada' => $itemPedidoDetalle['pdd_cantidad_requerimiento'],
																									  'rqd_fecha_registro' => $fechaActual->format('Y-m-d'),
																									  'rqd_hora_registro' => $fechaActual->format('H:i:s'),
																									  'rqd_estado' => 0);

							
						if($itemPedidoDetalle['pdd_es_nuevo'] == 1)
						{
							$datosNuevoRequerimientoDetalle['rqd_art_nombre'] = $itemPedidoDetalle['pdd_art_nombre'];
						}

						$idRequerimientoDetalle = $tblRequerimientoDetalle->insert($datosNuevoRequerimientoDetalle);

						if($idRequerimientoDetalle !== FALSE)
						{
							$datosNuevoRequerimientoDetallePedidoDetalle = array('rdp_req_id' => $idRequerimiento,
																																	 'rdp_rqd_id' => $idRequerimientoDetalle,
																																	 'rdp_ped_id' => $itemPedidoDetalle['pdd_ped_id'],
																																	 'rdp_pdd_id' => $itemPedidoDetalle['pdd_id'],
																																	 'rdp_art_id' => $itemPedidoDetalle['pdd_art_id'],
																																	 'rdp_cantidad_requerimiento' => $itemPedidoDetalle['pdd_cantidad_requerimiento'],
																																 	 'rdp_motivo_priorizar' => $_POST['RR_iptMotivoPrioridad']);
								
							$tblRequerimientoDetallePedidoDetalle->insert($datosNuevoRequerimientoDetallePedidoDetalle);

							$datosPedidoDetalle = array('pdd_estado_requerimiento' => 2);

							$tblPedidoDetalle->update($datosPedidoDetalle, array('conditions' => 'pdd_id = ?', 'bind' => array($itemPedidoDetalle['pdd_id'])));
						}
					}

					$status = 2;
				}
			}

			$response = array('status' => $status);
			echo json_encode($response);
			exit();
		}
	}