<?php

class Main_Fe_Wgt_MainDialogConfigEntornoTrabajo
{
  public function render()
  {
    $tipoOrganizacion = $_POST['tipoOrganizacion'];

    $tblEmpresa = new Personas_Ds_PersonaEmpresa();
    $tblEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();

    $rsEmpresas = $tblEmpresa->getEmpresasEntornoTrabajoPersona();
    $idEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

    $rsEmpresaOrganizaciones = $tblEmpresaOrganizacion->getEmpresaOrganizacionesEntornoTrabajoPersona('', '', $tipoOrganizacion);  
    $idEmpresaOrganizacionEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];
    
    $volt = new Volt();

    $volt->rsEmpresas = $rsEmpresas;
    $volt->idEmpresaEntornoTrabajo = $idEmpresaEntornoTrabajo;
    $volt->rsEmpresaOrganizaciones = $rsEmpresaOrganizaciones;
    $volt->idEmpresaOrganizacionEntornoTrabajo = $idEmpresaOrganizacionEntornoTrabajo;
    $volt->test_the_if = true;

    echo $volt->render(MAIN_FE_DIR.DS.'tpl'.DS.'wgt_main_dialog_config_entorno_trabajo.tpl');

  }
}