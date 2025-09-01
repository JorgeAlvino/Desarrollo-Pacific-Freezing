<?php
	/* Class que agrupa procesos de orden de servicio llamada es /pedidos/wsg/procesos-modificar-orden-servicio/funcion */

	class Pedidos_Fe_Svc_ProcesosModificarOrdenServicio
	{
		public function listaDetalleServicio()
		{
			$callback = $_GET['callback'];

			$idServicio = $_POST['idServicio'];

			$tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();

			$listaDatosDetalle = [];

			$contadorRegistros = 0;

			$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

			$tblServicioTipo = new Pedidos_Ds_ServicioTipo();

			$rsDetalleServicio = $tblServicioDetalle->getAll(['sed_ser_id' => $idServicio, 'sed_eliminado' => 0]);

			foreach($rsDetalleServicio as $item)
			{
				$tool = '<a id="tool'.$item['sed_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
            			 <i class="material-icons">more_vert</i>
          				 </a>
          				 <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$item['sed_id'].'">';
        
        $tool.= '<li class="mdl-menu__item"><a class="MS_lnkEditarItem" data-iditem="'.$item['sed_id'].'" href="#"><i class="material-icons">mode_edit</i> <span>Editar item</span></a></li>';
        $tool.= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="MS_lnkAdicionalesItem" data-iditem="'.$item['sed_id'].'" href="#"><i class="material-icons">create_new_folder</i> <span>Datos adicionales</span></a></li>';
          
        $tool.= '<li class="mdl-menu__item"><a class="MS_lnkQuitarItem" data-iditem="'.$item['sed_id'].'" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>
          				 </ul>';

        $rsServicioTipo = $tblServicioTipo->getRow(['set_id' =>$item['sed_set_id']]);

        if($rsServicioTipo !== FALSE)
        {
        	$servicioTipo = $rsServicioTipo['set_nombre'];
        }
        else
        {
        	$servicioTipo = '';
        }

				$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($item['sed_ecc_id']);

				if($rsEmpresaCentroCosto !== FALSE)
				{
					$cc_codigo = $rsEmpresaCentroCosto['codigo'];
					$cc_descripcion = $rsEmpresaCentroCosto['descripcion'];
				}
				else
				{
					$cc_codigo = '';
					$cc_descripcion = '';	
				}

        $listaDatosDetalle[] = ['id' => $item['sed_id'],
        												'tool' => $tool,
        												'servicio_tipo' => $servicioTipo,
        												'nombre_servicio' => $item['sed_itm_nombre'],
        												'cc_codigo' => $cc_codigo,
        												'cc_descripcion' => $cc_descripcion];

				$contadorRegistros++;
			}

			$response = array('data' => $listaDatosDetalle, 'count' => $contadorRegistros);

			echo $_GET['callback'] . '(' . json_encode($response) . ')';
		}

		public function agregarItemServicio()
		{
			//header('Content-Type: application/json');

			if($_POST['MS_iptIdCentroCosto'] == '')
			{
				$error['MS_iptIdCentroCosto'] = 'Seleccione el centro de costos';
			}

			if($_POST['MS_iptNombreServicio'] == '')
			{
				$error['MS_iptNombreServicio'] = 'Ingrese el servicio';
			}

			if($_POST['MS_iptComentario'] == '')
			{
				$error['MS_iptComentario'] = 'Ingrese el comentario';
			}

			if($_POST['MS_iptIdServicio'] == '')
			{
				$error['MS_iptIdServicio'] = 'Orden de servicio no definido';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$tblServicio = new Pedidos_Ds_Servicio();

			$rsServicio = $tblServicio->getRow(['ser_id' => $_POST['MS_iptIdServicio']]);

			if($rsServicio === FALSE)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();

			$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

			$fechaRegistro = new DateTime();

			$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($_POST['MS_iptIdCentroCosto']);

			$datosServicioDetalle = ['sed_ser_id' => $_POST['MS_iptIdServicio'],
															 'sed_emp_id_origen' => $rsServicio['ser_emp_id_origen'],
															 'sed_ema_id_origen' => $rsServicio['ser_ema_id_origen'],
															 'sed_emp_id_destino' => $rsServicio['ser_emp_id_destino'],
															 'sed_emo_id_destino' => $rsServicio['ser_emo_id_destino'],
															 'sed_itm_nombre' => $_POST['MS_iptNombreServicio'],
															 'sed_itm_precio_estimado' => $_POST['MS_iptCostoEstimado'],
															 'sed_ecc_id' => $rsEmpresaCentroCosto['id'],
															 'sed_ecc_codigo' => $rsEmpresaCentroCosto['codigo'],
															 'sed_fecha_registro' => $fechaRegistro->format('Y-m-d'),
															 'sed_hora_registro' => $fechaRegistro->format('H:i:s'),
															 'sed_comentario' => $_POST['MS_iptComentario'],
															 'sed_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']
															];
				
			$idServicioDetalle = $tblServicioDetalle->insert($datosServicioDetalle);

			if($idServicioDetalle !== FALSE)
			{
				//registro sucesos
				global $scs;

				/*registrar suceso*/
				$scs->registrarSuceso(PROC_SERVICIO_ITEM, $idServicioDetalle, HITO_SERVICIO_ITEM_AGREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosServicioDetalle);
			}

			$response = ['status' => 2];

			echo json_encode($response);

			exit();
		}

		public function editarItemServicio()
		{
			Pedidos_Fe_Wgt_ModificarItemServicio::render();
		}

		public function actualizarItemServicio()
		{
			header('Content-Type: application/json');

			if($_POST['MS_iptIdCentroCostoEdit'] == '')
			{
				$error['MS_iptIdCentroCostoEdit'] = 'Seleccione el centro de costos';
			}

			if($_POST['MS_iptNombreServicioEdit'] == '')
			{
				$error['MS_iptNombreServicioEdit'] = 'Ingrese el servicio';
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

			$tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();

			$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

			$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($_POST['MS_iptIdCentroCostoEdit']);

			$datosServicioDetalle = ['sed_itm_nombre' => $_POST['MS_iptNombreServicioEdit'],
															 'sed_itm_precio_estimado' => $_POST['MS_iptCostoEstimadoEdit'],
															 'sed_ecc_id' => $rsEmpresaCentroCosto['id'],
															 'sed_ecc_codigo' => $rsEmpresaCentroCosto['codigo'],
															 'sed_comentario' => $_POST['MS_iptComentarioEdit']
															];
				
			$tblServicioDetalle->update($datosServicioDetalle, ['conditions' => 'sed_id = ?', 'bind' => [$_POST['MS_iptIdItemEdit']]]);

			//registro sucesos
			global $scs;
				
			/*registrar suceso*/
			$scs->registrarSuceso(PROC_SERVICIO_ITEM, $_POST['MS_iptIdItemEdit'], HITO_SERVICIO_ITEM_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosServicioDetalle);

			$response = ['status' => 2];

			echo json_encode($response);

			exit();
		}

		public function adicionalesServicioItem()
		{
			Pedidos_Fe_Wgt_ServicioItemDatosAdicionalesEditar::render();
		}

		public function cargarImagen()
		{
			$idItem = bmgPrm(4);

			$procesarCarga = TRUE;

			$tblServicioDetalleAdicional = new Pedidos_Ds_ServicioDetalleAdicional();

			$rsServicioDetalleAdicional = $tblServicioDetalleAdicional->getAll();

			if(count($rsServicioDetalleAdicional) >= PEDIDO_ITEM_NUEVO_NRO_IMAGENES)
			{
				$procesarCarga = FALSE;				
			}

			if(!$procesarCarga)
			{
				echo 'supero el limite';
				exit();
			}

			if($idItem != '')
			{
				$imagen = new Upload($_FILES['MS_iptImagen']);

				if($imagen->uploaded)
				{
					$datosDetalleAdicional = array('sda_sed_id' => $idItem,
																				 'sda_tipo' => 1,
																   		   'sda_nombre_antiguo' => $imagen->file_src_name_body,
					 														   'sda_extension' => 'png');

					$idServicioDetalleAdicional = $tblServicioDetalleAdicional->insert($datosDetalleAdicional);

					if($idServicioDetalleAdicional !== FALSE)
			   	{
			   		$imagen->file_new_name_body = 'sda-'.$idServicioDetalleAdicional;
				  	$imagen->image_resize = true;
				   	$imagen->image_convert = 'png';
				   	
				   	if($imagen->image_src_x > PEDIDO_ITEM_NUEVO_IMAGEN_X_MAX)
				   	{
				   		$imagen->image_x = PEDIDO_ITEM_NUEVO_IMAGEN_X_MAX;
				   	}
				   	else
				   	{
				   		$imagen->image_x = $imagen->image_src_x;
				   	}
				   	
				   	$imagen->image_ratio_y = true;
				   	$imagen->process(DATA_DIR . DS . 'img' . DS . 'sda');

				   	if ($imagen->processed)
				   	{
				   		$imagen->Clean();
				   	}
			   	}
				}
			}			
		}

		public function eliminarImagen()
		{
			$idItemAdicional = $_POST['idItemAdicional'];
			var_dump($idItemAdicional);
			if($idItemAdicional != '')
			{
				$tblServicioDetalleAdicional = new Pedidos_Ds_ServicioDetalleAdicional();

				$tblServicioDetalleAdicional->delete('sda_id = ' . $idItemAdicional);

				@unlink(DATA_DIR.DS.'img'.DS.'sda'.DS.'sda-'.$idItemAdicional.'.png');
			}
		}

		public function recargarServicioItemListaImagenes()
		{
			Pedidos_Fe_Wgt_ListaServicioItemDatosAdicionalesEditar::render();
		}

		public function eliminarItemServicio()
		{
			if($_POST['idItem'] != '')
			{
				$tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();

				$tblServicioDetalle->update(['sed_eliminado' => 1], ['conditions' => 'sed_id = ?', 'bind' => [$_POST['idItem']]]);

				//registro sucesos
				global $scs;
					
				/*registrar suceso*/
				$scs->registrarSuceso(PROC_SERVICIO_ITEM, $_POST['idItem'], HITO_SERVICIO_ITEM_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

			}
		}

		public function actualizarServicio()
		{
			header('Content-Type: application/json');

			if($_POST['MS_iptIdServicio'] == '')
			{
				$error['MS_iptIdServicio'] = 'Servicio no definido';
			}
			if($_POST['MS_iptPeriodoSemana'] == 0)
			{
				$error['MS_iptPeriodoSemana'] = 'Seleccione una semana';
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

			$tblServicio = new Pedidos_Ds_Servicio();

			$dataServicio = ['ser_pds_id' => $_POST['MS_iptPeriodoSemana'],
											 'ser_comentario' => $_POST['MS_iptComentarioServicio'],
											 'ser_loc_id' => $_POST['MS_iptLocalidad']];

			$tblServicio->update($dataServicio, ['conditions' => 'ser_id = ?', 'bind' => [$_POST['MS_iptIdServicio']]]);

			//registro sucesos
			global $scs;
					
			/*registrar suceso*/
			$scs->registrarSuceso(PROC_SERVICIO, $_POST['MS_iptIdServicio'], HITO_SERVICIO_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}
	}