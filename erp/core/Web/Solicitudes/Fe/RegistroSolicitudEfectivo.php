  <?php

class Solicitudes_Fe_RegistroSolicitudEfectivo 
{
    
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');
    }

    $tblLocalidades = new Main_Ds_Localidad();
    $tblEmpresa = new Personas_Ds_PersonaEmpresa();
    $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
    $tblPeriodoSemana = new Main_Ds_PeriodoSemana();    
    $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
    $tblEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();

    $rsLocalidades = $tblLocalidades->getAll();
    $rsEmpresasEntornoTrabajo = $tblEmpresa->getEmpresasEntornoTrabajoPersona();
    $idEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
    $rsEmpresaAreas = $tblEmpresaArea->getLista();
    $personaEmpresaArea = $_SESSION[FE_USER_SESSION]['__persona_empresa_area'];
    $rsPeriodoSemanaActual = $tblPeriodoSemana->getPeriodoSemanaActual();

    $rsTipoMoneda = $tblFctTipoMoneda->getAll();
 
    $volt= new Volt();
    $volt->test_the_if = true;

    $volt->rsEmpresasEntornoTrabajo = $rsEmpresasEntornoTrabajo;
    $volt->idEmpresaEntornoTrabajo = $idEmpresaEntornoTrabajo;
    $volt->rsEmpresaAreas = $rsEmpresaAreas;
    $volt->personaEmpresaArea = $personaEmpresaArea;
    $volt->rsLocalidades = $rsLocalidades;
    $volt->rsTipoMoneda = $rsTipoMoneda;
    $volt->rsPeriodoSemanaActual = $rsPeriodoSemanaActual;
    
    sendJson ($volt->render(SOLICITUDES_FE_DIR . DS . 'tpl' . DS . 'registro_solicitud_efectivo.tpl'));

  }
}