<?php

use phpDocumentor\Reflection\DocBlock\Tags\Var_;

class Ventas_Fe_Wgt_PdfGeneracionArchivo
{
	 
    public function render($id = '')
    {

		if($id == ''){
			exit();
		}

		$tblVentaArchivo = new Ventas_Ds_VentaArchivo();
		
		$rsVentaArchivo = $tblVentaArchivo->Listado(['id' => $id], '')['rs'][0];

		if(!$rsVentaArchivo){
			exit();
		}

		if($rsVentaArchivo['ven_arc_tipo'] == 'Contrato'){

			if($rsVentaArchivo['ven_arc_idioma'] == 'Español'){

				$meses = ['January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo', 'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
						'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre', 'October' => 'Octubre', 'November' => 'Noviembre','December' => 'Diciembre'];
					
				$mesesSigla = ['Jan' => 'Ene', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Abr', 'May' => 'May', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Ago', 'Sep' => 'Sep', 'Oct' => 'Oct', 'Nov' => 'Nov', 'Dec' => 'Dic'];
	
				$pdf = new TCPDFContratoEspañol(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false); // Nueva Class creado exclusivo para esta plantilla

				$pdf->empresa = $rsVentaArchivo['ven_arc__emp_id'];
	
				$pdf->setPrintHeader(true);
				$pdf->setPrintFooter(true);
	
				$pdf->SetMargins(18, 35, 18);
				
				$pdf->AddPage('P', 'A4');
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
	
				$fechaArchivo = new DateTime($rsVentaArchivo['ven_arc_fecha_archivo']);
	
				$pdf->Cell(0, 0,$meses[$fechaArchivo->format('F')].' '.$fechaArchivo->format('d, Y'), 0, 1);
				
				$pdf->ln();

				$tbl = "<table><tbody><tr>";

				$tbl .='<td style="width: 220px;"><table><tbody><tr><td><b>VENDEDOR:</b></td></tr>
						<tr><td><b>'.$rsVentaArchivo['ven_arc_vendedor_nombre'].'</b></td></tr>
						<tr><td>'.$rsVentaArchivo['ven_arc_vendedor_direccion'].'</td></tr>';

				if (!empty($rsVentaArchivo['ven_arc_vendedor_telefono'])) {
					
					$tbl .= "<tr><td>Tel: ".$rsVentaArchivo['ven_arc_vendedor_telefono']."</td></tr>";
				}
				
				$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_vendedor_tipo_identificacion'].": ".$rsVentaArchivo['ven_arc_vendedor_numero_identificacion']."</td></tr>
						<tr><td>e-mail: <a>".$rsVentaArchivo['ven_arc_vendedor_correo']."</a></td></tr>";

				if (!empty($rsVentaArchivo['ven_arc_vendedor_segundo_contacto']) || !empty($rsVentaArchivo['ven_arc_vendedor_segundo_correo'])) {
					
					$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_vendedor_segundo_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_vendedor_segundo_correo']."</a></td></tr>";
				}

				$tbl .='</tbody></table></td><td style="width: 30px;"></td><td style="width: 242px;"><table><tbody><tr><td><b>COMPRADOR:</b></td></tr>
						<tr><td><b>'.$rsVentaArchivo['ven_arc_comprador_nombre'].'</b></td></tr>
						<tr><td>'.$rsVentaArchivo['ven_arc_comprador_direccion'].'</td></tr>';

				if (!empty($rsVentaArchivo['ven_arc_comprador_telefono'])) {
					
					$tbl .= "<tr><td>Tel: ".$rsVentaArchivo['ven_arc_comprador_telefono']."</td></tr>";
				}
				
				$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_comprador_tipo_identificacion'].": ".$rsVentaArchivo['ven_arc_comprador_numero_identificacion']."</td></tr>
						<tr><td>".$rsVentaArchivo['ven_arc_comprador_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_comprador_correo']."</a></td></tr>";

				if (!empty($rsVentaArchivo['ven_arc_comprador_segundo_contacto']) || !empty($rsVentaArchivo['ven_arc_comprador_segundo_correo'])) {
					
					$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_comprador_segundo_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_comprador_segundo_correo']."</a></td></tr>";
				}

				$tbl .= "</tbody></table></td></tr></tbody></table>";

				//$pdf->writeHTML($tbl, true, false, false, false, '');
				$pdf->writeHTMLCell(174, 0, $pdf->GetX(), $pdf->GetY(), $tbl, 0 , 1);
	
				$pdf->Cell(0,8,'',0, 1);
	
				$pdf->SetFillColor(214, 214, 214);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
				
				$pdf->Cell(34.8, 10,'N° Contrato', 1, 0, 'C', true);
				$pdf->Cell(34.8, 10,'Puerto de Origen', 1, 0, 'C', true);
				$pdf->Cell(34.8, 10,'Puerto de Destino', 1, 0, 'C', true);
				$pdf->MultiCell(34.8, 10,'Ultima Fecha de Embarque', 1, 'C', true, 0);
				$pdf->MultiCell(34.8, 10,'Condiciones de Embarque', 1, 'C', true, 1);

				$version = $rsVentaArchivo['ven_arc_v_id'] ? array_key_last(explode(',', $rsVentaArchivo['ven_arc_v_id'])) : false; // explode para separar por comas y array_key_last para obtener la última key + 1 = total de versiones

				if($version === false){
					
					$pdf->Cell(34.8, 10, $rsVentaArchivo['ven_arc_numero'], 1, 0, 'C', false);

				}else{

					$versionEstado = end(explode(',', $rsVentaArchivo['ven_arc_v_estado'])); // explode para separar por comas y end para obtener el último valor

					if($versionEstado == 'Registrado'){

						($version <= 0) ? $pdf->Cell(34.8, 10, $rsVentaArchivo['ven_arc_numero'], 1, 0, 'C', false) : $pdf->MultiCell(34.8, 10, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivo['ven_arc_numero'].'<br> (Rev '.$version.')'), 1, 'C', false, 0);

					}else{

						$pdf->MultiCell(34.8, 10, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivo['ven_arc_numero']. '<br> (Rev '.($version + 1).')' ), 1, 'C', false, 0);

					}

				}
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
				
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_origen'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_descarga'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');

				$fechaEnvio = new DateTime($rsVentaArchivo['ven_arc_fecha_envio']);

				$pdf->MultiCell(34.8,10, $fechaEnvio->format('d') . '-' .   strtoupper($mesesSigla[$fechaEnvio->format('M')]) . '-' . $fechaEnvio->format('Y'), 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
	
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_terminos'].' '. explode(',', $rsVentaArchivo['ven_arc_descarga'])[0], 1, 'C', 0, 1, '', '', true, 0, false, false, 10, 'M');
				
				$pdf->Cell(0,0,'',0, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
				
				$pdf->Cell(11, 10, 'No.', 1, 0, 'C', true);
				$pdf->Cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 10, 'Descripción del Producto', 1, 0, 'C', true);
				//$pdf->Cell(22, 10, 'Precio Unitario', 1, 0, 'C', true);
				$pdf->MultiCell(22, 10, 'Precio Unitario', 1, 'C', true, 0);
				$pdf->MultiCell(25, 10, 'Cantidad Aprox.', 1, 'C', true, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0);

				if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

					$pdf->MultiCell(25, 10, 'Monto   Aprox.', 1, 'C', true, 1);

				}
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
	
	
				$tblVentaArchivoProducto = new Ventas_Ds_VentaArchivoProducto();
	
				//$rsVentaArchivoProducto = $tblVentaArchivoProducto->getAllNuevo(['ven_arc_prod__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_prod_estado !=' => 'Eliminado']);
				$rsVentaArchivoProducto = ($tblVentaArchivoProducto->Listado(['archivo' => $rsVentaArchivo['ven_arc_id']],[]))['rs'];
	
				if(count($rsVentaArchivoProducto) <= 0){
	
					$texto = '<br><br><b>-------------------------------------,</b><br><em>------------------------,</em><br>------------- ------ --------------- -------------------- --------------- <br>';
					
					$titulo = $pdf->getStringHeight(91, '-------------------------------------');
					$meta = $pdf->getStringHeight(91, '------------------------');
					$description = $pdf->getStringHeight(91, '------------- ------ --------------- -------------------- ---------------');
				
					$pdf->cell(11, round(($titulo + $meta + $description) + 11), '1.', 1, 0, 'C', false);
					
					$pdf->writeHTMLCell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), round(($titulo + $meta + $description) + 11), '', '', $texto,1, 0, false, true, 'L', true);
					
