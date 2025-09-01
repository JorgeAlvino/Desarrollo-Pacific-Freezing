<?php

class Pedidos_Fe_Wgt_SincronizarArticuloAsignarPrecio
{
	public function render()
	{
		$rsEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo'];


		$volt= new Volt();

	  $volt->test_the_if = true;
	  $volt->rsEmpresa = $rsEmpresa;
	 
	  echo $volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_sincronizar_articulo_asignar_precio.tpl');

	}
}