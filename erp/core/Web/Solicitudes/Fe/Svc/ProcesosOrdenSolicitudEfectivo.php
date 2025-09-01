<?php
/* Class que agrupa procesos de orden de atencion llamada es /pedidos/wsg/procesos-orden-servicio/funcion */

class Solicitudes_Fe_Svc_ProcesosOrdenSolicitudEfectivo
{
	public function guardarSolicitudEfectivo()
	{
		header('Content-Type: application/json');

		if($_POST['SE_iptEmpresa'] == 0)
		{
			$error['SE_iptEmpresa'] = 'Seleccione una empresa';
		}

		if($_POST['SE_iptEmpresaArea'] == 0)
		{
			$error['SE_iptEmpresaArea'] = 'Seleccione un área';
		}

		if($_POST['SE_iptLocalidad'] == 0)
		{
			$error['SE_iptLocalidad'] = 'Seleccione una localidad';
		}

		if ($_POST['SE_iptComentario'] == '') 
		{
			$error['SE_iptComentario'] = 'Ingrese un comentario';
		}

		if(count($_SESSION['_prepareSolicitudEfectivo']['listaDetalleSolicitudEfectivo']) <= 0)
		{
			$error['listaDetalleItems'] = 'Ingrese los items de la solicitud de efectivo';
		}

		if(count($error) > 0)
		{
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$tblSolicitudEfectivo = new Solicitudes_Ds_SolSolicitudEfectivo();

		$correlativo = $tblSolicitudEfectivo->getCorrelativo($_POST['SE_iptEmpresa']);

		if($correlativo === FALSE)
		{
			$response = ['status' => 1, 'error' => 'Error fatal'];
			echo json_encode($response);
			exit();
		}

		$fechaRegistro = new DateTime();
		$tblPeriodo = new Main_Ds_Periodo();

		$rsPeriodo = $tblPeriodo->getPeriodoActual();

		$codigoSolicitudEfectivo = $rsPeriodo['prd_periodo'] . '-' . str_pad((int)$correlativo + 1, 8, "0", STR_PAD_LEFT);

		$datosSolicitudEfectivo = [	'sef_prd_id' 					=> $rsPeriodo['prd_id'],
																'sef_pds_id'					=> $_POST['SE_iptPeriodoSemana'],
																'sef_correlativo' 		=> (int)$correlativo + 1,
																'sef_codigo' 					=> $codigoSolicitudEfectivo,
																'sef_emp_id_origen' 	=> $_POST['SE_iptEmpresa'],
																'sef_emo_id_origen'		=> $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'],
																'sef_ema_id_origen' 	=> $_POST['SE_iptEmpresaArea'],
																'sef_loc_id' 					=> $_POST['SE_iptLocalidad'],
																'sef_fecha_registro'	=> $fechaRegistro->format('Y-m-d'),
																'sef_hora_registro' 	=> $fechaRegistro->format('H:i:s'),
																'sef_estado'					=> 0, // Registrado
																'sef_comentario' 			=> $_POST['SE_iptComentario'],
																'sef_eliminado'				=> 0, // No eliminado
																'sef_usu_id_creador' 	=> $_SESSION[FE_USER_SESSION]['usu_id']
															];

		$idSolicitudEfectivo = $tblSolicitudEfectivo->insert($datosSolicitudEfectivo);

		if($idSolicitudEfectivo !== FALSE)
		{
			global $scs;

			$scs->registrarSuceso(PROC_SOLICITUD_EFECTIVO, $idSolicitudEfectivo, HITO_SOLICITUD_EFECTIVO_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosSolicitudEfectivo);

			$tblSolicitudEfectivoDetalle = new Solicitudes_Ds_SolSolicitudEfectivoDetalle();

			$listaDetalleSolicitudEfectivo = $_SESSION['_prepareSolicitudEfectivo']['listaDetalleSolicitudEfectivo'];

			$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

			foreach($listaDetalleSolicitudEfectivo as $item)
			{
				$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($item['centro_costo']);

				$datosSolicitudEfectivoDetalle = ['sod_sef_id' 					=> $idSolicitudEfectivo,
																 					'sod_emp_id_origen' 	=> $_POST['SE_iptEmpresa'],
																 					'sod_emo_id_origen' 	=> $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'],
																 					'sod_ema_id_origen' 	=> $_POST['SE_iptEmpresaArea'],
																 					'sod_motivo'					=> $item['motivo'],
																 					'sod_tim_id' 					=> $item['tipo_moneda'],
																 					'sod_item_precio' 		=> $item['monto'],
																 					'sod_ecc_id' 					=> $rsEmpresaCentroCosto['id'],
																 					'sod_fecha_registro'	=> $fechaRegistro->format('Y-m-d'),
																 					'sod_hora_registro' 	=> $fechaRegistro->format('H:i:s'),
																 					'sod_estado'					=> 0, // Registrado
																 					'sod_comentario' 			=> $item['comentario'],
																 					'sod_eliminado'				=> 0, // No eliminado
																 					'sod_usu_id_creador' 	=> $_SESSION[FE_USER_SESSION]['usu_id']
																					];
				
				$idSolicitudEfectivoDetalle = $tblSolicitudEfectivoDetalle->insert($datosSolicitudEfectivoDetalle);

				if($idSolicitudEfectivoDetalle !== FALSE)
				{
					$scs->registrarSuceso(PROC_SOLICITUD_EFECTIVO_ITEM, $idSolicitudEfectivoDetalle, HITO_SOLICITUD_EFECTIVO_ITEM_REGISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosSolicitudEfectivoDetalle);
				}
			}
		}

		unset($_SESSION['_prepareSolicitudEfectivo']);

		$response = ['status' => 2];

		echo json_encode($response);

		exit();
	}

	public function agregarItemSolicitudEfectivo()
	{
		if($_POST['SE_iptTipo'] == '0')
		{
			$error['SE_iptTipo'] = 'Seleccione el tipo de moneda';
		}

		if($_POST['SE_iptIdCentroCosto'] == '')
		{
			$error['SE_iptIdCentroCosto'] = 'Seleccione el centro de costo';
		}

		if($_POST['SE_iptMotivo'] == '')
		{
			$error['SE_iptMotivo'] = 'Ingrese el motivo';
		}

		if($_POST['SE_iptMonto'] == '')
		{
			$error['SE_iptMonto'] = 'Ingrese el monto';
		}
			
		if($_POST['SE_iptComentarioDetalle'] == '')
		{
			$error['SE_iptComentarioDetalle'] = 'Ingrese el comentario';
		}

		if(count($error) > 0)
		{
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$listaDetalleSolicitudEfectivo = $_SESSION['_prepareSolicitudEfectivo']['listaDetalleSolicitudEfectivo'];

		$listaDetalleSolicitudEfectivo[] = ['centro_costo'	=> $_POST['SE_iptIdCentroCosto'],
															 					'motivo'			 	=> $_POST['SE_iptMotivo'],
															 					'tipo_moneda' 	=> $_POST['SE_iptTipo'],
															 					'monto' 				=> $_POST['SE_iptMonto'] == '' ? 0 : $_POST['SE_iptMonto'],
															 					'comentario' 		=> $_POST['SE_iptComentarioDetalle']
															 					];

		$_SESSION['_prepareSolicitudEfectivo']['listaDetalleSolicitudEfectivo'] = $listaDetalleSolicitudEfectivo;

		$response = ['status' => 2];
		echo json_encode($response);
		exit();
	}

	public function editarItemSolicitudEfectivo()
	{
		Solicitudes_Fe_Wgt_EditarItemSolicitudEfectivo::render();
	}

	public function actualizarItemSolicitudEfectivo()
	{
		header('Content-Type: application/json');

		if($_POST['SE_iptTipoEdit'] == '')
		{
			$error['SE_iptTipoEdit'] = 'Seleccione un tipo de moneda';
		}

		if($_POST['SE_iptIdCentroCostoEdit'] == '')
		{
			$error['SE_iptIdCentroCostoEdit'] = 'Seleccione el centro de costo';
		}

		if($_POST['SE_iptMotivoEdit'] == '')
		{
			$error['SE_iptMotivoEdit'] = 'Ingrese el motivo';
		}

		if($_POST['SE_iptMontoEdit'] == '')
		{
			$error['SE_iptMontoEdit'] = 'Ingrese el monto';
		}

		if($_POST['SE_iptComentarioEdit'] == '')
		{
			$error['SE_iptComentarioEdit'] = 'Ingrese el comentario';
		}

		if($_POST['SE_iptIdItemEdit'] == '')
		{
			$error['SE_iptIdItemEdit'] = 'Item no definido';
		}

		if(count($error) > 0)
		{
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$itemEdit = [	'centro_costo' 	=> $_POST['SE_iptIdCentroCostoEdit'],
									'motivo' 				=> $_POST['SE_iptMotivoEdit'],
									'tipo_moneda' 	=> $_POST['SE_iptTipoEdit'],		
									'monto' 				=> $_POST['SE_iptMontoEdit'],								 
								 	'comentario' 		=> $_POST['SE_iptComentarioEdit'],
								];

		$_SESSION['_prepareSolicitudEfectivo']['listaDetalleSolicitudEfectivo'][$_POST['SE_iptIdItemEdit']] = $itemEdit;

		$response = ['status' => 2];

		echo json_encode($response);

		exit();
	}

	public function listaDetalleSolicitudEfectivo()
	{
		$listaDetalleSolicitudEfectivo = $_SESSION['_prepareSolicitudEfectivo']['listaDetalleSolicitudEfectivo'];

		$listaDatosDetalle = array();

		$contadorRegistros = 0;
			
		$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

		foreach($listaDetalleSolicitudEfectivo as $key => $item)
		{				
			$tool = '<a id="tool'.$contadorRegistros.'" class="mdl-button mdl-js-button mdl-button--icon">
           			 <i class="material-icons">more_vert</i>
         				 </a>
         				 <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$contadorRegistros.'">';
       
       $tool.= '<li class="mdl-menu__item"><a class="SE_lnkEditarItem" data-iditem="'.$key.'" href="#"><i class="material-icons">mode_edit</i> <span>Editar item</span></a></li>';
       $tool.= '<li class="mdl-menu__item"><a class="SE_lnkQuitarItem" data-iditem="'.$key.'" href="/solicitudes/wsg/procesos-orden-solicitud-efectivo/quitar-item-solicitud-efectivo"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>
  	     				</ul>';

       $rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' =>$item['tipo_moneda']]);

       if($rsTipoMoneda !== FALSE)
       {
       	$listaDetalleSolicitudEfectivo[$key]['tipo_moneda'] = $rsTipoMoneda['tim_descripcion'];
       }

			$listaDetalleSolicitudEfectivo[$key]['id'] = $contadorRegistros;
			$listaDetalleSolicitudEfectivo[$key]['tool'] = $tool;

			$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($item['centro_costo']);

			if($rsEmpresaCentroCosto !== FALSE)
			{
				$listaDetalleSolicitudEfectivo[$key]['centro_costo'] = $rsEmpresaCentroCosto['codigo'] . ' - ' . $rsEmpresaCentroCosto['descripcion'];
				$listaDetalleSolicitudEfectivo[$key]['cc_codigo'] = $rsEmpresaCentroCosto['codigo'];
				$listaDetalleSolicitudEfectivo[$key]['cc_descripcion'] = $rsEmpresaCentroCosto['descripcion'];
			}

			$contadorRegistros++;
		}

		$response = array('data' => $listaDetalleSolicitudEfectivo);

		echo $_GET['callback'] . '(' . json_encode($response) . ')';
	}

	public function quitarItemSolicitudEfectivo()
	{
		$idItem = $_POST['idItem'];

		$listaDetalleSolicitudEfectivo = $_SESSION['_prepareSolicitudEfectivo']['listaDetalleSolicitudEfectivo'];

		$listaDetalleSolicitudEfectivoNew = [];

		foreach ($listaDetalleSolicitudEfectivo as $key => $value)
		{
			if($key != $idItem)
			{
				$listaDetalleSolicitudEfectivoNew[] = $value;
			}
		}

		$_SESSION['_prepareSolicitudEfectivo']['listaDetalleSolicitudEfectivo'] = $listaDetalleSolicitudEfectivoNew;
	}	
}