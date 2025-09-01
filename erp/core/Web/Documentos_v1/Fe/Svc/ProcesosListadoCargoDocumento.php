	<?php

	class Documentos_Fe_Svc_ProcesosListadoCargoDocumento
	{
		public function listadoCargos()
		{
			$callback = $_GET['callback'];

			if($_POST['params'] != '')
	    {
	      $_SESSION['mod_documento']['listado_cargos']['filters'] = $_POST['params'];
	      $params = json_decode($_POST['params']);
	    }

	    $tblPersona = new Personas_Ds_Persona();
	    $tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo();

	    $rsDcnDocumentosCargo = $tblDcnDocumentoCargo->getCargosPropietarioDestinatario($params);	    

	    $listadoCargos = [];

	    if(count($rsDcnDocumentosCargo['rs']) > 0)
	    {
	    	foreach ($rsDcnDocumentosCargo['rs'] as $item)
	    	{
	    		$rsPersonaEmisora = $tblPersona->getPersonaUsuario($item['dcc_prs_id_de']);
	    		
	    		switch ($item['dcc_estado'])
	    		{
	    			case DCN_DOCUMENTO_CARGO_ESTADO_ID_REGISTRADO:

	    				$estado = DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_REGISTRADO;
	    				$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilverl-_ext"></i> ' . DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_REGISTRADO;
	    				break;

	    			case DCN_DOCUMENTO_CARGO_ESTADO_ID_ENVIADO:

	    				$estado = DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_ENVIADO;
	    				$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-blue-_ext"></i> ' . DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_ENVIADO;
	    				break;

	    			case DCN_DOCUMENTO_CARGO_ESTADO_ID_RECEPCIONADO:

	    				$estado = DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_RECEPCIONADO;
	    				$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-green-_ext"></i> ' . DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_RECEPCIONADO;
	    				break;

	    			case DCN_DOCUMENTO_CARGO_ESTADO_ID_RECEPCIONADO_PARCIAL:

	    				$estado = DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_RECEPCIONADO_PARCIAL;
	    				$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greenl-_ext"></i> ' . DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_RECEPCIONADO_PARCIAL;
	    				break;

	    			case DCN_DOCUMENTO_CARGO_ESTADO_ID_RECHAZADO:

	    				$estado = DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_RECHAZADO;
	    				$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-oreange-_ext"></i>' . DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_RECHAZADO;
	    				break;

	    			case DCN_DOCUMENTO_CARGO_ESTADO_ID_CANCELADO:
	    			
	    				$estado = DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_CANCELADO;
	    				$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-red-_ext"></i> ' . DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_CANCELADO;
	    				break;
	    			
	    			default:
	    				$estado = DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_REGISTRADO;
	    				$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilverl-_ext"></i> ' . DCN_DOCUMENTO_CARGO_ESTADO_FORMAT_REGISTRADO;
	    				break;
	    		}

	    		if($item['dcc_prs_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_prs_id']) // Cuando es el creador del cargo
	    		{
		    		$tool = '<a id="tool'.$item['dcc_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
		            				<i class="material-icons">more_vert</i>
		          				</a>
		          				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$item['dcc_id'].'">';
		        
		        $tool.= '<li class="mdl-menu__item"><a class="" data-idcargo="'.$item['dcc_id'].'" href="#documentos/ver-documento-cargo/'.$item['dcc_id'].'"><i class="material-icons">assignment</i> <span>Ver cargo</span></a></li>';
		        
		        if($item['dcc_estado'] == DCN_DOCUMENTO_CARGO_ESTADO_ID_REGISTRADO || $item['dcc_estado'] == DCN_DOCUMENTO_CARGO_ESTADO_ID_RECHAZADO)
		        {		        	
		        	$tool.= '<li class="mdl-menu__item"><a class="" data-idcargo="'.$item['dcc_id'].'" href="#documentos/modificar-cargo-documento/'.$item['dcc_id'].'"><i class="material-icons">mode_edit</i> <span>Editar cargo</span></a></li>';
		        	$tool.= '<li class="mdl-menu__item"><a class="LC_lnkEnviarCargo" data-idcargo="'.$item['dcc_id'].'" href="#"><i class="material-icons">send</i> <span>Enviar cargo</span></a></li>';
		        	$tool.= '<li class="mdl-menu__item"><a class="LC_lnkCancelarCargo" data-idcargo="'.$item['dcc_id'].'" href="#"><i class="material-icons">cancel</i> <span>Cancelar</span></a></li>';
		        	$tool.= '<li class="mdl-menu__item"><a class="LC_lnkEliminarCargo" data-idcargo="'.$item['dcc_id'].'" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
		        }
		        elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CARGO_ESTADO_ID_ENVIADO || $item['dcc_estado'] == DCN_DOCUMENTO_CARGO_ESTADO_ID_RECEPCIONADO || $item['dcc_estado'] == DCN_DOCUMENTO_CARGO_ESTADO_ID_CANCELADO) 
		        {
		        	$tool.= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar cargo</span></p></li>';
		        	$tool.= '<li class="mdl-menu__item" disabled><p><i class="material-icons">send</i> <span>Enviar cargo</span></p></li>';
		        	$tool.= '<li disabled class="mdl-menu__item"><p><i class="material-icons">cancel</i> <span>Cancelar</span></p></li>';
		        	$tool.= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
		        }
		        elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CARGO_ESTADO_ID_RECEPCIONADO_PARCIAL) 
		        {
		        	$tool.= '<li class="mdl-menu__item"><a class="" data-idcargo="'.$item['dcc_id'].'" href="#documentos/modificar-cargo-documento/'.$item['dcc_id'].'"><i class="material-icons">mode_edit</i> <span>Editar cargo</span></a></li>';
		        	$tool.= '<li class="mdl-menu__item" disabled><p><i class="material-icons">send</i> <span>Enviar cargo</span></p></li>';
		        	$tool.= '<li disabled class="mdl-menu__item"><p><i class="material-icons">cancel</i> <span>Cancelar</span></p></li>';
		        	$tool.= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
		        }
	    		}
	    		elseif($item['dcc_prs_id_para'] == $_SESSION[FE_USER_SESSION]['usu_prs_id']) // Cuando es el destinatario del cargo
	    		{
	    			$tool = '<a id="tool'.$item['dcc_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
		            				<i class="material-icons">more_vert</i>
		          				</a>
		          				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$item['dcc_id'].'">';

		        $tool.= '<li class="mdl-menu__item"><a class="" data-idcargo="'.$item['dcc_id'].'" href="#documentos/ver-documento-cargo/'.$item['dcc_id'].'"><i class="material-icons">assignment</i> <span>Ver cargo</span></a></li>';
		        
		        if($item['dcc_estado'] == DCN_DOCUMENTO_CARGO_ESTADO_ID_ENVIADO)
		        {
		        	$tool.= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">mode_edit</i> <span>Editar cargo</span></p></li>';
		        	$tool.= '<li class="mdl-menu__item"><a class="LC_lnkRecepcionarCargo" data-idcargo="'.$item['dcc_id'].'" href="#"><i class="material-icons">move_to_inbox</i> <span>Recepcionar</span></a></li>';
		        	$tool.= '<li class="mdl-menu__item"><a class="LC_lnkRechazarCargo" data-idcargo="'.$item['dcc_id'].'" href="#"><i class="material-icons">remove_circle</i> <span>Rechazar</span></a></li>';
		        }
		        elseif ($item['dcc_estado'] == DCN_DOCUMENTO_CARGO_ESTADO_ID_RECEPCIONADO || $item['dcc_estado'] == DCN_DOCUMENTO_CARGO_ESTADO_ID_RECHAZADO || $item['dcc_estado'] == DCN_DOCUMENTO_CARGO_ESTADO_ID_RECEPCIONADO_PARCIAL) 
		        {
		        	$tool.= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar cargo</span></p></li>';
		        	$tool.= '<li class="mdl-menu__item" disabled><p><i class="material-icons">send</i> <span>Enviar cargo</span></p></li>';
		        	$tool.= '<li disabled class="mdl-menu__item"><p><i class="material-icons">cancel</i> <span>Cancelar</span></p></li>';
		        	$tool.= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
		        }
	    		}

	        $tool.= '</ul>';

	        $listadoCargos[] = ['id_cargo' 		=> $item['dcc_id'],
															'tool' 				=> $tool,
															'codigo' 			=> $item['dcc_codigo'],
															'f_registro' 	=> $item['dcc_fecha_registro'],
		                          'h_registro' 	=> $item['dcc_hora_registro'],
															'estado' 			=> $estado,
															'tpl_estado' 	=> $tplEstado,
															'id_estado' 	=> $item['dcc_estado'],
															'persona' 		=> ucwords(mb_strtolower($item['persona'])),
															'persona_de'	=> ucwords(mb_strtolower($rsPersonaEmisora['prs_nombres'] . ' ' . $rsPersonaEmisora['prs_apellido_paterno'] . ' ' . $rsPersonaEmisora['prs_apellido_materno']))
															];
	    	}
	    }

	    $response = ['data' => $listadoCargos, 'count' => $rsDcnDocumentosCargo['total']];

			echo $callback . '(' . json_encode($response) . ')';
		}

		public function listadoDocumentosDelCargo()
		{
			echo Documentos_Fe_Wgt_ListadoDocumentosDelCargo::render();
		}

		public function enviarCargoDocumento()
		{
			$idCargoDocumento = $_POST['idCargo'];

			if($idCargoDocumento != '')
			{
				$tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo();
				$tblDcnDocumentoCargoDetalle = new Documentos_Ds_DcnDocumentoCargoDetalle();

				//cambiar estado
				$tblDcnDocumentoCargo->cambiarEstado($idCargoDocumento, DCN_DOCUMENTO_CARGO_ESTADO_ID_ENVIADO);

				//cambiar estado items
				$tblDcnDocumentoCargoDetalle->cambiarEstado($idCargoDocumento, DCN_DOCUMENTO_CARGO_ITEM_ESTADO_ID_ENVIADO);

				//notificar al destinatario

			}
		}

		public function recepcionarCargoDocumento()
		{
			$idCargoDocumento = $_POST['idCargo'];

			if($idCargoDocumento != '')
			{
				$tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo();
				$tblDcnDocumentoCargoDetalle = new Documentos_Ds_DcnDocumentoCargoDetalle();
				$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

				$rsDcnDocumentoCargo = $tblDcnDocumentoCargo->getRow(['dcc_id' => $idCargoDocumento]);

				if($rsDcnDocumentoCargo !== FALSE)
				{
					//cambiar estado
					$tblDcnDocumentoCargo->cambiarEstado($idCargoDocumento, DCN_DOCUMENTO_CARGO_ESTADO_ID_RECEPCIONADO);

					//cambiar estado items
					$tblDcnDocumentoCargoDetalle->cambiarEstado($idCargoDocumento, DCN_DOCUMENTO_CARGO_ITEM_ESTADO_ID_RECEPCIONADO);

					//cambiar propietario a los documentos
					$rsDcnDocumentosCargoDetalle = $tblDcnDocumentoCargoDetalle->getAll(['dcd_dcc_id' => $idCargoDocumento, 'dcd_eliminado' => 0]);

					if(count($rsDcnDocumentosCargoDetalle)  > 0)
					{

						foreach ($rsDcnDocumentosCargoDetalle as $item)
						{
							if($tblDcnDocumento->verificarEstado($item['dcd_dcu_id'], DCN_DOCUMENTO_ESTADO_ID_REGISTRADO))
							{
								$tblDcnDocumento->cambiarPropietario($item['dcd_dcu_id'], $rsDcnDocumentoCargo['dcc_prs_id_para'], $rsDcnDocumentoCargo['dcc_usu_id_para']);
							}
							elseif($tblDcnDocumento->verificarEstado($item['dcd_dcu_id'], DCN_DOCUMENTO_ESTADO_ID_VERIFICADO))
							{
								$tblDcnDocumento->cambiarPosesionario($item['dcd_dcu_id'], $rsDcnDocumentoCargo['dcc_prs_id_para'], $rsDcnDocumentoCargo['dcc_usu_id_para']);	
							}
						}
					}

					//notificar al destinatario
				}
			}
		}

		public function rechazarCargoDocumento()
		{
			$idCargoDocumento = $_POST['idCargo'];

			if($idCargoDocumento != '')
			{
				$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
				$tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo();
				$tblDcnDocumentoCargoDetalle = new Documentos_Ds_DcnDocumentoCargoDetalle();

				$rsDcnDocumentoCargo = $tblDcnDocumentoCargo->getRow(['dcc_id' => $idCargoDocumento, 'dcc_eliminado' => 0]);

				if($rsDcnDocumentoCargo !== FALSE)
				{
					//cambiar estado
					$tblDcnDocumentoCargo->cambiarEstado($idCargoDocumento, DCN_DOCUMENTO_CARGO_ITEM_ESTADO_ID_RECHAZADO);

					//cambiar estado items
					$tblDcnDocumentoCargoDetalle->cambiarEstado($idCargoDocumento, DCN_DOCUMENTO_CARGO_ITEM_ESTADO_FORMAT_RECHAZADO);

					//revertir la situacion del documento
					$rsDcnDocumentosCargoDetalle = $tblDcnDocumentoCargoDetalle->getAll(['dcd_dcc_id' => $idCargoDocumento, 'dcd_eliminado' => 0]);

					if(count($rsDcnDocumentosCargoDetalle)  > 0)
					{
						foreach ($rsDcnDocumentosCargoDetalle as $item)
						{
							$tblDcnDocumento->cambiarSituacion($item['dcd_dcu_id'], DCN_DOCUMENTO_SITUACION_TENENCIA);
						}
					}
				}
			}
		}

		public function cancelarCargoDocumento()
		{
			$idCargoDocumento = $_POST['idCargo'];

			if($idCargoDocumento != '')
			{
				$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
				$tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo();
				$tblDcnDocumentoCargoDetalle = new Documentos_Ds_DcnDocumentoCargoDetalle();

				$rsDcnDocumentoCargo = $tblDcnDocumentoCargo->getRow(['dcc_id' => $idCargoDocumento, 'dcc_eliminado' => 0]);

				if($rsDcnDocumentoCargo !== FALSE)
				{
					global $scs;

					//cambiar estado
					$tblDcnDocumentoCargo->cambiarEstado($idCargoDocumento, DCN_DOCUMENTO_CARGO_ESTADO_ID_CANCELADO);

					$scs->registrarSuceso(PROC_DOCUMENTO_CARGO, $idCargoDocumento, HITO_DOCUMENTO_CARGO_ANULADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

					//cambiar estado items
					$tblDcnDocumentoCargoDetalle->cambiarEstado($idCargoDocumento, DCN_DOCUMENTO_CARGO_ITEM_ESTADO_ID_CANCELADO);

					//revertir la situacion del documento
					$rsDcnDocumentosCargoDetalle = $tblDcnDocumentoCargoDetalle->getAll(['dcd_dcc_id' => $idCargoDocumento, 'dcd_eliminado' => 0]);

					if(count($rsDcnDocumentosCargoDetalle)  > 0)
					{
						foreach ($rsDcnDocumentosCargoDetalle as $item)
						{
							$tblDcnDocumento->cambiarSituacion($item['dcd_dcu_id'], DCN_DOCUMENTO_SITUACION_TENENCIA);

							$scs->registrarSuceso(PROC_DOCUMENTO_CARGO_ITEM, $item['dcd_id'], HITO_DOCUMENTO_CARGO_ITEM_ANULADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
						}
					}
				}
			}
		}

		public function eliminarCargoDocumento()
		{
			$idCargoDocumento = $_POST['idCargo'];

			if($idCargoDocumento != '')
			{
				$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
				$tblDcnDocumentoCargo = new Documentos_Ds_DcnDocumentoCargo();
				$tblDcnDocumentoCargoDetalle = new Documentos_Ds_DcnDocumentoCargoDetalle();

				$rsDcnDocumentoCargo = $tblDcnDocumentoCargo->getRow(['dcc_id' => $idCargoDocumento, 'dcc_eliminado' => 0]);

				if($rsDcnDocumentoCargo !== FALSE)
				{
					global $scs;

					//cambiar a eliminado
					$tblDcnDocumentoCargo->eliminarCargo($idCargoDocumento);

					$scs->registrarSuceso(PROC_DOCUMENTO_CARGO, $idCargoDocumento, HITO_DOCUMENTO_CARGO_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

					//revertir la situacion de los documentos
					$rsDcnDocumentosCargoDetalle = $tblDcnDocumentoCargoDetalle->getAll(['dcd_dcc_id' => $idCargoDocumento, 'dcd_eliminado' => 0]);

					if(count($rsDcnDocumentosCargoDetalle) > 0)
					{
						foreach ($rsDcnDocumentosCargoDetalle as $item)
						{
							//$tblDcnDocumento->cambiarSituacion($item['dcd_dcu_id'], DCN_DOCUMENTO_SITUACION_TENENCIA);
							$tblDcnDocumentoCargoDetalle->eliminarItemCargo($idCargoDocumento, $item['dcd_id'], $item['dcd_dcu_id']);

							$scs->registrarSuceso(PROC_DOCUMENTO_CARGO_ITEM, $item['dcd_id'], HITO_DOCUMENTO_CARGO_ITEM_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
						}
					}
				}

			}
		}
	}