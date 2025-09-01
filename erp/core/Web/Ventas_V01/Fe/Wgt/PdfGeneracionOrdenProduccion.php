<?php

class Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion
{
	 
    public function render($id = '')
    {

        if($id == ''){
			exit();
		}

		$tblVentaOrdenProduccion = new Ventas_Ds_VentaOrdenProduccion();

		$rsVentaOrdenProduccion = $tblVentaOrdenProduccion->Listado(['id' => $id], [])['rs'][0];

		if(!$rsVentaOrdenProduccion){
			exit();
		}

        $meses = ['January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo', 'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
					'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre', 'October' => 'Octubre', 'November' => 'Noviembre','December' => 'Diciembre'];

        $pdf = new MyTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false); // Class por defecto de TCPDF

    	$pdf->setPrintHeader(false);
    	$pdf->setPrintFooter(false);
    
		$pdf->AddPage('P', 'A4');

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=13); // fuente agregada manualmente

        $version = $rsVentaOrdenProduccion['ven_ord_prod_v_id'] ? array_key_last(explode(',', $rsVentaOrdenProduccion['ven_ord_prod_v_id'])) : false; // explode para separar por comas y array_key_last para obtener la última key + 1 = total de versiones

        if($version === false){
            
            $pdf->Cell(190, 10, 'ORDEN DE PRODUCCIÓN N°. '.$rsVentaOrdenProduccion['ven_arc_numero'] , 0, 1, 'C');

        }else{

            $versionEstado = end(explode(',', $rsVentaOrdenProduccion['ven_ord_prod_v_estado'])); // explode para separar por comas y end para obtener el último valor

            if($versionEstado == 'Registrado'){

                $pdf->Cell(190, 10, 'ORDEN DE PRODUCCIÓN N°. '.$rsVentaOrdenProduccion['ven_arc_numero'].(($version > 0) ? ' (Rev '.$version. ')' : ''), 0, 1, 'C');

            }else{

                $pdf->Cell(190, 10, 'ORDEN DE PRODUCCIÓN N°. '.$rsVentaOrdenProduccion['ven_arc_numero'].' (Rev '.($version + 1). ')', 0, 1, 'C');

            }

        }

        $pdf->ln();

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $tblVentaOrdenProduccionResponsable = new Ventas_Ds_VentaOrdenProduccionResponsable();

        $rsVentaOrdenProduccionResponsable = ($tblVentaOrdenProduccionResponsable->Listado(['ordenProduccion' => $rsVentaOrdenProduccion['ven_ord_prod_id']],[]))['rs'];

        if(count($rsVentaOrdenProduccionResponsable) > 0){

            foreach($rsVentaOrdenProduccionResponsable as $key => $responsable){

                $arrayResponsable[] = strtoupper($responsable['ven_ord_prod_resp_descripcion']);

            }

            $pdf->Cell(190, 0, 'attn: '. implode(' / ', $arrayResponsable) , 0, 1, 'C');
        
        }else{

            $pdf->Cell(190, 0, 'attn: ..........' , 0, 1, 'C');

        }

        $pdf->Cell(0, 10, '', 0, 1, 'C', false);

        $pdf->MultiCell(50, 6, 'FECHA:', 0, 'L', false, 0);

        if($rsVentaOrdenProduccion['ven_ord_prod_fecha']){
            $fechaOrdenProduccion = new DateTime($rsVentaOrdenProduccion['ven_ord_prod_fecha']);
            $pdf->MultiCell(140, 6, $fechaOrdenProduccion->format('d') . ' DE ' . strtoupper($meses[$fechaOrdenProduccion->format('F')]) . ' DEL ' . $fechaOrdenProduccion->format('Y') , 0, 'L', false, 1);
        }else{
            $pdf->MultiCell(140, 6, '...........', 0, 'L', false, 1);
        }

        $pdf->MultiCell(50, 6, 'CLIENTE:', 0, 'L', false, 0);
        $pdf->MultiCell(140, 6, ($rsVentaOrdenProduccion['ven_ord_prod_cliente']) ? $rsVentaOrdenProduccion['ven_ord_prod_cliente'] : '...........', 0, 'L', false, 1);

        $pdf->MultiCell(50, 6, 'PRODUCTOR:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(140, 6, ($rsVentaOrdenProduccion['ven_ord_prod_productor']) ? $rsVentaOrdenProduccion['ven_ord_prod_productor'] : '..............', 0, 'L', false, 1);

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(50, 6, 'EMBARCADOR:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(140, 6, ($rsVentaOrdenProduccion['ven_ord_prod_embarcador']) ? $rsVentaOrdenProduccion['ven_ord_prod_embarcador'] : '.............', 0, 'L', false, 1);

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(50, 6, 'DESTINO:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(140, 6, ($rsVentaOrdenProduccion['ven_ord_prod_destino']) ? $rsVentaOrdenProduccion['ven_ord_prod_destino'] : '................', 0, 'L', false, 1);

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(50, 6, 'PUERTO DE EMBARQUE:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(140, 6, ($rsVentaOrdenProduccion['ven_ord_prod_puerto_embarque']) ? $rsVentaOrdenProduccion['ven_ord_prod_puerto_embarque'] : '.............', 0, 'L', false, 1);

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(50, 6, 'FECHA DE EMBARQUE:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        if($rsVentaOrdenProduccion['ven_ord_prod_fecha_embarque']){

            $fechaEmbarque = new DateTime($rsVentaOrdenProduccion['ven_ord_prod_fecha_embarque']);
            $pdf->MultiCell(140, 6, 'ANTES DEL ' . $fechaEmbarque->format('d') . ' DE ' . strtoupper($meses[$fechaEmbarque->format('F')]) . ' DEL ' . $fechaEmbarque->format('Y'), 0, 'L', false, 1);

        }else{
            
            $pdf->MultiCell(140, 6, '.............', 0, 'L', false, 1);
        }

        $pdf->ln();

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->SetFillColor(214, 214, 214);

        $pdf->Cell(11, 6, 'ITEM', 1, 0, 'C', true);
        $pdf->Cell(40, 6, 'PRODUCTO', 1, 0, 'C', true);
        $pdf->Cell(114, 6, 'DESCRIPCIÓN', 1, 0, 'C', true);
        $pdf->Cell(25, 6, 'CANTIDAD', 1, 1, 'C', true);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

        $rsVentaOrdenProduccionProducto = ($tblVentaOrdenProduccionProducto->Listado(['ordenProduccion' => $rsVentaOrdenProduccion['ven_ord_prod_id']],[]))['rs'];

        if(count($rsVentaOrdenProduccionProducto) <= 0){

            $pdf->Cell(11, 10, '1.-', 1, 0, 'C', false);
            $pdf->Cell(40, 10, '-------', 1, 0, 'C', false);
            $pdf->Cell(114, 10, '--------', 1, 0, 'C', false);
            $pdf->Cell(25, 10, '---------', 1, 1, 'C', false);

        }else{

            $AlturafilaAnterior = 0;
            $CantidadFilaAnterior = 0;

            foreach($rsVentaOrdenProduccionProducto as $key => $producto){

                $yInicial = $pdf->GetY();

                $pdf->startTransaction();
                $pdf->writeHTMLCell(40, 0, '', '', '<br><br>'.$producto['ven_ord_prod_prodc_titulo']. (($producto['ven_ord_prod_prodc_unidad']) ? ' <br><b> ('.htmlspecialchars($producto['ven_ord_prod_prodc_unidad'], ENT_QUOTES, 'UTF-8').')</b>' : ''). (($producto['art_codigo']) ? ' <br> <b>'.$producto['art_codigo'].'</b>' : ''), 0, 1, false, true, 'C');
                $yFinal = $pdf->GetY();
                $pdf->rollbackTransaction(true); 

                $alturaEstimadaTitulo = ceil($yFinal - $yInicial);

                if (!is_null($producto['ven_ord_prod_prodc_descripcion']) && !str_ends_with($producto['ven_ord_prod_prodc_descripcion'], '</p>')) {
                    
                    $producto['ven_ord_prod_prodc_descripcion'] .= "</p>";

                }

                if (!is_null($producto['ven_ord_prod_prodc_descripcion']) && !str_starts_with($producto['ven_ord_prod_prodc_descripcion'], '<p>')) {
                
                    $producto['ven_ord_prod_prodc_descripcion'] = "<p>".$producto['ven_ord_prod_prodc_descripcion'];

                }

                $yInicial = $pdf->GetY();

                $pdf->startTransaction();
                $pdf->writeHTMLCell(114, 0, '', '', $producto['ven_ord_prod_prodc_descripcion'], 0, 1, false, true, 'C');
                $yFinal = $pdf->GetY();
                $pdf->rollbackTransaction(true); 

                $alturaEstimadaDescripcion = ceil($yFinal - $yInicial);

                $yInicial = $pdf->GetY();

                $pdf->startTransaction();
                $pdf->writeHTMLCell(25, 0, '', '', $producto['ven_ord_prod_prodc_cantidad']. '<br>' . $producto['ven_ord_prod_prodc_unidad_cantidad'] . (($producto['ven_ord_prod_prodc_detalle_cantidad']) ? '<br>'.$producto['ven_ord_prod_prodc_detalle_cantidad'] : ''), 0, 1, false, true, 'C');
                $yFinal = $pdf->GetY();
                $pdf->rollbackTransaction(true); 

                $alturaEstimadaCantidad = ceil($yFinal - $yInicial);

                $promedioAltura = max(round($alturaEstimadaTitulo), round($alturaEstimadaDescripcion), round($alturaEstimadaCantidad)) + 5;

                $pdf->MultiCell(11, $promedioAltura, ($key + 1).'.' , 1, 'C', 0, 0, '', '', true, 0, false, false, $promedioAltura, 'M');

                $saltosAdicionales = intdiv($promedioAltura - $alturaEstimadaTitulo, 4.5);

                $pdf->writeHTMLCell(40, $promedioAltura, '', '', str_repeat("<br>", ($saltosAdicionales >= 2) ? $saltosAdicionales / 2 : $saltosAdicionales) . '<br>' . $producto['ven_ord_prod_prodc_titulo']. (($producto['ven_ord_prod_prodc_unidad']) ? ' <br> <b> ('. htmlspecialchars($producto['ven_ord_prod_prodc_unidad'], ENT_QUOTES, 'UTF-8') .')</b>' : ''). (($producto['art_codigo']) ? ' <br> <b>'.$producto['art_codigo'].'</b>' : ''), 1, 0, false, true, 'C');

                $pdf->MultiCell(114, $promedioAltura, $producto['ven_ord_prod_prodc_descripcion'] , 1, 'L', 0, 1, '', '', true, 0, true, true, $promedioAltura, 'M');


                //if($producto['ven_ord_prod_prodc_unidad'] != $rsVentaOrdenProduccionProducto[$key + 1]['ven_ord_prod_prodc_unidad'] || !$producto['ven_ord_prod_prodc_unidad']){
                
                if($producto['ven_ord_prod_prodc_unir'] == 1 && $rsVentaOrdenProduccionProducto[$key + 1]['ven_ord_prod_prodc_unir'] == 1){

                    $AlturafilaAnterior += $promedioAltura;
                    $CantidadFilaAnterior += $producto['ven_ord_prod_prodc_cantidad'];

                }else{

                    $pdf->SetXY(175, $pdf->GetY() - ($promedioAltura + $AlturafilaAnterior)); // Ajustar para unificar filas
                    $pdf->MultiCell(25,$promedioAltura + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], number_format(($producto['ven_ord_prod_prodc_cantidad'] + $CantidadFilaAnterior), 0, '.', ',') . ' ' . $producto['ven_ord_prod_prodc_unidad_cantidad']. (($producto['ven_ord_prod_prodc_detalle_cantidad']) ? '<br>'.$producto['ven_ord_prod_prodc_detalle_cantidad'] : '') ) , 1, 'C', 0, 1, '', '', true, 0, false, false, $promedioAltura + $AlturafilaAnterior, 'M');
                    
                    $AlturafilaAnterior = 0;
                    $CantidadFilaAnterior = 0;

                }

            }

        }


        $pdf->Cell(0, 0, '', 0, 1, 'C', false);
        
        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->Cell(0, 0, 'INDICACIONES ROTULADO:', 0, 1, 'L', false);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->ln();

        $tblVentaOrdenProduccionIndicacion = new Ventas_Ds_VentaOrdenProduccionIndicacion();

        $rsVentaOrdenProduccionIndicacion = ($tblVentaOrdenProduccionIndicacion->Listado(['ordenProduccion' => $rsVentaOrdenProduccion['ven_ord_prod_id']],[]))['rs'];

        if(count($rsVentaOrdenProduccionIndicacion) > 0){

            foreach($rsVentaOrdenProduccionIndicacion as $key => $indicacion){

                $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=12); // fuente agregada manualmente
                $pdf->MultiCell(10, 0, '-  ', 0, 'R', false, 0);
                $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
                $pdf->MultiCell(180, 0, $indicacion['ven_ind_descripcion'], 0, 'L', false, 1,'','',true, 0, true);

            }

        }else{

            $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=12);
            $pdf->MultiCell(10, 0, '-  ', 0, 'R', false, 0);
            $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
            $pdf->MultiCell(180, 0, '----------- -------------- ------------------------', 0, 'L', false, 1);

        }

        $pdf->Cell(0, 0, '', 0, 1, 'C', false);
        
        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->Cell(0, 0, 'COMENTARIOS/INDICACIONES ADICIONALES:', 0, 1, 'L', false);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->ln();

        $tblVentaOrdenProduccionComentario = new Ventas_Ds_VentaOrdenProduccionComentario();
        $rsVentaOrdenProduccionComentario = ($tblVentaOrdenProduccionComentario->Listado(['ordenProduccion' => $rsVentaOrdenProduccion['ven_ord_prod_id']],[]))['rs'];

        if(count($rsVentaOrdenProduccionComentario) > 0){

            foreach($rsVentaOrdenProduccionComentario as $comentario){

                $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=12); // fuente agregada manualmente
                $pdf->MultiCell(10, 0, '-  ', 0, 'R', false, 0, '', '');
                $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
                $pdf->MultiCell(180, 0, $comentario['ven_com_descripcion'], 0, 'L', false, 1,'','',true, 0, true);

            }

        }else{

            $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=12);
            $pdf->MultiCell(10, 0, '-  ', 0, 'R', false, 0);
            $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
            $pdf->MultiCell(180, 0, '------------- -------------------- ----------------------', 0, 'L', false, 1);

        }

        $pdf->Cell(0, 25,'', 0, 1);

        $tblVentaArchivo = new Ventas_Ds_VentaArchivo();

        $rsVentaArchivo = $tblVentaArchivo->getRowNuevo(['ven_arc_numero =' => $rsVentaOrdenProduccion['ven_arc_numero'], 'ven_arc_estado !=' => 'Eliminado']);

        $tblVentaEmpresa = new Ventas_Ds_VentaEmpresa();

        $rsVentaEmpresa = $tblVentaEmpresa->getRow(['ven_emp_numero_identificacion' => $rsVentaArchivo['ven_arc_vendedor_numero_identificacion']]);

        if($rsVentaEmpresa){

            $tblVentaEmpresaFirmaImagen = new Ventas_Ds_VentaEmpresaFirmaImagen();

            $rsVentaEmpresaFirmaImagen = $tblVentaEmpresaFirmaImagen->getRowNuevo(['ven_emp_firm_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_firm_img_principal =' => 1, 'ven_emp_firm_img_estado !=' => 'Eliminado']);

            if($rsVentaEmpresaFirmaImagen){

                $pdf->SetAlpha(0.7);

                $pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaFirmaImagen['ven_emp_firm_img_temp']), 15, $pdf->GetY() - 25, 60, 30, '', '', 'L', false, 300, '', false, false, 0, false, false, false);

                $pdf->SetAlpha(1);

            }

        }

        $pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'L', false, 1, '', $pdf->GetY() - 10 , true, 0, false, true, 0, 'B');

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
        $pdf->MultiCell(0, 0, 'OP CONFIRMADA POR EL ÁREA DE VENTAS', 0, 'L', false,1);
        

        /* if($rsVentaOrdenProduccion['ven_ord_prod_idioma'] == 'Ingles'){

            $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=13); // fuente agregada manualmente

            $tblVentaOrdenProduccionVersion = new Ventas_Ds_VentaOrdenProduccionVersion();

            $rsVentaOrdenProduccionVersion = $tblVentaOrdenProduccionVersion->getRowNuevo(['ven_ord_prod_v__ven_ord_prod_id =' => $rsVentaOrdenProduccion['ven_ord_prod_id'], 'ven_ord_prod_v_estado =' => 'Registrado']);

            if($rsVentaOrdenProduccionVersion){

                ($rsVentaOrdenProduccionVersion['ven_ord_prod_v_orden'] == 0) ? $pdf->Cell(190, 10, 'PRODUCTION ORDER N°. '.$rsVentaOrdenProduccion['ven_ord_prod_numero'] , 0, 1, 'C') : $pdf->Cell(190, 10, 'PRODUCTION ORDER N°. '.$rsVentaOrdenProduccion['ven_ord_prod_numero'].' (Rev '.$rsVentaOrdenProduccionVersion['ven_ord_prod_v_orden']. ')', 0, 1, 'C');
                
            }else{

                $rsVentaOrdenProduccionVersiones = $tblVentaOrdenProduccionVersion->getAllNuevo(['ven_ord_prod_v__ven_ord_prod_id =' => $rsVentaOrdenProduccion['ven_ord_prod_id'], 'ven_ord_prod_v_estado !=' => 'Eliminado']);

                if(count($rsVentaOrdenProduccionVersiones) <= 0){

                    $pdf->Cell(190, 10, 'PRODUCTION ORDER N°. '.$rsVentaOrdenProduccion['ven_ord_prod_numero'] , 0, 1, 'C');

                }else{

                    $pdf->Cell(190, 10, 'PRODUCTION ORDER N°. '.$rsVentaOrdenProduccion['ven_ord_prod_numero'].' (Rev '.count($rsVentaOrdenProduccionVersiones). ')', 0, 1, 'C');

                }

            }

            $pdf->ln();

            $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

            $tblVentaOrdenProduccionResponsable = new Ventas_Ds_VentaOrdenProduccionResponsable();

            $rsVentaOrdenProduccionResponsable = ($tblVentaOrdenProduccionResponsable->Listado(['ordenProduccion' => $rsVentaOrdenProduccion['ven_ord_prod_id']],[]))['rs'];

         
            if(count($rsVentaOrdenProduccionResponsable) > 0){

                foreach($rsVentaOrdenProduccionResponsable as $key => $responsable){

                    $arrayResponsable[] = strtoupper($responsable['ven_ord_prod_resp_descripcion']);

                }

                $pdf->Cell(190, 0, 'attn: '. implode(' / ', $arrayResponsable) , 0, 1, 'C');
            
            }else{

                $pdf->Cell(190, 0, 'attn: ..........' , 0, 1, 'C');

            }

            $pdf->Cell(0, 10, '', 0, 1, 'C', false);

            $pdf->MultiCell(50, 6, 'DATE:', 0, 'L', false, 0);

            if($rsVentaOrdenProduccion['ven_ord_prod_fecha']){
                $fechaOrdenProduccion = new DateTime($rsVentaOrdenProduccion['ven_ord_prod_fecha']);
                $pdf->MultiCell(140, 6, $fechaOrdenProduccion->format('d') . ' DE ' . strtoupper($meses[$fechaOrdenProduccion->format('F')]) . ' DEL ' . $fechaOrdenProduccion->format('Y') , 0, 'L', false, 1);
            }else{
                $pdf->MultiCell(140, 6, '...........', 0, 'L', false, 1);
            }

            $pdf->MultiCell(50, 6, 'CUSTOMER:', 0, 'L', false, 0);
            $pdf->MultiCell(140, 6, ($rsVentaOrdenProduccion['ven_ord_prod_cliente']) ? $rsVentaOrdenProduccion['ven_ord_prod_cliente'] : '...........', 0, 'L', false, 1);

            $pdf->MultiCell(50, 6, 'PRODUCER:', 0, 'L', false, 0);

            $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

            $pdf->MultiCell(140, 6, ($rsVentaOrdenProduccion['ven_ord_prod_productor']) ? $rsVentaOrdenProduccion['ven_ord_prod_productor'] : '..............', 0, 'L', false, 1);

            $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

            $pdf->MultiCell(50, 6, 'SHIPPER:', 0, 'L', false, 0);

            $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

            $pdf->MultiCell(140, 6, ($rsVentaOrdenProduccion['ven_ord_prod_embarcador']) ? $rsVentaOrdenProduccion['ven_ord_prod_embarcador'] : '.............', 0, 'L', false, 1);

            $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

            $pdf->MultiCell(50, 6, 'DESTINATION:', 0, 'L', false, 0);

            $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

            $pdf->MultiCell(140, 6, ($rsVentaOrdenProduccion['ven_ord_prod_destino']) ? $rsVentaOrdenProduccion['ven_ord_prod_destino'] : '................', 0, 'L', false, 1);

            $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

            $pdf->MultiCell(50, 6, 'PORT OF SHIPMENT:', 0, 'L', false, 0);

            $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

            $pdf->MultiCell(140, 6, ($rsVentaOrdenProduccion['ven_ord_prod_puerto_embarque']) ? $rsVentaOrdenProduccion['ven_ord_prod_puerto_embarque'] : '.............', 0, 'L', false, 1);

            $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

            $pdf->MultiCell(50, 6, 'DATE OF SHIPMENT:', 0, 'L', false, 0);

            $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

            if($rsVentaOrdenProduccion['ven_ord_prod_fecha_embarque']){

                $fechaEmbarque = new DateTime($rsVentaOrdenProduccion['ven_ord_prod_fecha_embarque']);
                $pdf->MultiCell(140, 6, 'BEFORE '. strtoupper($fechaEmbarque->format('F')). ' ' .$fechaEmbarque->format('d') . ', ' . $fechaEmbarque->format('Y'), 0, 'L', false, 1);

            }else{
                
                $pdf->MultiCell(140, 6, '.............', 0, 'L', false, 1);
            }

            $pdf->ln();

            $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

            $pdf->SetFillColor(214, 214, 214);

            $pdf->Cell(11, 6, 'ITEM', 1, 0, 'C', true);
            $pdf->Cell(40, 6, 'PRODUCT', 1, 0, 'C', true);
            $pdf->Cell(114, 6, 'DESCRIPTION', 1, 0, 'C', true);
            $pdf->Cell(25, 6, 'AMOUNT', 1, 1, 'C', true);

            $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

            $tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

            $rsVentaOrdenProduccionProducto = ($tblVentaOrdenProduccionProducto->Listado(['ordenProduccion' => $rsVentaOrdenProduccion['ven_ord_prod_id']],[]))['rs'];

            if(count($rsVentaOrdenProduccionProducto) > 0){

                $AlturafilaAnterior = 0;
                $CantidadFilaAnterior = 0;

                foreach($rsVentaOrdenProduccionProducto as $key => $producto){

                    $yInicial = $pdf->GetY();

                    $pdf->startTransaction();
                    $pdf->writeHTMLCell(40, 0, '', '', '<br><br>'.$producto['ven_ord_prod_prodc_titulo']. (($producto['ven_ord_prod_prodc_unidad']) ? ' <br><b> ('.htmlspecialchars($producto['ven_ord_prod_prodc_unidad'], ENT_QUOTES, 'UTF-8').')</b>' : ''). (($producto['ven_ord_prod_prodc_codigo']) ? ' <br> <b>'.$producto['ven_ord_prod_prodc_codigo'].'</b>' : ''), 0, 1, false, true, 'C');
                    $yFinal = $pdf->GetY();
                    $pdf->rollbackTransaction(true); 

                    $alturaEstimadaTitulo = ceil($yFinal - $yInicial);

                    if (!is_null($producto['ven_ord_prod_prodc_descripcion']) && !str_ends_with($producto['ven_ord_prod_prodc_descripcion'], '</p>')) {
                        
                        $producto['ven_ord_prod_prodc_descripcion'] .= "</p>";

                    }

                    if (!is_null($producto['ven_ord_prod_prodc_descripcion']) && !str_starts_with($producto['ven_ord_prod_prodc_descripcion'], '<p>')) {
                    
                        $producto['ven_ord_prod_prodc_descripcion'] = "<p>".$producto['ven_ord_prod_prodc_descripcion'];

                    }

                    $yInicial = $pdf->GetY();

                    $pdf->startTransaction();
                    $pdf->writeHTMLCell(114, 0, '', '', $producto['ven_ord_prod_prodc_descripcion'], 0, 1, false, true, 'C');
                    $yFinal = $pdf->GetY();
                    $pdf->rollbackTransaction(true); 

                    $alturaEstimadaDescripcion = ceil($yFinal - $yInicial);

                    $yInicial = $pdf->GetY();

                    $pdf->startTransaction();
                    $pdf->writeHTMLCell(25, 0, '', '', $producto['ven_ord_prod_prodc_cantidad']. '<br>' . $producto['ven_ord_prod_prodc_unidad_cantidad'] . (($producto['ven_ord_prod_prodc_detalle_cantidad']) ? '<br>'.$producto['ven_ord_prod_prodc_detalle_cantidad'] : ''), 0, 1, false, true, 'C');
                    $yFinal = $pdf->GetY();
                    $pdf->rollbackTransaction(true); 

                    $alturaEstimadaCantidad = ceil($yFinal - $yInicial);

                    $promedioAltura = max(round($alturaEstimadaTitulo), round($alturaEstimadaDescripcion), round($alturaEstimadaCantidad)) + 5;

                    $pdf->MultiCell(11, $promedioAltura, ($key + 1).'.' , 1, 'C', 0, 0, '', '', true, 0, false, false, $promedioAltura, 'M');

                    $saltosAdicionales = intdiv($promedioAltura - $alturaEstimadaTitulo, 4.5);

                    $pdf->writeHTMLCell(40, $promedioAltura, '', '', str_repeat("<br>", ($saltosAdicionales >= 2) ? $saltosAdicionales / 2 : $saltosAdicionales) . '<br>' . $producto['ven_ord_prod_prodc_titulo']. (($producto['ven_ord_prod_prodc_unidad']) ? ' <br> <b> ('. htmlspecialchars($producto['ven_ord_prod_prodc_unidad'], ENT_QUOTES, 'UTF-8') .')</b>' : ''). (($producto['ven_ord_prod_prodc_codigo']) ? ' <br> <b>'.$producto['ven_ord_prod_prodc_codigo'].'</b>' : ''), 1, 0, false, true, 'C');

                    $pdf->MultiCell(114, $promedioAltura, $producto['ven_ord_prod_prodc_descripcion'] , 1, 'L', 0, 1, '', '', true, 0, true, true, $promedioAltura, 'M');

                    if($producto['ven_ord_prod_prodc_unidad'] != $rsVentaOrdenProduccionProducto[$key + 1]['ven_ord_prod_prodc_unidad'] || !$producto['ven_ord_prod_prodc_unidad']){

                        $pdf->SetXY(175, $pdf->GetY() - ($promedioAltura + $AlturafilaAnterior)); // Ajustar para unificar filas
                        $pdf->MultiCell(25,$promedioAltura + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], number_format(($producto['ven_ord_prod_prodc_cantidad'] + $CantidadFilaAnterior), 0, '.', ',') . ' ' . $producto['ven_ord_prod_prodc_unidad_cantidad']. (($producto['ven_ord_prod_prodc_detalle_cantidad']) ? '<br>'.$producto['ven_ord_prod_prodc_detalle_cantidad'] : '') ) , 1, 'C', 0, 1, '', '', true, 0, false, false, $promedioAltura + $AlturafilaAnterior, 'M');
                        
                        $AlturafilaAnterior = 0;
                        $CantidadFilaAnterior = 0;

                    }else{

                        $AlturafilaAnterior += $promedioAltura;
                        $CantidadFilaAnterior += $producto['ven_ord_prod_prodc_cantidad'];

                    }

                }

            }else{

                $pdf->Cell(11, 10, '1.-', 1, 0, 'C', false);
                $pdf->Cell(40, 10, '-------', 1, 0, 'C', false);
                $pdf->Cell(114, 10, '--------', 1, 0, 'C', false);
                $pdf->Cell(25, 10, '---------', 1, 1, 'C', false);

            }

            $pdf->Cell(0, 0, '', 0, 1, 'C', false);
            
            $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

            $pdf->Cell(0, 0, 'LABELING INDICATIONS:', 0, 1, 'L', false);

            $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

            $pdf->ln();

            $tblVentaOrdenProduccionIndicacion = new Ventas_Ds_VentaOrdenProduccionIndicacion();

            $rsVentaOrdenProduccionIndicacion = ($tblVentaOrdenProduccionIndicacion->Listado(['ordenProduccion' => $rsVentaOrdenProduccion['ven_ord_prod_id']],[]))['rs'];

            if(count($rsVentaOrdenProduccionIndicacion) > 0){

                foreach($rsVentaOrdenProduccionIndicacion as $key => $indicacion){

                    $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=12); // fuente agregada manualmente
                    $pdf->MultiCell(10, 0, '-  ', 0, 'R', false, 0);
                    $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
                    $pdf->MultiCell(180, 0, $indicacion['ven_ind_descripcion'], 0, 'L', false, 1,'','',true, 0, true);

                }

            }else{

                $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=12);
                $pdf->MultiCell(10, 0, '-  ', 0, 'R', false, 0);
                $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
                $pdf->MultiCell(180, 0, '----------- -------------- ------------------------', 0, 'L', false, 1);

            }

            $pdf->Cell(0, 0, '', 0, 1, 'C', false);
            
            $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

            $pdf->Cell(0, 0, 'ADDITIONAL COMMENTS/INDICATIONS:', 0, 1, 'L', false);

            $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

            $pdf->ln();

            $tblVentaOrdenProduccionComentario = new Ventas_Ds_VentaOrdenProduccionComentario();
            $rsVentaOrdenProduccionComentario = ($tblVentaOrdenProduccionComentario->Listado(['ordenProduccion' => $rsVentaOrdenProduccion['ven_ord_prod_id']],[]))['rs'];

            if(count($rsVentaOrdenProduccionComentario) > 0){

                foreach($rsVentaOrdenProduccionComentario as $comentario){

                    $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=12); // fuente agregada manualmente
                    $pdf->MultiCell(10, 0, '-  ', 0, 'R', false, 0, '', '');
                    $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
                    $pdf->MultiCell(180, 0, $comentario['ven_com_descripcion'], 0, 'L', false, 1,'','',true, 0, true);

                }

            }else{

                $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=12);
                $pdf->MultiCell(10, 0, '-  ', 0, 'R', false, 0);
                $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
                $pdf->MultiCell(180, 0, '------------- -------------------- ----------------------', 0, 'L', false, 1);

            }

            $pdf->Cell(0,25,'', 0, 1);

            $tblVentaEmpresa = new Ventas_Ds_VentaEmpresa();

			$rsVentaEmpresa = $tblVentaEmpresa->getRow(['ven_emp_numero_identificacion' => $rsVentaOrdenProduccion['ven_ord_prod_productor_identificacion']]);

            if($rsVentaEmpresa){

                $tblVentaEmpresaFirmaImagen = new Ventas_Ds_VentaEmpresaFirmaImagen();

                $rsVentaEmpresaFirmaImagen = $tblVentaEmpresaFirmaImagen->getRowNuevo(['ven_emp_firm_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_firm_img_principal =' => 1, 'ven_emp_firm_img_estado !=' => 'Eliminado']);

                if($rsVentaEmpresaFirmaImagen){

                    $pdf->SetAlpha(0.7);

                    $pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaFirmaImagen['ven_emp_firm_img_temp']), 15, $pdf->GetY() - 25, 60, 30, 'PNG', '', 'L', false, 300, '', false, false, 0, false, false, false);

                    $pdf->SetAlpha(1);
                }

            }

            $pdf->MultiCell(87, 0, '_________________________________________________', 0, 'L', false, 1, '', $pdf->GetY() - 10 , true, 0, false, true, 0, 'B');

            $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
            $pdf->MultiCell(0, 0, 'OP CONFIRMED BY THE SALES AREA', 0, 'L', false,1);

        } */

        $tblVentaOrdenProduccionVersion = new Ventas_Ds_VentaOrdenProduccionVersion();

        if($versionEstado && $versionEstado === 'Registrado'){

            $rsVentaOrdenProduccionVersion = $tblVentaOrdenProduccionVersion->getRowNuevo(['ven_ord_prod_v_id =' => end(explode(',', $rsVentaOrdenProduccion['ven_ord_prod_v_id'])) ]);

            $pdf->Output(DATA_DIR . DS . $rsVentaOrdenProduccionVersion['ven_ord_prod_v_directorio'] , 'F');

		    return $rsVentaOrdenProduccionVersion['ven_ord_prod_v_directorio'];

        }

        $directorio =  'ventas'. DS . 'orden_produccion' . DS . strtolower($rsVentaOrdenProduccion['ven_arc_tipo']) . DS . strtolower($rsVentaOrdenProduccion['ven_arc_tipo']) .'__orden_produccion_'.$rsVentaOrdenProduccion['ven_ord_prod_id'].'_'.(new DateTime('now'))->format('Ymd_His').'.pdf';

        $pdf->Output(DATA_DIR . DS . $directorio , 'F');

        if(file_exists(DATA_DIR . DS . $directorio)){

            $tblVentaOrdenProduccionVersion->insert([
                'ven_ord_prod_v__ven_ord_prod_id'   => $rsVentaOrdenProduccion['ven_ord_prod_id'],
                'ven_ord_prod_v_orden'              => ($version === false) ? 0 : $version + 1,
                'ven_ord_prod_v_nombre'             => 'OrdenProduccion-'.$rsVentaOrdenProduccion['ven_arc_numero'],
                'ven_ord_prod_v_extension'          => 'pdf',
                'ven_ord_prod_v_directorio'         => $directorio,
                
            ]);

            return $directorio;

        }

        return 'Error de directorio';

    }
}
