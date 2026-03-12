<?php

class Ventas_Fe_Wgt_PdfGeneracionArchivo
{
	 
    public function render($id = '')
    {

		if($id == ''){
			exit();
		}

		$tblVentaArchivo = new Ventas_Ds_VentaArchivo();
		
		$rsVentaArchivo = $tblVentaArchivo->Listado([
			'id' => $id, 
			'joins' => [
				'puerto_origen' => true,
				'puerto_destino' => true,
				'incotermino' => true,
				'empresa_vendedor' => true, 
				'empresa_comprador' => true ,
				'direccion' => true,
				'empaque' => true,
				'detalle' => true,
				'cuenta' => true
				]])['rs'][0];

		if(!$rsVentaArchivo){
			exit();
		}

		$idioma = $this->ArchivoIdioma($rsVentaArchivo['ven_arc_idioma']);

		$meses = ['January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo', 'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
				'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre', 'October' => 'Octubre', 'November' => 'Noviembre','December' => 'Diciembre'];
			
		$mesesSigla = ['Jan' => 'Ene', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Abr', 'May' => 'May', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Ago', 'Sep' => 'Sep', 'Oct' => 'Oct', 'Nov' => 'Nov', 'Dec' => 'Dic'];

		$pdf = new TCPDFVentaArchivo(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false); // Nueva Class creado exclusivo para esta plantilla

		$pdf->empresa = $rsVentaArchivo['ven_arc__emp_id'];

		if(empty($rsVentaArchivo['ven_arc_titulo_ignore'])){

			$pdf->titulo = (($rsVentaArchivo['ven_arc_titulo'] != 'Error') ? strtoupper($rsVentaArchivo['ven_arc_titulo']).' MEAL ' : '') .$idioma[$rsVentaArchivo['ven_arc_tipo']]['Titulo'];

		}else{

			$pdf->titulo = $idioma[$rsVentaArchivo['ven_arc_tipo']]['Titulo'];

		}

		$pdf->pie = $idioma['PiePagina'];
		$pdf->idioma = $rsVentaArchivo['ven_arc_idioma'];

		$pdf->setPrintHeader(true);
		$pdf->setPrintFooter(true);

		$pdf->SetMargins(18, 35, 18);
		
		$pdf->AddPage('P', 'A4');
		
		$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente

		$fechaArchivo = new DateTime($rsVentaArchivo['ven_arc_fecha_archivo']);

		if($rsVentaArchivo['ven_arc_idioma'] == 'Español'){

			$pdf->Cell(0, 0,$meses[$fechaArchivo->format('F')].' '.$fechaArchivo->format('d, Y'), 0, 1);

		}else{

			$pdf->Cell(0, 0,$fechaArchivo->format('F').' '.$fechaArchivo->format('d, Y'), 0, 1);

		}

		//$pdf->Cell(0, 0,$meses[$fechaArchivo->format('F')].' '.$fechaArchivo->format('d, Y'), 0, 1);
		
		$pdf->ln();

		$tbl = '<table><tbody><tr>';

		if(empty($rsVentaArchivo['ven_arc_vendedor_ignore'])){

			$tbl .= (empty($rsVentaArchivo['ven_arc_comprador_ignore'])) ? '<td style="width: 220px;">' : '<td>' ;

			$tbl .='<table><tbody><tr><td><b>'.$idioma['Vendedor'].':</b></td></tr>

					<tr><td><b>'. ( (empty($rsVentaArchivo['ven_arc_vendedor_nombre'])) ? ((empty($rsVentaArchivo['ven_emp_nombre_v'])) ? '-----------------------------' : $rsVentaArchivo['ven_emp_nombre_v']) : $rsVentaArchivo['ven_arc_vendedor_nombre'] )  .'</b></td></tr>
					<tr><td>'.( (empty($rsVentaArchivo['ven_arc_vendedor_direccion'])) ? ((empty($rsVentaArchivo['ven_emp_direccion_v'])) ? '------------------,-----,----' : $rsVentaArchivo['ven_emp_direccion_v']. ((!empty($rsVentaArchivo['ven_emp_distrito_v'])) ? ', '.$rsVentaArchivo['ven_emp_distrito_v']: '').', '. $rsVentaArchivo['ven_emp_departamento_v']. ', '.$rsVentaArchivo['ven_emp_pais_v']) : $rsVentaArchivo['ven_arc_vendedor_direccion'] ).'</td></tr>';

			if (!empty($rsVentaArchivo['ven_arc_vendedor_codigo_postal']) || !empty($rsVentaArchivo['ven_emp_codigo_postal_v'])) {
		
				$tbl .= "<tr><td>".$idioma['Postal'].": ".( (empty($rsVentaArchivo['ven_arc_vendedor_codigo_postal'])) ? ( (empty($rsVentaArchivo['ven_emp_codigo_postal_v'])) ? '' : $rsVentaArchivo['ven_emp_codigo_postal_v']) : $rsVentaArchivo['ven_arc_vendedor_codigo_postal'])."</td></tr>";
			}

			if (!empty($rsVentaArchivo['ven_arc_vendedor_telefono']) || !empty($rsVentaArchivo['ven_emp_telefono_v'])) {
				
				$tbl .= "<tr><td>Tel: ".( (empty($rsVentaArchivo['ven_arc_vendedor_telefono'])) ? ( (empty($rsVentaArchivo['ven_emp_telefono_v'])) ? '' : $rsVentaArchivo['ven_emp_telefono_v'] ) : $rsVentaArchivo['ven_arc_vendedor_telefono'] )."</td></tr>";
			}
			
			$tbl .= "<tr><td>".( (empty($rsVentaArchivo['ven_arc_vendedor_tipo_identificacion'])) ? ( ( empty($rsVentaArchivo['ven_emp_tipo_identificacion_v'])) ? '----------------' : $rsVentaArchivo['ven_emp_tipo_identificacion_v'])  : $rsVentaArchivo['ven_arc_vendedor_tipo_identificacion']).
					": ". ( (empty($rsVentaArchivo['ven_arc_vendedor_numero_identificacion'])) ? ( (empty($rsVentaArchivo['ven_emp_numero_identificacion_v'])) ? '----------------' : $rsVentaArchivo['ven_emp_numero_identificacion_v']) : $rsVentaArchivo['ven_arc_vendedor_numero_identificacion'])."</td></tr><br>

					<tr><td>".$idioma['Correo'].": <a>".( (empty($rsVentaArchivo['ven_arc_vendedor_correo'])) ? ( (empty($rsVentaArchivo['ven_emp_contacto_correo_v'])) ? 'xxxxx@xxx.xx' : $rsVentaArchivo['ven_emp_contacto_correo_v']) : $rsVentaArchivo['ven_arc_vendedor_correo'])."</a></td></tr>";

			if (!empty($rsVentaArchivo['ven_arc_vendedor_segundo_contacto']) || !empty($rsVentaArchivo['ven_arc_vendedor_segundo_correo']) || !empty($rsVentaArchivo['ven_emp_contacto_nombre_segundo_v']) || !empty($rsVentaArchivo['ven_emp_contacto_correo_segundo_v'])) {
				
				$tbl .= "<tr><td>".( (empty($rsVentaArchivo['ven_arc_vendedor_segundo_contacto'])) ? ( (empty($rsVentaArchivo['ven_emp_contacto_nombre_segundo_v'])) ? '' : $rsVentaArchivo['ven_emp_contacto_nombre_segundo_v'] ) : $rsVentaArchivo['ven_arc_vendedor_segundo_contacto'] ).
					' / '.$idioma['Correo'].": <a>".( (empty($rsVentaArchivo['ven_arc_vendedor_segundo_correo'])) ? ( (empty($rsVentaArchivo['ven_emp_contacto_correo_segundo_v'])) ? '' : $rsVentaArchivo['ven_emp_contacto_correo_segundo_v']) : $rsVentaArchivo['ven_arc_vendedor_segundo_correo'])."</a></td></tr>";
			}

			$tbl .= '</tbody></table></td>';

		}

		if(empty($rsVentaArchivo['ven_arc_comprador_ignore'])){

			$tbl .= (empty($rsVentaArchivo['ven_arc_vendedor_ignore'])) ? '<td style="width: 30px;"></td><td style="width: 242px;">' : '<td>' ;

			$tbl .='<table><tbody><tr><td><b>'.$idioma['Comprador'].':</b></td></tr>
				<tr><td><b>'.( (empty($rsVentaArchivo['ven_arc_comprador_nombre'])) ? ((empty($rsVentaArchivo['ven_emp_nombre_c'])) ? '-----------------------------' : $rsVentaArchivo['ven_emp_nombre_c']) : $rsVentaArchivo['ven_arc_comprador_nombre'] ).'</b></td></tr>
				<tr><td>'.( (empty($rsVentaArchivo['ven_arc_comprador_direccion'])) ? ((empty($rsVentaArchivo['ven_emp_direccion_c'])) ? '------------------,-----,----' : $rsVentaArchivo['ven_emp_direccion_c']. ((!empty($rsVentaArchivo['ven_emp_distrito_c'])) ? ', '.$rsVentaArchivo['ven_emp_distrito_c'] : '').', '. $rsVentaArchivo['ven_emp_departamento_c']. ', '.$rsVentaArchivo['ven_emp_pais_c']) : $rsVentaArchivo['ven_arc_comprador_direccion'] ).'</td></tr>';

				//jsn.datos.ven_emp_direccion_c + ((jsn.datos.ven_emp_distrito_c) ? ', ' + jsn.datos.ven_emp_distrito_c: '' ) + ', ' + jsn.datos.ven_emp_departamento_c + ', ' + jsn.datos.ven_emp_pais_c;

			if (!empty($rsVentaArchivo['ven_arc_comprador_codigo_postal']) || !empty($rsVentaArchivo['ven_emp_codigo_postal_c'])) {
		
				$tbl .= "<tr><td>".$idioma['Postal'].": ".( (empty($rsVentaArchivo['ven_arc_comprador_codigo_postal'])) ? ( (empty($rsVentaArchivo['ven_emp_codigo_postal_c'])) ? '' : $rsVentaArchivo['ven_emp_codigo_postal_c']) : $rsVentaArchivo['ven_arc_comprador_codigo_postal'])."</td></tr>";
			}
			
			if (!empty($rsVentaArchivo['ven_arc_comprador_telefono']) || !empty($rsVentaArchivo['ven_emp_telefono_c'])) {
				
				$tbl .= "<tr><td>Tel: ".( (empty($rsVentaArchivo['ven_arc_comprador_telefono'])) ? ( (empty($rsVentaArchivo['ven_emp_telefono_c'])) ? '' : $rsVentaArchivo['ven_emp_telefono_c'] ) : $rsVentaArchivo['ven_arc_comprador_telefono'] )."</td></tr>";
			}

			$tbl .= "<tr><td>".( (empty($rsVentaArchivo['ven_arc_comprador_tipo_identificacion'])) ? ( ( empty($rsVentaArchivo['ven_emp_tipo_identificacion_c'])) ? '----------------' : $rsVentaArchivo['ven_emp_tipo_identificacion_c'])  : $rsVentaArchivo['ven_arc_comprador_tipo_identificacion']).
					": ". ( (empty($rsVentaArchivo['ven_arc_comprador_numero_identificacion'])) ? ( (empty($rsVentaArchivo['ven_emp_numero_identificacion_c'])) ? '----------------' : $rsVentaArchivo['ven_emp_numero_identificacion_c']) : $rsVentaArchivo['ven_arc_comprador_numero_identificacion'])."</td></tr><br>
					<tr><td>".( (empty($rsVentaArchivo['ven_arc_comprador_contacto'])) ? ( (empty($rsVentaArchivo['ven_emp_contacto_nombre_c'])) ? '--------------' : $rsVentaArchivo['ven_emp_contacto_nombre_c']) : $rsVentaArchivo['ven_arc_comprador_contacto']).
					' / '.$idioma['Correo'].": <a>".( (empty($rsVentaArchivo['ven_arc_comprador_correo'])) ? ( (empty($rsVentaArchivo['ven_emp_contacto_correo_c'])) ? 'xxxxx@xxx.xx' : $rsVentaArchivo['ven_emp_contacto_correo_c']) : $rsVentaArchivo['ven_arc_comprador_correo'])."</a></td></tr>";

			if (!empty($rsVentaArchivo['ven_arc_comprador_segundo_contacto']) || !empty($rsVentaArchivo['ven_arc_comprador_segundo_correo']) || !empty($rsVentaArchivo['ven_emp_contacto_nombre_segundo_c']) || !empty($rsVentaArchivo['ven_emp_contacto_correo_segundo_c'])) {
		
				$tbl .= "<tr><td>".( (empty($rsVentaArchivo['ven_arc_comprador_segundo_contacto'])) ? ( (empty($rsVentaArchivo['ven_emp_contacto_nombre_segundo_c'])) ? '' : $rsVentaArchivo['ven_emp_contacto_nombre_segundo_c'] ) : $rsVentaArchivo['ven_arc_comprador_segundo_contacto'] ).
					' / '.$idioma['Correo'].": <a>".( (empty($rsVentaArchivo['ven_arc_comprador_segundo_correo'])) ? ( (empty($rsVentaArchivo['ven_emp_contacto_correo_segundo_c'])) ? '' : $rsVentaArchivo['ven_emp_contacto_correo_segundo_c']) : $rsVentaArchivo['ven_arc_comprador_segundo_correo'])."</a></td></tr>";
			}

			$tbl .= '</tbody></table></td>';

		}
		
		$tbl .= '</tr></tbody></table>';

		//$pdf->writeHTML($tbl, true, false, false, false, '');
		$pdf->writeHTMLCell(174, 0, $pdf->GetX(), $pdf->GetY(), $tbl, 0 , 1);

		$pdf->Cell(0,8,'',0, 1);

		$pdf->SetFillColor(214, 214, 214);
		
		$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
		
		$pdf->Cell(34.8, 10,$idioma[$rsVentaArchivo['ven_arc_tipo']]['Numero'], 1, 0, 'C', true);
		$pdf->Cell(34.8, 10,$idioma[$rsVentaArchivo['ven_arc_tipo']]['Origen'], 1, 0, 'C', true);
		$pdf->Cell(34.8, 10,$idioma[$rsVentaArchivo['ven_arc_tipo']]['Destino'], 1, 0, 'C', true);
		$pdf->MultiCell(34.8, 10,$idioma[$rsVentaArchivo['ven_arc_tipo']]['FechaEmbarque'], 1, 'C', true, 0, '', '', true, 0, true, false, 10, 'M');

		if($rsVentaArchivo['ven_arc_idioma'] == 'Español'){ 
			$pdf->MultiCell(34.8, 10,$idioma['CondicionEmbarque'], 1, 'C', true, 1);
		}else{
			$pdf->Cell(34.8, 10, $idioma['CondicionEmbarque'], 1, 1, 'C', true);
		}

		$tblVentaArchivoVersion = new Ventas_Ds_VentaArchivoVersion();

		$rsVentaArchivoVersion = $tblVentaArchivoVersion->Listado(['archivo' => $rsVentaArchivo['ven_arc_id']]);

		if($rsVentaArchivoVersion['total'] == 0 || ($rsVentaArchivoVersion['rs'][0]['ven_arc_v_orden'] == 0 && $rsVentaArchivoVersion['rs'][0]['ven_arc_v__edo_id'] == ESTADO_REGISTRADO)){

			$pdf->Cell(34.8, 10, $rsVentaArchivo['ven_arc_numero'].'-'.$rsVentaArchivo['ven_arc_contenedor'], 1, 0, 'C', false);

		}else{

			$version = $rsVentaArchivoVersion['rs'][0]['ven_arc_v_orden'];

			if($rsVentaArchivoVersion['rs'][0]['ven_arc_v__edo_id'] != ESTADO_REGISTRADO){

				$version++;

			}

			$pdf->MultiCell(34.8, 10, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivo['ven_arc_numero'].'-'.$rsVentaArchivo['ven_arc_contenedor']. '<br> (Rev '.$version.')' ), 1, 'C', false, 0);

		}
		
