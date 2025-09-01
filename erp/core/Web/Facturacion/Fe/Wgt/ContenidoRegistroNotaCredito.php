<?php

class Facturacion_Fe_Wgt_ContenidoRegistroNotaCredito
{
	public function render()
	{
		$volt= new Volt();
    $volt->test_the_if = true;

    $idTipoDocumento = $_SESSION['_prepareDocumento']['tipo_documento'];

		$rsCliente = $_SESSION['_prepareDocumento']['cliente'];
		$rsCabecera = $_SESSION['_prepareDocumento']['cabecera'];
		$rsAdicional = $_SESSION['_prepareDocumento']['adicional'];
		$rsPie = $_SESSION['_prepareDocumento']['pie'];

		$tblFctTipoAfectacionIgv = new Facturacion_Ds_FctTipoAfectacionIgv();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$tblFctTipoUnidadMedidaComercial = new Facturacion_Ds_FctTipoUnidadMedidaComercial();
		$tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
		$tblFctTipoNotaCredito = new Facturacion_Ds_FctTipoNotaCredito();
		$tlbRegistry = new Fw_Ds_Registry();

		$rsFctTipoAfectacionIgv = $tblFctTipoAfectacionIgv->getAll();
		$rsFctTipoMoneda = $tblFctTipoMoneda->getAll();
		$rsTipoUnidadMedidaComercial = $tblFctTipoUnidadMedidaComercial->getAll();
		$rsFctTipoNotaCredito = $tblFctTipoNotaCredito->getAll();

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

		$volt->rsCliente = $rsCliente;
		$volt->rsCabecera = $rsCabecera;
		$volt->rsAdicional = $rsAdicional;
		$volt->rsPie = $rsPie;
		$volt->rsFctTipoAfectacionIgv = $rsFctTipoAfectacionIgv;
		$volt->rsFctTipoMoneda = $rsFctTipoMoneda;
		$volt->rsTipoUnidadMedidaComercial = $rsTipoUnidadMedidaComercial;
		$volt->rsFctTipoDocumento = $rsFctTipoDocumento;
		$volt->procentajeIGV = $procentajeIGV;
		$volt->rsFctTipoNotaCredito = $rsFctTipoNotaCredito;
		
    return $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_registro_nota_credito.tpl');
	}
}