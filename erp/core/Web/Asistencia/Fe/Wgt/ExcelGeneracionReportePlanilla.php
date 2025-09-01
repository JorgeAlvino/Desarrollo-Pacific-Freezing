<?php

class Asistencia_Fe_Wgt_ExcelGeneracionReportePlanilla
{
	 
    public function render($id = '')
    {

        if($id == ''){
			exit();
		}

		$tblPlanillaReporte = new Asistencia_Ds_PlanillaReporte();
		
		$rsPlanillaReporte = $tblPlanillaReporte->Listado([
            'params' => $this->crearParamsKendo([
                [ 'field' => 'pla_rpo__edo_id', 'operator' => 'neq', 'value' => '7'],
                [ 'field' => 'pla_rpo_id', 'operator' => 'eq', 'value' => $id]
            ])
        ])['rs'][0];

		if(!$rsPlanillaReporte){
			exit();
		}

        $now = new DateTime('now');
			
        $inicio = new DateTime(preg_replace('/ \(.*\)$/', '', $rsPlanillaReporte['pla_rpo_fecha_inicio']));
        $inicio->setTimezone(new DateTimeZone('America/Lima'));
        
        $final = new DateTime(preg_replace('/ \(.*\)$/', '', $rsPlanillaReporte['pla_rpo_fecha_final']));
        $final->setTimezone(new DateTimeZone('America/Lima'));

        $intervalo = new DateInterval('P1D');
        
        $periodo = new DatePeriod($inicio, $intervalo, $final->add(new DateInterval('P1D')));

        $tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
		$rsPersonaReservaComedor = $tblPersonaReservaComedor->listadoReservasNuevo([
            'inicio' => $rsPlanillaReporte['pla_rpo_fecha_inicio'],
            'final' => $rsPlanillaReporte['pla_rpo_fecha_final'],
            'reservado' => 'true',
            'noReservado' => 'false',
            'atendido' => 'true'
        ]);

        $tblPedidoDetallePersonaDescuento = new Pedidos_Ds_PedidoDetallePersonaDescuento();

		$rsPedidoDetallePersonaDescuento = $tblPedidoDetallePersonaDescuento->Listado([
            'inicio' => $rsPlanillaReporte['pla_rpo_fecha_inicio'],
            'final' => $rsPlanillaReporte['pla_rpo_fecha_final']
        ]);


        $tblPersonaConcesionario = new Personas_Ds_PersonaConcesionario();
		$rsPersonaConcesionario = $tblPersonaConcesionario->getAll();

        $tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
			$idsTipoTrabajadorObrero = $tblEmpresaTipoTrabajador->getIdTipoTrabajadorObrero();

        $meses = ['January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo', 'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
                    'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre', 'October' => 'Octubre', 'November' => 'Noviembre','December' => 'Diciembre'];

        $objPHPExcel = new PHPExcel();

        $xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'].' '.$_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
        $xlsTitle = 'Listado de reservas de comida según los filtros realizados.';
        $xlsCategory = 'Listado de reservas.';
        
        $objPHPExcel->getProperties()->setCreator($xlsCreador)
                    ->setLastModifiedBy($xlsCreador)
                    ->setTitle($xlsTitle)
                    ->setSubject($xlsTitle)
                    ->setDescription($xlsTitle)
                    ->setKeywords($xlsCategory)
                    ->setCategory($xlsCategory);
                    
        $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);

        $sheet2 = $objPHPExcel->getActiveSheet();
        $sheet2->setTitle('PROG'); 

        $now = new DateTime();

        $style = [
            'font' => [
                'size' => 12
            ],
            'alignment' => [
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, // Centrar horizontalmente
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, // Centrar verticalmente
                //'wrapText' => true,
            ]
        ];
        
        $styleCabecera = [
            'font' => [
                'size' => 20
            ],
            'borders' => [
                'outline' => [
                    'style' => PHPExcel_Style_Border::BORDER_THICK
                ],
            ],
            'alignment' => [
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, // Centrar horizontalmente
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, // Centrar verticalmente
            ],
            'padding' => [
                'top' => 10,
                'bottom' => 10,
                'left' => 10,
                'right' => 10,
            ],
        ];
				
