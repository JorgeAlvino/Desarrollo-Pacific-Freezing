<?php

class Ventas_Fe_Wgt_ExcelGeneracionProgramacion
{
	 
    public function render($id = '')
    {

        if($id == ''){
			exit();
		}

		$tblVentaProgramacion = new Ventas_Ds_VentaProgramacion();
		
		$rsVentaProgramacion = $tblVentaProgramacion->Listado(['id' => $id], '')['rs'][0];

		if(!$rsVentaProgramacion){
			exit();
		}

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

        $sheet = $objPHPExcel->getActiveSheet();
        $sheet->setTitle('PROG'); 

        $sheet->mergeCells('A3:B3');
        
        $sheet->setCellValue('A3', 'PROGRAMACIÓN '.$rsVentaProgramacion['emp_abreviatura']);
        $sheet->getStyle('A3')->getFont()->setBold(true);
        //$sheet->getStyle('A3')->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_RED);
        $sheet->mergeCells('A4:B4');
        $sheet->setCellValue('A4', 'SEMANA '. $rsVentaProgramacion['ven_prog_semana']);
        $sheet->getStyle('A4')->getFont()->setBold(true);
        $sheet->getStyle('A4')->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_BLUE);

        $sheet->setCellValue('A6', 'DEL:');
        $sheet->getStyle('A6')->getFont()->setBold(true);
        $sheet->mergeCells('B6:C6');

        $fechaSemanaInicio = new DateTime($rsVentaProgramacion['ven_prog_semana_inicio']);
        $fechaSemanaFinal = new DateTime($rsVentaProgramacion['ven_prog_semana_final']);
        
