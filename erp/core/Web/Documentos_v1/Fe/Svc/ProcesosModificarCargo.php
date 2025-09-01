<?php
	
class Documentos_Fe_Svc_ProcesosModificarCargo
{
	public function listaDocumentosCargo()
	{
		$idCargo = bmgPrm(4);

		$callback = $_GET['callback'];

		if($_POST['params'] != '')
		{
			$_SESSION['mod_documentos']['listado_detalle_cargo']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblDcnDocumentoCargoDetalle = new Documentos_Ds_DcnDocumentoCargoDetalle;
		$rsDcnDocumentosCargoDetalle = $tblDcnDocumentoCargoDetalle->listaDocumentos($idCargo, $params);

		$listadoDcnDocumentosCargoDetalle = [];

		if(count($rsDcnDocumentosCargoDetalle['rs']) > 0)
		{
			foreach ($rsDcnDocumentosCargoDetalle['rs'] as $item)
			{
				switch ($item['dcu_estado'])
				{
					case DCN_DOCUMENTO_ESTADO_ID_REGISTRADO:
					$estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
					$tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">'.DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO.'</p></div> ';
					break;

					default:
					$estado = DCN_DOCUMENTO_ESTADO_FORMAT_REGISTRADO;
					break;
				}

				$tool = '<a id="tool'.$item['dcd_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$item['dcd_id'].'">';

				$tool.= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="CD_lnkVistaDocumento" data-iddocumento="'.$item['dcd_dcu_id'].'" href="#"><i class="material-icons">assignment</i> <span>Vista rápida</span></a></li>';        
				$tool.= '<li class="mdl-menu__item"><a class="CD_lnkQuitarDocumento" data-iditem="'.$item['dcd_id'].'" data-idcargo="'.$item['dcd_dcc_id'].'" data-iddocumento="'.$item['dcd_dcu_id'].'" href="#"><i class="material-icons">remove_circle</i> <span>Quitar</span></a></li>';

				$tool.= '</ul>';

				$listaDocumento[] =	[	'id_documento'	=> $item['dcu_id'],
										'tool'			=> $tool,
										'tipo_documento'=> $item['tdo_nombre'],
										'serie' 		=> $item['dcu_serie'],
										'codigo'		=> $item['dcu_numero'],
										'empresa'		=> ucwords(mb_strtolower($item['emp_nombre'])),
										'area'			=> ucwords(mb_strtolower($item['ema_area'])),
										'localidad' 	=> ucwords(mb_strtolower($item['loc_nombre'])),
										'f_registro'	=> $item['dcu_fecha_registro'],
										'h_registro'	=> $item['dcu_hora_registro'],
										'estado'		=> $estado,
										'tpl_estado'	=> $tplEstado,
										'id_estado' 	=> $item['dcu_estado'],
										'ruc_dni'		=> $item['dcu_rte_numero'],
										'persona'		=> ucwords(mb_strtolower($item['dcu_rte_nombre'])),
										'importe'		=> $item['tim_simbolo'].' '.$item['dcu_importe'],
									];
			}
		}

		$response = ['data' => $listaDocumento, 'count' => $rsDcnDocumentosCargoDetalle['total']];
		echo $callback . '(' . json_encode($response) . ')';
	}

	public function eliminarItemCargo()
	{
		header('Content-Type: application/json');

		$idCargo = $_POST['idCargo'];
		$idItem = $_POST['idItem'];
		$idDocumento = $_POST['idDocumento'];

		if($idCargo != '' && $idItem != '' && $idDocumento != '')
		{
			$tblDcnDocumentoCargoDetalle = new Documentos_Ds_DcnDocumentoCargoDetalle;

			$nroItemsCargo = $tblDcnDocumentoCargoDetalle->getNroItemsCargo($idCargo);
			
			if($nroItemsCargo > 1)
			{
				$tblDcnDocumentoCargoDetalle->eliminarItemCargo($idCargo, $idItem, $idDocumento);
				
				//registrar suceso
				global $scs;
				$scs->registrarSuceso(PROC_DOCUMENTO_CARGO_ITEM, $idItem, HITO_DOCUMENTO_CARGO_ITEM_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);


				echo json_encode(['status' => 2]);
			}
			else
			{
				echo json_encode(['status' => 1, 'error' => 'No se puede eliminar el item, se recomienda eliminar y/o anular el cargo']);
			}
		}
	}

	public function listadoDocumentosRegistrados()
	{
		$idDocumentoCargo = $_POST['idDocumentoCargo'];

		echo Documentos_Fe_Wgt_ListadoDocumentosParaCargo::render('modificar', $idDocumentoCargo);
	}

	public function agregarDocumentoCargo()
	{
		header('Content-Type: application/json');

		if($_POST['CD_iptIdsDocumentos'] == '')
		{
			$error['CD_iptIdsDocumentos'] = 'Seleccione al menos un opcion de la lista';
		}

		if($_POST['CD_iptIdDocumentoCargo'] == '')
		{
			$error['CD_iptIdDocumentoCargo'] = 'No esta definido el id del cargo';
		}

		if(count($error) > 0)
		{
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$tblDcnDocumentoCargoDetalle = new Documentos_Ds_DcnDocumentoCargoDetalle;

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

		$listaIds = explode(',', $_POST['CD_iptIdsDocumentos']);

		$rsDcnDocumentosCargoDetalle = $tblDcnDocumentoCargoDetalle->getAll(['dcd_dcc_id' => $_POST['CD_iptIdDocumentoCargo']]);

		global $scs;

		foreach($listaIds as $id)
		{
			$idExiste = false;

			foreach ($rsDcnDocumentosCargoDetalle as $item)
			{
				if($item['dcd_dcu_id'] == $id)
				{
					$idExiste = true;

					if($item['dcd_eliminado'] == 1)
					{
						$tblDcnDocumentoCargoDetalle->update(['dcd_eliminado' => 0], ['conditions' => 'dcd_id = ?', 'bind' => [$item['dcd_id']]]);

						$tblDcnDocumento->cambiarSituacion($item['dcd_dcu_id'], DCN_DOCUMENTO_SITUACION_DERIVADO);

						//registro de suceso
						$scs->registrarSuceso(PROC_DOCUMENTO_CARGO_ITEM, $item['dcd_id'], HITO_DOCUMENTO_CARGO_ITEM_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
					}
				}
			}

			if(!$idExiste)
			{
				$fechaRegistro = new DateTime();

				$datosDetalleCargo = ['dcd_dcu_id' => $id,
															'dcd_dcc_id' => $_POST['CD_iptIdDocumentoCargo'],
															//'dcd_observacion' => 
															'dcd_estado' => DCN_DOCUMENTO_CARGO_ITEM_ESTADO_ID_REGISTRADO,
															'dcd_fecha_registro' => $fechaRegistro->format('Y-m-d'),
															'dcd_hora_registro' => $fechaRegistro->format('H:i:s'),
															'dcd_fecha_recepcion' => $fechaRegistro->format('Y-m-d'),
															'dcd_fecha_recepcion' => $fechaRegistro->format('H:i:s'),
															'dcd_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id'],
															'dcd_prs_id_creador' => $_SESSION[FE_USER_SESSION]['usu_prs_id']
														 ];

				$idDetalleCargo = $tblDcnDocumentoCargoDetalle->insert($datosDetalleCargo);

				if($idDetalleCargo !== FALSE)
				{
					//cambiar de situación del documento
					$tblDcnDocumento->cambiarSituacion($id, DCN_DOCUMENTO_SITUACION_DERIVADO);

					//registro de suceso
					$scs->registrarSuceso(PROC_DOCUMENTO_CARGO_ITEM, $idDetalleCargo, HITO_DOCUMENTO_CARGO_ITEM_RETISTRADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDetalleCargo);
				}
			}
		}

		echo json_encode(['status' => 2]);
		exit();
	}

	public function actualizarCargoDocumento()
	{		
		if($_POST['CD_iptIdCargo'] == '')
		{
			$error['CD_iptIdCargo'] = 'No esta definido el Cargo';
		}

		if($_POST['CD_iptIdColaborador'] == '')
		{
			$error['CD_iptIdColaborador'] = 'Seleccione un colaborador';
		}

		/*if($_POST['CD_iptComentarioCargo'] != '')
		{
			$error['CD_iptComentarioCargo'] = 'Ingrese un comentario';
		}*/

		if(count($error) > 0)
		{
			echo json_encode(['status' => 1, 'error' => $error]);
			exit();
		}

		$tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo();

		$tblPersona = new Personas_Ds_Persona();

		$rsPersonaDestinatario = $tblPersona->getPersonaUsuario($_POST['CD_iptIdColaborador']);

		$datosCargo = ['dcc_usu_id_para' => $rsPersonaDestinatario['usu_id'],
									 'dcc_prs_id_para' => $rsPersonaDestinatario['prs_id'],
									 'dcc_observacion' => $_POST['CD_iptComentarioCargo'],
									];

		$tblDcnDocumentoCargo->update($datosCargo, ['conditions' => 'dcc_id = ?', 'bind' => [$_POST['CD_iptIdCargo']]]);

		//registrar suceso
		global $scs;
		$scs->registrarSuceso(PROC_DOCUMENTO_CARGO, $_POST['CD_iptIdCargo'], HITO_DOCUMENTO_CARGO_EDITADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosCargo);

		echo json_encode(['status' => 2]);
		exit();
	}

	public function vistaDocumento()
	{		
		echo Documentos_Fe_Wgt_VistaDocumento::render($_POST['idDocumento']);
	}
}