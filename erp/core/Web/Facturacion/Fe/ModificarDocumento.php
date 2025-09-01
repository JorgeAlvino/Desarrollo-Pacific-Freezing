<?php
	
class Facturacion_Fe_ModificarDocumento
{
	public function render()
	{
		$volt= new Volt();
    $volt->test_the_if = true;

		$idDocumento = bmgPrm(2);

		$tblFctCodigoTipoOperacion = new Facturacion_Ds_FctCodigoTipoOperacion();
		$tblFctTipoAfectacionIgv = new Facturacion_Ds_FctTipoAfectacionIgv();
		$tblFctDocumento = new Facturacion_Ds_FctDocumento();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$tblFctTipoUnidadMedidaComercial = new Facturacion_Ds_FctTipoUnidadMedidaComercial();
		$tblFctDocumentoSerie = new Facturacion_Ds_FctDocumentoSerie();
		$tlbRegistry = new Fw_Ds_Registry();
		$tblFctCodigosBienServicio = new Facturacion_Ds_FctCodigoBienServicio();

		$idTipoDocumento = $tblFctDocumento->getTipoDocumento($idDocumento);

		$rsFctCodigoTipoOperacion = $tblFctCodigoTipoOperacion->getAll(['cto_estado' => 1]);
		$rsFctTipoAfectacionIgv = $tblFctTipoAfectacionIgv->getAll();
		$rsFctDocumento  = $tblFctDocumento->getDocumento($idDocumento);
		$rsFctTipoMoneda = $tblFctTipoMoneda->getAll();
		$rsTipoUnidadMedidaComercial = $tblFctTipoUnidadMedidaComercial->getAll();
		//$rsFctDocumentoSerie = $tblFctDocumentoSerie->getAll(['dos_emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], 'dos_tdd_id' => $rsFctDocumento['doc_tdd_id']]);
		$rsFctDocumentoSerie = $tblFctDocumentoSerie->getAll(['dos_emp_id' => $rsFctDocumento['doc_emp_id'], 'dos_tdd_id' => $rsFctDocumento['doc_tdd_id']]);
		$rsFctCodigosBienServicio = $tblFctCodigosBienServicio->getAll();
		$rsTiposGuias = SUNAT_TIPOS_GUIA_OTROS;


		if($rsFctDocumento['doc_detraccion_fecha_descarga'] != '')
		{
			$detraccionFechaDescarga = DateTime::createFromFormat('Y-m-d', $rsFctDocumento['doc_detraccion_fecha_descarga']);
			$rsFctDocumento['doc_detraccion_fecha_descarga_format'] = $detraccionFechaDescarga->format('d/m/Y');
		}

		$volt->rsFctDocumento = $rsFctDocumento;
		$volt->rsFctTipoMoneda = $rsFctTipoMoneda;
		$volt->rsFctDocumentoSerie = $rsFctDocumentoSerie;
		$volt->rsFctCodigoTipoOperacion = $rsFctCodigoTipoOperacion;
		$volt->rsFctTipoAfectacionIgv = $rsFctTipoAfectacionIgv;
		$volt->rsTipoUnidadMedidaComercial = $rsTipoUnidadMedidaComercial;
		$volt->rsFctCodigosBienServicio = $rsFctCodigosBienServicio;
		$volt->rsTiposGuias = $rsTiposGuias;

		switch ($idTipoDocumento)
		{
			case 1: //FACTURA

				$contenidoModificar = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_modificar_factura.tpl');
				break;
			
			case 2: //BOLETA
				$contenidoModificar = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_modificar_boleta.tpl');
				break;
			
			case 3: //NOTA CREDITO
				$tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();
				$rsFctTipoNotaCredito = $tblFctTipoNotaCredito->getAll();

				$rsFctDocumentoAfectado = $tblFctDocumento->getRow(['doc_id' => $rsFctDocumento['doc_doc_id_modifica']]);
				
				$volt->rsFctTipoNotaCredito = $rsFctTipoNotaCredito;
				$volt->rsFctDocumentoAfectado = $rsFctDocumentoAfectado;

				$contenidoModificar = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_modificar_nota_credito.tpl');
				break;
			
			case 4: //NOTA DEBITO
				$tblFctTipoNotaDebito = new Facturacion_Ds_FctTipoNotaDebito();
				$rsFctTipoNotaDebito = $tblFctTipoNotaDebito->getAll();

				$rsFctDocumentoAfectado = $tblFctDocumento->getRow(['doc_id' => $rsFctDocumento['doc_doc_id_modifica']]);
				
				$volt->rsFctTipoNotaDebito = $rsFctTipoNotaDebito;
				$volt->rsFctDocumentoAfectado = $rsFctDocumentoAfectado;

				$contenidoModificar = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_modificar_nota_debito.tpl');
				break;
			
			default:
				$contenidoModificar = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_modificar_factura.tpl');
				break;
		}

		sendJson($contenidoModificar);
	}
}