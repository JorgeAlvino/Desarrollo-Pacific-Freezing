<?php
	/* Class que agrupa procesos */

	class Requerimientos_Fe_Svc_ProcesosListadoRequerimientos
	{
		public function listadoRequerimiento()
		{
			
	
			$tblRequerimiento = new Requerimientos_Ds_Requerimiento();

			$rsRequerimientos = $tblRequerimiento->getListadoRequerimientos();

			$listaRequerimientos = array();

			if(count($rsRequerimientos) > 0)
			{
				foreach($rsRequerimientos as $item)
				{
					$fechaRequerimiento = new DateTime($item['req_fecha_registro'] . ' ' . $item['req_hora_registro']);
					$fechaSemanaInicio = new DateTime($item['pds_fecha_inicio']);
					$fechaSemanaFin = new DateTime($item['pds_fecha_fin']);
					$fechaSemanaInicioTrab = new DateTime($item['pds_fecha_inicio_t']);
					$fechaSemanaFinTrab = new DateTime($item['pds_fecha_fin_t']);

					$tool = '<a id="toold'.$item['req_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
				            <i class="material-icons">more_vert</i>
				          </a>
				          <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="toold'.$item['req_id'].'">
				          	<li class="mdl-menu__item"><a class="LR_lnkVerRequerimiento" data-idrequerimiento="'.$item['req_id'].'" href="#requerimientos/ver-requerimiento/'.$item['req_id'].'"><i class="material-icons">assignment</i> <span>Ver Requerimiento</span></a></li>
				          </ul>';

				  if($item['req_estado'] == 0)
				  {
				  	$estado = 'Registrado';
				  }
				  else
				  {
				  	$estado = '';
				  }

				  $listaRequerimientos[] = array('tool' => $tool,
				  																'fecha_registro_format' => $fechaRequerimiento->format('d/m/Y'),
				  																'semana' => 'Semana ' . $item['pds_numero'],
				  																'semana_trabajo' => 'Semana ' . $item['pds_numero_t'],
				  																'semana_inicio' => $fechaSemanaInicioTrab->format('d/m/Y'),
				  																'semana_fin' => $fechaSemanaFinTrab->format('d/m/Y'),
				  																'estado' => $estado);
				}

				$response = array('data' => $listaRequerimientos, 'count' => count($listaRequerimientos));
			}
			else
			{
				$response = array('data' => 0, 'count' => 0);
			}

			echo $_GET['callback'] . '(' . json_encode($response) . ')';
		}

		public function verPedido()
		{
			Pedidos_Fe_Wgt_VerPedidoDetallado::render();
		}

		public function verDatosAdicionales()
		{
			Pedidos_Fe_Wgt_VerDatosAdicionales::render();
		}

		public function verOtrosAlmacenes()
		{
			Requerimientos_Fe_Wgt_VerStockOtrasEmpresasAlmacenes::render();
		}

		public function posponerItem()
		{
			Requerimientos_Fe_Wgt_PosponerItem::render();
		}

		public function asignarCodigo()
		{
			Requerimientos_Fe_Wgt_AsignarCodigo::render();
		}

		public function obtenerProductoCodigo()
		{
			if($_POST['idPedidoDetalle'] == '')
			{
				$error['idPedidoDetalle'] = 'Ingrese el id pedido detalle';
			}

			if($_POST['codigoProducto'] == '')
			{
				$error['codigoProducto'] = 'Ingrese el código del producto';
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
			$sql = new Fw_Ds_Select();

			$rsPedidoDetalle = $tblPedidoDetalle->getRow(array('pdd_id' => $_POST['idPedidoDetalle']));

			if($rsPedidoDetalle !== FALSE)
			{
				/*$sql->select()
						->from(array('ar' => TBL_ARTICULO), array('art_id', 'art_codigo', 'art_nombre'))
						->joinLeft(array('ae' => TBL_ARTICULO_EMPRESA),'ar.art_id = ae.are_art_id', array('are_emp_id', 'are_alias'))
						->jpoi
						->where('ar.art_codigo = ?', $_POST['codigoProducto'])
						->where('ae.are_emp_id = ?', $rsPedidoDetalle['pdd_emp_id_destino'])
						->where('ae.are_');*/

				$sql->select()
										->from(array('ar' => TBL_ARTICULO))
										->joinLeft(array('ae' => TBL_ARTICULO_EMPRESA), 'ar.art_id = ae.are_art_id', array('are_id','are_alias'))
										->joinLeft(array('ac' => TBL_ARTICULO_STOCK), 'ac.ars_art_id = ar.art_id')
										->joinLeft(array('un' => TBL_UNIDAD_MEDIDA), 'ar.art_unm_id = un.unm_id', array('unm_id', 'unm_nombre'))
										->joinLeft(array('mo' => TBL_MONEDA), 'ar.art_mon_id = mo.mon_id', array('mon_id', 'mon_nombre'))
										->where('are_emp_id = ?', $rsPedidoDetalle['pdd_emp_id_destino'])
										->where('ars_emp_id = ?', $rsPedidoDetalle['pdd_emp_id_destino'])
										->where('ars_emo_id = ?', $rsPedidoDetalle['pdd_emo_id_destino'])
										->where('ars_art_codigo = ?', $_POST['codigoProducto']);

				$sql->prepare();
				//echo $sql->query();
				$rsArticulo = $sql->fetchRow();

				if($rsArticulo !== FALSE)
				{
					if($rsArticulo['are_alias'] != '')
					{
						$rsArticulo['art_nombre'] = $rsArticulo['are_alias'];
					}

					$volt= new Volt();

				  $volt->test_the_if = true;
				  $volt->rsArticulo = $rsArticulo;

				  $data = $volt->render(REQUERIMIENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_datos_nuevo_codigo.tpl');

				}
				else
				{
					$data = 'No se encontro el producto';
				}
			}
			else
			{
				$data = 'No se encontro el producto';
			}

			$response = array('status' => 2, 'data' => $data);
			echo json_encode($response);
			exit();
		}

		public function asignarCodigoGuardar()
		{
			if($_POST['AC_iptIdPedidoDetalle'] == '')
			{
				$error['AC_iptIdPedidoDetalle'] = 'No hay código del detalle';
			}
			if($_POST['AC_iptIdRequerimientoDetalle'] == '')
			{
				$error['AC_iptIdRequerimientoDetalle'] = 'No hay código del detalle';
			}
			if($_POST['AC_iptIdRequerimientoDetallePedidoDetalle'] == '')
			{
				$error['AC_iptIdRequerimientoDetallePedidoDetalle'] = 'No hay código del detalle';
			}
			if($_POST['AC_iptIdArticulo'] == '')
			{
				$error['AC_iptIdArticulo'] = 'No ha seleccionado el artículo';
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
			$tblRequerimientoDetalle = new Requerimientos_Ds_RequerimientoDetalle();
			$tblRequerimientoDetallePedidoDetalle = new Requerimientos_Ds_RequerimientoDetallePedidoDetalle();
			$tblArticulo = new Articulos_Ds_Articulo();

			$rsPedidoDetalle = $tblPedidoDetalle->getRow(array('pdd_id' => $_POST['AC_iptIdPedidoDetalle']));
			$rsRequerimientoDetalle = $tblRequerimientoDetalle->getRow(array('rqd_id' => $_POST['AC_iptIdRequerimientoDetalle']));
			$rsRequerimientoDetallePedidoDetalle = $tblRequerimientoDetallePedidoDetalle->getRow(array('rdp_id' => $_POST['AC_iptIdRequerimientoDetallePedidoDetalle']));
			$rsArticulo = $tblArticulo->getRow(array('art_id' => $_POST['AC_iptIdArticulo']));

			$status = 1;

			if($rsPedidoDetalle !== FALSE && $rsArticulo !== FALSE && $rsRequerimientoDetalle !== FALSE && $rsRequerimientoDetallePedidoDetalle !== FALSE)
			{
				$tblPedidoDetalle->update(array('pdd_art_id_asignado' => $_POST['AC_iptIdArticulo']), array('conditions' => 'pdd_id = ?', 'bind' => array($_POST['AC_iptIdPedidoDetalle'])));

				$tblRequerimientoDetalle->update(array('rqd_art_id_asignado' => $_POST['AC_iptIdArticulo']), array('conditions' => 'rqd_id = ?', 'bind' => array($_POST['AC_iptIdRequerimientoDetalle'])));

				$tblRequerimientoDetallePedidoDetalle->update(array('rdp_art_id_asignado' => $_POST['AC_iptIdArticulo']), array('conditions' => 'rdp_id = ?', 'bind' => array($_POST['AC_iptIdRequerimientoDetallePedidoDetalle'])));

				$status = 2;
			}

			$response = array('status' => $status, 'error' => $error);
			echo json_encode($response);
			exit();

		}

		public function posponerItemProcesar()
		{
			header('Content-Type: application/json');

			if($_POST['RR_iptMotivoPosponer'] == '')
			{
				$error['RR_iptMotivoPosponer'] = 'Ingrese el motivo';
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$idRequerimientoDetallePedidoDetalle = $_POST['RR_iptIdRequerimientoDetallePedidoDetalle'];
			$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
			$tblRequerimiento = new Requerimientos_Ds_Requerimiento();
			$tblRequerimientoDetalle = new Requerimientos_Ds_RequerimientoDetalle();
			$tblRequerimientoDetallePedidoDetalle = new Requerimientos_Ds_RequerimientoDetallePedidoDetalle();

			$sql = new Fw_Ds_Select();

			$rsRequerimientoDetallePedidoDetalle = $tblRequerimientoDetallePedidoDetalle->getRow(array('rdp_id' => $idRequerimientoDetallePedidoDetalle));

			if($rsRequerimientoDetallePedidoDetalle !== FALSE)
			{
				//actualizamos el pedido_detalle
				$dataUpdatePedidoDetalle = array('pdd_estado_requerimiento' => 1); //posponer
				$tblPedidoDetalle->update($dataUpdatePedidoDetalle, array('conditions' => 'pdd_id = ?', 'bind' => array($rsRequerimientoDetallePedidoDetalle['rdp_pdd_id'])));

				//actualizamos el requerimiento_detalle_pedido_detalle
				$dataUpdateRequerimientoDetallePedidoDetalle = array('rdp_estado' => 1,
																														 'rdp_motivo_postergar' => $_POST['RR_iptMotivoPosponer']);
				$tblRequerimientoDetallePedidoDetalle->update($dataUpdateRequerimientoDetallePedidoDetalle, array('conditions' => 'rdp_id = ?', 'bind' => array($idRequerimientoDetallePedidoDetalle)));

				//verificamos las cantidades
				$sql->select()
						->from(array('rd' => TBL_REQUERIMIENTO_DETALLE_PEDIDO_DETALLE), array('totalMonto' => 'SUM(rdp_cantidad_requerimiento)'))
						->where('rdp_rqd_id = ?', $rsRequerimientoDetallePedidoDetalle['rdp_rqd_id'])
						->where('rdp_estado = ?', 0);

				$sql->prepare();

				$rsCountRequerimientoDetallePedidoDetalle = $sql->fetchRow();

				//actualizamos el requerimiento_detalle;
				if($rsCountRequerimientoDetallePedidoDetalle !== FALSE AND !(is_null($rsCountRequerimientoDetallePedidoDetalle['totalMonto'])))
				{
					$dataUpdateRequerimientoDetalle = array('rqd_cantidad_estimada' => $rsCountRequerimientoDetallePedidoDetalle['totalMonto']);
				}
				else
				{
					$dataUpdateRequerimientoDetalle = array('rqd_cantidad_estimada' => 0,
																									'rqd_estado' => 1);
				}

				$tblRequerimientoDetalle->update($dataUpdateRequerimientoDetalle, array('conditions' => 'rqd_id = ?', 'bind' => array($rsRequerimientoDetallePedidoDetalle['rdp_rqd_id'])));
			}

			$response = array('status' => 2);
			echo json_encode($response);
			exit();
		}

		public function posponerGrupoItems()
		{
			Requerimientos_Fe_Wgt_PosponerGrupoItems::render();
		}

		public function posponerGrupoItemsProcesar()
		{
			header('Content-Type: application/json');

			if($_POST['RR_iptMotivoPosponer'] == '')
			{
				$error['RR_iptMotivoPosponer'] = 'Ingrese el motivo';
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$idRequerimientoDetalle = $_POST['RR_iptIdRequerimientoDetalle'];
			$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
			$tblRequerimiento = new Requerimientos_Ds_Requerimiento();
			$tblRequerimientoDetalle = new Requerimientos_Ds_RequerimientoDetalle();
			$tblRequerimientoDetallePedidoDetalle = new Requerimientos_Ds_RequerimientoDetallePedidoDetalle();

			$rsRequerimientoDetallePedidoDetalle = $tblRequerimientoDetallePedidoDetalle->getAll(array('rdp_rqd_id' => $idRequerimientoDetalle, 'rdp_estado' => 0));

			if(count($rsRequerimientoDetallePedidoDetalle) > 0)
			{
				foreach($rsRequerimientoDetallePedidoDetalle as $item)
				{
					//actualizamos el pedido_detalle
					$dataUpdatePedidoDetalle = array('pdd_estado_requerimiento' => 1); //posponer
					$tblPedidoDetalle->update($dataUpdatePedidoDetalle, array('conditions' => 'pdd_id = ?', 'bind' => array($item['rdp_pdd_id'])));

					//actualizamos el requerimiento_detalle_pedido_detalle
					$dataUpdateRequerimientoDetallePedidoDetalle = array('rdp_estado' => 1,
																															 'rdp_motivo_postergar' => $_POST['RR_iptMotivoPosponer']);
					$tblRequerimientoDetallePedidoDetalle->update($dataUpdateRequerimientoDetallePedidoDetalle, array('conditions' => 'rdp_id = ?', 'bind' => array($item['rdp_id'])));
				}

				$dataUpdateRequerimientoDetalle = array('rqd_cantidad_estimada' => 0,
																								'rqd_estado' => 1);

				$tblRequerimientoDetalle->update($dataUpdateRequerimientoDetalle, array('conditions' => 'rqd_id = ?', 'bind' => array($idRequerimientoDetalle)));
			}

			$response = array('status' => 2);
			echo json_encode($response);
			exit();
		}

		public function descargarExcelRequerimientos()
		{
			$idRequerimiento = bmgPrm(4);
			$idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

			$tblRequerimiento = new Requerimientos_Ds_Requerimiento();
			$tblPeriodoSemana = new Main_Ds_PeriodoSemana();

    		$rsRequerimiento = $tblRequerimiento->getRequerimientoCompleto($idRequerimiento, $idEmpresa);

    	if($rsRequerimiento !== FALSE)
    	{
    		$rsPeriodoSemana = $tblPeriodoSemana->getPeriodoSemanaActual($rsRequerimiento['req_pds_id']);

	    	//creamos el excel
	    	$xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'].' '.$_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
		    $xlsTitle = 'Listado de requerimientos de ' . $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'].', semana:' . $rsPeriodoSemana['pds_numero'] . ' del ' . $rsPeriodo['prd_periodo'];
		    $xlsCategory = 'Lista de requerimientos semanal';

		    $fechaSemanaInicio = new DateTime($rsPeriodoSemana['pds_fecha_inicio']);
		    $fechaSemanaFin = new DateTime($rsPeriodoSemana['pds_fecha_fin']);

		    // Create new PHPExcel object
				$objPHPExcel = new PHPExcel();

				// Set document properties
				$objPHPExcel->getProperties()->setCreator($xlsCreador)
											 ->setLastModifiedBy($xlsCreador)
											 ->setTitle($xlsTitle)
											 ->setSubject($xlsTitle)
											 ->setDescription($xlsTitle)
											 ->setKeywords($xlsCategory)
											 ->setCategory($xlsCategory);

				$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(8);

				//add info principal
				$objPHPExcel->setActiveSheetIndex(0)
										->setCellValue('A1', 'Empresa:')
										->setCellValue('B1', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'])
										->setCellValue('A2', 'Nro Semana:')
										->setCellValue('B2', $rsPeriodoSemana['pds_numero'].' - '.$fechaSemanaInicio->format('d/m/Y').' al '.$fechaSemanaFin->format('d/m/Y'));

				// Add titutlo
				$objPHPExcel->setActiveSheetIndex(0)
				            ->setCellValue('A3', 'Almacén')
				            ->setCellValue('B3', 'Área')
				            ->setCellValue('C3', 'Nro Pedido')
				            ->setCellValue('D3', 'Código')
				            ->setCellValue('E3', 'Artículos / Insumos / Productos')
				            ->setCellValue('F3', 'Especificación adicional')
				            ->setCellValue('G3', 'Und. Medida')
				            ->setCellValue('H3', 'Cant. Solicitada')
				            ->setCellValue('I3', 'Stock Real')
				            ->setCellValue('J3', 'Tipo de Solicitud')
				            ->setCellValue('K3', 'Cod. C.Costo')
				            ->setCellValue('L3', 'Desc. C.Costo')
				            ->setCellValue('M3', 'Realizado por')
				            ->setCellValue('N3', 'Tipo Item')
				            ->setCellValue('O3', 'Es Nuevo');

    			$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);

				$rowsIni = 4;

				foreach ($rsRequerimiento['requerimiento_detalle'] as $itemDetalle)
				{
					foreach($itemDetalle['pedido_detalle'] as $itemPedidoDetalle)
					{
						
						if($itemDetalle['rqd_es_nuevo'] == 1)
						{
							if($itemDetalle['articulo_nuevo'] != '')
							{
								$itemCodigo = $itemDetalle['articulo_nuevo']['art_codigo'];
								$itemArticulo = $itemDetalle['articulo_nuevo']['art_nombre'] .' -- "' . $itemDetalle['rqd_art_nombre'] .'"';
								$itemUnidadMedida = $itemDetalle['articulo_nuevo']['unm_nombre'];
								$itemMoneda = '---';
							}
							else
							{
								$itemCodigo = '---';
								$itemArticulo = $itemDetalle['rqd_art_nombre'];
								$itemUnidadMedida = '---';
								$itemMoneda = '---';
							}
						}
						else
						{
							$itemCodigo = $itemDetalle['art_codigo'];
							$itemArticulo = $itemDetalle['art_nombre'];
							$itemUnidadMedida = $itemDetalle['unm_nombre'];
							$itemMoneda = '---';
						}

						$objPHPExcel->setActiveSheetIndex(0)
					            	->setCellValue('A'.$rowsIni, $itemDetalle['emo_organizacion'])
					            	->setCellValue('B'.$rowsIni, $itemPedidoDetalle['ema_area'])
					            	->setCellValueExplicit('C'.$rowsIni, $itemPedidoDetalle['ped_codigo'], PHPExcel_Cell_DataType::TYPE_STRING)
					            	->setCellValueExplicit('D'.$rowsIni, $itemCodigo, PHPExcel_Cell_DataType::TYPE_STRING)
					            	->setCellValue('E'.$rowsIni, $itemArticulo)
					            	->setCellValue('F'.$rowsIni, $itemPedidoDetalle['pdd_comentario'])
					            	->setCellValue('G'.$rowsIni, $itemUnidadMedida)
					            	->setCellValue('H'.$rowsIni, $itemPedidoDetalle['rdp_cantidad_requerimiento'])
					            	->setCellValue('I'.$rowsIni, $itemPedidoDetalle['ars_disponible'])
					            	->setCellValue('J'.$rowsIni, $itemPedidoDetalle['ped_tipo_format'])
					            	->setCellValue('K'.$rowsIni, $itemPedidoDetalle['ecc_codigo'])
					            	->setCellValue('L'.$rowsIni, $itemPedidoDetalle['ecc_descripcion'])
					            	->setCellValue('M'.$rowsIni, $itemPedidoDetalle['prs_nombres'].' '.$itemPedidoDetalle['prs_apellido_paterno'].' '.$itemPedidoDetalle['prs_apellido_materno'])
					            	->setCellValue('N'.$rowsIni, ($itemPedidoDetalle['pdd_tipo_item'] != '') ? ($itemPedidoDetalle['pdd_tipo_item'] == 1) ? 'Consumo': 'Compra' : '---' )
					            	->setCellValue('O'.$rowsIni, $itemPedidoDetalle['pdd_es_nuevo']);

						$rowsIni++;
					}
				}

				//nombre xlsx
				$nombreXlsx = 'requerimientos-sem-'.$rsPeriodoSemana['pds_numero'].'-'.bmgUrlAmigable($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre']);

				// Rename worksheet
				//$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
				// Set active sheet index to the first sheet, so Excel opens this as the first sheet
				$objPHPExcel->setActiveSheetIndex(0);
				// Redirect output to a client’s web browser (Excel2007)
				header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
				header('Content-Disposition: attachment;filename="'.$nombreXlsx.'.xlsx"');
				header('Cache-Control: max-age=0');
				// If you're serving to IE 9, then the following may be needed
				header('Cache-Control: max-age=1');
				// If you're serving to IE over SSL, then the following may be needed
				header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
				header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
				header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
				header ('Pragma: public'); // HTTP/1.0
				$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
				$objWriter->save('php://output');
				exit;
    	}
		}

	}
		// OBSOLETO POR MUCHAS CONDICIONALES AL PROCESAR
		/*
		public function posponerItem()
		{
			$idRequerimientoDetallePedidoDetalle = $_POST['idRequerimientoDetallePedidoDetalle'];

			$tblPeriodoSemana = new Main_Ds_PeriodoSemana();
			$tblRequerimiento = new Requerimientos_Ds_Requerimiento();
			$tblRequerimientoDetalle = new Requerimientos_Ds_RequerimientoDetalle();
			$tblRequerimientoDetallePedidoDetalle = new Requerimientos_Ds_RequerimientoDetallePedidoDetalle();

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('rp' => TBL_REQUERIMIENTO_DETALLE_PEDIDO_DETALLE))
					->joinLeft(array('dr' => TBL_REQUERIMIENTO_DETALLE), 'rp.rdp_rqd_id = dr.rqd_id')
					->where('rp.rdp_id = ?', $idRequerimientoDetallePedidoDetalle);

			$sql->prepare();

			$rsRequerimientoDetallePedidoDetalle = $sql->fetchRow();

			if($rsRequerimientoDetallePedidoDetalle !== FALSE)
			{
				$rsPeriodoSemanaPostergar = $tblPeriodoSemana->getPeriodoSemanaPostergar();

				$rsRequerimiento = $tblRequerimiento->getRow(array('req_emp_id' => $rsRequerimientoDetallePedidoDetalle['rqd_emp_id'], 'req_pds_id' => $rsPeriodoSemanaPostergar['pds_id'], 'req_estado' => 0)); // 0 estado registrado

				$fechaActual = new DateTime();

				if($rsRequerimiento !== FALSE)
				{
					$idRequerimiento = $rsRequerimiento['req_id'];
				}
				else
				{
					$datosNuevoRequerimiento = array('req_emp_id' => $rsRequerimientoDetallePedidoDetalle['rqd_emp_id'],
																					 'req_pds_id' => $rsPeriodoSemanaPostergar['pds_id'],
																					 'req_fecha_registro' => $fechaActual->format('Y-m-d'),
																					 'req_hora_registro' => $fechaActual->format('H:i:s'),
																					 'req_estado' => 0,
																					 'req_usr_id' => $_SESSION[FE_USER_SESSION]['usu_id']);
public function verPedido()
		{
			Pedidos_Fe_Wgt_VerPedidoDetallado::render();
		}
					$idRequerimiento = $tblRequerimiento->insert($datosNuevoRequerimiento);
				}

				if($idRequerimiento != '')
				{

					$sql->select()
							->from(array('rd' => TBL_REQUERIMIENTO_DETALLE_PEDIDO_DETALLE), array('totalDetalle' => 'COUNT(rqd_req_id)'))
							->where('rqd_req_id = ?', $rsRequerimientoDetallePedidoDetalle['rqd_req_id'])
							->group('rqd_req_id');

					$sql->prepare();

					$rsCountRequerimientoDetallePedidoDetalle = $sql->fetchRow();

					if($rsCountRequerimientoDetallePedidoDetalle !== FALSE)
					{
						//Si solo hay un item se actualiza los datos del registro /aplicado a los articulos de un solo item y a los articulos nuevos
						if($rsCountRequerimientoDetallePedidoDetalle['totalDetalle'] == 1)
						{
							if($rsRequerimientoDetallePedidoDetalle['rqd_referencia'] == '')
							{
								$jsnIdsRequerimiento = json_encode($rsRequerimientoDetallePedidoDetalle['rqd_req_id']);
							}
							else
							{
								$arrayIdRequerimiento = json_decode($rsRequerimientoDetallePedidoDetalle['rqd_referencia']);

								$arrayIdRequerimiento[] = $rsRequerimientoDetallePedidoDetalle['rqd_req_id'];

								$jsnIdsRequerimiento = json_encode($arrayIdRequerimiento);
							}

							$dataUpdateRequerimientoDetalle = array('rqd_req_id' => $idRequerimiento,
																											'rqd_fecha_modificado' => $fechaActual->format('Y-m-d'),
																											'rqd_hora_modificado' => $fechaActual->format('H:i:s'),
																											'rqd_referencia' => $jsnIdsRequerimiento);

							$tblRequerimientoDetalle->update($dataUpdateRequerimientoDetalle, array('conditions' => 'rqd_id = ?', 'bind' => array($rsRequerimientoDetallePedidoDetalle['rqd_id'])));
						}
						else
						{
							$rsRequerimientoDetalle = FALSE;

							//cuando el requerimiento detalle tiene mas items
							if($rsRequerimientoDetallePedidoDetalle['rqd_es_nuevo'] == 0)
							{
								$rsRequerimientoDetalle = $tblRequerimientoDetalle->getRow(array('rqd_req_id' => $idRequerimiento,
																																								 'rqd_art_id' => $rsRequerimientoDetallePedidoDetalle['rqd_art_id'],
																																								 'rqd_emo_id' => $rsRequerimientoDetallePedidoDetalle['rqd_emo_id'],
																																								 'rqd_emp_id' => $rsRequerimientoDetallePedidoDetalle['rqd_emp_id']));
							}

							//Actualizamos los detalles
							if($rsRequerimientoDetalle !== FALSE)
							{
								$dataUpdateRequerimientoDetallePedidoDetalle = array('rdp_req_id' => $idRequerimiento,
																																		 'rdp_rqd_id' => $rsRequerimientoDetalle['rqd_id']);

								$tblRequerimientoDetallePedidoDetalle->update($dataUpdateRequerimientoDetallePedidoDetalle, array('conditions' => 'rdp_id = ?', 'bind' => array($rsRequerimientoDetallePedidoDetalle['rdp_id'])));

								$datosUpdateRequerimientoDetalle = array('rqd_cantidad_estimada' => $rsRequerimientoDetalle['rqd_cantidad_estimada'] + $rsRequerimientoDetallePedidoDetalle['rdp_cantidad_requerimiento']);

								$tblRequerimientoDetalle->update($datosUpdateRequerimientoDetalle, array('conditions' => 'rqd_id = ?', 'bind' => array($rsRequerimientoDetalle['rqd_id'])));
							}
							else
							{
								//si no esta el detalle creamos uno nuevo
								$datosNuevoRequerimientoDetalle = array('rqd_req_id' => $idRequerimiento,
																												'rqd_emp_id' => $rsRequerimientoDetallePedidoDetalle['rqd_emp_id'],
																												'rqd_emo_id' => $rsRequerimientoDetallePedidoDetalle['rqd_emo_id'],
																											  'rqd_art_id' => $rsRequerimientoDetallePedidoDetalle['rqd_art_id'],
																											  'rqd_es_nuevo' => $rsRequerimientoDetallePedidoDetalle['rqd_es_nuevo'],
																											  'rqd_cantidad_estimada' => $rsRequerimientoDetallePedidoDetalle['rqd_cantidad_estimada'],
																											  'rqd_fecha_registro' => $fechaActual->format('Y-m-d'),
																											  'rqd_hora_registro' => $fechaActual->format('H:i:s'),
																											  'rqd_estado' => 0);

							}
						}
					}
				}
			}
		}
		*/
