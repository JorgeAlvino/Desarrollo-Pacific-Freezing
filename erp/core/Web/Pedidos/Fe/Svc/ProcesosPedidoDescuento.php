<?php
	/* Class que agrupa procesos */

	class Pedidos_Fe_Svc_ProcesosPedidoDescuento
	{
		public function getListaDescuentos()
		{
			Pedidos_Fe_Wgt_ConfiguracionListaDescuentos::render();
		}

		public function recalcularDescuentos()
		{
			header('Content-Type: application/json');

			if($_POST['MD_idPesona'] == '')
			{
				$error['MD_idPesona'] = 'No esta asignado la persona a descontar';
			}

			if($_POST['MD_iptNroCuota'] == '')
			{
				$error['MD_iptNroCuota'] = 'Seleccione el numero de cuotas';
			}

			if(count($_POST['MD_itemIdDscto']) <= 0)
			{
				$error['MD_itemIdDscto'] = 'Seleccione al menos uno de las cuotas';
			}

			if(count($error) > 0)
			{
				$response = array('status' => 1, 'error' => $error);
				echo json_encode($response);
				exit();
			}

			$tblPedidoDetallePersonaDescuento = new Pedidos_Ds_PedidoDetallePersonaDescuento();

			$respuesta = $tblPedidoDetallePersonaDescuento->generarListaRecalculoDescuentos($_POST['MD_itemIdDscto'], $_POST['MD_idPesona'], $_POST['MD_iptNroCuota'], $_POST['MD_idPeriodo']);

			if($respuesta)
			{
				$response = array('status' => 2);
				echo json_encode($response);
				exit();
			}
			else
			{
				$response = array('status' => 1, 'error' => array('general' => 'Error general de proceso'));
				echo json_encode($response);
				exit();
			}

		}

		public function descargarExcelDescuentos() 
		{
			$idPeriodo = bmgPrm(4);
			
			$tblPeriodo = new Main_Ds_Periodo();
			$tblPeriodoSemana = new Main_Ds_PeriodoSemana();

			$rsPeriodo = $tblPeriodo->getPeriodoActual();

	    $rsPeriodoSemana = $tblPeriodoSemana->getPeriodoSemanaActual($idPeriodo);
	    
	    $tblPedidoDetallePersonaDescuento = new Pedidos_Ds_PedidoDetallePersonaDescuento();

	    $rsPersonasDescuentos = $tblPedidoDetallePersonaDescuento->getDescuentosSemana($rsPeriodoSemana['pds_id']);

	    $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'].' '.$_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
	    $xlsTitle = 'Listado de dscto por equipo de protección o emergencia, semana:' . $rsPeriodoSemana['pds_numero'].' del '. $rsPeriodo['prd_periodo'];
	    $xlsCategory = 'Descuentos de equipo de protección o emergencia';
	    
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

			$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);

			//add info principal
			$objPHPExcel->setActiveSheetIndex(0)
									->setCellValue('A1', 'Empresa:')
									->setCellValue('B1', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'])
									->setCellValue('A2', 'Nro Semana:')
									->setCellValue('B2', $rsPeriodoSemana['pds_numero'].' - '.$fechaSemanaInicio->format('d/m/Y').' al '.$fechaSemanaFin->format('d/m/Y'));

			// Add titutlo
			$objPHPExcel->setActiveSheetIndex(0)
			            ->setCellValue('A3', 'DNI')
			            ->setCellValue('B3', 'Colaborador')
			            ->setCellValue('C3', 'Pedido N°')
			            ->setCellValue('D3', 'Fecha')
			            ->setCellValue('E3', 'Código')
			            ->setCellValue('F3', 'Artículo')
			            ->setCellValue('G3', 'Cantidad')
			            ->setCellValue('H3', 'U. medida')
			            ->setCellValue('I3', 'Costo')
			            ->setCellValue('J3', 'Monto')
			            ->setCellValue('K3', 'Cuota')
			            ->setCellValue('L3', 'Supervisor');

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
			
			if($rsPersonasDescuentos !== FALSE)
			{
				$rowsIni = 4;

				foreach ($rsPersonasDescuentos as $itemDescuento)
				{
					$persona = $itemDescuento['prs_apellido_paterno'];
					
					if($itemDescuento['prs_apellido_materno'] != '')
					{
						$persona.= ' ' . $itemDescuento['prs_apellido_materno'];						
					}

					$persona.= ' ' . $itemDescuento['prs_nombres'];

					$supervisor = $itemDescuento['sup_apellido_paterno'];
					
					if($itemDescuento['sup_apellido_materno'] != '')
					{
						$supervisor.= ' ' . $itemDescuento['sup_apellido_materno'];						
					}

					$supervisor.= ' ' . $itemDescuento['sup_nombres'];

					$objPHPExcel->setActiveSheetIndex(0)
					            //->setCellValue('A'.$rowsIni, $itemDescuento['prs_doi_numero'])
					            ->setCellValueExplicit('A'.$rowsIni, $itemDescuento['prs_doi_numero'], PHPExcel_Cell_DataType::TYPE_STRING)
					            ->setCellValue('B'.$rowsIni, $persona)
					            //->setCellValue('C'.$rowsIni, $itemDescuento['ped_codigo'])
					            ->setCellValueExplicit('C'.$rowsIni, $itemDescuento['ped_codigo'], PHPExcel_Cell_DataType::TYPE_STRING)
					            ->setCellValue('D'.$rowsIni, $itemDescuento['ped_fecha_registro_format'])
					            //->setCellValue('E'.$rowsIni, $itemDescuento['art_codigo'])
					            ->setCellValueExplicit('E'.$rowsIni, $itemDescuento['art_codigo'], PHPExcel_Cell_DataType::TYPE_STRING)
					            ->setCellValue('F'.$rowsIni, $itemDescuento['art_nombre'])
					            ->setCellValue('G'.$rowsIni, $itemDescuento['pdd_cantidad'])
					            ->setCellValue('H'.$rowsIni, $itemDescuento['unm_nombre'])
					            ->setCellValue('I'.$rowsIni, $itemDescuento['ars_precio_venta'])
					            ->setCellValue('J'.$rowsIni, $itemDescuento['pdd_cantidad'] * $itemDescuento['ars_precio_venta'])
					            ->setCellValue('K'.$rowsIni, $itemDescuento['pdc_nro_cuota'].'/'.$itemDescuento['pdc_nro_cuota_total'])
					            ->setCellValue('L'.$rowsIni, $supervisor);
					
					//$objPHPExcel->getActiveSheet()->setCellValueExplicit('A8', "01513789642", PHPExcel_Cell_DataType::TYPE_STRING);

					$rowsIni++;
				}
			}

			//nombre xlsx
			$nombreXlsx = 'sem-'.$rsPeriodoSemana['pds_numero'].'-'.bmgUrlAmigable($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre']);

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


		//Funcion solo para casos especiales ROOT
		public function descargarExcelDescuentosCustom($idPeriodo = 0)
		{
			//$idPeriodo = bmgPrm(4);
			
			$tblPeriodo = new Main_Ds_Periodo();
			$tblPeriodoSemana = new Main_Ds_PeriodoSemana();

			$rsPeriodo = $tblPeriodo->getPeriodoActual();

	    $rsPeriodoSemana = $tblPeriodoSemana->getPeriodoSemanaActual($idPeriodo);

	    $tblPedidoDetallePersonaDescuento = new Pedidos_Ds_PedidoDetallePersonaDescuento();

	    $rsPersonasDescuentos = $tblPedidoDetallePersonaDescuento->getDescuentosSemanaCustom($rsPeriodoSemana['pds_id']);

	    $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'].' '.$_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
	    $xlsTitle = 'Listado de dscto por equipo de protección o emergencia, semana:' . $rsPeriodoSemana['pds_numero'].' del '. $rsPeriodo['prd_periodo'];
	    $xlsCategory = 'Descuentos de equipo de protección o emergencia';
	    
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

			$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);

			//add info principal
			$objPHPExcel->setActiveSheetIndex(0)
									->setCellValue('A1', 'Empresa:')
									->setCellValue('B1', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'])
									->setCellValue('A2', 'Nro Semana:')
									->setCellValue('B2', $rsPeriodoSemana['pds_numero'].' - '.$fechaSemanaInicio->format('d/m/Y').' al '.$fechaSemanaFin->format('d/m/Y'));

			// Add titutlo
			$objPHPExcel->setActiveSheetIndex(0)
			            ->setCellValue('A3', 'DNI')
			            ->setCellValue('B3', 'Colaborador')
			            ->setCellValue('C3', 'Pedido N°')
			            ->setCellValue('D3', 'Fecha')
			            ->setCellValue('E3', 'Código')
			            ->setCellValue('F3', 'Artículo')
			            ->setCellValue('G3', 'Cantidad')
			            ->setCellValue('H3', 'U. medida')
			            ->setCellValue('I3', 'Costo')
			            ->setCellValue('J3', 'Monto')
			            ->setCellValue('K3', 'Cuota')
			            ->setCellValue('L3', 'Supervisor');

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
			
			if($rsPersonasDescuentos !== FALSE)
			{
				$rowsIni = 4;

				foreach ($rsPersonasDescuentos as $itemDescuento)
				{
					$persona = $itemDescuento['prs_apellido_paterno'];
					
					if($itemDescuento['prs_apellido_materno'] != '')
					{
						$persona.= ' ' . $itemDescuento['prs_apellido_materno'];						
					}

					$persona.= ' ' . $itemDescuento['prs_nombres'];

					$supervisor = $itemDescuento['sup_apellido_paterno'];
					
					if($itemDescuento['sup_apellido_materno'] != '')
					{
						$supervisor.= ' ' . $itemDescuento['sup_apellido_materno'];						
					}

					$supervisor.= ' ' . $itemDescuento['sup_nombres'];

					$objPHPExcel->setActiveSheetIndex(0)
					            //->setCellValue('A'.$rowsIni, $itemDescuento['prs_doi_numero'])
					            ->setCellValueExplicit('A'.$rowsIni, $itemDescuento['prs_doi_numero'], PHPExcel_Cell_DataType::TYPE_STRING)
					            ->setCellValue('B'.$rowsIni, $persona)
					            //->setCellValue('C'.$rowsIni, $itemDescuento['ped_codigo'])
					            ->setCellValueExplicit('C'.$rowsIni, $itemDescuento['ped_codigo'], PHPExcel_Cell_DataType::TYPE_STRING)
					            ->setCellValue('D'.$rowsIni, $itemDescuento['ped_fecha_registro_format'])
					            //->setCellValue('E'.$rowsIni, $itemDescuento['art_codigo'])
					            ->setCellValueExplicit('E'.$rowsIni, $itemDescuento['art_codigo'], PHPExcel_Cell_DataType::TYPE_STRING)
					            ->setCellValue('F'.$rowsIni, $itemDescuento['art_nombre'])
					            ->setCellValue('G'.$rowsIni, $itemDescuento['pdd_cantidad'])
					            ->setCellValue('H'.$rowsIni, $itemDescuento['unm_nombre'])
					            ->setCellValue('I'.$rowsIni, $itemDescuento['pdd_precio'])
					            ->setCellValue('J'.$rowsIni, $itemDescuento['pdc_monto_dscto'])
					            ->setCellValue('K'.$rowsIni, $itemDescuento['pdc_nro_cuota'].'/'.$itemDescuento['pdc_nro_cuota_total'])
					            ->setCellValue('L'.$rowsIni, $supervisor);
					
					//$objPHPExcel->getActiveSheet()->setCellValueExplicit('A8', "01513789642", PHPExcel_Cell_DataType::TYPE_STRING);

					$rowsIni++;
				}
			}

			//nombre xlsx
			$nombreXlsx = 'sem-'.$rsPeriodoSemana['pds_numero'].'-'.bmgUrlAmigable($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre']);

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