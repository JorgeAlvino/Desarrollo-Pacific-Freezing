<?php

class Usuarios_Fe_modificarUsuario
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }  
    
    $idUsuario = bmgPrm(2);

    $tblUsuario = new Usuarios_Ds_Usuario();

    $rsUsuario = $tblUsuario->getRow(array('usu_id' => $idUsuario));

    $tblPersona = new Personas_Ds_Persona();
    $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
    $tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();

    $rsPersona = $tblPersona->getPersonaDatosGeneral(array('id' => $rsUsuario['usu_prs_id']));

    $rsEmpresas = $tblPersonaEmpresa->getPersonaEmpersas($rsUsuario['usu_prs_id']);

    foreach ($rsEmpresas as $key => $value)
    {
      $rsEmpresaOrganizaciones  = $tblPersonaEmpresaOrganizacion->getPersonaEmpresaOrganizaciones($rsUsuario['usu_prs_id'], $value['id']);
      $rsEmpresas[$key]['organizaciones'] = $rsEmpresaOrganizaciones;
    }

    $tblPerfil = new Usuarios_Ds_Perfil();
    $rsPerfiles = $tblPerfil->getPerfilesActivos();

    $tblUsuarioPerfil = new Usuarios_Ds_UsuarioPerfil();
    $rsUsuarioPerfil = $tblUsuarioPerfil->getUsuarioPerfil($idUsuario);
    //var_dump($rsUsuarioPerfil);
    $tblEmpresa = new Empresas_Ds_Empresa();
    $rsEmpresasOrganizaciones = $tblEmpresa->getEmpresasOrganizaciones();

    $volt= new Volt();

    $volt->rsPersona = $rsPersona;
    $volt->rsEmpresas = $rsEmpresas;
    $volt->rsUsuario = $rsUsuario;

    $volt->rsPerfiles = $rsPerfiles;
    $volt->rsEmpresasOrganizaciones = $rsEmpresasOrganizaciones;
    $volt->rsUsuarioPerfil = $rsUsuarioPerfil;

    $volt->test_the_if = true;
    
    sendJson ($volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'modificar_usuario.tpl'));

  }
}