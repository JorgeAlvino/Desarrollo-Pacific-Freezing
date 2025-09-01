<?php

class Main_Fe_Svc_PreviewAvatar
{
  public function doIt()
  {
    $usuario = $_POST['usuario'];

    if($usuario != '')
    {
    	$tblUsuario = new Main_Ds_Usuario();

    	$rsUsuario = $tblUsuario->getRow(['usu_usuario' => $usuario]);

    	if($rsUsuario !== FALSE)
    	{
    		$tblPersona = new Main_Ds_Persona();

    		$rsPersona = $tblPersona->getRow(['prs_id' => $rsUsuario['usu_prs_id']]);

    		if($rsPersona !== FALSE && $rsPersona['prs_foto_perfil'] == 1)
    		{    			
    			echo '<i class="material-icons mdl-avatar-_ext" style="background: url('.PRINCIPAL_WEB_ROOT.'/svc/img/x120/fotoperfil_foto-'. $rsPersona['prs_id'] .'.png) center center;"></i>';

    			exit();
    		}
    	}
    }

    echo '<i class="material-icons mdl-avatar-_ext">person</i>';

  }
}