	<?php

	class Documentos_Fe_Svc_ProcesosListadoCargoDocumentoDetalle
	{
		public function listadoCargosDetalle()
		{
			$callback = $_GET['callback'];

			if($_POST['params'] != '')
	    {
	      $_SESSION['mod_documento']['listado_cargos_detalle']['filters'] = $_POST['params'];
	      $params = json_decode($_POST['params']);
	    }

	    $tblDcnDocumentoCargoDetalle = new Documentos_Ds_DcnDocumentoCargo();

	    $rsDcnDocumentosCargoDetalle = $tblDcnDocumentoCargoDetalle->getCargosDetalle($params);

	    $listadoCargos = [];

	    if(count($rsDcnDocumentosCargoDetalle['rs']) > 0)
	    {
	    	foreach ($rsDcnDocumentosCargoDetalle['rs'] as $item)
	    	{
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

	        $listadoCargos[] = ['id_cargo' => $item['dcc_id'],
															'tool' => $tool,
															'codigo' => $item['dcc_codigo'],
															'f_registro' => $item['dcc_fecha_registro'],
		                          'h_registro' => $item['dcc_hora_registro'],
															'estado' => $estado,
															'tpl_estado' => $tplEstado,
															'id_estado' => $item['dcc_estado'],
															'persona' => ucwords(mb_strtolower($item['persona']))
															];
	    	}
	    }

	    $response = ['data' => $listadoCargos, 'count' => $rsDcnDocumentosCargo['total']];

			echo $callback . '(' . json_encode($response) . ')';
		}
		
	}