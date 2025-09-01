<?php
	
class Retenciones_Fe_VistaRetencion
{
	public function render()
	{
		$volt = new Volt();
		$volt->test_the_if = true;

		$rsRetencion = $_SESSION['_prepareRetencion'];

		$idsTipoDocumento = [1, 3, 4, 6];

		$tblProveedor = new Main_Ds_Proveedor();
		$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
    $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
    $tblEmpresa = new Empresas_Ds_Empresa();

    $rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsRetencion['cabecera']['id_empresa']]);

    $rsProveedor = $tblProveedor->getRow(['prv_id' => $rsRetencion['cabecera']['id_proveedor']]);

    //$rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsRetencion['cabecera']['tipo_moneda']]);
    $rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => 1]);

    $rsTipoMonedaDefecto = $tblFctTipoMoneda->getRow(['tim_id' => 1]);
    
    $listadoItems = $rsRetencion['detalle'];

    if(count($listadoItems) > 0)
    {
    	$pieDocumento = [];

    	foreach($listadoItems as $key => $value)
    	{
    		$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdd_id' => $value['item_documento_tipo']]);

    		if($rsFctTipoDocumento !== FALSE)
    		{
    			$listadoItems[$key]['item_documento_tipo_codigo'] = $rsFctTipoDocumento['tdd_codigo'];
    		}

        if($rsRetencion['cabecera']['tipo_moneda'] != 1) //cuando es diferente a soles
        {
          $itemMontoBrutoSoles = bmgToDecimal(($value['item_importe_pago'] * $rsRetencion['cabecera']['importe_cambio']), 2);
          $itemMontoRetenidoSoles = bmgToDecimal(($value['item_monto_retenido'] * $rsRetencion['cabecera']['importe_cambio']), 2);
        }
        else
        {
          $itemMontoBrutoSoles = $value['item_importe_pago'];
          $itemMontoRetenidoSoles = $value['item_monto_retenido'];
        }

        $listadoItems[$key]['item_monto_bruto_soles'] = $itemMontoBrutoSoles;
        $listadoItems[$key]['item_monto_retenido_soles'] = $itemMontoRetenidoSoles;

    		$total+= $itemMontoRetenidoSoles;
    	}

    	$aryTotalOperaciones = explode('.', bmgToDecimal($total, 2));

			$totalLetras = new NumberFormatter("es", NumberFormatter::SPELLOUT);
			
			$total_retencion_letras = strtoupper($totalLetras->format($aryTotalOperaciones[0])) . ' CON ' . $aryTotalOperaciones[1] . '/100 ' . $rsTipoMonedaDefecto['tim_terminacion'];

    	$pieRetencion = ['total_retencion' => bmgToDecimal($total, 2),
    									 'total_retencion_letras' => $total_retencion_letras];
    }

    $volt->rsEmpresa = $rsEmpresa;
    $volt->listaTipoDocumentos = $listaTipoDocumentos;
    $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
    $volt->rsProveedor = $rsProveedor;
    $volt->rsRetencion = $rsRetencion;
    $volt->listadoItems = $listadoItems;
    $volt->rsTipoMoneda = $rsTipoMoneda;
    $volt->pieRetencion = $pieRetencion;

		sendJson($volt->render(RETENCIONES_FE_DIR . DS . 'tpl' . DS . 'vista_retencion.tpl'));

	}
}