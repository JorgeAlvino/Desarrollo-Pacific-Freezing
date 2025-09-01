<?php

class Documentos_Fe_Wgt_ContenidoBuscarOtrasCuentasBancarias
{
	public function render()
	{
		$tipoMoneda = $_POST['tipoMoneda'];

		$tblDcnRemitenteCuenta = new Documentos_Ds_DcnRemitenteCuenta();

		$rsRemitenteCuentas = $tblDcnRemitenteCuenta->getCuentasPorMoneda($tipoMoneda);

		$volt= new Volt();	  
		$volt->test_the_if = true;

		if(count($rsRemitenteCuentas) > 0)
		{	  	
			$volt->rsRemitenteCuentas = $rsRemitenteCuentas;
		}

		return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_buscar_otras_cuentas_bancarias.tpl');
	}
}