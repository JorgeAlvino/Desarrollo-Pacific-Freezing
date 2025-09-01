<?php

class Pedidos_Fe_RegistroServicio
{
    
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $tblEmpresa = new Personas_Ds_PersonaEmpresa();
    $tblEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();    

    $rsEmpresasEntornoTrabajo = $tblEmpresa->getEmpresasEntornoTrabajoPersona();
    $idEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

    $esAlmacenero = $_SESSION[FE_USER_SESSION]['usu_almacen'];

    $tblEmpresaArea = new Empresas_Ds_EmpresaArea();

    $rsEmpresaAreas = $tblEmpresaArea->getLista();

    $personaEmpresaArea = $_SESSION[FE_USER_SESSION]['__persona_empresa_area'];
    
    /*$rsEmpresaOrganizacionesEntornoTrabajo = $tblEmpresaOrganizacion->getEmpresaOrganizacionesEntornoTrabajoPersona('','',0);
    $idEmpresaOrganizacionEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];
    $idEmpresaOrganizacionEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion']['emo_id'];*/
    
    $tblPeriodoSemana = new Main_Ds_PeriodoSemana();
    $rsPeriodoSemanaRestantes = $tblPeriodoSemana->getPeriodoSemanaPosteriores();

    $tblLocalidades = new Main_Ds_Localidad();
    $rsLocalidades = $tblLocalidades->getAll();

    $tblServicioTipos = new Pedidos_Ds_ServicioTipo();
    $rsServiciosTipos = $tblServicioTipos->getAll(['set_estado' => 1]);
 
    $volt= new Volt();
    $volt->test_the_if = true;

    $volt->rsEmpresasEntornoTrabajo = $rsEmpresasEntornoTrabajo;
    $volt->idEmpresaEntornoTrabajo = $idEmpresaEntornoTrabajo;
    /*$volt->rsEmpresaOrganizacionesEntornoTrabajo = $rsEmpresaOrganizacionesEntornoTrabajo;
    $volt->idEmpresaOrganizacionEntornoTrabajo = $idEmpresaOrganizacionEntornoTrabajo;*/
    $volt->rsEmpresaAreas = $rsEmpresaAreas;
    $volt->personaEmpresaArea = $personaEmpresaArea;
    $volt->rsLocalidades = $rsLocalidades;
    $volt->rsServiciosTipos = $rsServiciosTipos;
    
    $volt->rsPeriodoSemanaRestantes = $rsPeriodoSemanaRestantes;
    $volt->esAlmacenero = $esAlmacenero;
    
    sendJson ($volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'registro_servicio.tpl'));

  }
}