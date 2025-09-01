<?php
	
class Facturacion_Fe_VerDocumento
{
	public function render()
	{		
		$idDocumento = bmgPrm(2);

		$tblFctDocumento = new Facturacion_Ds_FctDocumento();

		$verDocumento = $tblFctDocumento->verificarVerDocumento($idDocumento);

		$volt = new Volt();
		
		$volt->test_the_if = true;

		$volt->verDocumento = $verDocumento;

		if($verDocumento)
		{
			$tblEmpresa = new Empresas_Ds_Empresa();
			$tblEmpresaLocalidad = new Empresas_Ds_EmpresaLocalidad();
			$tlbRegistry = new Fw_Ds_Registry();
			$tblFctDocumentoGuia = new Facturacion_Ds_FctDocumentoGuia();
			$tblPersona = new Personas_Ds_Persona();
			$tblFctDocumentoAprobacion = new Facturacion_Ds_FctDocumentoAprobacion();

			$rsFctDocumento = $tblFctDocumento->getDocumento($idDocumento);
			$procentajeIGV = $tlbRegistry->getRegistry('PORCENTAJE_IGV');
			$idTipoDocumento = $tblFctDocumento->getTipoDocumento($idDocumento);

			$rsPersonaCreador = $tblPersona->getPersonaOrganizacionAreaCargo($rsFctDocumento['doc_prs_id_creador']);
			$rsAprobaciones = $tblFctDocumentoAprobacion->getAprobaciones($rsFctDocumento['doc_id']);

	    if($procentajeIGV === FALSE)
	    {
	    	$procentajeIGV = 18;
	    }

			$cntRowsTotales = 4;

			if($rsFctDocumento != '')
			{
				$rsGuias = $tblFctDocumentoGuia->getAll(['dog_doc_id' => $rsFctDocumento['doc_id']]);

				if($rsFctDocumento['doc_total_anticipos'] != '0.00')
				{
					$cntRowsTotales++;
				}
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
				
				$fechaRegistro = new DateTime($rsFctDocumento['doc_fecha_registro'] . ' ' . $rsFctDocumento['doc_hora_registro']);

				$rsFctDocumento['doc_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
				$rsFctDocumento['doc_hora_registro_format'] = $fechaRegistro->format('G:i A');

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
					$fechaEmbarque = DateTime::createFromFormat('Y-m-d', $rsFctDocumento['doc_detraccion_fecha_descarga']);

					$rsFctDocumento['doc_detraccion_fecha_descarga_format'] = $fechaEmbarque->format('d/m/Y');
				}

				if($rsFctDocumento['doc_detraccion_fecha_consumo'] != '')
				{
					$fechaEmbarque = DateTime::createFromFormat('Y-m-d', $rsFctDocumento['doc_detraccion_fecha_consumo']);

					$rsFctDocumento['doc_detraccion_fecha_consumo_format'] = $fechaEmbarque->format('d/m/Y');
				}

				//$rsFctDocumento['doc_peso_neto'] = ftnFormatDecimal($rsFctDocumento['doc_peso_neto']);
				//$rsFctDocumento['doc_peso_bruto'] = ftnFormatDecimal($rsFctDocumento['doc_peso_bruto']);


				$esExportacion = FALSE;

				if($rsFctDocumento['doc_estado'] == 0)
				{
					$estado = FCT_DOCUMENTO_ESTADO_REGISTRADO;
					$estadoColor = '<i class="mdl-circle-min-_ext mdl-bgc-dsilverl-_ext"></i>';
				}
				elseif($rsFctDocumento['doc_estado'] == 1)
				{
					$estado = FCT_DOCUMENTO_ESTADO_INGRESADO;
					$estadoColor = '<i class="mdl-circle-min-_ext mdl-bgc-blue-_ext"></i>';
				}
				elseif($rsFctDocumento['doc_estado'] == 2) //Deprecated
				{
					$estado = FCT_DOCUMENTO_ESTADO_APROBACION_PARCIAL;
					$estadoColor = '<i class="mdl-circle-min-_ext mdl-bgc-greenl-_ext"></i>';
				}
				elseif($rsFctDocumento['doc_estado'] == 3)
				{
					$estado = FCT_DOCUMENTO_ESTADO_APROBADO;
					$estadoColor = '<i class="mdl-circle-min-_ext mdl-bgc-green-_ext"></i>';
				}

				$rsFctDocumento['doc_estado_format'] = $estado;
				$rsFctDocumento['doc_estado_color'] = $estadoColor;


				if($rsFctDocumento['doc_estado_sunat'] == 0)
        {
        	$tplEstadoSunat = '<i class="mdl-circle-min-_ext mdl-bgc-silver-_ext"></i> ';
        }
        elseif($rsFctDocumento['doc_estado_sunat'] == 1)
        {
        	$tplEstadoSunat = '<i class="mdl-circle-min-_ext mdl-bgc-oreange-_ext"></i> ';
        }
        elseif($rsFctDocumento['doc_estado_sunat'] == 2)
        {
        	$tplEstadoSunat = '<i class="mdl-circle-min-_ext mdl-bgc-red-_ext"></i> ';
        }
        elseif($rsFctDocumento['doc_estado_sunat'] == 3)
        {
        	$tplEstadoSunat = '<i class="mdl-circle-min-_ext mdl-bgc-turquoise-_ext"></i> ';
        }
        elseif($rsFctDocumento['doc_estado_sunat'] == 4)
        {
         	$tplEstadoSunat = '<i class="mdl-circle-min-_ext mdl-bgc-greend-_ext"></i> ';
        }

        $rsFctDocumento['doc_estado_sunat_format'] = SUNAT_DOCUMENTO_ESTADOS[$rsFctDocumento['doc_estado_sunat']];

        $rsFctDocumento['doc_estado_sunat_color'] = $tplEstadoSunat;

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

			
			$volt->tipo = 1;
			$volt->rsEmpresa = $rsEmpresa;
			$volt->rsLocalidadPrincipal = $rsLocalidadPrincipal;
			$volt->esExportacion = $esExportacion;
			$volt->rsGuias = $rsGuias;
			$volt->unidadMedida = $unidadMedida;

			$volt->rsFctDocumento = $rsFctDocumento;
			$volt->procentajeIGV = $procentajeIGV;
			$volt->cntRowsTotales = $cntRowsTotales;
			$volt->rsPersonaCreador = $rsPersonaCreador;
			$volt->rsAprobaciones = $rsAprobaciones;
			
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
					$tblFctTipoNotaDebito = new Facturacion_Ds_FctTipoNotaDebito();

					$rsFctDocumentoAfectado = $tblFctDocumento->getRow(['doc_id' => $rsFctDocumento['doc_doc_id_modifica']]);
					$rsFctTipoNotaDebito = $tblFctTipoNotaDebito->getRow(['tnd_id' => $rsFctDocumento['doc_tnd_id']]);

					$volt->rsFctDocumentoAfectado = $rsFctDocumentoAfectado;
					$volt->rsFctTipoNotaDebito = $rsFctTipoNotaDebito;
					
					$contenidoVer = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_ver_nota_debito.tpl');
					break;
				
				default:
					$contenidoVer = $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'contenido_ver_factura.tpl');
					break;
			}
		}
		else
		{
			$volt->msj_error = 'No tiene acceso a ver este documento.';

			$contenidoVer = $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'error.tpl');
		}

		sendJson($contenidoVer);

	}
}
