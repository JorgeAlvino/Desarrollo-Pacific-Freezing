<?php

class Main_Fe_Wgt_ContenidoRightLiberacionCodigo
{
	public function render()
	{
		$volt= new Volt();
    
    $volt->test_the_if = true;

    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_right_liberacion_codigo.tpl');
	}
}