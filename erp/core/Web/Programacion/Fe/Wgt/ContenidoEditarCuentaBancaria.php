<?php

class Programacion_Fe_Wgt_ContenidoEditarCuentaBancaria
{
	public function render()
	{
		$idCuenta = $_POST['idCuenta'];

		$tblEntidadFinanciera = new Main_Ds_EntidadFinanciera();
		$tblTipoCuenta = new Main_Ds_TipoCuenta();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$tblDcnRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();

		$rsEntidadFinanciera = $tblEntidadFinanciera->getAll();
		$rsTipoCuenta = $tblTipoCuenta->getAll();
		$rsFctTipoMoneda = $tblFctTipoMoneda->getAll();

		$rsDcnRemitenteCuenta = $tblDcnRemitenteCuenta->getRow([ 'drc_id' => $idCuenta]);

		$validarCuentaDefectoSoles = $tblDcnRemitenteCuenta->getCuentaDefectoSolesPorRuc($rsDcnRemitenteCuenta['drc_ws_ruc']);
		$validarCuentaDefectoDolares = $tblDcnRemitenteCuenta->getCuentaDefectoDolaresPorRuc($rsDcnRemitenteCuenta['drc_ws_ruc']);

		$volt= new Volt();	  
		$volt->test_the_if = true;

		$volt->rsEntidadFinanciera = $rsEntidadFinanciera;
		$volt->rsTipoCuenta = $rsTipoCuenta;
		$volt->rsFctTipoMoneda = $rsFctTipoMoneda;
		$volt->validarCuentaDefectoSoles = $validarCuentaDefectoSoles;
		$volt->validarCuentaDefectoDolares = $validarCuentaDefectoDolares;
		$volt->rsDcnRemitenteCuenta = $rsDcnRemitenteCuenta;

		return $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_editar_cuenta_bancaria.tpl');
	}
}