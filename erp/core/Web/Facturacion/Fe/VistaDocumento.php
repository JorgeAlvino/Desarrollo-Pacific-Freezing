<?php
	
class Facturacion_Fe_VistaDocumento
{
	public function render()
	{		

		$volt = new Volt();
		$volt->test_the_if = true;

		$idTipoDocumento = $_SESSION['_prepareDocumento']['tipo_documento'];
		$idDocumento = $_SESSION['_prepareDocumento']['documento_afectado'];
		$rsCliente = $_SESSION['_prepareDocumento']['cliente'];
		$rsCabecera = $_SESSION['_prepareDocumento']['cabecera'];
		$rsDetraccion = $_SESSION['_prepareDocumento']['detraccion'];
		$rsAdicional = $_SESSION['_prepareDocumento']['adicional'];
		$listadoItems = $_SESSION['_prepareDocumento']['detalle'];
		$rsPie = $_SESSION['_prepareDocumento']['pie'];
		$rsTotales = $_SESSION['_prepareDocumento']['totales'];
		$rsGuias = $_SESSION['_prepareDocumento']['guias'];

		$tblFctTipoAfectacionIgv = new Facturacion_Ds_FctTipoAfectacionIgv();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$tblFctTipoUnidadMedidaComercial = new Facturacion_Ds_FctTipoUnidadMedidaComercial();
		$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
		$tblFctDocumento = new Facturacion_Ds_FctDocumento();
		$tblFctDocumentoSerie = new Facturacion_Ds_FctDocumentoSerie();
		$tlbRegistry = new Fw_Ds_Registry();
		$tblCliente = new Main_Ds_Cliente();
		$tblEmpresa = new Empresas_Ds_Empresa();
		$tblEmpresaLocalidad = new Empresas_Ds_EmpresaLocalidad();

		$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']]);
	    
	  $rsLocalidadPrincipal = $tblEmpresaLocalidad->getRow(['eml_emp_id' => $rsEmpresa['emp_id'], 'eml_principal' => 1]);
	  
	  if($rsDetraccion != '')
	  {
	  	$tblFctCodigoBienServicio = new Facturacion_Ds_FctCodigoBienServicio();

	  	$rsFctDetraccion = $tblFctCodigoBienServicio->getRow(['cbs_id' => $rsDetraccion['codigo_bienes_servicios_detraccion']]);

	  	if($rsFctDetraccion !== FALSE)
	  	{
	  		$rsDetraccion['codigo_bienes_servicios_detraccion_sunat'] = $rsFctDetraccion['cbs_codigo'];
	  	}
	  }

		if($rsCliente['id'] != '')
		{
			$tblRuc = new Fw_Ds_Ruc();
			
			$rsClienteDB = $tblRuc->getEmpresaRuc($rsCliente['id']);

			if($rsCliente['tipo'] == '')
			{
				$rsCliente['cliente'] = $rsClienteDB['razon_social'];
    		$rsCliente['tipo_documento_identidad'] = 4;
    		$rsCliente['nro_documento_identidad'] = $rsClienteDB['ruc'];
    		$rsCliente['email'] = '';
    		$rsCliente['direccion'] = $rsClienteDB['direccion'];
			}
		}

		$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdd_id' => $idTipoDocumento]);
		$rsFctDocumentoSerie = $tblFctDocumentoSerie->getSerie($rsCabecera['nro_serie']);

		if($idDocumento != '')
		{
			$rsFctDocumentoAfectado = $tblFctDocumento->getDocumento($idDocumento);

			if($rsFctDocumentoAfectado !== FALSE)
			{
				$fechaEmision = new DateTime($rsFctDocumentoAfectado['doc_fecha_emision']);

				$rsFctDocumentoAfectado['doc_fecha_emision_format'] = $fechaEmision->format('d/m/Y');
			}
		}

		$procentajeIGV = $tlbRegistry->getRegistry('PORCENTAJE_IGV');

    if($procentajeIGV === FALSE)
    {
    	$procentajeIGV = 18;
    }
    
		$rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsCabecera['moneda']]);

		if($rsFctTipoMoneda !== FALSE)
		{
			$simboloMoneda = $rsFctTipoMoneda['tim_simbolo'];
			$terminacionMoneda = $rsFctTipoMoneda['tim_terminacion'];
		}
		else
		{
			$simboloMoneda = 'S/';
			$terminacionMoneda = 'SOLES';
		}

		$esExportacion = FALSE;

		foreach($listadoItems as $key => $item)
		{
			$rsFctTipoAfectacionIgv = $tblFctTipoAfectacionIgv->getRow(['tai_id' => $item['item_afectacion_igv']]);
			
			if($rsFctTipoAfectacionIgv !== FALSE)
			{
				$listadoItems[$key]['item_afectacion_igv_descripcion'] = $rsFctTipoAfectacionIgv['tai_descripcion'];
			}

			$rsFctTipoUnidadMedidaComercial = $tblFctTipoUnidadMedidaComercial->getRow(['tun_id' => $item['item_unidad_medida']]);

			if($rsFctTipoUnidadMedidaComercial !== FALSE)
			{
				$listadoItems[$key]['item_unidad_medida_descripcion'] = $rsFctTipoUnidadMedidaComercial['tun_descripcion'];
			}

			if($rsFctTipoAfectacionIgv['tai_codigo'] == 40) //cuando es exportación
			{
				$esExportacion = TRUE;

				if($rsFctTipoUnidadMedidaComercial['tun_id'] != 1)
				{					
					$unidadMedida = $rsFctTipoUnidadMedidaComercial['tun_descripcion'];
				}
			}

			$listadoItems[$key]['item_valor_unitario'] = $item['item_valor_unitario'];
			$listadoItems[$key]['item_total'] = bmgToDecimal($item['item_total'], 2);
		}

		$cntRowsTotales = 4;

		if($rsTotales != '')
		{
			if($rsTotales['operaciones_inafectas'] != '0.00')
			{
				$cntRowsTotales++;
			}
			if($rsTotales['operaciones_exoneradas'] != '0.00')
			{
				$cntRowsTotales++;
			}
			if($rsTotales['operaciones_gratuitas'] != '0.00')
			{
				$cntRowsTotales++;
			}
			if($rsTotales['operaciones_dscto_total'] != '0.00')
			{
				$cntRowsTotales++;
			}
		}
		if($rsAdicional != '')
		{
			if($rsAdicional['otros_cargos'] != '0.00')
			{
				$cntRowsTotales++;
			}
		}

		$volt->rsEmpresa = $rsEmpresa;
		$volt->rsLocalidadPrincipal = $rsLocalidadPrincipal;
		
		$volt->rsFctDocumentoAfectado = $rsFctDocumentoAfectado;
		$volt->idTipoDocumento = $idTipoDocumento;
		$volt->rsFctDocumentoSerie = $rsFctDocumentoSerie;
		$volt->rsCliente = $rsCliente;
		$volt->rsCabecera = $rsCabecera;
		$volt->rsDetraccion = $rsDetraccion;
		$volt->simboloMoneda = $simboloMoneda;
		$volt->terminacionMoneda = $terminacionMoneda;
		$volt->rsAdicional = $rsAdicional;
		$volt->esExportacion = $esExportacion;
		$volt->listadoItems = $listadoItems;
		$volt->rsPie = $rsPie;
		$volt->cntRowsTotales = $cntRowsTotales;
		$volt->rsTotales = $rsTotales;
		$volt->rsFctTipoDocumento = $rsFctTipoDocumento;
		$volt->procentajeIGV = $procentajeIGV;
		$volt->rsGuias = $rsGuias;
		$volt->unidadMedida = $unidadMedida;

		switch ($idTipoDocumento)
		{
			case 1: //FACTURA
				$contenidoRegistro = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_vista_factura.tpl');
				break;
			
			case 2: //BOLETA
				$contenidoRegistro = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_vista_boleta.tpl');
				break;
			
			case 3: //NOTA CREDITO
				$contenidoRegistro = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_vista_nota_credito.tpl');
				break;
			
			case 4: //NOTA DEBITO
				$contenidoRegistro = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_vista_nota_debito.tpl');
				break;
			
			default:
				$contenidoRegistro = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_vista_factura.tpl');
				break;
		}

		sendJson($contenidoRegistro);

	}
}