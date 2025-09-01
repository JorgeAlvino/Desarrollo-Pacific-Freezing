<?php
	/* Class que agrupa procesos */

	class Asistencia_Fe_Svc_ProcesosListadoComedor
	{
		public function listadoReservas()
		{
			header('Content-Type: application/json');

			$callback = $_GET['callback'];

			if($_POST['params'] != '')
      {
        $_SESSION['mod_asistencia']['listado_reserva']['filters'] = $_POST['params'];

        $params = json_decode($_POST['params']);
        //var_dump($params);
      }

			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();

			$rsPersonaReservaComedor = $tblPersonaReservaComedor->getReservasConsumos($params);

			$listadoReservaComedor = [];

			if(count($rsPersonaReservaComedor['rs']) > 0)
			{
				foreach($rsPersonaReservaComedor['rs'] as $item)
				{
					$listadoReservaComedor[] = array('reserva_id' => $item['prc_id'],
																					 'persona_id' => $item['prs_id'],
																					 'nombres' => ucwords(mb_strtolower($item['prs_nombres'])),
																					 'apellido_paterno' => ucwords(mb_strtolower($item['prs_apellido_paterno'])),
																					 'apellido_materno' => ucwords(mb_strtolower($item['prs_apellido_materno'])),
																					 'documento_identidad' => $item['prs_doi_numero'],
																					 'f_reserva' => $item['prc_fecha_registro'],
																					 'h_reserva' => $item['prc_hora_registro'],
																					 'f_consumo' => $item['prc_fecha_consumo'],
																					 'h_consumo' => $item['prc_hora_consumo'],
																					 'estado' => $estado
																					);
				}
			}
			
			$response = arraY('data' => $listadoReservaComedor, 'count' => $rsPersonaReservaComedor['total']);

			echo $callback . '(' . json_encode($response) . ')';
		}

		public function descargarExcelReserva()
		{
			//header('Content-Type: application/json');

			$params = $_SESSION['mod_asistencia']['listado_reserva']['filters'];

			if($params != '')
			{
				$params = json_decode($params);
			}

			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();

			$rsPersonaReservaComedor = $tblPersonaReservaComedor->getReservas($params);

			$xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'].' '.$_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
	    $xlsTitle = 'Listado de reservas de comida según los filtros realizados.';
	    $xlsCategory = 'Listado de reservas.';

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
			/*$objPHPExcel->setActiveSheetIndex(0)
									->setCellValue('A1', 'Empresa:')
									->setCellValue('B1', $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'])
									->setCellValue('A2', 'Nro Semana:')
									->setCellValue('B2', $rsPeriodoSemana['pds_numero'].' - '.$fechaSemanaInicio->format('d/m/Y').' al '.$fechaSemanaFin->format('d/m/Y'));
			*/
			// Add titutlo
			$objPHPExcel->setActiveSheetIndex(0)
			            ->setCellValue('A3', 'DNI')
			            ->setCellValue('B3', 'Apellido Paterno')
			            ->setCellValue('C3', 'Apellido Materno')
			            ->setCellValue('D3', 'Nombres')
			            ->setCellValue('E3', 'Fecha Reserva')
			            ->setCellValue('F3', 'Hora Reserva');

			$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
			$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
			$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
			$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
			$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
			$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
			
			if(count($rsPersonaReservaComedor['rs']) > 0)
			{
				$rowsIni = 4;

				foreach($rsPersonaReservaComedor['rs'] as $item)
				{

					if($item['prc_fecha_registro'] != '' && $item['prc_hora_registro'] != '')
					{
						$fechaIngreso = new DateTime($item['prc_fecha_registro'].' '.$item['prc_hora_registro']);

						$fechaIngresoFormat = $fechaIngreso->format('d/m/Y');
						$horaIngresoFormat = $fechaIngreso->format('g:i:s a');					
					}
					else
					{
						$fechaIngresoFormat = '';
						$horaIngresoFormat = '';
					}


					$objPHPExcel->setActiveSheetIndex(0)					            
					            ->setCellValueExplicit('A'.$rowsIni, $item['prs_doi_numero'], PHPExcel_Cell_DataType::TYPE_STRING)
					            ->setCellValue('B'.$rowsIni, ucwords(mb_strtolower($item['prs_apellido_paterno'])))					            
					            ->setCellValue('C'.$rowsIni, ucwords(mb_strtolower($item['prs_apellido_materno'])))					            
					            ->setCellValue('D'.$rowsIni, ucwords(mb_strtolower($item['prs_nombres'])))
					            ->setCellValue('E'.$rowsIni, $fechaIngresoFormat)
					            ->setCellValue('F'.$rowsIni, $horaIngresoFormat);
					
					//$objPHPExcel->getActiveSheet()->setCellValueExplicit('A8', "01513789642", PHPExcel_Cell_DataType::TYPE_STRING);

					$rowsIni++;
				}
			}

			//nombre xlsx
			$nombreXlsx = 'listado-de-reserva-comedor';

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