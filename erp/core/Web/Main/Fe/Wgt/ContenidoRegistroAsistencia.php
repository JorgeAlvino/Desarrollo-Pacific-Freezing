<?php

class Main_Fe_Wgt_ContenidoRegistroAsistencia
{
	public function render()
	{
		$volt= new Volt();

		$volt->test_the_if = true;

		$volt->rsIncidencia = $rsIncidencia;
    
    echo $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_registro_asistencia.tpl');
	}
}