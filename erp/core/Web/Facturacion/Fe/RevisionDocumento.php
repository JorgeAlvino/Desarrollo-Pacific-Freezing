<?php
	
class Facturacion_Fe_RevisionDocumento
{
	public function render()
	{

		$volt = new Volt();

		$volt->test_the_if = true;

		$idDocumento = bmgPrm(2);

		$tblEmpresa = new Empresas_Ds_Empresa();
		$tblEmpresaLocalidad = new Empresas_Ds_EmpresaLocalidad();
		$tblFctDocumento = new Facturacion_Ds_FctDocumento();
		$tlbRegistry = new Fw_Ds_Registry();
		$tblFctDocumentoGuia = new Facturacion_Ds_FctDocumentoGuia();

		$rsFctDocumento = $tblFctDocumento->getDocumento($idDocumento);		
		$procentajeIGV = $tlbRegistry->getRegistry('PORCENTAJE_IGV');
		$idTipoDocumento = $tblFctDocumento->getTipoDocumento($idDocumento);

    if($procentajeIGV === FALSE)
    {
    	$procentajeIGV = 18;
    }

		$cntRowsTotales = 4;

		if($rsFctDocumento != '')
		{
			$rsGuias = $tblFctDocumentoGuia->getAll(['dog_doc_id' => $rsFctDocumento['doc_id']]);

			if($rsFctDocumento['doc_total_inafectas'] != '0.00')
			{
				$cntRowsTotales++;
			}
			if($rsFctDocumento['doc_total_exoneradas'] != '0.00')
			{
				$cntRowsTotales++;
			}
			if($rsFctDocumento['doc_total_gratuitas'] != '0.00')
			{
				$cntRowsTotales++;
			}
			if($rsFctDocumento['doc_dscto_total'] != '0.00')
			{
				$cntRowsTotales++;
			}

			if($rsAdicional['doc_otros_cargos'] != '0.00')
			{
				$cntRowsTotales++;
			}

			$rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsFctDocumento['doc_emp_id']]);

			$rsLocalidadPrincipal = $tblEmpresaLocalidad->getRow(['eml_emp_id' => $rsEmpresa['emp_id'], 'eml_principal' => 1]);

			if($rsFctDocumento['doc_fecha_emision'] != '')
			{
				$fechaEmision = DateTime::createFromFormat('Y-m-d', $rsFctDocumento['doc_fecha_emision']);

				$rsFctDocumento['doc_fecha_emision_format'] = $fechaEmision->format('d/m/Y');
			}

			if($rsFctDocumento['doc_fecha_embarque'] != '')
			{
				$fechaEmbarque = DateTime::createFromFormat('Y-m-d', $rsFctDocumento['doc_fecha_embarque']);

				$rsFctDocumento['doc_fecha_embarque_format'] = $fechaEmbarque->format('d/m/Y');
			}

			if($rsFctDocumento['doc_detraccion_fecha_descarga'] != '')
			{
				$fechaDetraccionDescarga = DateTime::createFromFormat('Y-m-d', $rsFctDocumento['doc_detraccion_fecha_descarga']);

				$rsFctDocumento['doc_detraccion_fecha_descarga_format'] = $fechaDetraccionDescarga->format('d/m/Y');
			}

			$rsFctDocumento['doc_peso_neto'] = ftnFormatDecimal($rsFctDocumento['doc_peso_neto']);
			$rsFctDocumento['doc_peso_bruto'] = ftnFormatDecimal($rsFctDocumento['doc_peso_bruto']);

			$esExportacion = FALSE;

			if($rsFctDocumento['detalle'] != '')
			{
				foreach ($rsFctDocumento['detalle'] as $key => $item)
				{
					$rsFctDocumento['detalle'][$key]['dod_cantidad'] = ftnFormatDecimal($item['dod_cantidad']);
					$rsFctDocumento['detalle'][$key]['dod_valor_unitario'] = ftnFormatDecimal($item['dod_valor_unitario']);
					
					if($item['dod_tai_id'] == 18)
					{
						$esExportacion = TRUE;

						if($item['tun_id'] != 1)
						{								
							$unidadMedida = $item['tun_descripcion'];
						}
					}
				}
			}
		}

		
		$volt->tipo = 2;
		$volt->rsEmpresa = $rsEmpresa;
		$volt->rsLocalidadPrincipal = $rsLocalidadPrincipal;
		$volt->esExportacion = $esExportacion;
		$volt->rsGuias = $rsGuias;
		$volt->unidadMedida = $unidadMedida;
		
		$volt->rsFctDocumento = $rsFctDocumento;
		$volt->procentajeIGV = $procentajeIGV;
		$volt->cntRowsTotales = $cntRowsTotales;
		
		switch ($idTipoDocumento)
		{
			case 1: //FACTURA
				$contenidoVer = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_ver_factura.tpl');
				break;
			
			case 2: //BOLETA
				$contenidoVer = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_ver_boleta.tpl');
				break;
			
			case 3: //NOTA CREDITO
				$rsFctDocumentoAfectado = $tblFctDocumento->getRow(['doc_id' => $rsFctDocumento['doc_doc_id_modifica']]);

				$volt->rsFctDocumentoAfectado = $rsFctDocumentoAfectado;

				$contenidoVer = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_ver_nota_credito.tpl');
				break;
			
			case 4: //NOTA DEBITO
				$rsFctDocumentoAfectado = $tblFctDocumento->getRow(['doc_id' => $rsFctDocumento['doc_doc_id_modifica']]);

				$volt->rsFctDocumentoAfectado = $rsFctDocumentoAfectado;

				$contenidoVer = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_ver_nota_debito.tpl');
				break;
			
			default:
				$contenidoVer = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_ver_factura.tpl');
				break;
		}

		sendJson($contenidoVer);

    //return $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_factura.tpl');

	}
}