<?php

class Produccion_Fe_Wgt_PdfGeneracionProgramacionOrdenProduccionGuiaXml extends Produccion_Fe_Svc_ProcesosProduccion
{
	 
    public function render($id = '')
    {

		if($id == ''){
			exit();
		}

        $tblProduccionProgramacionOrdenProduccionGuia = new Produccion_Ds_ProduccionProgramacionOrdenProduccionGuia();

        $rsProduccionProgramacionOrdenProduccionGuia = $tblProduccionProgramacionOrdenProduccionGuia->Listado([
            'params' => $this->crearParamsKendo([
                [ 'field' => 'prod_prog_ord_prod_gui__edo_id', 'operator' => 'neq', 'value' => '7'],
                [ 'field' => 'prod_prog_ord_prod_gui_id', 'operator' => 'eq', 'value' => $id]
            ])
        ]);

        if($rsProduccionProgramacionOrdenProduccionGuia['total'] == 0){
            exit();
        }

		$pdf = new MyTCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false); // Nueva Class creado exclusivo para esta plantilla

		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(false);

		//$pdf->SetMargins(18, 35, 18);
		
		$pdf->AddPage('P', 'A4');

        $datosXML = $this->ObtenerTipoXml(DATA_DIR . DS . $rsProduccionProgramacionOrdenProduccionGuia['rs'][0]['prod_prog_ord_prod_gui_directorio_xml'] . '.' . $rsProduccionProgramacionOrdenProduccionGuia['rs'][0]['prod_prog_ord_prod_gui_extension_xml']);

        $pdf->SetFillColor(214, 214, 214);
        
