<?php
/* Class que agrupa procesos de orden de servicio llamada es /pedidos/wsg/procesos-modificar-orden-servicio/funcion */

class Solicitudes_Fe_Svc_ProcesosModificarOrdenSolicitudEfectivo
{
	public function listaSolicitudEfectivoDetalle()
	{
		$callback = $_GET['callback'];
		$idSolicitudEfectivo = $_POST['idSolicitudEfectivo'];

		$tblSolicitudEfectivoDetalle = new Solicitudes_Ds_SolSolicitudEfectivoDetalle();

		$listaSolicitudEfectivoDetalle = [];

		$contadorRegistros = 0;

		$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

		$rsSolicitudEfectivoDetalle = $tblSolicitudEfectivoDetalle->getAll(['sod_sef_id' => $idSolicitudEfectivo, 'sod_eliminado' => 0]);

		foreach($rsSolicitudEfectivoDetalle as $item)
		{
			$tool = '<a id="tool'.$item['sod_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
           			<i class="material-icons">more_vert</i>
         				</a>
         				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$item['sod_id'].'">';

      $tool.= '<li class="mdl-menu__item"><a class="MS_linkEditarItem" data-iditem="'.$item['sod_id'].'" href="#"><i class="material-icons">mode_edit</i> <span>Editar item</span></a></li>';
      $tool.= '<li class="mdl-menu__item"><a class="MS_linkQuitarItem" data-iditem="'.$item['sod_id'].'" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>
      				 	</ul>';
      $tool.= '<li class="mdl-menu__item"><a class="MF_linkQuitarItem" data-iditem="'.$item['sod_id'].'" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>
      				 	</ul>';

      $rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' =>$item['sod_tim_id']]);

      if($rsTipoMoneda !== FALSE)
      {
      	$tipoMoneda = $rsTipoMoneda['tim_descripcion'];
      }
      else
      {
      	$tipoMoneda = '';
      }

			$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($item['sod_ecc_id']);

			if($rsEmpresaCentroCosto !== FALSE)
			{
				$centro_costo = $rsEmpresaCentroCosto['codigo'] . ' - ' . $rsEmpresaCentroCosto['descripcion'];
				$cc_codigo = $rsEmpresaCentroCosto['codigo'];
				$cc_descripcion = $rsEmpresaCentroCosto['descripcion'];
			}
			else
			{
				$cc_codigo = '';
				$cc_descripcion = '';	
			}

      $listaSolicitudEfectivoDetalle[] = ['id' => $item['sod_id'],
       																		'tool' => $tool,
       																		'centro_costo' => $centro_costo,
       																		'motivo' => $item['sod_motivo'],
       																		'tipo_moneda' => $tipoMoneda,       																		
       																		'monto' => $item['sod_item_precio']];

			$contadorRegistros++;
		}

		$response = array('data' => $listaSolicitudEfectivoDetalle, 'count' => $contadorRegistros);

		echo $_GET['callback'] . '(' . json_encode($response) . ')';
	}

	public function agregarItemSolicitudEfectivo()
	{
		//header('Content-Type: application/json');

		if($_POST['MS_iptTipo'] == '0')
		{
			$error['MS_iptTipo'] = 'Seleccione el tipo de moneda';
		}

		if($_POST['MS_iptIdCentroCosto'] == '')
		{
			$error['MS_iptIdCentroCosto'] = 'Seleccione el centro de costo';
		}

		if($_POST['MS_iptMotivo'] == '')
		{
			$error['MS_iptMotivo'] = 'Ingrese el motivo';
		}

		if($_POST['MS_iptMonto'] == '')
		{
			$error['MS_iptMonto'] = 'Ingrese el monto';
		}
			
		if($_POST['MS_iptComentarioDetalle'] == '')
		{
			$error['MS_iptComentarioDetalle'] = 'Ingrese el comentario';
		}

		if(count($error) > 0)
		{
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$tblSolicitudEfectivo= new Solicitudes_Ds_SolSolicitudEfectivo();

		$rsSolicitudEfectivo = $tblSolicitudEfectivo->getRow(['sef_id' => $_POST['MS_iptIdSolicitudEfectivo']]);

		if($rsSolicitudEfectivo === FALSE)
		{
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$tblSolicitudEfectivoDetalle = new Solicitudes_Ds_SolSolicitudEfectivoDetalle();
		$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

		$fechaRegistro = new DateTime();

		$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($_POST['MS_iptIdCentroCosto']);

		$datosSolicitudEfectivoDetalle = ['sod_sef_id' 					=> $_POST['MS_iptIdSolicitudEfectivo'],
														 					'sod_emp_id_origen' 	=> $rsSolicitudEfectivo['sef_emp_id_origen'],
														 					'sod_emo_id_origen' 	=> $rsSolicitudEfectivo['sef_emo_id_origen'],
														 					'sod_ema_id_origen' 	=> $rsSolicitudEfectivo['sef_ema_id_origen'],														 					
														 					'sod_motivo' 					=> $_POST['MS_iptMotivo'],
														 					'sod_tim_id'					=> $_POST['MS_iptTipo'],
														 					'sod_item_precio' 		=> $_POST['MS_iptMonto'],
														 					'sod_ecc_id' 					=> $rsEmpresaCentroCosto['id'],
														 					'sod_fecha_registro' 	=> $fechaRegistro->format('Y-m-d'),
														 					'sod_hora_registro' 	=> $fechaRegistro->format('H:i:s'),
														 					'sod_estado'					=> 0, // Registrado
														 					'sod_comentario' 			=> $_POST['MS_iptComentarioDetalle'],
														 					'sod_eliminado'				=> 0, // No eliminado
														 					'sod_usu_id_creador' 	=> $_SESSION[FE_USER_SESSION]['usu_id']
																			];
				
		$idSolicitudEfectivoDetalle = $tblSolicitudEfectivoDetalle->insert($datosSolicitudEfectivoDetalle);

		if($idSolicitudEfectivoDetalle !== FALSE)
		{
			//registro sucesos
			global $scs;

			/*registrar suceso*/
			$scs->registrarSuceso(PROC_SOLICITUD_EFECTIVO_ITEM, $idSolicitudEfectivoDetalle, HITO_SOLICITUD_EFECTIVO_ITEM_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosSolicitudEfectivoDetalle);
		}

		$response = ['status' => 2];
		echo json_encode($response);
		exit();
	}

	public function editarItemSolicitudEfectivo()
	{
		Solicitudes_Fe_Wgt_ModificarItemSolicitudEfectivo::render();
	}

	public function actualizarItemSolicitudEfectivo()
	{
		header('Content-Type: application/json');

		if($_POST['MS_iptTipoEdit'] == '')
		{
			$error['MS_iptTipoEdit'] = 'Seleccione un tipo de moneda';
		}

		if($_POST['MS_iptIdCentroCostoEdit'] == '')
		{
			$error['MS_iptIdCentroCostoEdit'] = 'Seleccione el centro de costo';
		}

		if($_POST['MS_iptMotivoEdit'] == '')
		{
			$error['MS_iptMotivoEdit'] = 'Ingrese el motivo';
		}

		if($_POST['MS_iptMontoEdit'] == '')
		{
			$error['MS_iptMontoEdit'] = 'Ingrese el monto';
		}

		if($_POST['MS_iptComentarioEdit'] == '')
		{
			$error['MS_iptComentarioEdit'] = 'Ingrese el comentario';
		}

		if($_POST['MS_iptIdItemEdit'] == '')
		{
			$error['MS_iptIdItemEdit'] = 'Item no definido';
		}

		if(count($error) > 0)
		{
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$tblSolicitudEfectivoDetalle = new Solicitudes_Ds_SolSolicitudEfectivoDetalle();
		$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

		$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($_POST['MS_iptIdCentroCostoEdit']);

		$datosSolicitudEfectivoDetalle = ['sod_ecc_id' 			=> $rsEmpresaCentroCosto['id'],
																			'sod_motivo' 			=> $_POST['MS_iptMotivoEdit'],
																			'sod_tim_id' 			=> $_POST['MS_iptTipoEdit'],
														 					'sod_item_precio' => $_POST['MS_iptMontoEdit'],														 					
														 					'sod_comentario'	=> $_POST['MS_iptComentarioEdit']
														];
				
		$tblSolicitudEfectivoDetalle->update($datosSolicitudEfectivoDetalle, ['conditions' => 'sod_id = ?', 'bind' => [$_POST['MS_iptIdItemEdit']]]);

		//registro sucesos
		global $scs;
				
		/*registrar suceso*/
		$scs->registrarSuceso(PROC_SOLICITUD_EFECTIVO_ITEM, $_POST['MS_iptIdItemEdit'], HITO_SOLICITUD_EFECTIVO_ITEM_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosSolicitudEfectivoDetalle);

		$response = ['status' => 2];

		echo json_encode($response);

		exit();
	}

	public function eliminarItemSolicitudEfectivo()
	{
		if($_POST['idItem'] != '')
		{
			$tblSolicitudEfectivoDetalle = new Solicitudes_Ds_SolSolicitudEfectivoDetalle();

			$tblSolicitudEfectivoDetalle->update(['sod_eliminado' => 1], ['conditions' => 'sod_id = ?', 'bind' => [$_POST['idItem']]]);

			//registro sucesos
			global $scs;
					
			/*registrar suceso*/
			$scs->registrarSuceso(PROC_SOLICITUD_EFECTIVO_ITEM, $_POST['idItem'], HITO_SOLICITUD_EFECTIVO_ITEM_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
		}
	}

	public function actualizarSolicitudEfectivo()
	{
		header('Content-Type: application/json');

		if($_POST['MS_iptIdSolicitudEfectivo'] == '')
		{
			$error['MS_iptIdSolicitudEfectivo'] = 'Solicitud no definida';
		}
		if($_POST['MS_iptLocalidad'] == 0)
		{
			$error['MS_iptLocalidad'] = 'Seleccione una localidad';
		}

		if(count($error) > 0)
		{
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$tblSolicitudEfectivo= new Solicitudes_Ds_SolSolicitudEfectivo();

		$datosSolicitudEfectivo = [	'sef_comentario' => $_POST['MS_iptComentario'],
										 						'sef_loc_id' => $_POST['MS_iptLocalidad']];

		$tblSolicitudEfectivo->update($datosSolicitudEfectivo, ['conditions' => 'sef_id = ?', 'bind' => [$_POST['MS_iptIdSolicitudEfectivo']]]);

		//registro sucesos
		global $scs;
					
		/*registrar suceso*/
		$scs->registrarSuceso(PROC_SOLICITUD_EFECTIVO, $_POST['MS_iptIdSolicitudEfectivo'], HITO_SOLICITUD_EFECTIVO_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

		$response = ['status' => 2];
		echo json_encode($response);
		exit();
	}
}