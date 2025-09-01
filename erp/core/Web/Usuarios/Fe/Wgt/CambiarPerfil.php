<?php

class Usuarios_Fe_Wgt_CambiarPerfil
{
	public function render()
	{
		$idUsuario = $_POST['idUsuario'];

		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getUsuario($idUsuario);

		$tblPerfil = new Usuarios_Ds_Perfil();
    $rsPerfiles = $tblPerfil->getPerfilesActivos();

    $tblUsuarioPerfil = new Usuarios_Ds_UsuarioPerfil();
    $rsUsuarioPerfil = $tblUsuarioPerfil->getUsuarioPerfil($idUsuario);
		
		$volt= new Volt();

		$volt->rsUsuario = $rsUsuario;
		$volt->rsPerfiles = $rsPerfiles;
		$volt->rsUsuarioPerfil = $rsUsuarioPerfil;

	  $volt->test_the_if = true;

	  echo $volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'wgt_cambiar_perfil.tpl');

	}
}