            $cabeceraSheet2 = array_merge(['Colaborador','DNI', 'Total Almuerzo', 'Total Cena', 'Total Importe Comedor', 'Total Indumentaria', 'Total Importe Indumentaria']);
            
            $sheet2->setTitle('PLANILLA'); 

            $sheet2->getRowDimension(2)->setRowHeight(50);
				
				$sheet2->setCellValue('A2', 'PLANILLA');
									
				$sheet2->getStyle('A2')->getAlignment()->setWrapText(true);

                $sheet2->mergeCells('A2:G2');
                $sheet2->getStyle('A2:G2')->applyFromArray($styleCabecera);
            
            //$sheet2->fromArray( $cabeceraSheet2, NULL, 'A5' );
            
            $styleArray2 = array(
                'font' => array(
                    'bold' => false,
                    'color' => [
                        'rgb' => 'FFFFFF',
                        ],
                        'size' => 12
                        ),
                        'alignment' => array(
                            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                            'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
                        ),
                        'fill' => array(
                            'type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
                            'startcolor' => array(
                                'argb' => '4BACC6',
                            ),
                            'endcolor' => array(
                                'argb' => '4BACC6',
                            ),
                        ),
                        'padding' => [
                            'top' => 10,
                            'bottom' => 10,
                            'left' => 10,
                            'right' => 10,
                        ]
                    );
            
            $row = 0;

            foreach($cabeceraSheet2 as $key => $item){
					
                $column = $sheet2->getColumnDimensionByColumn($row)->getcolumnIndex();
                
                if($row > 1){
                    
                   
                    $sheet2->mergeCells($column.'5:'.$column.'6');
                    $sheet2->setCellValue($column.'5', $item);
                    $sheet2->getStyle($column.'5')->applyFromArray($styleArray2);
                    $sheet2->getColumnDimensionByColumn($key)->setWidth(25);

                }else{
                    
                    $sheet2->mergeCells($column.'5:'.$column.'6');
                    $sheet2->setCellValue($column.'5', $item);
                    $sheet2->getStyle($column.'5')->applyFromArray($styleArray2);
                    $sheet2->getColumnDimension($column)->setAutoSize(true);
                    
                }
                
                $row++;
            }
        
            $rowsTwo = 7;
            
