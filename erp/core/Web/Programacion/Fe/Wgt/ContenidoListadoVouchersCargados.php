<?php

class Programacion_Fe_Wgt_ContenidoListadoVouchersCargados
{
	public function render()
	{
		if($_POST['idOrdenPago'] != '')
		{
			$vouchers = $_SESSION['_prepareAgregarVouchersOrdenPago']['archivos'];
		}
		else
		{
			$vouchers = $_SESSION['_prepareAgregarVouchers']['archivos'];
		}
		
		$volt= new Volt();
		$volt->test_the_if = true;
		$volt->vouchers = $vouchers;

		return $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_listado_vouchers_cargados.tpl');
	}
}