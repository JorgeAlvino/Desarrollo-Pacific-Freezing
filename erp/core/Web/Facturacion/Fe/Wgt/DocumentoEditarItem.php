<?php

class Facturacion_Fe_Wgt_DocumentoEditarItem
{
	public function render()
	{		
		$volt= new Volt();
		$volt->test_the_if = true;

		$tblFctDocumentoDetalle = new Facturacion_Ds_FctDocumentoDetalle();
		$tblFctTipoAfectacionIgv = new Facturacion_Ds_FctTipoAfectacionIgv();
		$tblFctTipoUnidadMedidaComercial = new Facturacion_Ds_FctTipoUnidadMedidaComercial();
		$tblFctCodigoProductoSunat = new Facturacion_Ds_FctCodigoProductoSunat();

		$rsFctTipoAfectacionIgv = $tblFctTipoAfectacionIgv->getAll();
		$rsTipoUnidadMedidaComercial = $tblFctTipoUnidadMedidaComercial->getAll();

		if($_POST['RD_iptIdItem'] != '' && $_POST['RD_iptIdDocumento'] != '')
		{
			$rsFctDocumentoDetalle = $tblFctDocumentoDetalle->getRow(['dod_id' => $_POST['RD_iptIdItem'], 'dod_doc_id' => $_POST['RD_iptIdDocumento']]);

			if($rsFctDocumentoDetalle !== FALSE)
			{
				$rsFctDocumentoDetalle['dod_cantidad'] = ftnFormatDecimal($rsFctDocumentoDetalle['dod_cantidad']);
				$rsFctDocumentoDetalle['dod_valor_unitario'] = ftnFormatDecimal($rsFctDocumentoDetalle['dod_valor_unitario']);
				$rsFctDocumentoDetalle['dod_sub_total'] = ftnFormatDecimal($rsFctDocumentoDetalle['dod_sub_total']);

				$rsFctCodigoProductoSunat = $tblFctCodigoProductoSunat->getRow(['cps_id' => $rsFctDocumentoDetalle['dod_cps_id']]);

				if($rsFctCodigoProductoSunat !== FALSE)
				{
					$rsFctDocumentoDetalle['dod_cps_id'] = $rsFctCodigoProductoSunat['cps_id'];
					$rsFctDocumentoDetalle['dod_cps_codigo_producto_sunat'] = $rsFctCodigoProductoSunat['cps_codigo_producto'] . ': ' . $rsFctCodigoProductoSunat['cps_producto'];
				}
			}

			$volt->rsFctDocumentoDetalle = $rsFctDocumentoDetalle;			
		}

		$volt->rsFctTipoAfectacionIgv = $rsFctTipoAfectacionIgv;
		$volt->rsTipoUnidadMedidaComercial = $rsTipoUnidadMedidaComercial;	

    return $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_documento_editar_item.tpl');
	}
}