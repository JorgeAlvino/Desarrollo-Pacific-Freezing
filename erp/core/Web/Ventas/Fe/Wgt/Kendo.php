<?php

class Ventas_Fe_Wgt_Kendo
{
	public function render()
	{

		$volt= new Volt();

	    echo $volt->render(VENTAS_FE_DIR . DS . 'tpl' . DS . 'gestion_ventas.tpl');

	}
}