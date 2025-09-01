<?php

class Asistencia_Fe_ListadoAsistencia
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }

    $strParams = $_SESSION['mod_asistencia']['listado_asistencia']['filters'];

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
    
    
    $inicio = new DateTime('now');
	$final = new DateTime('now');
	$final->sub(new DateInterval('P7D'));

    $volt= new Volt();

    $volt->test_the_if = true;

    $volt->params = $params;
    
    $volt->inicioDate = $inicio->format('c');
    $volt->finalDate = $inicio->format('Y-m-d');
    $volt->user = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];
    
    
    $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 
        																						MOD_SUB_LISTADO_ASISTENCIA);
        																						
	$tblUsuarioTipo = new Usuarios_Ds_UsuarioTipo();
	$tipoUsuarioFormat = $tblUsuarioTipo->getRow(['ust_id' => $tipoUsuario]);
	
	$volt->SessionPermiso = $tipoUsuarioFormat['ust_nombre'];
	$volt->SessionSubModulo = 'Listado Asistencia';
	$volt->SessionModulo = 'Asistencia';
    
    sendJson ($volt->render(ASISTENCIA_FE_DIR . DS . 'tpl' . DS . 'listado_asistencia.tpl'));

  }
}