<?php

class Exportaciones_Fe_Wgt_ExcelGeneracionMain
{
	 
    public function render($id = '')
    {

        if($id == ''){
			exit();
		}

        $tblExportacionesProgramacionOrdenProduccionMain = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMain();
		
        $rsExportacionesProgramacionOrdenProduccionMain = $tblExportacionesProgramacionOrdenProduccionMain->Listado([
            'params' => $this->crearParamsKendo([
                [ 'field' => 'exp_prog_ord_prod_m__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                [ 'field' => 'exp_prog_ord_prod_m_id', 'operator' => 'eq', 'value' => $id]
            ]),
            'joins' => [
                'persona' => true,
                'programacion_orden_produccion' => true,
                'orden_produccion' => true,
                'archivo' => true,
                'incotermino' => true,
                'archivo_detalle' => true,
                'archivo_puerto_origen' => true,
                'archivo_puerto_descarga' => true,
                'archivo_empresa_comprador' => true,
                'exportaciones_agente' => true,
                'exportaciones_nave' => true,
                'exportaciones_paquete' => true
            ]
        ])['rs'][0];      

		if(!$rsExportacionesProgramacionOrdenProduccionMain){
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
        $sheet->setTitle('INSTRUCCIÓN EMBARQUE'); 

        $sheet->setCellValue('A1', 'MAIN FORM');
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->mergeCells('A1:B1');

        $sheet->setCellValue('A3', 'BASIC INFO');
        $sheet->getStyle('A3')->getFont()->setBold(true);
        $sheet->mergeCells('A3:B3');

        $sheet->setCellValue('A4', '#');
        $sheet->setCellValue('B4', 'Field Description');
        $sheet->getStyle('A4:B4')->getFont()->setBold(true);

        $list = ['Shipper', 'Customer', 'Sales Contract No.', 'Orden de Embarque', 'Shipping Line', 'Booking No.', 'Name of Vessel', 'Voyage No.', 'Date of Shipment', 'Port of Discharge', 'ETA Destino', 'AWB/OBL Number', 'Invoice No.', 'Invoice Date', 'Price Terms', 'Payment Terms', 'Type of Packaging', 'Username'];

        $row = 5;

        foreach($list as $key => $item){

            $sheet->setCellValue('A'.($key + $row), $key + 1);
            $sheet->setCellValue('B'.($key + $row), $item.': ');
            
        }

        $descripcion = $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_shipper'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_ord_prod_productor'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_arc_vendedor_nombre'] ?: '';

        $descripcion = iconv('UTF-8', 'ASCII//TRANSLIT', $descripcion); // Convierte a ASCII para evitar problemas con caracteres especiales

        $caracteres = mb_strlen($descripcion, 'UTF-8');

        if($caracteres > 30){

            $rowHeight = 15 + (12 * ceil($caracteres / 30));
            $actualHeight = $sheet->getRowDimension(5)->getRowHeight();

            if($actualHeight < $rowHeight){
                $sheet->getRowDimension(5)->setRowHeight($rowHeight);
            }

        }

        $sheet->setCellValue('C5', $descripcion);


        $descripcion = $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_customer'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_ord_prod_cliente'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_arc_comprador_nombre'] ?: '';

        $descripcion = iconv('UTF-8', 'ASCII//TRANSLIT', $descripcion); // Convierte a ASCII para evitar problemas con caracteres especiales

        $caracteres = mb_strlen($descripcion, 'UTF-8');

        if($caracteres > 30){

            $rowHeight = 15 + (12 * ceil($caracteres / 30));
            $actualHeight = $sheet->getRowDimension(6)->getRowHeight();

            if($actualHeight < $rowHeight){
                $sheet->getRowDimension(6)->setRowHeight($rowHeight);
            }

        }

        $sheet->setCellValue('C6', $descripcion);

        $sheet->setCellValue('C7', $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_numero_contrato'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_arc_numero'].'-'.$rsExportacionesProgramacionOrdenProduccionMain['ven_arc_contenedor']);

        $descripcion = $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_orden_embarque'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_arc_numero'].'-'.$rsExportacionesProgramacionOrdenProduccionMain['ven_arc_contenedor'].' / '. ($rsExportacionesProgramacionOrdenProduccionMain['ven_ord_prod_cliente'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_arc_comprador_nombre'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_emp_nombre_c'] ?: '---------');

        $descripcion = iconv('UTF-8', 'ASCII//TRANSLIT', $descripcion); // Convierte a ASCII para evitar problemas con caracteres especiales

        $caracteres = mb_strlen($descripcion, 'UTF-8');

        if($caracteres > 30){

            $rowHeight = 15 + (12 * ceil($caracteres / 30));
            $actualHeight = $sheet->getRowDimension(8)->getRowHeight();

            if($actualHeight < $rowHeight){
                $sheet->getRowDimension(8)->setRowHeight($rowHeight);
            }

        }

        $sheet->setCellValue('C8', $descripcion);
        
        $sheet->setCellValue('C9', $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_shipping_line'] ?: $rsExportacionesProgramacionOrdenProduccionMain['exp_nav_empresa']);
        // $sheet->setCellValue('C10', $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_booking'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_prog_ord_prod_booking']);
        $sheet->setCellValueExplicit('C10', $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_booking'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_prog_ord_prod_booking'], PHPExcel_Cell_DataType::TYPE_STRING);
        $sheet->setCellValue('C11', $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_vessel'] ?: $rsExportacionesProgramacionOrdenProduccionMain['exp_nav_barco']);
        $sheet->setCellValue('C12', $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_voyage'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_prog_ord_prod_numero_viaje']);

        $sheet->setCellValue('C13', (new DateTime($rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_date_shipment'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_arc_fecha_envio']))->format('M d, Y'));

