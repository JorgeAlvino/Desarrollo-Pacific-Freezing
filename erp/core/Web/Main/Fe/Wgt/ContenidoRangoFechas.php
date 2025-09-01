<?php

class Main_Fe_Wgt_contenidoRangoFechas
{
	public function render()
	{
		if(count($_SESSION['_prepareActividad']['rangos']) > 0)
		{
			$rangoFechas = $_SESSION['_prepareActividad']['rangos'];
		}

		$volt= new Volt();

		$volt->test_the_if = true;

		$volt->rangoFechas = $rangoFechas;
		
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_rango_fechas.tpl');
	}
}