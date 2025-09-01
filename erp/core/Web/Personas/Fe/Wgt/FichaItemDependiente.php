<?php

class Personas_Fe_Wgt_FichaItemDependiente
{
	public function render($idPersona = '', $idDependencia = '')
	{
		if($idPersona != '' && $idDependencia != '')
		{
			$tblPersona = new Personas_Ds_Persona();
			$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
			$tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();

			$rsPersona = $tblPersona->getPersonaDatosGeneral(array('id' => $idPersona));
			$rsEmpresaPrincipal = $tblPersonaEmpresa->getEmpresaPrincipal($idPersona);
			$rsOrganizacionPrincipal = $tblPersonaEmpresaOrganizacion->getOrganizacionPrincipal($idPersona, $rsEmpresaPrincipal['id']);

			$volt= new Volt();

			$volt->idDependencia = $idDependencia;
			$volt->rsPersona = $rsPersona;
	    $volt->rsEmpresaPrincipal = $rsEmpresaPrincipal;
	    $volt->rsOrganizacionPrincipal = $rsOrganizacionPrincipal;

		  $volt->test_the_if = true;

		  return $volt->render(PERSONAS_FE_DIR . DS . 'tpl' . DS . 'wgt_ficha_item_dependiente.tpl');
		}
	}
}