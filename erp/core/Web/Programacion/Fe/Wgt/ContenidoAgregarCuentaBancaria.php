<?php

class Programacion_Fe_Wgt_ContenidoAgregarCuentaBancaria
{
	public function render()
	{
		$idEmpresa = $_POST['idEmpresa'];

		$tblEntidadFinanciera = new Main_Ds_EntidadFinanciera();
		$tblTipoCuenta = new Main_Ds_TipoCuenta();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$tblLocalidad = new Main_Ds_Localidad();

		$rsEntidadFinanciera = $tblEntidadFinanciera->getAll(['efi_estado' => 1 ]);
		$rsTipoCuenta = $tblTipoCuenta->getAllBut(4);
		$rsFctTipoMoneda = $tblFctTipoMoneda->getAll();
		$rsLocalidad = $tblLocalidad->getAll();
		$rsEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'];
    $idEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

		$volt= new Volt();	  
	  $volt->test_the_if = true;

	  $volt->ruc = $ruc;
	  $volt->idDocumento = $idDocumento;
	  $volt->rsEntidadFinanciera = $rsEntidadFinanciera;
	  $volt->rsTipoCuenta = $rsTipoCuenta;
	  $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
	  $volt->rsLocalidad = $rsLocalidad;
	  $volt->rsEmpresaEntornoTrabajo = $rsEmpresaEntornoTrabajo;
    $volt->idEmpresaEntornoTrabajo = $idEmpresaEntornoTrabajo;

	  return $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_agregar_cuenta_bancaria.tpl');
	}
}