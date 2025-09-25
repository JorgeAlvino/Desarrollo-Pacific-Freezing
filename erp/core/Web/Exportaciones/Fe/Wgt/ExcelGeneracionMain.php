<?php

class Exportaciones_Fe_Wgt_ExcelGeneracionMain
{
	 
    public function render($id = '')
    {

        if($id == ''){
			exit();
		}

		$tblVentaProgramacionOrdenProduccion = new Ventas_Ds_VentaProgramacionOrdenProduccion();
		
		$rsVentaProgramacionOrdenProduccion = $tblVentaProgramacionOrdenProduccion->Listado(['id' => $id, 'joins' => [
            'orden_produccion' => true,
            'archivo' => true,
            'incotermino' => true,
            'archivo_detalle' => true,
            'archivo_puerto_origen' => true,
            'archivo_puerto_descarga' => true,
            'archivo_empresa_comprador' => true,
            'exportaciones_agente' => true,
            'exportaciones_nave' => true,
            'exportaciones_paquete' => true,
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

        $sheet->setCellValue('A1', 'MAIN FORM');
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->mergeCells('A1:B1');

        $sheet->setCellValue('A3', 'BASIC INFO');
        $sheet->getStyle('A3')->getFont()->setBold(true);
        $sheet->mergeCells('A3:B3');

        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->getColumnDimension('C')->setWidth(30);

        $sheet->setCellValue('A4', '#');
        $sheet->setCellValue('B4', 'Field Description');
        $sheet->getStyle('A4:B4')->getFont()->setBold(true);

        $list = [['Shipper'], ['Customer'], ['Sales Contract No.'], ['Orden de Embarque'], ['Shipping Line'], ['Booking No.'], ['Name of Vessel'], ['Voyage No.'], ['Date of Shipment'], ['Port of Discharge'], ['ETA Destino'], ['AWB/OBL Number'], ['Invoice No.'], ['Invoice Date'], ['Price Terms'], ['Payment Terms'], ['Type of Packaging'], ['Username']];

        $row = 5;

        foreach($list as $key => $item){

            $sheet->setCellValue('A'.($key + $row), $key + 1);
            $sheet->setCellValue('B'.($key + $row), $item[0].': ');
            
        }

        $sheet->setCellValue('C5', $rsVentaProgramacionOrdenProduccion['ven_ord_prod_productor'] ?? $rsVentaProgramacionOrdenProduccion['ven_arc_vendedor_nombre'] ?? '');
        $sheet->setCellValue('C6', $rsVentaProgramacionOrdenProduccion['ven_ord_prod_cliente'] ?? $rsVentaProgramacionOrdenProduccion['ven_arc_comprador_nombre'] ?? '');
        $sheet->setCellValue('C7', $rsVentaProgramacionOrdenProduccion['ven_arc_numero'].'-'.$rsVentaProgramacionOrdenProduccion['ven_arc_contenedor']);
        $sheet->setCellValue('C8', $rsVentaProgramacionOrdenProduccion['ven_arc_numero'].'-'.$rsVentaProgramacionOrdenProduccion['ven_arc_contenedor'].' / '. ($rsVentaProgramacionOrdenProduccion['ven_ord_prod_cliente'] ?? $rsVentaProgramacionOrdenProduccion['ven_arc_comprador_nombre'] ?? $rsVentaProgramacionOrdenProduccion['ven_emp_nombre_c'] ?? '---------') );
        $sheet->setCellValue('C9', $rsVentaProgramacionOrdenProduccion['exp_nav_empresa']);
        $sheet->setCellValue('C10', $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_booking']);
        $sheet->setCellValue('C11', $rsVentaProgramacionOrdenProduccion['exp_nav_barco']);
        $sheet->setCellValue('C12', $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_numero_viaje']);
        $sheet->setCellValue('C13', (new DateTime($rsVentaProgramacionOrdenProduccion['ven_arc_fecha_envio']))->format('M d, Y'));
        $sheet->setCellValue('C14', $rsVentaProgramacionOrdenProduccion['ven_prt_nombre_d'].', '.$rsVentaProgramacionOrdenProduccion['ven_prt_pais_d']);
        $sheet->setCellValue('C15', (new DateTime($rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_eta_destino']))->format('M d, Y'));
        $sheet->setCellValueExplicit('C16', '910679077',PHPExcel_Cell_DataType::TYPE_STRING);
        $sheet->setCellValue('C17', 'ORAN SEM 18');
        $sheet->setCellValue('C18', (new DateTime($rsVentaProgramacionOrdenProduccion['ven_arc_fecha_archivo']))->format('M d, Y'));
        $sheet->setCellValue('C19', $rsVentaProgramacionOrdenProduccion['ven_inc_descripcion']);
        $sheet->setCellValue('C20', $rsVentaProgramacionOrdenProduccion['ven_det_descripcion']);
        $sheet->setCellValueExplicit('C21', $rsVentaProgramacionOrdenProduccion['exp_pqt_descripcion'],PHPExcel_Cell_DataType::TYPE_STRING);
        $sheet->setCellValue('C22', 'DELIA ALBURQUEQUE');

        $sheet->getStyle('A5:A22'.$row)->getAlignment()->setWrapText(true);

        $sheet->setCellValue('A24', 'SHIPMENT INFO');
        $sheet->getStyle('A24')->getFont()->setBold(true);
        $sheet->mergeCells('A24:B24');

        $cabecera = ['#', 'Product Name', 'Secondary Description', 'Measure Unit', 'Container No.', 'Seal Number', 'Qty Count', 'Net Weight', 'Gross Weight', 'Unit Price', 'Amount'];

        $sheet->fromArray( $cabecera, NULL, 'A25' );

        $tblProgramacionOrdenProduccionProducto = new Ventas_Ds_VentaProgramacionOrdenProduccionProducto();

        $rsProgramacionOrdenProduccionProducto = $tblProgramacionOrdenProduccionProducto->Listado(['programacionOrdenProduccion' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id'], 'joins' => [
            'orden_produccion_producto' => true,
            'archivo_producto' => true,
            'producto' => true,
            'articulo' => true
        ]]);

        if($rsProgramacionOrdenProduccionProducto['total'] > 0){

            $row = 26;

            foreach($rsProgramacionOrdenProduccionProducto['rs'] as $key => $producto){

                $sheet->setCellValue('A'.$row, $key + 1);
                $sheet->setCellValue('B'.$row, $producto['ven_ord_prod_prodc_titulo'] ?? $producto['ven_arc_prod_titulo'] ?? $producto['ven_prod_titulo'] ?? str_repeat('-', 10));
                $sheet->setCellValue('C'.$row, $producto['ven_ord_prod_prodc_descripcion']);
                $sheet->setCellValue('D'.$row, $producto['ven_ord_prod_prodc_unidad_cantidad']);

                $sheet->setCellValue('G'.$row, $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_contenedor']);
                $sheet->setCellValue('H'.$row, $producto['ven_prog_ord_prod_prodc_cantidad']);
                $sheet->setCellValue('I'.$row, $producto['ven_prog_ord_prod_peso_bruto']);
                $sheet->setCellValue('J'.$row, $producto['ven_arc_prod_precio']);
                $sheet->setCellValue('K'.$row, '=(H'.$row.' * J'.$row.')');
                $sheet->getStyle('K'.$row)
                ->getNumberFormat()
                ->setFormatCode('"USD "#,##0.00');

                $row++;

            }

        }

        $sheet->getStyle('A5:A'.$row)->getAlignment()->setWrapText(true);
        $sheet->getStyle('A5:A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $sheet->setSelectedCell('A2');

        try{

            $tblExportacionesProgramacionOrdenProduccionMain = new Exportaciones_Ds_ExportacionesProgramacionOrdenProduccionMain();

            $rsVentaExportacionesProgramacionOrdenProduccionMain = $tblExportacionesProgramacionOrdenProduccionMain->Listado(['programacionOrdenProduccion' => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id']]);

            if($rsVentaExportacionesProgramacionOrdenProduccionMain['total'] > 0 && $rsVentaExportacionesProgramacionOrdenProduccionMain['rs'][0]['exp_prog_ord_prod_m__edo_id'] == 1){

                $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                $objWriter->save(DATA_DIR . DS . $rsVentaExportacionesProgramacionOrdenProduccionMain['rs'][0]['exp_prog_ord_prod_m_directorio']);
    
                return;
    
            }
            
            if($rsVentaExportacionesProgramacionOrdenProduccionMain['total'] == 0 || $rsVentaExportacionesProgramacionOrdenProduccionMain['rs'][0]['exp_prog_ord_prod_m_orden'] == 0){

                $version = 0;

            }else{
    
                $version = $rsVentaExportacionesProgramacionOrdenProduccionMain['rs'][0]['exp_prog_ord_prod_m_orden'];
    
                if($rsVentaExportacionesProgramacionOrdenProduccionMain['rs'][0]['exp_prog_ord_prod_m__edo_id'] != 1){
    
                    $version++;
    
                }
    
            }

            $directorio = 'exportacion' . DS . 'main' . DS . 'main_'.$rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id'].'_'.(new DateTime('now'))->format('Ymd_His').'.xlsx';

            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
            $objWriter->save(DATA_DIR . DS . $directorio);
    
            if(file_exists(DATA_DIR . DS . $directorio)){

                $rsVentaExportacionesProgramacionOrdenProduccionMain = $tblExportacionesProgramacionOrdenProduccionMain->insert([
                    'exp_prog_ord_prod_m__ven_prog_ord_prod_id'   => $rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id'],
                    'exp_prog_ord_prod_m_nombre'         => 'Programacion-Orden-Produccion-main-'.$rsVentaProgramacionOrdenProduccion['ven_prog_ord_prod_id'],
                    'exp_prog_ord_prod_m_extension'      => 'xlsx',
                    'exp_prog_ord_prod_m_directorio'     => $directorio,
                    'exp_prog_ord_prod_m_orden'          => $version ?? 0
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
}