					$pdf->MultiCell(22,round(($titulo + $meta + $description) + 11), '------ -----------', 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
					$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  1 : 0 ), '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, 1, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

					}

					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->cell(11, 0, '', 0, 0, 'C', false);
					$pdf->cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 0, '', 0, 0, 'C', false);

					if($rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
						$pdf->MultiCell(25,10, '------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

					}else{

						$pdf->cell(22, 0, '', 0, 0, 'C', false);
						$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

					}

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25, 10, '-------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');

					}
					
	
				}else{
	
					$totalMonto = 0;
					$totalCantidad = 0;

					$AlturafilaAnterior = 0;
					$CantidadFilaAnterior = 0;
					$MontoFilaAnterior = 0;

					$DisableColumnas = false;
	
					foreach($rsVentaArchivoProducto as $key => $producto){

						if (!is_null($producto['ven_arc_prod_descripcion']) && !str_ends_with($producto['ven_arc_prod_descripcion'], '</p>')) {
                        
							$producto['ven_arc_prod_descripcion'] .= "</p>";

						}

						if (!is_null($producto['ven_arc_prod_descripcion']) && !str_starts_with($producto['ven_arc_prod_descripcion'], '<p>')) {
                        
							$producto['ven_arc_prod_descripcion'] = "<p>".$producto['ven_arc_prod_descripcion'];

						}

						$yInicial = $pdf->GetY();

						// Escribir HTML en un buffer (sin imprimir realmente)
						$pdf->startTransaction();
						$pdf->writeHTMLCell(91, 0, '', '', $producto['ven_arc_prod_descripcion'], 0, 1, false, true, '');
						$yFinal = $pdf->GetY();
						$pdf->rollbackTransaction(true); 
						
						$alturaEstimada = ceil($yFinal - $yInicial) + 5;

						$encajePdf = $pdf->getPageHeight() - $pdf->GetY() - $pdf->getBreakMargin();

						if($alturaEstimada > $encajePdf){

							if($producto['ven_arc_prod_unir'] == 1 && $rsVentaArchivoProducto[$key - 1]['ven_arc_prod_unir'] == 1){

								$x = $key;

								while ($x <= count($rsVentaArchivoProducto) && $rsVentaArchivoProducto[$x]['ven_arc_prod_unir'] == 1) {

									$CantidadFilaAnterior += $rsVentaArchivoProducto[$x]['ven_arc_prod_cantidad'];
									$MontoFilaAnterior += $rsVentaArchivoProducto[$x]['ven_arc_prod_monto'];
									$x++;
									
								}

								$x--;

								$pdf->SetXY(($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 167 : 142, $pdf->GetY() - ($AlturafilaAnterior)); // Ajustar para unificar filas
								
								$pdf->MultiCell(25,$AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], number_format(($CantidadFilaAnterior), 0, '.', ',') . ' ' . $rsVentaArchivoProducto[$x]['ven_arc_prod_unidad_cantidad'] . (($rsVentaArchivoProducto[$x]['ven_arc_prod_detalle_cantidad']) ? '<br>'.$rsVentaArchivoProducto[$x]['ven_arc_prod_detalle_cantidad'] : '') ) , 1, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false,$AlturafilaAnterior, 'M');


								if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

									$pdf->MultiCell(25,$AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivoProducto[$x]['ven_arc_prod_unidad_monto']. '<br>' .  number_format(($MontoFilaAnterior), 2, '.', ',') . (($rsVentaArchivoProducto[$x]['ven_arc_prod_detalle_monto']) ? '<br>'.$rsVentaArchivoProducto[$x]['ven_arc_prod_detalle_monto'] : '') ) , 1, 'C', 0, 1, '', '', true, 0, false, false,$AlturafilaAnterior, 'M');

								}

								$DisableColumnas = true;

							}

							$pdf->Cell(0,$encajePdf,'', 0, 1);
							$pdf->Cell(0,0,'', 0, 1);

							$yInicial = $pdf->GetY();

							// Escribir HTML en un buffer (sin imprimir realmente)
							$pdf->startTransaction();
							$pdf->writeHTMLCell(91, 0, '', '', $producto['ven_arc_prod_descripcion'], 0, 1, false, true, '');
							$yFinal = $pdf->GetY();
							$pdf->rollbackTransaction(true); 
							
							//$alturaEstimada = ceil($yFinal - $yInicial) + 5;
							$AlturafilaAnterior = 0;

						}
					
						$pdf->cell(11, $alturaEstimada, ($key + 1).'.', 1, 0, 'C', false);

						$pdf->MultiCell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), $alturaEstimada, $producto['ven_arc_prod_descripcion'] , 1, 'L', 0, 0, '', '', true, 0, true, true, $alturaEstimada, 'T');
						
						$pdf->MultiCell(22,$alturaEstimada, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_arc_prod_unidad_precio']. '<br>' . number_format($producto['ven_arc_prod_precio'], 2, '.', ',') . (($producto['ven_arc_prod_detalle_precio']) ? '<br>'.$producto['ven_arc_prod_detalle_precio'] : '') ) , 1, 'C', 0, 0, '', '', true, 0, false, false, $alturaEstimada, 'M');

						if($producto['ven_arc_prod_unir'] == 1 && $rsVentaArchivoProducto[$key + 1]['ven_arc_prod_unir'] == 1){

							$pdf->MultiCell(25,$alturaEstimada, '' , 0, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada, 'M');

							if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){
								
								$pdf->MultiCell(25,$alturaEstimada, '' , 0, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada, 'M');

							}

							$AlturafilaAnterior += $alturaEstimada;
							$CantidadFilaAnterior += $producto['ven_arc_prod_cantidad'];
							$MontoFilaAnterior += $producto['ven_arc_prod_monto'];
							
						}else{

							$pdf->SetXY(($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 167 : 142, $pdf->GetY() - ($AlturafilaAnterior)); // Ajustar para unificar filas

							if($DisableColumnas){

								$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, '' , 1, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');

								if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

									$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, '' , 1, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');
	
								}

								$DisableColumnas = false;

							}else{

								$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], number_format(($producto['ven_arc_prod_cantidad'] + $CantidadFilaAnterior), 0, '.', ',') . ' ' . $producto['ven_arc_prod_unidad_cantidad'] . (($producto['ven_arc_prod_detalle_cantidad']) ? '<br>'.$producto['ven_arc_prod_detalle_cantidad'] : '') ) , 1, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');


								if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

									$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_arc_prod_unidad_monto']. '<br>' .  number_format(($producto['ven_arc_prod_monto'] + $MontoFilaAnterior), 2, '.', ',') . (($producto['ven_arc_prod_detalle_monto']) ? '<br>'.$producto['ven_arc_prod_detalle_monto'] : '') ) , 1, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');

								}

							}
							

							//$pdf->SetXY($pdf->GetX(), $pdf->GetY() + ($AlturafilaAnterior) );

							$AlturafilaAnterior = 0;
							$CantidadFilaAnterior = 0;
							$MontoFilaAnterior = 0;

						}

						$totalMonto += $producto['ven_arc_prod_monto'];
						$totalCantidad += $producto['ven_arc_prod_cantidad'];
						$medidaUnidad = $producto['ven_arc_prod_unidad_cantidad'];
						
					}








					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->cell(11, 0, '', 0, 0, 'C', false);
					$pdf->cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 0, '', 0, 0, 'C', false);
		
					if(count($rsVentaArchivoProducto) > 1){
		
						$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
						$pdf->MultiCell(25,10, ($totalCantidad) ? number_format($totalCantidad, 0, '.', ',') . ' ' . $medidaUnidad : '----------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
		
					}else{

						if($rsVentaArchivo['ven_arc_monto_aprox_ignore']){

							$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
							$pdf->MultiCell(25,10, ($totalCantidad) ? number_format($totalCantidad, 0, '.', ',') . ' ' . $medidaUnidad : '----------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

						}else{

							$pdf->cell(22, 0, '', 0, 0, 'C', false);
							$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

						}
		
					}

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25,10, ($totalMonto) ? number_format($totalMonto, 2, '.', ',') : '-----------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');

					}
	
				}
				
				$pdf->ln();
				
				$pdf->MultiCell(41, 0, 'FORMA DE PAGO:', 0, 'L', false, 0);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
				
				$pdf->MultiCell(133, 0, ($rsVentaArchivo['ven_arc_detalle']) ? $rsVentaArchivo['ven_arc_detalle'] : '---------------------------------------------------', 0, 'L', false, 1);

				$pdf->cell(0,0,'', 0, 1);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Banco:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_nombre_banco']) ? $rsVentaArchivo['ven_arc_nombre_banco'] : '------------------------------------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Dirección:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_direccion_banco']) ? $rsVentaArchivo['ven_arc_direccion_banco'] : '---------------------------------------------, ---------, ------ -------. Tel: ----------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'SWIFT:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_codigo_swift']) ? $rsVentaArchivo['ven_arc_codigo_swift'] : '-------------', 0, 'L', false, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Beneficiario:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_nombre_cuenta']) ? $rsVentaArchivo['ven_arc_nombre_cuenta'] :  '------------------------------------------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'N° de Cuenta:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_numero_cuenta']) ? $rsVentaArchivo['ven_arc_numero_cuenta'] :  '---------------------------', 0, 'L', false, 1);
				
				$pdf->ln();
				$pdf->ln();
				
				$pdf->MultiCell(41, 0, 'DOCUMENTOS:', 0, 'L', false, 0);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
	
				$pdf->MultiCell(133, 0, 'El Vendedor deberá presentar para la negociación los siguientes documentos originales:', 0, 'L', false, 1);
	
				$pdf->Cell(0,0,'', 0, 1);
	
				$tblVentaArchivoDocumento = new Ventas_Ds_VentaArchivoDocumento();
	
				$rsVentaArchivoDocumento = $tblVentaArchivoDocumento->getAllNuevo(['ven_arc_doc__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_doc_estado !=' => 'Eliminado']);
	
				if(count($rsVentaArchivoDocumento) <= 0){
				
					$pdf->MultiCell(45, 0, '- ', 0, 'R', false, 0);
					$pdf->MultiCell(129, 0, '---------------------------------------', 0, 'L', false, 1);
	
				}else{
	
					foreach($rsVentaArchivoDocumento as $documento){
				
						$pdf->MultiCell(45, 0, '- ', 0, 'R', false, 0);
						$pdf->MultiCell(129, 0, $documento['ven_arc_doc_descripcion'] , 0, 'L', false, 1);
	
					}
	
				}
	
				$pdf->Cell(0, 0, '', 0, 1);
	
				if(!$rsVentaArchivo['ven_arc_inspeccion_ignore']){
	
					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->MultiCell(41, 0, 'INSPECCIÓN:', 0, 'L', false, 0);
					
					$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
					
					$pdf->MultiCell(133, 0,($rsVentaArchivo['ven_arc_inspeccion']) ? $rsVentaArchivo['ven_arc_inspeccion'] : '-------------------------------------------------------------------------------', 0, 'L', false, 1);
	
					$pdf->Cell(0, 0, '', 0, 1);
	
				}
	
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
				$pdf->MultiCell(0, 0, 'CONDICIONES ADICIONALES:', 0, 'L', false, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
	
				$pdf->Cell(0, 0, '', 0, 1);
	
				$tblVentaArchivoCondicionAdicional = new Ventas_Ds_VentaArchivoCondicionAdicional();
	
				$rsVentaArchivoCondicionAdicional = $tblVentaArchivoCondicionAdicional->getAllNuevo(['ven_arc_cond_adc__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_cond_adc_estado !=' => 'Eliminado']);
	
				if(count($rsVentaArchivoCondicionAdicional) <= 0){
				
					$pdf->MultiCell(41, 0, '- ', 0, 'R', false, 0);
					$pdf->MultiCell(133, 0, '-------------------------------------------------------------------------------', 0, 'L', false, 1);
	
				}else{
	
					foreach($rsVentaArchivoCondicionAdicional as $condicionAdicional){
				
						$pdf->MultiCell(41, 0, '- ', 0, 'R', false, 0);
						$pdf->MultiCell(133, 0,$condicionAdicional['ven_arc_cond_adc_descripcion'] , 0, 'L', false, 1);
	
					}
	
				}
	
				$pdf->Cell(0, 0, '', 0, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
				$pdf->MultiCell(50, 0, 'CONDICIONES ESPECIALES:', 0, 'L', false, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
				
				$pdf->Cell(0, 0, '', 0, 1);
	
				$tblVentaArchivoCondicionEspecial = new Ventas_Ds_VentaArchivoCondicionEspecial();
	
				$rsVentaArchivoCondicionEspecial = $tblVentaArchivoCondicionEspecial->getAllNuevo(['ven_arc_cond_esp__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_cond_esp_estado !=' => 'Eliminado']);
	
				if(count($rsVentaArchivoCondicionEspecial) <= 0){
				
					$pdf->MultiCell(12, 0, 'a)   ', 0, 'R', false, 0);
					$pdf->MultiCell(167, 0, '------------------------------------------------------------------------------------------------------', 0, 'L', false, 1);
	
				}else{
	
					foreach($rsVentaArchivoCondicionEspecial as $key => $condicionEspecial){
	
						$pdf->MultiCell(12, 0, chr(97 + $key).')   ', 0, 'R', false, 0);
						$pdf->MultiCell(167, 0, $condicionEspecial['ven_arc_cond_esp_descripcion'], 0, 'L', false, 1);
	
					}
	
				}
	
				$pdf->Cell(0, 0, '', 0, 1);

				$pdf->MultiCell(12, 0, '', 0, 'R', false, 0);
				$pdf->MultiCell(167, 0, 'Los árbitros aplicarán las disposiciones contenidas en este contrato y los principios de derecho generalmente reconocidos en materia de comercio internacional. No obstante, los árbitros tendrán en cuenta las disposiciones imperativas de la ley del país en el que esté establecido el vendedor, que serían aplicables incluso si las partes sometieran el contrato a una ley extranjera. Los árbitros tendrán en cuenta las disposiciones anteriores en la medida en que incorporen principios universalmente reconocidos y siempre que su aplicación parezca razonable en el contexto del comercio internacional.', 0, 'L', false, 1);

				$pdf->Cell(0, 0, '', 0, 1);
	
				$pdf->MultiCell(0, 0, 'Este contrato podrá ser ejecutado en dos o más ejemplares y será efectivo cuando cada parte haya ejecutado al menos un ejemplar del mismo, cuya firma podrá ser impresa por fax.', 0, 'L', false, 1);
	
				$pdf->Cell(0, 25, '', 0, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);

				$tblVentaEmpresa = new Ventas_Ds_VentaEmpresa();

				$rsVentaEmpresa = $tblVentaEmpresa->getRow(['ven_emp_numero_identificacion' => $rsVentaArchivo['ven_arc_vendedor_numero_identificacion']]);

				if($rsVentaEmpresa){

					$tblVentaEmpresaFirmaImagen = new Ventas_Ds_VentaEmpresaFirmaImagen();

					$rsVentaEmpresaFirmaImagen = $tblVentaEmpresaFirmaImagen->getRowNuevo(['ven_emp_firm_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_firm_img_principal =' => 1, 'ven_emp_firm_img_estado !=' => 'Eliminado']);

					if($rsVentaEmpresaFirmaImagen){

						$pdf->SetAlpha(0.5);

						$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaFirmaImagen['ven_emp_firm_img_temp']) , 25, $pdf->GetY() - 25, 60, 30, '', '', 'L', false, 300, '', false, false, 0, false, false, false);

						$pdf->SetAlpha(1);

					}
					
				}
	
				$pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'L', false, 0, '', $pdf->GetY() - 10 , true, 0, false, true, 0, 'B');
	
				//$pdf->Image(DATA_DIR . DS .'tmp/imagen_firma.png', 123, $pdf->GetY() - 20, 60, 30, 'PNG', '', 'R', false, 300, '', false, false, 0, false, false, false);
	
				$pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'R', false, 1, '', '', true, 0, false, true, 0, 'B');
				
				$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(67, 0, $rsVentaArchivo['ven_arc_vendedor_nombre'], 0, 'C', false, 0);
				$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(67, 0, $rsVentaArchivo['ven_arc_comprador_nombre'], 0, 'C', false, 0);
				$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);

				if($rsVentaArchivo['ven_arc_vendedor_po_uc'] || $rsVentaArchivo['ven_arc_comprador_po_uc']){

					$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
					$pdf->MultiCell(67, 0, ($rsVentaArchivo['ven_arc_vendedor_po_uc']) ? '('.$rsVentaArchivo['ven_arc_vendedor_po_uc'].')' : '', 0, 'C', false, 0);
					$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
					$pdf->MultiCell(67, 0, ($rsVentaArchivo['ven_arc_comprador_po_uc']) ? '('.$rsVentaArchivo['ven_arc_comprador_po_uc'].')' : '', 0, 'C', false, 0);
					$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);

				}

				if($rsVentaEmpresa){

					$tblVentaEmpresaSelloImagen = new Ventas_Ds_VentaEmpresaSelloImagen();

					$rsVentaEmpresaSelloImagen = $tblVentaEmpresaSelloImagen->getRowNuevo(['ven_emp_sell_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_sell_img_principal =' => 1, 'ven_emp_sell_img_estado !=' => 'Eliminado']);

					if($rsVentaEmpresaSelloImagen){

						$remainingSpace = $pdf->getPageHeight() - $pdf->GetY() - $pdf->getBreakMargin();

						if($remainingSpace < 30){

							$pdf->StartTransform();

							$pdf->Rotate(90, $pdf->GetX() + 60, ($pdf->getPageHeight() / 2) + 10);

							$pdf->SetAlpha(1);
							
							//$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), $pdf->GetX() + 60,($pdf->getPageHeight() / 2) - 70, 80, 30, '', '', 'L', false, 300, 'L', false, false, 0, false, false, 0.5);
							$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), $pdf->GetX() + 60 ,($pdf->getPageHeight() / 2) - 70, 70, 20, '', '', 'L', false, 300, 'L', false, false, 0, false, false, 0.5);


							$pdf->StopTransform();

						}else{

							$pdf->SetAlpha(1);

							//$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), '', '', 80, 30, '', '', 'L', false, 300, 'L', false, false, 0, false, false, false);
							$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), 22, '', 70, 20, '', '', '', false, 300, '', false, false, 0, false, false, false);

						}

					}
					
				}
			
			}
	
			if($rsVentaArchivo['ven_arc_idioma'] == 'Ingles'){
	
				$meses = ['January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo', 'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
						'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre', 'October' => 'Octubre', 'November' => 'Noviembre','December' => 'Diciembre'];
	
				$pdf = new TCPDFContratoIngles(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false); // Nueva Class creado exclusivo para esta plantilla

				$pdf->empresa = $rsVentaArchivo['ven_arc__emp_id'];
	
				$pdf->setPrintHeader(true);
				$pdf->setPrintFooter(true);
	
				$pdf->SetMargins(18, 35, 18);
				
				$pdf->AddPage('P', 'A4');
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
	
				$fechaArchivo = new DateTime($rsVentaArchivo['ven_arc_fecha_archivo']);
	
				$pdf->Cell(0, 0,$fechaArchivo->format('F d, Y'), 0, 1);
				
				$pdf->ln();
				
				$tbl = "<table><tbody><tr>";

				$tbl .='<td style="width: 220px;"><table><tbody><tr><td><b>SELLER:</b></td></tr>
						<tr><td><b>'.$rsVentaArchivo['ven_arc_vendedor_nombre'].'</b></td></tr>
						<tr><td>'.$rsVentaArchivo['ven_arc_vendedor_direccion'].'</td></tr>';

				if (!empty($rsVentaArchivo['ven_arc_vendedor_telefono'])) {
					
					$tbl .= "<tr><td>Tel: ".$rsVentaArchivo['ven_arc_vendedor_telefono']."</td></tr>";
				}
				
				$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_vendedor_tipo_identificacion'].": ".$rsVentaArchivo['ven_arc_vendedor_numero_identificacion']."</td></tr>
						<tr><td>e-mail: <a>".$rsVentaArchivo['ven_arc_vendedor_correo']."</a></td></tr>";

				if (!empty($rsVentaArchivo['ven_arc_vendedor_segundo_contacto']) || !empty($rsVentaArchivo['ven_arc_vendedor_segundo_correo'])) {
					
					$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_vendedor_segundo_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_vendedor_segundo_correo']."</a></td></tr>";
				}

				$tbl .='</tbody></table></td><td style="width: 30px;"></td><td style="width: 242px;"><table><tbody><tr><td><b>BUYER:</b></td></tr>
						<tr><td><b>'.$rsVentaArchivo['ven_arc_comprador_nombre'].'</b></td></tr>
						<tr><td>'.$rsVentaArchivo['ven_arc_comprador_direccion'].'</td></tr>';

				if (!empty($rsVentaArchivo['ven_arc_comprador_telefono'])) {
					
					$tbl .= "<tr><td>Tel: ".$rsVentaArchivo['ven_arc_comprador_telefono']."</td></tr>";
				}
				
				$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_comprador_tipo_identificacion'].": ".$rsVentaArchivo['ven_arc_comprador_numero_identificacion']."</td></tr>
						<tr><td>".$rsVentaArchivo['ven_arc_comprador_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_comprador_correo']."</a></td></tr>";

				if (!empty($rsVentaArchivo['ven_arc_comprador_segundo_contacto']) || !empty($rsVentaArchivo['ven_arc_comprador_segundo_correo'])) {
					
					$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_comprador_segundo_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_comprador_segundo_correo']."</a></td></tr>";
				}

				$tbl .= "</tbody></table></td></tr></tbody></table>";
	
				//$pdf->writeHTML($tbl, true, false, false, false, '');
				$pdf->writeHTMLCell(174, 0, $pdf->GetX(), $pdf->GetY(), $tbl, 0 , 1);
	
				$pdf->Cell(0,8,'',0, 1);
				//$pdf->ln();
	
				$pdf->SetFillColor(214, 214, 214);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
	
				$pdf->Cell(34.8, 10,'Contract No.', 1, 0, 'C', true);
				$pdf->Cell(34.8, 10,'Port of Origin', 1, 0, 'C', true);
				$pdf->Cell(34.8, 10,'Port of Discharge', 1, 0, 'C', true);
				$pdf->MultiCell(34.8, 10,'Latest Date of Shipment', 1, 'C', true, 0);
				$pdf->Cell(34.8, 10,'Shipping Terms', 1, 1, 'C', true);

				$version = $rsVentaArchivo['ven_arc_v_id'] ? array_key_last(explode(',', $rsVentaArchivo['ven_arc_v_id'])) : false; // explode para separar por comas y array_key_last para obtener la última key + 1 = total de versiones

				if($version === false){
					
					$pdf->Cell(34.8, 10, $rsVentaArchivo['ven_arc_numero'], 1, 0, 'C', false);

				}else{

					$versionEstado = end(explode(',', $rsVentaArchivo['ven_arc_v_estado'])); // explode para separar por comas y end para obtener el último valor

					if($versionEstado == 'Registrado'){

						($version <= 0) ? $pdf->Cell(34.8, 10, $rsVentaArchivo['ven_arc_numero'], 1, 0, 'C', false) : $pdf->MultiCell(34.8, 10, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivo['ven_arc_numero'].'<br> (Rev '.$version.')'), 1, 'C', false, 0);

					}else{

						$pdf->MultiCell(34.8, 10, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivo['ven_arc_numero']. '<br> (Rev '.($version + 1).')' ), 1, 'C', false, 0);

					}

				}
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
				
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_origen'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_descarga'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(34.8,10,strtoupper((new DateTime($rsVentaArchivo['ven_arc_fecha_envio']))->format('d-M-Y')), 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
	
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_terminos'].' '. explode(',', $rsVentaArchivo['ven_arc_descarga'])[0], 1, 'C', 0, 1, '', '', true, 0, false, false, 10, 'M');
				
				$pdf->Cell(0,0,'',0, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
	
				$pdf->Cell(11, 10, 'No.', 1, 0, 'C', true);
				$pdf->Cell(91, 10, 'Product Description', 1, 0, 'C', true);
				$pdf->Cell(22, 10, 'Unit Price', 1, 0, 'C', true);
				// $pdf->MultiCell(22, 10, 'Unit Price', 1, 'C', true, 0);
				$pdf->MultiCell(25, 10, 'Approx. Quantity', 1, 'C', true, 0);
				$pdf->MultiCell(25, 10, 'Approx. Amount', 1, 'C', true, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
	
	
				$tblVentaArchivoProducto = new Ventas_Ds_VentaArchivoProducto();
	
				$rsVentaArchivoProducto = ($tblVentaArchivoProducto->Listado(['archivo' => $rsVentaArchivo['ven_arc_id']],[]))['rs'];
	
				if(count($rsVentaArchivoProducto) <= 0){
	
					$texto = '<br><br><b>-------------------------------------,</b><br><em>------------------------,</em><br>------------- ------ --------------- -------------------- --------------- <br>';
					
					$titulo = $pdf->getStringHeight(91, '-------------------------------------');
					$meta = $pdf->getStringHeight(91, '------------------------');
					$description = $pdf->getStringHeight(91, '------------- ------ --------------- -------------------- ---------------');
				
					$pdf->cell(11, round(($titulo + $meta + $description) + 11), '1.', 1, 0, 'C', false);
					
					$pdf->writeHTMLCell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), round(($titulo + $meta + $description) + 11), '', '', $texto,1, 0, false, true, 'L', true);
					
					$pdf->MultiCell(22,round(($titulo + $meta + $description) + 11), '------ -----------', 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
					$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  1 : 0 ), '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, 1, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

					}

					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->cell(11, 0, '', 0, 0, 'C', false);
					$pdf->cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 0, '', 0, 0, 'C', false);

					if($rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
						$pdf->MultiCell(25,10, '------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

					}else{

						$pdf->cell(22, 0, '', 0, 0, 'C', false);
						$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

					}

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25, 10, '-------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');

					}
					
	
				}else{
	
					$totalMonto = 0;
					$totalCantidad = 0;

					$AlturafilaAnterior = 0;
					$CantidadFilaAnterior = 0;
					$MontoFilaAnterior = 0;

					$DisableColumnas = false;
	
					foreach($rsVentaArchivoProducto as $key => $producto){

						if (!is_null($producto['ven_arc_prod_descripcion']) && !str_ends_with($producto['ven_arc_prod_descripcion'], '</p>')) {
                        
							$producto['ven_arc_prod_descripcion'] .= "</p>";

						}

						if (!is_null($producto['ven_arc_prod_descripcion']) && !str_starts_with($producto['ven_arc_prod_descripcion'], '<p>')) {
                        
							$producto['ven_arc_prod_descripcion'] = "<p>".$producto['ven_arc_prod_descripcion'];

						}

						$yInicial = $pdf->GetY();

						// Escribir HTML en un buffer (sin imprimir realmente)
						$pdf->startTransaction();
						$pdf->writeHTMLCell(91, 0, '', '', $producto['ven_arc_prod_descripcion'], 0, 1, false, true, '');
						$yFinal = $pdf->GetY();
						$pdf->rollbackTransaction(true); 
						
						$alturaEstimada = ceil($yFinal - $yInicial) + 5;

						$encajePdf = $pdf->getPageHeight() - $pdf->GetY() - $pdf->getBreakMargin();

						if($alturaEstimada > $encajePdf){

							if($producto['ven_arc_prod_unir'] == 1 && $rsVentaArchivoProducto[$key - 1]['ven_arc_prod_unir'] == 1){

								$x = $key;

								while ($x <= count($rsVentaArchivoProducto) && $rsVentaArchivoProducto[$x]['ven_arc_prod_unir'] == 1) {

									$CantidadFilaAnterior += $rsVentaArchivoProducto[$x]['ven_arc_prod_cantidad'];
									$MontoFilaAnterior += $rsVentaArchivoProducto[$x]['ven_arc_prod_monto'];
									$x++;
									
								}

								$x--;

								$pdf->SetXY(($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 167 : 142, $pdf->GetY() - ($AlturafilaAnterior)); // Ajustar para unificar filas
								
								$pdf->MultiCell(25,$AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], number_format(($CantidadFilaAnterior), 0, '.', ',') . ' ' . $rsVentaArchivoProducto[$x]['ven_arc_prod_unidad_cantidad'] . (($rsVentaArchivoProducto[$x]['ven_arc_prod_detalle_cantidad']) ? '<br>'.$rsVentaArchivoProducto[$x]['ven_arc_prod_detalle_cantidad'] : '') ) , 1, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false,$AlturafilaAnterior, 'M');


								if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

									$pdf->MultiCell(25,$AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivoProducto[$x]['ven_arc_prod_unidad_monto']. '<br>' .  number_format(($MontoFilaAnterior), 2, '.', ',') . (($rsVentaArchivoProducto[$x]['ven_arc_prod_detalle_monto']) ? '<br>'.$rsVentaArchivoProducto[$x]['ven_arc_prod_detalle_monto'] : '') ) , 1, 'C', 0, 1, '', '', true, 0, false, false,$AlturafilaAnterior, 'M');

								}

								$DisableColumnas = true;

							}

							$pdf->Cell(0,$encajePdf,'', 0, 1);
							$pdf->Cell(0,0,'', 0, 1);

							$yInicial = $pdf->GetY();

							// Escribir HTML en un buffer (sin imprimir realmente)
							$pdf->startTransaction();
							$pdf->writeHTMLCell(91, 0, '', '', $producto['ven_arc_prod_descripcion'], 0, 1, false, true, '');
							$yFinal = $pdf->GetY();
							$pdf->rollbackTransaction(true); 
							
							//$alturaEstimada = ceil($yFinal - $yInicial) + 5;
							$AlturafilaAnterior = 0;

						}
					
						$pdf->cell(11, $alturaEstimada, ($key + 1).'.', 1, 0, 'C', false);

						$pdf->MultiCell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), $alturaEstimada, $producto['ven_arc_prod_descripcion'] , 1, 'L', 0, 0, '', '', true, 0, true, true, $alturaEstimada, 'T');
						
						$pdf->MultiCell(22,$alturaEstimada, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_arc_prod_unidad_precio']. '<br>' . number_format($producto['ven_arc_prod_precio'], 2, '.', ',') . (($producto['ven_arc_prod_detalle_precio']) ? '<br>'.$producto['ven_arc_prod_detalle_precio'] : '') ) , 1, 'C', 0, 0, '', '', true, 0, false, false, $alturaEstimada, 'M');

						if($producto['ven_arc_prod_unir'] == 1 && $rsVentaArchivoProducto[$key + 1]['ven_arc_prod_unir'] == 1){

							$pdf->MultiCell(25,$alturaEstimada, '' , 0, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada, 'M');

							if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){
								
								$pdf->MultiCell(25,$alturaEstimada, '' , 0, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada, 'M');

							}

							$AlturafilaAnterior += $alturaEstimada;
							$CantidadFilaAnterior += $producto['ven_arc_prod_cantidad'];
							$MontoFilaAnterior += $producto['ven_arc_prod_monto'];
							
						}else{

							$pdf->SetXY(($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 167 : 142, $pdf->GetY() - ($AlturafilaAnterior)); // Ajustar para unificar filas

							if($DisableColumnas){

								$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, '' , 1, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');

								if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

									$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, '' , 1, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');
	
								}

								$DisableColumnas = false;

							}else{

								$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], number_format(($producto['ven_arc_prod_cantidad'] + $CantidadFilaAnterior), 0, '.', ',') . ' ' . $producto['ven_arc_prod_unidad_cantidad'] . (($producto['ven_arc_prod_detalle_cantidad']) ? '<br>'.$producto['ven_arc_prod_detalle_cantidad'] : '') ) , 1, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');


								if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

									$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_arc_prod_unidad_monto']. '<br>' .  number_format(($producto['ven_arc_prod_monto'] + $MontoFilaAnterior), 2, '.', ',') . (($producto['ven_arc_prod_detalle_monto']) ? '<br>'.$producto['ven_arc_prod_detalle_monto'] : '') ) , 1, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');

								}

							}
							

							//$pdf->SetXY($pdf->GetX(), $pdf->GetY() + ($AlturafilaAnterior) );

							$AlturafilaAnterior = 0;
							$CantidadFilaAnterior = 0;
							$MontoFilaAnterior = 0;

						}

						$totalMonto += $producto['ven_arc_prod_monto'];
						$totalCantidad += $producto['ven_arc_prod_cantidad'];
						$medidaUnidad = $producto['ven_arc_prod_unidad_cantidad'];
						
					}








					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->cell(11, 0, '', 0, 0, 'C', false);
					$pdf->cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 0, '', 0, 0, 'C', false);
		
					if(count($rsVentaArchivoProducto) > 1){
		
						$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
						$pdf->MultiCell(25,10, ($totalCantidad) ? number_format($totalCantidad, 0, '.', ',') . ' ' . $medidaUnidad : '----------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
		
					}else{

						if($rsVentaArchivo['ven_arc_monto_aprox_ignore']){

							$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
							$pdf->MultiCell(25,10, ($totalCantidad) ? number_format($totalCantidad, 0, '.', ',') . ' ' . $medidaUnidad : '----------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

						}else{

							$pdf->cell(22, 0, '', 0, 0, 'C', false);
							$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

						}
		
					}

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25,10, ($totalMonto) ? number_format($totalMonto, 2, '.', ',') : '-----------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');

					}
	
				}
				
				$pdf->ln();
	
				$pdf->MultiCell(32, 0, 'PAYMENT TERMS:', 0, 'L', false, 0);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
				
				$pdf->MultiCell(142, 0, ($rsVentaArchivo['ven_arc_detalle']) ? $rsVentaArchivo['ven_arc_detalle'] : '---------------------------------------------------', 0, 'L', false, 1);

				$pdf->cell(0,0,'', 0, 1);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Bank Name:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_nombre_banco']) ? $rsVentaArchivo['ven_arc_nombre_banco'] : '------------------------------------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Bank Address:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_direccion_banco']) ? $rsVentaArchivo['ven_arc_direccion_banco'] : '---------------------------------------------, ---------, ------ -------. Tel: ----------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Swift Code:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_codigo_swift']) ? $rsVentaArchivo['ven_arc_codigo_swift'] : '-------------', 0, 'L', false, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Account Name:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_nombre_cuenta']) ? $rsVentaArchivo['ven_arc_nombre_cuenta'] :  '------------------------------------------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Account Number:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_numero_cuenta']) ? $rsVentaArchivo['ven_arc_numero_cuenta'] :  '---------------------------', 0, 'L', false, 1);
				
				$pdf->ln();
				$pdf->ln();
				
				$pdf->MultiCell(32, 0, 'DOCUMENTS:', 0, 'L', false, 0);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
	
				$pdf->MultiCell(142, 0, 'The Seller shall present the following original documents:', 0, 'L', false, 1);
	
				$pdf->Cell(0,0,'', 0, 1);
	
				$tblVentaArchivoDocumento = new Ventas_Ds_VentaArchivoDocumento();
	
				$rsVentaArchivoDocumento = $tblVentaArchivoDocumento->getAllNuevo(['ven_arc_doc__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_doc_estado !=' => 'Eliminado']);
	
				if(count($rsVentaArchivoDocumento) <= 0){
				
					$pdf->MultiCell(37, 0, '- ', 0, 'R', false, 0);
					$pdf->MultiCell(137, 0, '---------------------------------------', 0, 'L', false, 1);
	
				}else{
	
					foreach($rsVentaArchivoDocumento as $documento){
				
						$pdf->MultiCell(37, 0, '- ', 0, 'R', false, 0);
						$pdf->MultiCell(137, 0, $documento['ven_arc_doc_descripcion'] , 0, 'L', false, 1);
	
					}
	
				}
	
				$pdf->Cell(0, 0, '', 0, 1);
	
				if(!$rsVentaArchivo['ven_arc_inspeccion_ignore']){
	
					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->MultiCell(32, 0, 'INSPECTION:', 0, 'L', false, 0);
					
					$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
					
					$pdf->MultiCell(142, 0,($rsVentaArchivo['ven_arc_inspeccion']) ? $rsVentaArchivo['ven_arc_inspeccion'] : '-------------------------------------------------------------------------------', 0, 'L', false, 1);
	
					$pdf->Cell(0, 0, '', 0, 1);
	
				}
	
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
				$pdf->MultiCell(0, 0, 'ADDITIONAL CONDITIONS:', 0, 'L', false, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
	
				$pdf->Cell(0, 0, '', 0, 1);
	
				$tblVentaArchivoCondicionAdicional = new Ventas_Ds_VentaArchivoCondicionAdicional();
	
				$rsVentaArchivoCondicionAdicional = $tblVentaArchivoCondicionAdicional->getAllNuevo(['ven_arc_cond_adc__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_cond_adc_estado !=' => 'Eliminado']);
	
				if(count($rsVentaArchivoCondicionAdicional) <= 0){
				
					$pdf->MultiCell(37, 0, '- ', 0, 'R', false, 0);
					$pdf->MultiCell(137, 0, '-------------------------------------------------------------------------------', 0, 'L', false, 1);
	
				}else{
	
					foreach($rsVentaArchivoCondicionAdicional as $condicionAdicional){
				
						$pdf->MultiCell(37, 0, '- ', 0, 'R', false, 0);
						$pdf->MultiCell(137, 0,$condicionAdicional['ven_arc_cond_adc_descripcion'] , 0, 'L', false, 1);
	
					}
	
				}
	
				$pdf->Cell(0, 0, '', 0, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
				$pdf->MultiCell(50, 0, 'SPECIAL TERMS:', 0, 'L', false, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
				
				$pdf->Cell(0, 0, '', 0, 1);
	
				$tblVentaArchivoCondicionEspecial = new Ventas_Ds_VentaArchivoCondicionEspecial();
	
				$rsVentaArchivoCondicionEspecial = $tblVentaArchivoCondicionEspecial->getAllNuevo(['ven_arc_cond_esp__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_cond_esp_estado !=' => 'Eliminado']);
	
				if(count($rsVentaArchivoCondicionEspecial) <= 0){
				
					$pdf->MultiCell(12, 0, 'a)   ', 0, 'R', false, 0);
					$pdf->MultiCell(167, 0, '------------------------------------------------------------------------------------------------------', 0, 'L', false, 1);
	
				}else{
	
					foreach($rsVentaArchivoCondicionEspecial as $key => $condicionEspecial){
	
						$pdf->MultiCell(12, 0, chr(97 + $key).')   ', 0, 'R', false, 0);
						$pdf->MultiCell(167, 0, $condicionEspecial['ven_arc_cond_esp_descripcion'], 0, 'L', false, 1);
	
					}
	
				}
	
				$pdf->Cell(0, 0, '', 0, 1);

				$pdf->MultiCell(12, 0, '', 0, 'R', false, 0);
				$pdf->MultiCell(167, 0, 'The arbiters shall apply the provisions contained in this contract and the principles of law generally recognize on international trade. However, the arbitrators shall consider such mandatory provisions of the law of the country where the seller is established, which would be applicable even if the parties submit the agreement to a foreign law. The arbitrators will take the above provisions into account to the extent they embody principles that are universally recognized and provided their application appears reasonable in the context of international trade.', 0, 'L', false, 1);

				$pdf->Cell(0, 0, '', 0, 1);
	
				$pdf->MultiCell(0, 0, 'This contract may be executed in two or more counterparts and will be effective when each party has executed at least one counterpart hereto.', 0, 'L', false, 1);

				$pdf->Cell(0, 25, '', 0, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);

				$tblVentaEmpresa = new Ventas_Ds_VentaEmpresa();

				$rsVentaEmpresa = $tblVentaEmpresa->getRow(['ven_emp_numero_identificacion' => $rsVentaArchivo['ven_arc_vendedor_numero_identificacion']]);

				if($rsVentaEmpresa){

					$tblVentaEmpresaFirmaImagen = new Ventas_Ds_VentaEmpresaFirmaImagen();

					$rsVentaEmpresaFirmaImagen = $tblVentaEmpresaFirmaImagen->getRowNuevo(['ven_emp_firm_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_firm_img_principal =' => 1, 'ven_emp_firm_img_estado !=' => 'Eliminado']);

					if($rsVentaEmpresaFirmaImagen){

						$pdf->SetAlpha(0.5);

						//$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaFirmaImagen['ven_emp_firm_img_temp']) , 25, $pdf->GetY() - 25, 60, 30, '', '', 'L', false, 300, '', false, false, 0, false, false, false);
						$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaFirmaImagen['ven_emp_firm_img_temp']), 25 , $pdf->GetY() - 25, 80, 30, '', '', 'L', false, 300, 'L', false, false, 0, false, false, 0.5);

						$pdf->SetAlpha(1);

					}
					
				}
	
				$pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'L', false, 0, '', $pdf->GetY() - 10 , true, 0, false, true, 0, 'B');
	
				$pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'R', false, 1, '', '', true, 0, false, true, 0, 'B');
				
				$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(67, 0, $rsVentaArchivo['ven_arc_vendedor_nombre'], 0, 'C', false, 0);
				$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(67, 0, $rsVentaArchivo['ven_arc_comprador_nombre'], 0, 'C', false, 0);
				$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);

				if($rsVentaArchivo['ven_arc_vendedor_po_uc'] || $rsVentaArchivo['ven_arc_comprador_po_uc']){

					$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
					$pdf->MultiCell(67, 0, ($rsVentaArchivo['ven_arc_vendedor_po_uc']) ? '('.$rsVentaArchivo['ven_arc_vendedor_po_uc'].')' : '', 0, 'C', false, 0);
					$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
					$pdf->MultiCell(67, 0, ($rsVentaArchivo['ven_arc_comprador_po_uc']) ? '('.$rsVentaArchivo['ven_arc_comprador_po_uc'].')' : '', 0, 'C', false, 0);
					$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);

				}

				if($rsVentaEmpresa){

					$tblVentaEmpresaSelloImagen = new Ventas_Ds_VentaEmpresaSelloImagen();

					$rsVentaEmpresaSelloImagen = $tblVentaEmpresaSelloImagen->getRowNuevo(['ven_emp_sell_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_sell_img_principal =' => 1, 'ven_emp_sell_img_estado !=' => 'Eliminado']);

					if($rsVentaEmpresaSelloImagen){

						$remainingSpace = $pdf->getPageHeight() - $pdf->GetY() - $pdf->getBreakMargin();

						if($remainingSpace < 30){

							$pdf->StartTransform();

							$pdf->Rotate(90, $pdf->GetX() + 60, ($pdf->getPageHeight() / 2) + 10);

							$pdf->SetAlpha(1);
							
							//$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), $pdf->GetX() + 60,($pdf->getPageHeight() / 2) - 70, 80, 30, '', '', 'L', false, 300, 'L', false, false, 0, false, false, 0.5);
							$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), $pdf->GetX() + 60,($pdf->getPageHeight() / 2) - 70, 70, 20, '', '', 'L', false, 300, 'L', false, false, 0, false, false, 0.5);


							$pdf->StopTransform();

						}else{

							$pdf->SetAlpha(1);

							//$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), '', '', 80, 30, '', '', 'L', false, 300, 'L', false, false, 0, false, false, false);
							$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), 22, '', 70, 20, '', '', '', false, 300, '', false, false, 0, false, false, false);

						}

					}
					
				}
			
			}

		}

		if($rsVentaArchivo['ven_arc_tipo'] == 'Proforma'){

			if($rsVentaArchivo['ven_arc_idioma'] == 'Español'){

				$meses = ['January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo', 'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
						'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre', 'October' => 'Octubre', 'November' => 'Noviembre','December' => 'Diciembre'];

				$mesesSigla = ['Jan' => 'Ene', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Abr', 'May' => 'May', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Ago', 'Sep' => 'Sep', 'Oct' => 'Oct', 'Nov' => 'Nov', 'Dec' => 'Dic'];
	
				$pdf = new TCPDFProformaEspañol(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false); // Nueva Class creado exclusivo para esta plantilla

				$pdf->empresa = $rsVentaArchivo['ven_arc__emp_id'];
	
				$pdf->setPrintHeader(true);
				$pdf->setPrintFooter(true);
	
				$pdf->SetMargins(18, 35, 18);
				
				$pdf->AddPage('P', 'A4');
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
	
				$fechaArchivo = new DateTime($rsVentaArchivo['ven_arc_fecha_archivo']);
	
				$pdf->Cell(0, 0,$meses[$fechaArchivo->format('F')].' '.$fechaArchivo->format('d, Y'), 0, 1);
				
				$pdf->ln();
	
				$tbl ="<table><tbody><tr><td><b>COMPRADOR:</b></td></tr>
						<tr><td><b>".$rsVentaArchivo['ven_arc_comprador_nombre']."</b></td></tr>
						<tr><td>".$rsVentaArchivo['ven_arc_comprador_direccion']."</td></tr>";

				if (!empty($rsVentaArchivo['ven_arc_comprador_telefono'])) {
					
					$tbl .= "<tr><td>Tel: ".$rsVentaArchivo['ven_arc_comprador_telefono']."</td></tr>";
				}
				
				$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_comprador_tipo_identificacion'].": ".$rsVentaArchivo['ven_arc_comprador_numero_identificacion']."</td></tr><br>
						<tr><td>".$rsVentaArchivo['ven_arc_comprador_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_comprador_correo']."</a></td></tr>";

				if (!empty($rsVentaArchivo['ven_arc_comprador_segundo_contacto']) || !empty($rsVentaArchivo['ven_arc_comprador_segundo_correo'])) {
					
					$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_comprador_segundo_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_comprador_segundo_correo']."</a></td></tr>";
				}

				$tbl .= "</tbody></table>";
	
				$pdf->writeHTMLCell(0, 0, $pdf->GetX(), $pdf->GetY(), $tbl, 0 , 1);
	
				$pdf->Cell(0,8,'',0, 1);
				
				$pdf->SetFillColor(214, 214, 214);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
				
				$pdf->Cell(34.8, 10,'N° Proforma', 1, 0, 'C', true);
				$pdf->Cell(34.8, 10,'Puerto de Origen', 1, 0, 'C', true);
				$pdf->Cell(34.8, 10,'Puerto de Destino', 1, 0, 'C', true);
				$pdf->MultiCell(34.8, 10,'Ultima Fecha de Embarque', 1, 'C', true, 0);
				$pdf->MultiCell(34.8, 10,'Condiciones de Embarque', 1, 'C', true, 1);

				$version = $rsVentaArchivo['ven_arc_v_id'] ? array_key_last(explode(',', $rsVentaArchivo['ven_arc_v_id'])) : false; // explode para separar por comas y array_key_last para obtener la última key + 1 = total de versiones

				if($version === false){
					
					$pdf->Cell(34.8, 10, $rsVentaArchivo['ven_arc_numero'], 1, 0, 'C', false);

				}else{

					$versionEstado = end(explode(',', $rsVentaArchivo['ven_arc_v_estado'])); // explode para separar por comas y end para obtener el último valor

					if($versionEstado == 'Registrado'){

						($version <= 0) ? $pdf->Cell(34.8, 10, $rsVentaArchivo['ven_arc_numero'], 1, 0, 'C', false) : $pdf->MultiCell(34.8, 10, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivo['ven_arc_numero'].'<br> (Rev '.$version.')'), 1, 'C', false, 0);

					}else{

						$pdf->MultiCell(34.8, 10, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivo['ven_arc_numero']. '<br> (Rev '.($version + 1).')' ), 1, 'C', false, 0);

					}

				}
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
				
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_origen'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_descarga'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');

				$fechaEnvio = new DateTime($rsVentaArchivo['ven_arc_fecha_envio']);

				$pdf->MultiCell(34.8,10, $fechaEnvio->format('d') . '-' .   strtoupper($mesesSigla[$fechaEnvio->format('M')]) . '-' . $fechaEnvio->format('Y'), 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_terminos'].' '. explode(',', $rsVentaArchivo['ven_arc_descarga'])[0], 1, 'C', 0, 1, '', '', true, 0, false, false, 10, 'M');
	
				$pdf->Cell(0,0, '', 0, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
				
				$pdf->Cell(11, 10, 'No.', 1, 0, 'C', true);
				$pdf->Cell(91, 10, 'Descripción del Producto', 1, 0, 'C', true);
				$pdf->MultiCell(22, 10, 'Precio Unitario', 1, 'C', true, 0);
				$pdf->MultiCell(25, 10, 'Cantidad Aprox.', 1, 'C', true, 0);
				$pdf->MultiCell(25, 10, 'Monto   Aprox.', 1, 'C', true, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
	
	
				$tblVentaArchivoProducto = new Ventas_Ds_VentaArchivoProducto();
	

				$rsVentaArchivoProducto = ($tblVentaArchivoProducto->Listado(['archivo' => $rsVentaArchivo['ven_arc_id']],[]))['rs'];
	
				if(count($rsVentaArchivoProducto) <= 0){
	
					$texto = '<br><br><b>-------------------------------------,</b><br><em>------------------------,</em><br>------------- ------ --------------- -------------------- --------------- <br>';
					
					$titulo = $pdf->getStringHeight(91, '-------------------------------------');
					$meta = $pdf->getStringHeight(91, '------------------------');
					$description = $pdf->getStringHeight(91, '------------- ------ --------------- -------------------- ---------------');
				
					$pdf->cell(11, round(($titulo + $meta + $description) + 11), '1.', 1, 0, 'C', false);
					
					$pdf->writeHTMLCell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), round(($titulo + $meta + $description) + 11), '', '', $texto,1, 0, false, true, 'L', true);
					
					$pdf->MultiCell(22,round(($titulo + $meta + $description) + 11), '------ -----------', 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
					$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  1 : 0 ), '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, 1, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

					}

					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->cell(11, 0, '', 0, 0, 'C', false);
					$pdf->cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 0, '', 0, 0, 'C', false);

					if($rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
						$pdf->MultiCell(25,10, '------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

					}else{

						$pdf->cell(22, 0, '', 0, 0, 'C', false);
						$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

					}

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25, 10, '-------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');

					}
					
	
				}else{
	
					$totalMonto = 0;
					$totalCantidad = 0;

					$AlturafilaAnterior = 0;
					$CantidadFilaAnterior = 0;
					$MontoFilaAnterior = 0;
	
					foreach($rsVentaArchivoProducto as $key => $producto){

						if (!is_null($producto['ven_arc_prod_descripcion']) && !str_ends_with($producto['ven_arc_prod_descripcion'], '</p>')) {
                        
							$producto['ven_arc_prod_descripcion'] .= "</p>";

						}

						if (!is_null($producto['ven_arc_prod_descripcion']) && !str_starts_with($producto['ven_arc_prod_descripcion'], '<p>')) {
                        
							$producto['ven_arc_prod_descripcion'] = "<p>".$producto['ven_arc_prod_descripcion'];

						}


						$yInicial = $pdf->GetY();

						// Escribir HTML en un buffer (sin imprimir realmente)
						$pdf->startTransaction();
						$pdf->writeHTMLCell(91, 0, '', '', $producto['ven_arc_prod_descripcion'], 0, 1, false, true, '');
						$yFinal = $pdf->GetY();
						$pdf->rollbackTransaction(true); 
						
						$alturaEstimada = ceil($yFinal - $yInicial) + 5;

						$encajePdf = $pdf->getPageHeight() - $pdf->GetY() - $pdf->getBreakMargin();

						if($alturaEstimada < 0){

							$pdf->Cell(0,$encajePdf,'', 0, 1);
							$pdf->Cell(0,0,'', 0, 1);

							$yInicial = $pdf->GetY();

							// Escribir HTML en un buffer (sin imprimir realmente)
							$pdf->startTransaction();
							$pdf->writeHTMLCell(91, 0, '', '', $producto['ven_arc_prod_descripcion'], 0, 1, false, true, '');
							$yFinal = $pdf->GetY();
							$pdf->rollbackTransaction(true); 
							
							$alturaEstimada = ceil($yFinal - $yInicial) + 5;

						}
					
						$pdf->cell(11, $alturaEstimada, ($key + 1).'.', 1, 0, 'C', false);

						$pdf->MultiCell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), $alturaEstimada, $producto['ven_arc_prod_descripcion'] , 1, 'L', 0, 0, '', '', true, 0, true, true, $alturaEstimada, 'T');
						
						$pdf->MultiCell(22,$alturaEstimada, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_arc_prod_unidad_precio']. '<br>' . number_format($producto['ven_arc_prod_precio'], 2, '.', ',') . (($producto['ven_arc_prod_detalle_precio']) ? '<br>'.$producto['ven_arc_prod_detalle_precio'] : '') ) , 1, 'C', 0, 0, '', '', true, 0, false, false, $alturaEstimada, 'M');

						if($producto['ven_arc_prod_unir'] == 1 && $rsVentaArchivoProducto[$key + 1]['ven_arc_prod_unir'] == 1){

							$pdf->MultiCell(25,$alturaEstimada, '' , 0, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada, 'M');

							if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){
								
								$pdf->MultiCell(25,$alturaEstimada, '' , 0, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada, 'M');

							}
	
							$AlturafilaAnterior += $alturaEstimada;
							$CantidadFilaAnterior += $producto['ven_arc_prod_cantidad'];
							$MontoFilaAnterior += $producto['ven_arc_prod_monto'];

							
						}else{

							$pdf->SetXY(($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 167 : 142, $pdf->GetY() - ($AlturafilaAnterior)); // Ajustar para unificar filas
							
							$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], number_format(($producto['ven_arc_prod_cantidad'] + $CantidadFilaAnterior), 0, '.', ',') . ' ' . $producto['ven_arc_prod_unidad_cantidad'] . (($producto['ven_arc_prod_detalle_cantidad']) ? '<br>'.$producto['ven_arc_prod_detalle_cantidad'] : '') ) , 1, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');


							if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

								$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_arc_prod_unidad_monto']. '<br>' .  number_format(($producto['ven_arc_prod_monto'] + $MontoFilaAnterior), 2, '.', ',') . (($producto['ven_arc_prod_detalle_monto']) ? '<br>'.$producto['ven_arc_prod_detalle_monto'] : '') ) , 1, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');

							}

							//$pdf->SetXY($pdf->GetX(), $pdf->GetY() + ($AlturafilaAnterior) );

							$AlturafilaAnterior = 0;
							$CantidadFilaAnterior = 0;
							$MontoFilaAnterior = 0;

						}

						$totalMonto += $producto['ven_arc_prod_monto'];
						$totalCantidad += $producto['ven_arc_prod_cantidad'];
						$medidaUnidad = $producto['ven_arc_prod_unidad_cantidad'];
						
					}

					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->cell(11, 0, '', 0, 0, 'C', false);
					$pdf->cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 0, '', 0, 0, 'C', false);
		
					if(count($rsVentaArchivoProducto) > 1){
		
						$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
						$pdf->MultiCell(25,10, ($totalCantidad) ? number_format($totalCantidad, 0, '.', ',') . ' ' . $medidaUnidad : '----------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
		
					}else{

						if($rsVentaArchivo['ven_arc_monto_aprox_ignore']){

							$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
							$pdf->MultiCell(25,10, ($totalCantidad) ? number_format($totalCantidad, 0, '.', ',') . ' ' . $medidaUnidad : '----------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

						}else{

							$pdf->cell(22, 0, '', 0, 0, 'C', false);
							$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

						}
		
					}

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25,10, ($totalMonto) ? number_format($totalMonto, 2, '.', ',') : '-----------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');

					}
	
				}
				
				$pdf->Cell(0,0,'', 0, 1);
				
				$pdf->MultiCell(41, 0, 'FORMA DE PAGO:', 0, 'L', false, 0);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
				
				$pdf->MultiCell(133, 0, ($rsVentaArchivo['ven_arc_detalle']) ? $rsVentaArchivo['ven_arc_detalle'] : '---------------------------------------------------', 0, 'L', false, 1);

				$pdf->cell(0,0,'', 0, 1);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Banco:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_nombre_banco']) ? $rsVentaArchivo['ven_arc_nombre_banco'] : '------------------------------------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Dirección:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_direccion_banco']) ? $rsVentaArchivo['ven_arc_direccion_banco'] : '---------------------------------------------, ---------, ------ -------. Tel: ----------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'SWIFT:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_codigo_swift']) ? $rsVentaArchivo['ven_arc_codigo_swift'] : '-------------', 0, 'L', false, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Beneficiario:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_nombre_cuenta']) ? $rsVentaArchivo['ven_arc_nombre_cuenta'] :  '------------------------------------------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'N° de Cuenta:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_numero_cuenta']) ? $rsVentaArchivo['ven_arc_numero_cuenta'] :  '---------------------------', 0, 'L', false, 1);
				
				$pdf->ln();
				
				$pdf->MultiCell(41, 0, 'DOCUMENTOS:', 0, 'L', false, 0);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
	
				$pdf->MultiCell(133, 0, '', 0, 'L', false, 1);
	
				$pdf->Cell(0,0,'', 0, 1);
	
				$tblVentaArchivoDocumento = new Ventas_Ds_VentaArchivoDocumento();
	
				$rsVentaArchivoDocumento = $tblVentaArchivoDocumento->getAllNuevo(['ven_arc_doc__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_doc_estado !=' => 'Eliminado']);
	
				if(count($rsVentaArchivoDocumento) <= 0){
				
					$pdf->MultiCell(45, 0, '- ', 0, 'R', false, 0);
					$pdf->MultiCell(129, 0, '---------------------------------------', 0, 'L', false, 1);
	
				}else{
	
					foreach($rsVentaArchivoDocumento as $documento){
				
						$pdf->MultiCell(45, 0, '- ', 0, 'R', false, 0);
						$pdf->MultiCell(129, 0, $documento['ven_arc_doc_descripcion'] , 0, 'L', false, 1);
	
					}
	
				}
				
				$pdf->Cell(0,0,'', 0, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
				$pdf->MultiCell(0, 0, 'CONDICIONES ADICIONALES:', 0, 'L', false, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
	
				$pdf->ln();
	
				$tblVentaArchivoCondicionAdicional = new Ventas_Ds_VentaArchivoCondicionAdicional();
	
				$rsVentaArchivoCondicionAdicional = $tblVentaArchivoCondicionAdicional->getAllNuevo(['ven_arc_cond_adc__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_cond_adc_estado !=' => 'Eliminado']);
	
				if(count($rsVentaArchivoCondicionAdicional) <= 0){
				
					$pdf->MultiCell(41, 0, '- ', 0, 'R', false, 0);
					$pdf->MultiCell(133, 0, '-------------------------------------------------------------------------------', 0, 'L', false, 1);
	
				}else{
	
					foreach($rsVentaArchivoCondicionAdicional as $condicionAdicional){
				
						$pdf->MultiCell(41, 0, '- ', 0, 'R', false, 0);
						$pdf->MultiCell(133, 0,$condicionAdicional['ven_arc_cond_adc_descripcion'] , 0, 'L', false, 1);
	
					}
	
				}
				
				$pdf->Cell(0,30,'', 0, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);

				$tblVentaEmpresa = new Ventas_Ds_VentaEmpresa();

				$rsVentaEmpresa = $tblVentaEmpresa->getRow(['ven_emp_numero_identificacion' => $rsVentaArchivo['ven_arc_vendedor_numero_identificacion']]);

				if($rsVentaEmpresa){

					$tblVentaEmpresaFirmaImagen = new Ventas_Ds_VentaEmpresaFirmaImagen();

					$rsVentaEmpresaFirmaImagen = $tblVentaEmpresaFirmaImagen->getRowNuevo(['ven_emp_firm_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_firm_img_principal =' => 1, 'ven_emp_firm_img_estado !=' => 'Eliminado']);

					if($rsVentaEmpresaFirmaImagen){

						$pdf->SetAlpha(0.8);

						$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaFirmaImagen['ven_emp_firm_img_temp']), 25 , $pdf->GetY() - 30, 75, 30, '', '', 'L', false, 300, 'L', false, false, 0, false, false, 0.5);

						$pdf->SetAlpha(1);

					}

				}			
	
				$pdf->MultiCell(87, 0, '_____________________________________________________', 0, 'L', false, 0, '', $pdf->GetY() - 10 , true, 0, false, true, 0, 'B');
	
				//$pdf->Image(DATA_DIR . DS .'tmp/imagen_firma.png', 123, $pdf->GetY(), 60, 30, 'PNG', '', 'R', false, 300, '', false, false, 0, false, false, false);
	
				$pdf->MultiCell(87, 0, '_____________________________________________________', 0, 'R', false, 1, '', '', true, 0, false, true, 0, 'B');
	
				
				$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(67, 0, $rsVentaArchivo['ven_arc_vendedor_nombre'], 0, 'C', false, 0);
				$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(67, 0, $rsVentaArchivo['ven_arc_comprador_nombre'], 0, 'C', false, 0);
				$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);

				if($rsVentaArchivo['ven_arc_vendedor_po_uc'] || $rsVentaArchivo['ven_arc_comprador_po_uc']){

					$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
					$pdf->MultiCell(67, 0, ($rsVentaArchivo['ven_arc_vendedor_po_uc']) ? '('.$rsVentaArchivo['ven_arc_vendedor_po_uc'].')' : '', 0, 'C', false, 0);
					$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
					$pdf->MultiCell(67, 0, ($rsVentaArchivo['ven_arc_comprador_po_uc']) ? '('.$rsVentaArchivo['ven_arc_comprador_po_uc'].')' : '', 0, 'C', false, 0);
					$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);

				}
				
				if($rsVentaEmpresa){

					$tblVentaEmpresaSelloImagen = new Ventas_Ds_VentaEmpresaSelloImagen();

					$rsVentaEmpresaSelloImagen = $tblVentaEmpresaSelloImagen->getRowNuevo(['ven_emp_sell_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_sell_img_principal =' => 1, 'ven_emp_sell_img_estado !=' => 'Eliminado']);

					if($rsVentaEmpresaSelloImagen){

						$remainingSpace = $pdf->getPageHeight() - $pdf->GetY() - $pdf->getBreakMargin();

						if($remainingSpace < 30){

							$pdf->StartTransform();

							$pdf->Rotate(90, $pdf->GetX() + 60, ($pdf->getPageHeight() / 2) + 10);

							$pdf->SetAlpha(1);
							
							$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), $pdf->GetX() + 60 ,($pdf->getPageHeight() / 2) - 70, 70, 20, '', '', 'L', false, 300, 'L', false, false, 0, false, false, 0.5);


							$pdf->StopTransform();

						}else{

							$pdf->SetAlpha(1);

							$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), 22, '', 70, 20, '', '', '', false, 300, '', false, false, 0, false, false, false);

						}

					}
					
				}
			
			}

			if($rsVentaArchivo['ven_arc_idioma'] == 'Ingles'){

				$meses = ['January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo', 'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
						'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre', 'October' => 'Octubre', 'November' => 'Noviembre','December' => 'Diciembre'];
	
				$pdf = new TCPDFProformaIngles(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false); // Nueva Class creado exclusivo para esta plantilla

				$pdf->empresa = $rsVentaArchivo['ven_arc__emp_id'];
	
				$pdf->setPrintHeader(true);
				$pdf->setPrintFooter(true);
	
				$pdf->SetMargins(18, 35, 18);
				
				$pdf->AddPage('P', 'A4');
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
	
				$fechaArchivo = new DateTime($rsVentaArchivo['ven_arc_fecha_archivo']);
	
				$pdf->Cell(0, 0,$fechaArchivo->format('F').' '.$fechaArchivo->format('d, Y'), 0, 1);
				
				$pdf->ln();

				$tbl ="<table><tbody><tr><td><b>BUYER:</b></td></tr>
						<tr><td><b>".$rsVentaArchivo['ven_arc_comprador_nombre']."</b></td></tr>
						<tr><td>".$rsVentaArchivo['ven_arc_comprador_direccion']."</td></tr>";

				if (!empty($rsVentaArchivo['ven_arc_comprador_telefono'])) {
					
					$tbl .= "<tr><td>Tel: ".$rsVentaArchivo['ven_arc_comprador_telefono']."</td></tr>";
				}
				
				$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_comprador_tipo_identificacion'].": ".$rsVentaArchivo['ven_arc_comprador_numero_identificacion']."</td></tr><br>
						<tr><td>".$rsVentaArchivo['ven_arc_comprador_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_comprador_correo']."</a></td></tr>";

				if (!empty($rsVentaArchivo['ven_arc_comprador_segundo_contacto']) || !empty($rsVentaArchivo['ven_arc_comprador_segundo_correo'])) {
					
					$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_comprador_segundo_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_comprador_segundo_correo']."</a></td></tr>";
				}

				$tbl .= "</tbody></table>";

				$pdf->writeHTMLCell(0, 0, $pdf->GetX(), $pdf->GetY(), $tbl, 0, 1);
	
				$pdf->Cell(0,8,'',0, 1);
				
				$pdf->SetFillColor(214, 214, 214);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
				
				$pdf->Cell(34.8, 10,'Proforma No.', 1, 0, 'C', true);
				$pdf->Cell(34.8, 10,'Port of Origin', 1, 0, 'C', true);
				$pdf->Cell(34.8, 10,'Port of Discharge', 1, 0, 'C', true);
				$pdf->MultiCell(34.8, 10,'Latest Date of Shipment', 1, 'C', true, 0);
				$pdf->Cell(34.8, 10,'Shipping Terms', 1, 1, 'C', true);

				$version = $rsVentaArchivo['ven_arc_v_id'] ? array_key_last(explode(',', $rsVentaArchivo['ven_arc_v_id'])) : false; // explode para separar por comas y array_key_last para obtener la última key + 1 = total de versiones

				if($version === false){
					
					$pdf->Cell(34.8, 10, $rsVentaArchivo['ven_arc_numero'], 1, 0, 'C', false);

				}else{

					$versionEstado = end(explode(',', $rsVentaArchivo['ven_arc_v_estado'])); // explode para separar por comas y end para obtener el último valor

					if($versionEstado == 'Registrado'){

						($version <= 0) ? $pdf->Cell(34.8, 10, $rsVentaArchivo['ven_arc_numero'], 1, 0, 'C', false) : $pdf->MultiCell(34.8, 10, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivo['ven_arc_numero'].'<br> (Rev '.$version.')'), 1, 'C', false, 0);

					}else{

						$pdf->MultiCell(34.8, 10, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivo['ven_arc_numero']. '<br> (Rev '.($version + 1).')' ), 1, 'C', false, 0);

					}

				}
				
				$pdf->setFont('cambria', '', 10); // fuente agregada manualmente
				
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_origen'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_descarga'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(34.8,10,strtoupper((new DateTime($rsVentaArchivo['ven_arc_fecha_envio']))->format('d-M-Y')), 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_terminos'].' '. explode(',', $rsVentaArchivo['ven_arc_descarga'])[0], 1, 'C', 0, 1, '', '', true, 0, false, false, 10, 'M');
				
				$pdf->Cell(0,0,'',0, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
				
				$pdf->Cell(11, 10, 'No.', 1, 0, 'C', true);
				$pdf->Cell(91, 10, 'Product Description', 1, 0, 'C', true);
				$pdf->Cell(22, 10, 'Unit Price', 1, 0, 'C', true);
				// $pdf->MultiCell(22, 10, 'Unit Price', 1, 'C', true, 0);
				$pdf->MultiCell(25, 10, 'Approx. Quantity', 1, 'C', true, 0);
				$pdf->MultiCell(25, 10, 'Approx.  Amount', 1, 'C', true, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
	
	
				$tblVentaArchivoProducto = new Ventas_Ds_VentaArchivoProducto();
	
				$rsVentaArchivoProducto = $tblVentaArchivoProducto->getAllNuevo(['ven_arc_prod__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_prod_estado !=' => 'Eliminado']);
	
				if(count($rsVentaArchivoProducto) <= 0){
	
					$texto = '<br><br><b>-------------------------------------,</b><br><em>------------------------,</em><br>------------- ------ --------------- -------------------- --------------- <br>';
					
					$titulo = $pdf->getStringHeight(91, '-------------------------------------');
					$meta = $pdf->getStringHeight(91, '------------------------');
					$description = $pdf->getStringHeight(91, '------------- ------ --------------- -------------------- ---------------');
				
					$pdf->cell(11, round(($titulo + $meta + $description) + 11), '1.', 1, 0, 'C', false);
					
					$pdf->writeHTMLCell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), round(($titulo + $meta + $description) + 11), '', '', $texto,1, 0, false, true, 'L', true);
					
					$pdf->MultiCell(22,round(($titulo + $meta + $description) + 11), '------ -----------', 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
					$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  1 : 0 ), '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, 1, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

					}

					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->cell(11, 0, '', 0, 0, 'C', false);
					$pdf->cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 0, '', 0, 0, 'C', false);

					if($rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
						$pdf->MultiCell(25,10, '------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

					}else{

						$pdf->cell(22, 0, '', 0, 0, 'C', false);
						$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

					}

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25, 10, '-------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');

					}
					
	
				}else{
	
					$totalMonto = 0;
					$totalCantidad = 0;

					$AlturafilaAnterior = 0;
					$CantidadFilaAnterior = 0;
					$MontoFilaAnterior = 0;
	
					foreach($rsVentaArchivoProducto as $key => $producto){

						if (!is_null($producto['ven_arc_prod_descripcion']) && !str_ends_with($producto['ven_arc_prod_descripcion'], '</p>')) {
                        
							$producto['ven_arc_prod_descripcion'] .= "</p>";

						}

						if (!is_null($producto['ven_arc_prod_descripcion']) && !str_starts_with($producto['ven_arc_prod_descripcion'], '<p>')) {
                        
							$producto['ven_arc_prod_descripcion'] = "<p>".$producto['ven_arc_prod_descripcion'];

						}


						$yInicial = $pdf->GetY();

						// Escribir HTML en un buffer (sin imprimir realmente)
						$pdf->startTransaction();
						$pdf->writeHTMLCell(91, 0, '', '', $producto['ven_arc_prod_descripcion'], 0, 1, false, true, '');
						$yFinal = $pdf->GetY();
						$pdf->rollbackTransaction(true); 
						
						$alturaEstimada = ceil($yFinal - $yInicial) + 5;

						$encajePdf = $pdf->getPageHeight() - $pdf->GetY() - $pdf->getBreakMargin();

						//var_dump([$encajePdf, $alturaEstimada]);

						if($alturaEstimada < 0){

							$pdf->Cell(0,$encajePdf,'', 0, 1);
							$pdf->Cell(0,0,'', 0, 1);

							$yInicial = $pdf->GetY();

							// Escribir HTML en un buffer (sin imprimir realmente)
							$pdf->startTransaction();
							$pdf->writeHTMLCell(91, 0, '', '', $producto['ven_arc_prod_descripcion'], 0, 1, false, true, '');
							$yFinal = $pdf->GetY();
							$pdf->rollbackTransaction(true); 
							
							$alturaEstimada = ceil($yFinal - $yInicial) + 5;

						}
					
						$pdf->cell(11, $alturaEstimada, ($key + 1).'.', 1, 0, 'C', false);

						$pdf->MultiCell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), $alturaEstimada, $producto['ven_arc_prod_descripcion'] , 1, 'L', 0, 0, '', '', true, 0, true, true, $alturaEstimada, 'T');
						
						$pdf->MultiCell(22,$alturaEstimada, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_arc_prod_unidad_precio']. '<br>' . number_format($producto['ven_arc_prod_precio'], 2, '.', ',') . (($producto['ven_arc_prod_detalle_precio']) ? '<br>'.$producto['ven_arc_prod_detalle_precio'] : '') ) , 1, 'C', 0, 0, '', '', true, 0, false, false, $alturaEstimada, 'M');

						if($producto['ven_arc_prod_unir'] == 1 && $rsVentaArchivoProducto[$key + 1]['ven_arc_prod_unir'] == 1){

							$pdf->MultiCell(25,$alturaEstimada, '' , 0, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada, 'M');

							if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){
								
								$pdf->MultiCell(25,$alturaEstimada, '' , 0, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada, 'M');

							}
	
							$AlturafilaAnterior += $alturaEstimada;
							$CantidadFilaAnterior += $producto['ven_arc_prod_cantidad'];
							$MontoFilaAnterior += $producto['ven_arc_prod_monto'];

							
						}else{

							$pdf->SetXY(($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 167 : 142, $pdf->GetY() - ($AlturafilaAnterior)); // Ajustar para unificar filas
							
							$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], number_format(($producto['ven_arc_prod_cantidad'] + $CantidadFilaAnterior), 0, '.', ',') . ' ' . $producto['ven_arc_prod_unidad_cantidad'] . (($producto['ven_arc_prod_detalle_cantidad']) ? '<br>'.$producto['ven_arc_prod_detalle_cantidad'] : '') ) , 1, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');


							if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

								$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_arc_prod_unidad_monto']. '<br>' .  number_format(($producto['ven_arc_prod_monto'] + $MontoFilaAnterior), 2, '.', ',') . (($producto['ven_arc_prod_detalle_monto']) ? '<br>'.$producto['ven_arc_prod_detalle_monto'] : '') ) , 1, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');

							}

							//$pdf->SetXY($pdf->GetX(), $pdf->GetY() + ($AlturafilaAnterior) );

							$AlturafilaAnterior = 0;
							$CantidadFilaAnterior = 0;
							$MontoFilaAnterior = 0;

						}

						$totalMonto += $producto['ven_arc_prod_monto'];
						$totalCantidad += $producto['ven_arc_prod_cantidad'];
						$medidaUnidad = $producto['ven_arc_prod_unidad_cantidad'];
						
					}

					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->cell(11, 0, '', 0, 0, 'C', false);
					$pdf->cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 0, '', 0, 0, 'C', false);
		
					if(count($rsVentaArchivoProducto) > 1){
		
						$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
						$pdf->MultiCell(25,10, ($totalCantidad) ? number_format($totalCantidad, 0, '.', ',') . ' ' . $medidaUnidad : '----------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
		
					}else{

						if($rsVentaArchivo['ven_arc_monto_aprox_ignore']){

							$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
							$pdf->MultiCell(25,10, ($totalCantidad) ? number_format($totalCantidad, 0, '.', ',') . ' ' . $medidaUnidad : '----------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

						}else{

							$pdf->cell(22, 0, '', 0, 0, 'C', false);
							$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

						}
		
					}

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25,10, ($totalMonto) ? number_format($totalMonto, 2, '.', ',') : '-----------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');

					}
	
				}
				
				$pdf->ln();
				
				$pdf->MultiCell(32, 0, 'PAYMENT TERMS:', 0, 'L', false, 0);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
				
				$pdf->MultiCell(142, 0, ($rsVentaArchivo['ven_arc_detalle']) ? $rsVentaArchivo['ven_arc_detalle'] : '---------------------------------------------------', 0, 'L', false, 1);

				$pdf->cell(0,0,'', 0, 1);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Bank Name:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_nombre_banco']) ? $rsVentaArchivo['ven_arc_nombre_banco'] : '------------------------------------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Bank Address:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_direccion_banco']) ? $rsVentaArchivo['ven_arc_direccion_banco'] : '---------------------------------------------, ---------, ------ -------. Tel: ----------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Swift Code:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_codigo_swift']) ? $rsVentaArchivo['ven_arc_codigo_swift'] : '-------------', 0, 'L', false, 1);
				
				$pdf->setFont('cambria', 'B', 10);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Beneficiary:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_nombre_cuenta']) ? $rsVentaArchivo['ven_arc_nombre_cuenta'] :  '------------------------------------------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Account Number:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_numero_cuenta']) ? $rsVentaArchivo['ven_arc_numero_cuenta'] :  '---------------------------', 0, 'L', false, 1);
				
				$pdf->ln();
	
				$pdf->MultiCell(34, 0, 'DOCUMENTS:', 0, 'L', false, 0);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
	
				$pdf->MultiCell(140, 0, '', 0, 'L', false, 1);
	
				$pdf->Cell(0,0,'', 0, 1);

				$tblVentaArchivoDocumento = new Ventas_Ds_VentaArchivoDocumento();
				
				$rsVentaArchivoDocumento = $tblVentaArchivoDocumento->getAllNuevo(['ven_arc_doc__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_doc_estado !=' => 'Eliminado']);
				
				if(count($rsVentaArchivoDocumento) <= 0){
				
					$pdf->MultiCell(35, 0, '- ', 0, 'R', false, 0);
					$pdf->MultiCell(139, 0, '---------------------------------------', 0, 'L', false, 1);
				
				}else{
				
					foreach($rsVentaArchivoDocumento as $documento){
				
						$pdf->MultiCell(35, 0, '-', 0, 'R', false, 0);
						$pdf->MultiCell(139, 0, $documento['ven_arc_doc_descripcion'] , 0, 'L', false, 1);
				
					}
				
				}
				
				$pdf->Cell(0,0,'', 0, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
				$pdf->MultiCell(0, 0, 'ADDITIONAL CONDITIONS:', 0, 'L', false, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
	
				$pdf->Cell(0,0,'', 0, 1);
	
				$tblVentaArchivoCondicionAdicional = new Ventas_Ds_VentaArchivoCondicionAdicional();
	
				$rsVentaArchivoCondicionAdicional = $tblVentaArchivoCondicionAdicional->getAllNuevo(['ven_arc_cond_adc__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_cond_adc_estado !=' => 'Eliminado']);
	
				if(count($rsVentaArchivoCondicionAdicional) <= 0){
				
					$pdf->MultiCell(35, 0, '- ', 0, 'R', false, 0);
					$pdf->MultiCell(139, 0, '-------------------------------------------------------------------------------', 0, 'L', false, 1);
	
				}else{
	
					foreach($rsVentaArchivoCondicionAdicional as $condicionAdicional){
				
						$pdf->MultiCell(35, 0, '- ', 0, 'R', false, 0);
						$pdf->MultiCell(139, 0,$condicionAdicional['ven_arc_cond_adc_descripcion'] , 0, 'L', false, 1);
	
					}
	
				}
	
				$pdf->Cell(0,25,'', 0, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);

				$tblVentaEmpresa = new Ventas_Ds_VentaEmpresa();

				$rsVentaEmpresa = $tblVentaEmpresa->getRow(['ven_emp_numero_identificacion' => $rsVentaArchivo['ven_arc_vendedor_numero_identificacion']]);

				if($rsVentaEmpresa){

					$tblVentaEmpresaFirmaImagen = new Ventas_Ds_VentaEmpresaFirmaImagen();

					$rsVentaEmpresaFirmaImagen = $tblVentaEmpresaFirmaImagen->getRowNuevo(['ven_emp_firm_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_firm_img_principal =' => 1, 'ven_emp_firm_img_estado !=' => 'Eliminado']);

					if($rsVentaEmpresaFirmaImagen){

						$pdf->SetAlpha(0.5);

						$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaFirmaImagen['ven_emp_firm_img_temp']), 25 , $pdf->GetY() - 25, 80, 30, '', '', 'L', false, 300, 'L', false, false, 0, false, false, 0.5);

						$pdf->SetAlpha(1);

					}

				}			
	
				$pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'L', false, 0, '', $pdf->GetY() - 10 , true, 0, false, true, 0, 'B');
	
				//$pdf->Image(DATA_DIR . DS .'tmp/imagen_firma.png', 123, $pdf->GetY(), 60, 30, 'PNG', '', 'R', false, 300, '', false, false, 0, false, false, false);
	
				$pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'R', false, 1, '', '', true, 0, false, true, 0, 'B');
				
				$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(67, 0, $rsVentaArchivo['ven_arc_vendedor_nombre'], 0, 'C', false, 0);
				$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(67, 0, $rsVentaArchivo['ven_arc_comprador_nombre'], 0, 'C', false, 0);
				$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);

				if($rsVentaArchivo['ven_arc_vendedor_po_uc'] || $rsVentaArchivo['ven_arc_comprador_po_uc']){

					$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
					$pdf->MultiCell(67, 0, ($rsVentaArchivo['ven_arc_vendedor_po_uc']) ? '('.$rsVentaArchivo['ven_arc_vendedor_po_uc'].')' : '', 0, 'C', false, 0);
					$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
					$pdf->MultiCell(67, 0, ($rsVentaArchivo['ven_arc_comprador_po_uc']) ? '('.$rsVentaArchivo['ven_arc_comprador_po_uc'].')' : '', 0, 'C', false, 0);
					$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);

				}

				if($rsVentaEmpresa){

					$tblVentaEmpresaSelloImagen = new Ventas_Ds_VentaEmpresaSelloImagen();

					$rsVentaEmpresaSelloImagen = $tblVentaEmpresaSelloImagen->getRowNuevo(['ven_emp_sell_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_sell_img_principal =' => 1, 'ven_emp_sell_img_estado !=' => 'Eliminado']);

					if($rsVentaEmpresaSelloImagen){

						$remainingSpace = $pdf->getPageHeight() - $pdf->GetY() - $pdf->getBreakMargin();

						if($remainingSpace < 30){

							$pdf->StartTransform();

							$pdf->Rotate(90, $pdf->GetX() + 60, ($pdf->getPageHeight() / 2) + 10);

							$pdf->SetAlpha(1);
							
							$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), $pdf->GetX() + 60,($pdf->getPageHeight() / 2) - 70, 70, 20, '', '', 'L', false, 300, 'L', false, false, 0, false, false, 0.5);

							$pdf->StopTransform();

						}else{

							$pdf->SetAlpha(1);

							$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), 22, '', 70, 20, '', '', '', false, 300, '', false, false, 0, false, false, false);

						}

					}
					
				}
				
			}

		}

		if($rsVentaArchivo['ven_arc_tipo'] == 'Harina'){

			if($rsVentaArchivo['ven_arc_idioma'] == 'Español'){

				$meses = ['January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo', 'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
						'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre', 'October' => 'Octubre', 'November' => 'Noviembre','December' => 'Diciembre'];
					
				$mesesSigla = ['Jan' => 'Ene', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Abr', 'May' => 'May', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Ago', 'Sep' => 'Sep', 'Oct' => 'Oct', 'Nov' => 'Nov', 'Dec' => 'Dic'];
	
				$pdf = new TCPDFHarinaEspañol(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false); // Nueva Class creado exclusivo para esta plantilla

				$pdf->empresa = $rsVentaArchivo['ven_arc__emp_id'];
				$pdf->titulo = $rsVentaArchivo['ven_arc_titulo'];
	
				$pdf->setPrintHeader(true);
				$pdf->setPrintFooter(true);
	
				$pdf->SetMargins(18, 35, 18);
				
				$pdf->AddPage('P', 'A4');
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
	
				$fechaArchivo = new DateTime($rsVentaArchivo['ven_arc_fecha_archivo']);
	
				$pdf->Cell(0, 0,$meses[$fechaArchivo->format('F')].' '.$fechaArchivo->format('d, Y'), 0, 1);
				
				$pdf->ln();

				$tbl = "<table><tbody><tr>";

				$tbl .='<td style="width: 220px;"><table><tbody><tr><td><b>VENDEDOR:</b></td></tr>
						<tr><td><b>'.$rsVentaArchivo['ven_arc_vendedor_nombre'].'</b></td></tr>
						<tr><td>'.$rsVentaArchivo['ven_arc_vendedor_direccion'].'</td></tr>';

				if (!empty($rsVentaArchivo['ven_arc_vendedor_telefono'])) {
					
					$tbl .= "<tr><td>Tel: ".$rsVentaArchivo['ven_arc_vendedor_telefono']."</td></tr>";
				}
				
				$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_vendedor_tipo_identificacion'].": ".$rsVentaArchivo['ven_arc_vendedor_numero_identificacion']."</td></tr>
						<tr><td>e-mail: <a>".$rsVentaArchivo['ven_arc_vendedor_correo']."</a></td></tr>";

				if (!empty($rsVentaArchivo['ven_arc_vendedor_segundo_contacto']) || !empty($rsVentaArchivo['ven_arc_vendedor_segundo_correo'])) {
					
					$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_vendedor_segundo_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_vendedor_segundo_correo']."</a></td></tr>";
				}

				$tbl .='</tbody></table></td><td style="width: 30px;"></td><td style="width: 242px;"><table><tbody><tr><td><b>COMPRADOR:</b></td></tr>
						<tr><td><b>'.$rsVentaArchivo['ven_arc_comprador_nombre'].'</b></td></tr>
						<tr><td>'.$rsVentaArchivo['ven_arc_comprador_direccion'].'</td></tr>';

				if (!empty($rsVentaArchivo['ven_arc_comprador_telefono'])) {
					
					$tbl .= "<tr><td>Tel: ".$rsVentaArchivo['ven_arc_comprador_telefono']."</td></tr>";
				}
				
				$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_comprador_tipo_identificacion'].": ".$rsVentaArchivo['ven_arc_comprador_numero_identificacion']."</td></tr>
						<tr><td>".$rsVentaArchivo['ven_arc_comprador_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_comprador_correo']."</a></td></tr>";

				if (!empty($rsVentaArchivo['ven_arc_comprador_segundo_contacto']) || !empty($rsVentaArchivo['ven_arc_comprador_segundo_correo'])) {
					
					$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_comprador_segundo_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_comprador_segundo_correo']."</a></td></tr>";
				}

				$tbl .= "</tbody></table></td></tr></tbody></table>";

				//$pdf->writeHTML($tbl, true, false, false, false, '');
				$pdf->writeHTMLCell(174, 0, $pdf->GetX(), $pdf->GetY(), $tbl, 0 , 1);
	
				$pdf->Cell(0,8,'',0, 1);
	
				$pdf->SetFillColor(214, 214, 214);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
				
				$pdf->Cell(34.8, 10,'N° Contrato', 1, 0, 'C', true);
				$pdf->Cell(34.8, 10,'Origen', 1, 0, 'C', true);
				$pdf->Cell(34.8, 10,'Destino', 1, 0, 'C', true);
				$pdf->Cell(34.8, 10,'Fecha de Embarque', 1, 0, 'C', true);
				$pdf->MultiCell(34.8, 10,'Condiciones de Embarque', 1, 'C', true, 1);

				$version = $rsVentaArchivo['ven_arc_v_id'] ? array_key_last(explode(',', $rsVentaArchivo['ven_arc_v_id'])) : false; // explode para separar por comas y array_key_last para obtener la última key + 1 = total de versiones

				if($version === false){
					
					$pdf->Cell(34.8, 10, $rsVentaArchivo['ven_arc_numero'], 1, 0, 'C', false);

				}else{

					$versionEstado = end(explode(',', $rsVentaArchivo['ven_arc_v_estado'])); // explode para separar por comas y end para obtener el último valor

					if($versionEstado == 'Registrado'){

						($version <= 0) ? $pdf->Cell(34.8, 10, $rsVentaArchivo['ven_arc_numero'], 1, 0, 'C', false) : $pdf->MultiCell(34.8, 10, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivo['ven_arc_numero'].'<br> (Rev '.$version.')'), 1, 'C', false, 0);

					}else{

						$pdf->MultiCell(34.8, 10, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivo['ven_arc_numero']. '<br> (Rev '.($version + 1).')' ), 1, 'C', false, 0);

					}

				}
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
				
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_origen'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_descarga'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');

				$fechaEnvio = new DateTime($rsVentaArchivo['ven_arc_fecha_envio']);

				$pdf->MultiCell(34.8,10, strtoupper($meses[$fechaEnvio->format('F')]) . ' ' . $fechaEnvio->format('Y'), 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
	
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_terminos']. (($rsVentaArchivo['ven_arc_terminos'] == 'EX-WORKS') ? ' '. explode(',', $rsVentaArchivo['ven_arc_descarga'])[0] : ' (*)' ), 1, 'C', 0, 1, '', '', true, 0, false, false, 10, 'M');
				
				$pdf->Cell(0,0,'',0, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
				
				$pdf->Cell(11, 10, 'No.', 1, 0, 'C', true);
				$pdf->Cell(91, 10, 'Descripción del Producto', 1, 0, 'C', true);
				//$pdf->Cell(22, 10, 'Precio Unitario', 1, 0, 'C', true);
				$pdf->MultiCell(22, 10, 'Precio Unitario', 1, 'C', true, 0);
				$pdf->Cell(25, 10, 'Cantidad', 1, 0, 'C', true);
				$pdf->Cell(25, 10, 'Importe', 1, 1, 'C', true);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
	
	
				$tblVentaArchivoProducto = new Ventas_Ds_VentaArchivoProducto();
	
				$rsVentaArchivoProducto = ($tblVentaArchivoProducto->Listado(['archivo' => $rsVentaArchivo['ven_arc_id']],[]))['rs'];
	
				if(count($rsVentaArchivoProducto) <= 0){
	
					$texto = '<br><br><b>-------------------------------------,</b><br><em>------------------------,</em><br>------------- ------ --------------- -------------------- --------------- <br>';
					
					$titulo = $pdf->getStringHeight(91, '-------------------------------------');
					$meta = $pdf->getStringHeight(91, '------------------------');
					$description = $pdf->getStringHeight(91, '------------- ------ --------------- -------------------- ---------------');
				
					$pdf->cell(11, round(($titulo + $meta + $description) + 11), '1.', 1, 0, 'C', false);
					
					$pdf->writeHTMLCell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), round(($titulo + $meta + $description) + 11), '', '', $texto,1, 0, false, true, 'L', true);
					
					$pdf->MultiCell(22,round(($titulo + $meta + $description) + 11), '------ -----------', 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
					$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  1 : 0 ), '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, 1, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

					}

					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->cell(11, 0, '', 0, 0, 'C', false);
					$pdf->cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 0, '', 0, 0, 'C', false);

					if($rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
						$pdf->MultiCell(25,10, '------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

					}else{

						$pdf->cell(22, 0, '', 0, 0, 'C', false);
						$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

					}

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25, 10, '-------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');

					}
					
	
				}else{
	
					$totalMonto = 0;
					$totalCantidad = 0;

					$AlturafilaAnterior = 0;
					$CantidadFilaAnterior = 0;
					$MontoFilaAnterior = 0;
	
					foreach($rsVentaArchivoProducto as $key => $producto){

						if (!is_null($producto['ven_arc_prod_descripcion']) && !str_ends_with($producto['ven_arc_prod_descripcion'], '</p>')) {
                        
							$producto['ven_arc_prod_descripcion'] .= "</p>";

						}

						if (!is_null($producto['ven_arc_prod_descripcion']) && !str_starts_with($producto['ven_arc_prod_descripcion'], '<p>')) {
                        
							$producto['ven_arc_prod_descripcion'] = "<p>".$producto['ven_arc_prod_descripcion'];

						}

						if($producto['ven_arc_prod_ruma']){
								
							$producto['ven_arc_prod_descripcion'] .= '<p><strong>Ruma:</strong> '.$producto['ven_arc_prod_ruma'].'</p>';
						}

						$yInicial = $pdf->GetY();

						// Escribir HTML en un buffer (sin imprimir realmente)
						$pdf->startTransaction();
						$pdf->writeHTMLCell(91, 0, '', '', $producto['ven_arc_prod_descripcion'], 0, 1, false, true, '');
						$yFinal = $pdf->GetY();
						$pdf->rollbackTransaction(true); 
						
						$alturaEstimada = ceil($yFinal - $yInicial) + 5;

						$encajePdf = $pdf->getPageHeight() - $pdf->GetY() - $pdf->getBreakMargin();

						if($alturaEstimada < 0){

							$pdf->Cell(0,$encajePdf,'', 0, 1);
							$pdf->Cell(0,0,'', 0, 1);

							$yInicial = $pdf->GetY();

							// Escribir HTML en un buffer (sin imprimir realmente)
							$pdf->startTransaction();
							$pdf->writeHTMLCell(91, 0, '', '', $producto['ven_arc_prod_descripcion'], 0, 1, false, true, '');
							$yFinal = $pdf->GetY();
							$pdf->rollbackTransaction(true); 
							
							$alturaEstimada = ceil($yFinal - $yInicial) + 5;

						}
					
						$pdf->cell(11, $alturaEstimada, ($key + 1).'.', 1, 0, 'C', false);

						$pdf->MultiCell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), $alturaEstimada, $producto['ven_arc_prod_descripcion'] , 1, 'L', 0, 0, '', '', true, 0, true, true, $alturaEstimada, 'T');
						
						$pdf->MultiCell(22,$alturaEstimada, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_arc_prod_unidad_precio']. '<br>' . number_format($producto['ven_arc_prod_precio'], 2, '.', ',') . (($producto['ven_arc_prod_detalle_precio']) ? '<br>'.$producto['ven_arc_prod_detalle_precio'] : '') ) , 1, 'C', 0, 0, '', '', true, 0, false, false, $alturaEstimada, 'M');

						if($producto['ven_arc_prod_unir'] == 1 && $rsVentaArchivoProducto[$key + 1]['ven_arc_prod_unir'] == 1){

							$pdf->MultiCell(25,$alturaEstimada, '' , 0, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada, 'M');

							if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){
								
								$pdf->MultiCell(25,$alturaEstimada, '' , 0, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada, 'M');

							}
	
							$AlturafilaAnterior += $alturaEstimada;
							$CantidadFilaAnterior += $producto['ven_arc_prod_cantidad'];
							$MontoFilaAnterior += $producto['ven_arc_prod_monto'];

							
						}else{

							$pdf->SetXY(($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 167 : 142, $pdf->GetY() - ($AlturafilaAnterior)); // Ajustar para unificar filas
							
							$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], number_format(($producto['ven_arc_prod_cantidad'] + $CantidadFilaAnterior), 0, '.', ',') . ' ' . $producto['ven_arc_prod_unidad_cantidad'] . (($producto['ven_arc_prod_detalle_cantidad']) ? '<br>'.$producto['ven_arc_prod_detalle_cantidad'] : '') ) , 1, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');


							if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

								$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_arc_prod_unidad_monto']. '<br>' .  number_format(($producto['ven_arc_prod_monto'] + $MontoFilaAnterior), 2, '.', ',') . (($producto['ven_arc_prod_detalle_monto']) ? '<br>'.$producto['ven_arc_prod_detalle_monto'] : '') ) , 1, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');

							}

							//$pdf->SetXY($pdf->GetX(), $pdf->GetY() + ($AlturafilaAnterior) );

							$AlturafilaAnterior = 0;
							$CantidadFilaAnterior = 0;
							$MontoFilaAnterior = 0;

						}

						$totalMonto += $producto['ven_arc_prod_monto'];
						$totalCantidad += $producto['ven_arc_prod_cantidad'];
						$medidaUnidad = $producto['ven_arc_prod_unidad_cantidad'];
						
					}

					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->cell(11, 0, '', 0, 0, 'C', false);
					$pdf->cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 0, '', 0, 0, 'C', false);
		
					if(count($rsVentaArchivoProducto) > 1){
		
						$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
						$pdf->MultiCell(25,10, ($totalCantidad) ? number_format($totalCantidad, 0, '.', ',') . ' ' . $medidaUnidad : '----------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
		
					}else{

						if($rsVentaArchivo['ven_arc_monto_aprox_ignore']){

							$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
							$pdf->MultiCell(25,10, ($totalCantidad) ? number_format($totalCantidad, 0, '.', ',') . ' ' . $medidaUnidad : '----------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

						}else{

							$pdf->cell(22, 0, '', 0, 0, 'C', false);
							$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

						}
		
					}

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25,10, ($totalMonto) ? number_format($totalMonto, 2, '.', ',') : '-----------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');

					}
	
				}
				
				$pdf->Cell(0, 0, '', 0, 1);
				
				if(!$rsVentaArchivo['ven_arc_direccion_recojo_ignore']){
	
					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->MultiCell(65, 0, '(*) Almacén del vendedor ubicado en:', 0, 'L', false, 0);
					
					$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
					
					$pdf->MultiCell(109, 0,($rsVentaArchivo['ven_dir_descripcion']) ? $rsVentaArchivo['ven_dir_descripcion'] : '----------------------------------------', 0, 'L', false, 1);
	
					$pdf->Cell(0, 0, '', 0, 1);
	
				}

				if(!$rsVentaArchivo['ven_arc_empaque_ignore']){
	
					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->MultiCell(41, 0, 'EMPAQUE:', 0, 'L', false, 0);
					
					$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
					
					$pdf->MultiCell(133, 0,($rsVentaArchivo['ven_epq_descripcion']) ? $rsVentaArchivo['ven_epq_descripcion'] : '----------------------------------------', 0, 'L', false, 1);
	
					$pdf->Cell(0, 0, '', 0, 1);
	
				}

				if(!$rsVentaArchivo['ven_arc_calidad_peso_ignore']){
	
					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->MultiCell(41, 0, 'CALIDAD & PESO:', 0, 'L', false, 0);
					
					$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
					
					$pdf->MultiCell(133, 0,($rsVentaArchivo['ven_arc_calidad_peso']) ? $rsVentaArchivo['ven_arc_calidad_peso'] : '----------------------------------------', 0, 'L', false, 1);
	
					$pdf->Cell(0, 0, '', 0, 1);
	
				}

				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);

				$pdf->MultiCell(41, 0, 'FORMA DE PAGO:', 0, 'L', false, 0);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
				
				$pdf->MultiCell(133, 0, ($rsVentaArchivo['ven_arc_detalle']) ? $rsVentaArchivo['ven_arc_detalle'] : '---------------------------------------------------', 0, 'L', false, 1);

				$pdf->cell(0,0,'', 0, 1);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Banco:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_nombre_banco']) ? $rsVentaArchivo['ven_arc_nombre_banco'] : '------------------------------------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Dirección:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_direccion_banco']) ? $rsVentaArchivo['ven_arc_direccion_banco'] : '---------------------------------------------, ---------, ------ -------. Tel: ----------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'SWIFT:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_codigo_swift']) ? $rsVentaArchivo['ven_arc_codigo_swift'] : '-------------', 0, 'L', false, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Beneficiario:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_nombre_cuenta']) ? $rsVentaArchivo['ven_arc_nombre_cuenta'] :  '------------------------------------------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'N° de Cuenta:', 0, 'L', false, 0);
				$pdf->MultiCell(96, 0, ($rsVentaArchivo['ven_arc_numero_cuenta']) ? $rsVentaArchivo['ven_arc_numero_cuenta'] :  '---------------------------', 0, 'L', false, 1);

				if($rsVentaArchivo['ven_arc_pago_observacion']){

					$pdf->Cell(0,0,'', 0, 1);
	
					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->MultiCell(10, 0, '(**)', 0, '', false, 0);
					
					$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
					
					$pdf->MultiCell(0, 0, $rsVentaArchivo['ven_arc_pago_observacion'] , 0, 'L', false, 1);
	
				}
				
				$pdf->Cell(0,0,'', 0, 1);

				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
				$pdf->MultiCell(41, 0, 'DOCUMENTOS:', 0, 'L', false, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
	
				$pdf->Cell(0,0,'', 0, 1);
	
				$tblVentaArchivoDocumento = new Ventas_Ds_VentaArchivoDocumento();
	
				$rsVentaArchivoDocumento = $tblVentaArchivoDocumento->getAllNuevo(['ven_arc_doc__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_doc_estado !=' => 'Eliminado']);
	
				if(count($rsVentaArchivoDocumento) <= 0){
				
					$pdf->MultiCell(45, 0, '- ', 0, 'R', false, 0);
					$pdf->MultiCell(129, 0, '---------------------------------------', 0, 'L', false, 1);
	
				}else{
	
					foreach($rsVentaArchivoDocumento as $documento){
				
						$pdf->MultiCell(45, 0, '- ', 0, 'R', false, 0);
						$pdf->MultiCell(129, 0, $documento['ven_arc_doc_descripcion'] , 0, 'L', false, 1);
	
					}
	
				}

				if(!$rsVentaArchivo['ven_arc_documento_observacion_ignore']){

					$pdf->Cell(0, 0, '', 0, 1);
	
					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->MultiCell(50, 0, '(*):', 0, 'R', false, 0);
					
					$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
					
					$pdf->MultiCell(124, 0,($rsVentaArchivo['ven_arc_documento_observacion']) ? $rsVentaArchivo['ven_arc_documento_observacion'] : '----------------------------------------', 0, 'L', false, 1);
	
				}
	
				$pdf->Cell(0, 0, '', 0, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
				$pdf->MultiCell(50, 0, 'CONDICIONES ADICIONALES:', 0, 'L', false, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
				
				$pdf->Cell(0, 0, '', 0, 1);
	
				$tblVentaArchivoCondicionAdicional = new Ventas_Ds_VentaArchivoCondicionAdicional();
	
				$rsVentaArchivoCondicionAdicional = $tblVentaArchivoCondicionAdicional->getAllNuevo(['ven_arc_cond_adc__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_cond_adc_estado !=' => 'Eliminado']);
	
				if(count($rsVentaArchivoCondicionAdicional) <= 0){
				
					$pdf->MultiCell(12, 0, 'a)   ', 0, 'R', false, 0);
					$pdf->MultiCell(167, 0, '------------------------------------------------------------------------------------------------------', 0, 'L', false, 1);
	
				}else{
	
					foreach($rsVentaArchivoCondicionAdicional as $key => $condicionAdicional){
	
						$pdf->MultiCell(12, 0, chr(97 + $key).')   ', 0, 'R', false, 0);
						$pdf->MultiCell(167, 0, $condicionAdicional['ven_arc_cond_adc_descripcion'], 0, 'L', false, 1);
	
					}
	
				}
	
				$pdf->Cell(0, 0, '', 0, 1);

				$pdf->Cell(5, 0, '', 0, 0);
				$pdf->MultiCell(0, 0, 'Este contrato podrá ser ejecutado en dos o más ejemplares y será efectivo cuando cada parte haya ejecutado al menos un ejemplar del mismo, cuya firma podrá ser impresa por fax.', 0, 'L', false, 1);
	
				$pdf->Cell(0, 25, '', 0, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);

				$tblVentaEmpresa = new Ventas_Ds_VentaEmpresa();

				$rsVentaEmpresa = $tblVentaEmpresa->getRow(['ven_emp_numero_identificacion' => $rsVentaArchivo['ven_arc_vendedor_numero_identificacion']]);

				if($rsVentaEmpresa){

					$tblVentaEmpresaFirmaImagen = new Ventas_Ds_VentaEmpresaFirmaImagen();

					$rsVentaEmpresaFirmaImagen = $tblVentaEmpresaFirmaImagen->getRowNuevo(['ven_emp_firm_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_firm_img_principal =' => 1, 'ven_emp_firm_img_estado !=' => 'Eliminado']);

					if($rsVentaEmpresaFirmaImagen){

						$pdf->SetAlpha(0.5);

						$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaFirmaImagen['ven_emp_firm_img_temp']) , 25, $pdf->GetY() - 25, 60, 30, '', '', 'L', false, 300, '', false, false, 0, false, false, false);

						$pdf->SetAlpha(1);

					}
					
				}
	
				$pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'L', false, 0, '', $pdf->GetY() - 10 , true, 0, false, true, 0, 'B');
	
				//$pdf->Image(DATA_DIR . DS .'tmp/imagen_firma.png', 123, $pdf->GetY() - 20, 60, 30, 'PNG', '', 'R', false, 300, '', false, false, 0, false, false, false);
	
				$pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'R', false, 1, '', '', true, 0, false, true, 0, 'B');
				
				$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(67, 0, $rsVentaArchivo['ven_arc_vendedor_nombre'], 0, 'C', false, 0);
				$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(67, 0, $rsVentaArchivo['ven_arc_comprador_nombre'], 0, 'C', false, 0);
				$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);

				if($rsVentaArchivo['ven_arc_vendedor_po_uc'] || $rsVentaArchivo['ven_arc_comprador_po_uc']){

					$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
					$pdf->MultiCell(67, 0, ($rsVentaArchivo['ven_arc_vendedor_po_uc']) ? '('.$rsVentaArchivo['ven_arc_vendedor_po_uc'].')' : '', 0, 'C', false, 0);
					$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
					$pdf->MultiCell(67, 0, ($rsVentaArchivo['ven_arc_comprador_po_uc']) ? '('.$rsVentaArchivo['ven_arc_comprador_po_uc'].')' : '', 0, 'C', false, 0);
					$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);

				}

				if($rsVentaEmpresa){

					$tblVentaEmpresaSelloImagen = new Ventas_Ds_VentaEmpresaSelloImagen();

					$rsVentaEmpresaSelloImagen = $tblVentaEmpresaSelloImagen->getRowNuevo(['ven_emp_sell_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_sell_img_principal =' => 1, 'ven_emp_sell_img_estado !=' => 'Eliminado']);

					if($rsVentaEmpresaSelloImagen){

						$remainingSpace = $pdf->getPageHeight() - $pdf->GetY() - $pdf->getBreakMargin();

						if($remainingSpace < 30){

							$pdf->StartTransform();

							$pdf->Rotate(90, $pdf->GetX() + 60, ($pdf->getPageHeight() / 2) + 10);

							$pdf->SetAlpha(1);
							
							//$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), $pdf->GetX() + 60,($pdf->getPageHeight() / 2) - 70, 80, 30, '', '', 'L', false, 300, 'L', false, false, 0, false, false, 0.5);
							$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), $pdf->GetX() + 60 ,($pdf->getPageHeight() / 2) - 70, 70, 20, '', '', 'L', false, 300, 'L', false, false, 0, false, false, 0.5);


							$pdf->StopTransform();

						}else{

							$pdf->SetAlpha(1);

							//$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), '', '', 80, 30, '', '', 'L', false, 300, 'L', false, false, 0, false, false, false);
							$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), 22, '', 70, 20, '', '', '', false, 300, '', false, false, 0, false, false, false);

						}

					}
					
				}
			
			}
	
			if($rsVentaArchivo['ven_arc_idioma'] == 'Ingles'){
	
				$meses = ['January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo', 'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
						'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre', 'October' => 'Octubre', 'November' => 'Noviembre','December' => 'Diciembre'];
	
				$pdf = new TCPDFHarinaIngles(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false); // Nueva Class creado exclusivo para esta plantilla

				$pdf->empresa = $rsVentaArchivo['ven_arc__emp_id'];
				$pdf->titulo = $rsVentaArchivo['ven_arc_titulo'];
	
				$pdf->setPrintHeader(true);
				$pdf->setPrintFooter(true);
	
				$pdf->SetMargins(18, 35, 18);
				
				$pdf->AddPage('P', 'A4');
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
	
				$fechaArchivo = new DateTime($rsVentaArchivo['ven_arc_fecha_archivo']);
	
				$pdf->Cell(0, 0,$fechaArchivo->format('F d, Y'), 0, 1);
				
				$pdf->ln();
				
				$tbl = "<table><tbody><tr>";

				$tbl .='<td style="width: 220px;"><table><tbody><tr><td><b>SELLER:</b></td></tr>
						<tr><td><b>'.$rsVentaArchivo['ven_arc_vendedor_nombre'].'</b></td></tr>
						<tr><td>'.$rsVentaArchivo['ven_arc_vendedor_direccion'].'</td></tr>';

				if (!empty($rsVentaArchivo['ven_arc_vendedor_telefono'])) {
					
					$tbl .= "<tr><td>Tel: ".$rsVentaArchivo['ven_arc_vendedor_telefono']."</td></tr>";
				}
				
				$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_vendedor_tipo_identificacion'].": ".$rsVentaArchivo['ven_arc_vendedor_numero_identificacion']."</td></tr>
						<tr><td>e-mail: <a>".$rsVentaArchivo['ven_arc_vendedor_correo']."</a></td></tr>";

				if (!empty($rsVentaArchivo['ven_arc_vendedor_segundo_contacto']) || !empty($rsVentaArchivo['ven_arc_vendedor_segundo_correo'])) {
					
					$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_vendedor_segundo_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_vendedor_segundo_correo']."</a></td></tr>";
				}

				$tbl .='</tbody></table></td><td style="width: 30px;"></td><td style="width: 242px;"><table><tbody><tr><td><b>BUYER:</b></td></tr>
						<tr><td><b>'.$rsVentaArchivo['ven_arc_comprador_nombre'].'</b></td></tr>
						<tr><td>'.$rsVentaArchivo['ven_arc_comprador_direccion'].'</td></tr>';

				if (!empty($rsVentaArchivo['ven_arc_comprador_telefono'])) {
					
					$tbl .= "<tr><td>Tel: ".$rsVentaArchivo['ven_arc_comprador_telefono']."</td></tr>";
				}
				
				$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_comprador_tipo_identificacion'].": ".$rsVentaArchivo['ven_arc_comprador_numero_identificacion']."</td></tr>
						<tr><td>".$rsVentaArchivo['ven_arc_comprador_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_comprador_correo']."</a></td></tr>";

				if (!empty($rsVentaArchivo['ven_arc_comprador_segundo_contacto']) || !empty($rsVentaArchivo['ven_arc_comprador_segundo_correo'])) {
					
					$tbl .= "<tr><td>".$rsVentaArchivo['ven_arc_comprador_segundo_contacto']." / e-mail: <a>".$rsVentaArchivo['ven_arc_comprador_segundo_correo']."</a></td></tr>";
				}

				$tbl .= "</tbody></table></td></tr></tbody></table>";
	
				//$pdf->writeHTML($tbl, true, false, false, false, '');
				$pdf->writeHTMLCell(174, 0, $pdf->GetX(), $pdf->GetY(), $tbl, 0 , 1);
	
				$pdf->Cell(0,8,'',0, 1);
	
				$pdf->SetFillColor(214, 214, 214);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
	
				$pdf->Cell(34.8, 10,'Contract No.', 1, 0, 'C', true);
				$pdf->Cell(34.8, 10,'Port of Origin', 1, 0, 'C', true);
				$pdf->Cell(34.8, 10,'Port of Discharge', 1, 0, 'C', true);
				$pdf->MultiCell(34.8, 10,'Latest Date of Shipment', 1, 'C', true, 0);
				$pdf->Cell(34.8, 10,'Shipping Terms', 1, 1, 'C', true);

				$version = $rsVentaArchivo['ven_arc_v_id'] ? array_key_last(explode(',', $rsVentaArchivo['ven_arc_v_id'])) : false; // explode para separar por comas y array_key_last para obtener la última key + 1 = total de versiones

				if($version === false){
					
					$pdf->Cell(34.8, 10, $rsVentaArchivo['ven_arc_numero'], 1, 0, 'C', false);

				}else{

					$versionEstado = end(explode(',', $rsVentaArchivo['ven_arc_v_estado'])); // explode para separar por comas y end para obtener el último valor

					if($versionEstado == 'Registrado'){

						($version <= 0) ? $pdf->Cell(34.8, 10, $rsVentaArchivo['ven_arc_numero'], 1, 0, 'C', false) : $pdf->MultiCell(34.8, 10, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivo['ven_arc_numero'].'<br> (Rev '.$version.')'), 1, 'C', false, 0);

					}else{

						$pdf->MultiCell(34.8, 10, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivo['ven_arc_numero']. '<br> (Rev '.($version + 1).')' ), 1, 'C', false, 0);

					}

				}
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
				
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_origen'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_descarga'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(34.8,10,strtoupper((new DateTime($rsVentaArchivo['ven_arc_fecha_envio']))->format('F Y')), 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
	
				$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_arc_terminos'].' '. explode(',', $rsVentaArchivo['ven_arc_descarga'])[0], 1, 'C', 0, 1, '', '', true, 0, false, false, 10, 'M');
				
				$pdf->Cell(0,0,'',0, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
	
				$pdf->Cell(11, 10, 'No.', 1, 0, 'C', true);
				$pdf->Cell(91, 10, 'Product Description', 1, 0, 'C', true);
				$pdf->Cell(22, 10, 'Unit Price', 1, 0, 'C', true);
				// $pdf->MultiCell(22, 10, 'Unit Price', 1, 'C', true, 0);
				$pdf->Cell(25, 10, 'Quantity', 1, 0, 'C', true);
				$pdf->Cell(25, 10, 'Amount', 1, 1, 'C', true);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
	
	
				$tblVentaArchivoProducto = new Ventas_Ds_VentaArchivoProducto();
	
				$rsVentaArchivoProducto = ($tblVentaArchivoProducto->Listado(['archivo' => $rsVentaArchivo['ven_arc_id']],[]))['rs'];
	
				if(count($rsVentaArchivoProducto) <= 0){
	
					$texto = '<br><br><b>-------------------------------------,</b><br><em>------------------------,</em><br>------------- ------ --------------- -------------------- --------------- <br>';
					
					$titulo = $pdf->getStringHeight(91, '-------------------------------------');
					$meta = $pdf->getStringHeight(91, '------------------------');
					$description = $pdf->getStringHeight(91, '------------- ------ --------------- -------------------- ---------------');
				
					$pdf->cell(11, round(($titulo + $meta + $description) + 11), '1.', 1, 0, 'C', false);
					
					$pdf->writeHTMLCell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), round(($titulo + $meta + $description) + 11), '', '', $texto,1, 0, false, true, 'L', true);
					
					$pdf->MultiCell(22,round(($titulo + $meta + $description) + 11), '------ -----------', 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
					$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  1 : 0 ), '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, 1, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

					}

					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->cell(11, 0, '', 0, 0, 'C', false);
					$pdf->cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 0, '', 0, 0, 'C', false);

					if($rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
						$pdf->MultiCell(25,10, '------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

					}else{

						$pdf->cell(22, 0, '', 0, 0, 'C', false);
						$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

					}

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25, 10, '-------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');

					}
					
	
				}else{
	
					$totalMonto = 0;
					$totalCantidad = 0;

					$AlturafilaAnterior = 0;
					$CantidadFilaAnterior = 0;
					$MontoFilaAnterior = 0;
	
					foreach($rsVentaArchivoProducto as $key => $producto){

						if (!is_null($producto['ven_arc_prod_descripcion']) && !str_ends_with($producto['ven_arc_prod_descripcion'], '</p>')) {
                        
							$producto['ven_arc_prod_descripcion'] .= "</p>";

						}

						if (!is_null($producto['ven_arc_prod_descripcion']) && !str_starts_with($producto['ven_arc_prod_descripcion'], '<p>')) {
                        
							$producto['ven_arc_prod_descripcion'] = "<p>".$producto['ven_arc_prod_descripcion'];

						}

						if($producto['ven_arc_prod_ruma']){
								
							$producto['ven_arc_prod_descripcion'] .= '<p><strong>Ruma:</strong> '.$producto['ven_arc_prod_ruma'].'</p>';
						}

						$yInicial = $pdf->GetY();

						// Escribir HTML en un buffer (sin imprimir realmente)
						$pdf->startTransaction();
						$pdf->writeHTMLCell(91, 0, '', '', $producto['ven_arc_prod_descripcion'], 0, 1, false, true, '');
						$yFinal = $pdf->GetY();
						$pdf->rollbackTransaction(true); 
						
						$alturaEstimada = ceil($yFinal - $yInicial) + 5;

						$encajePdf = $pdf->getPageHeight() - $pdf->GetY() - $pdf->getBreakMargin();

						if($alturaEstimada < 0){

							$pdf->Cell(0,$encajePdf,'', 0, 1);
							$pdf->Cell(0,0,'', 0, 1);

							$yInicial = $pdf->GetY();

							// Escribir HTML en un buffer (sin imprimir realmente)
							$pdf->startTransaction();
							$pdf->writeHTMLCell(91, 0, '', '', $producto['ven_arc_prod_descripcion'], 0, 1, false, true, '');
							$yFinal = $pdf->GetY();
							$pdf->rollbackTransaction(true); 
							
							$alturaEstimada = ceil($yFinal - $yInicial) + 5;

						}
					
						$pdf->cell(11, $alturaEstimada, ($key + 1).'.', 1, 0, 'C', false);

						$pdf->MultiCell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), $alturaEstimada, $producto['ven_arc_prod_descripcion'] , 1, 'L', 0, 0, '', '', true, 0, true, true, $alturaEstimada, 'T');
						
						$pdf->MultiCell(22,$alturaEstimada, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_arc_prod_unidad_precio']. '<br>' . number_format($producto['ven_arc_prod_precio'], 2, '.', ',') . (($producto['ven_arc_prod_detalle_precio']) ? '<br>'.$producto['ven_arc_prod_detalle_precio'] : '') ) , 1, 'C', 0, 0, '', '', true, 0, false, false, $alturaEstimada, 'M');

						if($producto['ven_arc_prod_unir'] == 1 && $rsVentaArchivoProducto[$key + 1]['ven_arc_prod_unir'] == 1){

							$pdf->MultiCell(25,$alturaEstimada, '' , 0, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada, 'M');

							if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){
								
								$pdf->MultiCell(25,$alturaEstimada, '' , 0, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada, 'M');

							}
	
							$AlturafilaAnterior += $alturaEstimada;
							$CantidadFilaAnterior += $producto['ven_arc_prod_cantidad'];
							$MontoFilaAnterior += $producto['ven_arc_prod_monto'];

							
						}else{

							$pdf->SetXY(($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 167 : 142, $pdf->GetY() - ($AlturafilaAnterior)); // Ajustar para unificar filas
							
							$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], number_format(($producto['ven_arc_prod_cantidad'] + $CantidadFilaAnterior), 0, '.', ',') . ' ' . $producto['ven_arc_prod_unidad_cantidad'] . (($producto['ven_arc_prod_detalle_cantidad']) ? '<br>'.$producto['ven_arc_prod_detalle_cantidad'] : '') ) , 1, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');


							if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

								$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_arc_prod_unidad_monto']. '<br>' .  number_format(($producto['ven_arc_prod_monto'] + $MontoFilaAnterior), 2, '.', ',') . (($producto['ven_arc_prod_detalle_monto']) ? '<br>'.$producto['ven_arc_prod_detalle_monto'] : '') ) , 1, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');

							}

							//$pdf->SetXY($pdf->GetX(), $pdf->GetY() + ($AlturafilaAnterior) );

							$AlturafilaAnterior = 0;
							$CantidadFilaAnterior = 0;
							$MontoFilaAnterior = 0;

						}

						$totalMonto += $producto['ven_arc_prod_monto'];
						$totalCantidad += $producto['ven_arc_prod_cantidad'];
						$medidaUnidad = $producto['ven_arc_prod_unidad_cantidad'];
						
					}

					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->cell(11, 0, '', 0, 0, 'C', false);
					$pdf->cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 0, '', 0, 0, 'C', false);
		
					if(count($rsVentaArchivoProducto) > 1){
		
						$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
						$pdf->MultiCell(25,10, ($totalCantidad) ? number_format($totalCantidad, 0, '.', ',') . ' ' . $medidaUnidad : '----------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
		
					}else{

						if($rsVentaArchivo['ven_arc_monto_aprox_ignore']){

							$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
							$pdf->MultiCell(25,10, ($totalCantidad) ? number_format($totalCantidad, 0, '.', ',') . ' ' . $medidaUnidad : '----------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

						}else{

							$pdf->cell(22, 0, '', 0, 0, 'C', false);
							$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

						}
		
					}

					if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

						$pdf->MultiCell(25,10, ($totalMonto) ? number_format($totalMonto, 2, '.', ',') : '-----------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');

					}
	
				}
				
				$pdf->Cell(0, 0, '', 0, 1);
				
				if(!$rsVentaArchivo['ven_arc_direccion_recojo_ignore']){
	
					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->MultiCell(57, 0, "(*) Seller's warehouse located at:", 0, 'L', false, 0);
					
					$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
					
					$pdf->MultiCell(117, 0,($rsVentaArchivo['ven_arc_direccion_recojo']) ? $rsVentaArchivo['ven_arc_direccion_recojo'] : '----------------------------------------', 0, 'L', false, 1);
	
					$pdf->Cell(0, 0, '', 0, 1);
	
				}

				if(!$rsVentaArchivo['ven_arc_empaque_ignore']){
	
					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->MultiCell(41, 0, 'PACKING:', 0, 'L', false, 0);
					
					$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
					
					$pdf->MultiCell(133, 0,($rsVentaArchivo['ven_arc_empaque']) ? $rsVentaArchivo['ven_arc_empaque'] : '----------------------------------------', 0, 'L', false, 1);
	
					$pdf->Cell(0, 0, '', 0, 1);
	
				}

				if(!$rsVentaArchivo['ven_arc_calidad_peso_ignore']){
	
					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->MultiCell(41, 0, 'QUALITY & WEIGHT:', 0, 'L', false, 0);
					
					$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
					
					$pdf->MultiCell(133, 0,($rsVentaArchivo['ven_arc_calidad_peso']) ? $rsVentaArchivo['ven_arc_calidad_peso'] : '----------------------------------------', 0, 'L', false, 1);
	
					$pdf->Cell(0, 0, '', 0, 1);
	
				}

				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);

				$pdf->MultiCell(32, 0, 'PAYMENT TERMS:', 0, 'L', false, 0);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
				
				$pdf->MultiCell(142, 0, ($rsVentaArchivo['ven_arc_detalle']) ? $rsVentaArchivo['ven_arc_detalle'] : '---------------------------------------------------', 0, 'L', false, 1);

				$pdf->cell(0,0,'', 0, 1);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Bank Name:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_nombre_banco']) ? $rsVentaArchivo['ven_arc_nombre_banco'] : '------------------------------------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Bank Address:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_direccion_banco']) ? $rsVentaArchivo['ven_arc_direccion_banco'] : '---------------------------------------------, ---------, ------ -------. Tel: ----------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Swift Code:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_codigo_swift']) ? $rsVentaArchivo['ven_arc_codigo_swift'] : '-------------', 0, 'L', false, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Account Name:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_nombre_cuenta']) ? $rsVentaArchivo['ven_arc_nombre_cuenta'] :  '------------------------------------------------', 0, 'L', false, 1);
				
				$pdf->MultiCell(32, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(37, 0, 'Account Number:', 0, 'L', false, 0);
				$pdf->MultiCell(105, 0, ($rsVentaArchivo['ven_arc_numero_cuenta']) ? $rsVentaArchivo['ven_arc_numero_cuenta'] :  '---------------------------', 0, 'L', false, 1);

				if($rsVentaArchivo['ven_arc_pago_observacion']){

					$pdf->Cell(0,0,'', 0, 1);
	
					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->MultiCell(10, 0, '(**)', 0, '', false, 0);
					
					$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
					
					$pdf->MultiCell(0, 0, $rsVentaArchivo['ven_arc_pago_observacion'] , 0, 'L', false, 1);
	
				}
				
				$pdf->Cell(0,0,'', 0, 1);

				$pdf->MultiCell(32, 0, 'DOCUMENTS:', 0, 'L', false, 1);
				
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
	
				$pdf->Cell(0,0,'', 0, 1);
	
				$tblVentaArchivoDocumento = new Ventas_Ds_VentaArchivoDocumento();
	
				$rsVentaArchivoDocumento = $tblVentaArchivoDocumento->getAllNuevo(['ven_arc_doc__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_doc_estado !=' => 'Eliminado']);
	
				if(count($rsVentaArchivoDocumento) <= 0){
				
					$pdf->MultiCell(37, 0, '- ', 0, 'R', false, 0);
					$pdf->MultiCell(137, 0, '---------------------------------------', 0, 'L', false, 1);
	
				}else{
	
					foreach($rsVentaArchivoDocumento as $documento){
				
						$pdf->MultiCell(37, 0, '- ', 0, 'R', false, 0);
						$pdf->MultiCell(137, 0, $documento['ven_arc_doc_descripcion'] , 0, 'L', false, 1);
	
					}
	
				}
	
				if(!$rsVentaArchivo['ven_arc_documento_observacion_ignore']){

					$pdf->Cell(0, 0, '', 0, 1);
	
					$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
					$pdf->MultiCell(42, 0, '(*):', 0, 'R', false, 0);
					
					$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
					
					$pdf->MultiCell(132, 0,($rsVentaArchivo['ven_arc_documento_observacion']) ? $rsVentaArchivo['ven_arc_documento_observacion'] : '----------------------------------------', 0, 'L', false, 1);
	
				}

				$pdf->Cell(0, 0, '', 0, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
				
				$pdf->MultiCell(50, 0, 'ADDITIONAL CONDITIONS:', 0, 'L', false, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
				
				$pdf->Cell(0, 0, '', 0, 1);
	
				$tblVentaArchivoCondicionAdicional = new Ventas_Ds_VentaArchivoCondicionAdicional();
	
				$rsVentaArchivoCondicionAdicional = $tblVentaArchivoCondicionAdicional->getAllNuevo(['ven_arc_cond_adc__ven_arc_id =' => $rsVentaArchivo['ven_arc_id'], 'ven_arc_cond_adc_estado !=' => 'Eliminado']);
	
				if(count($rsVentaArchivoCondicionAdicional) <= 0){
				
					$pdf->MultiCell(12, 0, 'a)   ', 0, 'R', false, 0);
					$pdf->MultiCell(167, 0, '------------------------------------------------------------------------------------------------------', 0, 'L', false, 1);
	
				}else{
	
					foreach($rsVentaArchivoCondicionAdicional as $key => $condicionAdicional){
	
						$pdf->MultiCell(12, 0, chr(97 + $key).')   ', 0, 'R', false, 0);
						$pdf->MultiCell(167, 0, $condicionAdicional['ven_arc_cond_adc_descripcion'], 0, 'L', false, 1);
	
					}
	
				}

				$pdf->Cell(0, 0, '', 0, 1);
	
				$pdf->Cell(5, 0, '', 0, 0);
				$pdf->MultiCell(0, 0, 'This contract may be executed in two or more counterparts and will be effective when each party has executed at least one counterpart hereto.', 0, 'L', false, 1);

				$pdf->Cell(0, 25, '', 0, 1);
	
				$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);

				$tblVentaEmpresa = new Ventas_Ds_VentaEmpresa();

				$rsVentaEmpresa = $tblVentaEmpresa->getRow(['ven_emp_numero_identificacion' => $rsVentaArchivo['ven_arc_vendedor_numero_identificacion']]);

				if($rsVentaEmpresa){

					$tblVentaEmpresaFirmaImagen = new Ventas_Ds_VentaEmpresaFirmaImagen();

					$rsVentaEmpresaFirmaImagen = $tblVentaEmpresaFirmaImagen->getRowNuevo(['ven_emp_firm_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_firm_img_principal =' => 1, 'ven_emp_firm_img_estado !=' => 'Eliminado']);

					if($rsVentaEmpresaFirmaImagen){

						$pdf->SetAlpha(0.5);

						//$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaFirmaImagen['ven_emp_firm_img_temp']) , 25, $pdf->GetY() - 25, 60, 30, '', '', 'L', false, 300, '', false, false, 0, false, false, false);
						$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaFirmaImagen['ven_emp_firm_img_temp']), 25 , $pdf->GetY() - 25, 80, 30, '', '', 'L', false, 300, 'L', false, false, 0, false, false, 0.5);

						$pdf->SetAlpha(1);

					}
					
				}
	
				$pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'L', false, 0, '', $pdf->GetY() - 10 , true, 0, false, true, 0, 'B');
	
				$pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'R', false, 1, '', '', true, 0, false, true, 0, 'B');
				
				$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(67, 0, $rsVentaArchivo['ven_arc_vendedor_nombre'], 0, 'C', false, 0);
				$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
				$pdf->MultiCell(67, 0, $rsVentaArchivo['ven_arc_comprador_nombre'], 0, 'C', false, 0);
				$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);

				if($rsVentaArchivo['ven_arc_vendedor_po_uc'] || $rsVentaArchivo['ven_arc_comprador_po_uc']){

					$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
					$pdf->MultiCell(67, 0, ($rsVentaArchivo['ven_arc_vendedor_po_uc']) ? '('.$rsVentaArchivo['ven_arc_vendedor_po_uc'].')' : '', 0, 'C', false, 0);
					$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
					$pdf->MultiCell(67, 0, ($rsVentaArchivo['ven_arc_comprador_po_uc']) ? '('.$rsVentaArchivo['ven_arc_comprador_po_uc'].')' : '', 0, 'C', false, 0);
					$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);

				}

				if($rsVentaEmpresa){

					$tblVentaEmpresaSelloImagen = new Ventas_Ds_VentaEmpresaSelloImagen();

					$rsVentaEmpresaSelloImagen = $tblVentaEmpresaSelloImagen->getRowNuevo(['ven_emp_sell_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_sell_img_principal =' => 1, 'ven_emp_sell_img_estado !=' => 'Eliminado']);

					if($rsVentaEmpresaSelloImagen){

						$remainingSpace = $pdf->getPageHeight() - $pdf->GetY() - $pdf->getBreakMargin();

						if($remainingSpace < 30){

							$pdf->StartTransform();

							$pdf->Rotate(90, $pdf->GetX() + 60, ($pdf->getPageHeight() / 2) + 10);

							$pdf->SetAlpha(1);
							
							//$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), $pdf->GetX() + 60,($pdf->getPageHeight() / 2) - 70, 80, 30, '', '', 'L', false, 300, 'L', false, false, 0, false, false, 0.5);
							$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), $pdf->GetX() + 60,($pdf->getPageHeight() / 2) - 70, 70, 20, '', '', 'L', false, 300, 'L', false, false, 0, false, false, 0.5);


							$pdf->StopTransform();

						}else{

							$pdf->SetAlpha(1);

							//$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), '', '', 80, 30, '', '', 'L', false, 300, 'L', false, false, 0, false, false, false);
							$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaSelloImagen['ven_emp_sell_img_temp']), 22, '', 70, 20, '', '', '', false, 300, '', false, false, 0, false, false, false);

						}

					}
					
				}
			
			}

		}

		$tblVentaArchivoVersion = new Ventas_Ds_VentaArchivoVersion();

		if($versionEstado && $versionEstado === 'Registrado'){

            $rsVentaArchivoVersion = $tblVentaArchivoVersion->getRowNuevo(['ven_arc_v_id =' => end(explode(',', $rsVentaArchivo['ven_arc_v_id'])) ]);

            $pdf->Output(DATA_DIR . DS . $rsVentaArchivoVersion['ven_arc_v_directorio'] , 'F');

		    return $rsVentaArchivoVersion['ven_arc_v_directorio'];

        }

		$directorio =  'ventas'. DS . 'archivo' . DS . strtolower($rsVentaArchivo['ven_arc_tipo']) . DS . strtolower($rsVentaArchivo['ven_arc_tipo']) .'_'.$rsVentaArchivo['ven_arc_id'].'_'.(new DateTime('now'))->format('Ymd_His').'.pdf';

        $pdf->Output(DATA_DIR . DS . $directorio , 'F');

        if(file_exists(DATA_DIR . DS . $directorio)){

            $tblVentaArchivoVersion->insert([
				'ven_arc_v__ven_arc_id'	=> $rsVentaArchivo['ven_arc_id'],
				'ven_arc_v_orden'		=> ($version === false) ? 0 : $version + 1,
				'ven_arc_v_nombre'		=> $rsVentaArchivo['ven_arc_tipo'].'-'.$rsVentaArchivo['ven_arc_numero'],
				'ven_arc_v_extension'	=> 'pdf',
				'ven_arc_v_directorio'	=> $directorio,
			]);

            return $directorio;

        }

        return 'Error de directorio';


    }
}
