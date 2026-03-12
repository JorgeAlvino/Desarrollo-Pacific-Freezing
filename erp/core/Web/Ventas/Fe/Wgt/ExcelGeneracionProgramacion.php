<?php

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
                    
        // $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);

        $sheet = $objPHPExcel->getActiveSheet();
        $sheet->setTitle('PROG'); 

       $sheet->mergeCells('A3:B3');
        
        $sheet->setCellValue('A3', 'PROGRAMACION '.$rsVentaProgramacion['emp_abreviatura']);
        $sheet->getStyle('A3')->getFont()->setBold(true);
        //$sheet->getStyle('A3')->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_RED);
        $sheet->mergeCells('A4:B4');
        $sheet->setCellValue('A4', 'SEMANA '. $rsVentaProgramacion['ven_prog_semana']);
        $sheet->getStyle('A4')->getFont()->setBold(true);
        $sheet->getStyle('A4')->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_BLUE);

        $sheet->setCellValue('A6', 'DEL:');
        $sheet->getStyle('A6')->getFont()->setBold(true);
        $sheet->mergeCells('B6:D6');

        $fechaSemanaInicio = new DateTime($rsVentaProgramacion['ven_prog_semana_inicio']);
        $fechaSemanaFinal = new DateTime($rsVentaProgramacion['ven_prog_semana_final']);
        
        $sheet->setCellValue('A7', 'MES:');
        $sheet->getStyle('A7')->getFont()->setBold(true);
        $sheet->mergeCells('B7:D7');
        if ($fechaSemanaInicio->format('F') !== $fechaSemanaFinal->format('F')) {
            $sheet->setCellValue('B6', $fechaSemanaInicio->format('d').' DE '. mb_strtoupper($meses[$fechaSemanaInicio->format('F')]). ' AL '. $fechaSemanaFinal->format('d').' DE '. mb_strtoupper($meses[$fechaSemanaFinal->format('F')]). ' DEL '. $fechaSemanaFinal->format('Y'));
        } else {
            $sheet->setCellValue('B6', $fechaSemanaInicio->format('d').' AL '. $fechaSemanaFinal->format('d').' DE '. mb_strtoupper($meses[$fechaSemanaFinal->format('F')]). ' DEL '. $fechaSemanaFinal->format('Y'));
        }
        $sheet->setCellValue('B7', mb_strtoupper($meses[$fechaSemanaFinal->format('F')]). ' '. $fechaSemanaFinal->format('Y'));

        $cabecera = ['OP', 'CLIENTE / CONSIGNAT', 'DESTINO', 'FCL', 'PRODUCTO', 'CODIGO CONTABLE', 'PESO NETO (KG)', 'BULTOS', 'PESO BRUTO (TM)', 'LOCALIDAD EMBARQUE' , 'NAVE', 'BOOKING', 'ST', 'PLAZO DE CANCE / ROLEA', 'CARGAR DESDE', 'CARGAR HASTA', 'ETA PAITA', 'ETA DESTINO', 'T.T', 'AGENTE', 'RETIRO DE CNTR', 'INGRESO DE CNTR LLENO', 'PAQUETE', 'OBSERVACIONES VENTAS', 'OBSERVACIONES EXPORTACIONES', 'OBSERVACIONES CALIDAD']; // Se agrega espacios en algunas columnas para que se adecue bien en el excel

        $sheet->fromArray( $cabecera, NULL, 'A9' );
            
        foreach($cabecera as $key => $item){

            switch($key){
                case 0:
                case 2:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(15);
                    break;
                case 1: 
                    $sheet->getColumnDimensionByColumn($key)->setWidth(26.7);
                    break;
                case 3:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(4.5);
                    break;
                case 6:
                case 9:
                case 20:
                case 21:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(12.5);
                    break;
                case 7:
                case 19:
                case 22:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(8.5);
                    break;
                case 8:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(10.5);
                    break;
                case 10:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(15.2);
                    break;
                case 11:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(14.5);
                    break;
                case 12:
                case 18:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(6.5);
                    break;
                case 13:
                case 14:
                case 15:
                case 16:
                case 17:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(13.5);
                    break;
                case 23:
                case 24:
                case 25:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(30);
                    break;
                default:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(20);
            }
            
        }

        $sheet->getStyle('A9:Z9')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A9:Z9')->getFill()->getStartColor()->setRGB('FFF2CC');
        $sheet->getStyle('A9:Z9')->getFont()->setBold(true);
        $sheet->getStyle('A9:Z9')->getFont()->setSize(10);
        $sheet->getStyle('A9:Z9')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $sheet->getStyle('A9:Z9')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A9:Z9')->getAlignment()->setWrapText(true);
        $sheet->getRowDimension(9)->setRowHeight(30);

        // Ordenes de Producción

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
                'exportaciones_paquete' => true,
                'programacion_orden_produccion_destino' => true
            ]
        ]);

        $row = 10;

        if($rsVentaProgramacionOrdenProduccion['total'] > 0){

            $totalContenedor = 0;

            foreach($rsVentaProgramacionOrdenProduccion['rs'] as $ordenProduccion){

                $totalContenedor += $ordenProduccion['ven_prog_ord_prod_contenedor'];

                $sheet->getRowDimension($row)->setRowHeight(30);

                $sheet->setCellValue('A'.$row, $ordenProduccion['ven_arc_numero'] .'-'. $ordenProduccion['ven_arc_contenedor']);

                // Ajuste de altura de fila según la cantidad de caracteres en el nombre del cliente / consignatario

                $cliente = $ordenProduccion['ven_ord_prod_cliente'] ?? $ordenProduccion['ven_arc_comprador_nombre'] ?? $ordenProduccion['ven_emp_nombre_c'] ?? str_repeat('-', 10);

                $cliente = iconv('UTF-8', 'ASCII//TRANSLIT', $cliente); // Convierte a ASCII para evitar problemas con caracteres especiales

                $caracteres = mb_strlen($cliente, 'UTF-8');

                if($caracteres > 45){

                    $rowHeight = 15 + (10 * ceil($caracteres / 45));
                    $actualHeight = $sheet->getRowDimension($row)->getRowHeight();

                    if($actualHeight < $rowHeight){
                        $sheet->getRowDimension($row)->setRowHeight($rowHeight);
                    }

                }

                $sheet->setCellValue('B'.$row, $cliente);
                $sheet->getStyle('B'.$row)->getFont()->setBold(true);
                $sheet->getStyle('B'.$row)->getFont()->getColor()->setRGB('0070C0');

                //---------------------------------------------------------------------------------------

                $sheet->setCellValue('C'.$row, (empty($ordenProduccion['ven_prog_ord_prod_destino__ven_prt_id']) ? (empty($ordenProduccion['ven_prt_id_od']) ? $ordenProduccion['ven_prt_nombre_d'] : $ordenProduccion['ven_prt_nombre_od'] ) : $ordenProduccion['ven_prt_nombre_pod'] ) ); 
                $sheet->getStyle('C'.$row)->getFont()->setBold(true);

                $sheet->setCellValue('D'.$row, $ordenProduccion['ven_prog_ord_prod_contenedor']);
                $sheet->getStyle('D'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                $sheet->getStyle('D'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');
                $sheet->getStyle('D'.$row)->getFont()->setBold(true);

                if(empty($ordenProduccion['ven_prog_ord_prod_peso_bruto'])){

                    $sheet->setCellValue('I'.$row,  'Payload');
                    $sheet->getStyle('I'.$row)->getFont()->setBold(true);

                }else{

                    $sheet->setCellValue('I'.$row, $ordenProduccion['ven_prog_ord_prod_peso_bruto']);
                    $sheet->getStyle('I'.$row)->getFont()->setBold(true);
                    $sheet->getStyle('I'.$row)->getFont()->getColor()->setRGB('FF0000');

                }

                $sheet->setCellValue('J'.$row, $ordenProduccion['loc_nombre']);

                $sheet->setCellValue('K'.$row, (($ordenProduccion['exp_nav_empresa']) ? $ordenProduccion['exp_nav_empresa'] : '').(($ordenProduccion['exp_nav_barco']) ? ' / '.$ordenProduccion['exp_nav_barco'] : '').(($ordenProduccion['ven_prog_ord_prod_numero_viaje']) ? ' '.$ordenProduccion['ven_prog_ord_prod_numero_viaje'] : ''));

                $sheet->setCellValue('L'.$row, $ordenProduccion['ven_prog_ord_prod_booking']);
                $sheet->getStyle('L'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                $sheet->getStyle('L'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

                $sheet->setCellValue('M'.$row, $ordenProduccion['exp_st_descripcion']);
                $sheet->getStyle('M'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                $sheet->getStyle('M'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

                $vencimiento = ($ordenProduccion['ven_prog_ord_prod_plazo_cancelacion']) ? (new DateTime($ordenProduccion['ven_prog_ord_prod_plazo_cancelacion']))->format('d-m-Y') : '';

                if(!empty($ordenProduccion['ven_prog_ord_prod_plazo_cancelacion_vencido'])){
                    $vencimiento .= "\r\n vencido";
                    $sheet->getStyle('N'.$row)->getFont()->setBold(true);
                    $sheet->getStyle('N'.$row)->getFont()->getColor()->setRGB('FF0000');
                }

                $sheet->setCellValue('N'.$row, $vencimiento);

                $sheet->setCellValue('O'.$row, ($ordenProduccion['ven_prog_ord_prod_cargar_desde']) ? (new DateTime($ordenProduccion['ven_prog_ord_prod_cargar_desde']))->format('d-m-Y') : '');
                $sheet->getStyle('O'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                $sheet->getStyle('O'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

                $sheet->setCellValue('P'.$row, ($ordenProduccion['ven_prog_ord_prod_cargar_hasta']) ? (new DateTime($ordenProduccion['ven_prog_ord_prod_cargar_hasta']))->format('d-m-Y') : '');

                $sheet->setCellValue('Q'.$row, ($ordenProduccion['ven_prog_ord_prod_eta_paita']) ? (new DateTime($ordenProduccion['ven_prog_ord_prod_eta_paita']))->format('d-m-Y') : '');

                $sheet->setCellValue('R'.$row, ($ordenProduccion['ven_prog_ord_prod_eta_destino']) ? (new DateTime($ordenProduccion['ven_prog_ord_prod_eta_destino']))->format('d-m-Y') : '');

                $dias = '';
                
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

                // Productos de la Orden de Producción

                $tblVentaProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

                $rsVentaProgramacionOrdenProduccionProducto = $tblVentaProgramacionOrdenProduccionProducto->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'ven_prog_ord_prod_prodc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                        [ 'field' => 'ven_prog_ord_prod_prodc__ven_prog_ord_prod_id', 'operator' => 'eq', 'value' => $ordenProduccion['ven_prog_ord_prod_id']]
                    ]),
                    'joins' => 
                        [
                            'orden_produccion_producto' => true,
                            'archivo_producto' => true,
                            'producto' => true,
                            'articulo' => true
                        ]
                    ]);

                $rowInicial = $row;

                if($rsVentaProgramacionOrdenProduccionProducto['total'] > 0){

                    foreach($rsVentaProgramacionOrdenProduccionProducto['rs'] as $ordenProduccionProducto){

                        $actualHeight = $sheet->getRowDimension($row)->getRowHeight();

                        if($actualHeight < 30){
                            $sheet->getRowDimension($row)->setRowHeight(30);
                        }

                        // Ajuste de altura de fila según la cantidad de caracteres en el nombre del producto

                        //$producto = $ordenProduccionProducto['ven_ord_prod_prodc_codigo'] ?? $ordenProduccionProducto['ven_prod_codigo_op'];
                        $producto = $ordenProduccionProducto['ven_prod_codigo_op'] ?? $ordenProduccionProducto['ven_prod_codigo_op'];

                        $producto = iconv('UTF-8', 'ASCII//TRANSLIT', $producto); // Convierte a ASCII para evitar problemas con caracteres especiales

                        $caracteres = mb_strlen($producto, 'UTF-8');

                        if($caracteres > 45){

                            $rowHeight = 15 + (10 * ceil($caracteres / 45));
                            $actualHeight = $sheet->getRowDimension($row)->getRowHeight();

                            if($actualHeight < $rowHeight){
                                $sheet->getRowDimension($row)->setRowHeight($rowHeight);
                            }

                        }

                        $sheet->setCellValue('E'.$row, $producto);
                        $sheet->getStyle('E'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('E'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');
                        $sheet->getStyle('E'.$row)->getFont()->setBold(true);

                        //---------------------------------------------------------------------------------------

                        //$sheet->setCellValueExplicit('F'.$row, $ordenProduccionProducto['ven_ord_prod_prodc_codigo'],PHPExcel_Cell_DataType::TYPE_STRING);
                        $sheet->setCellValueExplicit('F'.$row, $ordenProduccionProducto['art_codigo'],PHPExcel_Cell_DataType::TYPE_STRING);

                        $sheet->getStyle('F'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('F'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');

                        $unidadCantidad = $ordenProduccionProducto['ven_ord_prod_prodc_unidad_cantidad'] ?? $ordenProduccionProducto['ven_arc_prod_unidad_cantidad'] ?? 'KG';

                        $sheet->setCellValue('G'.$row, $this->formatearNumero($ordenProduccionProducto['ven_prog_ord_prod_prodc_cantidad']) . (($unidadCantidad !== 'KG') ? "\r\n" . $unidadCantidad : ''));
                        $sheet->getStyle('G'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                        $sheet->getStyle('G'.$row)->getFill()->getStartColor()->setRGB('E8E8E8');
                        $sheet->getStyle('G'.$row)->getFont()->setBold(true);

                        $sheet->setCellValue('H'.$row, $this->formatearNumero($ordenProduccionProducto['ven_prog_ord_prod_prodc_bulto']));
                        $sheet->getStyle('H'.$row)->getFont()->setBold(true);

                        $sheet->getStyle('A'.$row.':Z'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

                        $row++;

                    }

                }

                $row--;

                if(!empty($ordenProduccion['ven_prog_ord_prod_observacion_venta'])){

                    $saltos = 0;
                    $observacionVenta = $ordenProduccion['ven_prog_ord_prod_observacion_venta'];

                    $observacionVenta = html_entity_decode($observacionVenta, ENT_QUOTES | ENT_HTML5, 'UTF-8'); // Decodifica entidades HTML

                    $observacionVenta = preg_replace_callback(
                        '/<br\s*\/?>/i', 
                        function($matches) use (&$saltos) {
                            $saltos++;
                            return "\r\n";
                        }, 
                        $observacionVenta
                    );

                    $observacionVenta = preg_replace_callback(
                        '/<\/p>/i', 
                        function($matches) use (&$saltos) {
                            $saltos += 2;
                            return "\r\n\r\n";
                        }, 
                        $observacionVenta
                    );

                    $observacionVenta = strip_tags($observacionVenta); // Remueve todas las etiquetas HTML
                    
                    $observacionVenta = trim($observacionVenta); // Elimina espacios en blanco al inicio y al final

                    // $observacionVenta = iconv('UTF-8', 'ASCII//TRANSLIT', $observacionVenta); // Convierte a ASCII para evitar problemas con caracteres especiales

                    $limiteWidth = 25; // Define el límite de caracteres por línea
                    $maxHeight = 15; // Altura base de la fila
                    
                    $cantidadCaracteres = mb_strlen($observacionVenta, 'UTF-8'); // Cuenta la cantidad de caracteres en UTF-8

                    if($cantidadCaracteres > $limiteWidth){

                        $maxHeight += (10 * ceil($cantidadCaracteres / $limiteWidth)) + ($saltos * 10);  // 10 es el alto extra por cada linea adicional

                    }

                    if($rsVentaProgramacionOrdenProduccionProducto['total'] > 0){

                        $maxHeight = $maxHeight / $rsVentaProgramacionOrdenProduccionProducto['total']; // Distribuye la altura entre las filas de productos

                    }

                    $mergeHeight = 0;

                    for($x = $rowInicial; $x <= $row; $x++){

                        $rowHeight = $sheet->getRowDimension($x)->getRowHeight();

                        if($rowHeight < $maxHeight){

                            $sheet->getRowDimension($x)->setRowHeight($maxHeight);

                        }

                    }

                    $sheet->setCellValue('X'.$rowInicial, $observacionVenta);

                    $sheet->getStyle('X'.$rowInicial)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                    $sheet->getStyle('X'.$rowInicial)->getFill()->getStartColor()->setRGB('FFFF00');
                    $sheet->getStyle('X'.$rowInicial)->getFont()->setBold(true);
                    $sheet->getStyle('X'.$rowInicial)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

                }

                if(!empty($ordenProduccion['ven_prog_ord_prod_observacion_exportacion'])){

                    $saltos = 0;
                    $observacionExportacion = $ordenProduccion['ven_prog_ord_prod_observacion_exportacion'];

                    $observacionExportacion = html_entity_decode($observacionExportacion, ENT_QUOTES | ENT_HTML5, 'UTF-8'); // Decodifica entidades HTML

                    $observacionExportacion = preg_replace_callback(
                        '/<br\s*\/?>/i', 
                        function($matches) use (&$saltos) {
                            $saltos++;
                            return "\r\n";
                        }, 
                        $observacionExportacion
                    );

                    $observacionExportacion = preg_replace_callback(
                        '/<\/p>/i', 
                        function($matches) use (&$saltos) {
                            $saltos += 2;
                            return "\r\n\r\n";
                        }, 
                        $observacionExportacion
                    );

                    $observacionExportacion = strip_tags($observacionExportacion); // Remueve todas las etiquetas HTML
                    
                    $observacionExportacion = trim($observacionExportacion); // Elimina espacios en blanco al inicio y al final

                    $observacionExportacion = iconv('UTF-8', 'ASCII//TRANSLIT', $observacionExportacion); // Convierte a ASCII para evitar problemas con caracteres especiales

                    $limiteWidth = 25; // Define el límite de caracteres por línea
                    $maxHeight = 15; // Altura base de la fila
                    
                    $cantidadCaracteres = mb_strlen($observacionExportacion, 'UTF-8'); // Cuenta la cantidad de caracteres en UTF-8

                    if($cantidadCaracteres > $limiteWidth){

                        $maxHeight += (10 * ceil($cantidadCaracteres / $limiteWidth)) + ($saltos * 10);  // 10 es el alto extra por cada linea adicional

                    }

                    if($rsVentaProgramacionOrdenProduccionProducto['total'] > 0){

                        $maxHeight = $maxHeight / $rsVentaProgramacionOrdenProduccionProducto['total']; // Distribuye la altura entre las filas de productos

                    }

                    $mergeHeight = 0;

                    for($x = $rowInicial; $x <= $row; $x++){

                        $rowHeight = $sheet->getRowDimension($x)->getRowHeight();

                        if($rowHeight < $maxHeight){

                            $sheet->getRowDimension($x)->setRowHeight($maxHeight);

                        }

                    }

                    $sheet->setCellValue('Y'.$rowInicial, $observacionExportacion);

                    $sheet->getStyle('Y'.$rowInicial)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                    $sheet->getStyle('Y'.$rowInicial)->getFill()->getStartColor()->setRGB('93C47D');
                    $sheet->getStyle('Y'.$rowInicial)->getFont()->setBold(true);
                    $sheet->getStyle('Y'.$rowInicial)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

                }

                $sheet->mergeCells('D'.$rowInicial.':D'.$row);
                $sheet->mergeCells('I'.$rowInicial.':I'.$row);
                $sheet->mergeCells('J'.$rowInicial.':J'.$row);
                $sheet->mergeCells('K'.$rowInicial.':K'.$row);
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
                $sheet->mergeCells('X'.$rowInicial.':X'.$row);
                $sheet->mergeCells('Y'.$rowInicial.':Y'.$row);
                $sheet->mergeCells('Z'.$rowInicial.':Z'.$row);
                $sheet->getStyle('A'.$rowInicial.':Z'.$row)->getAlignment()->setWrapText(true);
                $sheet->getStyle('A'.$rowInicial.':W'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

                $row++;

            }

            $sheet->setCellValue('D'.$row, $totalContenedor);
            $sheet->getStyle('D'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
            $sheet->getStyle('D'.$row)->getFont()->setBold(true);

        }


        $objPHPExcel->getActiveSheet()
            ->getStyle('A1:Z'.$row)
            ->applyFromArray(['font' => [
                // 'name' => 'Calibri',
                'name' => 'Aptos Narrow, Arial',
                'size' => 10,
            ]]);

        $sheet->setSelectedCell('A3');

        try{

            $tblVentaProgramacionVersion = new Ventas_Ds_VentaProgramacionVersion();

            $rsVentaProgramacionVersion = $tblVentaProgramacionVersion->Listado(['programacion' => $rsVentaProgramacion['ven_prog_id']]);

            if($rsVentaProgramacionVersion['total'] > 0 && $rsVentaProgramacionVersion['rs'][0]['ven_prog_v__edo_id'] == 1){

                $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                $objWriter->save(DATA_DIR . DS . $rsVentaProgramacionVersion['rs'][0]['ven_prog_v_directorio']);
    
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

}