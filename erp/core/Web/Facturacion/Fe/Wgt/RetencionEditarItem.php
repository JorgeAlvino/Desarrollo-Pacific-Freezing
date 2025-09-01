<?php

class Facturacion_Fe_Wgt_RetencionEditarItem
{
	public function render()
	{		
		$volt= new Volt();
		$volt->test_the_if = true;

		$idsTipoDocumento = [1, 3, 4, 6];

		$tblFctRetencionDetalle = new Facturacion_Ds_FctComprobanteRetencionDetalle();
		$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
    $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

		$rsFctTipoDocumento = $tblFctTipoDocumento->getAll();
    $rsFctTipoMoneda = $tblFctTipoMoneda->getAll();
    $rsFctRetencionDetalle = $tblFctRetencionDetalle->getRow(['crd_id' => $_POST['RR_iptIdItem'], 'crd_eliminado' => 0]);

		$listaTipoDocumentos = [];

    foreach($rsFctTipoDocumento as $item)
    {
    	if(in_array($item['tdd_id'], $idsTipoDocumento))
    	{
    		$listaTipoDocumentos[] = $item;
    	}
    }
		
    $volt->listaTipoDocumentos = $listaTipoDocumentos;	
    $volt->rsFctRetencionDetalle = $rsFctRetencionDetalle;	

    return $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_retencion_editar_item.tpl');
	}
}