#! /bin/php -c /etc/php.ini 
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mysql_webapp.php');
 
regCronLog('Inició', 'syncRegistroRequerimiento');

//Creacion de la lista de requerimientos

$tblEmpresa = new Empresas_Ds_Empresa();

$rsEmpresas = $tblEmpresa->getAll(array('emp_estado' => 1));

if(count($rsEmpresas) > 0)
{
	$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
	$tblPeriodoSemana = new Main_Ds_PeriodoSemana();
	$tblRequerimiento = new Requerimientos_Ds_Requerimiento();
	$tblRequerimientoDetalle = new Requerimientos_Ds_RequerimientoDetalle();
	$tblRequerimientoDetallePedidoDetalle = new Requerimientos_Ds_RequerimientoDetallePedidoDetalle();
	
	$rsSemanaRequerimiento = $tblPeriodoSemana->getPeriodoSemanaActualRequerimiento();
	$rsSemanaSiguienteRequerimiento = $tblPeriodoSemana->getPeriodoSemanaSiguienteRequerimiento();

	if($rsSemanaRequerimiento !== FALSE && $rsSemanaSiguienteRequerimiento !== FALSE)
	{		
		foreach($rsEmpresas as $rsEmpresa)
		{
			$rsPedidoDetalle = $tblPedidoDetalle->getListaRepositorioPorEmpresa($rsEmpresa['emp_id']);

			if($rsPedidoDetalle !== FALSE)
			{
				$fechaActual = new DateTime();

				$rsRequerimiento = $tblRequerimiento->getRow(array('req_emp_id' => $rsEmpresa['emp_id'], 'req_pds_id' => $rsSemanaRequerimiento['pds_id'], 'req_estado' => 0, 'req_eliminado' => 0)); // 0 estado registrado
				
				if($rsRequerimiento !== FALSE)
				{	
					$idRequerimiento = $rsRequerimiento['req_id'];
				}
				else
				{
					$datosNuevoRequerimiento = array('req_emp_id' => $rsEmpresa['emp_id'],
																					 'req_pds_id' => $rsSemanaRequerimiento['pds_id'],
																					 'req_pds_id_trabajo' => $rsSemanaSiguienteRequerimiento['pds_id'],
																					 'req_fecha_registro' => $fechaActual->format('Y-m-d'),
																					 'req_hora_registro' => $fechaActual->format('H:i:s'),
																					 'req_estado' => 0);

					$idRequerimiento = $tblRequerimiento->insert($datosNuevoRequerimiento);
				}

				if($idRequerimiento != '')
				{
					foreach($rsPedidoDetalle as $itemPedidoDetalle)
					{
						$rsRequerimientoDetalle = FALSE;

						if($itemPedidoDetalle['pdd_es_nuevo'] == 0)
						{
							$rsRequerimientoDetalle = $tblRequerimientoDetalle->getRow(array('rqd_req_id' => $idRequerimiento, 'rqd_art_id' => $itemPedidoDetalle['pdd_art_id'], 'rqd_emo_id' => $itemPedidoDetalle['pdd_emo_id_destino'], 'rqd_emp_id' => $rsEmpresa['emp_id']));
						}

						if($rsRequerimientoDetalle !== FALSE)
						{
							$datosNuevoRequerimientoDetallePedidoDetalle = array('rdp_req_id' => $idRequerimiento,
																																	 'rdp_rqd_id' => $rsRequerimientoDetalle['rqd_id'],
																																	 'rdp_ped_id' => $itemPedidoDetalle['pdd_ped_id'],
																																	 'rdp_pdd_id' => $itemPedidoDetalle['pdd_id'],
																																	 'rdp_art_id' => $itemPedidoDetalle['pdd_art_id'],
																																	 'rdp_cantidad_requerimiento' => $itemPedidoDetalle['pdd_cantidad_requerimiento']);
							
							$tblRequerimientoDetallePedidoDetalle->insert($datosNuevoRequerimientoDetallePedidoDetalle);

							$datosUpdateRequerimientoDetalle = array('rqd_cantidad_estimada' => $rsRequerimientoDetalle['rqd_cantidad_estimada'] + $itemPedidoDetalle['pdd_cantidad_requerimiento']);

							$tblRequerimientoDetalle->update($datosUpdateRequerimientoDetalle, array('conditions' => 'rqd_id = ?', 'bind' => array($rsRequerimientoDetalle['rqd_id'])));

							$datosPedidoDetalle = array('pdd_estado_requerimiento' => 2);

							$tblPedidoDetalle->update($datosPedidoDetalle, array('conditions' => 'pdd_id = ?', 'bind' => array($itemPedidoDetalle['pdd_id'])));
						}
						else
						{
							$datosNuevoRequerimientoDetalle = array('rqd_req_id' => $idRequerimiento,
																											'rqd_emp_id' => $rsEmpresa['emp_id'],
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
																																		 'rdp_cantidad_requerimiento' => $itemPedidoDetalle['pdd_cantidad_requerimiento']);
								
								$tblRequerimientoDetallePedidoDetalle->insert($datosNuevoRequerimientoDetallePedidoDetalle);

								$datosPedidoDetalle = array('pdd_estado_requerimiento' => 2);

								$tblPedidoDetalle->update($datosPedidoDetalle, array('conditions' => 'pdd_id = ?', 'bind' => array($itemPedidoDetalle['pdd_id'])));
							}
						}
					}
				}
			}
		}
	}
}


regCronLog('Finalizó', 'syncRegistroRequerimiento');