<?php

class Programacion_Fe_Wgt_ContenidoBuscarCuentaBancaria
{
	public function render()
	{
		$idEmpresa = $_POST['idEmpresa'];

		$tblDcnDestinatarioCuenta = new Documentos_Ds_DcnDestinatarioCuenta();

		$rsDestinatarioCuentas = $tblDcnDestinatarioCuenta->getCuentasPorEmpresa($idEmpresa);

		$volt= new Volt();	  
	  $volt->test_the_if = true;

	  if(count($rsDestinatarioCuentas) > 0)
	  {	  	
	  	$volt->rsDestinatarioCuentas = $rsDestinatarioCuentas;
	  }

	  return $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_buscar_cuenta_bancaria.tpl');
	}
}