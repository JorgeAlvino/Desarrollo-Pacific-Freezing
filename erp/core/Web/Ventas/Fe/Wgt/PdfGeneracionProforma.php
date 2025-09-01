<?php

class Ventas_Fe_Wgt_PdfGeneracionProforma
{
	 
    public function render($id = '')
    {

		if($id == ''){
			exit();
		}

		$tblVentaProforma = new Ventas_Ds_VentaProforma();

		$rsVentaProforma = $tblVentaProforma->getRow(['ven_prof_id' => $id]);

		if(!$rsVentaProforma){
			exit();
		}

		if($rsVentaProforma['ven_prof_idioma'] == 'Español'){

			$meses = ['January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo', 'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
					'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre', 'October' => 'Octubre', 'November' => 'Noviembre','December' => 'Diciembre'];

			$pdf = new TCPDFProformaEspañol(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false); // Nueva Class creado exclusivo para esta plantilla

			$pdf->setPrintHeader(true);
			$pdf->setPrintFooter(true);

			$pdf->SetMargins(18, 35, 18);
			
			$pdf->AddPage('P', 'A4');
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

			$fechaProforma = new DateTime($rsVentaProforma['ven_prof_fecha_proforma']);

			$pdf->Cell(0, 0,$meses[$fechaProforma->format('F')].' '.$fechaProforma->format('d, Y'), 0, 1);
			
			$pdf->ln();

			$tbl =
			"<table>
				<tbody>
					<tr>
						<td>
							<table>
								<tbody>
									<tr>
										<td><b>COMPRADOR:</b></td>
									</tr>
									<tr>
										<td><b>".$rsVentaProforma['ven_prof_comprador_nombre']."</b></td>
									</tr>
									<tr>
										<td>".$rsVentaProforma['ven_prof_comprador_direccion']."</td>
									</tr>
									<tr>
										<td>Tel: ".$rsVentaProforma['ven_prof_comprador_telefono']." Fax: ".$rsVentaProforma['ven_prof_comprador_fax']."</td>
									</tr>
									<tr>
										<td>E-mail: ".$rsVentaProforma['ven_prof_comprador_correo']."</td>
									</tr>
								</tbody>
							</table>
						</td>
						<td>
							
						</td>
					</tr>
					
				</tbody>
			</table>";

			$pdf->writeHTMLCell(174, 0, $pdf->GetX(), $pdf->GetY(), $tbl, 0 , 1);

			$pdf->Cell(0,0,'',0, 1);
			
			$pdf->SetFillColor(214, 214, 214);
			
			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
			
			$pdf->Cell(34.8, 10,'N° Proforma', 1, 0, 'C', true);
			$pdf->Cell(34.8, 10,'Puerto de Origen', 1, 0, 'C', true);
			$pdf->Cell(34.8, 10,'Puerto de Descarga', 1, 0, 'C', true);
			$pdf->MultiCell(34.8, 10,'Ultima Fecha de Envio', 1, 'C', true, 0);
			$pdf->MultiCell(34.8, 10,'Condiciones de Envio', 1, 'C', true, 1);
			
			$pdf->Cell(34.8, 10, $rsVentaProforma['ven_prof_numero'], 1, 0, 'C', false);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
			
			$pdf->MultiCell(34.8,10, $rsVentaProforma['ven_prof_origen'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
			$pdf->MultiCell(34.8,10, $rsVentaProforma['ven_prof_descarga'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
			$pdf->MultiCell(34.8,10,strtoupper((new DateTime($rsVentaProforma['ven_prof_fecha_envio']))->format('d-M-Y')), 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
			$pdf->MultiCell(34.8,10, $rsVentaProforma['ven_prof_terminos'], 1, 'C', 0, 1, '', '', true, 0, false, false, 10, 'M');

			$pdf->Cell(0,0, '', 0, 1);
			
			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
			
			$pdf->Cell(11, 10, 'No.', 1, 0, 'C', true);
			$pdf->Cell(91, 10, 'Descripción del Producto', 1, 0, 'C', true);
			$pdf->MultiCell(22, 10, 'Precio Unitario', 1, 'C', true, 0);
			$pdf->MultiCell(25, 10, 'Cantidad Aproximada', 1, 'C', true, 0);
			$pdf->MultiCell(25, 10, 'Monto Aproximada', 1, 'C', true, 1);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente


			$tblVentaProformaProducto = new Ventas_Ds_VentaProformaProducto();

			$rsVentaProformaProducto = $tblVentaProformaProducto->getAllNuevo(['ven_prof_prod__ven_prof_id =' => $rsVentaProforma['ven_prof_id'], 'ven_prof_prod_estado !=' => 'Eliminado']);

			if(count($rsVentaProformaProducto) <= 0){

				$texto = '<br><br><b>-------------------------------------,</b><br><em>------------------------,</em><br>------------- ------ --------------- -------------------- --------------- <br>';
				
				$titulo = $pdf->getStringHeight(91, '-------------------------------------,');
				$meta = $pdf->getStringHeight(91, '------------------------,');
				$description = $pdf->getStringHeight(91, '------------- ------ --------------- -------------------- ---------------');
			
				$pdf->cell(11, round(($titulo + $meta + $description) + 11), '1.', 1, 0, 'C', false);
				
				$pdf->writeHTMLCell(91, round(($titulo + $meta + $description) + 11), '', '', $texto,1, 0, false, true, 'L', true);
				
				$pdf->MultiCell(22,round(($titulo + $meta + $description) + 11), '------ -----------', 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
				$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
				$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, 1, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

			}else{

				$totalMonto = 0;
				$totalCantidad = 0;

				foreach($rsVentaProformaProducto as $key => $producto){

					$texto = '<br><br><b>'.$producto['ven_prof_prod_titulo'].',</b><br><em>'.$producto['ven_prof_prod_nombre'].',</em><br>'.$producto['ven_prof_prod_descripcion'].'<br>';
					
					$titulo = $pdf->getStringHeight(91, $producto['ven_prof_prod_titulo'].',');
					$meta = $pdf->getStringHeight(91, $producto['ven_prof_prod_nombre'].',');
					$description = $pdf->getStringHeight(91, $producto['ven_prof_prod_descripcion']);
				
					$pdf->cell(11, round(($titulo + $meta + $description) + 11), ($key + 1).'.', 1, 0, 'C', false);
					
					$pdf->writeHTMLCell(91, round(($titulo + $meta + $description) + 11), '', '', $texto,1, 0, false, true, 'L', true);

					$pdf->MultiCell(22,round(($titulo + $meta + $description) + 11), preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_prof_prod_unidad_precio']. '<br>' . number_format($producto['ven_prof_prod_precio'], 2, '.', ',') . (($producto['ven_prof_prod_detalle_precio']) ? '<br>'.$producto['ven_prof_prod_detalle_precio'] : '') ) , 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
					$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_prof_prod_unidad_cantidad']. '<br>' . $producto['ven_prof_prod_cantidad'] . (($producto['ven_prof_prod_detalle_cantidad']) ? '<br>'.$producto['ven_prof_prod_detalle_cantidad'] : '') ) , 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
					$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_prof_prod_unidad_monto']. '<br>' . number_format($producto['ven_prof_prod_monto'], 2, '.', ',') . (($producto['ven_prof_prod_detalle_monto']) ? '<br>'.$producto['ven_prof_prod_detalle_monto'] : '') ) , 1, 'C', 0, 1, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

					$totalCantidad += $producto['ven_prof_prod_cantidad'];
					$totalMonto += $producto['ven_prof_prod_monto'];
					
				}

			}
			
			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
			
			$pdf->cell(11, 0, '', 0, 0, 'C', false);
			$pdf->cell(91, 0, '', 0, 0, 'C', false);

			if(count($rsVentaProformaProducto) > 1){

				$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(25,10, ($totalCantidad) ? $totalCantidad : '----------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

			}else{

				$pdf->cell(22, 0, '', 0, 0, 'C', false);
				$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

			}

			$pdf->MultiCell(25,10, ($totalMonto) ? number_format($totalMonto, 2, '.', ',') : '-----------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');
			
			$pdf->Cell(0,0,'', 0, 1);
			
			$pdf->MultiCell(41, 0, 'CONDICIONES DE PAGO:', 0, 'L', false, 0);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
			
			$pdf->MultiCell(133, 0, ($rsVentaProforma['ven_prof_detalle']) ? $rsVentaProforma['ven_prof_detalle'] : '---------------------------------------------------', 0, 'L', false, 1);
			
			$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
			$pdf->MultiCell(37, 0, 'Nombre del Banco:', 0, 'L', false, 0);
			$pdf->MultiCell(96, 0, ($rsVentaProforma['ven_prof_nombre_banco']) ? $rsVentaProforma['ven_prof_nombre_banco'] : '------------------------------------------', 0, 'L', false, 1);
			
			$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
			$pdf->MultiCell(37, 0, 'Dirección del Banco:', 0, 'L', false, 0);
			$pdf->MultiCell(96, 0, ($rsVentaProforma['ven_prof_direccion_banco']) ? $rsVentaProforma['ven_prof_direccion_banco'] : '---------------------------------------------, ---------, ------ -------. Tel: ----------------', 0, 'L', false, 1);
			
			$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
			$pdf->MultiCell(37, 0, 'Código SWIFT:', 0, 'L', false, 0);
			$pdf->MultiCell(96, 0, ($rsVentaProforma['ven_prof_codigo_swift']) ? $rsVentaProforma['ven_prof_codigo_swift'] : '-------------', 0, 'L', false, 1);
			
			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
			
			$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
			$pdf->MultiCell(37, 0, 'Nombre de la Cuenta:', 0, 'L', false, 0);
			$pdf->MultiCell(96, 0, ($rsVentaProforma['ven_prof_nombre_cuenta']) ? $rsVentaProforma['ven_prof_nombre_cuenta'] :  '------------------------------------------------', 0, 'L', false, 1);
			
			$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
			$pdf->MultiCell(37, 0, 'Número de Cuenta:', 0, 'L', false, 0);
			$pdf->MultiCell(96, 0, ($rsVentaProforma['ven_prof_numero_cuenta']) ? $rsVentaProforma['ven_prof_numero_cuenta'] :  '---------------------------', 0, 'L', false, 1);
			
			$pdf->ln();
			$pdf->ln();

			$pdf->StartTransform();

			$pdf->Rotate(90, $pdf->GetX() + 15, $pdf->GetY() + 30);
			
			$pdf->Image(DATA_DIR . DS .'tmp/imagen_sello.jpeg', $pdf->GetX(), $pdf->GetY(), 60, 20, '', '', 'L', false, 300, 'L', false, false, 0, false, false, false);

			$pdf->StopTransform();
			
			$pdf->MultiCell(41, 0, 'DOCUMENTOS:', 0, 'L', false, 0);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);

			$pdf->MultiCell(133, 0, 'El Vendedor deberá presentar para la negociación los siguientes documentos originales:', 0, 'L', false, 1);

			$pdf->ln();

			$tblVentaProformaDocumento = new Ventas_Ds_VentaProformaDocumento();

			$rsVentaProformaDocumento = $tblVentaProformaDocumento->getAllNuevo(['ven_prof_doc__ven_prof_id =' => $rsVentaProforma['ven_prof_id'], 'ven_prof_doc_estado !=' => 'Eliminado']);

			if(count($rsVentaProformaDocumento) <= 0){
			
				$pdf->MultiCell(45, 0, '- ', 0, 'R', false, 0);
				$pdf->MultiCell(129, 0, '---------------------------------------', 0, 'L', false, 1);

			}else{

				foreach($rsVentaProformaDocumento as $documento){
			
					$pdf->MultiCell(45, 0, '- ', 0, 'R', false, 0);
					$pdf->MultiCell(129, 0, $documento['ven_prof_doc_descripcion'] , 0, 'L', false, 1);

				}

			}
			
			$pdf->ln();
			$pdf->ln();

			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
			
			$pdf->MultiCell(0, 0, 'CONDICIONES ADICIONALES:', 0, 'L', false, 1);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);

			$pdf->ln();

			$tblVentaProformaCondicionAdicional = new Ventas_Ds_VentaProformaCondicionAdicional();

			$rsVentaProformaCondicionAdicional = $tblVentaProformaCondicionAdicional->getAllNuevo(['ven_prof_cond_adc__ven_prof_id =' => $rsVentaProforma['ven_prof_id'], 'ven_prof_cond_adc_estado !=' => 'Eliminado']);

			if(count($rsVentaProformaCondicionAdicional) <= 0){
			
				$pdf->MultiCell(41, 0, '- ', 0, 'R', false, 0);
				$pdf->MultiCell(133, 0, '-------------------------------------------------------------------------------', 0, 'L', false, 1);

			}else{

				foreach($rsVentaProformaCondicionAdicional as $condicionAdicional){
			
					$pdf->MultiCell(41, 0, '- ', 0, 'R', false, 0);
					$pdf->MultiCell(133, 0,$condicionAdicional['ven_prof_cond_adc_descripcion'] , 0, 'L', false, 1);

				}

			}

			$pdf->ln();

			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);

			$pdf->Image(DATA_DIR . DS .'tmp/imagen_firma.png', 25, $pdf->GetY() - 20, 60, 30, 'PNG', '', 'L', false, 300, '', false, false, 0, false, false, false);

			$pdf->MultiCell(87, 20, '_______________________________________________________', 0, 'L', false, 0, '', '', true, 0, false, true, 20, 'B');

			$pdf->Image(DATA_DIR . DS .'tmp/imagen_firma.png', 123, $pdf->GetY(), 60, 30, 'PNG', '', 'R', false, 300, '', false, false, 0, false, false, false);

			$pdf->MultiCell(87, 20, '_______________________________________________________', 0, 'R', false, 1, '', '', true, 0, false, true, 20, 'B');

			
			$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
			$pdf->MultiCell(67, 0, $rsVentaProforma['ven_prof_vendedor_nombre'], 0, 'C', false, 0);
			$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
			$pdf->MultiCell(67, 0, $rsVentaProforma['ven_prof_comprador_nombre'], 0, 'C', false, 0);
			$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);
		
		}


		if($rsVentaProforma['ven_prof_idioma'] == 'Ingles'){

			$meses = ['January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo', 'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
					'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre', 'October' => 'Octubre', 'November' => 'Noviembre','December' => 'Diciembre'];

			$pdf = new TCPDFProformaIngles(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false); // Nueva Class creado exclusivo para esta plantilla

			$pdf->setPrintHeader(true);
			$pdf->setPrintFooter(true);

			$pdf->SetMargins(18, 35, 18);
			
			$pdf->AddPage('P', 'A4');
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

			$fechaProforma = new DateTime($rsVentaProforma['ven_prof_fecha_proforma']);

			$pdf->Cell(0, 0,$fechaProforma->format('F').' '.$fechaProforma->format('d, Y'), 0, 1);
			
			$pdf->ln();
			
			$tbl =
			"<table>
				<tbody>
					<tr>
						<td>
							<table>
								<tbody>
									<tr>
										<td><b>BUYER:</b></td>
									</tr>
									<tr>
										<td><b>".$rsVentaProforma['ven_prof_comprador_nombre']."</b></td>
									</tr>
									<tr>
										<td>".$rsVentaProforma['ven_prof_comprador_direccion']."</td>
									</tr>
									<tr>
										<td>Tel: ".$rsVentaProforma['ven_prof_comprador_telefono']." Fax: ".$rsVentaProforma['ven_prof_comprador_fax']."</td>
									</tr>
									<tr>
										<td>E-mail: ".$rsVentaProforma['ven_prof_comprador_correo']."</td>
									</tr>
								</tbody>
							</table>
						</td>
						<td>
							
						</td>
					</tr>
					
				</tbody>
			</table>";

			$pdf->writeHTMLCell(174, 0, $pdf->GetX(), $pdf->GetY(), $tbl, 0 , 1);

			$pdf->Cell(0,0,'',0, 1);
			
			$pdf->SetFillColor(214, 214, 214);
			
			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
			
			$pdf->Cell(34.8, 10,'Contract No.', 1, 0, 'C', true);
			$pdf->Cell(34.8, 10,'Port of Origin', 1, 0, 'C', true);
			$pdf->Cell(34.8, 10,'Port of Discharge', 1, 0, 'C', true);
			$pdf->MultiCell(34.8, 10,'Latest Date of Shipment', 1, 'C', true, 0);
			$pdf->Cell(34.8, 10,'Shipping Terms', 1, 1, 'C', true);
			
			$pdf->Cell(34.8, 10, $rsVentaProforma['ven_prof_numero'], 1, 0, 'C', false);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
			
			$pdf->MultiCell(34.8,10, $rsVentaProforma['ven_prof_origen'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
			$pdf->MultiCell(34.8,10, $rsVentaProforma['ven_prof_descarga'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
			$pdf->MultiCell(34.8,10,strtoupper((new DateTime($rsVentaProforma['ven_prof_fecha_envio']))->format('d-M-Y')), 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
			$pdf->MultiCell(34.8,10, $rsVentaProforma['ven_prof_terminos'], 1, 'C', 0, 1, '', '', true, 0, false, false, 10, 'M');
			
			$pdf->ln();
			
			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
			
			$pdf->Cell(11, 10, 'No.', 1, 0, 'C', true);
			$pdf->Cell(91, 10, 'Product Description', 1, 0, 'C', true);
			$pdf->Cell(22, 10, 'Unit Price', 1, 0, 'C', true);
			// $pdf->MultiCell(22, 10, 'Unit Price', 1, 'C', true, 0);
			$pdf->MultiCell(25, 10, 'Approx. Quantity', 1, 'C', true, 0);
			$pdf->MultiCell(25, 10, 'Approx. Amount', 1, 'C', true, 1);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente


			$tblVentaProformaProducto = new Ventas_Ds_VentaProformaProducto();

			$rsVentaProformaProducto = $tblVentaProformaProducto->getAllNuevo(['ven_prof_prod__ven_prof_id =' => $rsVentaProforma['ven_prof_id'], 'ven_prof_prod_estado !=' => 'Eliminado']);

			if(count($rsVentaProformaProducto) <= 0){

				$texto = '<br><br><b>-------------------------------------,</b><br><em>------------------------,</em><br>------------- ------ --------------- -------------------- --------------- <br>';
				
				$titulo = $pdf->getStringHeight(91, '-------------------------------------,');
				$meta = $pdf->getStringHeight(91, '------------------------,');
				$description = $pdf->getStringHeight(91, '------------- ------ --------------- -------------------- ---------------');
			
				$pdf->cell(11, round(($titulo + $meta + $description) + 11), '1.', 1, 0, 'C', false);
				
				$pdf->writeHTMLCell(91, round(($titulo + $meta + $description) + 11), '', '', $texto,1, 0, false, true, 'L', true);
				
				$pdf->MultiCell(22,round(($titulo + $meta + $description) + 11), '------ -----------', 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
				$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
				$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, 1, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

			}else{

				$totalMonto = 0;
				$totalCantidad = 0;

				foreach($rsVentaProformaProducto as $key => $producto){

					$texto = '<br><br><b>'.$producto['ven_prof_prod_titulo'].',</b><br><em>'.$producto['ven_prof_prod_nombre'].',</em><br>'.$producto['ven_prof_prod_descripcion'].'<br>';
					
					$titulo = $pdf->getStringHeight(91, $producto['ven_prof_prod_titulo'].',');
					$meta = $pdf->getStringHeight(91, $producto['ven_prof_prod_nombre'].',');
					$description = $pdf->getStringHeight(91, $producto['ven_prof_prod_descripcion']);
				
					$pdf->cell(11, round(($titulo + $meta + $description) + 11), ($key + 1).'.', 1, 0, 'C', false);
					
					$pdf->writeHTMLCell(91, round(($titulo + $meta + $description) + 11), '', '', $texto,1, 0, false, true, 'L', true);

					$pdf->MultiCell(22,round(($titulo + $meta + $description) + 11), preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_prof_prod_unidad_precio']. '<br>' . number_format($producto['ven_prof_prod_precio'], 2, '.', ',') . (($producto['ven_prof_prod_detalle_precio']) ? '<br>'.$producto['ven_prof_prod_detalle_precio'] : '') ) , 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
					$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_prof_prod_unidad_cantidad']. '<br>' . $producto['ven_prof_prod_cantidad'] . (($producto['ven_prof_prod_detalle_cantidad']) ? '<br>'.$producto['ven_prof_prod_detalle_cantidad'] : '') ) , 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
					$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $producto['ven_prof_prod_unidad_monto']. '<br>' . number_format($producto['ven_prof_prod_monto'], 2, '.', ',') . (($producto['ven_prof_prod_detalle_monto']) ? '<br>'.$producto['ven_prof_prod_detalle_monto'] : '') ) , 1, 'C', 0, 1, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');

					$totalCantidad += $producto['ven_prof_prod_cantidad'];
					$totalMonto += $producto['ven_prof_prod_monto'];
					
				}

			}
			
			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
			
			$pdf->cell(11, 0, '', 0, 0, 'C', false);
			$pdf->cell(91, 0, '', 0, 0, 'C', false);

			if(count($rsVentaProformaProducto) > 1){

				$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(25,10, ($totalCantidad) ? $totalCantidad : '----------------', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

			}else{

				$pdf->cell(22, 0, '', 0, 0, 'C', false);
				$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');

			}

			$pdf->MultiCell(25,10, ($totalMonto) ? number_format($totalMonto, 2, '.', ',') : '-----------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');
			
			$pdf->ln();
			
			$pdf->MultiCell(40, 0, 'PAYMENT TERMS:', 0, 'L', false, 0);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
			
			$pdf->MultiCell(134, 0, ($rsVentaProforma['ven_prof_detalle']) ? $rsVentaProforma['ven_prof_detalle'] : '---------------------------------------------------', 0, 'L', false, 1);
			
			$pdf->MultiCell(40, 0, '', 0, 'C', false, 0);
			$pdf->MultiCell(37, 0, 'Bank Name:', 0, 'L', false, 0);
			$pdf->MultiCell(97, 0, ($rsVentaProforma['ven_prof_nombre_banco']) ? $rsVentaProforma['ven_prof_nombre_banco'] : '------------------------------------------', 0, 'L', false, 1);
			
			$pdf->MultiCell(40, 0, '', 0, 'C', false, 0);
			$pdf->MultiCell(37, 0, 'Bank Address:', 0, 'L', false, 0);
			$pdf->MultiCell(97, 0, ($rsVentaProforma['ven_prof_direccion_banco']) ? $rsVentaProforma['ven_prof_direccion_banco'] : '---------------------------------------------, ---------, ------ -------. Tel: ----------------', 0, 'L', false, 1);
			
			$pdf->MultiCell(40, 0, '', 0, 'C', false, 0);
			$pdf->MultiCell(37, 0, 'Swift Code:', 0, 'L', false, 0);
			$pdf->MultiCell(97, 0, ($rsVentaProforma['ven_prof_codigo_swift']) ? $rsVentaProforma['ven_prof_codigo_swift'] : '-------------', 0, 'L', false, 1);
			
			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
			
			$pdf->MultiCell(40, 0, '', 0, 'C', false, 0);
			$pdf->MultiCell(37, 0, 'Account Name:', 0, 'L', false, 0);
			$pdf->MultiCell(97, 0, ($rsVentaProforma['ven_prof_nombre_cuenta']) ? $rsVentaProforma['ven_prof_nombre_cuenta'] :  '------------------------------------------------', 0, 'L', false, 1);
			
			$pdf->MultiCell(40, 0, '', 0, 'C', false, 0);
			$pdf->MultiCell(37, 0, 'Account Number:', 0, 'L', false, 0);
			$pdf->MultiCell(97, 0, ($rsVentaProforma['ven_prof_numero_cuenta']) ? $rsVentaProforma['ven_prof_numero_cuenta'] :  '---------------------------', 0, 'L', false, 1);
			
			$pdf->ln();
			$pdf->ln();

			$pdf->StartTransform();

			$pdf->Rotate(90, $pdf->GetX() + 15, $pdf->GetY() + 30);
			
			$pdf->Image(DATA_DIR . DS .'tmp/imagen_sello.jpeg', $pdf->GetX(), $pdf->GetY(), 60, 20, '', '', 'L', false, 300, 'L', false, false, 0, false, false, false);

			$pdf->StopTransform();
			
			$pdf->MultiCell(40, 0, 'DOCUMENTS:', 0, 'L', false, 0);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);

			$pdf->MultiCell(134, 0, 'The Seller shall present for negotiation the following original documents:', 0, 'L', false, 1);

			$pdf->ln();

			$tblVentaProformaDocumento = new Ventas_Ds_VentaProformaDocumento();

			$rsVentaProformaDocumento = $tblVentaProformaDocumento->getAllNuevo(['ven_prof_doc__ven_prof_id =' => $rsVentaProforma['ven_prof_id'], 'ven_prof_doc_estado !=' => 'Eliminado']);

			if(count($rsVentaProformaDocumento) <= 0){
			
				$pdf->MultiCell(45, 0, '- ', 0, 'R', false, 0);
				$pdf->MultiCell(129, 0, '---------------------------------------', 0, 'L', false, 1);

			}else{

				foreach($rsVentaProformaDocumento as $documento){
			
					$pdf->MultiCell(45, 0, '- ', 0, 'R', false, 0);
					$pdf->MultiCell(129, 0,$documento['ven_prof_doc_descripcion'] , 0, 'L', false, 1);

				}

			}
			
			$pdf->ln();
			$pdf->ln();

			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
			
			$pdf->MultiCell(0, 0, 'ADDITIONAL CONDITIONS:', 0, 'L', false, 1);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);

			$pdf->ln();

			$tblVentaProformaCondicionAdicional = new Ventas_Ds_VentaProformaCondicionAdicional();

			$rsVentaProformaCondicionAdicional = $tblVentaProformaCondicionAdicional->getAllNuevo(['ven_prof_cond_adc__ven_prof_id =' => $rsVentaProforma['ven_prof_id'], 'ven_prof_cond_adc_estado !=' => 'Eliminado']);

			if(count($rsVentaProformaCondicionAdicional) <= 0){
			
				$pdf->MultiCell(40, 0, '- ', 0, 'R', false, 0);
				$pdf->MultiCell(134, 0, '-------------------------------------------------------------------------------', 0, 'L', false, 1);

			}else{

				foreach($rsVentaProformaCondicionAdicional as $condicionAdicional){
			
					$pdf->MultiCell(40, 0, '- ', 0, 'R', false, 0);
					$pdf->MultiCell(134, 0,$condicionAdicional['ven_prof_cond_adc_descripcion'] , 0, 'L', false, 1);

				}

			}

			$pdf->ln();

			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);

			$pdf->Image(DATA_DIR . DS .'tmp/imagen_firma.png', 25, $pdf->GetY() - 20, 60, 30, 'PNG', '', 'L', false, 300, '', false, false, 0, false, false, false);

			$pdf->MultiCell(87, 20, '_______________________________________________________', 0, 'L', false, 0, '', '', true, 0, false, true, 20, 'B');

			$pdf->Image(DATA_DIR . DS .'tmp/imagen_firma.png', 123, $pdf->GetY(), 60, 30, 'PNG', '', 'R', false, 300, '', false, false, 0, false, false, false);

			$pdf->MultiCell(87, 20, '_______________________________________________________', 0, 'R', false, 1, '', '', true, 0, false, true, 20, 'B');
			
			$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
			$pdf->MultiCell(67, 0, $rsVentaProforma['ven_prof_vendedor_nombre'], 0, 'C', false, 0);
			$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
			$pdf->MultiCell(67, 0, $rsVentaProforma['ven_prof_comprador_nombre'], 0, 'C', false, 0);
			$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);
			
		}

		$outPut = ($rsVentaProforma['ven_prof_archivo_pdf']) ? $rsVentaProforma['ven_prof_archivo_pdf'] : 'proforma_'.$rsVentaProforma['ven_prof_id'].'_'.(new DateTime('now'))->format('Ymd_His').'.pdf';

		$pdf->Output(DATA_DIR . DS . 'ventas' . DS . $outPut , 'F');

		$tblVentaProforma->update(['ven_prof_archivo_pdf' => $outPut], ['conditions' => 'ven_prof_id = ?', 'bind' => [$rsVentaProforma['ven_prof_id']]]);

		return $outPut;
    }
}
