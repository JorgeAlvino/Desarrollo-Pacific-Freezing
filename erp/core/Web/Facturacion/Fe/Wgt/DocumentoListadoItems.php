<?php

class Facturacion_Fe_Wgt_DocumentoListadoItems
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];
		$volt= new Volt();
		$volt->test_the_if = true;

		$tblFctDocumentoDetalle = new Facturacion_Ds_FctDocumentoDetalle();
		$tblFctTipoAfectacionIgv = new Facturacion_Ds_FctTipoAfectacionIgv();
		$tblFctTipoUnidadMedidaComercial = new Facturacion_Ds_FctTipoUnidadMedidaComercial();
		$tblFctCodigoProductoSunat = new Facturacion_Ds_FctCodigoProductoSunat();

		if($idDocumento != '')
		{
			$rsFctDocumentoDetalle = $tblFctDocumentoDetalle->getDetalle($idDocumento);
			
			if($rsFctDocumentoDetalle !== FALSE)
			{
				foreach ($rsFctDocumentoDetalle as $key => $value)
				{
					$rsFctCodigoProductoSunat = $tblFctCodigoProductoSunat->getRow(['cps_id' => $value['dod_cps_id']]);

					if($rsFctCodigoProductoSunat !== FALSE)
					{
						$rsFctDocumentoDetalle[$key]['item_codigo_sunat'] = $rsFctCodigoProductoSunat['cps_codigo_producto'];
						$rsFctDocumentoDetalle[$key]['item_codigo_sunat_descripcion'] = $rsFctCodigoProductoSunat['cps_producto'];
					}

					$rsFctDocumentoDetalle[$key]['dod_cantidad'] = ftnFormatDecimal($value['dod_cantidad']);
					$rsFctDocumentoDetalle[$key]['dod_valor_unitario'] = ftnFormatDecimal($value['dod_valor_unitario']);
					$rsFctDocumentoDetalle[$key]['dod_sub_total'] = ftnFormatDecimal($value['dod_sub_total']);
				}


				$volt->listadoItems = $rsFctDocumentoDetalle;

				$volt->modificacion = 1;
			}
		}
		else
		{
			$listadoItems = $_SESSION['_prepareDocumento']['detalle'];

			foreach($listadoItems as $key => $item)
			{
				$listadoItems[$key]['index'] = $key;

				$rsFctCodigoProductoSunat = $tblFctCodigoProductoSunat->getRow(['cps_id' => $item['item_id_codigo_sunat']]);

				if($rsFctCodigoProductoSunat !== FALSE)
				{
					$listadoItems[$key]['item_codigo_sunat'] = $rsFctCodigoProductoSunat['cps_codigo_producto'];
					$listadoItems[$key]['item_codigo_sunat_descripcion'] = $rsFctCodigoProductoSunat['cps_producto'];
				}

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
			}

	    $volt->listadoItems = $listadoItems;

	    $volt->modificacion = 0;
		}

    return $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_documento_listado_items.tpl');
	}
}