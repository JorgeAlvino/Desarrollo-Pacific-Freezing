<?php

class Programacion_Fe_Wgt_ContenidoAgregarCuentaBancariaRemitente
{
	public function render()
	{
		$tblEntidadFinanciera = new Main_Ds_EntidadFinanciera();
		$tblTipoCuenta = new Main_Ds_TipoCuenta();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

		$rsEntidadFinanciera = $tblEntidadFinanciera->getAll();
		$rsTipoCuenta = $tblTipoCuenta->getAll();
		$rsFctTipoMoneda = $tblFctTipoMoneda->getAll();

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->rsEntidadFinanciera = $rsEntidadFinanciera;
		$volt->rsTipoCuenta = $rsTipoCuenta;
		$volt->rsFctTipoMoneda = $rsFctTipoMoneda;

		return $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_agregar_cuenta_bancaria_remitente.tpl');
	}
}