<?php

class Programacion_Fe_Wgt_ContenidoCuentaBancariaAsignada
{
	public function render($idCuenta = '')
	{
		$tblDcnDestinatarioCuenta = new Documentos_Ds_DcnDestinatarioCuenta();
		$tblEntidadFinanciera = new Main_Ds_EntidadFinanciera();
		$tblTipoCuenta = new Main_Ds_TipoCuenta();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
		$tblLocalidad = new Main_Ds_Localidad();

		$rsDestinatarioCuenta = $tblDcnDestinatarioCuenta->getRow(['ddc_id' => $idCuenta]);
		$rsEntidadFinanciera = $tblEntidadFinanciera->getRow([ 'efi_id' => $rsDestinatarioCuenta['ddc_efi_id'] ]);
		$rsTipoCuenta = $tblTipoCuenta->getRow([ 'tcu_id' => $rsDestinatarioCuenta['ddc_tcu_id'] ]);
		$rsFctTipoMoneda = $tblFctTipoMoneda->getRow([ 'tim_id' => $rsDestinatarioCuenta['ddc_tim_id'] ]);
		$rsLocalidad = $tblLocalidad->getRow([ 'loc_id' => $rsDestinatarioCuenta['ddc_loc_id'] ]);

		$volt= new Volt();	  
	  $volt->test_the_if = true;

	  if(count($rsDestinatarioCuenta) > 0)
	  {
	  	$volt->rsDestinatarioCuenta = $rsDestinatarioCuenta;
	  	$volt->rsEntidadFinanciera = $rsEntidadFinanciera;
	  	$volt->rsTipoCuenta = $rsTipoCuenta;
	  	$volt->rsFctTipoMoneda = $rsFctTipoMoneda;
	  	$volt->rsLocalidad = $rsLocalidad;
	  }

	  return $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_cuenta_bancaria_asignada.tpl');
	}
}