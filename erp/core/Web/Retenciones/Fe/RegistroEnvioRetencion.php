<?php
	
class Retenciones_Fe_RegistroEnvioRetencion
{
	public function render()
	{	
		$volt= new Volt();
    $volt->test_the_if = true;

    $tblEmpresa = new Personas_Ds_PersonaEmpresa();

    $rsEmpresas = $tblEmpresa->getEmpresasEntornoTrabajoPersona();

    $idEmpresaSeleccionada = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

    $volt->rsEmpresas = $rsEmpresas;
    $volt->idEmpresaSeleccionada = $idEmpresaSeleccionada;

		sendJson($volt->render(RETENCIONES_FE_DIR . DS . 'tpl' . DS . 'registro_envio_retencion.tpl'));

	}
}