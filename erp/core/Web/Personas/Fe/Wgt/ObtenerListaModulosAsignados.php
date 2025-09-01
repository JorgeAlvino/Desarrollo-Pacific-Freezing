<?php

class Personas_Fe_Wgt_ObtenerListaModulosAsignados
{
	public function render()
	{
		$idDependencia = $_POST['idDependencia'];

		$tblPersonaPersona = new Personas_Ds_PersonaPersona();
		$tblPersonaPersonaModulo = new Personas_Ds_PersonaPersonaModulo();

		$rsPersonaPersona = $tblPersonaPersona->getRow(['php_id' => $idDependencia]);

		$rsPersonaPersonaModulos = $tblPersonaPersonaModulo->getModulosAsignados($rsPersonaPersona['php_prs_id_sup'], $rsPersonaPersona['php_prs_id_dep']);

		$volt= new Volt();
	  $volt->test_the_if = true;

		$volt->rsPersonaPersonaModulos = $rsPersonaPersonaModulos;

	  echo $volt->render(PERSONAS_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_modulos_asignados.tpl');

	}
}