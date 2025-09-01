<?php

class Personas_Fe_AsignarDependientes
{
	public function render()
	{
		$idPersona = bmgPrm(2);

		$tblPersona = new Personas_Ds_Persona();
		$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
		$tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();
		$tblPersonaPersona = new Personas_Ds_PersonaPersona();
		$tblPersonaPersonaModulo = new Personas_Ds_PersonaPersonaModulo();
		$tblModulo = new Fw_Ds_Modulo();

		$rsPersonaPersonas = $tblPersonaPersona->getListaPersonaPersonas($idPersona);
		$rsPersona = $tblPersona->getPersonaById($idPersona);
		$rsModulos = $tblModulo->getModulosPadre();

		if($rsPersonaPersonas !== FALSE)
		{
			foreach ($rsPersonaPersonas as $pKey => $pVal)
			{
				$rsPersonaDependiente = $tblPersona->getPersonaDatosGeneral(array('id' => $pVal['id_persona']));
				$rsEmpresaPrincipal = $tblPersonaEmpresa->getEmpresaPrincipal($pVal['id_persona']);
				$rsOrganizacionPrincipal = $tblPersona->getPersonaOrganizacionAreaCargo($pVal['id_persona']);
				$rsPersonaPersonaModulos = $tblPersonaPersonaModulo->getModulosAsignados($idPersona, $pVal['id_persona']);
				
				$rsPersonaPersonas[$pKey]['persona'] = $rsPersonaDependiente;
				$rsPersonaPersonas[$pKey]['empresa'] = $rsEmpresaPrincipal;
				$rsPersonaPersonas[$pKey]['organizacion'] = $rsOrganizacionPrincipal;
				$rsPersonaPersonas[$pKey]['modulos'] = $rsPersonaPersonaModulos;
			}
		}

		$volt = new Volt();
		$volt->idPersona = $idPersona;
		$volt->rsPersona = $rsPersona;
		$volt->rsModulos = $rsModulos;
		$volt->rsPersonaPersonas = $rsPersonaPersonas;
		$volt->test_the_if = true;

		sendJson($volt->render(PERSONAS_FE_DIR . DS . 'tpl' . DS . 'asignar_dependientes.tpl'));
	}
}