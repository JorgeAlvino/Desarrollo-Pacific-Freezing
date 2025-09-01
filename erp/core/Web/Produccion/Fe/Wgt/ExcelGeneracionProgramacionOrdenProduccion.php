<?php

class Produccion_Fe_Wgt_ExcelGeneracionProgramacionOrdenProduccion extends Produccion_Fe_Svc_ProcesosProduccion
{
	 
    public function render($id = '')
    {

        if($id == ''){
			exit();
		}

        $tblVentaProgramacionOrdenProduccion = new Ventas_Ds_VentaProgramacionOrdenProduccion();
        $rsVentaProgramacionOrdenProduccion = $tblVentaProgramacionOrdenProduccion->Listado([
            'id' => $id,
            'joins' => [
                'orden_produccion' => true,
                'archivo' => true,
                'exportaciones_nave' => true,
                'orden_produccion_destino' => true,
                'archivo_puerto_descarga' => true,
                'exportaciones_agente' => true,
                'exportaciones_cntr_i' => true
            ]])['rs'][0];

		if(!$rsVentaProgramacionOrdenProduccion){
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

        $sheet->setCellValue('B1', 'FECHA:');
        $sheet->setCellValue('C1', (new DateTime($rsVentaProgramacionOrdenProduccion['ven_ord_prod_fecha'] ?? $rsVentaProgramacionOrdenProduccion['ven_arc_fecha_archivo']))->format('d/m/y'));
        $sheet->mergeCells('C1:D1');

        $sheet->getStyle('B1:D1')->getFont()->setBold(true);
        $sheet->getStyle('D1')->getAlignment()->setWrapText(true);
        $sheet->getStyle('B1:D1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('B1:D1')->getFill()->getStartColor()->setRGB('002060');
        $sheet->getStyle('B1:D1')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('C1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('F1', 'BOOKING:');
        $sheet->setCellValue('G1', $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_booking']);

        $sheet->getStyle('F1:G1')->getFont()->setBold(true);
        $sheet->getStyle('G1')->getAlignment()->setWrapText(true);
        $sheet->getStyle('F1:G1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('F1:G1')->getFill()->getStartColor()->setRGB('002060');
        $sheet->getStyle('F1:G1')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('G1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        

        $sheet->setCellValue('B3', 'NAVIERA:');
        $sheet->setCellValue('C3', $rsVentaProgramacionOrdenProduccion['exp_nav_empresa']);
        $sheet->mergeCells('C3:D3');
        $sheet->getStyle('B3:D3')->getFont()->setBold(true);
        $sheet->getStyle('B3:D3')->getAlignment()->setWrapText(true);
        $sheet->getStyle('B3:D3')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('B3:D3')->getFill()->getStartColor()->setRGB('002060');
        $sheet->getStyle('B3:D3')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('C3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('F3', 'DESTINO:');
        $sheet->setCellValue('G3', (empty($rsVentaProgramacionOrdenProduccion['ven_ord_prod_destino__ven_prt_id']) ? $rsVentaProgramacionOrdenProduccion['ven_prt_nombre_d'].'-'.$rsVentaProgramacionOrdenProduccion['ven_prt_pais_d'] : $rsVentaProgramacionOrdenProduccion['ven_prt_nombre_od'].'-'.$rsVentaProgramacionOrdenProduccion['ven_prt_pais_od'] ) );
        $sheet->getStyle('F3:G3')->getFont()->setBold(true);
        $sheet->getStyle('F3:G3')->getAlignment()->setWrapText(true);
        $sheet->getStyle('F3:G3')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('F3:G3')->getFill()->getStartColor()->setRGB('002060');
        $sheet->getStyle('F3:G3')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('G3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('B5', 'NOMBRE DEL BUQUE:');
        $sheet->setCellValue('C5', $rsVentaProgramacionOrdenProduccion['exp_nav_barco'].' '.$rsVentaProgramacionOrdenProduccion['exp_nav_numero']);
        $sheet->mergeCells('C5:D5');
        $sheet->getStyle('B5:D5')->getFont()->setBold(true);
        $sheet->getStyle('B5:D5')->getAlignment()->setWrapText(true);
        $sheet->getStyle('B5:D5')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('B5:D5')->getFill()->getStartColor()->setRGB('002060');
        $sheet->getStyle('B5:D5')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('C5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('F5', 'AGENTE:');
        $sheet->setCellValue('G5', $rsVentaProgramacionOrdenProduccion['exp_agn_nombre']);
        $sheet->getStyle('F5:G5')->getFont()->setBold(true);
        $sheet->getStyle('F5:G5')->getAlignment()->setWrapText(true);
        $sheet->getStyle('F5:G5')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('F5:G5')->getFill()->getStartColor()->setRGB('002060');
        $sheet->getStyle('F5:G5')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('G5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('B7', 'REFRENDO:');
        $sheet->setCellValue('D7', 'VERDE');
        $sheet->mergeCells('B7:C7');
        $sheet->getStyle('B7:D7')->getFont()->setBold(true);
        $sheet->getStyle('B7:D7')->getAlignment()->setWrapText(true);
        $sheet->getStyle('B7:D7')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('B7:C7')->getFill()->getStartColor()->setRGB('002060');
        $sheet->getStyle('B7:C7')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('D7')->getFill()->getStartColor()->setRGB('00FF00');
        $sheet->getStyle('D7')->getFont()->getColor()->setRGB('000000');
        $sheet->getStyle('D7')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $cabecera = ['PUERTO DE DESTINO', 'N° GUIA DE REMISION ELECTRONICA REMITENTE', 'FCL', 'PRECINTO DE ADUANAS FINAL', 'PRECINTO DE LINEA FINAL', 'CÓDIGO DE PRODUCTO', 'DESCRIPCIÓN DE PRODUCTO', 'BULTOS SEGÚN CODIGO', 'PESO SEGÚN CODIGO(LB)', 'EMPAQUE' , 'CODIGO DE PRODUCTO', 'CANTIDAD DE BULTOS SEGUN G.R.R', 'PESO NETO (LB)', 'PESO BRUTO (KG)']; // Se agrega espacios en algunas columnas para que se adecue bien en el excel

        $sheet->fromArray( $cabecera, NULL, 'B9' );

        //$sheet->getColumnDimension('K')->setWidth(50);
            
        foreach($cabecera as $key => $item){
            
            //$sheet->getColumnDimensionByColumn($key)->setAutoSize(true);
            $sheet->getColumnDimensionByColumn($key + 1)->setWidth(25);
            
        }

        $sheet->getColumnDimension('H')->setAutoSize(true);

        $sheet->calculateColumnWidths();

        $sheet->getStyle('B9:O9')->getAlignment()->setWrapText(true);
        $sheet->getStyle('B9:O9')->getFont()->setBold(true);
        $sheet->getStyle('B9:O9')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('B9:O9')->getFill()->getStartColor()->setRGB('002060');
        $sheet->getStyle('B9:O9')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('B9:O9')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(9)->setRowHeight(40);

        $sheet->getColumnDimension('A')->setWidth(5);

        //------------------------------------------------------------------------------------//

        $totalCantidad = 0;
        $totalBulto = 0;

        $row = 10;

        $tblProduccionProgramacionOrdenProduccionGuia = new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuia();

        $rsProduccionProgramacionOrdenProduccionGuia = $tblProduccionProgramacionOrdenProduccionGuia->Listado([
            'params' => $this->crearParamsKendo([
                [ 'field' => 'prod_prog_ord_prod_gui__edo_id', 'operator' => 'neq', 'value' => '7'],
                [ 'field' => 'prod_prog_ord_prod_gui__ven_prog_ord_prod_id', 'operator' => 'eq', 'value' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id']]
            ])
        ]);

        if($rsProduccionProgramacionOrdenProduccionGuia['total'] > 0){

            foreach($rsProduccionProgramacionOrdenProduccionGuia['rs'] as $guia){

                $rowInicial = $row;

                $datosXML = $this->ObtenerTipoXml(DATA_DIR . DS . $guia['prod_prog_ord_prod_gui_directorio_xml'] . '.' . $guia['prod_prog_ord_prod_gui_extension_xml']);

                $sheet->setCellValue('B'.$row, $rsVentaProgramacionOrdenProduccion['exp_cntr_descripcion_i']); // puerto de destino (cntr)
                $sheet->setCellValue('C'.$row, $guia['prod_prog_ord_prod_gui_numero_xml'] ?? (($datosXML['datos']['numeracion']) ? $datosXML['datos']['numeracion'] : '---')); // guia de remision
                $sheet->setCellValue('D'.$row, $guia['prod_prog_ord_prod_gui_fcl_xml'] ?? (($datosXML['datos']['envio']['numero_contenedor']) ? $datosXML['datos']['envio']['numero_contenedor'] : '---')); // fcl
                $sheet->setCellValue('E'.$row, $guia['prod_prog_ord_prod_gui_aduana_xml'] ?? '------'); // precinto aduanas final
                $sheet->setCellValue('F'.$row, $guia['prod_prog_ord_prod_gui_linea_xml'] ?? (($datosXML['datos']['envio']['numero_precinto']) ? $datosXML['datos']['envio']['numero_precinto'] : '---')); // precinto linea final

                $sheet->setCellValue('O'.$row, $guia['prod_prog_ord_prod_gui_peso_bruto_xml'] ?? (($datosXML['datos']['envio']['peso_bruto_total']) ? $datosXML['datos']['envio']['peso_bruto_total'] : '----')); // peso bruto

                $tblProduccionProgramacionOrdenProduccionGuiaProducto = new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaProducto();

              

                $rsProduccionProgramacionOrdenProduccionGuiaProducto = $tblProduccionProgramacionOrdenProduccionGuiaProducto->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_prodc__edo_id', 'operator' => 'neq', 'value' => '7'],
                        [ 'field' => 'prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id', 'operator' => 'eq', 'value' => $guia['prod_prog_ord_prod_gui_id']]
                    ])
                ]);

                if($rsProduccionProgramacionOrdenProduccionGuiaProducto['total'] > 0){

                    foreach($rsProduccionProgramacionOrdenProduccionGuiaProducto['rs'] as $producto){

                        $sheet->setCellValue('G'.$row, $producto['art_codigo'] ?? '----'); // codigo producto
                        $sheet->setCellValue('H'.$row, $producto['prod_prog_ord_prod_gui_prodc_descripcion'] ?? $producto['art_nombre'] ?? '----'); // descripcion producto
                        $sheet->setCellValue('I'.$row, $producto['ven_prog_ord_prod_prodc_bulto'] ?? '----'); // bultos segun codigo
                        $sheet->setCellValue('J'.$row, $producto['prod_prog_ord_prod_gui_prodc_peso_codigo'] ?? '----'); // peso segun codigo
                        $sheet->setCellValue('K'.$row, $producto['prod_prog_ord_prod_gui_prodc_empaque'] ?? '----'); // Empaque
                        $sheet->setCellValue('L'.$row, $producto['ven_prod_codigo_op'] ?? '----'); // codigo producto
                        $sheet->setCellValue('M'.$row, $producto['ven_prog_ord_prod_prodc_bulto'] ?? '----'); // bultos segun codigo
                        $sheet->setCellValue('N'.$row, $producto['prod_prog_ord_prod_gui_prodc_peso_codigo'] ?? '----'); // peso neto

                        $sheet->getRowDimension($row)->setRowHeight(30);
                        $sheet->getStyle('H'.$row)->getAlignment()->setWrapText(true);
        
                        $row++;

                    }
                }

                $row = ($row == $rowInicial) ? $row : $row - 1;

                $sheet->mergeCells('B'.$rowInicial.':B'.$row);
                $sheet->mergeCells('C'.$rowInicial.':C'.$row);
                $sheet->mergeCells('D'.$rowInicial.':D'.$row);
                $sheet->mergeCells('E'.$rowInicial.':E'.$row);
                $sheet->mergeCells('F'.$rowInicial.':F'.$row);
                $sheet->mergeCells('O'.$rowInicial.':O'.$row);

                $sheet->getStyle('B'.$rowInicial.':O'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $sheet->getStyle('B'.$rowInicial.':O'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                $sheet->getStyle('B'.$rowInicial.':O'.$row)->getFill()->getStartColor()->setRGB('D8D5FB');
                $sheet->getStyle('B'.$rowInicial.':O'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
                $sheet->getStyle('B'.$rowInicial.':O'.$row)->getFont()->setBold(true);

                $row++;

            }
        }

        $sheet->setSelectedCell('A1');

        try{

            $tblProduccionProgramacionOrdenProduccionVersion = new Produccion_Ds_ProduccionProgramacionOrdenProduccionVersion();

            $rsProduccionProgramacionOrdenProduccionVersion = $tblProduccionProgramacionOrdenProduccionVersion->Listado([
                'params' => $this->crearParamsKendo([
                    [ 'field' => 'prod_prog_ord_prodc_v__edo_id', 'operator' => 'neq', 'value' => '7'],
                    [ 'field' => 'prod_prog_ord_prodc_v__ven_prog_ord_prodc_id', 'operator' => 'eq', 'value' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id']]
                ])
            ]);
            
            if($rsProduccionProgramacionOrdenProduccionVersion['total'] > 0 && $rsProduccionProgramacionOrdenProduccionVersion['rs'][0]['prod_prog_ord_prodc_v__edo_id'] == 1){

                $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                $objWriter->save(DATA_DIR . DS . $rsProduccionProgramacionOrdenProduccionVersion['rs'][0]['prod_prog_ord_prodc_v_directorio'].''.'.'.$rsProduccionProgramacionOrdenProduccionVersion['rs'][0]['prod_prog_ord_prodc_v_extension']);
    
                return;
    
            }

            if($rsProduccionProgramacionOrdenProduccionVersion['total'] == 0 || $rsProduccionProgramacionOrdenProduccionVersion['rs'][0]['prod_prog_ord_prodc_v_orden'] == 0){

            }else{
    
                $version = $rsProduccionProgramacionOrdenProduccionVersion['rs'][0]['prod_prog_ord_prodc_v_orden'];
    
                if($rsProduccionProgramacionOrdenProduccionVersion['rs'][0]['prod_prog_ord_prodc_v__edo_id'] != 1){
    
                    $version++;
    
                }
    
            }

            $directorio = 'produccion' . DS . 'programacion_orden_produccion' . DS . 'programacion_orden_produccion_'.$rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id'].'_'.(new DateTime('now'))->format('Ymd_His').'.xlsx';

            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
            $objWriter->save(DATA_DIR . DS . $directorio);

            if(file_exists(DATA_DIR . DS . $directorio)){

                $rsProduccionProgramacionOrdenProduccionVersion = $tblProduccionProgramacionOrdenProduccionVersion->insert([
                    'prod_prog_ord_prodc_v__ven_prog_ord_prodc_id'   => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id'],
                    'prod_prog_ord_prodc_v_nombre'                  => 'programacion-orden-produccion-'.$rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id'],
                    'prod_prog_ord_prodc_v_extension'               => 'xlsx',
                    'prod_prog_ord_prodc_v_directorio'              => $directorio,
                    'prod_prog_ord_prodc_v_orden'                   => $version ?? 0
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