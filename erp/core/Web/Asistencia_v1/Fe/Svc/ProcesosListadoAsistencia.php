<?php

ini_set('memory_limit', '1024M');
/* Class que agrupa procesos */

class Asistencia_Fe_Svc_ProcesosListadoAsistencia
{
	public function listadoAsistencia()
	{
		header('Content-Type: application/json');

		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_asistencia']['listado_asistencia']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}
		
		$tblAsistencia = new Asistencia_Ds_PersonaAsistencia();
		$rsAsistencia = $tblAsistencia->getAsistencia($params);
		$listadoAsistencia = array();

		if (count($rsAsistencia['rs']) > 0) {
			foreach ($rsAsistencia['rs'] as $item) {
				$listadoAsistencia[] =	[
					'asistencia_id' 		=> $item['pra_id'],
					'persona_id'			=> $item['prs_id'],
					'nombres'				=> ucwords(mb_strtolower($item['prs_nombres'])),
					'apellido_paterno'		=> ucwords(mb_strtolower($item['prs_apellido_paterno'])),
					'apellido_materno'		=> ucwords(mb_strtolower($item['prs_apellido_materno'])),
					'documento_identidad'	=> $item['prs_doi_numero'],
					'f_ingreso' 			=> $item['ingreso_fecha'],
					'h_ingreso' 			=> $item['ingreso_hora'],
					'f_salida'				=> $item['salida_fecha'],
					'h_salida'				=> $item['salida_hora'],
					'h_refrigerio_inicio'	=> $item['refrigerio_hora_inicio'],
					'h_refrigerio_fin'		=> $item['refrigerio_hora_fin'],
					'estado'				=> $estado,
					'empresa'				=> $item['emp_abreviatura'],
					'personal'				=> $item['etr_descripcion'],
					'localidad' 			=> $item['loc_nombre'],
					'total_comision'		=> $item['total_comision']
				];
			}
		}

		$response = array('data' => $listadoAsistencia, 'count' => $rsAsistencia['total']);
		echo $callback . '(' . json_encode($response) . ')';
	}

