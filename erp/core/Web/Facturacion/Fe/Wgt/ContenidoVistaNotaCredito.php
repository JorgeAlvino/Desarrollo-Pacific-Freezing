<?php

class Facturacion_Fe_Wgt_ContenidoVistaNotaCredito
{
	public function render()
	{
		$volt = new Volt();
		$volt->test_the_if = true;

		$idTipoDocumento = $_SESSION['_prepareDocumento']['tipo_documento'];
		$rsCliente = $_SESSION['_prepareDocumento']['cliente'];
		$rsCabecera = $_SESSION['_prepareDocumento']['cabecera'];
		$rsAdicional = $_SESSION['_prepareDocumento']['adicional'];
		$listadoItems = $_SESSION['_prepareDocumento']['detalle'];
		$rsPie = $_SESSION['_prepareDocumento']['pie'];
		$rsTotales = $_SESSION['_prepareDocumento']['totales'];

		$tblFctTipoAfectacionIgv = new Facturacion_Ds_FctTipoAfectacionIgv();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$tblFctTipoUnidadMedidaComercial = new Facturacion_Ds_FctTipoUnidadMedidaComercial();
		$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
		$tlbRegistry = new Fw_Ds_Registry();

		if($idTipoDocumento == '')
		{
			$idTipoDocumento = 1; ///Por defecto el documento Factura
		}

		$rsFctTipoDocumento = $tblFctTipoDocumento->getRow(['tdd_id' => $idTipoDocumento]);
		
		$procentajeIGV = $tlbRegistry->getRegistry('PORCENTAJE_IGV');

    if($procentajeIGV === FALSE)
    {
    	$procentajeIGV = 18;
    }
    
		$rsFctTipoMoneda = $tblFctTipoMoneda->getRow(['tim_id' => $rsCabecera['moneda']]);

		if($rsFctTipoMoneda !== FALSE)
		{
			$simboloMoneda = $rsFctTipoMoneda['tim_simbolo'];
		}
		else
		{
			$simboloMoneda = 'S/';
		}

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

		$volt->idTipoDocumento = $idTipoDocumento;
		$volt->rsCliente = $rsCliente;
		$volt->rsCabecera = $rsCabecera;
		$volt->simboloMoneda = $simboloMoneda;
		$volt->rsAdicional = $rsAdicional;
		$volt->listadoItems = $listadoItems;
		$volt->rsPie = $rsPie;
		$volt->cntRowsTotales = $cntRowsTotales;
		$volt->rsTotales = $rsTotales;
		$volt->rsFctTipoDocumento = $rsFctTipoDocumento;
		$volt->procentajeIGV = $procentajeIGV;
		
    return $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_vista_nota_credito.tpl');
	}
}