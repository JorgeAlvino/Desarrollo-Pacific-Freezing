<?php
	
	//Entidad de DB:Webapp Table:ws_pedido_detalle

	class Pedidos_Ds_PedidoDetalle extends Fw_Ds_Ds
	{
		private $tableName = 'ws_pedido_detalle';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getPedidoProductos($idPedido = '', $idPedidoDetalles = '')
		{
			$sql = new Fw_Ds_Select();

			$tblPedido = new Pedidos_Ds_Pedido();
			$tblPedidoDetalleAdicional = new Pedidos_Ds_PedidoDetalleAdicional();

			$rsPedido = $tblPedido->getRow(array('ped_id' => $idPedido));

			//$rsPedidoDetalle = $this->getAll(array('pdd_ped_id' => $idPedido, 'pdd_eliminado' => 0));

			$sql->select()
					->from(array('pd' => TBL_PEDIDO_DETALLE))
					->joinLeft(array('ps' => TBL_PERSONA), 'pd.pdd_prs_id = ps.prs_id', array('prs_apellido_paterno', 'prs_apellido_materno', 'prs_nombres'))
					->where('pdd_ped_id = ?', $idPedido)
					->where('pdd_eliminado = ?', 0)
					->order('prs_apellido_paterno ASC, prs_apellido_materno ASC, prs_nombres ASC');
					
			if($idPedidoDetalles != ''){
				
				$sql->where('pd.pdd_id in ('.implode(', ',$idPedidoDetalles).')',array(),false);
			}

			$sql->prepare();

			$rsPedidoDetalle = $sql->fetchAll();
			
			

			$rsFormated = array();

			if($rsPedidoDetalle !== FALSE)
			{
				
				foreach($rsPedidoDetalle as $itemDetalle)
				{
					if($itemDetalle['pdd_ecc_id'] != '')
					{
						$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

						$rsCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($itemDetalle['pdd_ecc_id']);

						if($rsCentroCosto === FALSE)
						{
							$rsCentroCosto = array('id' => '---', 'codigo' => '---', 'descripcion' => '---');
						}
					}
					else
					{
						$rsCentroCosto = array('id' => '---', 'codigo' => '---', 'descripcion' => '---');
					}
					
					if($itemDetalle['pdd_art_id'] == 0)
					{
						$rsCountDetalleAdicional = $tblPedidoDetalleAdicional->existeAdicional($itemDetalle['pdd_id']);

						if($rsCountDetalleAdicional !== FALSE)
						{
							$itemDatosAdicionales = 1;
						}
						else
						{
							$itemDatosAdicionales = 0;
						}

						//cuando ya asignaron el nuevo codigo para el producto nuevo
						$rsFormatedNuevo = '';

						if($itemDetalle['pdd_art_id_asignado'] > 0)
						{
							$sql = new Fw_Ds_Select();

							$sql->select()
									->from(array('ar' => TBL_ARTICULO), array('art_id', 'art_codigo', 'art_nombre', 'art_fiscalizado'))
									->joinLeft(array('ae' => TBL_ARTICULO_EMPRESA), 'ar.art_id = ae.are_art_id', array('are_id', 'are_alias'))
									->joinLeft(array('at' => TBL_ARTICULO_STOCK), 'ar.art_id = at.ars_art_id', array('ars_disponible', 'ars_precio', 'ars_ultimo'))
									->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))
									->where('are_emp_id = :are_emp_id', array('are_emp_id' => (int)$rsPedido['ped_emp_id_destino']), TRUE)
									->where('art_id = :art_id', array('art_id' => (int)$itemDetalle['pdd_art_id_asignado']), TRUE)
									->where('ars_emp_id = :ars_emp_id', array('ars_emp_id' => (int)$rsPedido['ped_emp_id_destino']), TRUE)
									->where('ars_emo_id = :ars_emo_id', array('ars_emo_id' => (int)$rsPedido['ped_emo_id_destino']), TRUE);
							
							$sql->prepare();

							$rsPedidoProductos = $sql->fetchRow();

							if($rsPedidoProductos !== FALSE)
							{
								if($itemDetalle['pdd_es_reposicion'] == 1)
								{
									$atender = $itemDetalle['pdd_cantidad'] - $itemDetalle['pdd_cantidad_atendido'];
								}
								else
								{
									if($rsPedidoProductos['ars_disponible'] >= ($itemDetalle['pdd_cantidad'] - $itemDetalle['pdd_cantidad_atendido']))
									{
										$atender = $itemDetalle['pdd_cantidad'] - $itemDetalle['pdd_cantidad_atendido'];
									}
									else
									{
										$atender = $rsPedidoProductos['ars_disponible'];
									}
								}
								
								$rsFormatedNuevo = array('det_id' => $itemDetalle['pdd_id'],
																			'det_emp_id_origen' => $itemDetalle['pdd_emp_id_origen'],
																			'det_emo_id_origen' => $itemDetalle['pdd_emo_id_origen'],
																			'det_ema_id_origen' => $itemDetalle['pdd_ema_id_origen'],
																			'det_emp_id_destino' => $itemDetalle['pdd_emp_id_destino'],
																			'det_emo_id_destino' => $itemDetalle['pdd_emo_id_destino'],
																			'det_persona_id' => $itemDetalle['pdd_prs_id'],
																			'det_descontar' => $itemDetalle['pdd_descontar'],
																			'det_descontar_format' => $itemDetalle['pdd_descontar'] == 0 ? 'No':'Si',
																			'det_nro_cuota' => $itemDetalle['pdd_nro_cuota'],
																			'det_articulo_id' => $itemDetalle['pdd_art_id'],
																			'det_articulo_nombre' => ucwords(mb_strtolower($itemDetalle['pdd_art_nombre'])),
																			'det_cantidad' => $itemDetalle['pdd_cantidad'],
																			'det_fecha_registro' => $itemDetalle['pdd_fecha_registro'],
																			'det_hora_registro'=> $itemDetalle['pdd_hora_registro'],
																			'det_es_requerimiento' => $itemDetalle['pdd_es_requerimiento'],
																			'det_es_nuevo' => $itemDetalle['pdd_es_nuevo'],
																			'det_cantidad_requerimiento' => $itemDetalle['pdd_cantidad_requerimiento'],
																			'det_estado' => $itemDetalle['pdd_estado'],
																			'det_comentario' => $itemDetalle['pdd_comentario'],
																			'articulo_codigo' => $rsPedidoProductos['art_codigo'],
																			'articulo_nombre' => ucwords(mb_strtolower($rsPedidoProductos['are_alias'] != '' ? $rsPedidoProductos['are_alias'] : $rsPedidoProductos['art_nombre'])),
																			'articulo_disponible' => $rsPedidoProductos['ars_disponible'],
																			'articulo_precio' => $rsPedidoProductos['ars_precio'],
																			'articulo_medida' => $rsPedidoProductos['unm_nombre'],
																			'articulo_fiscalizado' => $rsPedidoProductos['art_fiscalizado'],
																			'det_atender' => bmgToDecimal($atender, 4),
																			'det_atendido' => $itemDetalle['pdd_cantidad_atendido'],
																			'det_cc_id' => $rsCentroCosto['id'],
																			'det_cc_codigo' => $rsCentroCosto['codigo'],
																			'det_cc_descripcion' => $rsCentroCosto['descripcion'],
																			'det_es_reposicion' => $itemDetalle['pdd_es_reposicion'],
																			'det_tipo_item' => $itemDetalle['pdd_tipo_item'],
																			'det_cantidad_devolucion' => $itemDetalle['pdd_cantidad_devolucion']
																			);
							}
						}

						$rsFormated[] = array('det_id' => $itemDetalle['pdd_id'],
																		'det_emp_id_origen' => $itemDetalle['pdd_emp_id_origen'],
																		'det_emo_id_origen' => $itemDetalle['pdd_emo_id_origen'],
																		'det_ema_id_origen' => $itemDetalle['pdd_ema_id_origen'],
																		'det_emp_id_destino' => $itemDetalle['pdd_emp_id_destino'],
																		'det_emo_id_destino' => $itemDetalle['pdd_emo_id_destino'],
																		'det_persona_id' => $itemDetalle['pdd_prs_id'],
																		'det_descontar' => $itemDetalle['pdd_descontar'],
																		'det_descontar_format' => $itemDetalle['pdd_descontar'] == 0 ? 'No':'Si',
																		'det_nro_cuota' => $itemDetalle['pdd_nro_cuota'],
																		'det_articulo_id' => $itemDetalle['pdd_art_id'],
																		'det_articulo_nombre' => ucwords(mb_strtolower($itemDetalle['pdd_art_nombre'])),
																		'det_cantidad' => $itemDetalle['pdd_cantidad'],
																		'det_fecha_registro' => $itemDetalle['pdd_fecha_registro'],
																		'det_hora_registro'=> $itemDetalle['pdd_hora_registro'],
																		'det_es_requerimiento' => $itemDetalle['pdd_es_requerimiento'],
																		'det_es_nuevo' => $itemDetalle['pdd_es_nuevo'],
																		'det_cantidad_requerimiento' => $itemDetalle['pdd_cantidad_requerimiento'],
																		'det_estado' => $itemDetalle['pdd_estado'],
																		'det_comentario' => $itemDetalle['pdd_comentario'],
																		'articulo_codigo' => '---',
																		'articulo_nombre' => ucwords(mb_strtolower($itemDetalle['pdd_art_nombre'])),
																		'articulo_disponible' => '---',
																		'articulo_precio' => '---',
																		'articulo_medida' => '---',
																		'det_atender' => '0.0000',
																		'det_atendido' => '0.0000',
																		'det_cc_id' => $rsCentroCosto['id'],
																		'det_cc_codigo' => $rsCentroCosto['codigo'],
																		'det_cc_descripcion' => $rsCentroCosto['descripcion'],
																		'det_dato_adicional' => $itemDatosAdicionales,
																		'det_es_reposicion' => $itemDetalle['pdd_es_reposicion'],
																		'det_tipo_item' => $itemDetalle['pdd_tipo_item'],
																		'det_format_nuevo' => $rsFormatedNuevo
																		);
					}
					else
					{
						
						//Agregado por Carlos Rivera para corregir el problema de articulos duplicados
						//hasta el if es mío
	                	//Solución retroactiva
	                	
	                	//Obtener el código de ese artículo
	                	$sqlCodigoArticulo = new Fw_Ds_Select();
	                	$sqlCodigoArticulo->select()
	                		->from(array('ar' => TBL_ARTICULO), array('art_codigo'))
	                		->where('art_id = :art_id', array('art_id' => $itemDetalle['pdd_art_id']), TRUE);
	                	$sqlCodigoArticulo->prepare();
	                	$codigoArticulo = $sqlCodigoArticulo->fetchRow();
	                	$codigoArticulo = $codigoArticulo['art_codigo'];
	                	
	                	$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
						$idAlmacen = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];

						unset($output);
						//echo 'php -f '. DOC_ROOT . DS . 'crud' . DS . "crudSincronizarArticulo.php ".$_POST['codigoArticulo'] . " " . $idEmpresa . " " . $idAlmacen; exit();
						exec('php -f ' . DOC_ROOT . DS . 'crud' . DS . "crudSincronizarArticulo.php " . $codigoArticulo . " " . $idEmpresa . " " . $idAlmacen, $output, $status);

						$response = json_decode($output[1]);

						$tblArticuloEmpresa = new Articulos_Ds_ArticuloEmpresa();

						if ($response->status == 2) {
							//$rsArticulo = $tblArticuloEmpresa->getProductosStockAlamacenesPorId($response->articulo_id, $idEmpresa);
							//var_dump($rsArticulo);
			
							$articulo = $tblArticuloEmpresa->getValidStockNuevo($codigoArticulo,$response->articulo_id);
						}
	                	
	                	$sqlIgnorar = new Fw_Ds_Select();
	                	$sqlIgnorar->select()
	                		->from(array('ar' => TBL_ARTICULO), array('art_id', 'art_estado'))
	                		->where('art_codigo = :art_codigo', array('art_codigo' => $codigoArticulo), TRUE)
	                		->where('art_estado = :art_estado', array('art_estado' => 1), TRUE);
	                	$sqlIgnorar->prepare();
	                	$rsIgnorar = $sqlIgnorar->fetchAll();
	                	
	                	if (count($rsIgnorar) == 1) {
		                	//Obtener el id del artículo activo art_estado = 1
		                	$sqlIdArticulo = new Fw_Ds_Select();
		                	$sqlIdArticulo->select()
		                		->from(array('ar' => TBL_ARTICULO), array('art_id', 'art_estado'))
		                		->where('art_codigo = :art_codigo', array('art_codigo' => $codigoArticulo), TRUE)
		                		->where('art_estado = :art_estado', array('art_estado' => 1), TRUE);
		                	$sqlIdArticulo->prepare();
		                	$rsIdArticulo = $sqlIdArticulo->fetchRow();
		                	$rsIdArticulo = $rsIdArticulo['art_id'];
		                	
		                	//Verificar si el id del articulo en el detalle es el que está activo o no
		                	if ($itemDetalle['pdd_art_id'] != $rsIdArticulo) {
		                		$itemDetalle['pdd_art_id'] = $rsIdArticulo;
		                		R::update(TBL_PEDIDO_DETALLE, ['pdd_art_id' => $itemDetalle['pdd_art_id']], 'pdd_id', $itemDetalle['pdd_id']);
		                	} else {
		                			
		                	}
	                	}
	                	
						
						$sql = new Fw_Ds_Select();

						$sql->select()
								->from(array('ar' => TBL_ARTICULO), array('art_id', 'art_codigo', 'art_nombre', 'art_fiscalizado'))
								->joinLeft(array('ae' => TBL_ARTICULO_EMPRESA), 'ar.art_id = ae.are_art_id', array('are_id', 'are_alias'))
								->joinLeft(array('at' => TBL_ARTICULO_STOCK), 'ar.art_id = at.ars_art_id', array('ars_disponible', 'ars_precio', 'ars_ultimo'))
								->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))
								->where('are_emp_id = :are_emp_id', array('are_emp_id' => (int)$rsPedido['ped_emp_id_destino']), TRUE)
								->where('art_id = :art_id', array('art_id' => (int)$itemDetalle['pdd_art_id']), TRUE)
								->where('ars_emp_id = :ars_emp_id', array('ars_emp_id' => (int)$rsPedido['ped_emp_id_destino']), TRUE)
								->where('ars_emo_id = :ars_emo_id', array('ars_emo_id' => (int)$rsPedido['ped_emo_id_destino']), TRUE);
						
						$sql->prepare();

						$rsPedidoProductos = $sql->fetchRow();

						if($rsPedidoProductos !== FALSE)
						{
							if($itemDetalle['pdd_es_reposicion'] == 1)
							{
								$atender = $itemDetalle['pdd_cantidad'] - $itemDetalle['pdd_cantidad_atendido'];
							}
							else
							{
								if($rsPedidoProductos['ars_disponible'] >= ($itemDetalle['pdd_cantidad'] - $itemDetalle['pdd_cantidad_atendido']))
								{
									$atender = $itemDetalle['pdd_cantidad'] - $itemDetalle['pdd_cantidad_atendido'];
								}
								else
								{
									$atender = $rsPedidoProductos['ars_disponible'];
								}
							}
							
							$rsFormated[] = array('det_id' => $itemDetalle['pdd_id'],
																		'det_emp_id_origen' => $itemDetalle['pdd_emp_id_origen'],
																		'det_emo_id_origen' => $itemDetalle['pdd_emo_id_origen'],
																		'det_ema_id_origen' => $itemDetalle['pdd_ema_id_origen'],
																		'det_emp_id_destino' => $itemDetalle['pdd_emp_id_destino'],
																		'det_emo_id_destino' => $itemDetalle['pdd_emo_id_destino'],
																		'det_persona_id' => $itemDetalle['pdd_prs_id'],
																		'det_descontar' => $itemDetalle['pdd_descontar'],
																		'det_descontar_format' => $itemDetalle['pdd_descontar'] == 0 ? 'No':'Si',
																		'det_nro_cuota' => $itemDetalle['pdd_nro_cuota'],
																		'det_articulo_id' => $itemDetalle['pdd_art_id'],
																		'det_articulo_nombre' => ucwords(mb_strtolower($itemDetalle['pdd_art_nombre'])),
																		'det_cantidad' => $itemDetalle['pdd_cantidad'],
																		'det_fecha_registro' => $itemDetalle['pdd_fecha_registro'],
																		'det_hora_registro'=> $itemDetalle['pdd_hora_registro'],
																		'det_es_requerimiento' => $itemDetalle['pdd_es_requerimiento'],
																		'det_es_nuevo' => $itemDetalle['pdd_es_nuevo'],
																		'det_cantidad_requerimiento' => $itemDetalle['pdd_cantidad_requerimiento'],
																		'det_estado' => $itemDetalle['pdd_estado'],
																		'det_comentario' => $itemDetalle['pdd_comentario'],
																		'articulo_codigo' => $rsPedidoProductos['art_codigo'],
																		'articulo_nombre' => ucwords(mb_strtolower($rsPedidoProductos['are_alias'] != '' ? $rsPedidoProductos['are_alias'] : $rsPedidoProductos['art_nombre'])),
																		'articulo_disponible' => $rsPedidoProductos['ars_disponible'],
																		'articulo_precio' => $rsPedidoProductos['ars_precio'],
																		'articulo_medida' => $rsPedidoProductos['unm_nombre'],
																		'articulo_fiscalizado' => $rsPedidoProductos['art_fiscalizado'],
																		'det_atender' => bmgToDecimal($atender, 4),
																		'det_atendido' => $itemDetalle['pdd_cantidad_atendido'],
																		'det_cc_id' => $rsCentroCosto['id'],
																		'det_cc_codigo' => $rsCentroCosto['codigo'],
																		'det_cc_descripcion' => $rsCentroCosto['descripcion'],
																		'det_es_reposicion' => $itemDetalle['pdd_es_reposicion'],
																		'det_tipo_item' => $itemDetalle['pdd_tipo_item'],
																		'det_cantidad_devolucion' => $itemDetalle['pdd_cantidad_devolucion']
																		);
							
						}
					}
				}
			}

			return $rsFormated;
		}

		public function existeItemPedido($datos = [])
		{
			if(is_array($datos))
			{
				$datosConsulta = array('pdd_ped_id' => $datos['idPedido'],
															 'pdd_prs_id' => $datos['idColaborador'],
															 'pdd_art_id' => $datos['idProducto'],
															 'pdd_ecc_id' => $datos['idCentroCosto']);

				$rsDatos = $this->getRow($datosConsulta);

				if(is_array($rsDatos))
				{
					return TRUE;
				}
			}

			return FALSE;
		}

		public function updateCantidadDescuentoCuota($idPedidoDetalle = '', $arrayDatos = [])
		{
			if(is_array($arrayDatos))
			{
				$datosUpdate = array('pdd_art_nombre' => $arrayDatos['nombreProducto'],
														 'pdd_cantidad' => $arrayDatos['cantidad'],
														 'pdd_descontar' => $arrayDatos['descontar'],
														 'pdd_nro_cuota' => $arrayDatos['nroCuota'],
														 'pdd_es_requerimiento' => $arrayDatos['requerimiento'],
														 'pdd_cantidad_requerimiento' => $arrayDatos['cantidadRequerimiento'],
														 'pdd_ecc_id' => $arrayDatos['centroCostoId'],
														 'pdd_ecc_codigo' => $arrayDatos['centroCostoCodigo'],
														 'pdd_comentario' => $arrayDatos['comentario']);

				$respuesta = $this->update($datosUpdate, array('conditions' => 'pdd_id = ?', 'bind' => array($idPedidoDetalle)));

				if($respuesta)
				{
					//registro sucesos
					global $scs;
					/*registrar suceso*/ //ojo con los datos de empresa y almacen
					$scs->registrarSuceso(PROC_PEDIDO_ITEM, $idPedidoDetalle, HITO_PEDIDO_ITEM_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], $datosUpdate);
				}

				return $respuesta;
			}

			return FALSE;
		}

		public function updateTipoPedido($idPedido = '', $idTipo = '')
		{
			if($idPedido != '' && $idTipo != '')
			{
				return $this->update(array('pdd_tipo' => $idTipo), array('conditions' => 'pdd_ped_id = ?', 'bind' => array($idPedido)));
			}
				
			return false;
		}

		public function deletePedidoDetalle($idPedidoDetalle = '')
		{
			if($idPedidoDetalle != '')
			{
				$this->update(array('pdd_eliminado' => 1), array('conditions' => 'pdd_id = ?', 'bind' => array($idPedidoDetalle)));

				$rsPedidoDetalle = $this->getRow(array('pdd_id' => $idPedidoDetalle));

				if($rsPedidoDetalle !== FALSE)
				{
					$tblPedidoDetallePersonaDescuento = new Pedidos_Ds_PedidoDetallePersonaDescuento();

					$tblPedidoDetallePersonaDescuento->anularListaDescuentos($rsPedidoDetalle['pdd_ped_id'], $rsPedidoDetalle['pdd_id'], $rsPedidoDetalle['pdd_prs_id']);
				}

				//registro sucesos
				global $scs;
				/*registrar suceso*/ //ojo con los datos de empresa y almacen
				$scs->registrarSuceso(PROC_PEDIDO_ITEM, $idPedidoDetalle, HITO_PEDIDO_ITEM_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
					
			}
		}

		// Verificar cuanto stock esta en el detalle del pedido
		public function StockReservado($idArticulo = '', $idEmpresa = '', $idOrganizacion = '')
		{
			if($idArticulo != '' && $idEmpresa != '' && $idOrganizacion)
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('pd' => $this->tableName), array('cantidad' => 'SUM(pdd_cantidad - pdd_cantidad_atendido)'))
						->where('pdd_emp_id_destino = ?', $idEmpresa)
						->where('pdd_emo_id_destino = ?', $idOrganizacion)
						->where('pdd_art_id = ?', $idArticulo)
						->where('pdd_eliminado = ?', 0)
						->where('pdd_es_reposicion = ?', 0) // cuando es reposción tiene 1
						->where('pdd_estado < ?', 4);

				$sql->prepare();

				$rsStockReservado = $sql->fetchRow();

				if($rsStockReservado['cantidad'] != '')
				{
					return $rsStockReservado['cantidad'];
				}
				else
				{
					return 0;
				}
			}

			return 0;
		}

		//atencion
		public function getPedidoDetalleItemIdAtencion($idItem = '')
		{
			if($idItem != '')
			{
				$rsPedidoDetalle = $this->getRow(array('pdd_id' => $idItem));

				return $rsPedidoDetalle;
			}

			return FALSE;
		}

		public function vefificarItemsAtendidos($idPedido = '')
		{
			if($idPedido != '')
			{
				$nroItemsAtendidos = 0;

				$rsPedidoDetalle = $this->getAll(array('pdd_ped_id' => $idPedido, 'pdd_eliminado' => 0));

				if($rsPedidoDetalle !== FALSE)
				{
					foreach ($rsPedidoDetalle as $item)
					{
						if($item['pdd_estado'] == 4) //si no esta como atendido devuelve false;
						{
							$nroItemsAtendidos++;
						}
					}

					if(count($rsPedidoDetalle) == $nroItemsAtendidos)
					{
						return TRUE;
					}
				}
			}

			return FALSE;
		}

		//requerimientos

		public function getListadoRepositorio()
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('pdd' => $this->tableName))
					->where('pdd_es_requerimiento = :requerimiento', array('requerimiento' => 1), TRUE)
					->where('pdd_eliminado = :eliminado', array('eliminado' => 0), TRUE)
					->where('pdd_estado_requerimiento <= :estado_requerimiento', array('estado_requerimiento' => 1), TRUE)
					->where('pdd_estado > :estado1 AND pdd_estado < :estado2', array('estado1' => 1, 'estado2' => 4), TRUE);

			if($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'] != '')
			{
				$sql->where('pdd.pdd_emp_id_destino = :pdd_emp_id_destino', array('pdd_emp_id_destino' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']), TRUE);
			}

			$sql->order('pdd.pdd_tipo DESC');
			//echo $sql->query();
			//$rsPedidoDetalle = $this->getAll(array('pdd_es_requerimiento' => 1, 'pdd_eliminado' => 0));
			$sql->prepare();

			$rsPedidoDetalle = $sql->fetchAll();

			$rsFormated = array();

			if($rsPedidoDetalle !== FALSE)
			{
				foreach($rsPedidoDetalle as $itemDetalle)
				{
					if($itemDetalle['pdd_ecc_id'] != '')
					{
						$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

						$rsCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($itemDetalle['pdd_ecc_id']);

						if($rsCentroCosto === FALSE)
						{
							$rsCentroCosto = array('id' => '---', 'codigo' => '---', 'descripcion' => '---');
						}
					}
					else
					{
						$rsCentroCosto = array('id' => '---', 'codigo' => '---', 'descripcion' => '---');
					}

					if($itemDetalle['pdd_art_id'] == 0)
					{
						$rsFormated[] = array('det_id' => $itemDetalle['pdd_id'],
																	'det_id_pedido' => $itemDetalle['pdd_ped_id'],
																	'det_emp_id_origen' => $itemDetalle['pdd_emp_id_origen'],
																	'det_emo_id_origen' => $itemDetalle['pdd_emo_id_origen'],
																	'det_ema_id_origen' => $itemDetalle['pdd_ema_id_origen'],
																	'det_emp_id_destino' => $itemDetalle['pdd_emp_id_destino'],
																	'det_emo_id_destino' => $itemDetalle['pdd_emo_id_destino'],
																	'det_persona_id' => $itemDetalle['pdd_prs_id'],
																	'det_descontar' => $itemDetalle['pdd_descontar'],
																	'det_descontar_format' => $itemDetalle['pdd_descontar'] == 0 ? 'No':'Si',
																	'det_nro_cuota' => $itemDetalle['pdd_nro_cuota'],
																	'det_articulo_id' => $itemDetalle['pdd_art_id'],
																	'det_articulo_nombre' => ucwords(mb_strtolower($itemDetalle['pdd_art_nombre'])),
																	'det_cantidad' => $itemDetalle['pdd_cantidad'],
																	'det_fecha_registro' => $itemDetalle['pdd_fecha_registro'],
																	'det_hora_registro'=> $itemDetalle['pdd_hora_registro'],
																	'det_es_requerimiento' => $itemDetalle['pdd_es_requerimiento'],
																	'det_es_nuevo' => $itemDetalle['pdd_es_nuevo'],
																	'det_cantidad_requerimiento' => $itemDetalle['pdd_cantidad_requerimiento'],
																	'det_estado' => $itemDetalle['pdd_estado'],
																	'det_comentario' => $itemDetalle['pdd_comentario'],
																	'articulo_codigo' => '---',
																	'articulo_nombre' => ucwords(mb_strtolower($itemDetalle['pdd_art_nombre'])),
																	'articulo_disponible' => '---',
																	'articulo_precio' => '---',
																	'articulo_medida' => '---',
																	'det_atender' => '0.0000',
																	'det_cc_id' => $rsCentroCosto['id'],
																	'det_cc_codigo' => $rsCentroCosto['codigo'],
																	'det_cc_descripcion' => $rsCentroCosto['descripcion'],
																	'det_tipo_pedido' => $itemDetalle['pdd_tipo']
																	);
					}
					else
					{
						$sql = new Fw_Ds_Select();

						$sql->select()
								->from(array('ar' => TBL_ARTICULO), array('art_id', 'art_codigo', 'art_nombre'))					
								->joinLeft(array('at' => TBL_ARTICULO_STOCK), 'ar.art_id = at.ars_art_id', array('ars_disponible', 'ars_precio', 'ars_ultimo'))
								->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))
								->where('art_id = :art_id', array('art_id' => (int)$itemDetalle['pdd_art_id']), TRUE)
								->where('ars_emp_id = :ars_emp_id', array('ars_emp_id' => (int)$itemDetalle['pdd_emp_id_destino']), TRUE)
								->where('ars_emo_id = :ars_emo_id', array('ars_emo_id' => (int)$itemDetalle['pdd_emo_id_destino']), TRUE);
						
						$sql->prepare();

						$rsPedidoProductos = $sql->fetchRow();

						if($rsPedidoProductos !== FALSE)
						{

							if($rsPedidoProductos['ars_disponible'] >= $itemDetalle['pdd_cantidad'])
							{
								$atender = $itemDetalle['pdd_cantidad'];
							}
							else
							{
								$atender = $rsPedidoProductos['ars_disponible'];
							}
							
							$rsFormated[] = array('det_id' => $itemDetalle['pdd_id'],
																		'det_id_pedido' => $itemDetalle['pdd_ped_id'],
																		'det_emp_id_origen' => $itemDetalle['pdd_emp_id_origen'],
																		'det_emo_id_origen' => $itemDetalle['pdd_emo_id_origen'],
																		'det_ema_id_origen' => $itemDetalle['pdd_ema_id_origen'],
																		'det_emp_id_destino' => $itemDetalle['pdd_emp_id_destino'],
																		'det_emo_id_destino' => $itemDetalle['pdd_emo_id_destino'],
																		'det_persona_id' => $itemDetalle['pdd_prs_id'],
																		'det_descontar' => $itemDetalle['pdd_descontar'],
																		'det_descontar_format' => $itemDetalle['pdd_descontar'] == 0 ? 'No':'Si',
																		'det_nro_cuota' => $itemDetalle['pdd_nro_cuota'],
																		'det_articulo_id' => $itemDetalle['pdd_art_id'],
																		'det_articulo_nombre' => ucwords(mb_strtolower($itemDetalle['pdd_art_nombre'])),
																		'det_cantidad' => $itemDetalle['pdd_cantidad'],
																		'det_fecha_registro' => $itemDetalle['pdd_fecha_registro'],
																		'det_hora_registro'=> $itemDetalle['pdd_hora_registro'],
																		'det_es_requerimiento' => $itemDetalle['pdd_es_requerimiento'],
																		'det_es_nuevo' => $itemDetalle['pdd_es_nuevo'],
																		'det_cantidad_requerimiento' => $itemDetalle['pdd_cantidad_requerimiento'],
																		'det_estado' => $itemDetalle['pdd_estado'],
																		'det_comentario' => $itemDetalle['pdd_comentario'],
																		'articulo_codigo' => $rsPedidoProductos['art_codigo'],
																		'articulo_nombre' => ucwords(mb_strtolower($rsPedidoProductos['art_nombre'])),
																		'articulo_disponible' => $rsPedidoProductos['ars_disponible'],
																		'articulo_precio' => $rsPedidoProductos['ars_precio'],
																		'articulo_medida' => $rsPedidoProductos['unm_nombre'],
																		'det_atender' => $atender,
																		'det_cc_id' => $rsCentroCosto['id'],
																		'det_cc_codigo' => $rsCentroCosto['codigo'],
																		'det_cc_descripcion' => $rsCentroCosto['descripcion'],
																		'det_tipo_pedido' => $itemDetalle['pdd_tipo']
																		);
							
						}
					}
				}
			}

			return $rsFormated;
		}

		public function getListaRepositorioPorEmpresa($idEmpresa = '')
		{
			if($idEmpresa != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('pdd' => $this->tableName))
						->where('pdd_es_requerimiento = :requerimiento', array('requerimiento' => 1), TRUE)
						->where('pdd_eliminado = :eliminado', array('eliminado' => 0), TRUE)
						->where('pdd_estado_requerimiento <= :estado_requerimiento', array('estado_requerimiento' => 1), TRUE)
						->where('pdd_estado > :estado1 AND pdd_estado < :estado2', array('estado1' => 1, 'estado2' => 4), TRUE)
						->where('pdd.pdd_emp_id_destino = :pdd_emp_id_destino', array('pdd_emp_id_destino' => $idEmpresa), TRUE);
				
				$sql->prepare();
				//echo $sql->query();
				$rsPedidoDetalle = $sql->fetchAll();

				if(count($rsPedidoDetalle) > 0)
				{
					return $rsPedidoDetalle;
				}
				else
				{
					return FALSE;
				}

			}

			return FALSE;
		}

		public function getPedidoDetalleProductoEmpresaAlmacen($idPedidoDetalle = '')
		{
			if($idPedidoDetalle != '')
			{
				$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
				$tblEmpresa = new Empresas_Ds_Empresa();
				$tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();				

				$rsPedidoDetalle = $tblPedidoDetalle->getRow(['pdd_id' => $idPedidoDetalle]);

				if($rsPedidoDetalle !== FALSE)
				{
					$listadoStocksAlmacenes = array();

					$sql = new Fw_Ds_Select();

					$sql->select()
							->from(array('ar' => TBL_ARTICULO), array('art_id', 'art_codigo', 'art_nombre'))
							->joinLeft(array('ae' => TBL_ARTICULO_EMPRESA), 'ar.art_id = ae.are_art_id', array('are_id', 'are_alias'))
							->joinLeft(array('at' => TBL_ARTICULO_STOCK), 'ar.art_id = at.ars_art_id', array('ars_disponible', 'ars_precio', 'ars_ultimo'))
							->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))
							->where('are_emp_id = :are_emp_id', array('are_emp_id' => (int)$rsPedidoDetalle['pdd_emp_id_destino']), TRUE)
							->where('art_id = :art_id', array('art_id' => (int)$rsPedidoDetalle['pdd_art_id']), TRUE)
							->where('ars_emp_id = :ars_emp_id', array('ars_emp_id' => (int)$rsPedidoDetalle['pdd_emp_id_destino']), TRUE)
							->where('ars_emo_id = :ars_emo_id', array('ars_emo_id' => (int)$rsPedidoDetalle['pdd_emo_id_destino']), TRUE);

					$sql->prepare();
					//echo $sql->query();
					$rsPedidoDetalleProducto = $sql->fetchRow();

					if($rsPedidoDetalleProducto !== FALSE)
					{

						$listadoStocksAlmacenes['codigo'] = $rsPedidoDetalleProducto['art_codigo'];
						$listadoStocksAlmacenes['articulo'] = $rsPedidoDetalleProducto['are_alias'] != '' ? $rsPedidoDetalleProducto['are_alias'] : $rsPedidoDetalleProducto['art_nombre'];
						
						$rsEmpresa = $tblEmpresa->getRow(array('emp_id' => $rsPedidoDetalle['pdd_emp_id_destino']));

						if($rsEmpresa !== FALSE)
						{
							$empresa = $rsEmpresa['emp_nombre'];
						}

						$rsEmpresaOrganizacion = $tblEmpresaOrganizacion->getRow(array('emo_id' => $rsPedidoDetalle['pdd_emo_id_destino']));

						if($rsEmpresaOrganizacion !== FALSE)
						{
							$organizacion = $rsEmpresaOrganizacion['emo_organizacion'];
						}

						$listadoStocksAlmacenes['almacen_actual'][] = array('empresa' => $empresa,
																													 			'organizacion' => $organizacion,
																													 			'unidad_medida' => $rsPedidoDetalleProducto['unm_nombre'],
																													 			'precio' => $rsPedidoDetalleProducto['ars_precio'],
																													 			'stock' => $rsPedidoDetalleProducto['ars_disponible']);

						$sql->select()
								->from(array('ae' => TBL_ARTICULO_EMPRESA))
								->joinLeft(array('em' => TBL_EMPRESA), 'ae.are_emp_id = em.emp_id', array('emp_id', 'emp_nombre'))
								->where("are_alias = '' OR are_alias is null", array(), FALSE)
								->where('are_art_id = :are_art_id',array('are_art_id' => $rsPedidoDetalle['pdd_art_id']), TRUE)
								/*->where('are_id <> :are_id', array('are_id' => $rsPedidoDetalleProducto['are_id']), TRUE)*/;

						$sql->prepare();

						$rsArticulosEmpresas = $sql->fetchAll();

						if($rsArticulosEmpresas !== FALSE)
						{
							foreach($rsArticulosEmpresas as $item)
							{
								$sql->select()
										->from(array('at' => TBL_ARTICULO_STOCK), array('ars_disponible', 'ars_precio', 'ars_ultimo'))
										->joinLeft(array('eo' => TBL_EMPRESA_ORGANIZACION), 'at.ars_emo_id = eo.emo_id', array('emo_id', 'emo_organizacion'))
										->where('at.ars_emp_id = ?', $item['emp_id'])
										->where('at.ars_art_id = ?', $item['are_art_id']);

								$sql->prepare();								

								$rsOrganizacionesStock = $sql->fetchAll();
								
								if($rsOrganizacionesStock !== FALSE)
								{
									foreach($rsOrganizacionesStock as $itemStock)
									{
										if($rsPedidoDetalle['pdd_emo_id_destino'] != $itemStock['emo_id'])
										{
											$listadoStocksAlmacenes['almacenes'][] = array('empresa' => $item['emp_nombre'],
																																		 'organizacion' => $itemStock['emo_organizacion'],
																																		 'unidad_medida' => $rsPedidoDetalleProducto['unm_nombre'],
																																		 'precio' => $itemStock['ars_precio'],
																																		 'stock' => $itemStock['ars_disponible']);
										}
									}
								}
							}
						}
					}

					return $listadoStocksAlmacenes;
				}						
			}

			return FALSE;
		}
		
	}