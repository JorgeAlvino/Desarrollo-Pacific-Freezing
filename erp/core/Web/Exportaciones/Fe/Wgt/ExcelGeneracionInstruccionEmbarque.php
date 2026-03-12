<?php

class Exportaciones_Fe_Wgt_ExcelGeneracionInstruccionEmbarque
{
	 
    public function render($id = '')
    {

        if($id == ''){
			exit();
		}

		$tblVentaProgramacionOrdenProduccion = new Ventas_Ds_VentaProgramacionOrdenProduccion();
		
		$rsVentaProgramacionOrdenProduccion = $tblVentaProgramacionOrdenProduccion->Listado([
        'params' => $this->crearParamsKendo([
                [ 'field' => 'ven_prog_ord_prod__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                [ 'field' => 'ven_prog_ord_prod_id', 'operator' => 'eq', 'value' => $id]
        ]),
        'joins' => [
            'orden_produccion' => true,
            'archivo' => true,
            'archivo_puerto_origen' => true,
            'archivo_puerto_descarga' => true,
            'archivo_empresa_comprador' => true,
            'exportaciones_agente' => true,
            'exportaciones_nave' => true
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
        $sheet->setTitle('INSTRUCCIÓN EMBARQUE'); 

        $sheet->mergeCells('A2:B2');

        $sheet->getStyle('A2')->getFont()->setBold(true);
        $sheet->getStyle('A2')->getFont()->setSize(20);
        $sheet->getColumnDimension('A')->setWidth(30);
        $sheet->getColumnDimension('B')->setWidth(100);
        $sheet->getRowDimension(2)->setRowHeight(30);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A2')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A2')->getFill()->getStartColor()->setRGB('FFFFCC');

        $sheet->setCellValue('A2', 'INSTRUCCION DE EMBARQUE     '.$rsVentaProgramacionOrdenProduccion['ven_arc_numero'].'-'.$rsVentaProgramacionOrdenProduccion['ven_arc_contenedor'].' / '. ($rsVentaProgramacionOrdenProduccion['ven_ord_prod_cliente'] ?? $rsVentaProgramacionOrdenProduccion['ven_arc_comprador_nombre'] ?? $rsVentaProgramacionOrdenProduccion['ven_emp_nombre_c'] ?? '---------') );
        $sheet->setCellValue('A3', 'PARA');
        $sheet->setCellValue('B3', $rsVentaProgramacionOrdenProduccion['exp_agn_descripcion'] . '-'. $rsVentaProgramacionOrdenProduccion['exp_agn_nombre']);

        $sheet->getStyle('A3:B3')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A3:B3')->getFill()->getStartColor()->setRGB('FFC000');
        $sheet->getStyle('A3')->getFont()->setBold(true);

        $sheet->setCellValue('A4', 'ATENCION');
        $sheet->setCellValue('B4', $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'].' '.$_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'].' '.$_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_materno']);

        $sheet->setCellValue('A5', 'FECHA');
        $sheet->setCellValue('B5', (new DateTime())->format('d/m/Y'));

        $sheet->setCellValue('A6', 'N° CONTRATO');
        $sheet->setCellValue('B6', $rsVentaProgramacionOrdenProduccion['ven_arc_numero'].'-'.$rsVentaProgramacionOrdenProduccion['ven_arc_contenedor']);

        $tblEmpresaAreaTrabajo = new Empresas_Ds_Empresa();

        $rsEmpresaAreaTrabajo = $tblEmpresaAreaTrabajo->getRow(['emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], 'emp_estado' => 1]);

        $sheet->setCellValue('A7', 'EXPORTADOR');
        $sheet->setCellValue('B7', $rsEmpresaAreaTrabajo['emp_nombre']);

        $sheet->getStyle('A7:B7')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A7:B7')->getFill()->getStartColor()->setRGB('FFC000');
        $sheet->getStyle('A7')->getFont()->setBold(true);

        $sheet->setCellValue('A8', 'RUC');
        $sheet->setCellValueExplicit('B8', $rsEmpresaAreaTrabajo['emp_ruc'], PHPExcel_Cell_DataType::TYPE_STRING);

        $sheet->setCellValue('A9', 'CODIGO DE UBIGEO');
        $sheet->setCellValueExplicit('B9', $rsEmpresaAreaTrabajo['emp_ubigeo'], PHPExcel_Cell_DataType::TYPE_STRING);

        $sheet->setCellValue('A10', 'DIRECCION');
        $sheet->setCellValue('B10', $rsEmpresaAreaTrabajo['emp_direccion'].', '.$rsEmpresaAreaTrabajo['emp_distrito'].', '.$rsEmpresaAreaTrabajo['emp_departamento'].', '.$rsEmpresaAreaTrabajo['emp_pais_iso']);

        $sheet->setCellValue('A11', 'CONTACTO');
        $sheet->setCellValue('B11', 'CAROL GUTIERREZ');

        $sheet->setCellValue('A12', 'TELEFONOS');
        $sheet->setCellValue('B12', '51-14370614');

        $sheet->setCellValue('A13', 'E-MAIL');
        $sheet->setCellValue('B13', 'carolgutierrez@pacificfreezing.com');

        $sheet->setCellValue('A14', 'NOMBRE EN FACTURA');
        $sheet->setCellValue('B14', $rsVentaProgramacionOrdenProduccion['ven_arc_comprador_nombre'] ?? $rsVentaProgramacionOrdenProduccion['ven_emp_nombre_c'] ?? '-------------');
        //$sheet->setCellValue('B14', $rsVentaProgramacionOrdenProduccion['ven_ord_prod_cliente'] ?? $rsVentaProgramacionOrdenProduccion['ven_arc_comprador_nombre'] ?? $rsVentaProgramacionOrdenProduccion['ven_emp_nombre_c'] ?? '-------------');

        $sheet->getStyle('A14:B14')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A14:B14')->getFill()->getStartColor()->setRGB('FFC000');
        $sheet->getStyle('A14')->getFont()->setBold(true);

        $sheet->setCellValue('A15', 'DIRECCION');
        $sheet->setCellValue('B15', $rsVentaProgramacionOrdenProduccion['ven_arc_comprador_direccion'] ?? $rsVentaProgramacionOrdenProduccion['ven_emp_direccion_c']. ((!empty($rsVentaProgramacionOrdenProduccion['ven_emp_distrito_c'])) ? ', '.$rsVentaProgramacionOrdenProduccion['ven_emp_distrito_c']: '').', '. $rsVentaProgramacionOrdenProduccion['ven_emp_departamento_c']. ', '.$rsVentaProgramacionOrdenProduccion['ven_emp_pais_c']);

        $sheet->setCellValue('A16', 'RUC');
        $sheet->setCellValue('B16', $rsVentaProgramacionOrdenProduccion['ven_arc_comprador_numero_identificacion'] ?? $rsVentaProgramacionOrdenProduccion['ven_emp_numero_identificacion_c']);

        $sheet->setCellValue('A17', 'LINEA NAVIERA');
        $sheet->setCellValue('B17', $rsVentaProgramacionOrdenProduccion['exp_nav_empresa']);

        $sheet->getStyle('A17:B17')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A17:B17')->getFill()->getStartColor()->setRGB('FFC000');
        $sheet->getStyle('A17')->getFont()->setBold(true);

        $sheet->setCellValue('A18', 'BOOKING');
        $sheet->setCellValue('B18', $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_booking']);

        $sheet->setCellValue('A19', 'NAVE');
        $sheet->setCellValue('B19', $rsVentaProgramacionOrdenProduccion['exp_nav_barco'].' '. $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_numero_viaje']);

        $sheet->setCellValue('A20', 'ETA-DESTINO');
        $sheet->setCellValue('B20', ($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_eta_destino']) ? (new DateTime($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_eta_destino']))->format('d/m/Y') : '');

        $sheet->setCellValue('A21', 'ETA-PAITA');
        $sheet->setCellValue('B21', ($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_eta_paita']) ? (new DateTime($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_eta_paita']))->format('d/m/Y') : '');

        $sheet->setCellValue('A22', 'PUERTO DE EMBARQUE');
        $sheet->setCellValue('B22', $rsVentaProgramacionOrdenProduccion['ven_ord_prod_puerto_embarque'] ?? $rsVentaProgramacionOrdenProduccion['ven_arc_origen'] ?? $rsVentaProgramacionOrdenProduccion['ven_prt_nombre_o'].', '.$rsVentaProgramacionOrdenProduccion['ven_prt_pais_o']);

        $sheet->setCellValue('A23', 'PUERTO DE DESTINO');
        $sheet->setCellValue('B23', $rsVentaProgramacionOrdenProduccion['ven_arc_descarga'] ?? $rsVentaProgramacionOrdenProduccion['ven_prt_nombre_d'].', '.$rsVentaProgramacionOrdenProduccion['ven_prt_pais_d']);

        $sheet->setCellValue('A24', 'MERCADERIA');

        $sheet->getStyle('A24:B24')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A24:B24')->getFill()->getStartColor()->setRGB('FFC000');
        $sheet->getStyle('A24')->getFont()->setBold(true);

        $sheet->setCellValue('A25', 'DESCRIPCION');

        $tblProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

        $rsProgramacionOrdenProduccionProducto = $tblProgramacionOrdenProduccionProducto->Listado([
        'params' => $this->crearParamsKendo([
                [ 'field' => 'ven_prog_ord_prod_prodc__edo_id', 'operator' => 'neq', 'value' => ESTADO_ELIMINADO],
                [ 'field' => 'ven_prog_ord_prod_prodc__ven_prog_ord_prod_id', 'operator' => 'eq', 'value' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id']]
        ]),
        'joins' => [
            'orden_produccion_producto' => true,
            'archivo_producto' => true,
            'producto' => true,
            'articulo' => true
        ]]);


        if($rsProgramacionOrdenProduccionProducto['total'] == 0){

            $sheet->setCellValue('B25', "-----------");

        }else{

            $productos = '';
            $altura = 15;
            $totalPesoNeto = 0;
            $unidadPesoNeto = '';
            $totalMonto = 0;

            foreach($rsProgramacionOrdenProduccionProducto['rs'] as $producto){

                $montoTotalProducto = $producto['ven_prog_ord_prod_prodc_cantidad'] * ($producto['ven_arc_prod_precio'] ?? $producto['ven_prog_ord_prod_prodc_precio_unitario'] ?? 0);

                $productos .= $producto['art_nombre']. ' / '. $producto['ven_prog_ord_prod_prodc_bulto'].' Und.' . ' / ' . $producto['ven_prog_ord_prod_prodc_cantidad'].' '.($producto['ven_ord_prod_prodc_unidad_cantidad'] ?? $producto['ven_arc_prod_unidad_cantidad']). ' / $'. number_format($montoTotalProducto, 2, '.', ','). "\r\n";
                $altura += 15;
                $totalPesoNeto += $producto['ven_prog_ord_prod_prodc_cantidad'];
                $unidadPesoNeto = ($producto['ven_ord_prod_prodc_unidad_cantidad'] ?? $producto['ven_arc_prod_unidad_cantidad']);
                $totalMonto += $montoTotalProducto;

            }

            $sheet->setCellValue('B25', $productos);
            $sheet->getRowDimension(25)->setRowHeight($altura);
            $sheet->getStyle('A25:B25')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A25:B25')->getAlignment()->setWrapText(true);

        }

        $sheet->setCellValue('A26', 'PARTIDA ARANCELARIA');
        $sheet->setCellValue('B26', 'SUGERIDA: 0');

        $sheet->setCellValue('A27', 'PESO NETO EXPORTABLE');
        $sheet->setCellValue('B27', $totalPesoNeto. ' '. $unidadPesoNeto);

        $sheet->setCellValue('A28', 'PESO BRUTO');
        $sheet->setCellValue('B28', ($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_peso_bruto']) ? $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_peso_bruto'].' '. $unidadPesoNeto : '');

        $sheet->setCellValue('A29', 'VALOR FOB US$');
        $sheet->setCellValueExplicit('B29', number_format($totalMonto, 2, '.', ','), PHPExcel_Cell_DataType::TYPE_STRING);

        $sheet->setCellValue('A30', 'REGIMEN AL QUE SE ACOGE');
        $sheet->setCellValue('B30', 'DRAWBACK');

        $sheet->mergeCells('A31:B31');
        $sheet->setCellValue('A31', 'INFORMACION IMPORTANTE PARA PLANTA DE LLENADO');
        
        $sheet->getStyle('A31:B31')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A31:B31')->getFill()->getStartColor()->setRGB('FFC000');
        $sheet->getStyle('A31')->getFont()->setBold(true);
        $sheet->getStyle('A31')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('A32', 'INFORMACION IMPORTANTE PARA EL EMBACADOR (LEER)');
        $sheet->setCellValue('B32', $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_informacion']);
        $sheet->getRowDimension(32)->setRowHeight(count(explode("\n", $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_informacion'])) * 15);
        $sheet->getStyle('A32:B32')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A32:B32')->getAlignment()->setWrapText(true);

        $sheet->mergeCells('A33:B33');
        $sheet->setCellValue('A33', 'INSTRUCCIONES ADICIONALES PARA AGENTE DE ADUANAS');

        $sheet->getStyle('A33:B33')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
        $sheet->getStyle('A33:B33')->getFill()->getStartColor()->setRGB('FFC000');
        $sheet->getStyle('A33')->getFont()->setBold(true);
        $sheet->getStyle('A33')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->setCellValue('A34', 'CONSIDERAR PESO NETO');
        $sheet->setCellValue('B34', $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_peso_neto']);
        $sheet->getRowDimension(34)->setRowHeight(count(explode("\n", $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_peso_neto'])) * 15);
        $sheet->getStyle('A34:B34')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A34:B34')->getAlignment()->setWrapText(true);

        $sheet->setCellValue('A35', 'CONGELADO');
        $sheet->setCellValue('B35', $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_congelado']);
        $sheet->getRowDimension(35)->setRowHeight(count(explode("\n", $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_congelado'])) * 15);
        $sheet->getStyle('A35:B35')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A35:B35')->getAlignment()->setWrapText(true);

        $sheet->setCellValue('A36', 'PARA CONSUMO HUMANO');
        $sheet->setCellValue('B36', $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_consumo_humano']);
        $sheet->getRowDimension(36)->setRowHeight(count(explode("\n", $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_consumo_humano'])) * 15);
        $sheet->getStyle('A36:B36')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A36:B36')->getAlignment()->setWrapText(true);

        $sheet->getStyle('A2:B36')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

        $sheet->setSelectedCell('A2');

        try{

            $tblExportacionesProgramacionOrdenProduccionVersion = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionVersion();

            $rsVentaExportacionesProgramacionOrdenProduccionVersion = $tblExportacionesProgramacionOrdenProduccionVersion->Listado(['programacionOrdenProduccion' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id']]);

            if($rsVentaExportacionesProgramacionOrdenProduccionVersion['total'] > 0 && $rsVentaExportacionesProgramacionOrdenProduccionVersion['rs'][0]['exp_prog_ord_prod_v__edo_id'] == 1){

                $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                $objWriter->save(DATA_DIR . DS . $rsVentaExportacionesProgramacionOrdenProduccionVersion['rs'][0]['exp_prog_ord_prod_v_directorio']);
    
                return;
    
            }
            
            if($rsVentaExportacionesProgramacionOrdenProduccionVersion['total'] == 0 || $rsVentaExportacionesProgramacionOrdenProduccionVersion['rs'][0]['exp_prog_ord_prod_v_orden'] == 0){

                $version = 0;

            }else{
    
                $version = $rsVentaExportacionesProgramacionOrdenProduccionVersion['rs'][0]['exp_prog_ord_prod_v_orden'];
    
                if($rsVentaExportacionesProgramacionOrdenProduccionVersion['rs'][0]['exp_prog_ord_prod_v__edo_id'] != 1){
    
                    $version++;
    
                }
    
            }

            $directorio = 'ventas' . DS . 'programacion_orden_produccion' . DS . 'programacion_orden_produccion_'.$rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id'].'_'.(new DateTime('now'))->format('Ymd_His').'.xlsx';

            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
            $objWriter->save(DATA_DIR . DS . $directorio);
    
            if(file_exists(DATA_DIR . DS . $directorio)){

                $rsVentaExportacionesProgramacionOrdenProduccionVersion = $tblExportacionesProgramacionOrdenProduccionVersion->insert([
                    'exp_prog_ord_prod_v__ven_prog_ord_prod_id'   => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id'],
                    'exp_prog_ord_prod_v_nombre'         => 'Programacion-Orden-Produccion-'.$rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id'],
                    'exp_prog_ord_prod_v_extension'      => 'xlsx',
                    'exp_prog_ord_prod_v_directorio'     => $directorio,
                    'exp_prog_ord_prod_v_orden'          => $version ?? 0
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