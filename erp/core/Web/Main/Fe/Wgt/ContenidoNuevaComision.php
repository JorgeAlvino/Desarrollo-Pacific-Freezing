<?php

class Main_Fe_Wgt_ContenidoNuevaComision
{
	public function render()
	{
		$fechaHoy = new DateTime();

		$volt= new Volt();

		$volt->test_the_if = true;

		$volt->fechaHoy = $fechaHoy->format('d/m/Y');
    	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_nueva_comision.tpl');
	}
}