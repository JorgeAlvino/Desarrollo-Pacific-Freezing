<?php
	/* Class que agrupa procesos de orden de atencion llamada es /pedidos/wsg/procesos-modificar-orden-atencion/funcion */

	class Pedidos_Fe_Svc_ProcesosModificarOrdenAtencion
	{
		public function verificarTipoPedido()
		{
			header('Content-Type: application/json');

			$status = 1;

			$response = array('status' => $status);
			echo json_encode($response);
			exit();
		}

		public function editarMotivoPedido()
		{
			Pedidos_Fe_Wgt_EditarMotivoPedido::render();
		}

		public function actualizarMotivoPedido()
		{
			header('Content-Type: application/json');

			if($_POST['OA_iptMotivoEdit'] == '')
			{
				$error['OA_iptMotivoEdit'] = 'Ingrese el comentario';
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$_SESSION['_preparePedido']['mensajeUrgenciaEmergencia'] = $_POST['OA_iptMotivoEdit'];

			$response = array('status' => 2);
			echo json_encode($response);
			exit();			
		}

		public function actualizarItemPedido()
		{
			header('Content-Type: application/json');

			$LP_iptIdDetalle = $_POST['LP_iptIdDetalle'];
			$LP_iptNombreProductoEdit = $_POST['LP_iptNombreProductoEdit'];
			$LP_iptCantidadEdit = $_POST['LP_iptCantidadEdit'];
			$LP_iptDescontarEdit = $_POST['LP_iptDescontarEdit'];
			$LP_iptNroCuotaEdit = $_POST['LP_iptNroCuotaEdit'];
			$LP_iptIdCentroCostoEdit = $_POST['LP_iptIdCentroCostoEdit'];
			$LP_iptComentarioEdit = $_POST['LP_iptComentarioEdit'];
			
			$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
			$tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

			$rsPedidoDetalle = $tblPedidoDetalle->getRow(array('pdd_id' => $LP_iptIdDetalle));

			if($rsPedidoDetalle['pdd_art_id'] == 0)
			{
				if($LP_iptNombreProductoEdit == '')
				{
					$error['LP_iptNombreProductoEdit'] = 'Ingrese el articulo';
				}
			}

			if($LP_iptCantidadEdit == '' || $LP_iptCantidadEdit == '0')
			{
				$error['LP_iptCantidadEdit'] = 'Ingrese la cantidad';
			}
			else
			{
				if(!is_numeric($LP_iptCantidadEdit))
				{
					$error['LP_iptCantidadEdit'] = 'Ingrese la cantidad';
				}
			}

			if($rsPedidoDetalle['pdd_prs_id'] != 0)
			{
				if($LP_iptDescontarEdit == 1)
				{
					if($LP_iptNroCuotaEdit == '0')
					{
						$error['LP_iptNroCuotaEdit'] = 'Seleccione el nro de cuotas';
					}
				}
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			if($rsPedidoDetalle['pdd_art_id'] == 0)
			{
				$nombreProducto = $LP_iptNombreProductoEdit;

				$requerimiento = 1;
				$cantidadRequerimiento = $LP_iptCantidadEdit;
			}
			else
			{
				$rsProducto = $tblArticuloEmpresa->getProductoStock($rsPedidoDetalle->pdd_art_id);

				$nombreProducto = '';

				if($rsProducto['disponible'] >= $LP_iptCantidadEdit)
				{
					$requerimiento = 0;
					$cantidadRequerimiento = 0;
				}
				else
				{
					$requerimiento = 1;
					$cantidadRequerimiento = $LP_iptCantidadEdit - $rsProducto['disponible'];
				}
			}

			if($rsPedidoDetalle['pdd_prs_id'] == 0)
			{
				$descontar = 0;
				$nroCuota = 0;
			}
			else
			{
				$descontar = $LP_iptDescontarEdit;
				
				if($LP_iptDescontarEdit == 1)
				{
					$nroCuota = $LP_iptNroCuotaEdit;
				}
				else
				{
					$nroCuota = 0;
				}
			}

			if($LP_iptIdCentroCostoEdit != '')
			{
				$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

				$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($LP_iptIdCentroCostoEdit);

				if($rsEmpresaCentroCosto === FALSE)
				{
					$rsEmpresaCentroCosto = array('id'=> '', 'codigo' => '');
				}
			}
			else
			{
				$rsEmpresaCentroCosto = array('id'=> '', 'codigo' => '');
			}

			$datosUpdate = array('nombreProducto' => $nombreProducto,
													 'cantidad' => $LP_iptCantidadEdit,
													 'comentario' => $LP_iptComentarioEdit,
													 'descontar' => $descontar,
													 'nroCuota' => $nroCuota,
													 'requerimiento' => $requerimiento,
													 'cantidadRequerimiento' => $cantidadRequerimiento,
													 'centroCostoId' => $rsEmpresaCentroCosto['id'],
													 'centroCostoCodigo' => $rsEmpresaCentroCosto['codigo']);

			$tblPedidoDetalle->updateCantidadDescuentoCuota($LP_iptIdDetalle, $datosUpdate);

			//registro de suceso dentro de la function updateCantidadDescuentoCuota


			$response = array('status' => 2);
			echo json_encode($response);
			exit();
		}

		public function agregarItemPedido()
		{
			$OA_iptIdPedido = $_POST['OA_iptIdPedido'];
			$OA_iptTipoAsignacion = $_POST['OA_iptTipoAsignacion'];
			$OA_iptIdColaborador = $_POST['OA_iptIdColaborador'];
			$OA_iptIdProducto = $_POST['OA_iptIdProducto'];
			$OA_iptNombreProducto = $_POST['OA_iptNombreProducto'];
			$OA_iptCantidad = $_POST['OA_iptCantidad'];
			$OA_iptDescontar = $_POST['OA_iptDescontar'];
			$OA_iptNroCuota = $_POST['OA_iptNroCuota'];
			$OA_iptEsNuevo = $_POST['OA_iptEsNuevo']; //0: NO , 1: SI
			$OA_iptComentario = $_POST['OA_iptComentario'];
			$OA_iptIdCentroCosto = $_POST['OA_iptIdCentroCosto'];
			$esNuevo = FALSE;

			if($OA_iptEsNuevo == 1)
			{
				$OA_iptIdProducto = bmgRandomString('4');
			}
			
			if($_POST['OA_iptProteccionEmergencia'] == '')
			{
				$error['OA_iptProteccionEmergencia'] = 'Seleccione si es equipo de protección o emergencia';
			}
			else
			{
				if($_POST['OA_iptProteccionEmergencia'] == 1)
				{
					if($_POST['OA_iptCosto'] == '')
					{
						$error['OA_iptCosto'] = 'No tiene el precio de venta';
					}
					if($_POST['OA_iptIdSupervisor'] == '')
					{
						$error['OA_iptIdSupervisor'] = 'Seleccione un supervisor';
					}

					if($_POST['OA_iptIdSupervisorColaborador'] == '')
					{
						$error['OA_iptIdSupervisorColaborador'] = 'Seleccione un colaborador';
					}
					else
					{
						$OA_iptIdColaborador = $_POST['OA_iptIdSupervisorColaborador'];
					}
				}

				if($_POST['OA_iptProteccionEmergencia'] == 2)
				{
					if($OA_iptTipoAsignacion == 1) // 1 : cuando es un colaborador
					{
						if($OA_iptIdColaborador == '')
						{
							$error['OA_iptIdColaborador'] = 'Seleccione al colaborador a asignar';
						}
					}
				}
			}
			
			if($OA_iptIdProducto == '')
			{
				$error['OA_iptIdProducto'] = 'Seleccione el Articulo / Insumo / Producto';
				
				if($OA_iptNombreProducto != '')
				{
					$esNuevo = TRUE;
				}
			}

			if($OA_iptCantidad == '' || $OA_iptCantidad == '0')
			{
				$error['OA_iptCantidad'] = 'Ingrese la cantidad';
			}
			else
			{
				if(!is_numeric($OA_iptCantidad))
				{
					$error['OA_iptCantidad'] = 'Ingrese la cantidad';
				}
			}
			
			if($OA_iptDescontar == '1')
			{
				if($OA_iptNroCuota == '0')
				{
					$error['OA_iptNroCuota'] = 'Seleccione el nro de cuotas';
				}
			}
			else
			{
				$OA_iptDescontar = 0;
				$OA_iptNroCuota = 0;
			}

			if($_POST['OA_iptIdCentroCosto'] == '')
			{
				$error['OA_iptCentroCosto'] = 'Seleccione un centro de costo';
			}

			if($OA_iptEsNuevo == 0)
			{
				if(count($error) > 0)
				{
					if(count($error) == 1 && $esNuevo)
					{
						$response = array('status' => 4);
						echo json_encode($response);
						exit();
					}
					else
					{
						$response = array('status' => 1, 'error' => $error);
						echo json_encode($response);
						exit();
					}
				}
				else
				{
					if(($_POST['OA_iptCantidad'] > $_POST['OA_iptDisponible']) && $_POST['OA_iptEsRequerimiento'] == 0)
					{
						$response = array('status' => 5);
						echo json_encode($response);
						exit();
					}
				}
			}
			
			$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();


			$siAgregado = FALSE;

			if($OA_iptIdColaborador != '')
			{
				$idColaborador = $OA_iptIdColaborador;
			}
			else
			{
				$idColaborador = 0;
			}

			if($OA_iptEsNuevo == 0)
			{
				$datosExiste = array('idPedido' => $OA_iptIdPedido, 'idProducto' => $OA_iptIdProducto, 'idColaborador' => $idColaborador, 'idCentroCosto' => $OA_iptIdCentroCosto);

				if($tblPedidoDetalle->existeItemPedido($datosExiste))
				{
					$siAgregado = TRUE;
				}
			}
			
			if($siAgregado)
			{
				$response = array('status' => 3);

				echo json_encode($response);

				exit();
			}

			$tblPedido = new Pedidos_Ds_Pedido();

			$tblProductos = new Articulos_Ds_ArticuloEmpresa();

			$rsPedido = $tblPedido->getRow(array('ped_id' => $OA_iptIdPedido));

			if($OA_iptEsNuevo == 1)
			{
				$idProducto = 0;
				$nombreProducto = $OA_iptNombreProducto;
				$esNuevo = 1;
				$esRequerimiento = 1;
				$cantidadRequerimiento = $OA_iptCantidad;
			}
			else
			{
				$idProducto = $OA_iptIdProducto;
				$nombreProducto = '';
				$esNuevo = 0;
				$esRequerimiento = 0;
				$cantidadRequerimiento = 0;

				$rsProducto = $tblProductos->getProductoStock($OA_iptIdProducto);

				if($rsProducto !== FALSE)
				{
					if($rsProducto['ars_disponible'] >= $OA_iptCantidad)
					{
						$esRequerimiento = 0;
						$cantidadRequerimiento = 0;
					}
					else
					{
						$esRequerimiento = 1;
						$cantidadRequerimiento = $OA_iptCantidad - $rsProducto['ars_disponible'];
					}
				}
			}

			if($_POST['OA_iptIdCentroCosto'] != '')
			{	
				$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

				$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($_POST['OA_iptIdCentroCosto']);
			}
			else
			{
				$rsEmpresaCentroCosto = array('id' => '', 'codigo' => '');
			}

			$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

			if($rsPedido['ped_equipo_emergencia'] == 1)
			{
				$idEmpresaArea = $rsPedido['ped_ema_id_origen'];				
			}
			else
			{
				if($rsPedido['ped_tipo_asignacion'] == 1)
				{
					$rsPersonaEmpresaArea = $tblPersonaEmpresa->getPersonaEmpresaArea($rsPedido['ped_emp_id_origen'], $idColaborador);
					
					if($rsPersonaEmpresaArea !== FALSE)
					{
						$idEmpresaArea = $rsPersonaEmpresaArea['ema_id'];
					}
				}
				else
				{
					$idEmpresaArea = $rsPedido['ped_ema_id_origen'];
				}
			}

			$fechaRegistro = new DateTime();

			$datosDetallePedido = array('pdd_ped_id' => $rsPedido['ped_id'],
																	'pdd_emp_id_origen' => $rsPedido['ped_emp_id_origen'],
													 				//'pdd_emo_id_origen' => $rsPedido['ped_emo_id_origen'],
													 				'pdd_ema_id_origen' => $idEmpresaArea,
													 				'pdd_emp_id_destino' => $rsPedido['ped_emp_id_destino'],
													 				'pdd_emo_id_destino' => $rsPedido['ped_emo_id_destino'],
																	'pdd_prs_id' => $idColaborador,
																	'pdd_descontar' => $OA_iptDescontar,
																	'pdd_nro_cuota' => $OA_iptNroCuota,
																	'pdd_art_id' => $idProducto,
																	'pdd_art_nombre' => $nombreProducto,
																	'pdd_precio' => $_POST['OA_iptCosto'] == '' ? NULL : $_POST['OA_iptCosto'],
																	'pdd_cantidad' => $OA_iptCantidad,
																	'pdd_tipo' => $rsPedido['ped_tipo'],
																	'pdd_equipo_emergencia' => $rsPedido['ped_equipo_emergencia'],
																	'pdd_tipo_asignacion' => $rsPedido['ped_tipo_asignacion'],
																	'pdd_prs_id_supervisor' => $rsPedido['ped_prs_id_supervisor'],
																	'pdd_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																	'pdd_hora_registro' => $fechaRegistro->format('H:i:s'),
																	'pdd_estado' => $rsPedido['ped_estado'],
																	'pdd_es_nuevo' => $esNuevo,
																	'pdd_es_requerimiento' => $esRequerimiento,
																	'pdd_cantidad_requerimiento' => $cantidadRequerimiento,
																	'pdd_ecc_id' => $rsEmpresaCentroCosto['id'],
																	'pdd_ecc_codigo' => $rsEmpresaCentroCosto['codigo'],
																	'pdd_comentario' => $OA_iptComentario,
																	'pdd_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id']
																	);
			//var_dump($datosDetallePedido);
			$idPedidoDetalle = $tblPedidoDetalle->insert($datosDetallePedido);
			
			//ACCION ADICIONADA CUANDO LA EDICION ES DESPUES DE INGRESADO EL PEDIDO			
			if($rsPedido['ped_estado'] == 1 || $rsPedido['ped_estado'] == 2) //cuando es ingresado y/o aprobado
			{
				$tblPedidoDetallePersonaDescuento = new Pedidos_Ds_PedidoDetallePersonaDescuento();

				//generar lista de descuentos
				$tblPedidoDetallePersonaDescuento->generarListaDescuentos($rsPedido['ped_id'], $idPedidoDetalle, $idColaborador);
			}

			//registro sucesos
			global $scs;
			/*registrar suceso*/
			$scs->registrarSuceso(PROC_PEDIDO_ITEM, $idPedidoDetalle, HITO_PEDIDO_ITEM_AGREGADO, $rsPedido['ped_emp_id_origen'], $rsPedido['ped_ema_id_origen'], $datosDetallePedido);


			$response = array('status' => 2);

			echo json_encode($response);

			exit();
		}
		
		public function quitarItemPedido()
		{
			$idProducto = $_POST['idProducto'];
			$idColaborador = $_POST['idColaborador'];

			$listaDetallePedido = $_SESSION['_preparePedido']['listaDetallePedido'];

			if(is_array($listaDetallePedido[$idColaborador]))
			{
				if(count($listaDetallePedido[$idColaborador]) == 1)
				{
					unset($listaDetallePedido[$idColaborador]);
				}
				else
				{
					foreach ($listaDetallePedido[$idColaborador] as $key => $val)
					{
						if($val['idProducto'] == $idProducto)
						{
							unset($listaDetallePedido[$idColaborador][$key]);

							break;
						}
					}
				}
			}

			$_SESSION['_preparePedido']['listaDetallePedido'] = $listaDetallePedido;
		}

		public function editarItemPedido()
		{
			Pedidos_Fe_Wgt_EditarItemPedido::render();
		}

		public function listadoDetallePedido()
		{
			$callback = $_GET['callback'];

			$idPedido = $_POST['idPedido'];

			$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

			$rsPedidoDetalle = $tblPedidoDetalle->getPedidoProductos($idPedido);

			$listaDatosDetalle = array();

			$contadorRegistros = 0;
			
			foreach($rsPedidoDetalle as $item)
			{
				$tblColaborador = new Personas_Ds_Persona();

				if($item['det_persona_id'] == 0)
				{
					//$nombreColaborador = 'Area';
					$tblEmpresaArea = new Empresas_Ds_EmpresaArea();

					$rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_id' => $item['det_ema_id_origen']));

					if($rsEmpresaArea !== FALSE)
					{
						$nombreColaborador =ucwords(mb_strtolower($rsEmpresaArea['ema_area']));
					}
				}
				else
				{					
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

				if($item['det_descontar'] == 1)
        {
        	$tieneDescuento = 'Si';
        }
        else
        {
        	$tieneDescuento = 'No';
        }

        $tool = '<a id="toold'.$item['det_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
            <i class="material-icons">more_vert</i>
          </a>
          <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="toold'.$item['det_id'].'">';

        if($item['det_es_nuevo'] == 1)
        {
        	$tool.= '<li class="mdl-menu__item"><a class="MO_lnkModificarItem" data-iddetalle="'.$item['det_id'].'" data-idempresa="'.$item['det_emp_id_destino'].'" data-idcolaborador="'.$key.'" href="#"><i class="material-icons">create</i> <span>Modificar item</span></a></li>
        					 <li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="MO_lnkModificarAdicionalesItem" data-iddetalle="'.$item['det_id'].'" data-idcolaborador="'.$key.'" href="#"><i class="material-icons">create_new_folder</i> <span>Datos adicionales</span></a></li>';
        }
        else
        {
        	$tool.= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="MO_lnkModificarItem" data-iddetalle="'.$item['det_id'].'" data-idempresa="'.$item['det_emp_id_destino'].'" data-idcolaborador="'.$key.'" href="#"><i class="material-icons">create</i> <span>Modificar item</span></a></li>';
        }

        $tool.= '<li class="mdl-menu__item"><a class="MO_lnkEliminarItem" data-iddetalle="'.$item['det_id'].'" href="/pedidos/wsg/procesos-listado-pedido/eliminar-item-pedido"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>
          </ul>';

				$listaDatosDetalle[] = array('id_producto' => $item['det_articulo_id'],
																		 'tool' => $tool,
																		 'id_detalle' => $item['det_id'],
																		 'codigo' => $codigo,
																		 'nombre' => $nombre,
																		 'cantidad' => $item['det_cantidad'],
																		 'precio' => $precio,
																		 'medida' => $medida,
																		 'descuento' => $tieneDescuento,
																		 'nro_cuota' => $item['det_nro_cuota'],
																		 'id_colaborador' => $item['det_persona_id'],
																		 'colaborador' => $nombreColaborador,
																		 'cc_codigo' => $item['det_cc_codigo'],
																		 'cc_descripcion' => $item['det_cc_descripcion']);
				
			}

			$response = array('data' => $listaDatosDetalle);

			echo $callback . '(' . json_encode($response) . ')';			
		}

		public function actualizarPedido()
		{
			header('Content-Type: application/json');

			if($_POST['OA_iptIdPedido'] != '')
			{				
				$tblPedido = new Pedidos_Ds_Pedido();

				$datosPedido = array('ped_comentario' => $_POST['OA_iptComentarioPedido'], 'ped_pds_id' => $_POST['OA_iptPeriodoSemana']);

				$tblPedido->update($datosPedido, array('conditions' => 'ped_id = ?', 'bind' => array($_POST['OA_iptIdPedido'])));
			}

			$response = array('status' => 2);
			echo json_encode($response);
			exit();
		}

		public function datosAdicionales()
		{
			Pedidos_Fe_Wgt_ModificarDatosAdicionales::render();
		}

		public function guardarDatosAdicionales()
		{
			header('Content-Type: application/json');
			
			if($_POST['idDetalle'] != '')
			{
				$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

				$tblPedidoDetalle->update(array('pdd_especificacion' => $_POST['MO_iptDatosEspecificos']), array('conditions' => 'pdd_id = ?', 'bind' => array($_POST['idDetalle'])));

				/*registro sucesos*/
				global $scs;
				/*registrar suceso*/ //ojo con las empresas organizacion
				$scs->registrarSuceso(PROC_PEDIDO_ITEM, $_POST['idDetalle'], HITO_PEDIDO_ITEM_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], array('pdd_especificacion' => $_POST['MO_iptDatosEspecificos']));
			}

			$response = array('status' => 2);
			echo json_encode($response);
			exit();
		}

		//imagenes datos adicionales

		public function cargarImagen()
		{
			$idDetalle = bmgPrm(4);

			if($idDetalle != '')
			{
				$imagen = new Upload($_FILES['MO_iptImagen']);

				if($imagen->uploaded)
				{					
			   	$tblPedidoDetalleAdicional = new Pedidos_Ds_PedidoDetalleAdicional();

			   	$datosInsertar = array('pda_pdd_id' => $idDetalle,
			   												 'pda_tipo' => 1,
			   												 'pda_nombre_antiguo' => $imagen->file_src_name_body,
			   												 'pda_extension' => 'png');

			   	$idPedidoDetalleAdicional = $tblPedidoDetalleAdicional->insert($datosInsertar);

			   	if($idPedidoDetalleAdicional !== FALSE)
			   	{
			   		$imagen->file_new_name_body = 'pda-'.$idPedidoDetalleAdicional;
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
				   	$imagen->process(DATA_DIR . DS . 'img' . DS . 'pda');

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
			$idPedidoDetalleAdicional = $_POST['idDatoAdicional'];

			$tblPedidoDetalleAdicional = new Pedidos_Ds_PedidoDetalleAdicional();

			//$rsPedidoDetalleAdicional = $tblPedidoDetalleAdicional->getRow(array('pda_id' => $idDetalleAdicional));
			$tblPedidoDetalleAdicional->delete('pda_id = ' . $idPedidoDetalleAdicional);

			@unlink(DATA_DIR.DS.'img'.DS.'pda'.DS.'pda-'.$idPedidoDetalleAdicional.'.png');			
		}

		public function recargarListaImagenes()
		{
			Pedidos_Fe_Wgt_ListaDatosModificarAdicionalesImagenes::render();
		}

		//archivos datos adicionales
		public function cargarArchivo()
		{
			$idDetalle = bmgPrm(4);

			if($idDetalle != '')
			{
				$archivo = new Upload($_FILES['MO_iptArchivo']);

				if($archivo->uploaded)
				{					
			   	$tblPedidoDetalleAdicional = new Pedidos_Ds_PedidoDetalleAdicional();

			   	$datosInsertar = array('pda_pdd_id' => $idDetalle,
			   												 'pda_tipo' => 2,
			   												 'pda_nombre_antiguo' => $archivo->file_src_name_body,
			   												 'pda_extension' => $archivo->file_src_name_ext);

			   	$idPedidoDetalleAdicional = $tblPedidoDetalleAdicional->insert($datosInsertar);

			   	if($idPedidoDetalleAdicional !== FALSE)
			   	{
			   		$archivo->file_new_name_body = 'pda_'.$idPedidoDetalleAdicional;
				  	
				   	$archivo->process(DATA_DIR.DS.'file'.DS.'pda');

				   	if ($archivo->processed)
				   	{
				   		$archivo->Clean();
				   	}
			   	}
		   	}
			}
		}

		public function recargarListaArchivos()
		{
			Pedidos_Fe_Wgt_ListaDatosModificarAdicionalesArchivos::render();
		}

		public function eliminarArchivo()
		{
			$idPedidoDetalleAdicional = $_POST['idDatoAdicional'];

			$tblPedidoDetalleAdicional = new Pedidos_Ds_PedidoDetalleAdicional();

			$rsPedidoDetalleAdicional = $tblPedidoDetalleAdicional->getRow(array('pda_id' => $idPedidoDetalleAdicional));

			if($rsPedidoDetalleAdicional !== FALSE)
			{
				$tblPedidoDetalleAdicional->delete('pda_id = ' . $idPedidoDetalleAdicional);
				@unlink(DATA_DIR.DS.'file'.DS.'pda'.DS.'pda_'.$idPedidoDetalleAdicional.'.'.$rsPedidoDetalleAdicional['pda_extension']);
			}
		}
	}