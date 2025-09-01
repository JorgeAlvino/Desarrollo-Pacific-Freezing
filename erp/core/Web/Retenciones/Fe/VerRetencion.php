<?php
	
class Retenciones_Fe_VerRetencion
{
	public function render()
	{
    $idRetencion = bmgPrm(2);

		$volt = new Volt();
		$volt->test_the_if = true;

    $tblEmpresa = new Empresas_Ds_Empresa();
    $tblEmpresaLocalidad = new Empresas_Ds_EmpresaLocalidad();
    $tblFctRetencion = new Retenciones_Ds_FctComprobanteRetencion();
    $tblFctRetencionDetalle = new Retenciones_Ds_FctComprobanteRetencionDetalle();

		$rsRetencion = $tblFctRetencion->getRow(['cre_id' => $idRetencion]);

		$idsTipoDocumento = [1, 3, 4, 6];

		$tblProveedor = new Main_Ds_Proveedor();
		$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
    $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

    $rsEmpresa = $tblEmpresa->getRow(['emp_id' => $rsRetencion['cre_emp_id']]);
    
    $rsLocalidadPrincipal = $tblEmpresaLocalidad->getRow(['eml_emp_id' => $rsRetencion['cre_emp_id'], 'eml_principal' => 1]);
      
    if($rsRetencion['cre_loc_id'] != $rsLocalidadPrincipal['eml_loc_id'])
    {
      $rsLocalidadSucursal = $tblEmpresaLocalidad->getRow(['eml_emp_id' => $rsRetencion['cre_emp_id'], 'eml_loc_id' => $rsRetencion['cre_loc_id']]);
    }

    $fechaEmision = DateTime::createFromFormat('Y-m-d', $rsRetencion['cre_fecha_emision']);

    $rsRetencion['cre_fecha_emision_format'] = $fechaEmision->format('d/m/Y');

    $rsProveedor = $tblProveedor->getRow(['prv_id' => $rsRetencion['cre_cli_id']]);

    //$rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsRetencion['cre_tim_id_cambio']]);
    $rsTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => 1]);

    $rsTipoMonedaDefecto = $tblFctTipoMoneda->getRow(['tim_id' => 1]);
    
    $listadoItems = $tblFctRetencionDetalle->getAll(['crd_cre_id' => $idRetencion, 'crd_eliminado' => 0]);

    if(count($listadoItems) > 0)
    {
    	$pieDocumento = [];

    	foreach($listadoItems as $key => $value)
    	{
    		$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdd_id' => $value['crd_tdd_id']]);

        $fechaEmision = DateTime::createFromFormat('Y-m-d', $value['crd_fecha_emision']);

        $listadoItems[$key]['crd_fecha_emision_format'] = $fechaEmision->format('d/m/Y');

    		if($rsFctTipoDocumento !== FALSE)
    		{
    			$listadoItems[$key]['crd_tdd_codigo'] = $rsFctTipoDocumento['tdd_codigo'];
    		}

        if($value['crd_tim_id_pago'] != 1) // cuando es diferente de soles
        {
          $listadoItems[$key]['crd_importe_bruto_soles'] = bmgToDecimal(($value['crd_importe_pago'] * $rsRetencion['cre_monto_cambio']), 2);
        }
        else
        {
          $listadoItems[$key]['crd_importe_bruto_soles'] = $value['crd_importe_pago'];
        }
    	}

    	$aryTotalOperaciones = explode('.', bmgToDecimal($rsRetencion['cre_importe_total_retenido'], 2));

			$totalLetras = new NumberFormatter("es", NumberFormatter::SPELLOUT);
			
			$total_retencion_letras = mb_strtoupper($totalLetras->format($aryTotalOperaciones[0]), 'UTF-8') . ' CON ' . $aryTotalOperaciones[1] . '/100 ' . $rsTipoMonedaDefecto['tim_terminacion'];

    	$rsRetencion['cre_importe_total_retenido_letras'] = $total_retencion_letras;
    }

    $volt->rsEmpresa = $rsEmpresa;
    $volt->rsLocalidadPrincipal = $rsLocalidadPrincipal;
    $volt->rsLocalidadSucursal = $rsLocalidadSucursal;
    $volt->listaTipoDocumentos = $listaTipoDocumentos;
    $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
    $volt->rsProveedor = $rsProveedor;
    $volt->rsRetencion = $rsRetencion;
    $volt->listadoItems = $listadoItems;
    $volt->rsTipoMoneda = $rsTipoMoneda;
    $volt->pieRetencion = $pieRetencion;

		sendJson($volt->render(RETENCIONES_FE_DIR . DS . 'tpl' . DS . 'ver_retencion.tpl'));

	}
}