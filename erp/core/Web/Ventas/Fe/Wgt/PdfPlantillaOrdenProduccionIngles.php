<?php

class Ventas_Fe_Wgt_PdfPlantillaOrdenProduccionIngles
{
	 
    public function render()
    {

    	$pdf = new MyTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false); // Nueva Class creado exclusivo para esta plantilla

    	$pdf->setPrintHeader(false);
    	$pdf->setPrintFooter(false);
    	
    	// Asignar márgenes: Izquierdo=15mm, Superior=20mm, Derecho=15mm
    	//$pdf->SetMargins(18, 25, 18);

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
    	
    	$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=13); // fuente agregada manualmente
    	
    	//$pdf->Cell(0, 0, 'February 06, 2023', 0, 1);

    	$pdf->Cell(0, 0, 'PRODUCTION ORDER N°. -------------', 0, 1, 'C');

        $pdf->ln();

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->Cell(190, 0, 'attn: ------------------------------------------------------', 0, 1, 'C');

        $pdf->ln();
        $pdf->ln();
        $pdf->ln();

        $pdf->MultiCell(50, 6, 'DATE:', 0, 'L', false, 0);
        $pdf->MultiCell(140, 6, '-------- ---------------------', 0, 'L', false, 1);

        $pdf->MultiCell(50, 6, 'CUSTOMER:', 0, 'L', false, 0);
        $pdf->MultiCell(140, 6, '---------------- --------------------', 0, 'L', false, 1);

        $pdf->MultiCell(50, 6, 'PRODUCER:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(140, 6, '-------------- -------------------', 0, 'L', false, 1);

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(50, 6, 'SHIPPER:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(140, 6, '-----------------------------', 0, 'L', false, 1);

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(50, 6, 'DESTINATION:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(140, 6, '------------, -------------', 0, 'L', false, 1);

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(50, 6, 'PORT OF SHIPMENT:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(140, 6, '-------------, -------------', 0, 'L', false, 1);

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(50, 6, 'DATE OF SHIPMENT:', 0, 'L', false, 0);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->MultiCell(140, 6, '----------------------------------------', 0, 'L', false, 1);

        $pdf->ln();
        $pdf->ln();

        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->SetFillColor(214, 214, 214);

        $pdf->Cell(11, 6, 'ITEM', 1, 0, 'C', true);
		$pdf->Cell(40, 6, 'PRODUCT', 1, 0, 'C', true);
        $pdf->Cell(104, 6, 'DESCRIPTION', 1, 0, 'C', true);
        $pdf->Cell(35, 6, 'AMOUNT', 1, 1, 'C', true);

        $pdf->Cell(11, 10, '1.-', 1, 0, 'C', false);
		$pdf->Cell(40, 10, '-------', 1, 0, 'C', false);
        $pdf->Cell(104, 10, '--------', 1, 0, 'C', false);
        $pdf->Cell(35, 10, '---------', 1, 1, 'C', false);

        $pdf->ln();
        
        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->Cell(0, 0, 'LABELING INDICATIONS:', 0, 1, 'L', false);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->ln();

        $pdf->MultiCell(10, 0, '-  ', 0, 'R', false, 0);
        $pdf->MultiCell(180, 0, '--------------------------------------------------------', 0, 'L', false, 1);

        $pdf->ln();
        
        $pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente

        $pdf->Cell(0, 0, 'ADDITIONAL COMMENTS/INDICATIONS:', 0, 1, 'L', false);

        $pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

        $pdf->ln();

        $pdf->MultiCell(10, 0, '-  ', 0, 'R', false, 0);
        $pdf->MultiCell(180, 0, '---------------------------------------------------------', 0, 'L', false, 1);
		
		$pdf->Output(DATA_DIR . DS . 'ventas' . DS . 'default' . DS . 'orden_produccion_ingles.pdf', 'F');
		
		return true;

    }
}
