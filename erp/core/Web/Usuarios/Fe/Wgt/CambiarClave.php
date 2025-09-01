<?php

class Usuarios_Fe_Wgt_CambiarClave
{
	public function render()
	{
		$idUsuario = $_POST['idUsuario'];

		$tblUsuario = new Usuarios_Ds_Usuario();

		$rsUsuario = $tblUsuario->getUsuario($idUsuario);
		
		$volt= new Volt();

		$volt->rsUsuario = $rsUsuario;

	  $volt->test_the_if = true;

	  echo $volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'wgt_cambiar_clave.tpl');

	}
}