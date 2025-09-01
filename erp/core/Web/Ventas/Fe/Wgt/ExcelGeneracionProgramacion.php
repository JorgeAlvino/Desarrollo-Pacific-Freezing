<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class Ventas_Fe_Wgt_ExcelGeneracionProgramacion
{
	 
    public function render($id = '')
    {

        if($id == ''){
			exit();
		}

		$tblVentaProgramacion = new Ventas_Ds_VentaProgramacion();
		
		$rsVentaProgramacion = $tblVentaProgramacion->Listado(['id' => $id, 'joins' => [ 'localidad' => true, 'empresa' => true]])['rs'][0];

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

        $sheet->getColumnDimensionByColumn(1)->setWidth(25);

        $totalcaracteres = 25;

        $contenido = 'Ménsaje con Tíldes para Prúebas de Téstéo . - , "" @ ABCDEFGHIJKLMNOPQRSTUVWXYZ';

        $caracteres = mb_strlen($contenido, 'UTF-8');

        $sheet->setCellValue('B9',$contenido);

        if($caracteres > $totalcaracteres){

            $d = $caracteres / $totalcaracteres;

            $x = ceil($d);

            $sheet->getRowDimension(9)->setRowHeight(15 + (10 * $x));
            $sheet->getStyle('B9')->getAlignment()->setWrapText(true);
            $sheet->getStyle('B9')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        }

        //$sheet->getColumnDimension('A')->setWidth(50);
        //$sheet->setCellValue('A2','Mensaje de la empresa. Mensaje de la empresa. Mensaje de la empresa.  Mensaje de la empresa. mas texto en el mensaje de la empresa para tener una prueba mas larga del texto.');
        //$sheet->getColumnDimensionByColumn(0)->setWidth(50);
        //$sheet->getRowDimension(1)->setRowHeight(-1);
        //$sheet->getStyle('A2')->getAlignment()->setWrapText(true);
        //$sheet->getStyle('A2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        

        
        // $sheet->getStyle('A2')->getAlignment()->setWrapText(true);

        // $anchoColumna = $sheet->getColumnDimension('A')->getWidth();
        // $altoFila = $sheet->getRowDimension(2)->getRowHeight();

        // $sheet->setCellValue('B9','Mensaje de la empresa. Mensaje de la empresa. Mensaje de la empresa.  Mensaje de la empresa. mas texto en el mensaje de la empresa para tener una prueba mas larga del texto.');
        // $sheet->getStyle('B9')->getAlignment()->setWrapText(true);
        // $sheet->getRowDimension(9)->setRowHeight(-1);
        // $sheet->getStyle('B9')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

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

        $cabecera = ['OP', 'CLIENTE / CONSIGNAT', ' DESTINO ', ' FCL ', 'PRODUCTO', 'CÓDIGO CONTABLE', 'PESO NETO (KG)', ' BULTOS ', 'PESO BRUTO (TM)', 'LOCALIDAD EMBARQUE' , ' NAVE ', '  BOOKING  ', ' ST ', 'PLAZO DE CANCE / ROLEA', 'CARGAR DESDE', 'CARGAR HASTA', 'ETA PAITA', 'ETA DESTINO', ' T.T ', '  AGENTE  ', 'RETIRO DE CNTR', 'INGRESO DE CNTR LLENO', '  PAQUETE  ', 'OBSERVACIONES     VENTAS', 'OBSERVACIONES EXPORTACIONES', 'OBSERVACIONES CALIDAD']; // Se agrega espacios en algunas columnas para que se adecue bien en el excel

        $sheet->fromArray( $cabecera, NULL, 'A11' );

        //$sheet->getColumnDimension('K')->setWidth(50);
        //$sheet->getColumnDimension('X')->setWidth(100);
            
        foreach($cabecera as $key => $item){
            
            //$sheet->getColumnDimensionByColumn(1)->setAutoSize(true);
            
        }
        
        //$sheet->getColumnDimensionByColumn(1)->setAutoSize(true);
        //$sheet->getColumnDimension('B')->setWidth(50);
        //$sheet->setCellValue('B9','Mensaje de la empresa. Mensaje de la empresa. Mensaje de la empresa.  Mensaje de la empresa. mas texto en el mensaje de la empresa para tener una prueba mas larga del texto.');
        //$sheet->getStyle('B9')->getAlignment()->setWrapText(true);
        //$sheet->getRowDimension(9)->setRowHeight(-1);
        //$sheet->getStyle('B9')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        //$this->ajustarAlturaFilasPreciso($sheet, ['A', 'B', 'C', 'D']);

        //$sheet->calculateColumnWidths();

        $sheet->getStyle('A11:Z11')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A11:Z11')->getFill()->getStartColor()->setRGB('FFF2CC');
        $sheet->getStyle('A11:Z11')->getFont()->setBold(true);
        $sheet->getStyle('A11:Z11')->getFont()->setSize(9);
        $sheet->getStyle('A11:Z11')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $sheet->getStyle('A11:Z11')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        //$sheet->getRowDimension(11)->setRowHeight(30);
        $sheet->getStyle('A11:Z11')->getAlignment()->setWrapText(true);

        $tblVentaProgramacionOrdenProduccion = new Ventas_Ds_VentaProgramacionOrdenProduccion();
        $rsVentaProgramacionOrdenProduccion = $tblVentaProgramacionOrdenProduccion->Listado([
            'params' => $this->crearParamsKendo([
				[ 'field' => 'ven_prog_ord_prod__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
				[ 'field' => 'ven_prog_ord_prod__ven_prog_id', 'operator' => 'eq', 'value' => $rsVentaProgramacion['ven_prog_id']]
			]),
            'joins' => [
                'orden_produccion' => true,
                'orden_produccion_destino' => true,
                'archivo' => true,
                'archivo_puerto_descarga' => true,
                'archivo_empresa_comprador' => true,
                'localidad_llenado' => true,
                'exportaciones_nave' => true,
                'exportaciones_st' => true,
                'exportaciones_agente' => true,
                'exportaciones_cntr_r' => true,
                'exportaciones_cntr_i' => true,
                'exportaciones_paquete' => true
                ]
            ]);

        if($rsVentaProgramacionOrdenProduccion['total'] > 0){

            $row = 12;
            $totalContenedor = 0;

            foreach($rsVentaProgramacionOrdenProduccion['rs'] as $ordenProduccion){

                $totalContenedor += $ordenProduccion['ven_prog_ord_prod_contenedor'];
                
                $sheet->setCellValue('A'.$row, $ordenProduccion['ven_arc_numero'] .'-'. $ordenProduccion['ven_prog_ord_prod_contenedor']);
                $sheet->setCellValue('B'.$row, $ordenProduccion['ven_ord_prod_cliente'] ?? $ordenProduccion['ven_arc_comprador_nombre'] ?? $ordenProduccion['ven_emp_nombre_c'] ?? str_repeat('-', 10));
                $sheet->getStyle('B'.$row)->getFont()->setBold(true);
                $sheet->getStyle('B'.$row)->getFont()->getColor()->setRGB('0070C0');

                $sheet->setCellValue('C'.$row, ( empty($ordenProduccion['ven_prt_id_od']) ? $ordenProduccion['ven_prt_nombre_d'] : $ordenProduccion['ven_prt_nombre_od'] ));
                $sheet->getStyle('C'.$row)->getFont()->setBold(true);
                $sheet->setCellValue('D'.$row, $ordenProduccion['ven_prog_ord_prod_contenedor']);

                if(empty($ordenProduccion['ven_prog_ord_prod_peso_bruto'])){

                    $sheet->setCellValue('I'.$row,  'Payload');
                    $sheet->getStyle('I'.$row)->getFont()->setBold(true);

                }else{

                    $sheet->setCellValue('I'.$row, $ordenProduccion['ven_prog_ord_prod_peso_bruto']);
                    $sheet->getStyle('I'.$row)->getFont()->setBold(true);
                    $sheet->getStyle('I'.$row)->getFont()->getColor()->setRGB('FF0000');

                }

                $sheet->setCellValue('I'.$row, (empty($ordenProduccion['ven_prog_ord_prod_peso_bruto']) ? 'Payload' : $ordenProduccion['ven_prog_ord_prod_peso_bruto']));

                $sheet->setCellValue('J'.$row, $ordenProduccion['loc_nombre']);

                $sheet->setCellValue('K'.$row, (($ordenProduccion['exp_nav_empresa']) ? $ordenProduccion['exp_nav_empresa'] : '').(($ordenProduccion['exp_nav_barco']) ? ' / '.$ordenProduccion['exp_nav_barco'] : '').(($ordenProduccion['exp_nav_numero']) ? ' '.$ordenProduccion['exp_nav_numero'] : ''));

                $sheet->setCellValue('L'.$row, $ordenProduccion['ven_prog_ord_prod_booking']);

                $sheet->setCellValue('M'.$row, $ordenProduccion['exp_st_descripcion']);

                $sheet->setCellValue('N'.$row, ($ordenProduccion['ven_prog_ord_prod_plazo_cancelacion']) ? (new DateTime($ordenProduccion['ven_prog_ord_prod_plazo_cancelacion']))->format('d-m-Y') : '');

                $sheet->setCellValue('O'.$row, ($ordenProduccion['ven_prog_ord_prod_cargar_desde']) ? (new DateTime($ordenProduccion['ven_prog_ord_prod_cargar_desde']))->format('d-m-Y') : '');

                $sheet->setCellValue('P'.$row, ($ordenProduccion['ven_prog_ord_prod_cargar_hasta']) ? (new DateTime($ordenProduccion['ven_prog_ord_prod_cargar_hasta']))->format('d-m-Y') : '');

                $sheet->setCellValue('Q'.$row, ($ordenProduccion['ven_prog_ord_prod_eta_paita']) ? (new DateTime($ordenProduccion['ven_prog_ord_prod_eta_paita']))->format('d-m-Y') : '');

                $sheet->setCellValue('R'.$row, ($ordenProduccion['ven_prog_ord_prod_eta_destino']) ? (new DateTime($ordenProduccion['ven_prog_ord_prod_eta_destino']))->format('d-m-Y') : '');

                if($ordenProduccion['ven_prog_ord_prod_eta_paita'] && $ordenProduccion['ven_prog_ord_prod_eta_destino']){

                    $etaPaita = new DateTime($ordenProduccion['ven_prog_ord_prod_eta_paita']);
                    $etaDestino = new DateTime($ordenProduccion['ven_prog_ord_prod_eta_destino']);
                    $diferencia = $etaPaita->diff($etaDestino);
                    $dias = $diferencia->days;

                }

                $sheet->setCellValue('S'.$row, $dias ?? '');

                $sheet->setCellValue('T'.$row, $ordenProduccion['exp_agn_descripcion']);

                $sheet->setCellValue('U'.$row, $ordenProduccion['exp_cntr_descripcion_r']);

                $sheet->setCellValue('V'.$row, $ordenProduccion['exp_cntr_descripcion_i']);

                $sheet->setCellValue('W'.$row, $ordenProduccion['exp_pqt_descripcion']);

                if(!empty($ordenProduccion['ven_prog_ord_prod_observacion_venta'])){

                    $saltos = 0;
                    $text = $ordenProduccion['ven_prog_ord_prod_observacion_venta'];

                    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

                    $text = preg_replace_callback(
                        '/<br\s*\/?>/i', 
                        function($matches) use ($saltos) {
                            $saltos++;
                            return "\r\n";
                        }, 
                        $text
                    );

                    $text = preg_replace_callback(
                        '/<\/p>/i', 
                        function($matches) use ($saltos) {
                            $saltos += 2;
                            return "\r\n\r\n";
                        }, 
                        $text
                    );

                    $text = strip_tags($text);
                    
                    $text = trim($text);

                    $sheet->setCellValue('X'.$row, $text);

                    $sheet->getStyle('X'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                    $sheet->getStyle('X'.$row)->getFill()->getStartColor()->setRGB('FFFF00');
                    $sheet->getStyle('X'.$row)->getFont()->setBold(true);

                }


                $sheet->setCellValue('Y'.$row, $ordenProduccion['ven_prog_ord_prod_observacion_exportaciones']);

                $sheet->setCellValue('Z'.$row, $ordenProduccion['ven_prog_ord_prod_observaciones_calidad']);

                $sheet->getStyle('D'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                $sheet->getStyle('D'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

                $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                $rsVentaProgramacionOrdenProduccionProducto = $tblVentaProgramacionOrdenProduccionProducto->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_prog_ord_prod_prodc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                        [ 'field' => 'ven_prog_ord_prod_prodc__ven_prog_ord_prod_id', 'operator' => 'eq', 'value' => $ordenProduccion['ven_prog_ord_prod_id']]
                    ]),
                    'joins' => 
                        [
                            'orden_produccion_producto' => true,
                            'producto' => true,
                            'articulo' => true
                        ]
                    ]);

                if($rsVentaProgramacionOrdenProduccionProducto['total'] > 0){

                    $rowInicial = $row;

                    foreach($rsVentaProgramacionOrdenProduccionProducto['rs'] as $ordenProduccionProducto){

                        $sheet->setCellValue('E'.$row, $ordenProduccionProducto['ven_ord_prod_prodc_codigo'] ?? $ordenProduccionProducto['ven_prod_codigo_op']);
                        $sheet->getStyle('E'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('E'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');
                        
                        $sheet->setCellValueExplicit('F'.$row, $ordenProduccionProducto['art_codigo'],PHPExcel_Cell_DataType::TYPE_STRING);
                        $sheet->getStyle('F'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('F'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');
                        
                        $sheet->setCellValue('G'.$row, $this->formatearNumero($ordenProduccionProducto['ven_prog_ord_prod_prodc_cantidad']));
                        $sheet->getStyle('G'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('G'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');
                        $sheet->getStyle('G'.$row)->getFont()->setBold(true);
                        
                        $sheet->setCellValue('H'.$row, $this->formatearNumero($ordenProduccionProducto['ven_prog_ord_prod_prodc_bulto']));
                        $sheet->getStyle('H'.$row)->getFont()->setBold(true);
                        
                        //$sheet->setCellValue('C'.$row, $ordenProduccion['ven_ord_prod_destino'] ?? $ordenProduccion['ven_prt_nombre_d'].', '.$ordenProduccion['ven_prt_pais_d']);
                        //$sheet->setCellValue('D'.$row, $ordenProduccion['ven_prog_ord_prod_contenedor']);

                        $sheet->getStyle('D'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('D'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

                        $sheet->getRowDimension($row)->setRowHeight(30);

                        $sheet->getStyle('A12:Z'.$row)->getAlignment()->setWrapText(true);
                        //$sheet->getStyle('A12:Z'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                        
                        $sheet->getStyle('L'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('L'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

                        $sheet->getStyle('M'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('M'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

                        $sheet->getStyle('O'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('O'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

                        $sheet->getStyle('A'.$row.':Z'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

                        $row++;

                    }

                    $row--;

                    $sheet->mergeCells('D'.$rowInicial.':D'.$row);
                    $sheet->mergeCells('I'.$rowInicial.':I'.$row);
                    //$sheet->setCellValue('I'.$rowInicial, ($ordenProduccion['ven_prog_ord_prod_prodc_peso_bruto']) ? $ordenProduccion['ven_prog_ord_prod_prodc_peso_bruto'] : '');
                    $sheet->mergeCells('J'.$rowInicial.':J'.$row);
                    $sheet->mergeCells('K'.$rowInicial.':K'.$row);
                    //$sheet->getStyle('K'.$row)->getAlignment()->setWrapText(true);
                    $sheet->getColumnDimension('K')->setAutoSize(true);
                    $sheet->mergeCells('L'.$rowInicial.':L'.$row);
                    $sheet->mergeCells('M'.$rowInicial.':M'.$row);
                    $sheet->mergeCells('N'.$rowInicial.':N'.$row);
                    $sheet->mergeCells('O'.$rowInicial.':O'.$row);
                    $sheet->mergeCells('P'.$rowInicial.':P'.$row);
                    $sheet->mergeCells('Q'.$rowInicial.':Q'.$row);
                    $sheet->mergeCells('R'.$rowInicial.':R'.$row);
                    $sheet->mergeCells('S'.$rowInicial.':S'.$row);
                    $sheet->mergeCells('T'.$rowInicial.':T'.$row);
                    $sheet->mergeCells('U'.$rowInicial.':U'.$row);
                    $sheet->mergeCells('V'.$rowInicial.':V'.$row);
                    $sheet->mergeCells('W'.$rowInicial.':W'.$row);

                    // $celdas = ($row - $rowInicial) + 1;
                    // $tamañoceldas = $celdas * 30;
                    // $tamañosaltos = $saltos * 15;

                    // if($tamañoceldas < $t)

                    // $t = ($saltos * 15) - $dif;
                    // $d = $t / $dif;

                    // for($x = 0; $x < $dif; $x++){



                    // }


                    //$sheet->getRowDimension($row)->setRowHeight($d);
                    $sheet->getStyle('X'.$rowInicial.':X'.$row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
                    $sheet->mergeCells('X'.$rowInicial.':X'.$row);
                    $sheet->mergeCells('Y'.$rowInicial.':Y'.$row);
                    $sheet->mergeCells('Z'.$rowInicial.':Z'.$row);

                }

                $sheet->getStyle('A'.$row.':Z'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
                $sheet->getStyle('A12:W'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                
                
                $row++;
            }

            $sheet->setCellValue('D'.$row, $totalContenedor);
            $sheet->getStyle('D'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        }

        $sheet->getStyle('X'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

        $sheet->setSelectedCell('A3');

        try{

            $tblVentaProgramacionVersion = new Ventas_Ds_VentaProgramacionVersion();

            $rsVentaProgramacionVersion = $tblVentaProgramacionVersion->Listado(['programacion' => $rsVentaProgramacion['ven_prog_id']]);

            if($rsVentaProgramacionVersion['total'] > 0 && $rsVentaProgramacionVersion['rs'][0]['ven_prog_v__edo_id'] == 1){

                $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                $objWriter->save(DATA_DIR . DS . $rsVentaProgramacionVersion['rs'][0]['ven_prog_v_directorio']);

                //$writer = new Xlsx($spreadsheet);
                //$writer->save(DATA_DIR . DS . $rsVentaProgramacionVersion['rs'][0]['ven_prog_v_directorio']);
    
                return;
    
            }
            
            if($rsVentaProgramacionVersion['total'] == 0 || $rsVentaProgramacionVersion['rs'][0]['ven_arc_v_orden'] == 0){

            }else{
    
                $version = $rsVentaProgramacionVersion['rs'][0]['ven_arc_v_orden'];
    
                if($rsVentaProgramacionVersion['rs'][0]['ven_arc_v__edo_id'] != 1){
    
                    $version++;
    
                }
    
            }

            $directorio = 'ventas' . DS . 'programacion' . DS . 'programacion_'.$rsVentaProgramacion['ven_prog_id'].'_'.(new DateTime('now'))->format('Ymd_His').'.xlsx';

            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
            $objWriter->save(DATA_DIR . DS . $directorio);
    
            if(file_exists(DATA_DIR . DS . $directorio)){

                $rsVentaProgramacionVersion = $tblVentaProgramacionVersion->insert([
                    'ven_prog_v__ven_prog_id'   => $rsVentaProgramacion['ven_prog_id'],
                    'ven_prog_v_nombre'         => 'Programacion-'.$rsVentaProgramacion['ven_prog_id'],
                    'ven_prog_v_extension'      => 'xlsx',
                    'ven_prog_v_directorio'     => $directorio,
                    'ven_prog_v_orden'          => $version ?? 0
                ]);

                return $directorio;

            }
    
            return 'Error de directorio';

            
        } catch(Exception $e){
            
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
            exit();
            
        }

        

    }

    /* crear logica de filtros similar a kendo ui */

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

    function formatearNumero($num) {
        // Convertimos a string para analizar los decimales
        $str = (string)$num;
        
        // Verificamos si tiene parte decimal
        if (strpos($str, '.') !== false) {
            $partes = explode('.', $str);
            $decimales = rtrim($partes[1], '0'); // Eliminamos ceros a la derecha
            
            // Si tiene decimales significativos (no solo ceros)
            if (!empty($decimales)) {
                // Formateamos conservando solo los decimales significativos
                return number_format($num, strlen($decimales), '.', ',');
            }
        }
        
        // Caso sin decimales (o solo ceros decimales)
        return number_format($num, 0, '.', ',');
    }














    function htmlToRichText($html) {
        $richText = new PHPExcel_RichText();
    
        // Cargamos el HTML
        $dom = new DOMDocument();
        @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
    
        $body = $dom->getElementsByTagName('body')->item(0);
    
        $this->parseNode($body, $richText);
    
        return $richText;
    }
    
    function parseNode($node, &$richText, $styles = []) {
        foreach ($node->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                // Crear fragmento de texto
                $textRun = $richText->createTextRun($child->textContent);
    
                // Aplicar estilos acumulados
                if (!empty($styles['bold'])) {
                    $textRun->getFont()->setBold(true);
                }
                if (!empty($styles['italic'])) {
                    $textRun->getFont()->setItalic(true);
                }
                if (!empty($styles['underline'])) {
                    $textRun->getFont()->setUnderline(true);
                }
                if (!empty($styles['color'])) {
                    $textRun->getFont()->getColor()->setRGB($styles['color']);
                }
            } elseif ($child->nodeName === 'br') {
                $richText->createText("\n");
            } else {
                // Heredamos estilos y aplicamos según la etiqueta
                $newStyles = $styles;
    
                if ($child->nodeName === 'strong' || $child->nodeName === 'b') {
                    $newStyles['bold'] = true;
                }
                if ($child->nodeName === 'i' || $child->nodeName === 'em') {
                    $newStyles['italic'] = true;
                }
                if ($child->nodeName === 'u') {
                    $newStyles['underline'] = true;
                }
                if ($child->nodeName === 'span' && $child->hasAttributes()) {
                    foreach ($child->attributes as $attr) {
                        if ($attr->name === 'style') {
                            if (preg_match('/color\s*:\s*#?([0-9a-fA-F]{6})/', $attr->value, $m)) {
                                $newStyles['color'] = strtoupper($m[1]);
                            }
                        }
                    }
                }
    
                // Procesar recursivamente
                $this->parseNode($child, $richText, $newStyles);
            }
        }
    }




    function ajustarAlturaFilasPreciso($sheet, $columnas) {
        $font = $sheet->getStyle('A1')->getFont();
        $fontName = $font->getName();
        $fontSize = $font->getSize();
        
        foreach ($sheet->getRowIterator() as $row) {
            $rowIndex = $row->getRowIndex();
            $maxHeight = 15; // Altura mínima
            
            foreach ($columnas as $col) {
                $cell = $sheet->getCell($col . $rowIndex);
                $value = $cell->getValue();
                
                if ($value) {
                    // Calcular ancho aproximado del texto
                    $anchoCelda = $sheet->getColumnDimension($col)->getWidth();
                    $alturaNecesaria = $this->calcularAlturaTexto($value, $anchoCelda, $fontName, $fontSize);
                    $maxHeight = max($maxHeight, $alturaNecesaria);
                }
            }
            
            $sheet->getRowDimension($rowIndex)->setRowHeight($maxHeight);
        }
    }
    
    function calcularAlturaTexto($texto, $anchoCelda, $fontName, $fontSize) {
        // Factor aproximado - puedes ajustar este valor según necesites
        $caracteresPorLinea = $anchoCelda * 4; // Aproximación
        $lineas = ceil(strlen($texto) / $caracteresPorLinea);
        return $lineas * $fontSize * 1.2;
    }
    
}