<?php

class Tareas_Fe_Wgt_CrearNuevoTag
{
	public function render()
	{
		
		$volt= new Volt();
		
		
		echo $volt->render(TAREAS_FE_DIR . DS . 'tpl' . DS . 'wgt_crear_nuevo_tag.tpl');

	}
}