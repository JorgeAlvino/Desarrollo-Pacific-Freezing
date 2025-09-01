<?php

class Usuarios_Fe_Wgt_ObtenerFichaPersona
{
	public function render()
	{
		$idPersona = $_POST['idPersona'];

		$tblPersona = new Personas_Ds_Persona();
		$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
		$tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();

		$rsPersona = $tblPersona->getPersonaDatosGeneral(array('id' => $idPersona));

		$rsEmpresaPrincipal = $tblPersonaEmpresa->getEmpresaPrincipal($idPersona);

		$rsOrganizacionPrincipal = $tblPersona->getPersonaOrganizacionAreaCargo($idPersona);

		$volt= new Volt();

		$volt->rsPersona = $rsPersona;
    $volt->rsEmpresaPrincipal = $rsEmpresaPrincipal;
    $volt->rsOrganizacionPrincipal = $rsOrganizacionPrincipal;

	  $volt->test_the_if = true;

	  echo $volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'wgt_ficha_persona.tpl');

	}
}