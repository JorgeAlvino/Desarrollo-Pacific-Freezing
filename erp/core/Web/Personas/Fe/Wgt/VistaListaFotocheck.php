<?php

class Personas_Fe_Wgt_VistaListaFotocheck
{
	public function render()
	{
		$tblEmpresa = new Empresas_Ds_Empresa();
		$tblLocalidad = new Main_Ds_Localidad();

		$rsEmpresas = $tblEmpresa->getAll(['emp_estado' => 1]);

		$rsLocalidades = $tblLocalidad->getAll();

		$volt= new Volt();

		$volt->rsEmpresas = $rsEmpresas;
		$volt->rsLocalidades = $rsLocalidades;

	  $volt->test_the_if = true;

	  echo $volt->render(PERSONAS_FE_DIR . DS . 'tpl' . DS . 'wgt_vista_lista_fotocheck.tpl');

	}
}