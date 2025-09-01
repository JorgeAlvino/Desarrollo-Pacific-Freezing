<?php

class Ventas_Fe_Wgt_PdfGeneracionOrdenProduccion
{
	 
    public function render($id = '')
    {

        if($id == ''){
			exit();
		}

		$tblVentaOrdenProduccion = new Ventas_Ds_VentaOrdenProduccion();


		$rsVentaOrdenProduccion = $tblVentaOrdenProduccion->Listado(['id' => $id, 'joins' => [
            'orden_produccion_destino' => true,
            'orden_produccion_embarque' => true,
            'archivo' => true ,
            'archivo_puerto_origen' => true,
			'archivo_puerto_descarga' => true,
			'archivo_empresa_vendedor' => true,
			'archivo_empresa_comprador' => true
            ]
        ])['rs'][0];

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

        $tblVentaOrdenProduccionVersion = new Ventas_Ds_VentaOrdenProduccionVersion();

		$rsVentaOrdenProduccionVersion = $tblVentaOrdenProduccionVersion->Listado(['ordenProduccion' => $rsVentaOrdenProduccion['ven_ord_prod_id']]);

        if($rsVentaOrdenProduccionVersion['total'] == 0 || ($rsVentaOrdenProduccionVersion['rs'][0]['ven_ord_prod_v_orden'] == 0 && $rsVentaOrdenProduccionVersion['rs'][0]['ven_ord_prod_v__edo_id'] == ESTADO_REGISTRADO)){

            $pdf->Cell(190, 10, 'ORDEN DE PRODUCCIÓN N°. '.$rsVentaOrdenProduccion['ven_arc_numero'].'-'.$rsVentaOrdenProduccion['ven_arc_contenedor'] , 0, 1, 'C');

		}else{

			$version = $rsVentaOrdenProduccionVersion['rs'][0]['ven_ord_prod_v_orden'];

			if($rsVentaOrdenProduccionVersion['rs'][0]['ven_ord_prod_v__edo_id'] != ESTADO_REGISTRADO){

				$version++;

			}

            $pdf->Cell(190, 10, 'ORDEN DE PRODUCCIÓN N°. '.$rsVentaOrdenProduccion['ven_arc_numero'].'-'.$rsVentaOrdenProduccion['ven_arc_contenedor'].' (Rev '.($version). ')', 0, 1, 'C');

		}

        $pdf->ln();

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $tblVentaOrdenProduccionResponsable = new Ventas_Ds_VentaOrdenProduccionResponsable();

        $rsVentaOrdenProduccionResponsable = $tblVentaOrdenProduccionResponsable->Listado([
            'joins' => ['responsable' => true],
            'params' => $this->crearParamsKendo([
                [ 'field' => 'ven_ord_prod_resp__edo_id', 'operator' => 'neq', 'value' => '7'],
                [ 'field' => 'ven_ord_prod_resp__ven_ord_prod_id', 'operator' => 'eq', 'value' => $rsVentaOrdenProduccion['ven_ord_prod_id']]
            ])
        ]);

        if($rsVentaOrdenProduccionResponsable['total'] > 0){

            $arrayResponsable = [];

            foreach($rsVentaOrdenProduccionResponsable['rs'] as $key => $responsable){

                $arrayResponsable[] = strtoupper(( (empty($responsable['ven_ord_prod_resp_descripcion'])) ? ( (empty($responsable['ven_resp_descripcion'])) ? str_repeat('-', 10) : $responsable['ven_resp_descripcion']) : $responsable['ven_ord_prod_resp_descripcion'] ));

            }

            $pdf->Cell(190, 0, 'attn: '. implode(' / ', $arrayResponsable) , 0, 1, 'C');

        }else{

            $pdf->Cell(190, 0, 'attn: '. str_repeat('-', 10) , 0, 1, 'C');

        }

        $pdf->Cell(0, 10, '', 0, 1, 'C', false);

        $pdf->MultiCell(50, 6, 'FECHA:', 0, 'L', false, 0);
        
        $fechaOP = new DateTime($rsVentaOrdenProduccion['ven_ord_prod_fecha'] ?? $rsVentaOrdenProduccion['ven_arc_fecha_archivo']);
        
        $pdf->MultiCell(140, 6, $fechaOP->format('d') . ' DE ' . strtoupper($meses[$fechaOP->format('F')]) . ' DEL ' . $fechaOP->format('Y') , 0, 'L', false, 1);

        $pdf->MultiCell(50, 6, 'CLIENTE:', 0, 'L', false, 0);

        $pdf->MultiCell(140, 6, $rsVentaOrdenProduccion['ven_ord_prod_cliente'] ?? $rsVentaOrdenProduccion['ven_arc_comprador_nombre'] ?? $rsVentaOrdenProduccion['ven_emp_nombre_c'] ?? str_repeat('-', 10) , 0, 'L', false, 1);


        $pdf->MultiCell(50, 6, 'PRODUCTOR:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(140, 6, $rsVentaOrdenProduccion['ven_ord_prod_productor'] ?? $rsVentaOrdenProduccion['ven_arc_vendedor_nombre'] ?? $rsVentaOrdenProduccion['ven_emp_nombre_v'] ?? str_repeat('-', 10) , 0, 'L', false, 1);

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(50, 6, 'EMBARCADOR:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(140, 6, $rsVentaOrdenProduccion['ven_ord_prod_embarcador'] ?? $rsVentaOrdenProduccion['ven_arc_vendedor_nombre'] ?? $rsVentaOrdenProduccion['ven_emp_nombre_v'] ?? str_repeat('-', 10) , 0, 'L', false, 1);

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(50, 6, 'DESTINO:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(140, 6, ( (empty($rsVentaOrdenProduccion['ven_ord_prod_destino__ven_prt_id'])) ? $rsVentaOrdenProduccion['ven_prt_nombre_d'].', '.$rsVentaOrdenProduccion['ven_prt_pais_d'] : $rsVentaOrdenProduccion['ven_prt_nombre_od'].', '.$rsVentaOrdenProduccion['ven_prt_pais_od']), 0, 'L', false, 1);

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(50, 6, 'PUERTO DE EMBARQUE:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(140, 6, ( (empty($rsVentaOrdenProduccion['ven_ord_prod_embarque_ven_prt_id'])) ? $rsVentaOrdenProduccion['ven_prt_nombre_o'].', '.$rsVentaOrdenProduccion['ven_prt_pais_o'] : $rsVentaOrdenProduccion['ven_prt_nombre_oe'].', '.$rsVentaOrdenProduccion['ven_prt_pais_oe']), 0, 'L', false, 1);

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(50, 6, 'FECHA DE EMBARQUE:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $fechaEmbarque = new DateTime($rsVentaOrdenProduccion['ven_ord_prod_fecha_embarque'] ?? $rsVentaOrdenProduccion['ven_arc_fecha_envio']);

        $pdf->MultiCell(140, 6, 'ANTES DEL ' . $fechaEmbarque->format('d') . ' DE ' . strtoupper($meses[$fechaEmbarque->format('F')]) . ' DEL ' . $fechaEmbarque->format('Y'), 0, 'L', false, 1);

        $pdf->ln();

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->SetFillColor(214, 214, 214);

        $pdf->Cell(11, 6, 'ITEM', 1, 0, 'C', true);
        $pdf->Cell(40, 6, 'PRODUCTO', 1, 0, 'C', true);
        $pdf->Cell(114, 6, 'DESCRIPCIÓN', 1, 0, 'C', true);
        $pdf->Cell(25, 6, 'CANTIDAD', 1, 1, 'C', true);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $tblVentaOrdenProduccionProducto = new Ventas_Ds_VentaOrdenProduccionProducto();

        $rsVentaOrdenProduccionProducto = $tblVentaOrdenProduccionProducto->Listado([
            'joins' => [ 
                'archivo_producto' => true, 
                'producto' => true, 
                'articulo' => true
            ],
            'params' => $this->crearParamsKendo([
                [ 'field' => 'ven_ord_prod_prodc__edo_id', 'operator' => 'neq', 'value' => '7'],
                [ 'field' => 'ven_ord_prod_prodc__ven_ord_prod_id', 'operator' => 'eq', 'value' => $rsVentaOrdenProduccion['ven_ord_prod_id']]
            ])
        ]);

        if($rsVentaOrdenProduccionProducto['total'] <= 0){

            $pdf->Cell(11, 10, '1.-', 1, 0, 'C', false);
            $pdf->Cell(40, 10, '-------', 1, 0, 'C', false);
            $pdf->Cell(114, 10, '--------', 1, 0, 'C', false);
            $pdf->Cell(25, 10, '---------', 1, 1, 'C', false);

        }else{

            $AlturafilaAnterior = 0;
            $CantidadFilaAnterior = 0;

            $DisableColumnas = false;

            foreach($rsVentaOrdenProduccionProducto['rs'] as $key => $producto){

                $htmltitulo = '';

                $htmltitulo .= '<br>'.((empty($producto['ven_ord_prod_prodc_titulo'])) ? $producto['ven_prod_titulo_op'] : $producto['ven_ord_prod_prodc_titulo']);
                $htmltitulo .= '<br><b> ('.htmlspecialchars(((empty($producto['ven_ord_prod_prodc_codigo'])) ? $producto['ven_prod_codigo_op'] : $producto['ven_ord_prod_prodc_codigo']), ENT_QUOTES, 'UTF-8').')</b>';
                $htmltitulo .= ((empty($producto['art_codigo'])) ? '' : '<br><b>'.$producto['art_codigo'].'</b>');

                $yInicial = $pdf->GetY();

                $pdf->startTransaction();
                $pdf->writeHTMLCell(40, 0, '', '', '<br>'.$htmltitulo, 0, 1, false, true, 'C');
                $yFinal = $pdf->GetY();
                $pdf->rollbackTransaction(true); 

                $alturaEstimadaTitulo = ceil($yFinal - $yInicial); // altura del titulo

                $producto['ven_ord_prod_prodc_descripcion'] = ( (empty($producto['ven_ord_prod_prodc_descripcion'])) ? $producto['ven_prod_descripcion_op'] : $producto['ven_ord_prod_prodc_descripcion']);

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

                $alturaEstimadaDescripcion = ceil($yFinal - $yInicial); //altura descripcion

                $htmlCantidad = ( (empty($producto['ven_ord_prod_prodc_cantidad'])) ? $producto['ven_arc_prod_cantidad'] : $producto['ven_ord_prod_prodc_cantidad']);
                $htmlUnidadCantidad = '<br>'.( (empty($producto['ven_ord_prod_prodc_unidad_cantidad'])) ? $producto['ven_arc_prod_unidad_cantidad'] : $producto['ven_ord_prod_prodc_unidad_cantidad']);
                $htmlDetalleCantidad = ( (empty($producto['ven_ord_prod_prodc_detalle_cantidad'])) ? ( (empty( $producto['ven_arc_prod_detalle_cantidad'])) ? '' : '<br>'.$producto['ven_arc_prod_detalle_cantidad']) : '<br>'.$producto['ven_ord_prod_prodc_detalle_cantidad']);

                $yInicial = $pdf->GetY();

                $pdf->startTransaction();
                $pdf->writeHTMLCell(25, 0, '', '', $htmlCantidad . $htmlUnidadCantidad . $htmlDetalleCantidad, 0, 1, false, true, 'C');
                $yFinal = $pdf->GetY();
                $pdf->rollbackTransaction(true); 

                $alturaEstimadaCantidad = ceil($yFinal - $yInicial); // altura cantidad

                $max_abs = null;
                
                foreach ([$alturaEstimadaTitulo, $alturaEstimadaDescripcion, $alturaEstimadaCantidad] as $num) {
                    if ($max_abs === null || abs($num) > abs($max_abs)) {
                        $max_abs = $num;
                    }
                }

                $promedioAltura = $max_abs + 5; // altura total

                // altura estimada conseguido

                $encajePdf = $pdf->getPageHeight() - $pdf->GetY() - $pdf->getBreakMargin();

                if($max_abs > $encajePdf || $max_abs < 0){

                    if($rsVentaOrdenProduccionProducto['rs'][$key - 1]['ven_ord_prod_prodc_unir'] == 2 || $producto['ven_ord_prod_prodc_unir'] == 1){

                        $x = $key;

						while ($x <= $rsVentaOrdenProduccionProducto['total'] && $rsVentaOrdenProduccionProducto['rs'][$x]['ven_ord_prod_prodc_unir'] == 1) {

							$CantidadFilaAnterior += ( (empty($rsVentaOrdenProduccionProducto['rs'][$x]['ven_ord_prod_prodc_cantidad'])) ? $rsVentaOrdenProduccionProducto['rs'][$x]['ven_arc_prod_cantidad'] : $rsVentaOrdenProduccionProducto['rs'][$x]['ven_ord_prod_prodc_cantidad']);
							$x++;
							
						}

						$x--;

                        $pdf->SetXY(175, $pdf->GetY() - ($AlturafilaAnterior)); // Ajustar para unificar filas

                        $_cantidad = ( (empty($rsVentaOrdenProduccionProducto['rs'][$x]['ven_ord_prod_prodc_cantidad'])) ? $rsVentaOrdenProduccionProducto['rs'][$x]['ven_arc_prod_cantidad'] : $rsVentaOrdenProduccionProducto['rs'][$x]['ven_ord_prod_prodc_cantidad']);

                        $decimalCantidadProducto = fmod(($_cantidad + $CantidadFilaAnterior), 1) == 0 ?  0 : 2;

                        $pdf->MultiCell(25,$AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], number_format(($_cantidad + $CantidadFilaAnterior), $decimalCantidadProducto, '.', ',') . ' ' . $htmlUnidadCantidad. $htmlDetalleCantidad ) , 1, 'C', 0, 1, '', '', true, 0, false, false,$AlturafilaAnterior, 'M');
                        
                        $DisableColumnas = true;

                    }

                    $pdf->Cell(0,$encajePdf,'', 0, 1);
					$pdf->Cell(0,0,'', 0, 1);

                    $yInicial = $pdf->GetY();

                    $pdf->startTransaction();
                    $pdf->writeHTMLCell(40, 0, '', '', '<br>'.$htmltitulo, 0, 1, false, true, 'C');
                    $yFinal = $pdf->GetY();
                    $pdf->rollbackTransaction(true); 

                    $alturaEstimadaTitulo = ceil($yFinal - $yInicial); // altura del titulo

                    $yInicial = $pdf->GetY();

                    $pdf->startTransaction();
                    $pdf->writeHTMLCell(114, 0, '', '', $producto['ven_ord_prod_prodc_descripcion'], 0, 1, false, true, 'C');
                    $yFinal = $pdf->GetY();
                    $pdf->rollbackTransaction(true); 

                    $alturaEstimadaDescripcion = ceil($yFinal - $yInicial); //altura descripcion

                    $yInicial = $pdf->GetY();

                    $pdf->startTransaction();
                    $pdf->writeHTMLCell(25, 0, '', '', $htmlCantidad . $htmlUnidadCantidad . $htmlDetalleCantidad, 0, 1, false, true, 'C');
                    $yFinal = $pdf->GetY();
                    $pdf->rollbackTransaction(true); 

                    $alturaEstimadaCantidad = ceil($yFinal - $yInicial); // altura cantidad

                    $promedioAltura = max(round($alturaEstimadaTitulo), round($alturaEstimadaDescripcion), round($alturaEstimadaCantidad)) + 5; // altura total

                    $AlturafilaAnterior = 0;

                }


                $pdf->MultiCell(11, $promedioAltura, ($key + 1).'.' , 1, 'C', 0, 0, '', '', true, 0, false, false, $promedioAltura, 'M');

                $saltosAdicionales = intdiv($promedioAltura - $alturaEstimadaTitulo, 4.5);

                $pdf->writeHTMLCell(40, $promedioAltura, '', '', str_repeat("<br>", ($saltosAdicionales >= 2) ? $saltosAdicionales / 2 : $saltosAdicionales) . $htmltitulo, 1, 0, false, true, 'C');

                $pdf->MultiCell(114, $promedioAltura, $producto['ven_ord_prod_prodc_descripcion'] , 1, 'L', 0, 1, '', '', true, 0, true, true, $promedioAltura, 'M');


                if($producto['ven_ord_prod_prodc_unir'] == 2 || $rsVentaOrdenProduccionProducto['rs'][$key + 1]['ven_ord_prod_prodc_unir'] == 1){

                    // $pdf->SetXY(175, $pdf->GetY() - ($promedioAltura)); // Ajustar para unificar filas
                
                    // $pdf->MultiCell(25,$promedioAltura,'' , 1, 'C', 0, 1, '', '', true, 0, false, false, $promedioAltura, 'M');

                    $AlturafilaAnterior += $promedioAltura;
                    $CantidadFilaAnterior += ( (empty($producto['ven_ord_prod_prodc_cantidad'])) ? $producto['ven_arc_prod_cantidad'] : $producto['ven_ord_prod_prodc_cantidad']);

                }else{

                    $pdf->SetXY(175, $pdf->GetY() - ($promedioAltura + $AlturafilaAnterior)); // Ajustar para unificar filas

                    if($DisableColumnas){

                        $pdf->MultiCell(25,$promedioAltura + $AlturafilaAnterior, '' , 1, 'C', 0, 1, '', '', true, 0, false, false, $promedioAltura + $AlturafilaAnterior, 'M');

                        $DisableColumnas = false;

                    }else{

                        $_cantidad = ( (empty($producto['ven_ord_prod_prodc_cantidad'])) ? $producto['ven_arc_prod_cantidad'] : $producto['ven_ord_prod_prodc_cantidad']);

                        $decimalCantidadProducto = fmod(($_cantidad + $CantidadFilaAnterior), 1) == 0 ?  0 : 2;

                        $pdf->MultiCell(25,$promedioAltura + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], number_format(($_cantidad + $CantidadFilaAnterior), $decimalCantidadProducto, '.', ',') . ' ' . $htmlUnidadCantidad. $htmlDetalleCantidad ) , 1, 'C', 0, 1, '', '', true, 0, false, false, $promedioAltura + $AlturafilaAnterior, 'M');

                    }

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

        $rsVentaOrdenProduccionIndicacion = $tblVentaOrdenProduccionIndicacion->Listado([ 
            'joins' => [ 'indicacion' => true ],
            'params' => $this->crearParamsKendo([
                [ 'field' => 'ven_ord_prod_ind__edo_id', 'operator' => 'neq', 'value' => '7'],
                [ 'field' => 'ven_ord_prod_ind__ven_ord_prod_id', 'operator' => 'eq', 'value' => $rsVentaOrdenProduccion['ven_ord_prod_id']]
            ])
        ]);

        if($rsVentaOrdenProduccionIndicacion['total'] > 0){

            foreach($rsVentaOrdenProduccionIndicacion['rs'] as $key => $indicacion){

                $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=12); // fuente agregada manualmente
                $pdf->MultiCell(10, 0, '-  ', 0, 'R', false, 0);
                $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
                $pdf->MultiCell(180, 0, $indicacion['ven_ind_descripcion'], 0, 'L', false, 1,'','',true, 0, true);

            }

        }else{

            $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=12);
            $pdf->MultiCell(10, 0, '-  ', 0, 'R', false, 0);
            $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
            $pdf->MultiCell(180, 0, str_repeat('-', 50) , 0, 'L', false, 1);

        }

        $pdf->Cell(0, 0, '', 0, 1, 'C', false);
        
        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->Cell(0, 0, 'COMENTARIOS/INDICACIONES ADICIONALES:', 0, 1, 'L', false);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->ln();

        $tblVentaOrdenProduccionComentario = new Ventas_Ds_VentaOrdenProduccionComentario();

        $rsVentaOrdenProduccionComentario = $tblVentaOrdenProduccionComentario->Listado([
            'joins' => [ 'comentario' => true],
            'params' => $this->crearParamsKendo([
                [ 'field' => 'ven_ord_prod_com__edo_id', 'operator' => 'neq', 'value' => '7'],
                [ 'field' => 'ven_ord_prod_com__ven_ord_prod_id', 'operator' => 'eq', 'value' => $rsVentaOrdenProduccion['ven_ord_prod_id']]
            ])
        ]);

        if($rsVentaOrdenProduccionComentario['total'] > 0){

            foreach($rsVentaOrdenProduccionComentario['rs'] as $comentario){

                $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=12); // fuente agregada manualmente
                $pdf->MultiCell(10, 0, '-  ', 0, 'R', false, 0, '', '');
                $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
                $pdf->MultiCell(180, 0, $comentario['ven_com_descripcion'], 0, 'L', false, 1,'','',true, 0, true);

            }

        }else{

            $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=12);
            $pdf->MultiCell(10, 0, '-  ', 0, 'R', false, 0);
            $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
            $pdf->MultiCell(180, 0, str_repeat('-', 50) , 0, 'L', false, 1);

        }
        

        $pdf->Cell(0, 25,'', 0, 1);

        $identificacionVendedor = ( (empty($rsVentaOrdenProduccion['ven_arc_vendedor_numero_identificacion'])) ? ( (empty($rsVentaOrdenProduccion['ven_emp_numero_identificacion_v'])) ? '----------------' : $rsVentaOrdenProduccion['ven_emp_numero_identificacion_v']) : $rsVentaOrdenProduccion['ven_arc_vendedor_numero_identificacion']);

        $tblVentaEmpresa = new Ventas_Ds_VentaEmpresa();

        $rsVentaEmpresa = $tblVentaEmpresa->getRow(['ven_emp_numero_identificacion' => $identificacionVendedor]);

        if($rsVentaEmpresa){

            $tblVentaEmpresaFirmaImagen = new Ventas_Ds_VentaEmpresaFirmaImagen();

            $rsVentaEmpresaFirmaImagen = $tblVentaEmpresaFirmaImagen->getRowNuevo(['ven_emp_firm_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_firm_img_principal =' => 1]);

            if($rsVentaEmpresaFirmaImagen){

                $pdf->SetAlpha(0.7);

                $pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaFirmaImagen['ven_emp_firm_img_temp']), 15, $pdf->GetY() - 25, 60, 30, '', '', 'L', false, 300, '', false, false, 0, false, false, false);

                $pdf->SetAlpha(1);

            }

        }

        $pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'L', false, 1, '', $pdf->GetY() - 10 , true, 0, false, true, 0, 'B');

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
        $pdf->MultiCell(0, 0, 'OP CONFIRMADA POR EL ÁREA DE VENTAS', 0, 'L', false,1);
        

        $tblVentaOrdenProduccionVersion = new Ventas_Ds_VentaOrdenProduccionVersion();

        if($rsVentaOrdenProduccionVersion['total'] > 0 && $rsVentaOrdenProduccionVersion['rs'][0]['ven_ord_prod_v__edo_id'] == ESTADO_REGISTRADO){

            $pdf->Output(DATA_DIR . DS . $rsVentaOrdenProduccionVersion['rs'][0]['ven_ord_prod_v_directorio'] , 'F');

		    return $rsVentaOrdenProduccion['ven_ord_prod_id'];

        }

        $directorio =  'ventas'. DS . 'orden_produccion' . DS . strtolower($rsVentaOrdenProduccion['ven_arc_tipo']) . DS . strtolower($rsVentaOrdenProduccion['ven_arc_tipo']) .'__orden_produccion_'.$rsVentaOrdenProduccion['ven_ord_prod_id'].'_'.(new DateTime('now'))->format('Ymd_His').'.pdf';

        $pdf->Output(DATA_DIR . DS . $directorio , 'F');

        if(file_exists(DATA_DIR . DS . $directorio)){

            $tblVentaOrdenProduccionVersion->insert([
                'ven_ord_prod_v__ven_ord_prod_id'   => $rsVentaOrdenProduccion['ven_ord_prod_id'],
                'ven_ord_prod_v_orden'              => $version ?? 0,
                'ven_ord_prod_v_nombre'             => 'OrdenProduccion-'.$rsVentaOrdenProduccion['ven_arc_numero'],
                'ven_ord_prod_v_extension'          => 'pdf',
                'ven_ord_prod_v_directorio'         => $directorio,
                
            ]);

            return $rsVentaOrdenProduccion['ven_ord_prod_id'];

        }

        return 'Error de directorio';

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
}
