<?php

class Ventas_Fe_Wgt_PdfPlantillaContratoIngles
{
	 
    public function render()
    {

    	$pdf = new TCPDFContratoIngles(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false); // Nueva Class creado exclusivo para esta plantilla

    	$pdf->setPrintHeader(true);
    	$pdf->setPrintFooter(true);
    	
    	// Asignar márgenes: Izquierdo=15mm, Superior=20mm, Derecho=15mm
    	$pdf->SetMargins(18, 35, 18);

		// $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
		// $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
		// $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
		
		$pdf->AddPage('P', 'A4');
    	
    	// Cell Parametros : Cell($w, $h, $txt, $border, $ln, $align, $fill, $link, $stretch, $ignore_min_height, $calign, $valign);
    	// $w-> Ancho de la celda
    	// $h-> Altura de la celda
    	// $txt-> texto ingresado a la celda
    	// $border-> border de la celda : 0( sin borders), 1(borde completo), L,R,T,B(border perzonalidados)
    	// $ln-> salto de linea: 0: continua derecha, 1: mueve cursos siguiente linea, 2: elemento abajo
    	// $align->alineacion de la celda: L (izquierda), C (centro), R (derecha)
    	// $fill->rellenar la celda del fondo: true:rellena de color activo, false: no rellena
    	// $link->hipervinculo
    	// $stretch->estiramiento de la celda: 	0: Sin estiramiento. 1: Forzar ajuste horizontal si el texto no cabe. 2: Ajustar la escala horizontal. 3: Ajustar el espaciado entre caracteres.
    	// $ignore_min_height-> ignorar altura minima establecida: true : ignora, false: no ignora
    	// $calign -> Alineacion de caracteres en la celda: 'T': Alineación superior. 'M': Alineación media. 'B': Alineación inferior. 'A': Alineación de la fuente.
    	// $valign-> Alineacion vertical:	'T': Alineación superior. 'M': Alineación media (centrado vertical).'B': Alineación inferior.
    	
    	//$pdf->Cell(150, 30, 'SALES CONTRACT', 0, 'C', 'M');
    	// $pdf->setFont($font_family='constantia',$font_variant='B',$font_size=18); // Fuente agregada manualmente
    	
    	// $pdf->writeHTMLCell(134, 15, '', '', '<div style="letter-spacing: 5px;"><br>CONTRATO DE VENTA</div>',0, 0, false, true, 'L', true);
    	
    	
    	// $pdf->Cell(40, 25, '', 0, 1 ,'C', 0, 0);
    	// $pdf->Image('img/empresas/new_freezing.png', 163, 10, 30, 20, 'PNG', '', '', false, 300, '', false, false, 0, false, false, false);
    	
    	$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
    	
    	//$pdf->Cell(0, 0, 'February 06, 2023', 0, 1);

    	$pdf->Cell(0, 0, '------ --, ----', 0, 1);
		
    	$pdf->ln();
    	
    	$tbl = <<<EOD
    	<table>
			<tbody>
				<tr>
					<td>
						<table>
							<tbody>
								<tr>
									<td><b>SELLER:</b></td>
								</tr>
								<tr>
									<td><b>-------------------------------</b></td>
								</tr>
								<tr>
									<td>-------------------, ------, -----</td>
								</tr>
								<tr>
									<td>Tel: -------------</td>
								</tr>
								<tr>
									<td>E-mail: --------------------------</td>
								</tr>
							</tbody>
						</table>
					</td>
					<td>
						<table>
							<tbody>
								<tr>
									<td><b>BUYER:</b></td>
								</tr>
								<tr>
									<td><b>---------------------------</b></td>
								</tr>
								<tr>
									<td>-------------------, ------, -----</td>
								</tr>
								<tr>
									<td>Tel: --------------</td>
								</tr>
								<tr>
									<td>E-mail: --------------------------</td>
								</tr>
							</tbody>
						</table>
					</td>
				</tr>
				
			</tbody>
		</table>
EOD;

		$pdf->writeHTML($tbl, true, false, false, false, '');
		//$pdf->writeHTMLCell(0, 0, '', '', $tbl,0, 1, false, true, 'L', true);
		$pdf->ln();
		
		$pdf->SetFillColor(214, 214, 214);
		
		$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
		
		$pdf->Cell(34.8, 10, 'Contract No.', 1, 0, 'C', true);
		$pdf->Cell(34.8, 10, 'Port of Origin', 1, 0, 'C', true);
		$pdf->Cell(34.8, 10, 'Port of Discharge', 1, 0, 'C', true);
		$pdf->MultiCell(34.8, 10, 'Latest Date of Shipment', 1, 'C', true, 0);
		$pdf->Cell(34.8, 10,'Shipping Terms', 1, 1, 'C', true);
		// $pdf->Cell(34.8, 10, 'N° Contrato', 1, 0, 'C', true);
		// $pdf->Cell(34.8, 10, 'Puerto de Origen', 1, 0, 'C', true);
		// $pdf->Cell(34.8, 10, 'Puerto de Descarga', 1, 0, 'C', true);
		// $pdf->MultiCell(34.8, 10, 'Ultima Fecha de Envio', 1, 'C', true, 0);
		// $pdf->MultiCell(34.8, 10, 'Condiciones de Envio', 1, 'C', true, 1);
		
		
		// $pdf->Cell(34.8, 10, '23023168-4', 1, 0, 'C', false);
		$pdf->Cell(34.8, 10, '------------', 1, 0, 'C', false);
		
		$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
		
		$pdf->MultiCell(34.8,10, '------, ------', 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
		$pdf->MultiCell(34.8,10, '------, ------', 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
		$pdf->MultiCell(34.8,10, '-- ------ ----', 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
		$pdf->MultiCell(34.8,10, '--------------', 1, 'C', 0, 1, '', '', true, 0, false, false, 10, 'M');
		// $pdf->MultiCell(34.8,10, 'PAITA, PERU', 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
		// $pdf->MultiCell(34.8,10, 'QINGDAO, CHINA', 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
		// $pdf->MultiCell(34.8,10, '15-MAR-2023', 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
		// $pdf->MultiCell(34.8,10, 'CFR QINGDAO', 1, 'C', 0, 1, '', '', true, 0, false, false, 10, 'M');
		
		$pdf->ln();
		
		$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
		
		$pdf->Cell(11, 10, 'No.', 1, 0, 'C', true);
		$pdf->Cell(91, 10, 'Product Description', 1, 0, 'C', true);
		$pdf->Cell(22, 10, 'Unit Price', 1, 0, 'C', true);
		$pdf->MultiCell(25, 10, 'Approx. Quantity', 1, 'C', true, 0);
		$pdf->MultiCell(25, 10, 'Approx. Amount', 1, 'C', true, 1);
		
		$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
		
		$texto = '<br><br><b>-------------------------------------,</b><br><em>------------------------,</em><br>------------- ------ --------------- -------------------- --------------- <br>';
		// $texto = '<br><br><b>Frozen Pre-cooked Giant Squid B+P (Bits and Pieces),</b><br><em>Dosidicus gigas,</em><br>Without belly and inner skin, thin and irregular small pieces. Packed in 21 Kg. polypropylene bags. (BPD B+P)<br>';
		
		$titulo = $pdf->getStringHeight(91, '-------------------------------------,');
		$meta = $pdf->getStringHeight(91, '------------------------,');
		$description = $pdf->getStringHeight(91, '------------- ------ --------------- -------------------- ---------------');
	
		$pdf->cell(11, round(($titulo + $meta + $description) + 11), '1.', 1, 0, 'C', false);
		
		$pdf->writeHTMLCell(91, round(($titulo + $meta + $description) + 11), '', '', $texto,1, 0, false, true, 'L', true);
		
		$pdf->MultiCell(22,round(($titulo + $meta + $description) + 11), '------ -----------', 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
		$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
		$pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '------- -------------', 1, 'C', 0, 1, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
		// $pdf->MultiCell(22,round(($titulo + $meta + $description) + 11), 'USD/MT 2,800.00', 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
		// $pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), '    108 MT     (4 FCL)', 1, 'C', 0, 0, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
		// $pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), 'USD 302,400.00', 1, 'C', 0, 1, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
	
		
		$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
		$pdf->cell(11, 0, '', 0, 0, 'C', false);
		$pdf->cell(91, 0, '', 0, 0, 'C', false);
		$pdf->cell(22, 0, '', 0, 0, 'C', false);
		$pdf->MultiCell(25,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
		$pdf->MultiCell(25,10, '-----------', 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');
		
		$pdf->ln();
		
		$pdf->MultiCell(50, 0, 'PAYMENT TERMS:', 0, 'L', false, 0);
		
		$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
		
		$pdf->MultiCell(124, 0, '---------------------------------------------------', 0, 'L', false, 1);
		
		$pdf->MultiCell(50, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(37, 0, 'Bank Name:', 0, 'L', false, 0);
		$pdf->MultiCell(87, 0, '------------------------------------------', 0, 'L', false, 1);
		
		$pdf->MultiCell(50, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(37, 0, 'Bank Address:', 0, 'L', false, 0);
		$pdf->MultiCell(87, 0, '---------------------------------------------, ---------, ------ -------. Tel: ----------------', 0, 'L', false, 1);
		
		$pdf->MultiCell(50, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(37, 0, 'Swift Code:', 0, 'L', false, 0);
		$pdf->MultiCell(87, 0, '-------------', 0, 'L', false, 1);
		
		$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
		$pdf->MultiCell(50, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(37, 0, 'Account Name:', 0, 'L', false, 0);
		$pdf->MultiCell(87, 0, '------------------------------------------------', 0, 'L', false, 1);

		// $pdf->MultiCell(25,round(($titulo + $meta + $description) + 11), 'USD 302,400.00', 1, 'C', 0, 1, '', '', true, 0, false, false, round(($titulo + $meta + $description) + 11), 'M');
		
		$pdf->MultiCell(50, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(37, 0, 'Account Number:', 0, 'L', false, 0);
		$pdf->MultiCell(87, 0, '---------------------------', 0, 'L', false, 1);
		
		$pdf->ln();
		$pdf->ln();
		
		$pdf->MultiCell(50, 0, 'DOCUMENTS:', 0, 'L', false, 0);
		
		$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
		
		$pdf->MultiCell(124, 0, 'The Seller shall present for negotiation the following original documents:', 0, 'L', false, 1);
		
		$pdf->MultiCell(50, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(124, 0, '- ---------------------------------------', 0, 'L', false, 1);
		
		$pdf->ln();
		$pdf->ln();
		
		$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
		$pdf->MultiCell(50, 0, 'INSPECTION:', 0, 'L', false, 0);
		
		$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
		
		$pdf->MultiCell(124, 0, '-------------------------------------------------------------------------------', 0, 'L', false, 1);

		$pdf->ln();
		$pdf->ln();

		$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
		$pdf->MultiCell(50, 0, 'ADDITIONAL CONDITIONS:', 0, 'L', false, 1);
		
		$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
		
		$pdf->MultiCell(50, 0, '', 0, 'L', false, 0);
		$pdf->MultiCell(124, 0, '- -------------------------------------------------------------------------------', 0, 'L', false, 1);

		$pdf->MultiCell(50, 0, '', 0, 'L', false, 0);
		$pdf->MultiCell(124, 0, '- -------------------------------------------------------------------------------', 0, 'L', false, 1);

		$pdf->ln();
		$pdf->ln();

		$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
		$pdf->MultiCell(50, 0, 'SPECIAL TERMS:', 0, 'L', false, 1);

		$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
		
		$pdf->ln();

		$pdf->MultiCell(12, 0, '', 0, 'L', false, 0);
		$pdf->MultiCell(167, 0, 'a) ------------------------------------------------------------------------------------------------------', 0, 'L', false, 1);

		$pdf->ln();
		$pdf->ln();
		$pdf->ln();

		$pdf->MultiCell(12, 0, '', 0, 'R', false, 0);
		$pdf->MultiCell(167, 0, 'The arbiters shall apply the provisions contained in this contract and the principles of law generally recognize on international trade. However, the arbitrators shall consider such mandatory provisions of the law of the country where the seller is established, which would be applicable even if the parties submit the agreement to a foreign law. The arbitrators will take the above provisions into account to the extent they embody principles that are universally recognized and provided their application appears reasonable in the context of international trade.', 0, 'L', false, 1);

		$pdf->Cell(0, 0, '', 0, 1);

		$pdf->MultiCell(0, 0, 'This contract may be executed in two or more counterparts and will be effective when each party has executed at least one counterpart hereto.', 0, 'L', false, 1);

		$pdf->ln();
		$pdf->ln();
		$pdf->ln();

		$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);

		$pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'L', false, 0);
		$pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'R', false, 1);
		
		$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(67, 0, '--------------------', 0, 'C', false, 0);
		$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(67, 0, '--------------------', 0, 'C', false, 0);
		$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);

		
		$pdf->Output(DATA_DIR . DS . 'ventas' . DS . 'default' . DS . 'contrato_ingles.pdf', 'F');
		
		return true;

    }
}
