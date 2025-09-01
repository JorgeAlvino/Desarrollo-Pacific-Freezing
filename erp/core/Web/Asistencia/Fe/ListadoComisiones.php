<?php

class Asistencia_Fe_ListadoComisiones
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');     
    } 

    $verVentanaAccion = FALSE;
    $tipAccion = bmgPrm(2);
    $idComision = bmgPrm(3);

    if($tipAccion == 'ver-comision' && $idComision != '')
    {
      $tblPersonaComision = new Asistencia_Ds_PersonaAsistenciaComision();

      $verVentanaAccion = $tblPersonaComision->validarVistaSupervisorComision($idComision);
    }

    $strParams = $_SESSION['mod_asistencia']['listado_comisiones']['filters'];

    if($strParams != '')
    {
      $objParams = json_decode($strParams);

      if(is_object($objParams[0]))
      {

        if($objParams[0]->page != '')
        {
          $params['page'] = $objParams[0]->page;          
        }

        if($objParams[0]->sort != '')
        {
          $params['sort'] = json_encode($objParams[0]->sort);
        }

        if($objParams[0]->filter != '')
        {
          $params['filter'] = json_encode($objParams[0]->filter);
        }
      }
    }

    $volt= new Volt();

    $volt->test_the_if = true;

    $volt->params = $params;

    $volt->verVentanaAccion = $verVentanaAccion;
    $volt->idComision = $idComision;
    
    $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 
        																						MOD_SUB_LISTADO_COMISIONES);
        																						
	$tblUsuarioTipo = new Usuarios_Ds_UsuarioTipo();
	$tipoUsuarioFormat = $tblUsuarioTipo->getRow(['ust_id' => $tipoUsuario]);
	
	$volt->SessionPermiso = $tipoUsuarioFormat['ust_nombre'];
	$volt->SessionSubModulo = 'Listado Comisiones';
	$volt->SessionModulo = 'Asistencia';
    
    sendJson ($volt->render(ASISTENCIA_FE_DIR . DS . 'tpl' . DS . 'listado_comisiones.tpl'));

  }
}