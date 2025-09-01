<?php

class Tareas_Fe_Wgt_CrearNuevaTarea
{
	public function render()
	{
		
		$volt= new Volt();
		
		$rsEmpresas = (new Empresas_Ds_Empresa())->getAll(['emp_estado' => 1]);
		$rsLocalidad = (new Main_Ds_Localidad())->getAll(['loc_estado' => 1]);
		
		$volt->rsEmpresas = $rsEmpresas;
		$volt->rsLocalidad = $rsLocalidad;
		echo $volt->render(TAREAS_FE_DIR . DS . 'tpl' . DS . 'wgt_crear_nueva_tarea.tpl');

	}
}