<?php

class Main_Fe_TestEstado
{
	public function render()
  {
  	
  	
/*  	$tblTarjetaAsistencia = new Asistencia_Ds_TarjetaAsistente();
  	$tblPersonaTarjetaAsistencia = new Asistencia_Ds_PersonaTarjetaAsistencia();
  	
  	
  	foreach($codigos as $codigo){
  		
  		//$tblTarjetaAsistencia->update(['taa_disponible' => 0, 'taa_eliminado' => 0, 'taa_estado' => 1], array('conditions' => 'taa_codigo = ?', 'bind' => array($codigo)));
  		$tblPersonaTarjetaAsistencia->delete('pta_taa_codigo = '.$codigo);
  	}
  	
  	echo 'listo';
*/
  	
  		/*$tbl = new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso();
  		
  		$sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('um' => TBL_UELMP))
            ->where('um.uelmp_usu_id = :usuario', array('usuario' => 193), true)
            //->where('um.uelmp_emp_id = :empresa', array('empresa' => 42), true)
            //->where('um.uelmp_loc_id = :localidad', array('localidad' => 2), true)
            //->where('um.uelmp_mod_id = :modulo', array('modulo' => 51), true)
			;
        $sql->prepare();

        $rsPermisos = $sql->fetchAll();
      
		foreach($rsPermisos as $item){
			
				$valid = $tbl->getRow(['uelmp_usu_id' => 197, 'uelmp_emp_id' => $item['uelmp_emp_id'], 'uelmp_loc_id' => $item['uelmp_loc_id'], 'uelmp_mod_id' => $item['uelmp_mod_id'], 'uelmp_permiso' => $item['uelmp_permiso']]);
				
				if(!$valid){
					$tbl->insert(['uelmp_usu_id' => 197, 'uelmp_emp_id' => $item['uelmp_emp_id'], 'uelmp_loc_id' => $item['uelmp_loc_id'], 'uelmp_mod_id' => $item['uelmp_mod_id'], 'uelmp_permiso' => $item['uelmp_permiso']]);
				}
		}
		
		echo 'listo';/*
		
		
		// CODIGO PARA AGREGAR 1 AÑO MAS DE FECHAS A LAS TABLAS SEMANA_PERIODO Y SEMANA_PERIODO_ISO //
		
		/*$sql = new Fw_Ds_Select();
		$sql2 = new Fw_Ds_Select();
		$tblPeriodoSemana = new Main_Ds_PeriodoSemana();
		$tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
		
		$sql->from(['_pds' => TBL_PERIODO_SEMANA])
		->order('_pds.pds_id DESC')
		->limit(0,1);
			
		$sql->prepare();
		$rsPeriodoSemana = $sql->fetchRow();
		
		$fecha = new DateTime($rsPeriodoSemana['pds_fecha_fin']);
		
		for($x = 1; $x < 53; $x++){
			
			$inicio = $fecha->add(new DateInterval('P1D'));
			$fecha = new DateTime($inicio->format('Y-m-d'));
			$final = $fecha->add(new DateInterval('P6D'));
			
			$tblPeriodoSemana->insert([
				'pds_prd_id' => 10, 
				'pds_numero' => $x, 
				'pds_fecha_inicio' => $inicio->format('Y-m-d'),
				'pds_hora_inicio' => '00:00:00',
				'pds_fecha_fin' => $final->format('Y-m-d'),
				'pds_hora_fin' => '00:00:00'
			]);
			
		}
		
		$sql2->from(['_pdi' => TBL_PERIODO_SEMANA_ISO])
		->order('_pdi.pdi_id DESC')
		->limit(0,1);
			
		$sql2->prepare();
		$rsPeriodoSemanaIso = $sql2->fetchRow();
		
		$fecha = new DateTime($rsPeriodoSemanaIso['pdi_fecha_fin']);
		
		for($x = 1; $x < 53; $x++){
			
			$inicio = $fecha->add(new DateInterval('P1D'));
			$fecha = new DateTime($inicio->format('Y-m-d'));
			$final = $fecha->add(new DateInterval('P6D'));
			
			$tblPeriodoSemanaIso->insert([
				'pdi_prd_id' => 10, 
				'pdi_numero' => $x, 
				'pdi_fecha_inicio' => $inicio->format('Y-m-d'),
				'pdi_fecha_fin' => $final->format('Y-m-d'),
			]);
			
		}
		
		echo 'Listo';*/
	//--------------------------------------------------------------------------------------------------
		
		
		
/*		
		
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
	*/	


  }
}
