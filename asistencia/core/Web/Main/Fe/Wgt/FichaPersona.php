<?php

class Main_Fe_Wgt_FichaPersona
{
	public function render($rsPersona = [])
	{		
		
		$volt= new Volt();
    
    $volt->test_the_if = true;

    $volt->datosPersona = $rsPersona;

    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_ficha_persona.tpl');
	}
}