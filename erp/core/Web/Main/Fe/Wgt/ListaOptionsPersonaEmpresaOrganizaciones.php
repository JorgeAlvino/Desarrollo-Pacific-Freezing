<?php

class Main_Fe_Wgt_ListaOptionsPersonaEmpresaOrganizaciones
{
	public function render()
	{
		
		$idEmpresa = $_POST['idEmpresa'];
		$tipoOrganizacion = $_POST['tipoOrganizacion'];

    $tblEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();

    $rsEmpresaOrganizaciones = $tblEmpresaOrganizacion->getEmpresaOrganizacionesEntornoTrabajoPersona($idEmpresa, '', $tipoOrganizacion);

		$volt= new Volt();
		
    $volt->rsEmpresaOrganizaciones = $rsEmpresaOrganizaciones; 

    $volt->test_the_if = true;

    echo $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_options_persona_empresa_organizaciones.tpl');

	}
}