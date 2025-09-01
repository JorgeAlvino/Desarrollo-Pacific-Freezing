<?php

class Main_Fe_Wgt_ContenidoComision
{
	public function render()
	{
		$volt= new Volt();
    
    $volt->test_the_if = true;

    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_comision.tpl');
	}
}