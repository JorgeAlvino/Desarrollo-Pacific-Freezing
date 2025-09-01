<?php

class Encuestas_Fe_RegistroEncuesta 
{
	public function render()
	{
		$volt= new Volt();
		$volt->test_the_if = true;

		//$tblPersona = new Personas_Ds_Persona();

		//$rsPersonas = $tblPersona->getAll(['prs_invisible' => 0, 'prs_estado' => 1]);
		$fechaActual = date("d/m/Y");

		//$volt->rsPersonas = $rsPersonas;
		$volt->fechaActual = $fechaActual;

		echo $volt->render(ENCUESTAS_FE_DIR . DS . 'tpl' . DS . 'registrar_encuesta.tpl');    
	}
}