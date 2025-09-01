<?php

class Documentos_Fe_Wgt_ContenidoBuscarCuentaBancaria
{
	public function render()
	{
		$ruc = $_POST['ruc'];

		$tblDcnRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();

		$rsRemitenteCuentas = $tblDcnRemitenteCuenta->getCuentasPorRuc($ruc);

		$volt= new Volt();	  
	  $volt->test_the_if = true;

	  if(count($rsRemitenteCuentas) > 0)
	  {	  	
	  	$volt->rsRemitenteCuentas = $rsRemitenteCuentas;
	  }
	  
	  $volt->idTipo = $idTipo;

	  return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_buscar_cuenta_bancaria.tpl');

	}
}