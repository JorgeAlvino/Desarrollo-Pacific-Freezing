<?php
	/* Class que agrupa procesos de orden de atencion llamada es /pedidos/wsg/procesos-orden-atencion/funcion */

	class Pedidos_Fe_Svc_ProcesosOrdenAtencion
	{
		public function verificarTipoPedido()
		{
			header('Content-Type: application/json');

			$preparePedido = $_SESSION['_preparePedido'];

			$status = 1;

			if($preparePedido['mensajeUrgenciaEmergencia'] != '')
			{
				$status = 2;
			}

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

			if($_POST['OA_iptEsNuevoEdit'] == 1)
			{
				if($_POST['OA_iptNombreProductoEdit'] == '')
				{
					$error['OA_iptNombreProductoEdit'] = 'Ingrese el artículo';
				}
			}

			if($_POST['OA_iptCantidadEdit'] == '' || $_POST['OA_iptCantidadEdit'] == '0')
			{
				$error['OA_iptCantidadEdit'] = 'Ingrese la cantidad';
			}
			else
			{
				if(!is_numeric($_POST['OA_iptCantidadEdit']))
				{
					$error['OA_iptCantidadEdit'] = 'Ingrese la cantidad';
				}
			}
			
			if($_POST['OA_iptDescontarEdit'] == '1')
			{
				if($_POST['OA_iptNroCuotaEdit'] == '0')
				{
					$error['OA_iptNroCuotaEdit'] = 'Seleccione el nro de cuotas';
				}
			}
			else
			{
				$_POST['OA_iptDescontarEdit'] = 0;
				$_POST['OA_iptNroCuotaEdit'] = 0;
			}
			
			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$listaDetallePedido = $_SESSION['_preparePedido']['listaDetallePedido'];

			$listaDetallePedidoNuevo = array();

			foreach($listaDetallePedido as $key => $val)
			{
				foreach($val as $item)
				{
					if($key == $_POST['OA_iptIdColaboradorEdit'] && $item['idProducto'] == $_POST['OA_iptIdProductoEdit'])
					{

						if($item['esNuevo'] == 1)
						{
							$nombreProducto = $_POST['OA_iptNombreProductoEdit'];
						}
						else
						{
							$nombreProducto = $item['nombreProducto'];
						}

						$listaDetallePedidoNuevo[$key][] = array('idProducto' => $_POST['OA_iptIdProductoEdit'],
																										 'costo' => $_POST['OA_iptCostoEdit'] == '' ? 0 : $_POST['OA_iptCostoEdit'],
																										 'cantidad' => $_POST['OA_iptCantidadEdit'],
																										 'descontar' => $_POST['OA_iptDescontarEdit'],
																										 'nro_cuota' => $_POST['OA_iptNroCuotaEdit'],
																										 'centroCosto' => $_POST['OA_iptIdCentroCostoEdit'],
																										 'nombreProducto' => $nombreProducto,
																										 'comentario' => $_POST['OA_iptComentario'],
																										 'itemTipo' => $_POST['OA_iptTipoItem'],
																										 'esNuevo' => $item['esNuevo']);
					}
					else
					{
						$listaDetallePedidoNuevo[$key][] = $item;
					}
				}
			}

			$_SESSION['_preparePedido']['listaDetallePedido'] = $listaDetallePedidoNuevo;

			$response = array('status' => 2);
			echo json_encode($response);
			exit();
		}

		public function agregarItemPedido()
		{
			
			// ----- Se agrego registro para transporte -----//
			
			if($_POST['OA_iptCheckRegistro_Transporte'] == 'true'){
				
				if($_POST['OA_iptFechaAbastecimiento_Transporte'] == ''){
					
					echo json_encode(['status' => 1,  'error' => ['OA_iptFechaAbastecimiento_Transporte' => 'Ingrese la Fecha de Abastecimiento']]);
					exit();
				}
				
				if($_POST['OA_iptSelectUnidad_Transporte'] == ''){
					
					echo json_encode(['status' => 1,  'error' => ['OA_iptSelectUnidad_Transporte' => 'Seleccione la Unidad']]);
					exit();
				}
				
				if($_POST['OA_iptNombreConductor_Transporte'] == ''){
					
					echo json_encode(['status' => 1,  'error' => ['OA_iptNombreConductor_Transporte' => 'Ingrese el Nombre del conductor']]);
					exit();
				}
				
			}
			
			//------------------------------------------------//
			
			$OA_iptIdProducto = $_POST['OA_iptIdProducto'];

			$esNuevo = FALSE;

			if($_POST['OA_iptEsNuevo'] == 1) //0: NO , 1: SI
			{
				$OA_iptIdProducto = bmgRandomString('4');
			}
			
			if($_POST['OA_iptProteccionEmergencia'] == '')
			{
				$error['OA_iptProteccionEmergencia'] = 'Seleccione si es equipo de protección o emergencia';
			}

			if($_POST['OA_iptTipoAsignacion'] == '')
			{
				$error['OA_iptTipoAsignacion'] = 'Seleccione el tipo de Asignación';
			}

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
					$idColaborador = $_POST['OA_iptIdSupervisorColaborador'];
				}
			}
			
			if($_POST['OA_iptProteccionEmergencia'] == 2)
			{
				if($_POST['OA_iptTipoAsignacion'] == 1) // 1 : cuando es un colaborador
				{
					if($_POST['OA_iptIdColaborador'] == '')
					{
						$error['OA_iptIdColaborador'] = 'Seleccione al colaborador a asignar';
					}
					else
					{
						$idColaborador = $_POST['OA_iptIdColaborador'];
					}
				}
				else
				{
					if($_POST['OA_iptEmpresa'] == '' || $_POST['OA_iptEmpresa'] == '0')
					{
						$error['OA_iptEmpresa'] = 'Seleccione la empresa';
					}
					if($_POST['OA_iptEmpresaArea'] == '' || $_POST['OA_iptEmpresaArea'] == 0)
					{
						$error['OA_iptEmpresaArea'] = 'Seleccione el área';
					}
				}
			}

			if($OA_iptIdProducto == '')
			{
				$error['OA_iptIdProducto'] = 'Seleccione el Articulo / Insumo / Producto';
				
				if($_POST['OA_iptNombreProducto'] != '')
				{
					$esNuevo = TRUE;
				}
			}

			if($_POST['OA_iptCantidad'] == '' || $_POST['OA_iptCantidad'] == '0')
			{
				$error['OA_iptCantidad'] = 'Ingrese la cantidad';
			}
			else
			{
				if(!is_numeric($_POST['OA_iptCantidad']))
				{
					$error['OA_iptCantidad'] = 'Ingrese la cantidad';
				}
			}
			
			if($_POST['OA_iptDescontar'] == '1')
			{
				if($_POST['OA_iptNroCuota'] == '0')
				{
					$error['OA_iptNroCuota'] = 'Seleccione el nro de cuotas';
				}
			}
			else
			{
				$_POST['OA_iptDescontar'] = 0;
				$_POST['OA_iptNroCuota'] = 0;
			}

			if($_POST['OA_iptIdCentroCosto'] == '')
			{
				$error['OA_iptCentroCosto'] = 'Seleccione un centro de costo';
			}

			if($_POST['OA_iptComentario'] == '' OR strlen($_POST['OA_iptComentario']) < 10)
			{
				$error['OA_iptComentario'] = 'Ingrese un comentario';
			}
			
			if($_POST['OA_iptEsNuevo'] == 0)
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
					if($_POST['OA_iptReposicion'] == 1) //cuando es reposicion para almacen
					{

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
			}

			$siAgregado = FALSE;

			$listaDetallePedido = $_SESSION['_preparePedido']['listaDetallePedido'];

			//if($_POST['OA_iptIdColaborador'] != '')
			if($idColaborador != '')
			{
				//$idMatriz = $_POST['OA_iptIdColaborador'];
				$idMatriz = $idColaborador;
			}
			else
			{
				$idMatriz = 0;
			}

			foreach($listaDetallePedido[$idMatriz] as $key => $val)
			{
				if($val['idProducto'] == $OA_iptIdProducto && $val['centroCosto'] == $_POST['OA_iptIdCentroCosto'])
				{
					$siAgregado = TRUE;

					break;
				}
			}
			
			if($siAgregado)
			{
				$response = array('status' => 3);

				echo json_encode($response);

				exit();
			}

			if($_POST['OA_iptReposicion'] == 1)
			{
				$esReposicion = 1;
			}
			else
			{
				$esReposicion = 0;
			}
			
			$listaDetallePedido[$idMatriz][] = array('idProducto' => $OA_iptIdProducto,
																						   'costo' => $_POST['OA_iptCosto'] == '' ? 0 : $_POST['OA_iptCosto'],
																						   'cantidad' => $_POST['OA_iptCantidad'],
																						   'descontar' => $_POST['OA_iptDescontar'],
																						   'nro_cuota' => $_POST['OA_iptNroCuota'],
																						   'nombreProducto' => $_POST['OA_iptNombreProducto'],
																						   'centroCosto' => $_POST['OA_iptIdCentroCosto'],
																						   'comentario' => $_POST['OA_iptComentario'],
																						   'esNuevo' => $_POST['OA_iptEsNuevo'],
																						   'itemTipo' => $_POST['OA_iptTipoItem'],
																						   'esReposicion' => $esReposicion,
																						   'registro_transporte' => $_POST['OA_iptCheckRegistro_Transporte'],
																						   'datos_transporte' => ['fecha_abastecimiento' => $_POST['OA_iptFechaAbastecimiento_Transporte'],
																												  'unidad' => $_POST['OA_iptSelectUnidad_Transporte'],
																												  'conductor' => $_POST['OA_iptNombreConductor_Transporte']]
																							);

			$_SESSION['_preparePedido']['listaDetallePedido'] = $listaDetallePedido;
			$_SESSION['_preparePedido']['idEmpresa'] = $_POST['OA_iptEmpresa'];
			$_SESSION['_preparePedido']['idEmpresaArea'] = $_POST['OA_iptEmpresaArea'];
			
		/*	
			if($_POST['OA_iptCheckRegistro_Transporte'] === 'true'){
								
				$tblTransporteUnidad = new Transportes_Ds_TransporteUnidad();
				$rsTransporteUnidad = $tblTransporteUnidad->getRow(['tran_uni_id' => $_POST['OA_iptSelectUnidad_Transporte']]);
				
				if($rsTransporteUnidad){
					
					$meses = ['Enero' => 'January', 'Febrero' => 'February', 'Marzo' => 'March', 'Abril' => 'April', 'Mayo' => 'May', 'Junio' => 'June',
						'Julio' => 'July', 'Agosto' => 'August', 'Septiembre' => 'September', 'Octubre' => 'October', 'Noviembre' => 'November','Diciembre' => 'December'];
					
					$explode = explode(' ', $_POST['OA_iptFechaAbastecimiento_Transporte']);
					$fechaAbastecimiento = DateTime::createFromFormat('d F Y', $explode[1].$meses[$explode[3]].$explode[5]);
					
					$datos = [
						'tran_abas_placa_unidad' => $rsTransporteUnidad['tran_uni_placa'],
						'tran_abas_kilometraje_unidad' => $rsTransporteUnidad['tran_uni_kilometraje'],
						'tran_abas_fecha_abastecimiento' => $fechaAbastecimiento->format('Y-m-d'),
						'tran_abas_cantidad'	=> $_POST['OA_iptCantidad'],
						'tran_abas_conductor'	=> $_POST['OA_iptNombreConductor_Transporte'],
						'tran_abas__emp_id'		=> $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
						'tran_abas__ped_id'		=> 1,
						'tran_abas__pdd_id'		=> 1
					];
					
					$tblTransporteAbastecimiento = new Transportes_Ds_TransporteAbastecimiento();	
				
					//$rsTransporteAbastecimiento = $tblTransporteAbastecimiento->getRowNuevo(['tran_abas_fecha_abastecimiento <=' => $fechaAbastecimiento->format('Y-m-d'), 'tran_abas_placa_unidad =' => $rsTransporteUnidad['tran_uni_placa']]);
					
					//$datos['tran_abas_recorrido'] = (!$rsTransporteAbastecimiento) ? 0 : $rsTransporteUnidad['tran_uni_kilometraje'] - $rsTransporteAbastecimiento['tran_abas_kilometraje_unidad'];
					
					//$datos['tran_abas_rendimiento'] = intval($datos['tran_abas_recorrido'] / $_POST['OA_iptCantidad']);
					
					$tblTransporteAbastecimiento->insert($datos);	
				}
				
			}
			*/
			

			if(isset($_POST['OA_iptIdSupervisor']) AND $_POST['OA_iptIdSupervisor'] != '')
			{
				$_SESSION['_preparePedido']['idSupervisor'] = $_POST['OA_iptIdSupervisor'];
			}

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

		public function listaDetallePedido()
		{
			$tblEmpresaArea = new Empresas_Ds_EmpresaArea();

			$listaDetallePedido = $_SESSION['_preparePedido']['listaDetallePedido'];
			
			$listaDatosDetalle = array();

			$contadorRegistros = 0;
			
			foreach($listaDetallePedido as $key => $item)
			{
				$tblColaborador = new Personas_Ds_Persona();

				if($key == 0)
				{
					$rsEmpresaArea = $tblEmpresaArea->getRow(array('ema_id' => $_SESSION['_preparePedido']['idEmpresaArea']));
					$nombre = ucwords(mb_strtolower($rsEmpresaArea['ema_area']));			
				}
				else
				{					
					$rsColaborador = $tblColaborador->getPersonaById($key);
					
					if($rsColaborador !== FALSE)
					{
						$nombre = $rsColaborador['prs_nombres'] . ' ' . $rsColaborador['prs_apellido_paterno'] . ' ' .  $rsColaborador['prs_apellido_materno'];
					}
				}
				
				foreach ($item as $value)
				{
					$tblProductos = new Articulos_Ds_ArticuloEmpresa();

					if($value['esNuevo'] == 0)
					{
						$rsProducto = $tblProductos->getProductoStock($value['idProducto']);
					}
					elseif($value['esNuevo'] == 1)
					{
						$rsProducto = array('id' => $value['idProducto'],
																'codigo' => '---',
																'nombre' => $value['nombreProducto'],
																'precio' => '---',
																'medida' => '---');
					}

					if($value['centroCosto'] != '')
					{
						$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

						$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($value['centroCosto']);

						if($rsEmpresaCentroCosto !== FALSE)
						{
							$rsProducto['cc_codigo'] = $rsEmpresaCentroCosto['codigo'];
							$rsProducto['cc_descripcion'] = $rsEmpresaCentroCosto['descripcion'];
						}
					}
					else
					{
						$rsProducto['cc_codigo'] = '---';
						$rsProducto['cc_descripcion'] = '---';
					}

		      $tool = '<a id="tool'.$contadorRegistros.'" class="mdl-button mdl-js-button mdl-button--icon">
            			 <i class="material-icons">more_vert</i>
          				 </a>
          				 <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$contadorRegistros.'">';

         	if($value['esNuevo'] == 1)
         	{
         		$tool.= '<li class="mdl-menu__item"><a class="OA_lnkEditarItem" data-idproducto="'.$rsProducto['id'].'" data-idcolaborador="'.$key.'" href="#"><i class="material-icons">mode_edit</i> <span>Editar item</span></a></li>
         						 <li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="OA_lnkAdicionalesItem" data-idproducto="'.$rsProducto['id'].'" data-idcolaborador="'.$key.'" href="#"><i class="material-icons">create_new_folder</i> <span>Datos adicionales</span></a></li>';
         	}
         	else
         	{
          	$tool.= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="OA_lnkEditarItem" data-idproducto="'.$rsProducto['id'].'" data-idcolaborador="'.$key.'" href="#"><i class="material-icons">mode_edit</i> <span>Editar item</span></a></li>';
         	}

          
          $tool.= '<li class="mdl-menu__item"><a class="OA_lnkQuitarItem" data-idproducto="'.$rsProducto['id'].'" data-idcolaborador="'.$key.'" href="/pedidos/wsg/procesos-orden-atencion/quitar-item-pedido"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>
          				 </ul>';
          
          if($value['descontar'] == 1)
          {
          	$tieneDescuento = 'Si';
          }
          else
          {
          	$tieneDescuento = 'No';
          }

					if($rsProducto !== FALSE)
					{
						$listaDatosDetalle[] = array('id' => $rsProducto['id'],
																				 'tool' => $tool,
																				 'codigo' => $rsProducto['codigo'],
																				 'nombre' => html_entity_decode($rsProducto['nombre']),
																				 'cantidad' => $value['cantidad'],
																				 'precio' => $rsProducto['ars_precio'],
																				 'medida' => $rsProducto['medida'],
																				 'descuento' => $tieneDescuento,
																				 'nro_cuota' => $value['nro_cuota'],
																				 'itemTipo' => ($value['itemTipo'] == 1) ? 'Consumo' : 'Compra',
																				 'cc_codigo' => $rsProducto['cc_codigo'],
																				 'cc_descripcion' => $rsProducto['cc_descripcion'],
																				 'id_colaborador' => $key,
																				 'colaborador' => $nombre);
						
						$contadorRegistros++;
					}
				}
			}

			$response = array('data' => $listaDatosDetalle);

			echo $_GET['callback'] . '(' . json_encode($response) . ')';			
		}

		public function guardarPedido()
		{
			header('Content-Type: application/json');

			$OA_iptTipoPedido = $_POST['OA_iptTipoPedido'];
			$OA_iptTipoAsignacion = $_POST['OA_iptTipoAsignacion'];
			$listaDetallePedido = $_SESSION['_preparePedido']['listaDetallePedido'];

			$idSupervisor = 0;

			if($_POST['OA_iptProteccionEmergencia'] == '')
			{
				$error['OA_iptProteccionEmergencia'] = 'Seleccione si es quipo de protección o emergencia';
			}
			
			if($_POST['OA_iptProteccionEmergencia'] == 1)
			{
				if($_POST['OA_iptIdSupervisor'] == '')
				{
					$error['OA_iptIdSupervisor'] = 'Seleccione un supervisor';
				}
				else
				{
					$idSupervisor = $_POST['OA_iptIdSupervisor'];
					$OA_iptTipoAsignacion = 1;
				}
			}

			if($OA_iptTipoPedido == '')
			{
				$error['OA_iptTipoPedido'] = 'Seleccione un tipo de Pedido';
			}

			if($_POST['OA_iptProteccionEmergencia'] == 2)
			{
				if($OA_iptTipoAsignacion == '')
				{
					$error['OA_iptTipoAsignacion'] = 'Seleccione un tipo de Asignación';
				}
				
				if($OA_iptTipoAsignacion == 2)
				{
					if($_POST['OA_iptEmpresa'] == '' || $_POST['OA_iptEmpresa'] == '0')
					{
						$error['OA_iptEmpresa'] = 'Seleccione una empresa';
					}

					if($_POST['OA_iptEmpresaArea'] == '' || $_POST['OA_iptEmpresaArea'] == '0')
					{
						$error['OA_iptEmpresaArea'] = 'Selecciones un área';
					}
				}
			}

			if(count($listaDetallePedido) <= 0 || $listaDetallePedido == '')
			{
				$error['OA_iptDetallePedido'] = 'Asigne productos al pedido';
			}

			if($_POST['OA_iptProteccionEmergencia'] == 1)
			{
				if($_POST['OA_iptIdSupervisor'] == '')
				{
					$error['OA_iptIdSupervisor'] = 'Seleccione a un supervisor';
				}
			}

			if($_POST['OA_iptPeriodoSemana'] == 0)
			{
				$error['OA_iptPeriodoSemana'] = 'Seleccione una semana';
			}
			else
			{
				$tblPeriodoSemana = new Main_Ds_PeriodoSemana();
				$rsSiguienteSemana = $tblPeriodoSemana->getPeriodoSemanaSiguiente($_POST['OA_iptPeriodoSemana']);
				$time = time();
				$dia = date("d");
				$hora = date("H:i:s", $time); // Variable que almacena la hora actual en el servidor

				if($rsSiguienteSemana['siguiente_semana'] == $_POST['OA_iptPeriodoSemana'])
				{
					if($dia == 15)
					{
						if($hora > '23:59:59')
						{
							$error['error_semana_programacion'] = 'Solo se pueden programar pedidos maximo hasta el 15 de cada mes. Intente la otra semana.';
						}
					}
					elseif($dia > 15)
					{
						$error['error_semana_programacion'] = 'Solo se pueden programar pedidos maximo hasta el 15 de cada mes. Intente la otra semana.';
					}
				}
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);

				echo json_encode($response);

				exit();
			}

			$tblPedido = new Pedidos_Ds_Pedido();

			//$correlativo = $tblPedido->getCorrelativo($_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id']);
			$correlativo = $tblPedido->getCorrelativo($_POST['OA_iptEmpresa']);

			if($correlativo === FALSE)
			{
				$response = array('status' => 1, 'error' => 'error fatal');

				echo json_encode($response);

				exit();
			}

			//registro sucesos
			global $scs;

			$fechaRegistro = new DateTime();

			$tblPeriodo = new Main_Ds_Periodo();

			$rsPeriodo = $tblPeriodo->getPeriodoActual();

			$codigoPedido = $rsPeriodo['prd_periodo'] . '-' . str_pad((int)$correlativo + 1, 8, "0", STR_PAD_LEFT);

			if($_POST['OA_iptProteccionEmergencia'] == 1)
			{
				$idAreaOrigen = $_POST['OA_iptIdSupervisorArea'];
			}
			else
			{
				$idAreaOrigen = $_POST['OA_iptEmpresaArea'];
			}


			$datosPedido = array('ped_periodo' => $rsPeriodo['prd_periodo'],
													 'ped_correlativo' => (int)$correlativo + 1,
													 'ped_codigo' => $codigoPedido,
													 'ped_emp_id_origen' => $_POST['OA_iptEmpresa'],
													 //'ped_emo_id_origen' => $_POST['OA_iptEmpresaOrganizacion'],
													 //'ped_ema_id_origen' => $_POST['OA_iptEmpresaArea'],
													 'ped_ema_id_origen' => $idAreaOrigen,
													 'ped_emp_id_destino' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
													 'ped_emo_id_destino' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'],
													 'ped_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id'],
													 'ped_tipo' => $OA_iptTipoPedido,
													 'ped_equipo_emergencia' => $_POST['OA_iptProteccionEmergencia'],
													 'ped_tipo_asignacion' => $OA_iptTipoAsignacion,
													 'ped_prs_id_supervisor' => $idSupervisor,
													 'ped_fecha_registro' => $fechaRegistro->format('Y-m-d'),
													 'ped_hora_registro' => $fechaRegistro->format('H:i:s'),
													 'ped_estado' => 0,
													 'ped_motivo' => $_SESSION['_preparePedido']['mensajeUrgenciaEmergencia'],
													 'ped_comentario' => $_POST['OA_iptComentarioPedido'],
													 'ped_pds_id' => $_POST['OA_iptPeriodoSemana']
													 );

			$idPedido = $tblPedido->insert($datosPedido);

			if($idPedido !== FALSE)
			{
				/*registrar suceso*/
				$scs->registrarSuceso(PROC_PEDIDO, $idPedido, HITO_PEDIDO_CREADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosPedido);

				//$codigoPedido = str_pad($idPedido, 8, "0", STR_PAD_LEFT);

				//$tblPedido->update(array('ped_codigo' => $codigoPedido), array('conditions' => 'ped_id = ?', 'bind' => array($idPedido)));

				$tblProductos = new Articulos_Ds_ArticuloEmpresa();
				$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

				foreach($listaDetallePedido as $key => $item)
				{
					if($_POST['OA_iptProteccionEmergencia'] == 1)
					{
						$idEmpresaArea = $idAreaOrigen;
					}
					else
					{
						if($OA_iptTipoAsignacion == 1)
						{
							$rsPersonaEmpresaArea = $tblPersonaEmpresa->getPersonaEmpresaArea($_POST['OA_iptEmpresa'], $key);
							
							if($rsPersonaEmpresaArea !== FALSE)
							{
								$idEmpresaArea = $rsPersonaEmpresaArea['ema_id'];
							}
						}
						else
						{
							$idEmpresaArea = $_POST['OA_iptEmpresaArea'];
						}
					}

					foreach ($item as $value)
					{
						if($value['esNuevo'] == 1)
						{
							$idProducto = 0;
							//$idProducto = $value['idProducto'];
							$nombreProducto = $value['nombreProducto'];
							$esNuevo = 1;
							$esRequerimiento = 1;
							$cantidadRequerimiento = $value['cantidad'];
						}
						else
						{
							$idProducto = $value['idProducto'];
							$nombreProducto = '';
							$esNuevo = 0;
							$esRequerimiento = 0;
							$cantidadRequerimiento = 0;

							if($value['esReposicion'] == 1)
							{
								$esRequerimiento = 1;
								$cantidadRequerimiento = $value['cantidad'];
							}
							else
							{
								$rsProducto = $tblProductos->getProductoStock($value['idProducto']);

								if($rsProducto !== FALSE)
								{
									if($rsProducto['disponible'] >= $value['cantidad'])
									{
										$esRequerimiento = 0;
										$cantidadRequerimiento = 0;
									}
									else
									{
										$esRequerimiento = 1;
										$cantidadRequerimiento = $value['cantidad'] - $rsProducto['disponible'];
									}								
								}
							}
						}

						if($value['centroCosto'] != '')
						{	
							$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

							$rsEmpresaCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($value['centroCosto']);
						}
						else
						{
							$rsEmpresaCentroCosto = array('id' => '', 'codigo' => '');
						}

						$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

						$datosDetallePedido = array('pdd_ped_id' => $idPedido,
																				'pdd_emp_id_origen' => $_POST['OA_iptEmpresa'],
													 							//'pdd_emo_id_origen' => $_POST['OA_iptEmpresaOrganizacion'],
													 							'pdd_ema_id_origen' => $idEmpresaArea,
													 							'pdd_emp_id_destino' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
													 							'pdd_emo_id_destino' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'],
																				'pdd_prs_id' => $key,
																				'pdd_descontar' => $value['descontar'],
																				'pdd_nro_cuota' => $value['nro_cuota'],
																				'pdd_art_id' => $idProducto,
																				'pdd_art_nombre' => $nombreProducto,
																				'pdd_precio' => $value['costo'],
																				'pdd_cantidad' => $value['cantidad'],
																				'pdd_tipo' => $OA_iptTipoPedido,
																				'pdd_equipo_emergencia' => $_POST['OA_iptProteccionEmergencia'],
																				'pdd_tipo_asignacion' => $OA_iptTipoAsignacion,
																				'pdd_prs_id_supervisor' => $idSupervisor,
																				'pdd_fecha_registro' => $fechaRegistro->format('Y-m-d'),
																				'pdd_hora_registro' => $fechaRegistro->format('H:i:s'),
																				'pdd_estado' => 0,
																				'pdd_comentario' => $value['comentario'],
																				'pdd_es_nuevo' => $esNuevo,
																				'pdd_es_requerimiento' => $esRequerimiento,
																				'pdd_cantidad_requerimiento' => $cantidadRequerimiento,
																				'pdd_especificacion' => $value['especificaciones'],
																				'pdd_ecc_id' => $rsEmpresaCentroCosto['id'],
																				'pdd_ecc_codigo' => $rsEmpresaCentroCosto['codigo'],
																				'pdd_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id'],
																				'pdd_es_reposicion' => $value['esReposicion'],
																				'pdd_tipo_item' => $value['itemTipo']
																				);

						$idPedidoDetalle = $tblPedidoDetalle->insert($datosDetallePedido);

						if($idPedidoDetalle !== FALSE)
						{
							/*registrar suceso*/
							$scs->registrarSuceso(PROC_PEDIDO_ITEM, $idPedidoDetalle, HITO_PEDIDO_ITEM_AGREGADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosDetallePedido);

							if(isset($value['imagenes']))
							{
								$tblPedidoDetalleAdicional = new Pedidos_Ds_PedidoDetalleAdicional();

								foreach($value['imagenes'] as $iKey => $iVal)
								{
									$datosDetalleAdicionalImagenes = array('pda_pdd_id' => $idPedidoDetalle,
																												 'pda_tipo' => 1,
																												 'pda_nombre_antiguo' => $iVal['nombre_a'],
																												 'pda_nombre_nuevo' => $iVal['nombre_n'],
																												 'pda_extension' => $iVal['extension']);

									$idPedidoDetalleAdicionalImagen = $tblPedidoDetalleAdicional->insert($datosDetalleAdicionalImagenes);

									if($idPedidoDetalleAdicionalImagen !== FALSE)
									{
										@rename(DATA_DIR.DS.'img'.DS.'tmp'.DS.$iVal['nombre_n'].'.'.$iVal['extension'], DATA_DIR.DS.'img'.DS.'pda'.DS.'pda-'.$idPedidoDetalleAdicionalImagen.'.'.$iVal['extension']);
									}
								}
							}

							if(isset($value['archivos']))
							{
								$tblPedidoDetalleAdicional = new Pedidos_Ds_PedidoDetalleAdicional();

								foreach($value['archivos'] as $iKey => $iVal)
								{
									$datosDetalleAdicionalArchivos = array('pda_pdd_id' => $idPedidoDetalle,
																												 'pda_tipo' => 2,
																												 'pda_nombre_antiguo' => $iVal['nombre_a'],
																												 'pda_nombre_nuevo' => $iVal['nombre_n'],
																												 'pda_extension' => $iVal['extension']);

									$idPedidoDetalleAdicionalArchivo = $tblPedidoDetalleAdicional->insert($datosDetalleAdicionalArchivos);

									if($idPedidoDetalleAdicionalArchivo !== FALSE)
									{
										@rename(DATA_DIR.DS.'file'.DS.'tmp'.DS.$iVal['nombre_n'].'.'.$iVal['extension'], DATA_DIR.DS.'file'.DS.'pda'.DS.'pda_'.$idPedidoDetalleAdicionalArchivo.'.'.$iVal['extension']);
									}
								}
							}
							
							
							// --- Nueva Funcion para Transportes -- //
							
							if($value['registro_transporte'] === 'true'){
												
								$tblTransporteUnidad = new Transportes_Ds_TransporteUnidad();
								$rsTransporteUnidad = $tblTransporteUnidad->getRow(['tran_uni_id' => $value['datos_transporte']['unidad']]);
								
								if($rsTransporteUnidad){
									
									$meses = ['Enero' => 'January', 'Febrero' => 'February', 'Marzo' => 'March', 'Abril' => 'April', 'Mayo' => 'May', 'Junio' => 'June',
										'Julio' => 'July', 'Agosto' => 'August', 'Septiembre' => 'September', 'Octubre' => 'October', 'Noviembre' => 'November','Diciembre' => 'December'];
									
									$explode = explode(' ', $value['datos_transporte']['fecha_abastecimiento']);
									$fechaAbastecimiento = DateTime::createFromFormat('d F Y', $explode[1].$meses[$explode[3]].$explode[5]);
									
									$datos = [
										'tran_abas_placa_unidad' => $rsTransporteUnidad['tran_uni_placa'],
										'tran_abas_kilometraje_unidad' => $rsTransporteUnidad['tran_uni_kilometraje'],
										'tran_abas_fecha_abastecimiento' => $fechaAbastecimiento->format('Y-m-d'),
										'tran_abas_cantidad'	=> $value['cantidad'],
										'tran_abas_conductor'	=> $value['datos_transporte']['conductor'],
										'tran_abas__emp_id'		=> $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
										'tran_abas__ped_id'		=> $idPedido,
										'tran_abas__pdd_id'		=> $idPedidoDetalle
									];
									
									$tblTransporteAbastecimiento = new Transportes_Ds_TransporteAbastecimiento();	
								
									//$rsTransporteAbastecimiento = $tblTransporteAbastecimiento->getRowNuevo(['tran_abas_fecha_abastecimiento <=' => $fechaAbastecimiento->format('Y-m-d'), 'tran_abas_placa_unidad =' => $rsTransporteUnidad['tran_uni_placa']]);
									
									//$datos['tran_abas_recorrido'] = (!$rsTransporteAbastecimiento) ? 0 : $rsTransporteUnidad['tran_uni_kilometraje'] - $rsTransporteAbastecimiento['tran_abas_kilometraje_unidad'];
									
									//$datos['tran_abas_rendimiento'] = intval($datos['tran_abas_recorrido'] / $_POST['OA_iptCantidad']);
									
									$tblTransporteAbastecimiento->insert($datos);	
								}
								
							}
							
							// ----------------------------------------//
							
						}
					}
				}
			}

			//unset($_SESSION['_listaDetallePedido']);
			unset($_SESSION['_preparePedido']);
			
			try {
				//Creación de la tarea
				$tblTarea = new Tareas_Ds_Tarea();
				
				$tblTarea->crearTarea($idPedido,'', HITO_PEDIDO_CREADO, MOD_SUB_PEDIDO);
				
			} catch (\Throwable $th) {
					$fd = fopen(DOC_ROOT . DS . 'tarea.log', "a");
					$str = $th->getMessage();
					fwrite($fd, $th->getMessage() . "\n\n");
					fclose($fd);
			}

			$response = array('status' => 2);

			echo json_encode($response);

			exit();
		}

		public function datosAdicionales()
		{
			Pedidos_Fe_Wgt_DatosAdicionales::render();
		}

		public function cargarImagen()
		{
			$idProducto = strtolower(bmgPrm(4));
			$idColaborador = bmgPrm(5);

			$procesarCarga = TRUE;

			foreach($_SESSION['_preparePedido']['listaDetallePedido'][$idColaborador] as $pKey => $pVal)
			{
				if($pVal['idProducto'] == strtoupper($idProducto))
				{
					if(count($pVal['imagenes']) >=  PEDIDO_ITEM_NUEVO_NRO_IMAGENES)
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

			$imagen = new Upload($_FILES['OA_iptImagen']);

			if($imagen->uploaded)
			{
				$imagen->file_new_name_body = $idProducto.'-'.$ramdomString;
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
					foreach($_SESSION['_preparePedido']['listaDetallePedido'][$idColaborador] as $pKey => $pVal)
					{
						if($pVal['idProducto'] == strtoupper($idProducto))
						{
							/*$imagenes = array('nombre_n' => $idProducto.'-'.$ramdomString.'.png',
																'nombre_a' => $imagen->file_src_name,
																'extension' => 'png');*/

							$imagenes = array('nombre_n' => $idProducto.'-'.$ramdomString,
																'nombre_a' => $imagen->file_src_name_body,
																'extension' => 'png');

							$_SESSION['_preparePedido']['listaDetallePedido'][$idColaborador][$pKey]['imagenes'][] = $imagenes;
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
				$idProducto = strtoupper($_POST['idProducto']);
				$idColaborador = $_POST['idColaborador'];
				$nombreArchivo = $_POST['nombreImagen'];
			}
			else
			{
				$idProducto = strtoupper(bmgPrm(4));
				$idColaborador = bmgPrm(5);
				$nombreArchivo = $_POST['fileNames'];
			}

			foreach($_SESSION['_preparePedido']['listaDetallePedido'][$idColaborador] as $pKey => $pVal)
			{
				if($pVal['idProducto'] == $idProducto)
				{
					foreach ($pVal['imagenes'] as $mKey => $mVal)
					{
						if($mVal['nombre_a'].'.'.$mVal['extension'] == $nombreArchivo)
						{
							unset($_SESSION['_preparePedido']['listaDetallePedido'][$idColaborador][$pKey]['imagenes'][$mKey]);
							@unlink(DATA_DIR . DS . 'img' . DS . 'tmp' . DS . $mVal['nombre_n'].'.'.$mVal['extension']/*.'.png'*/);
						}
					}			
				}					
			}
		}

		public function recargarListaImagenes()
		{
			Pedidos_Fe_Wgt_ListaDatosAdicionalesImagenes::render();
		}

		public function cargarArchivo()
		{
			$procesarCarga = TRUE;

			$idProducto = strtolower(bmgPrm(4));
			$idColaborador = bmgPrm(5);

			foreach($_SESSION['_preparePedido']['listaDetallePedido'][$idColaborador] as $pKey => $pVal)
			{
				if($pVal['idProducto'] == $idProducto)
				{
					if(count($pVal['archivos']) >=  PEDIDO_ITEM_NUEVO_NRO_ARCHIVOS)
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

			$archivo = new Upload($_FILES['OA_iptArchivo']);

			if($archivo->uploaded)
			{
				$archivo->file_new_name_body = $idProducto.'_'.$ramdomString;
		  	$archivo->file_new_name_ext = $archivo->file_src_name_ext;
		   	$archivo->process(DATA_DIR.DS.'file'.DS.'tmp');

		   	if ($archivo->processed)
		   	{
					foreach($_SESSION['_preparePedido']['listaDetallePedido'][$idColaborador] as $pKey => $pVal)
					{
						if($pVal['idProducto'] == strtoupper($idProducto))
						{
							/*$archivos = array('nombre_n' => $idProducto.'_'.$ramdomString.'.'.$archivo->file_src_name_ext,
																'nombre_a' => $archivo->file_src_name,
																'extension' => $archivo->file_src_name_ext);*/

							$archivos = array('nombre_n' => $idProducto.'_'.$ramdomString,
																'nombre_a' => $archivo->file_src_name_body,
																'extension' => $archivo->file_src_name_ext);

							$_SESSION['_preparePedido']['listaDetallePedido'][$idColaborador][$pKey]['archivos'][] = $archivos;
						}					
					}

			    $archivo->Clean();
			  }
			}
		}

		public function eliminarArchivo()
		{
			if(isset($_POST['method']) && $_POST['method'] == 'p')
			{
				$idProducto = strtoupper($_POST['idProducto']);
				$idColaborador = $_POST['idColaborador'];
				$nombreArchivo = $_POST['nombreArchivo'];
			}
			else
			{
				$idProducto = strtoupper(bmgPrm(4));
				$idColaborador = bmgPrm(5);
				$nombreArchivo = $_POST['fileNames'];
			}

			foreach($_SESSION['_preparePedido']['listaDetallePedido'][$idColaborador] as $pKey => $pVal)
			{
				if($pVal['idProducto'] == $idProducto)
				{
					foreach ($pVal['archivos'] as $mKey => $mVal)
					{
						if($mVal['nombre_n'].'.'.$mVal['extension'] == $nombreArchivo)
						{
							unset($_SESSION['_preparePedido']['listaDetallePedido'][$idColaborador][$pKey]['archivos'][$mKey]);
							@unlink(DATA_DIR.DS.'file'.DS.'tmp'.DS.$mVal['nombre_n'].'.'.$mVal['extension']);
						}
					}
				}					
			}
		}

		public function recargarListaArchivos()
		{
			Pedidos_Fe_Wgt_ListaDatosAdicionalesArchivos::render();
		}

		public function guardarDatosAdicionales()
		{
			header('Content-Type: application/json');

			if($_POST['idProducto'] != '' && $_POST['idColaborador'] != '')
			{
				foreach($_SESSION['_preparePedido']['listaDetallePedido'][$_POST['idColaborador']] as $pKey => $pVal)
				{
					if($pVal['idProducto'] == $_POST['idProducto'])
					{
						$_SESSION['_preparePedido']['listaDetallePedido'][$_POST['idColaborador']][$pKey]['especificaciones'] = $_POST['OA_iptDatosEspecificos'];				
					}					
				}
			}

			$response = array('status' => 2);
			echo json_encode($response);
			exit();
		}

		public function getListaOptionsPersonaEmpresaOrganizaciones()
		{
			Main_Fe_Wgt_ListaOptionsPersonaEmpresaOrganizaciones::render();
		}
	}