        $pdf->MultiCell(0, 0, '<b>Guia de Remisión Electronica (GRE)</b>', 0, 'C', 1, 1, '', '', true , 0, true);
        $pdf->MultiCell(50, 0, '<b>Tipo Documento:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(45, 0, $datosXML['datos']['tipo_documento'], 0, 'L', 0, 0, '', '', true);
        $pdf->MultiCell(40, 0, '<b>Numero:</b>', 0, 'L', 0, 0, '', '', true, 0, true);

        if($datosXML['datos']['numeracion']){
            $pdf->MultiCell(140, 0, $datosXML['datos']['numeracion'], 0, 'L', 0, 1, '', '', true);
        } else {

            if($rsProduccionProgramacionOrdenProduccionGuia['rs'][0]['prod_prog_ord_prod_gui_numero_xml']){

                $pdf->SetTextColor(135, 206, 235); // Texto celeste
                $pdf->MultiCell(55, 0, $rsProduccionProgramacionOrdenProduccionGuia['rs'][0]['prod_prog_ord_prod_gui_numero_xml'], 0, 'L', 0, 1, '', '', true);

            }else{

                $pdf->SetTextColor(255, 0, 0); // Texto rojo
                $pdf->MultiCell(55, 0, '----------', 0, 'L', 0, 1, '', '', true);

            }

            $pdf->SetTextColor(0, 0, 0); // Texto negro
        }

        $pdf->MultiCell(50, 0, '<b>Fecha de Emisión:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(45, 0, $datosXML['datos']['fecha_emision'], 0, 'L', 0, 0, '', '', true);
        $pdf->MultiCell(40, 0, '<b>Hora de Emisión:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(55, 0, $datosXML['datos']['hora_emision'], 0, 'L', 0, 1, '', '', true);

        $pdf->MultiCell(50, 0, '<b>Observaciones:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['observaciones'], 0, 'L', 0, 1, '', '', true);

        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);

        $pdf->MultiCell(0, 0, '<b>Remitente</b>', 0, 'L', 1, 1, '', '', true, 0, true);
        $pdf->MultiCell(50, 0, '<b>Tipo Documento:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(45, 0, $datosXML['datos']['remitente']['tipo_documento'], 0, 'L', 0, 0, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Numero Documento:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(55, 0, $datosXML['datos']['remitente']['numero_documento'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Razon Social:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['remitente']['razon_social'], 0, 'L', 0, 1, '', '', true);

        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);

        $pdf->MultiCell(0, 0, '<b>Destinatario</b>', 0, 'L', 1, 1, '', '', true, 0, true);
        $pdf->MultiCell(50, 0, '<b>Tipo Documento:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(45, 0, $datosXML['datos']['destinatario']['tipo_documento'], 0, 'L', 0, 0, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Numero Documento:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(55, 0, $datosXML['datos']['destinatario']['numero_documento'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Razon Social:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['destinatario']['razon_social'], 0, 'L', 0, 1, '', '', true);

        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);

        $pdf->MultiCell(0, 0, '<b>Envio</b>', 0, 'L', 1, 1, '', '', true, 0, true);
        $pdf->MultiCell(50, 0, '<b>Motivo:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['envio']['motivo'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Descripción:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['envio']['descripcion'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 11, '<b>Peso Bruto Item Seleccionados:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 11, $datosXML['datos']['envio']['peso_bruto_items_seleccionados'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 11, '<b>Unidad de Medida Item Seleccionados:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 11, $datosXML['datos']['envio']['unidad_medida_items_seleccionados'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 11, '<b>Sustento Diferencia de Carga:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 11, $datosXML['datos']['envio']['sustento_diferencia_carga'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Peso Bruto Total:</b>', 0, 'L', 0, 0, '', '', true, 0, true);

        if($datosXML['datos']['envio']['peso_bruto_total']){
            $pdf->MultiCell(140, 11, $datosXML['datos']['envio']['peso_bruto_total'], 0, 'L', 0, 1, '', '', true);
        } else {

            if($rsProduccionProgramacionOrdenProduccionGuia['rs'][0]['prod_prog_ord_prod_gui_peso_bruto_xml']){

                $pdf->SetTextColor(135, 206, 235); // Texto rojo
                $pdf->MultiCell(140, 11, $rsProduccionProgramacionOrdenProduccionGuia['rs'][0]['prod_prog_ord_prod_gui_peso_bruto_xml'], 0, 'L', 0, 1, '', '', true);

            }else{

                $pdf->SetTextColor(255, 0, 0); // Texto rojo
                $pdf->MultiCell(140, 11, '----------', 0, 'L', 0, 1, '', '', true);

            }

            $pdf->SetTextColor(0, 0, 0); // Texto negro
        }

        $pdf->MultiCell(50, 0, '<b>Unidad Medida Total:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['envio']['unidad_medida_total'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Número de Bultos:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['envio']['numero_bultos'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 11, '<b>Número de Contenedor:</b>', 0, 'L', 0, 0, '', '', true, 0, true);

        if($datosXML['datos']['envio']['numero_contenedor']){
            $pdf->MultiCell(140, 11, $datosXML['datos']['envio']['numero_contenedor'], 0, 'L', 0, 1, '', '', true);
        } else {

            if($rsProduccionProgramacionOrdenProduccionGuia['rs'][0]['prod_prog_ord_prod_gui_fcl_xml']){

                $pdf->SetTextColor(135, 206, 235); // Texto rojo
                $pdf->MultiCell(140, 11, $rsProduccionProgramacionOrdenProduccionGuia['rs'][0]['prod_prog_ord_prod_gui_fcl_xml'], 0, 'L', 0, 1, '', '', true);

            }else{

                $pdf->SetTextColor(255, 0, 0); // Texto rojo
                $pdf->MultiCell(140, 11, '----------', 0, 'L', 0, 1, '', '', true);

            }

            $pdf->SetTextColor(0, 0, 0); // Texto negro
        }

        $pdf->MultiCell(50, 0, '<b>Número de Precinto:</b>', 0, 'L', 0, 0, '', '', true, 0, true);

        if($datosXML['datos']['envio']['numero_precinto']){
            $pdf->MultiCell(140, 11, $datosXML['datos']['envio']['numero_precinto'], 0, 'L', 0, 1, '', '', true);
        } else {

            if($rsProduccionProgramacionOrdenProduccionGuia['rs'][0]['prod_prog_ord_prod_gui_linea_xml']){

                $pdf->SetTextColor(135, 206, 235); // Texto rojo
                $pdf->MultiCell(140, 11, $rsProduccionProgramacionOrdenProduccionGuia['rs'][0]['prod_prog_ord_prod_gui_linea_xml'], 0, 'L', 0, 1, '', '', true);

            }else{

                $pdf->SetTextColor(255, 0, 0); // Texto rojo
                $pdf->MultiCell(140, 11, '----------', 0, 'L', 0, 1, '', '', true);

            }

            $pdf->SetTextColor(0, 0, 0); // Texto negro
        }

        $pdf->MultiCell(50, 0, '<b>Modalidad de Traslado:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['envio']['modalidad_translado'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Fecha de Inicio:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['envio']['fecha_inicio'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Fecha de Entrega:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['envio']['fecha_entrega'], 0, 'L', 0, 1, '', '', true);

        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);

        $pdf->MultiCell(0, 0, '<b>Transportista</b>', 0, 'L', 1, 1, '', '', true, 0, true);
        $pdf->MultiCell(50, 0, '<b>Tipo de Documento:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(45, 0, $datosXML['datos']['transportista']['tipo_documento'], 0, 'L', 0, 0, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Numero de Documento:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(55, 0, $datosXML['datos']['transportista']['numero_documento'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Razon Social:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['transportista']['razon_social'], 0, 'L', 0, 1, '', '', true);

        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);

        $pdf->MultiCell(0, 0, '<b>Conductor</b>', 0, 'L', 1, 1, '', '', true, 0, true);
        $pdf->MultiCell(50, 0, '<b>Tipo:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['conductor']['tipo'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Tipo de Documento:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(45, 0, $datosXML['datos']['conductor']['tipo_documento'], 0, 'L', 0, 0, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Numero de Documento:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(55, 0, $datosXML['datos']['conductor']['numero_documento'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Nombres:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['conductor']['nombres'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Apellidos:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['conductor']['apellidos'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Numero de Licencia:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['conductor']['numero_licencia'], 0, 'L', 0, 1, '', '', true);

        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);

        $pdf->MultiCell(0, 0, '<b>Punto de Partida:</b>', 0, 'L', 1, 1, '', '', true, 0, true);
        $pdf->MultiCell(50, 0, '<b>Ubigeo:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['punto_partida']['ubigeo'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Dirección:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['punto_partida']['direccion'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Número Ruc:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['punto_partida']['numero_ruc'], 0, 'L', 0, 1, '', '', true);

        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);

        $pdf->MultiCell(0, 0, '<b>Punto de Llegada</b>', 0, 'L', 1, 1, '', '', true, 0, true);
        $pdf->MultiCell(50, 0, '<b>Ubigeo:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['punto_llegada']['ubigeo'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Dirección:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['punto_llegada']['direccion'], 0, 'L', 0, 1, '', '', true);
        $pdf->MultiCell(50, 0, '<b>Número Ruc:</b>', 0, 'L', 0, 0, '', '', true, 0, true);
        $pdf->MultiCell(140, 0, $datosXML['datos']['punto_llegada']['numero_ruc'], 0, 'L', 0, 1, '', '', true);

        $pdf->Cell(0, 0, '', 0, 1, 'C', 0, '', 0);

        $pdf->MultiCell(0, 0, '<b>Items</b>', 1, 'C', 1, 1, '', '', true, 0, true);
        $pdf->MultiCell(10, 0, '<b>N°</b>', 1, 'C', 1, 0, '', '', true, 0, true);
        $pdf->MultiCell(30,0, '<b>Cantidad</b>', 1, 'C', 1, 0, '', '', true, 0, true);
        $pdf->MultiCell(30,0, '<b>Unidad</b>', 1, 'C', 1, 0, '', '', true, 0, true);
        $pdf->MultiCell(120,0, '<b>Descripción</b>', 1, 'C', 1, 1, '', '', true, 0, true);

        if($datosXML['datos']['items'] != null && count($datosXML['datos']['items']) > 0){

            foreach ($datosXML['datos']['items'] as $key => $item) {

                $yInicial = $pdf->GetY();

				// Escribir HTML en un buffer (sin imprimir realmente)
				$pdf->startTransaction();
				$pdf->writeHTMLCell(91, 0, '', '', $item['descripcion'], 0, 1, false, true, '');
				$yFinal = $pdf->GetY();
				$pdf->rollbackTransaction(true); 
				
				$alturaEstimada = ceil($yFinal - $yInicial) + 5; // 50

                $pdf->MultiCell(10,$alturaEstimada, $key + 1 , 1, 'C', 0, 0, '', '', true, 0, false, false,$alturaEstimada, 'M');
                $pdf->MultiCell(30,$alturaEstimada, $item['cantidad'], 1, 'C', 0, 0, '', '', true, 0, false, false,$alturaEstimada, 'M');
                $pdf->MultiCell(30,$alturaEstimada, $item['unidad_medida'], 1, 'C', 0, 0, '', '', true, 0, false, false,$alturaEstimada, 'M');
                $pdf->MultiCell(120,$alturaEstimada, $item['descripcion'], 1, 'C', 0, 1, '', '', true, 0, false, false,$alturaEstimada, 'M');
              
            }

        }

		$directorio =  $rsProduccionProgramacionOrdenProduccionGuia['rs'][0]['prod_prog_ord_prod_gui_directorio_xml'].'.pdf';

        $pdf->Output(DATA_DIR . DS . $directorio , 'F');

        if(file_exists(DATA_DIR . DS . $directorio)){

            $tblProduccionProgramacionOrdenProduccionGuia->update([ 'prod_prog_ord_prod_gui_directorio_pdf_xml' => $directorio], ['conditions' => 'prod_prog_ord_prod_gui_id = ?', 'bind' => [$id]]);

            return;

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
