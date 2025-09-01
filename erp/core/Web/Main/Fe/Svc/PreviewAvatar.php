<?php

class Main_Fe_Svc_PreviewAvatar
{
  public function doIt()
  {
    $usuario = $_POST['usuario'];

    if($usuario != '')
    {
    	$tblUsuario = new Usuarios_Ds_Usuario();

    	$rsUsuario = $tblUsuario->getRow(['usu_usuario' => $usuario]);

    	if($rsUsuario !== FALSE)
    	{
    		$tblPersona = new Personas_Ds_Persona();

    		$rsPersona = $tblPersona->getRow(['prs_id' => $rsUsuario['usu_prs_id']]);

    		if($rsPersona !== FALSE && $rsPersona['prs_foto_perfil'] == 1)
    		{    			
    			echo '<i class="material-icons mdl-avatar-_ext" style="background: url(/svc/img/x120/fotoperfil_foto-'. $rsPersona['prs_id'] .'.png) center center; margin: 30%; width: 150px; height: 150px; font-size: 150px; background-size: cover;"></i>';
    			
    			//echo '<img src="/svc/img/x120/fotoperfil_foto-'. $rsPersona['prs_id'] .'.png" alt="IMG" style="width: 80%; border-radius:50%; position:absolute;">';

    			exit();
    		}
    	}
    }

    echo '<i class="material-icons mdl-avatar-_ext" style="margin: 30%; width: 150px; height: 150px; font-size: 150px;">person</i>';

  }
}

