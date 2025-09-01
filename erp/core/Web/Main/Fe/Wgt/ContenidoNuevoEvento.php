<?php

class Main_Fe_Wgt_ContenidoNuevoEvento
{
	public function render()
	{
		$fechaHoy = new DateTime();

		$fechaInicio = $_POST['f_inicio'];
		$fechaFin = $_POST['f_fin'];

		$volt= new Volt();

		$volt->test_the_if = true;

		$volt->fechaHoy = $fechaHoy->format('d/m/Y');
		$volt->fechaInicio = $fechaInicio;
		$volt->fechaFin = $fechaFin;
    	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_nuevo_evento.tpl');
	}
}