<?php

class Documentos_Fe_Wgt_ListadoColaboradores
{
	public function render()
	{
		$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

		$idEmpresa = $_POST['idEmpresa'];
		//$idEmpresaOrganizacion = $_POST['idEmpresaOrganizacion']
		
		$tipo = $_POST['tipo'];

		$rsPersonas = $tblPersonaEmpresa->getEmpleadoEmpresaAreaCargo();

		$volt= new Volt();

	  $volt->rsPersonas = $rsPersonas;

	  $volt->test_the_if = true;

	  echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_listado_colaboradores.tpl');

	}
}