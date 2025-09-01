<?php

class Documentos_Fe_Wgt_ContenidoAgregarCuentaBancaria
{
	public function render()
	{
		$ruc = $_POST['ruc'];
		$idDocumento = $_POST['idDocumento'];

		$tblEntidadFinanciera = new Main_Ds_EntidadFinanciera();
		$tblTipoCuenta = new Main_Ds_TipoCuenta();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$tblDcnRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();

		$rsEntidadFinanciera = $tblEntidadFinanciera->getAll();
		$rsTipoCuenta = $tblTipoCuenta->getAll();
		$rsFctTipoMoneda = $tblFctTipoMoneda->getAll();
		$validarCuentaDefectoSoles = $tblDcnRemitenteCuenta->getCuentaDefectoSolesPorRuc($ruc);
		$validarCuentaDefectoDolares = $tblDcnRemitenteCuenta->getCuentaDefectoDolaresPorRuc($ruc);

		$volt= new Volt();	  
	  $volt->test_the_if = true;

	  $volt->ruc = $ruc;
	  $volt->idDocumento = $idDocumento;
	  $volt->rsEntidadFinanciera = $rsEntidadFinanciera;
	  $volt->rsTipoCuenta = $rsTipoCuenta;
	  $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
	  $volt->validarCuentaDefectoSoles = $validarCuentaDefectoSoles['cuentas'];
	  $volt->validarCuentaDefectoDolares = $validarCuentaDefectoDolares['cuentas'];

	  return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_agregar_cuenta_bancaria.tpl');
	}
}