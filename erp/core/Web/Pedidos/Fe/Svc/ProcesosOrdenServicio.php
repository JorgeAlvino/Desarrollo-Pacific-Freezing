<?php
	/* Class que agrupa procesos de orden de atencion llamada es /pedidos/wsg/procesos-orden-servicio/funcion */

	class Pedidos_Fe_Svc_ProcesosOrdenServicio
	{
		public function verificarTipoServicio()
		{
			header('Content-Type: application/json');

			$prepareServicio = $_SESSION['_prepareServicio'];

			$status = 1;

			if($prepareServicio['mensajeUrgenciaEmergencia'] != '')
			{
				$status = 2;
			}

			$response = array('status' => $status);
			echo json_encode($response);
			exit();
		}

		public function editarMotivoServicio()
		{
			Pedidos_Fe_Wgt_EditarMotivoServicio::render();
		}

		public function actualizarMotivoServicio()
		{
			header('Content-Type: application/json');

			if($_POST['OS_iptMotivoEdit'] == '')
			{
				$error['OS_iptMotivoEdit'] = 'Ingrese el comentario';
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$_SESSION['_prepareServicio']['mensajeUrgenciaEmergencia'] = $_POST['OS_iptMotivoEdit'];

			$response = array('status' => 2);
			echo json_encode($response);
			exit();			
		}

		public function agregarItemServicio()
		{
			if($_POST['OS_iptTipo'] == '0')
			{
				$error['OS_iptTipo'] = 'Seleccione el tipo de servicio';
			}
			if($_POST['OS_iptIdCentroCosto'] == '')
			{
				$error['OS_iptIdCentroCosto'] = 'Seleccione el centro de costos';
			}

			if($_POST['OS_iptNombreServicio'] == '')
			{
				$error['OS_iptNombreServicio'] = 'Ingrese el servicio';
			}

			if($_POST['OS_iptComentario'] == '')
			{
				$error['OS_iptComentario'] = 'Ingrese el comentario';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$listaDetalleServicio = $_SESSION['_prepareServicio']['listaDetalleServicio'];

			$listaDetalleServicio[] = ['tipo' => $_POST['OS_iptTipo'],
																 'centro_costo' => $_POST['OS_iptIdCentroCosto'],
																 'nombre_servicio' => $_POST['OS_iptNombreServicio'],
																 'comentario' => $_POST['OS_iptComentario'],
																 'precio_estimado' => $_POST['OS_iptCostoEstimado'] == '' ? 0 : $_POST['OS_iptCostoEstimado'] ];

			$_SESSION['_prepareServicio']['listaDetalleServicio'] = $listaDetalleServicio;

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function editarItemServicio()
		{
			Pedidos_Fe_Wgt_EditarItemServicio::render();
		}

		public function actualizarItemServicio()
		{
			header('Content-Type: application/json');

			if($_POST['OS_iptTipoEdit'] == '')
			{
				$error['OS_iptTipoEdit'] = 'Seleccione un tipo';
			}

			if($_POST['OS_iptIdCentroCostoEdit'] == '')
			{
				$error['OS_iptIdCentroCostoEdit'] = 'Seleccione el centro de costos';
			}

			if($_POST['OS_iptNombreServicioEdit'] == '')
			{
				$error['OS_iptNombreServicioEdit'] = 'Ingrese el servicio';
			}

			if($_POST['OS_iptComentarioEdit'] == '')
			{
				$error['OS_iptComentarioEdit'] = 'Ingrese el comentario';
			}

			if($_POST['OS_iptIdItemEdit'] == '')
			{
				$error['OS_iptIdItemEdit'] = 'Item no definido';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$itemEdit = ['tipo' => $_POST['OS_iptTipoEdit'],		
									 'centro_costo' => $_POST['OS_iptIdCentroCostoEdit'],
									 'nombre_servicio' => $_POST['OS_iptNombreServicioEdit'],
									 'comentario' => $_POST['OS_iptComentarioEdit'],
									 'precio_estimado' => $_POST['OS_iptCostoEstimadoEdit']];

			$_SESSION['_prepareServicio']['listaDetalleServicio'][$_POST['OS_iptIdItemEdit']] = $itemEdit;

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function listaDetalleServicio()
		{
			$listaDetalleServicio = $_SESSION['_prepareServicio']['listaDetalleServicio'];

			$listaDatosDetalle = array();

			$contadorRegistros = 0;
			
			$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

			$tblServicioTipo = new Pedidos_Ds_ServicioTipo();

			foreach($listaDetalleServicio as $key => $item)
			{				
				$tool = '<a id="tool'.$contadorRegistros.'" class="mdl-button mdl-js-button mdl-button--icon">
            			 <i class="material-icons">more_vert</i>
          				 </a>
          				 <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$contadorRegistros.'">';
        
        $tool.= '<li class="mdl-menu__item"><a class="OS_lnkEditarItem" data-iditem="'.$key.'" href="#"><i class="material-icons">mode_edit</i> <span>Editar item</span></a></li>';
        $tool.= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="OS_lnkAdicionalesItem" data-iditem="'.$key.'" href="#"><i class="material-icons">create_new_folder</i> <span>Datos adicionales</span></a></li>';
          
        $tool.= '<li class="mdl-menu__item"><a class="OS_lnkQuitarItem" data-iditem="'.$key.'" href="/pedidos/wsg/procesos-orden-servicio/quitar-item-servicio"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>
          				 </ul>';

        $rsServicioTipo = $tblServicioTipo->getRow(['set_id' =>$item['tipo']]);

        if($rsServicioTipo !== FALSE)
        {
        	$listaDetalleServicio[$key]['tipo_servicio'] = $rsServicioTipo['set_nombre'];
        }

				$listaDetalleServicio[$key]['id'] = $contadorRegistros;
				$listaDetalleServicio[$key]['tool'] = $tool;

				$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($item['centro_costo']);

				if($rsEmpresaCentroCosto !== FALSE)
				{
					$listaDetalleServicio[$key]['cc_codigo'] = $rsEmpresaCentroCosto['codigo'];
					$listaDetalleServicio[$key]['cc_descripcion'] = $rsEmpresaCentroCosto['descripcion'];
				}

				$contadorRegistros++;
			}

			$response = array('data' => $listaDetalleServicio);

			echo $_GET['callback'] . '(' . json_encode($response) . ')';
		}

		public function adicionalesServicioItem()
		{
			Pedidos_Fe_Wgt_ServicioItemDatosAdicionales::render();
		}

		public function cargarImagen()
		{
			$idItem = bmgPrm(4);

			$procesarCarga = TRUE;

			foreach($_SESSION['_prepareServicio']['listaDetalleServicio'] as $sKey => $sVal)
			{
				if($sKey == $idItem)
				{
					if(count($sVal['imagenes']) >= PEDIDO_ITEM_NUEVO_NRO_IMAGENES)
					{
						$procesarCarga = FALSE;
					}
				}
			}

			if(!$procesarCarga)
			{
				echo 'supero el limite';
				exit();
			}

			$ramdomString = strtolower(bmgRandomString('4'));

			$imagen = new Upload($_FILES['OS_iptImagen']);

			if($imagen->uploaded)
			{
				$imagen->file_new_name_body = $ramdomString;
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
		   	$imagen->process(DATA_DIR . DS . 'img' . DS . 'tmp');

		   	if ($imagen->processed)
		   	{
					foreach($_SESSION['_prepareServicio']['listaDetalleServicio'] as $sKey => $sVal)
					{
						if($sKey == $idItem)
						{
							$imagenes = array('nombre_n' => $ramdomString,
																'nombre_a' => $imagen->file_src_name_body,
																'extension' => 'png');

							$_SESSION['_prepareServicio']['listaDetalleServicio'][$sKey]['imagenes'][] = $imagenes;
						}
					}

			    $imagen->Clean();
			  }
			}
		}

		public function eliminarImagen()
		{
			if(isset($_POST['method']) && $_POST['method'] == 'p')
			{
				$idItem = strtoupper($_POST['idItem']);
				$nombreArchivo = $_POST['nombreImagen'];
			}
			else
			{
				$idItem = strtoupper(bmgPrm(4));
				$nombreArchivo = $_POST['fileNames'];
			}

			foreach($_SESSION['_prepareServicio']['listaDetalleServicio'] as $sKey => $sVal)
			{
				if($sKey == $idItem)
				{
					foreach ($sVal['imagenes'] as $mKey => $mVal)
					{
						if($mVal['nombre_n'].'.'.$mVal['extension'] == $nombreArchivo)
						{
							unset($_SESSION['_prepareServicio']['listaDetalleServicio'][$sKey]['imagenes'][$mKey]);
							@unlink(DATA_DIR . DS . 'img' . DS . 'tmp' . DS . $mVal['nombre_n'].'.'.$mVal['extension']/*.'.png'*/);
						}
					}			
				}					
			}
		}

		public function recargarServicioItemListaImagenes()
		{
			Pedidos_Fe_Wgt_ListaServicioItemDatosAdicionales::render();
		}

		public function quitarItemServicio()
		{
			$idItem = $_POST['idItem'];

			$listaDetalleServicio = $_SESSION['_prepareServicio']['listaDetalleServicio'];

			$listaDetalleServicioNew = [];

			foreach ($listaDetalleServicio as $key => $value)
			{
				if($key != $idItem)
				{
					$listaDetalleServicioNew[] = $value;
				}
			}

			$_SESSION['_prepareServicio']['listaDetalleServicio'] = $listaDetalleServicioNew;
		}

		public function guardarServicio()
		{
			header('Content-Type: application/json');

			if($_POST['OS_iptEmpresa'] == 0)
			{
				$error['OS_iptEmpresa'] = 'Seleccione una empresa';
			}
			if($_POST['OS_iptEmpresaArea'] == 0)
			{
				$error['OS_iptEmpresaArea'] = 'Seleccione un área';
			}
			if($_POST['OS_iptPeriodoSemana'] == 0)
			{
				$error['OS_iptPeriodoSemana'] = 'Seleccione una semana';
			}
			if($_POST['OS_iptLocalidad'] == 0)
			{
				$error['OS_iptLocalidad'] = 'Seleccione una localidad';
			}
			if(count($_SESSION['_prepareServicio']['listaDetalleServicio']) <= 0)
			{
				$error['listaDetalleItems'] = 'Ingrese los items del servicio';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$tblServicio = new Pedidos_Ds_Servicio();

			$correlativo = $tblServicio->getCorrelativo($_POST['OS_iptEmpresa']);

			if($correlativo === FALSE)
			{
				$response = ['status' => 1, 'error' => 'Error fatal'];
				echo json_encode($response);
				exit();
			}

			$fechaRegistro = new DateTime();

			$tblPeriodo = new Main_Ds_Periodo();

			$rsPeriodo = $tblPeriodo->getPeriodoActual();

			//$codigoServicio = $rsPeriodo['prd_periodo'] . '-' . str_pad((int)$correlativo + 1, 8, "0", STR_PAD_LEFT);
			
			$tblEmpresa = new Empresas_Ds_Empresa();
			$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']]);
			
			$tblLocalidad = new Main_Ds_Localidad();
			$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $_POST['OS_iptLocalidad']]);
			
			$countServicios = count($tblServicio->getAll(['ser_emp_id_origen' => $rsEmpresa['emp_id']]));
			
			$codigoServicio =  $rsPeriodo['prd_periodo'].'-'.$rsEmpresa['emp_abreviatura'].'-'.$rsLocalidad['loc_abreviatura'].'-'.str_pad($countServicios + 1, 8, "0", STR_PAD_LEFT);
			
			$datosServicio = ['ser_periodo' => $rsPeriodo['prd_periodo'],
												'ser_correlativo' => (int)$correlativo + 1,
												'ser_codigo' => $codigoServicio,
												'ser_pds_id' => $_POST['OS_iptPeriodoSemana'],
												'ser_emp_id_origen' => $_POST['OS_iptEmpresa'],
												'ser_ema_id_origen' => $_POST['OS_iptEmpresaArea'],
												'ser_loc_id' => $_POST['OS_iptLocalidad'],
												'ser_emp_id_destino' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
												'ser_emo_id_destino' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'],
												'ser_fecha_registro' => $fechaRegistro->format('Y-m-d'),
												'ser_hora_registro' => $fechaRegistro->format('H:i:s'),
												'ser_comentario' => $_POST['OS_iptComentarioServicio'],
												'ser_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']
												];

			$idServicio = $tblServicio->insert($datosServicio);

			if($idServicio !== FALSE)
			{

				//registro sucesos
				global $scs;

				/*Registrar suceso*/
				$scs->registrarSuceso(PROC_SERVICIO, $idServicio, HITO_SERVICIO_CREADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosServicio);

				$tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();

				$listaDetalleServicio = $_SESSION['_prepareServicio']['listaDetalleServicio'];

				$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

				foreach($listaDetalleServicio as $item)
				{
					$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($item['centro_costo']);

					$datosServicioDetalle = ['sed_ser_id' => $idServicio,
																	 'sed_emp_id_origen' => $_POST['OS_iptEmpresa'],
																	 'sed_ema_id_origen' => $_POST['OS_iptEmpresaArea'],
																	 'sed_emp_id_destino' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
																	 'sed_emo_id_destino' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'],
																	 'sed_set_id' => $item['tipo'],
																	 'sed_itm_nombre' => $item['nombre_servicio'],
																	 'sed_itm_precio_estimado' => $item['precio_estimado'],
																	 'sed_ecc_id' => $rsEmpresaCentroCosto['id'],
																	 'sed_ecc_codigo' => $rsEmpresaCentroCosto['codigo'],
																	 'sed_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																	 'sed_hora_registro' => $fechaRegistro->format('H:i:s'),
																	 'sed_comentario' => $item['comentario'],
																	 'sed_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']
																	];
				
					$idServicioDetalle = $tblServicioDetalle->insert($datosServicioDetalle);

					if($idServicioDetalle !== FALSE)
					{
						/*registrar suceso*/
						$scs->registrarSuceso(PROC_SERVICIO_ITEM, $idServicioDetalle, HITO_SERVICIO_ITEM_AGREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosServicioDetalle);

						if(isset($item['imagenes']))
						{
							$tblServicioDetalleAdicional = new Pedidos_Ds_ServicioDetalleAdicional();

							foreach($item['imagenes'] as $iKey => $iVal)
							{
								$datosDetalleAdicionalImagenes = array('sda_sed_id' => $idServicioDetalle,
																											 'sda_tipo' => 1,
																											 'sda_nombre_antiguo' => $iVal['nombre_a'],
																											 'sda_nombre_nuevo' => $iVal['nombre_n'],
																											 'sda_extension' => $iVal['extension']);

								$idServicioDetalleAdicionalImagen = $tblServicioDetalleAdicional->insert($datosDetalleAdicionalImagenes);

								if($idServicioDetalleAdicionalImagen !== FALSE)
								{
									@rename(DATA_DIR.DS.'img'.DS.'tmp'.DS.$iVal['nombre_n'].'.'.$iVal['extension'], DATA_DIR.DS.'img'.DS.'sda'.DS.'sda-'.$idServicioDetalleAdicionalImagen.'.'.$iVal['extension']);
								}
							}
						}
					}
				}
			}

			unset($_SESSION['_prepareServicio']);

			$response = ['status' => 2];

			echo json_encode($response);

			exit();
		}
	}