        $sheet->setCellValue('C14', $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_port_discharge'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_prt_nombre_d'].', '.$rsExportacionesProgramacionOrdenProduccionMain['ven_prt_pais_d']);
        $sheet->setCellValue('C15', (new DateTime($rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_eta_destino'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_prog_ord_prod_eta_destino']))->format('M d, Y'));
        $sheet->setCellValueExplicit('C16', $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_AWB_OBL'] ?: '------' ,PHPExcel_Cell_DataType::TYPE_STRING);
        $sheet->setCellValue('C17', $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_numero_invoice'] ?: '----');
        $sheet->setCellValue('C18', (new DateTime($rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_date_invoice'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_arc_fecha_archivo']))->format('M d, Y'));
        $sheet->setCellValue('C19', $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_price_terms'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_inc_descripcion']);
        $sheet->setCellValue('C20', $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_payment_terms'] ?: $rsExportacionesProgramacionOrdenProduccionMain['ven_det_descripcion']);
        $sheet->setCellValueExplicit('C21', $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_type_packaging'] ?: $rsExportacionesProgramacionOrdenProduccionMain['exp_pqt_descripcion'],PHPExcel_Cell_DataType::TYPE_STRING);
        $sheet->setCellValue('C22', 'DELIA ALBURQUEQUE');

        $sheet->getStyle('A5:C22')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A5:C22')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('A24', 'SHIPMENT INFO');
        $sheet->getStyle('A24')->getFont()->setBold(true);
        $sheet->mergeCells('A24:B24');

        $cabecera = ['#', 'Product Name', 'Secondary Description', 'Measure Unit', 'Container No.', 'Seal Number', 'Qty Count', 'Net Weight', 'Gross Weight', 'Unit Price', 'Amount'];

        $sheet->fromArray( $cabecera, NULL, 'A25' );

        $sheet->getRowDimension(25)->setRowHeight(30);

        foreach($cabecera as $key => $item){

            switch($key){
                case 0:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(5);
                    break;
                case 1:
                case 2:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(35);
                    break;
                case 3:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(10);
                    break;
                default:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(15);
            }
            
        }

        $tblExportacionesProgramacionOrdenProduccionMainProducto = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMainProducto();

        $rsExportacionesProgramacionOrdenProduccionMainProducto = $tblExportacionesProgramacionOrdenProduccionMainProducto->Listado([
            'params' => $this->crearParamsKendo([
                [ 'field' => 'ven_prog_ord_prod_prodc__ven_prog_ord_prod_id', 'operator' => 'eq', 'value' => $rsExportacionesProgramacionOrdenProduccionMain['ven_prog_ord_prod_id']],
                [ 'field' => 'ven_prog_ord_prod_prodc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                [ 'field' => 'exp_prog_ord_prod_m_prodc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO]
            ]),
            'joins' => [
                'programacion_orden_produccion_producto' => true,
                'orden_produccion_producto' => true,
                'archivo_producto' => true,
                'producto' => true,
                'articulo' => true,
                'programacion_orden_produccion_guia_producto' => true,
                'programacion_orden_produccion_guia' => true
            ]
        ]);

        if($rsExportacionesProgramacionOrdenProduccionMainProducto['total'] > 0){

            $row = 26;

            foreach($rsExportacionesProgramacionOrdenProduccionMainProducto['rs'] as $key => $producto){

                $sheet->getRowDimension($row)->setRowHeight(30);

                $sheet->setCellValue('A'.$row, $key + 1);

                $name = $producto['exp_prog_ord_prod_m_prodc_product_name'] ?: $producto['ven_ord_prod_prodc_titulo'] ?: $producto['ven_prod_titulo_op'] ?: str_repeat('-', 10);

                $name = iconv('UTF-8', 'ASCII//TRANSLIT', $name); // Convierte a ASCII para evitar problemas con caracteres especiales

                $caracteres = mb_strlen($name, 'UTF-8');

                if($caracteres > 30){

                    $rowHeight = 15 + (12 * ceil($caracteres / 30));
                    $actualHeight = $sheet->getRowDimension($row)->getRowHeight();

                    if($actualHeight < $rowHeight){
                        $sheet->getRowDimension($row)->setRowHeight($rowHeight);
                    }

                }

                $sheet->setCellValue('B'.$row, $name); // descripcion producto

                $saltos = 0;
                $descripcion = $producto['exp_prog_ord_prod_m_prodc_secondary_description'] ?: $producto['ven_ord_prod_prodc_descripcion'] ?: $producto['ven_prod_descripcion_op'] ?: $producto['prod_prog_ord_prod_gui_prodc_descripcion'] ?: str_repeat('-', 10);

                $descripcion = html_entity_decode($descripcion, ENT_QUOTES | ENT_HTML5, 'UTF-8'); // Decodifica entidades HTML

                $descripcion = preg_replace_callback(
                    '/<br\s*\/?>/i', 
                    function($matches) use (&$saltos) {
                        $saltos++;
                        return "\r\n";
                    }, 
                    $descripcion
                );

                $descripcion = preg_replace_callback(
                    '/<\/p>/i', 
                    function($matches) use (&$saltos) {
                        $saltos += 2;
                        return "\r\n\r\n";
                    }, 
                    $descripcion
                );

                $descripcion = strip_tags($descripcion); // Remueve todas las etiquetas HTML
                
                $descripcion = trim($descripcion); // Elimina espacios en blanco al inicio y al final

                $descripcion = iconv('UTF-8', 'ASCII//TRANSLIT', $descripcion); // Convierte a ASCII para evitar problemas con caracteres especiales

                $limiteWidth = 30; // Define el límite de caracteres por línea
                $maxHeight = 0; // Altura base de la fila
                
                $cantidadCaracteres = mb_strlen($descripcion, 'UTF-8'); // Cuenta la cantidad de caracteres en UTF-8

                if($cantidadCaracteres > $limiteWidth){

                    $maxHeight += (10 * ceil($cantidadCaracteres / $limiteWidth)) + ($saltos * 10);  // 10 es el alto extra por cada linea adicional

                }

                if($rowHeight < $maxHeight){

                    $sheet->getRowDimension($row)->setRowHeight($maxHeight);

                }

                $sheet->setCellValue('C'.$row, $descripcion);

                $sheet->setCellValue('D'.$row, $producto['exp_prog_ord_prod_m_prodc_measure_unit'] ?: $producto['ven_prog_ord_prod_prodc_cantidad']);
                $sheet->setCellValue('E'.$row, $producto['exp_prog_ord_prod_m_prodc_container_nro'] ?: $producto['prod_prog_ord_prod_gui_fcl_xml']);
                $sheet->setCellValue('F'.$row, $producto['exp_prog_ord_prod_m_prodc_seal_number'] ?: $producto['prod_prog_ord_prod_gui_linea_xml']);
                $sheet->setCellValue('G'.$row, $producto['exp_prog_ord_prod_m_prodc_qty_count'] ?: $producto['prod_prog_ord_prod_gui_prodc_bultos_codigo']);
                $sheet->setCellValue('H'.$row, $producto['exp_prog_ord_prod_m_prodc_net_weight'] ?: $producto['prod_prog_ord_prod_gui_prodc_peso_codigo']);
                $sheet->setCellValue('I'.$row, $producto['exp_prog_ord_prod_m_prodc_gross_weight'] ?: $producto['prod_prog_ord_prod_gui_peso_bruto_xml']);

                $sheet->setCellValue('J'.$row, $producto['exp_prog_ord_prod_m_prodc_unit_price'] ?? $producto['ven_prog_ord_prod_prodc_precio_unitario'] ??  $producto['ven_arc_prod_precio']);
                $sheet->setCellValue('K'.$row, '=(H'.$row.' * J'.$row.')');
                $sheet->getStyle('K'.$row)
                ->getNumberFormat()
                ->setFormatCode('"USD "#,##0.00');

                $row++;

            }

            $row--;
        }

        $sheet->getStyle('A25:K'.$row)->getAlignment()->setWrapText(true);
        $sheet->getStyle('A25:K'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A25:K'.$row)->applyFromArray([ 'borders' => [ 'allborders' => [ 'style' => PHPExcel_Style_Border::BORDER_THIN ]]]);

        $sheet->getStyle('C26:C'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->setSelectedCell('A1');
      
        try{

            $tblExportacionesProgramacionOrdenProduccionMainVersion = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMainVersion();

            $rsExportacionesProgramacionOrdenProduccionMainVersion = $tblExportacionesProgramacionOrdenProduccionMainVersion->Listado([
                'params' => $this->crearParamsKendo([
                    [ 'field' => 'exp_prog_ord_prod_m_v__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                    [ 'field' => 'exp_prog_ord_prod_m_v__exp_prog_ord_prod_m_id', 'operator' => 'eq', 'value' => $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id']]
                ])
            ]);

            if($rsExportacionesProgramacionOrdenProduccionMainVersion['total'] > 0 && $rsExportacionesProgramacionOrdenProduccionMainVersion['rs'][0]['exp_prog_ord_prod_m_v__edo_id'] == 1){

                $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                $objWriter->save(DATA_DIR . DS . $rsExportacionesProgramacionOrdenProduccionMainVersion['rs'][0]['exp_prog_ord_prod_m_v_directorio']);
    
                return $rsExportacionesProgramacionOrdenProduccionMainVersion['rs'][0]['exp_prog_ord_prod_m_v_id'];
    
            }

            if($rsExportacionesProgramacionOrdenProduccionMainVersion['total'] == 0 || $rsExportacionesProgramacionOrdenProduccionMainVersion['rs'][0]['exp_prog_ord_prod_m_v_orden'] == 0){

            }else{
    
                $version = $rsExportacionesProgramacionOrdenProduccionMainVersion['rs'][0]['exp_prog_ord_prod_m_v_orden'];
    
                if($rsExportacionesProgramacionOrdenProduccionMainVersion['rs'][0]['exp_prog_ord_prod_m_v__edo_id'] != 1){
    
                    $version++;
    
                }
    
            }

            $directorio = 'exportacion' . DS . 'main' . DS . 'main_'.$rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id'].'_'.(new DateTime('now'))->format('Ymd_His').'.xlsx';

            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
            $objWriter->save(DATA_DIR . DS . $directorio);
    
            if(file_exists(DATA_DIR . DS . $directorio)){

                $tblExportacionesProgramacionOrdenProduccionMainVersion->insert([
                    'exp_prog_ord_prod_m_v__exp_prog_ord_prod_m_id'   => $rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id'],
                    'exp_prog_ord_prod_m_v_nombre'         => 'Programacion-Orden-Produccion-main-'.$rsExportacionesProgramacionOrdenProduccionMain['exp_prog_ord_prod_m_id'],
                    'exp_prog_ord_prod_m_v_extension'      => 'xlsx',
                    'exp_prog_ord_prod_m_v_directorio'     => $directorio,
                    'exp_prog_ord_prod_m_v_orden'          => $version ?? 0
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

    function crearParamsKendo(array $filtros, string $logic = 'and', ?int $skip = null, ?int $take = null): string
    {
        $operadoresSinValor = ['isnull', 'isnotnull', 'isempty', 'isnotempty'];

        // Función recursiva para procesar filtros
        $procesarFiltro = function ($filtro) use (&$procesarFiltro, $operadoresSinValor) {
            // Caso: filtro anidado con lógica (and/or)
            if (isset($filtro['logic']) && isset($filtro['filters'])) {
                return [
                    'logic'   => $filtro['logic'],
                    'filters' => array_map($procesarFiltro, $filtro['filters'])
                ];
            }

            // Caso: filtro simple
            return [
                'field'    => $filtro['field'],
                'operator' => $filtro['operator'],
                'value'    => in_array($filtro['operator'], $operadoresSinValor)
                                ? ''
                                : ($filtro['value'] ?? '')
            ];
        };

        $obj = [
            'filter' => [
                'logic' => $logic,
                'filters' => array_map($procesarFiltro, $filtros),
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

        return json_encode([$obj], JSON_PRETTY_PRINT);

        /*
        Ejemplos: 
            [
                'logic' => 'or', -> or & and
                'filters' => [
                    ['field' => 'name', 'operator' => 'eq', 'value' => 'value1'],
                    ['field' => 'name', 'operator' => 'eq', 'value' => 'value2']
                ]
            ],
            ['field' => 'name', 'operator' => 'eq', 'value' => 'value1']
        */
    }
}