            if(count($rsPersonaReservaComedor['rs']) > 0){
                foreach($rsPersonaReservaComedor['rs'] as $key => $item){
                
                    $sheet2->setCellValue('A'.$rowsTwo, $item['prs_name'])
                       ->setCellValueExplicit('B'.$rowsTwo, $item['prs_doi_numero'],PHPExcel_Cell_DataType::TYPE_STRING);
                       
                       $rowDate = 3;
                       
                       $totalAlmuerzoCount = 0;
						$totalCenaCount = 0;
						$totalAlmuerzoPrice = 0;
						$totalCenaPrice = 0;
						
						$explodeTipo = explode(',', $item['_prc_tipo_reserva']);
						$explodeConcesionario = explode(',', $item['_prc_id_concesionario']);
						
						foreach($explodeTipo as $indice => $tipo){
							
							if($tipo == 1){
								 $totalAlmuerzoCount++;

								if(in_array($item['phe_etr_id'], $idsTipoTrabajadorObrero)){
											
									$totalAlmuerzoPrice += $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_almuerzo_obrero'];

								}else{

									$totalAlmuerzoPrice += $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_almuerzo_empleado'];

								}
								 
							}
							
							if($tipo == 2){
								 $totalCenaCount++;

								if(in_array($item['phe_etr_id'], $idsTipoTrabajadorObrero)){
											
									$totalCenaPrice += $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_cena_obrero'];

								}else{

									$totalCenaPrice += $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_cena_empleado'];

								}
								 
							}
							
						}

                      
                    $rowcolumn = $sheet2->getColumnDimensionByColumn($rowDate)->getcolumnIndex();
                    
                    $sheet2->setCellValue('C'.$rowsTwo, $totalAlmuerzoCount);
                    $sheet2->getStyle('C'.$rowsTwo)->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FDE9D9']]]);
                    
                    $rowDate++;
                    $rowcolumn = $sheet2->getColumnDimensionByColumn($rowDate)->getcolumnIndex();
                    $sheet2->setCellValue('D'.$rowsTwo, $totalCenaCount);
                    $sheet2->getStyle('D'.$rowsTwo)->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FDE9D9']]]);

                    $sheet2->setCellValue('E'.$rowsTwo, $totalAlmuerzoPrice + $totalCenaPrice);
                    $sheet2->getStyle('E'.$rowsTwo)->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FDE9D9']]]);
                    
                    $sheet2->getStyle('A'.$rowsTwo.':'.$rowcolumn.$rowsTwo)->applyFromArray($style);
                    $sheet2->getStyle('A'.$rowsTwo.':'.$rowcolumn.$rowsTwo)->getAlignment()->setWrapText(true);
                    $sheet2->getRowDimension($rowsTwo)->setRowHeight(40);
                    
                    $sheet2->getStyle('A'.$rowsTwo)->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'DAEEF3']]]);

                    if($rsPedidoDetallePersonaDescuento['total'] > 0){

                        foreach($rsPedidoDetallePersonaDescuento['rs'] as $descuento){

                            if($descuento['prs_doi_numero'] == $item['prs_doi_numero']){

                                $sheet2->setCellValue('F'.$rowsTwo, $descuento['pdd_cantidad']);
                                $sheet2->setCellValue('G'.$rowsTwo, $descuento['pdc_monto_dscto']);

                            }

                        }

                    }
                    
                    $rowsTwo++;
                }
            
            
                $sheet2->setCellValue('A'.$rowsTwo, 'Total General');
                $sheet2->getStyle('A'.$rowsTwo.':'.$rowcolumn.$rowsTwo)->applyFromArray(['font' => ['bold' => true, 'size' => 12],'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER]]);
                $sheet2->getStyle('A'.$rowsTwo.':'.$rowcolumn.$rowsTwo)->getAlignment()->setWrapText(true);
                $sheet2->getRowDimension($rowsTwo)->setRowHeight(20);
                
                $rowTotal = 0;
                
                foreach($cabeceraSheet2 as $key => $item){
                    
                    $column = $sheet2->getColumnDimensionByColumn($rowTotal)->getcolumnIndex();
                    
                    if($rowTotal > 1){

                        $sheet2->setCellValue($column.$rowsTwo, '=SUM('.$column.'7:'.$column.($rowsTwo - 1).')');
                        
                        
                    }
                    
                    $rowTotal++;
                }
                
               
                
            }
        


        $sheet2->setSelectedCell('A2');

        try{

            $directorio = 'planilla' . DS . 'planilla_'.$rsPlanillaReporte['pla_rpo_id'].'_'.(new DateTime('now'))->format('Ymd_His').'.xlsx';

            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
            $objWriter->save(DATA_DIR . DS . $directorio);
    
            if(file_exists(DATA_DIR . DS . $directorio)){

                $tblPlanillaReporte->update([
                    'pla_rpo_nombre' => 'planilla_'.$rsPlanillaReporte['pla_rpo_id'],
                    'pla_rpo_extension' => 'xlsx',
                    'pla_rpo_directorio' => $directorio
                ], ['conditions' => 'pla_rpo_id = ?', 'bind' => [$rsPlanillaReporte['pla_rpo_id']]]);

                return $directorio;

            }
    
            return 'Error de directorio';

            
        } catch(Exception $e){
            
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit();
            
        }

        

    }


    function crearParamsKendo(array $filtros, string $logic = 'and', ?int $skip = null, ?int $take = null): string {

        $operadoresSinValor = ['isnull', 'isnotnull', 'isempty', 'isnotempty'];
    
        $obj = [
            'filter' => [
                'logic' => $logic,
                'filters' => array_map(function ($filtro) use ($operadoresSinValor) {
                    return [
                        'field'    => $filtro['field'],
                        'operator' => $filtro['operator'],
                        'value'    => in_array($filtro['operator'], $operadoresSinValor)
                                        ? ''
                                        : ($filtro['value'] ?? '')
                    ];
                }, $filtros),
            ]
        ];
    
        // Solo se agregan si fueron especificados
        if ($skip !== null) {
            $obj['skip'] = $skip;
        }
        if ($take !== null) {
            $obj['take'] = $take;
            $obj['pageSize'] = $take;
        }
    
        return json_encode([$obj]);
    }
}