	public function descargarExcelAsistencia()
	{
		$params = $_SESSION['mod_asistencia']['listado_asistencia']['filters'];

		if ($params != '') {
			$params = json_decode($params);
		}
		
		foreach ($params as $indice => $valor) {
			if (isset($valor->take)) {
				unset($params[$indice]->take);
				
			}
			if (isset($valor->pageSize)) {
				unset($params[$indice]->pageSize);
				
			}
			
		}
		
		$tblAsistencia = new Asistencia_Ds_PersonaAsistencia();
		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

		$rsAsistencia = $tblAsistencia->getAsistencia($params);
	

		$xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
		$xlsTitle = 'Listado de asistencia según los filtros realizados.';
		$xlsCategory = 'Listado de asistencia.';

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

		$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

		// Add titutlo
		$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue('A1', 'DNI')
			->setCellValue('B1', 'Apellido Paterno')
			->setCellValue('C1', 'Apellido Materno')
			->setCellValue('D1', 'Nombres')
			->setCellValue('E1', 'Empresa')
			->setCellValue('F1', 'Código de la tarjeta')
			->setCellValue('G1', 'Fecha Ingreso')
			->setCellValue('H1', 'Hora Ingreso')
			->setCellValue('I1', 'Ini. Almuerzo')
			->setCellValue('J1', 'Fin. Almuerzo')
			->setCellValue('K1', 'Fecha Salida')
			->setCellValue('L1', 'Hora Salida')
			->setCellValue('M1', 'Tipo Permiso')
			->setCellValue('N1', 'F.Ini Permiso')
			->setCellValue('O1', 'H.Ini Permiso')
			->setCellValue('P1', 'F.Fin Permiso')
			->setCellValue('Q1', 'H.Fin Permiso')
			->setCellValue('R1', 'Ini. Comisión')
			->setCellValue('S1', 'Fin. Comisión')
			->setCellValue('T1', 'Comentario');

		$objPHPExcel->getActiveSheet()->getStyle('A1:T1')->getFont()->setBold(true);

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
		$objPHPExcel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('S')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('T')->setAutoSize(true);


		if (count($rsAsistencia['rs']) > 0) {
			$tblAsistenciaComision = new Asistencia_Ds_PersonaAsistenciaComision();

			$rowsIni = 2;

			foreach ($rsAsistencia['rs'] as $item) {
				if ($item['ingreso_fecha'] != '' && $item['ingreso_hora'] != '') {
					$fechaIngreso = new DateTime($item['ingreso_fecha'] . ' ' . $item['ingreso_hora']);
					$fechaIngresoFormat = $fechaIngreso->format('d/m/Y');
					$horaIngresoFormat = $fechaIngreso->format('g:i:s a');
				} else {
					$fechaIngresoFormat = '';
					$horaIngresoFormat = '';
				}

				if ($item['salida_fecha'] != '' && $item['salida_hora'] != '') {
					$fechaSalida = new DateTime($item['salida_fecha'] . ' ' . $item['salida_hora']);
					$fechaSalidaFormat = $fechaSalida->format('d/m/Y');
					$horaSalidaFormat = $fechaSalida->format('g:i:s a');
				} else {
					$fechaSalidaFormat = '';
					$horaSalidaFormat = '';
				}

				if ($item['ingreso_fecha'] != '' && $item['refrigerio_hora_inicio'] != '') {
					$fechaRefrigerioInicio = new DateTime($item['ingreso_fecha'] . ' ' . $item['refrigerio_hora_inicio']);
					$horaRefrigerioInicioFormat = $fechaRefrigerioInicio->format('g:i:s a');
				} else {
					$horaRefrigerioInicioFormat = '';
				}

				if ($item['ingreso_fecha'] != '' && $item['refrigerio_hora_fin'] != '') {
					$fechaRefrigerioFin = new DateTime($item['ingreso_fecha'] . ' ' . $item['refrigerio_hora_fin']);
					$horaRefrigerioFinFormat = $fechaRefrigerioFin->format('g:i:s a');
				} else {
					$horaRefrigerioFinFormat = '';
				}

				//$tblPersonaTarjetaAsistencia = new Asistencia_Ds_PersonaTarjetaAsistencia();
				//$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_pra_id' => $item['ingreso_id']]);

				/*if($item['etr_id'] == 2) // OBRERO
				{
					$codigoBarras = $rsPersonaTarjetaAsistencia['pta_prs_codigo_unico'];
				}
				elseif($item['etr_id'] == 3) // EMPLEADO
				{
					$codigoBarras = $item['pra_prs_codigo_unico'];
				}*/

				$codigo = $item['pra_taa_codigo'];

				$objPHPExcel->setActiveSheetIndex(0)
					->setCellValueExplicit('A' . $rowsIni, $item['prs_doi_numero'], PHPExcel_Cell_DataType::TYPE_STRING)
					->setCellValue('B' . $rowsIni, ucwords(mb_strtolower($item['prs_apellido_paterno'])))
					->setCellValue('C' . $rowsIni, ucwords(mb_strtolower($item['prs_apellido_materno'])))
					->setCellValue('D' . $rowsIni, ucwords(mb_strtolower($item['prs_nombres'])))
					->setCellValue('E' . $rowsIni, ucwords(mb_strtolower($item['emp_nombre'])))
					->setCellValueExplicit('F' . $rowsIni, $codigo, PHPExcel_Cell_DataType::TYPE_STRING)
					->setCellValue('G' . $rowsIni, $fechaIngresoFormat)
					->setCellValue('H' . $rowsIni, $horaIngresoFormat)
					->setCellValue('I' . $rowsIni, $horaRefrigerioInicioFormat)
					->setCellValue('J' . $rowsIni, $horaRefrigerioFinFormat)
					->setCellValue('K' . $rowsIni, $fechaSalidaFormat)
					->setCellValue('L' . $rowsIni, $horaSalidaFormat);

				$rsPermiso = $tblPersonaPermiso->getPermisoFechaIdPersona($item['ingreso_fecha'], $item['prs_id']);

				if ($rsPermiso !== FALSE) {
					if ($rsPermiso['pep_fecha_inicio'] != '' && $rsPermiso['pep_hora_inicio']) {
						$fechaPermisoInicio = new DateTime($rsPermiso['pep_fecha_inicio'] . ' ' . $rsPermiso['pep_hora_inicio']);
						$fechaInicioPermisoFormat = $fechaPermisoInicio->format('d/m/Y');
						$horaInicioPermisoFormat = $fechaPermisoInicio->format('g:i:s a');
					} else {
						$fechaInicioPermisoFormat = '';
						$horaInicioPermisoFormat = '';
					}

					if ($rsPermiso['pep_fecha_fin'] != '' && $rsPermiso['pep_hora_fin'] != '') {
						$fechaPermisoFin = new DateTime($rsPermiso['pep_fecha_fin'] . ' ' . $rsPermiso['pep_hora_fin']);
						$fechaFinPermisoFormat = $fechaPermisoFin->format('d/m/Y');
						$horaFinPermisoFormat = $fechaPermisoFin->format('g:i:s a');
					} else {
						$fechaFinPermisoFormat = '';
						$horaFinPermisoFormat = '';
					}

					$objPHPExcel->setActiveSheetIndex(0)
						->setCellValue('M' . $rowsIni, $rsPermiso['tpe_nombre'])
						->setCellValue('N' . $rowsIni, $fechaInicioPermisoFormat)
						->setCellValue('O' . $rowsIni, $horaInicioPermisoFormat)
						->setCellValue('P' . $rowsIni, $fechaFinPermisoFormat)
						->setCellValue('Q' . $rowsIni, $horaFinPermisoFormat);
				}

				$rsAsistenciaComision = $tblAsistenciaComision->getAll(['pac_pra_id' => $item['ingreso_id']]);

				if (count($rsAsistenciaComision) > 0) {
					foreach ($rsAsistenciaComision as $itemDetalle) {
						if ($itemDetalle['pac_fecha_registro'] != '' && $itemDetalle['pac_hora_inicio'] != '') {
							$fechaInicioComision = new DateTime($itemDetalle['pac_fecha_registro'] . ' ' . $itemDetalle['pac_hora_inicio']);
							$horaInicioComisionFormat = $fechaInicioComision->format('g:i:s a');
						} else {
							$horaInicioComisionFormat = '';
						}

						if ($itemDetalle['pac_fecha_registro'] != '' && $itemDetalle['pac_hora_fin'] != '') {
							$fechaFinComision = new DateTime($itemDetalle['pac_fecha_registro'] . ' ' . $itemDetalle['pac_hora_fin']);
							$horaFinComisionFormat = $fechaFinComision->format('g:i:s a');
						} else {
							$horaFinComisionFormat = '';
						}

						$objPHPExcel->setActiveSheetIndex(0)
							->setCellValue('R' . $rowsIni, $horaInicioComisionFormat)
							->setCellValue('S' . $rowsIni, $horaFinComisionFormat)
							->setCellValue('T' . $rowsIni, $itemDetalle['pac_motivo']);

						$rowsIni++;
					}
					$rowsIni--;
				}
				$rowsIni++;
			}
		}

		//nombre xlsx
		$fechaGeneracion = new DateTime();

		$nombreXlsx = 'listado-de-asistencia-' . $fechaGeneracion->format('U');

		// Rename worksheet
		//$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
		// Set active sheet index to the first sheet, so Excel opens this as the first sheet
		$objPHPExcel->setActiveSheetIndex(0);
		// Redirect output to a client’s web browser (Excel2007)
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
		header('Cache-Control: max-age=0');
		// If you're serving to IE 9, then the following may be needed
		header('Cache-Control: max-age=1');
		// If you're serving to IE over SSL, then the following may be needed
		header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
		header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
		header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
		header('Pragma: public'); // HTTP/1.0
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		ob_end_clean();
		$objWriter->save('php://output');
		exit;
	}

	public function listadoAsistenciaDetalle() //comisiones
	{
		header('Content-Type: application/json');
		$callback = $_GET['callback'];
		$idAsistencia = $_POST['idAsistencia'];

		$tblAsistenciaComision = new Asistencia_Ds_PersonaAsistenciaComision();
		$rsAsistenciaComision = $tblAsistenciaComision->getAsistenciaComision($idAsistencia);
		$listadoAsistenciaComision = array();

		if (count($rsAsistenciaComision['rs']) > 0) {
			foreach ($rsAsistenciaComision['rs'] as $item) {
				$listadoAsistenciaComision[] =	[
					'comision_id'	=> $item['pac_id'],
					'f_registro'	=> $item['pac_fecha_registro'],
					'h_inicio'		=> $item['pac_hora_inicio'],
					'h_fin' 		=> $item['pac_hora_fin'],
					'contendio' 	=> $item['pac_motivo']
				];
			}
		}

		$response = array('data' => $listadoAsistenciaComision, 'count' => $rsAsistenciaComision['total']);
		echo $callback . '(' . json_encode($response) . ')';
	}
}