		$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente
		
		$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_prt_nombre_o'].', '.$rsVentaArchivo['ven_prt_pais_o'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');
		$pdf->MultiCell(34.8,10, $rsVentaArchivo['ven_prt_nombre_d'].', '.$rsVentaArchivo['ven_prt_pais_d'], 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');

		$fechaEnvio = new DateTime($rsVentaArchivo['ven_arc_fecha_envio']);

		$_mes = ($rsVentaArchivo['ven_arc_idioma'] == 'Español') ? strtoupper($mesesSigla[$fechaEnvio->format('M')]) : strtoupper($fechaEnvio->format('M'));

		$pdf->MultiCell(34.8,10, $fechaEnvio->format('d') . '-' .  $_mes . '-' . $fechaEnvio->format('Y'), 1, 'C', 0, 0, '', '', true, 0, false, false, 10, 'M');

		$termino = $rsVentaArchivo['ven_inc_descripcion'].' '.$rsVentaArchivo['ven_prt_nombre_d'];

		if($rsVentaArchivo['ven_inc_descripcion'] === 'FOB'){ $termino = $rsVentaArchivo['ven_inc_descripcion'].' PAITA'; }
		if($rsVentaArchivo['ven_inc_descripcion'] === 'EX-WORKS '){ $termino = $rsVentaArchivo['ven_inc_descripcion'].' (*)'; }

		$pdf->MultiCell(34.8,10, $termino, 1, 'C', 0, 1, '', '', true, 0, false, false, 10, 'M');
		
		$pdf->Cell(0,0,'',0, 1);
		
		$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10); // fuente agregada manualmente
		
		$pdf->Cell(11, 10, 'No.', 1, 0, 'C', true);
		$pdf->Cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 10, $idioma['Producto'], 1, 0, 'C', true);

		if($rsVentaArchivo['ven_arc_idioma'] == 'Español'){ 
			$pdf->MultiCell(22, 10, $idioma['Precio'], 1, 'C', true, 0);
		}else{
			$pdf->Cell(22, 10, $idioma['Precio'], 1, 0, 'C', true);
		}
		
		$pdf->MultiCell(25, 10, $idioma['Cantidad'], 1, 'C', true, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0);

		if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

			$pdf->MultiCell(25, 10, $idioma['Monto'], 1, 'C', true, 1, '', '', true, 0, true);

		}
		
		$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10); // fuente agregada manualmente


		$tblVentaArchivoProducto = new Ventas_Ds_VentaArchivoProducto();

		$rsVentaArchivoProducto = $tblVentaArchivoProducto->Listado([
			'joins' => [
				'producto' => true
			],
			'params' => $this->crearParamsKendo([
				[ 'field' => 'ven_arc_prod__edo_id', 'operator' => 'neq', 'value' => '7'],
				[ 'field' => 'ven_arc_prod__ven_arc_id', 'operator' => 'eq', 'value' => $rsVentaArchivo['ven_arc_id']]
			])
		]);

		if($rsVentaArchivoProducto['total'] == 0){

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

			foreach($rsVentaArchivoProducto['rs'] as $key => $producto){


				$descriptionProducto = ( (empty($producto['ven_arc_prod_descripcion'])) ? ( (empty($producto['ven_prod_descripcion'])) ? '----------' : $producto['ven_prod_descripcion'] ) : $producto['ven_arc_prod_descripcion'] );
				
				$descriptionProducto = preg_replace('/^\s*<p[^>]*>/i', '', $descriptionProducto);
				$descriptionProducto = preg_replace('/<\/p>\s*$/i', '', $descriptionProducto);

				$producto['ven_arc_prod_descripcion'] = (!empty($producto['ven_arc_prod_descripcion'])) ?  $producto['ven_arc_prod_descripcion'] : 
				
				'<p><br /><strong>'.((empty($producto['ven_arc_prod_titulo'])) ? ( (empty($producto['ven_prod_titulo'])) ? '-----' : $producto['ven_prod_titulo'] ) : $producto['ven_arc_prod_titulo']).'</strong>
				<br /><em>'.( (empty($producto['ven_arc_prod_nombre'])) ? ( (empty($producto['ven_prod_nombre'])) ? '-----' : $producto['ven_prod_nombre'] ) : $producto['ven_arc_prod_nombre'] ).'</em>'
				.'<br />'.$descriptionProducto									
				.(($producto['ven_prod_talla']) ? '<br /><strong>'.$idioma['Talla'].': </strong>'.$producto['ven_prod_talla'] : '').'</p>';


				if (!is_null($producto['ven_arc_prod_descripcion']) && !str_ends_with($producto['ven_arc_prod_descripcion'], '</p>')) {
				
					$producto['ven_arc_prod_descripcion'] .= "</p>";

				}

				if (!is_null($producto['ven_arc_prod_descripcion']) && !str_starts_with($producto['ven_arc_prod_descripcion'], '<p>')) {
				
					$producto['ven_arc_prod_descripcion'] = "<p>".$producto['ven_arc_prod_descripcion'];

				}

				if(!empty($producto['ven_arc_prod_ruma'])){
								
					$producto['ven_arc_prod_descripcion'] .= '<p><strong>Ruma:</strong> '.$producto['ven_arc_prod_ruma'].'</p>';
				}

				$yInicial = $pdf->GetY();

				// Escribir HTML en un buffer (sin imprimir realmente)
				$pdf->startTransaction();
				$pdf->writeHTMLCell(91, 0, '', '', $producto['ven_arc_prod_descripcion'], 0, 1, false, true, '');
				$yFinal = $pdf->GetY();
				$pdf->rollbackTransaction(true); 
				
				$alturaEstimada = ceil($yFinal - $yInicial) + 5; // 50

				$encajePdf = $pdf->getPageHeight() - $pdf->GetY() - $pdf->getBreakMargin(); // 20

				if($alturaEstimada > $encajePdf || $alturaEstimada < 0){

					if($rsVentaArchivoProducto['rs'][$key - 1]['ven_arc_prod_unir'] == 2 || $producto['ven_arc_prod_unir'] == 1){

						$x = $key;

						while ($x <= $rsVentaArchivoProducto['total'] && $rsVentaArchivoProducto['rs'][$x]['ven_arc_prod_unir'] == 1) {

							$CantidadFilaAnterior += $rsVentaArchivoProducto['rs'][$x]['ven_arc_prod_cantidad'];
							$MontoFilaAnterior += $rsVentaArchivoProducto['rs'][$x]['ven_arc_prod_monto'];
							$x++;
							
						}

						$x--;

						$pdf->SetXY(($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 167 : 142, $pdf->GetY() - ($AlturafilaAnterior)); // Ajustar para unificar filas
						
						$pdf->MultiCell(25,$AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], number_format(($CantidadFilaAnterior), 0, '.', ',') . ' ' . $rsVentaArchivoProducto['rs'][$x]['ven_arc_prod_unidad_cantidad'] . (($rsVentaArchivoProducto['rs'][$x]['ven_arc_prod_detalle_cantidad']) ? '<br>'.$rsVentaArchivoProducto['rs'][$x]['ven_arc_prod_detalle_cantidad'] : '') ) , 1, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false,$AlturafilaAnterior, 'M');


						if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

							$pdf->MultiCell(25,$AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], $rsVentaArchivoProducto['rs'][$x]['ven_arc_prod_unidad_monto']. '<br>' .  number_format(($MontoFilaAnterior), 2, '.', ',') . (($rsVentaArchivoProducto['rs'][$x]['ven_arc_prod_detalle_monto']) ? '<br>'.$rsVentaArchivoProducto['rs'][$x]['ven_arc_prod_detalle_monto'] : '') ) , 1, 'C', 0, 1, '', '', true, 0, false, false,$AlturafilaAnterior, 'M');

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
					
					$alturaEstimada = ceil($yFinal - $yInicial) + 5;
					$AlturafilaAnterior = 0;

				}
			
				$pdf->cell(11, $alturaEstimada, ($key + 1).'.', 1, 0, 'C', false);

				$pdf->MultiCell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), $alturaEstimada, $producto['ven_arc_prod_descripcion'] , 1, 'L', 0, 0, '', '', true, 0, true, true, $alturaEstimada, 'T');
				
				$pdf->MultiCell(22, $alturaEstimada, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], ( (!empty($producto['ven_arc_prod_unidad_precio'])) ? $producto['ven_arc_prod_unidad_precio'] : '---'). '<br>' . $this->formatearNumero($producto['ven_arc_prod_precio']) ) , 1, 'C', 0, 0, '', '', true, 0, false, false, $alturaEstimada, 'M');

				if($producto['ven_arc_prod_unir'] == 2 || $rsVentaArchivoProducto['rs'][$key + 1]['ven_arc_prod_unir'] == 1){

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

						

						$decimalCantidadProducto = fmod(($producto['ven_arc_prod_cantidad'] + $CantidadFilaAnterior), 1) == 0 ?  0 : 2;

						$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], number_format(($producto['ven_arc_prod_cantidad'] + $CantidadFilaAnterior), $decimalCantidadProducto, '.', ',') . ' ' . ((!empty($producto['ven_arc_prod_unidad_cantidad'])) ? $producto['ven_arc_prod_unidad_cantidad'] : '---') . (($producto['ven_arc_prod_detalle_cantidad']) ? '<br>'.$producto['ven_arc_prod_detalle_cantidad'] : '') ) , 1, 'C', 0, ($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ? 1 : 0, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');

						if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

							$pdf->MultiCell(25,$alturaEstimada + $AlturafilaAnterior, preg_replace(['/<br\s*\/?>/i'], ["\n", "", "\n"], ( (!empty($producto['ven_arc_prod_unidad_monto'])) ? $producto['ven_arc_prod_unidad_monto'] : '---'). '<br>' . $this->formatearNumero($producto['ven_arc_prod_monto'] + $MontoFilaAnterior)) , 1, 'C', 0, 1, '', '', true, 0, false, false, $alturaEstimada + $AlturafilaAnterior, 'M');

						}

					}

					$AlturafilaAnterior = 0;
					$CantidadFilaAnterior = 0;
					$MontoFilaAnterior = 0;

				}

				$totalMonto += $producto['ven_arc_prod_monto'];
				$totalCantidad += $producto['ven_arc_prod_cantidad'];
				$medidaUnidad = $producto['ven_arc_prod_unidad_cantidad'];
				
			}

			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
			$pdf->cell(11, 10, '', 0, 0, 'C', false);
			$pdf->cell(91 + (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  25 : 0 ), 10, '', 0, 0, 'C', false);

			$decimalCantidad= fmod($totalCantidad, 1) == 0 ?  0 : 2;

			if($rsVentaArchivoProducto['total'] == 0){

				$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(25,10, str_repeat('-', 10), 1, 'C', 1, (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  1 : 0 ), '', '', true, 0, false, false, 10, 'M');

				if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

					$pdf->MultiCell(25,10,  str_repeat('-', 10), 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');
	
				}	

			}else{

				$pdf->MultiCell(22,10, 'TOTAL', 1, 'C', 1, 0, '', '', true, 0, false, false, 10, 'M');
				$pdf->MultiCell(25,10, ($totalCantidad) ? number_format($totalCantidad, $decimalCantidad, '.', ',') . ' ' . $medidaUnidad : str_repeat('-', 10), 1, 'C', 1, (($rsVentaArchivo['ven_arc_monto_aprox_ignore']) ?  1 : 0 ),'', '', true, 0, false, false, 10, 'M');

				if(!$rsVentaArchivo['ven_arc_monto_aprox_ignore']){

					$pdf->MultiCell(25,10, ($totalMonto) ? $this->formatearNumero($totalMonto) : str_repeat('-', 10), 1, 'C', 1, 1, '', '', true, 0, false, false, 10, 'M');
	
				}

			}

		}

		$pdf->Cell(0, 0, '', 0, 1);
				
		if(empty($rsVentaArchivo['ven_arc_direccion_recojo_ignore'])){

			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
			$pdf->MultiCell(65, 0, $idioma['Direccion'].':', 0, 'L', false, 0);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
			
			$pdf->MultiCell(109, 0, ( (empty($rsVentaArchivo['ven_arc_direccion'])) ? ( (empty($rsVentaArchivo['ven_dir_descripcion'])) ? str_repeat('-', 50) : $rsVentaArchivo['ven_dir_descripcion'] ) : $rsVentaArchivo['ven_arc_direccion'] ), 0, 'L', false, 1);

			$pdf->Cell(0, 0, '', 0, 1);

		}

		if(empty($rsVentaArchivo['ven_arc_empaque_ignore'])){
	
			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
			$pdf->MultiCell(41, 0, $idioma['Empaque'].':', 0, 'L', false, 0);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
			
			$pdf->MultiCell(133, 0, ((empty($rsVentaArchivo['ven_arc_empaque'])) ? ( (empty($rsVentaArchivo['ven_epq_descripcion'])) ? str_repeat('-', 50) : $rsVentaArchivo['ven_epq_descripcion'] ) : $rsVentaArchivo['ven_arc_empaque']), 0, 'L', false, 1);

			$pdf->Cell(0, 0, '', 0, 1);

		}

		if(!$rsVentaArchivo['ven_arc_calidad_peso_ignore']){

			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
			$pdf->MultiCell(41, 0, $idioma['CalidadPeso'].':', 0, 'L', false, 0);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
			
			$pdf->MultiCell(133, 0, ( (empty($rsVentaArchivo['ven_arc_calidad_peso'])) ? str_repeat('-', 50)  : $rsVentaArchivo['ven_arc_calidad_peso'] ), 0, 'L', false, 1);

			$pdf->Cell(0, 0, '', 0, 1);

		}
		
		$pdf->MultiCell(41, 0, $idioma[$rsVentaArchivo['ven_arc_tipo']]['Pago'].':', 0, 'L', false, 0);
		
		$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
		
		$pdf->MultiCell(133, 0,	( (empty($rsVentaArchivo['ven_arc_detalle'])) ? ( (empty($rsVentaArchivo['ven_det_descripcion'])) ? str_repeat('-', 50) : $rsVentaArchivo['ven_det_descripcion'] ) : $rsVentaArchivo['ven_arc_detalle'] )	, 0, 'L', false, 1);

		$pdf->cell(0,0,'', 0, 1);
		
		$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(37, 0, $idioma[$rsVentaArchivo['ven_arc_tipo']]['Banco'].':', 0, 'L', false, 0);
		$pdf->MultiCell(96, 0, ( (empty($rsVentaArchivo['ven_arc_nombre_banco'])) ? ( (empty($rsVentaArchivo['ven_cuent_banco_nombre'])) ? str_repeat('-', 50) : $rsVentaArchivo['ven_cuent_banco_nombre']) : $rsVentaArchivo['ven_arc_nombre_banco'] ) , 0, 'L', false, 1);
		
		$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(37, 0, $idioma[$rsVentaArchivo['ven_arc_tipo']]['Direccion'].':', 0, 'L', false, 0);
		$pdf->MultiCell(96, 0, ( (empty($rsVentaArchivo['ven_arc_direccion_banco'])) ? 
							( (empty($rsVentaArchivo['ven_cuent_banco_direccion'])) ? str_repeat('-', 50) : $rsVentaArchivo['ven_cuent_banco_direccion'] ). 
							( (empty($rsVentaArchivo['ven_cuent_banco_ciudad'])) ? '' : ', '.$rsVentaArchivo['ven_cuent_banco_ciudad'] ).
							( (empty($rsVentaArchivo['ven_cuent_banco_pais'])) ? '' : ', '.$rsVentaArchivo['ven_cuent_banco_pais'] ). '.'.
							( (empty($rsVentaArchivo['ven_cuent_banco_telefono'])) ? '' : ' Tel: '.$rsVentaArchivo['ven_cuent_banco_telefono'] ) : $rsVentaArchivo['ven_arc_direccion_banco'] ) , 0, 'L', false, 1);
		
		$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(37, 0, $idioma[$rsVentaArchivo['ven_arc_tipo']]['Swift'].':', 0, 'L', false, 0);
		$pdf->MultiCell(96, 0, ( (empty($rsVentaArchivo['ven_arc_codigo_swift'])) ? ( (empty($rsVentaArchivo['ven_cuent_code_swift']))  ? str_repeat('-', 20) : $rsVentaArchivo['ven_cuent_code_swift']) : $rsVentaArchivo['ven_arc_codigo_swift'] ), 0, 'L', false, 1);
		
		$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
		$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(37, 0, $idioma[$rsVentaArchivo['ven_arc_tipo']]['Beneficiario'].':', 0, 'L', false, 0);
		$pdf->MultiCell(96, 0, ( (empty($rsVentaArchivo['ven_arc_nombre_cuenta'])) ? ( (empty($rsVentaArchivo['ven_cuent_nombre'])) ? str_repeat('-', 50) : $rsVentaArchivo['ven_cuent_nombre']) : $rsVentaArchivo['ven_arc_nombre_cuenta']) , 0, 'L', false, 1);
		
		$pdf->MultiCell(41, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(37, 0, $idioma[$rsVentaArchivo['ven_arc_tipo']]['Cuenta'].':', 0, 'L', false, 0);
		$pdf->MultiCell(96, 0, ( (empty($rsVentaArchivo['ven_arc_numero_cuenta'])) ? ( (empty($rsVentaArchivo['ven_cuent_numero'])) ? str_repeat('-', 50) : $rsVentaArchivo['ven_cuent_numero']) : $rsVentaArchivo['ven_arc_numero_cuenta']) , 0, 'L', false, 1);

		if(empty($rsVentaArchivo['ven_arc_pago_observacion_ignore'])){

			$pdf->Cell(0,0,'', 0, 1);

			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
			$pdf->MultiCell(10, 0, '(**)', 0, '', false, 0);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
			
			$pdf->MultiCell(0, 0, ($rsVentaArchivo['ven_arc_pago_observacion']) ? $rsVentaArchivo['ven_arc_pago_observacion'] : str_repeat('-', 100) , 0, 'L', false, 1);

		}
		
		$pdf->Cell(0,0,'', 0, 1);
		
		$pdf->MultiCell(41, 0, $idioma['Documento'].':', 0, 'L', false, 0);
		
		$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);

		if( $idioma[$rsVentaArchivo['ven_arc_tipo']]['DocumentoDetalle']){

			$pdf->MultiCell(133, 0,$idioma[$rsVentaArchivo['ven_arc_tipo']]['DocumentoDetalle'].':', 0, 'L', false, 1);

		}else{
			$pdf->MultiCell(133, 0, '', 0, 'L', false, 1);
		}


		$pdf->Cell(0,0,'', 0, 1);

		$tblVentaArchivoDocumento = new Ventas_Ds_VentaArchivoDocumento();

		$rsVentaArchivoDocumento = $tblVentaArchivoDocumento->Listado([
			'joins' => [ 'documento' => true ],
			'params' => $this->crearParamsKendo([
				[ 'field' => 'ven_arc_doc__edo_id', 'operator' => 'neq', 'value' => '7'],
				[ 'field' => 'ven_arc_doc__ven_arc_id', 'operator' => 'eq', 'value' => $rsVentaArchivo['ven_arc_id']]
			])
		]);

		$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);

		if($rsVentaArchivoDocumento['total'] == 0){

			$pdf->MultiCell(45, 0, '- ', 0, 'R', false, 0);
			$pdf->MultiCell(129, 0, str_repeat('-', 50) , 0, 'L', false, 1);

		}else{

			foreach($rsVentaArchivoDocumento['rs'] as $documento){
		
				$pdf->MultiCell(45, 0, '- ', 0, 'R', false, 0);
				$pdf->MultiCell(129, 0, ( (empty($documento['ven_arc_doc_descripcion'])) ? ( (empty($documento['ven_doc_descripcion'])) ? str_repeat('-', 50) : $documento['ven_doc_descripcion']) : $documento['ven_arc_doc_descripcion']) , 0, 'L', false, 1);

			}

		}

		if(empty($rsVentaArchivo['ven_arc_documento_observacion_ignore'])){

			$pdf->Cell(0, 0, '', 0, 1);

			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
			$pdf->MultiCell(50, 0, '(*):', 0, 'R', false, 0);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
			
			$pdf->MultiCell(124, 0,($rsVentaArchivo['ven_arc_documento_observacion']) ? $rsVentaArchivo['ven_arc_documento_observacion'] : str_repeat('-', 100) , 0, 'L', false, 1);

		}


		$pdf->Cell(0, 0, '', 0, 1);

		if(empty($rsVentaArchivo['ven_arc_inspeccion_ignore'])){

			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
			$pdf->MultiCell(41, 0, $idioma['Inspeccion'].':', 0, 'L', false, 0);
			
			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
			
			$pdf->MultiCell(133, 0,($rsVentaArchivo['ven_arc_inspeccion']) ? $rsVentaArchivo['ven_arc_inspeccion'] : str_repeat('-', 100) , 0, 'L', false, 1);

			$pdf->Cell(0, 0, '', 0, 1);

		}

		$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
		$pdf->MultiCell(0, 0, $idioma['CondicionAdicional'].':', 0, 'L', false, 1);
		
		$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);

		$pdf->Cell(0, 0, '', 0, 1);

		$tblVentaArchivoCondicionAdicional = new Ventas_Ds_VentaArchivoCondicionAdicional();

		$rsVentaArchivoCondicionAdicional = $tblVentaArchivoCondicionAdicional->Listado([
			'joins' => [ 'condicion_adicional' => true],
			'params' => $this->crearParamsKendo([
				[ 'field' => 'ven_arc_cond_adc__edo_id', 'operator' => 'neq', 'value' => '7'],
				[ 'field' => 'ven_arc_cond_adc__ven_arc_id', 'operator' => 'eq', 'value' => $rsVentaArchivo['ven_arc_id']]
			])
		]);

		if($rsVentaArchivoCondicionAdicional['total'] == 0){

			$pdf->MultiCell(41, 0, '- ', 0, 'R', false, 0);
			$pdf->MultiCell(133, 0, str_repeat('-', 80), 0, 'L', false, 1);

		}else{

			foreach($rsVentaArchivoCondicionAdicional['rs'] as $condicionAdicional){
		
				$pdf->MultiCell(41, 0, '- ', 0, 'R', false, 0);
				$pdf->MultiCell(133, 0, ( (empty($condicionAdicional['ven_arc_cond_adc_descripcion'])) ? ( (empty($condicionAdicional['ven_cond_adc_descripcion'])) ? str_repeat('-', 80) : $condicionAdicional['ven_cond_adc_descripcion']) : $condicionAdicional['ven_arc_cond_adc_descripcion'] ) , 0, 'L', false, 1);

			}

		}

		$pdf->Cell(0, 0, '', 0, 1);

		if(empty($rsVentaArchivo['ven_arc_condicion_especial_ignore'])){

			$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);
		
			$pdf->MultiCell(50, 0, $idioma['CondicionEspecial'].':', 0, 'L', false, 1);

			$pdf->setFont($font_family='cambria',$font_variant='',$font_size=10);
			
			$pdf->Cell(0, 0, '', 0, 1);

			$tblVentaArchivoCondicionEspecial = new Ventas_Ds_VentaArchivoCondicionEspecial();

			$rsVentaArchivoCondicionEspecial = $tblVentaArchivoCondicionEspecial->Listado([
				'joins' => [ 'condicion_especial' => true],
				'params' => $this->crearParamsKendo([
					[ 'field' => 'ven_arc_cond_esp__edo_id', 'operator' => 'neq', 'value' => '7'],
					[ 'field' => 'ven_arc_cond_esp__ven_arc_id', 'operator' => 'eq', 'value' => $rsVentaArchivo['ven_arc_id']]
				])
			]);

			if($rsVentaArchivoCondicionEspecial['total'] == 0){

				$pdf->MultiCell(12, 0, 'a)   ', 0, 'R', false, 0);
				$pdf->MultiCell(167, 0, str_repeat('-', 100), 0, 'L', false, 1);

			}else{

				foreach($rsVentaArchivoCondicionEspecial['rs'] as $key => $condicionEspecial){

					$pdf->MultiCell(12, 0, chr(97 + $key).')   ', 0, 'R', false, 0);
					$pdf->MultiCell(167, 0, ( (empty($condicionEspecial['ven_arc_cond_esp_descripcion'])) ? ( (empty($condicionEspecial['ven_cond_esp_descripcion'])) ? str_repeat('-', 100) : $condicionEspecial['ven_cond_esp_descripcion'] ) : $condicionEspecial['ven_arc_cond_esp_descripcion'] ), 0, 'L', false, 1);

				}

			}

			$pdf->Cell(0, 0, '', 0, 1);

		}

		if($idioma[$rsVentaArchivo['ven_arc_tipo']]['CondicionEspecialDetalle']){

			$pdf->MultiCell(12, 0, '', 0, 'R', false, 0);
			$pdf->MultiCell(167, 0, $idioma[$rsVentaArchivo['ven_arc_tipo']]['CondicionEspecialDetalle'], 0, 'L', false, 1);

		}

		if($idioma[$rsVentaArchivo['ven_arc_tipo']]['ArchivoDetalle']){

			$pdf->Cell(0, 0, '', 0, 1);
			$pdf->MultiCell(0, 0, $idioma[$rsVentaArchivo['ven_arc_tipo']]['ArchivoDetalle'], 0, 'L', false, 1);

		}

		$pdf->Cell(0, 25, '', 0, 1);

		$pdf->setFont($font_family='cambria',$font_variant='B',$font_size=10);

		$identificacionVendedor = ( (empty($rsVentaArchivo['ven_arc_vendedor_numero_identificacion'])) ? ( (empty($rsVentaArchivo['ven_emp_numero_identificacion_v'])) ? '----------------' : $rsVentaArchivo['ven_emp_numero_identificacion_v']) : $rsVentaArchivo['ven_arc_vendedor_numero_identificacion']);

		$tblVentaEmpresa = new Ventas_Ds_VentaEmpresa();

		$rsVentaEmpresa = $tblVentaEmpresa->getRow(['ven_emp_numero_identificacion' => $identificacionVendedor]);

		if($rsVentaEmpresa){

			$tblVentaEmpresaFirmaImagen = new Ventas_Ds_VentaEmpresaFirmaImagen();

			$rsVentaEmpresaFirmaImagen = $tblVentaEmpresaFirmaImagen->getRowNuevo(['ven_emp_firm_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_firm_img_principal =' => 1]);

			if($rsVentaEmpresaFirmaImagen){

				$pdf->SetAlpha(0.5);

				$pdf->Image(DATA_DIR . DS . str_replace('-', '/', $rsVentaEmpresaFirmaImagen['ven_emp_firm_img_temp']) , 25, $pdf->GetY() - 25, 60, 25, '', '', 'L', false, 300, '', false, false, 0, false, false, false);

				$pdf->SetAlpha(1);

			}
			
		}

		$pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'L', false, 0, '', $pdf->GetY() - 10 , true, 0, false, true, 0, 'B');
		$pdf->MultiCell(87, 0, '_______________________________________________________', 0, 'R', false, 1, '', '', true, 0, false, true, 0, 'B');
		
		$pdf->MultiCell(5, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(67, 0, ( (empty($rsVentaArchivo['ven_arc_vendedor_nombre'])) ? ((empty($rsVentaArchivo['ven_emp_nombre_v'])) ? '-----------------------------' : $rsVentaArchivo['ven_emp_nombre_v']) : $rsVentaArchivo['ven_arc_vendedor_nombre'] ) . (($rsVentaArchivo['ven_arc_vendedor_po_uc']) ? '<br>('.$rsVentaArchivo['ven_arc_vendedor_po_uc'].')' : ''), 0, 'C', false, 0);
		$pdf->MultiCell(30, 0, '', 0, 'C', false, 0);
		$pdf->MultiCell(67, 0, ( (empty($rsVentaArchivo['ven_arc_comprador_nombre'])) ? ((empty($rsVentaArchivo['ven_emp_nombre_c'])) ? '-----------------------------' : $rsVentaArchivo['ven_emp_nombre_c']) : $rsVentaArchivo['ven_arc_comprador_nombre'] ) .  (($rsVentaArchivo['ven_arc_comprador_po_uc']) ? '<br>('.$rsVentaArchivo['ven_arc_comprador_po_uc'].')' : '') , 0, 'C', false, 0,'','', true, 0, true);
		$pdf->MultiCell(5, 0, '', 0, 'C', false, 1);

		if($rsVentaEmpresa){

			$tblVentaEmpresaSelloImagen = new Ventas_Ds_VentaEmpresaSelloImagen();

			$rsVentaEmpresaSelloImagen = $tblVentaEmpresaSelloImagen->getRowNuevo(['ven_emp_sell_img__ven_emp_id =' => $rsVentaEmpresa['ven_emp_id'], 'ven_emp_sell_img_principal =' => 1]);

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

		$tblVentaArchivoVersion = new Ventas_Ds_VentaArchivoVersion();
	
		if($rsVentaArchivoVersion['total'] > 0 && $rsVentaArchivoVersion['rs'][0]['ven_arc_v__edo_id'] == ESTADO_REGISTRADO){

            $pdf->Output(DATA_DIR . DS . $rsVentaArchivoVersion['rs'][0]['ven_arc_v_directorio'] , 'F');

		    return $rsVentaArchivo['id'];

        }

		$directorio =  'ventas'. DS . 'archivo' . DS . strtolower($rsVentaArchivo['ven_arc_tipo']) . DS . strtolower($rsVentaArchivo['ven_arc_tipo']) .'_'.$rsVentaArchivo['ven_arc_id'].'_'.(new DateTime('now'))->format('Ymd_His').'.pdf';

        $pdf->Output(DATA_DIR . DS . $directorio , 'F');

        if(file_exists(DATA_DIR . DS . $directorio)){

            $tblVentaArchivoVersion->insert([
				'ven_arc_v__ven_arc_id'	=> $rsVentaArchivo['ven_arc_id'],
				'ven_arc_v_orden'		=> $version ?? 0,
				'ven_arc_v_nombre'		=> $rsVentaArchivo['ven_arc_tipo'].'-'.$rsVentaArchivo['ven_arc_numero'],
				'ven_arc_v_extension'	=> 'pdf',
				'ven_arc_v_directorio'	=> $directorio,
			]);

            return;

        }

        return 'Error de directorio';


    }

	public function ArchivoIdioma($idioma){

		if(!$idioma){ exit(); }

		$libreria = [
			'Español' => [
				'Contrato' => [
					'Titulo' => 'CONTRATO DE VENTA',
					'Numero' => 'N° Contrato',
					'Pago' => 'FORMA DE PAGO',
					'Banco' => 'Banco',
					'Direccion' => 'Dirección',
					'Swift' => 'SWIFT',
					'Beneficiario' => 'Beneficiario',
					'Cuenta' => 'N° de Cuenta',
					'Origen' => 'Puerto de Origen',
					'Destino' => 'Puerto de Destino',
					'FechaEmbarque' => 'Ultima Fecha de Embarque',
					'CondicionEspecialDetalle' => 'Los árbitros aplicarán las disposiciones contenidas en este contrato y los principios de derecho generalmente reconocidos en materia de comercio internacional. No obstante, los árbitros tendrán en cuenta las disposiciones imperativas de la ley del país en el que esté establecido el vendedor, que serían aplicables incluso si las partes sometieran el contrato a una ley extranjera. Los árbitros tendrán en cuenta las disposiciones anteriores en la medida en que incorporen principios universalmente reconocidos y siempre que su aplicación parezca razonable en el contexto del comercio internacional.',
					'ArchivoDetalle' => 'Este contrato podrá ser ejecutado en dos o más ejemplares y será efectivo cuando cada parte haya ejecutado al menos un ejemplar del mismo, cuya firma podrá ser impresa por fax.',
					'DocumentoDetalle' => 'El vendedor deberá presentar para la negociación los siguientes documentos originales',
				],
				'Proforma' => [
					'Titulo' => 'PROFORMA - INVOICE',
					'Numero' => 'N° Proforma',
					'Banco' => 'Banco',
					'Direccion' => 'Dirección',
					'Swift' => 'SWIFT',
					'Beneficiario' => 'Beneficiario',
					'Cuenta' => 'N° de Cuenta',
					'Pago' => 'FORMA DE PAGO',
					// 'Banco' => 'Nombre del Banco',
					// 'Direccion' => 'Dirección del Banco',
					// 'Swift' => 'Código SWIFT',
					// 'Beneficiario' => 'Nombre de la Cuenta',
					// 'Cuenta' => 'Número de Cuenta',
					'Origen' => 'Puerto de Origen',
					'Destino' => 'Puerto de Destino',
					'FechaEmbarque' => 'Ultima Fecha de Embarque',
				],
				'Harina' => [
					'Titulo' => 'CONTRACT',
					'Numero' => 'N° Contrato',
					'Pago' => 'FORMA DE PAGO',
					'Banco' => 'Banco',
					'Direccion' => 'Dirección',
					'Swift' => 'SWIFT',
					'Beneficiario' => 'Beneficiario',
					'Cuenta' => 'N° de Cuenta',
					'Origen' => 'Origen',
					'Destino' => 'Destino',
					'FechaEmbarque' => '&nbsp;Fecha de Embarque&nbsp;',
					'Cantidad' => 'Cantidad',
					'Monto' => 'Importe',
					'ArchivoDetalle' => 'Este contrato podrá ser ejecutado en dos o más ejemplares y será efectivo cuando cada parte haya ejecutado al menos un contraparte.'
				],
				'Talla' => 'Talla',
				'Postal' => 'Código Postal',
				'Vendedor' => 'VENDEDOR',
				'Comprador' => 'COMPRADOR',
				'Correo' => 'e-mail',
				'Origen' => 'Puerto Origen',
				'Destino' => 'Puerto Destino',
				'FechaEmbarque' => 'Ultima Fecha de Embarque',
				'CondicionEmbarque' => 'Condiciones de Embarque',
				'Producto' => 'Descripción del Producto',
				'Precio' => 'Precio Unitario',
				'Cantidad' => 'Cantidad Aprox.',
				'Monto' => 'Monto <br> Aprox.',
				'Direccion' => '(*) Almacén del vendedor ubicado en',
				'Empaque' => 'EMPAQUE',
				'CalidadPeso' => 'CALIDAD & PESO',
				'Documento' => 'DOCUMENTOS',
				//'DocumentoDetalle' => 'El vendedor deberá presentar para la negociación los siguientes documentos originales',
				'Inspeccion' => 'INSPECCIÓN',
				'CondicionAdicional' => 'CONDICIONES ADICIONALES',
				'CondicionEspecial' => 'CONDICIONES ESPECIALES',
				//'CondicionEspecialDetalle' => 'Los árbitros aplicarán las disposiciones contenidas en este contrato y los principios de derecho generalmente reconocidos en materia de comercio internacional. No obstante, los árbitros tendrán en cuenta las disposiciones imperativas de la ley del país en el que esté establecido el vendedor, que serían aplicables incluso si las partes sometieran el contrato a una ley extranjera. Los árbitros tendrán en cuenta las disposiciones anteriores en la medida en que incorporen principios universalmente reconocidos y siempre que su aplicación parezca razonable en el contexto del comercio internacional.',
				//'ArchivoDetalle' => 'Este contrato podrá ser ejecutado en dos o más ejemplares y será efectivo cuando cada parte haya ejecutado al menos un ejemplar del mismo, cuya firma podrá ser impresa por fax.',
				'PiePagina' => 'AV. JAVIER PRADO ESTE NO. 4065 URB. SANTA CONSTANZA SANTIAGO DE SURCO, LIMA 15023, PERU <br> TEL : (51-1) 437-0614 / 437-0615 / 437-0616 FAX : (51-1) 358-8784'
			],
			'Ingles' => [
				'Contrato' => [
					'Titulo' => 'SALES CONTRACT',
					'Numero' => 'Contract No.',
					'Pago' => 'PAYMENT TERMS',
					'Banco' => 'Bank Name',
					'Direccion' => 'Bank Address',
					'Swift' => 'Swift Code',
					'Beneficiario' => 'Account Name',
					'Cuenta' => 'Account Number',
					'Origen' => 'Port of Origin',
					'Destino' => 'Port of Discharge',
					'FechaEmbarque' => 'Latest Date of Shipment',
					'CondicionEspecialDetalle' => 'The arbiters shall apply the provisions contained in this contract and the principles of law generally recognize on international trade. However, the arbitrators shall consider such mandatory provisions of the law of the country where the seller is established, which would be applicable even if the parties submit the agreement to a foreign law. The arbitrators will take the above provisions into account to the extent they embody principles that are universally recognized and provided their application appears reasonable in the context of international trade.',
					'ArchivoDetalle' => 'This contract may be executed in two or more counterparts and will be effective when each party has executed at least one counterpart hereto.',
					'DocumentoDetalle' => 'The seller shall present for negotiation the following original documents',
				],
				'Proforma' => [
					'Titulo' => 'PROFORMA - INVOICE',
					'Numero' => 'N° Proforma',
					'Pago' => 'PAYMENT TERMS',
					'Banco' => 'Bank Name',
					'Direccion' => 'Bank Address',
					'Swift' => 'Swift Code',
					'Beneficiario' => 'Account Name',
					'Cuenta' => 'Account Number',
					'Origen' => 'Port of Origin',
					'Destino' => 'Port of Discharge',
					'FechaEmbarque' => 'Latest Date of Shipment',
				],
				'Harina' => [
					'Titulo' => 'CONTRACT',
					'Numero' => 'Contract No.',
					'Pago' => 'PAYMENT TERMS',
					'Banco' => 'Bank Name',
					'Direccion' => 'Bank Address',
					'Swift' => 'Swift Code',
					'Beneficiario' => 'Account Name',
					'Cuenta' => 'Account Number',
					'Origen' => 'Port of Origin',
					'Destino' => 'Post of Discharge',
					'FechaEmbarque' => 'Latest Date of Shipment',
					'Cantidad' => 'Quantity',
					'Monto' => 'Amount',
					'ArchivoDetalle' => 'This contract may be executed in two or more counterparts and will be effective when each party has executed at least one counterpart hereto.'
				],
				'Talla' => 'Size',
				'Postal' => 'Postal Code',
				'Vendedor' => 'SELLER',
				'Comprador' => 'BUYER',
				'Correo' => 'e-mail',
				'Origen' => 'Port of Origin',
				'Destino' => 'Port of Discharge',
				'FechaEmbarque' => 'Latest Date of Shipment',
				'CondicionEmbarque' => 'Shipping Terms',
				'Producto' => 'Product Description',
				'Precio' => 'Unit Price',
				'Cantidad' => 'Approx Quantity',
				'Monto' => 'Approx. Amount',
				'Direccion' => "(*) Seller's warehouse located at",
				'Empaque' => 'PACKING',
				'CalidadPeso' => 'QUALITY & WEIGHT',
				'Documento' => 'DOCUMENTS',
				'Inspeccion' => 'INSPECTION',
				'CondicionAdicional' => 'ADDITIONAL CONDITIONS',
				'CondicionEspecial' => 'SPECIAL TERMS',
				//'CondicionEspecialDetalle' => 'The arbiters shall apply the provisions contained in this contract and the principles of law generally recognize on international trade. However, the arbitrators shall consider such mandatory provisions of the law of the country where the seller is established, which would be applicable even if the parties submit the agreement to a foreign law. The arbitrators will take the above provisions into account to the extent they embody principles that are universally recognized and provided their application appears reasonable in the context of international trade.',
				//'ArchivoDetalle' => 'This contract may be executed in two or more counterparts and will be effective when each party has executed at least one counterpart hereto.',
				'PiePagina' => 'AV. JAVIER PRADO ESTE NO. 4065 URB. SANTA CONSTANZA SANTIAGO DE SURCO, LIMA 15023, PERU <br> TEL : (51-1) 437-0614 / 437-0615 / 437-0616 FAX : (51-1) 358-8784'
			]
		];

		return $libreria[$idioma];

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

	function formatearNumero($num) {
		// Convertimos a string para analizar los decimales
		$str = (string)$num;
		
		// Verificamos si tiene más de 2 decimales
		if (strpos($str, '.') !== false) {
			$partes = explode('.', $str);
			$decimales = $partes[1];
			
			// Si tiene más de 2 decimales significativos
			if (strlen(rtrim($decimales, '0')) > 2) {
				// Formateamos conservando todos los decimales originales
				return number_format($num, strlen($decimales), '.', ',');
			}
		}
		
		// Caso normal (hasta 2 decimales)
		return number_format($num, 2, '.', ',');
	}
}
