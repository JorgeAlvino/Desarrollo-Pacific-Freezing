<?php

class Personas_Fe_Wgt_ListaOptionsEmpresaOrganizaciones
{
	public function render()
	{
		
		$idEmpresa = $_POST['idEmpresa'];

    $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();

    $rsEmpresaOrganizaciones = $tblEmpresaOrganizacion->getLista($idEmpresa);

		$volt= new Volt();
		
    $volt->rsEmpresaOrganizaciones = $rsEmpresaOrganizaciones; 

    $volt->test_the_if = true;

    echo $volt->render(PERSONAS_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_options_empresa_organizaciones.tpl');

	}
}