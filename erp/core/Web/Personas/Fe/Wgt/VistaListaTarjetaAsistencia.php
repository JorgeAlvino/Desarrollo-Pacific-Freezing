<?php

class Personas_Fe_Wgt_VistaListaTarjetaAsistencia
{
	public function render()
	{
		$tblLocalidad = new Main_Ds_Localidad();

		$rsLocalidades = $tblLocalidad->getAll();

		$tipos = [['id'=> 1, 'nombre' => 'Normal'], ['id'=> 2, 'nombre' => 'Con Celular']];

		$volt= new Volt();
		$volt->rsLocalidades = $rsLocalidades;
		$volt->tipos = $tipos;

	  $volt->test_the_if = true;

	  echo $volt->render(PERSONAS_FE_DIR . DS . 'tpl' . DS . 'wgt_vista_lista_tarjeta_asistencia.tpl');

	}
}