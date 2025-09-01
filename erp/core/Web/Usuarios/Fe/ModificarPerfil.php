<?php

class Usuarios_Fe_ModificarPerfil
{
	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    } 

    $idPerfil = bmgPrm(2);

    $tblPerfil = new Usuarios_Ds_Perfil();

    $rsPerfil = $tblPerfil->getPerfil($idPerfil);
    
    $tblPerfilModulo = new Usuarios_Ds_PerfilModulo();

    $rsPerfilModulos = $tblPerfilModulo->getListaPerfilModulo($idPerfil);

    $tblModulos = new Fw_Ds_Modulo();

    $rsModulos = $tblModulos->getListaModulos(0,$rsPerfilModulos);

    //var_dump($rsModulos);

    $volt= new Volt();

    $volt->rsPerfil = $rsPerfil;

    $volt->rsModulos = $rsModulos;

    $volt->test_the_if = true;
    
    sendJson ($volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'modificar_perfil.tpl'));

  }
}