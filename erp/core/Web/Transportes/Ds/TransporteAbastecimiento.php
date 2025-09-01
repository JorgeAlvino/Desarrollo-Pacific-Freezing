<?php
	
	class Transportes_Ds_TransporteAbastecimiento extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_ABASTECIMIENTO;

		function __construct()
		{
			$this->table = $this->tableName;
			
			$this->meses = ['Enero' => 'January', 'Febrero' => 'February', 'Marzo' => 'March', 'Abril' => 'April', 'Mayo' => 'May', 'Junio' => 'June',
						'Julio' => 'July', 'Agosto' => 'August', 'Septiembre' => 'September', 'Octubre' => 'October', 'Noviembre' => 'November','Diciembre' => 'December'];
			
	
		}
		
		public function getListadoAbastecimientos($params = '', $wheres = [], $order = '_abas.tran_abas_fecha_abastecimiento DESC'){
			
			$listaCampos = [
				'tran_abas_id'		=> '_abas.tran_abas_id',
				'tran_abas_placa_unidad'	=> '_abas.tran_abas_placa_unidad',
				'tran_abas_fecha_abastecimiento' => '_abas.tran_abas_fecha_abastecimiento'
				];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_abas' => $this->tableName], ['tran_abas_id', 'tran_abas_placa_unidad', 'tran_abas_kilometraje_unidad', 'tran_abas_kilometraje_unidad_text' => 'CONCAT_WS(" ", _abas.tran_abas_kilometraje_unidad, "Km")', 'tran_abas_fecha_abastecimiento', 'tran_abas_cantidad', 'tran_abas_cantidad_text' => 'CONCAT_WS(" ", _abas.tran_abas_cantidad, "Gal")', 'tran_abas_conductor', 'tran_abas__ped_id'])
				->joinLeft(['_ped' => TBL_PEDIDO], '_ped.ped_id = _abas.tran_abas__ped_id', ['ped_id', 'ped_codigo', 'ped_estado',  'ped_estado_text' => 'CASE WHEN _ped.ped_estado = 0 THEN "Registrado" WHEN _ped.ped_estado = 1 THEN "Ingresado" WHEN _ped.ped_estado = 2 THEN "Aprobado" WHEN _ped.ped_estado = 3 THEN "En Atención" WHEN _ped.ped_estado = 4 THEN "Atendido"  ELSE "Error" END'])
				->joinLeft(['_emp' => TBL_EMPRESA], '_emp.emp_id = _abas.tran_abas__emp_id', ['emp_id', 'emp_nombre'])
				->where('tran_abas_eliminado = :eliminado', ['eliminado' => 'Disponible'], true);
				
			return $this->params($order, $sql , $params , $listaCampos);
		}
		
		
		public function getExcel($params = '', $wheres = []){
			
			$rsDatosAbastecimiento = $this->getListadoAbastecimientos($params, $wheres, '_abas.tran_abas_placa_unidad ASC, _abas.tran_abas_fecha_abastecimiento ASC');
			
			$xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'].' '.$_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
			$xlsTitle = 'Listado de Abastecimientos.';
			$xlsCategory = 'Listado de Abastecimiento.';
			
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->getProperties()->setCreator($xlsCreador)
										 ->setLastModifiedBy($xlsCreador)
										 ->setTitle($xlsTitle)
										 ->setSubject($xlsTitle)
										 ->setDescription($xlsTitle)
										 ->setKeywords($xlsCategory)
										 ->setCategory($xlsCategory);
										 
			$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);
			
			$styleArray = array( 'font' => array( 'bold' => true,
	        					'size' => 12
							),
							'alignment' => array(
								'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
	        					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
							),
							'borders' => array(
								'outline' => array(
									'style' => PHPExcel_Style_Border::BORDER_THIN,
								),
							),
							'padding' => [
						        'top' => 10,
						        'bottom' => 10,
						        'left' => 10,
						        'right' => 10,
						    ]
						);
			
			$sheet = $objPHPExcel->getActiveSheet();
			$sheet->setTitle('REPORTE ABASTECIMIENTO');
			
			$cabecera = [' FECHA ', ' PLACA ', ' ODOMETRO ', ' RECORRIDO ',' DIESEL ',' RENDIMIENTO ',' CONDUCTOR ',' EMPRESA ',' PEDIDO '];
			$sheet->fromArray( $cabecera, NULL, 'B4' );
			foreach($cabecera as $key => $item){
				
				$sheet->getColumnDimensionByColumn($key + 1)->setAutoSize(true);

			}
			
			$sheet->getStyle('B4:'.$sheet->getColumnDimensionByColumn(count($cabecera))->getcolumnIndex().'4')->applyFromArray($styleArray);
			
			$sheet->mergeCells('B2:'.$sheet->getColumnDimensionByColumn(count($cabecera))->getcolumnIndex().'2');
			$sheet->getRowDimension(2)->setRowHeight(50);
				
			$objPHPExcel->setActiveSheetIndex(0)->setCellValue('B2', 'REPORTE ABASTECIMIENTO');
			
			$sheet->getStyle('B2')->getAlignment()->setWrapText(true);
			$sheet->getStyle('B2:'.$sheet->getColumnDimensionByColumn(count($cabecera))->getcolumnIndex().'2')->applyFromArray([ 'font' => [ 'size' => 20 ], 'borders' => [ 'outline' => [ 'style' => PHPExcel_Style_Border::BORDER_THICK ]], 'alignment' => [ 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER ], 'padding' => [ 'top' => 10, 'bottom' => 10, 'left' => 10, 'right' => 10, ]]);
			
			$row= 5;
			$total_mes = 0;
			
			if(count($rsDatosAbastecimiento['rs']) > 0){
				foreach($rsDatosAbastecimiento['rs'] as $key => $item){
					
					$fecha_abastecimiento = new DateTime($item['tran_abas_fecha_abastecimiento']);
					
					$sheet->setCellValue('B'.$row, $fecha_abastecimiento->format('d/m/Y'))
						  ->setCellValue('C'.$row, $item['tran_abas_placa_unidad'])
						  ->setCellValue('D'.$row, $item['tran_abas_kilometraje_unidad'])
						  ->setCellValue('E'.$row, ($key == 0 || $item['tran_abas_placa_unidad'] != $rsDatosAbastecimiento['rs'][$key - 1]['tran_abas_placa_unidad']) ? 0 : $item['tran_abas_kilometraje_unidad'] - $rsDatosAbastecimiento['rs'][$key - 1]['tran_abas_kilometraje_unidad'])
						  ->setCellValue('F'.$row, $item['tran_abas_cantidad'])
						  ->setCellValue('G'.$row, '=(E'.$row.'/F'.$row.')')
						  ->setCellValue('H'.$row, $item['tran_abas_conductor'])
						  ->setCellValue('I'.$row, $item['emp_nombre'])
						  ->setCellValue('J'.$row, $item['ped_codigo']);
						  
					$total_mes += $item['tran_abas_cantidad'];
						  
					$sheet->getCell('J'.$row)->getHyperlink()->setUrl('https://sistemaerp.pacificfreezing.pe/#pedidos/ver-pedido/'.$item['ped_id'])->setTooltip('Ir al Pedido');
					$sheet->getStyle('J'.$row)->applyFromArray(['font' => [ 'color' => ['rgb' => '0413FF'] ] ]);
						  
					$row++;
					
					if($rsDatosAbastecimiento['rs'][$key + 1] && explode('-',$item['tran_abas_fecha_abastecimiento'])[1] != explode('-',$rsDatosAbastecimiento['rs'][$key + 1]['tran_abas_fecha_abastecimiento'])[1]) {
						
						$sheet->setCellValue('E'.$row, array_search($fecha_abastecimiento->format('F'), $this->meses))
							  ->setCellValue('F'.$row, $total_mes);
						
						$sheet->getStyle('E'.$row.':F'.$row)->applyFromArray(['font' => [ 'bold' => true ]]);
							  
						$row++;
						$total_mes = 0;
					}
					
					
					if($item['tran_abas_placa_unidad'] != $rsDatosAbastecimiento['rs'][$key + 1]['tran_abas_placa_unidad']){
						
						$sheet->setCellValue('E'.$row, array_search($fecha_abastecimiento->format('F'), $this->meses))
							  ->setCellValue('F'.$row, $total_mes);
						
						$sheet->getStyle('E'.$row.':F'.$row)->applyFromArray(['font' => [ 'bold' => true ]]);
						
						$row+= 2;
						$total_mes = 0;
					}
					
				}
				
				$sheet->getStyle('G5'.':G'.$row)->getNumberFormat()->setFormatCode('#,##0');
				$sheet->getStyle('B5:J'.$row)->getAlignment()->setWrapText(true);
				$sheet->getStyle('B5:J'.$row)->applyFromArray(['alignment' => [ 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER] ]);
			}
			
			
			
	    	
	    	
	    	
	    	$nombreXlsx = 'Reporte Abastecimiento';
			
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