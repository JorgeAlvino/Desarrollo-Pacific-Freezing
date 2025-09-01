<?php

class Helpdesk_Fe_Wgt_ListadoColaboradores
{
	public function render()
	{
		$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

		$idPersona = $_SESSION[FE_USER_SESSION]['usu_prs_id'];

		$rsPersonas = $tblUsuarioModulo->getUsuarioPersonaModulo(MOD_HELPDESK);

		$volt= new Volt();

	  $volt->rsPersonas = $rsPersonas;

	  $volt->test_the_if = true;

	  echo $volt->render(HELPDESK_FE_DIR . DS . 'tpl' . DS . 'wgt_listado_colaboradores.tpl');

	}
}