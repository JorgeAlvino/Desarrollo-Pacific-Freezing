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

        $sheet->setCellValue('A1', 'BOOKING:');
        $sheet->setCellValue('B1', $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_booking'] ?? str_repeat('-', 10));
        $sheet->mergeCells('B1:C1');

        $sheet->getStyle('A1:C1')->getFont()->setBold(true);
        $sheet->getStyle('B1')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A1:C1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A1:C1')->getFill()->getStartColor()->setRGB('002060');
        $sheet->getStyle('A1:C1')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('B1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('A3', 'DESTINO:');
        $sheet->setCellValue('B3', (empty($rsVentaProgramacionOrdenProduccion['ven_ord_prod_destino__ven_prt_id']) ? $rsVentaProgramacionOrdenProduccion['ven_prt_nombre_d'].'-'.$rsVentaProgramacionOrdenProduccion['ven_prt_pais_d'] : $rsVentaProgramacionOrdenProduccion['ven_prt_nombre_od'].'-'.$rsVentaProgramacionOrdenProduccion['ven_prt_pais_od'] ));
        $sheet->mergeCells('B3:C3');
        $sheet->getStyle('A3:C3')->getFont()->setBold(true);
        $sheet->getStyle('A3:C3')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A3:C3')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A3:C3')->getFill()->getStartColor()->setRGB('002060');
        $sheet->getStyle('A3:C3')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('B3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $cabecera = ['N° GUIA DE REMISION ELECTRONICA REMITENTE', 'FCL', 'PRECINTO DE ADUANAS FINAL', 'PRECINTO DE LINEA FINAL', 'CÓDIGO DE PRODUCTO', 'DESCRIPCIÓN DE PRODUCTO', 'BULTOS SEGÚN CODIGO', 'PESO SEGÚN CODIGO(LB)', 'EMPAQUE', 'PESO NETO (LB)', 'PESO BRUTO (KG)']; // Se agrega espacios en algunas columnas para que se adecue bien en el excel

        $sheet->fromArray( $cabecera, NULL, 'A5' );

        foreach($cabecera as $key => $item){

            switch($key){
                case 0:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(25);
                    break;
                case 5:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(50);
                    break;
                default:
                    $sheet->getColumnDimensionByColumn($key)->setWidth(20);
            }
            
        }

        $sheet->getStyle('A5:K5')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A5:K5')->getFont()->setBold(true);
        $sheet->getStyle('A5:K5')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A5:K5')->getFill()->getStartColor()->setRGB('002060');
        $sheet->getStyle('A5:K5')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A5:K5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(5)->setRowHeight(40);

        //------------------------------------------------------------------------------------//

        $totalCantidad = 0;
        $totalBulto = 0;

        $row = 6;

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

                $sheet->getRowDimension($row)->setRowHeight(30);

                $datosXML = $this->ObtenerTipoXml(DATA_DIR . DS . $guia['prod_prog_ord_prod_gui_directorio_xml'] . '.' . $guia['prod_prog_ord_prod_gui_extension_xml']);

                $sheet->setCellValue('A'.$row, $guia['prod_prog_ord_prod_gui_numero_xml'] ?? (($datosXML['datos']['numeracion']) ? $datosXML['datos']['numeracion'] : str_repeat('-', 5))); // guia de remision
                $sheet->setCellValue('B'.$row, $guia['prod_prog_ord_prod_gui_fcl_xml'] ?? (($datosXML['datos']['envio']['numero_contenedor']) ? $datosXML['datos']['envio']['numero_contenedor'] : str_repeat('-', 5))); // fcl
                $sheet->setCellValue('C'.$row, $guia['prod_prog_ord_prod_gui_aduana_xml'] ?? '------'); // precinto aduanas final
                $sheet->setCellValue('D'.$row, $guia['prod_prog_ord_prod_gui_linea_xml'] ?? (($datosXML['datos']['envio']['numero_precinto']) ? $datosXML['datos']['envio']['numero_precinto'] : str_repeat('-', 5))); // precinto linea final

                $sheet->setCellValue('K'.$row, $guia['prod_prog_ord_prod_gui_peso_bruto_xml'] ?? (($datosXML['datos']['envio']['peso_bruto_total']) ? $datosXML['datos']['envio']['peso_bruto_total'] : str_repeat('-', 5))); // peso bruto

                $tblProduccionProgramacionOrdenProduccionGuiaProducto = new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuiaProducto();

                $rsProduccionProgramacionOrdenProduccionGuiaProducto = $tblProduccionProgramacionOrdenProduccionGuiaProducto->Listado([
                    'params' => $this->crearParamsKendo([
                        [ 'field' => 'prod_prog_ord_prod_gui_prodc__edo_id', 'operator' => 'neq', 'value' => '7'],
                        [ 'field' => 'prod_prog_ord_prod_gui_prodc__prod_prog_ord_prod_gui_id', 'operator' => 'eq', 'value' => $guia['prod_prog_ord_prod_gui_id']]
                    ]),
                    'joins' => [
                        'programacion_orden_produccion_producto' => true,
                        'orden_produccion_producto' => true,
                        'archivo_producto' => true,
                        'producto' => true,
                        'articulo' => true
                    ]
                ]);

                if($rsProduccionProgramacionOrdenProduccionGuiaProducto['total'] > 0){

                    foreach($rsProduccionProgramacionOrdenProduccionGuiaProducto['rs'] as $producto){

                        $sheet->getRowDimension($row)->setRowHeight(30);

                        $sheet->setCellValue('E'.$row, $producto['art_codigo'] ?? str_repeat('-', 10) ); // codigo producto

                        $descripcion = $producto['prod_prog_ord_prod_gui_prodc_descripcion'] ?? $producto['art_nombre'] ?? str_repeat('-', 10);

                        $descripcion = iconv('UTF-8', 'ASCII//TRANSLIT', $descripcion); // Convierte a ASCII para evitar problemas con caracteres especiales
        
                        $caracteres = mb_strlen($descripcion, 'UTF-8');

                        if($caracteres > 45){
        
                            $rowHeight = 15 + (12 * ceil($caracteres / 45));
                            $actualHeight = $sheet->getRowDimension($row)->getRowHeight();
        
                            if($actualHeight < $rowHeight){
                                $sheet->getRowDimension($row)->setRowHeight($rowHeight);
                            }
        
                        }
        
                        $sheet->setCellValue('F'.$row, $descripcion); // descripcion producto
                        $sheet->setCellValue('G'.$row, $producto['ven_prog_ord_prod_prodc_bulto'] ?? str_repeat('-', 5)); // bultos segun codigo
                        $sheet->setCellValue('H'.$row, $producto['prod_prog_ord_prod_gui_prodc_peso_codigo'] ?? str_repeat('-', 5)); // peso segun codigo
                        $sheet->setCellValue('I'.$row, $producto['prod_prog_ord_prod_gui_prodc_empaque'] ?? str_repeat('-', 5)); // Empaque
                        $sheet->setCellValue('J'.$row, $producto['prod_prog_ord_prod_gui_prodc_peso_codigo'] ?? str_repeat('-', 5)); // peso neto
        
                        $row++;

                    }
                }

                $row = ($row > $rowInicial) ? $row - 1 : $row;

                $sheet->mergeCells('A'.$rowInicial.':A'.$row);
                $sheet->mergeCells('B'.$rowInicial.':B'.$row);
                $sheet->mergeCells('C'.$rowInicial.':C'.$row);
                $sheet->mergeCells('D'.$rowInicial.':D'.$row);
                $sheet->mergeCells('J'.$rowInicial.':J'.$row);
                $sheet->mergeCells('K'.$rowInicial.':K'.$row);

                $sheet->getStyle('A'.$rowInicial.':K'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $sheet->getStyle('A'.$rowInicial.':K'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
                $sheet->getStyle('A'.$rowInicial.':K'.$row)->getFill()->getStartColor()->setRGB('D8D5FB');
                $sheet->getStyle('A'.$rowInicial.':K'.$row)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
                $sheet->getStyle('A'.$rowInicial.':K'.$row)->getFont()->setBold(true);
                $sheet->getStyle('A'.$rowInicial.':K'.$row)->getAlignment()->setWrapText(true);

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
                $objWriter->save(DATA_DIR . DS . $rsProduccionProgramacionOrdenProduccionVersion['rs'][0]['prod_prog_ord_prodc_v_directorio']);
    
                return $rsProduccionProgramacionOrdenProduccionVersion['rs'][0]['prod_prog_ord_prodc_v_id'];
    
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

                return $rsProduccionProgramacionOrdenProduccionVersion;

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