        $sheet->setCellValue('B6', $fechaSemanaInicio->format('d').' AL '. $fechaSemanaFinal->format('d').' DE '. mb_strtoupper($meses[$fechaSemanaFinal->format('F')]). ' DEL '. $fechaSemanaFinal->format('Y'));
        $sheet->setCellValue('A7', 'MES:');
        $sheet->getStyle('A7')->getFont()->setBold(true);
        $sheet->mergeCells('B7:C7');
        $sheet->setCellValue('B7', mb_strtoupper($meses[$fechaSemanaFinal->format('F')]). ' '. $fechaSemanaFinal->format('Y'));
        $sheet->mergeCells('A9:F9');
        $sheet->setCellValue('A9', 'CONTENEDORES LLENADOS EN '. mb_strtoupper($rsVentaProgramacion['loc_nombre']) .'  -  EXPORTADOR '. mb_strtoupper($rsVentaProgramacion['emp_nombre']));
        $sheet->getStyle('A9')->getFont()->setBold(true);
        $sheet->getStyle('A9')->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_BLUE);
        $sheet->getStyle('A9')->getFont()->setSize(8);

        $cabecera = ['OP', 'CLIENTE / CONSIGNAT', 'DESTINO', ' FCL ', 'PRODUCTO', 'CÓDIGO CONTABLE', 'PESO NETO (KG)', ' BULTOS ', 'PESO BRUTO (TM)', ' NAVE ', '  BOOKING  ', ' ST ', 'PLAZO DE CANCE / ROLEA', 'CARGAR DESDE', 'CARGAR HASTA', 'ETA PAITA', 'ETA DESTINO', ' T.T ', '  AGENTE  ', 'RETIRO DE CNTR', 'INGRESO DE CNTR LLENO', '  PAQUETE  ', '   OBSERVACIONES   ']; // Se agrega espacios en algunas columnas para que se adecue bien en el excel

        $sheet->fromArray( $cabecera, NULL, 'A11' );

        //$sheet->getColumnDimension('D')->setWidth(10);
            
        foreach($cabecera as $key => $item){
            
            $sheet->getColumnDimensionByColumn($key)->setAutoSize(true);
            
        }

        $sheet->calculateColumnWidths();

        $sheet->getStyle('A11:W11')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A11:W11')->getFill()->getStartColor()->setRGB('FFF2CC');
        $sheet->getStyle('A11:W11')->getFont()->setBold(true);
        $sheet->getStyle('A11:W11')->getFont()->setSize(9);
        $sheet->getStyle('A11:W11')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $sheet->getStyle('A11:W11')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->getRowDimension(11)->setRowHeight(30);
        $sheet->getStyle('A11:W11')->getAlignment()->setWrapText(true);

        $tblVentaProgramacionOrdenProduccion = new Ventas_Ds_VentaProgramacionOrdenProduccion();
        $rsVentaProgramacionOrdenProduccion = $tblVentaProgramacionOrdenProduccion->Listado(['programacion' => $rsVentaProgramacion['ven_prog_id']],[]);

        if($rsVentaProgramacionOrdenProduccion['total'] > 0){

            $row = 12;
            $totalContenedor = 0;

            foreach($rsVentaProgramacionOrdenProduccion['rs'] as $ordenProduccion){

                $totalContenedor += $ordenProduccion['ven_prog_ord_prod_contenedor'];
                
                $sheet->setCellValue('A'.$row, $ordenProduccion['ven_arc_numero']);
                $sheet->setCellValue('B'.$row, $ordenProduccion['ven_ord_prod_cliente']);
                $sheet->getStyle('B'.$row)->getFont()->setBold(true);
                $sheet->getStyle('B'.$row)->getFont()->getColor()->setRGB('0070C0');

                $sheet->setCellValue('C'.$row, $ordenProduccion['ven_prog_destino']);
                $sheet->setCellValue('D'.$row, $ordenProduccion['ven_prog_ord_prod_contenedor']);

                $sheet->getStyle('D'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                $sheet->getStyle('D'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

                $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();
                $rsVentaProgramacionOrdenProduccionProducto = $tblVentaProgramacionOrdenProduccionProducto->Listado(['programacionOrdenProduccion' => $ordenProduccion['ven_prog_ord_prod_id'], 'excel' => 1],[]);

                if($rsVentaProgramacionOrdenProduccionProducto['total'] > 0){

                    $rowInicial = $row;

                    foreach($rsVentaProgramacionOrdenProduccionProducto['rs'] as $ordenProduccionProducto){

                        $sheet->setCellValue('E'.$row, $ordenProduccionProducto['ven_ord_prod_prodc_titulo']);
                        $sheet->getStyle('E'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('E'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');
                        
                        $sheet->setCellValueExplicit('F'.$row, $ordenProduccionProducto['art_codigo'],PHPExcel_Cell_DataType::TYPE_STRING);
                        $sheet->getStyle('F'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('F'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');
                        
                        $sheet->setCellValue('G'.$row, $ordenProduccionProducto['ven_prog_ord_prod_prodc_cantidad']);
                        $sheet->getStyle('G'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('G'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');
                        
                        $sheet->setCellValue('H'.$row, $ordenProduccionProducto['ven_prog_ord_prod_prodc_bulto']);
                        
                        $sheet->setCellValue('C'.$row, $ordenProduccion['ven_ord_prod_destino']);
                        $sheet->setCellValue('D'.$row, $ordenProduccion['ven_prog_ord_prod_contenedor']);

                        $sheet->getStyle('D'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('D'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

                        $sheet->getRowDimension($row)->setRowHeight(30);

                        $sheet->getStyle('A12'.':W'.$row)->getAlignment()->setWrapText(true);
                        $sheet->getStyle('A12:W'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

                        $sheet->getStyle('L'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('L'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

                        $sheet->getStyle('M'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('M'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

                        $sheet->getStyle('O'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('O'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

                        $sheet->getStyle('A'.$row.':W'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

                        $row++;

                    }

                    $row--;

                    $sheet->mergeCells('D'.$rowInicial.':D'.$row);
                    $sheet->mergeCells('I'.$rowInicial.':I'.$row);
                    $sheet->setCellValue('I'.$rowInicial, 'PAYLOAD' );

                }
                
                $row++;
            }

            $sheet->setCellValue('D'.$row, $totalContenedor);
            $sheet->getStyle('D'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
            //$sheet->getStyle('D'.$row)->getAlignment()->setWrapText(true);

        }


        // $tblVentaProgramacionProducto = new Ventas_Ds_VentaProgramacionProducto();
        // $rsVentaProgramacionProducto = $tblVentaProgramacionProducto->getAllNuevo(['ven_prog_prod__ven_prog_id =' => $rsVentaProgramacion['ven_prog_id'], 'ven_prog_prod_estado !=' => 'Eliminado', 'ven_prog_prod_excel =' => '1']);

        // $row = 12;

        // $sheet->setCellValue('A'.$row, $rsVentaProgramacion['ven_prog_numero']);
        // $sheet->setCellValue('B'.$row, $rsVentaProgramacion['ven_prog_cliente']);
        // $sheet->getStyle('B'.$row)->getFont()->setBold(true);
        // $sheet->getStyle('B'.$row)->getFont()->getColor()->setRGB('0070C0');

        // $sheet->setCellValue('C'.$row, $rsVentaProgramacion['ven_prog_destino']);
        // $sheet->setCellValue('D'.$row, $rsVentaProgramacion['ven_arc_contenedor']);

        // $sheet->getStyle('D'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        // $sheet->getStyle('D'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');
        
        // if(count($rsVentaProgramacionProducto) > 0){

        //     foreach($rsVentaProgramacionProducto as $producto){

        //         $sheet->setCellValue('E'.$row, $producto['ven_prog_prod_nombre']);
        //         $sheet->getStyle('E'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        //         $sheet->getStyle('E'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

        //         $sheet->setCellValueExplicit('F'.$row, $producto['ven_prog_prod_codigo'],PHPExcel_Cell_DataType::TYPE_STRING);
        //         $sheet->getStyle('F'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        //         $sheet->getStyle('F'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

        //         $sheet->setCellValue('G'.$row, $producto['ven_prog_prod_peso_neto']);
        //         $sheet->getStyle('G'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        //         $sheet->getStyle('G'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

        //         $sheet->setCellValue('H'.$row, $rsVentaProgramacion['ven_prog_prod_bulto']);
        //         //$sheet->setCellValue('D'.$row, $rsVentaProgramacion['ven_arc_contenedor']);

        //         $sheet->getRowDimension($row)->setRowHeight(30);

        //         $sheet->getStyle('A12'.':W'.$row)->getAlignment()->setWrapText(true);
        //         $sheet->getStyle('A12:W'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        //         $sheet->getStyle('L'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        //         $sheet->getStyle('L'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

        //         $sheet->getStyle('M'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        //         $sheet->getStyle('M'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

        //         $sheet->getStyle('O'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        //         $sheet->getStyle('O'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

        //         $sheet->getStyle('A'.$row.':W'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

        //         $row++;

        //     }

        //     $sheet->mergeCells('D12:D'.($row - 1));
        //     $sheet->mergeCells('I12:I'.($row - 1));
        //     $sheet->setCellValue('I12', 'PAYLOAD' );

        // }

        $sheet->setSelectedCell('A3');

        try{

            $tblVentaProgramacionVersion = new Ventas_Ds_VentaProgramacionVersion();
        
            $rsVentaProgramacionVersion = $tblVentaProgramacionVersion->getRowNuevo(['ven_prog_v__ven_prog_id =' => $rsVentaProgramacion['ven_prog_id'], 'ven_prog_v_estado =' => 'Registrado']);
    
            if(!$rsVentaProgramacionVersion){

                $rsVentaProgramacionVersiones = $tblVentaProgramacionVersion->getAllNuevo(['ven_prog_v__ven_prog_id =' => $rsVentaProgramacion['ven_prog_id'], 'ven_prog_v_estado !=' => 'Eliminado']);

                //$directorio = 'ventas' . DS . 'programacion' . DS . strtolower($rsVentaProgramacion['ven_prog__ven_ord_prod_tipo']) . DS . 'programacion_'.strtolower($rsVentaProgramacion['ven_prog__ven_ord_prod_tipo']).'_'.$rsVentaProgramacion['ven_prog_id'].'_'.(new DateTime('now'))->format('Ymd_His').'.xlsx';
                $directorio = 'ventas' . DS . 'programacion' . DS . 'programacion_'.$rsVentaProgramacion['ven_prog_id'].'_'.(new DateTime('now'))->format('Ymd_His').'.xlsx';

                $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                $objWriter->save(DATA_DIR . DS . $directorio);
    
                if(file_exists(DATA_DIR . DS . $directorio)){

                    $rsVentaProgramacionVersion = $tblVentaProgramacionVersion->insert([
                        'ven_prog_v__ven_prog_id'   => $rsVentaProgramacion['ven_prog_id'],
                        'ven_prog_v_nombre'         => 'Programacion-'.$rsVentaProgramacion['ven_prog_id'],
                        'ven_prog_v_extension'      => 'xlsx',
                        'ven_prog_v_directorio'     => $directorio,
                        'ven_prog_v_orden'          => count($rsVentaProgramacionVersiones)
                    ]);
    
                    return $directorio;
    
                }
    
                return 'Error de directorio';
    
            }

            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
            $objWriter->save(DATA_DIR . DS . $rsVentaProgramacionVersion['ven_prog_v_directorio']);
    
            return $rsVentaProgramacionVersion['ven_prog_v_directorio'];

            
        } catch(Exception $e){
            
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit();
            
        }

        

    }
}