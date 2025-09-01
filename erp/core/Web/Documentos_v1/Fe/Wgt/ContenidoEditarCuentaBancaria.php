<?php

class Documentos_Fe_Wgt_ContenidoEditarCuentaBancaria
{
	public function render()
	{
		$ruc = $_POST['ruc'];
		$idDocumentoCuenta = $_POST['idDocumentoCuenta'];

		$tblEntidadFinanciera = new Main_Ds_EntidadFinanciera();
		$tblTipoCuenta = new Main_Ds_TipoCuenta();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$tblDcnRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();
		$tblDcnDocumentoDcnRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();

		$rsEntidadFinanciera = $tblEntidadFinanciera->getAll();
		$rsTipoCuenta = $tblTipoCuenta->getAll();
		$rsFctTipoMoneda = $tblFctTipoMoneda->getAll();

		$validarCuentaDefectoSoles = $tblDcnRemitenteCuenta->getCuentaDefectoSolesPorRuc($ruc);
		$validarCuentaDefectoDolares = $tblDcnRemitenteCuenta->getCuentaDefectoDolaresPorRuc($ruc);

		$rsDcnDocumentoDcnRemitenteCuenta = $tblDcnDocumentoDcnRemitenteCuenta->getRow([ 'dre_id' => $_POST['idDocumentoCuenta'] ]);
		$rsDcnRemitenteCuenta = $tblDcnRemitenteCuenta->getRow([ 'drc_id' => $rsDcnDocumentoDcnRemitenteCuenta['dre_drc_id'] ]);

		$volt= new Volt();	  
	  $volt->test_the_if = true;

	  $volt->ruc = $ruc;
	  $volt->idDocumento = $idDocumento;
	  $volt->rsEntidadFinanciera = $rsEntidadFinanciera;
	  $volt->rsTipoCuenta = $rsTipoCuenta;
	  $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
	  $volt->validarCuentaDefectoSoles = $validarCuentaDefectoSoles;
	  $volt->validarCuentaDefectoDolares = $validarCuentaDefectoDolares;
	  $volt->rsDcnRemitenteCuenta = $rsDcnRemitenteCuenta;
	  $volt->moneda = $moneda;

	  return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_editar_cuenta_bancaria.tpl');
	}
}