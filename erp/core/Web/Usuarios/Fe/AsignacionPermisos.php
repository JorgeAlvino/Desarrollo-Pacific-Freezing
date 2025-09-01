<?php

class Usuarios_Fe_AsignacionPermisos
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
    $rsPersona = $tblPersona->getPersonaDatosGeneral(array('id' => $rsUsuario['usu_prs_id']));

    $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
    $rsUsuarioModulos = $tblUsuarioModulo->getListaUsuarioModulo($idUsuario);
    
    $tblModulos = new Fw_Ds_Modulo();
    $rsModulos = $tblModulos->getListaModulos(0, $rsUsuarioModulos);
    
    $formatear = 0;
    $deshacerRetencion = 0;
    $deshacerDetraccion = 0;
    $retroceder = 0;
    
    if($rsUsuario['usu_permisos'] != '')
    {
		$permisos = json_decode($rsUsuario['usu_permisos']);
		
		$formatear = $permisos->formatear;
		$deshacerRetencion = $permisos->deshacerRetencion;
		$deshacerDetraccion = $permisos->deshacerDetraccion;
		$retroceder = $permisos->retroceder;
    }
    
    $volt= new Volt();

    $volt->rsPersona = $rsPersona;
    $volt->rsUsuario = $rsUsuario;
    $volt->rsModulos = $rsModulos;
    
    $volt->formatear = $formatear;
    $volt->deshacerRetencion = $deshacerRetencion;
    $volt->deshacerDetraccion = $deshacerDetraccion;
    $volt->retroceder = $retroceder;

    $volt->test_the_if = true;
    
    sendJson ($volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'asignacion_permisos.tpl'));
  }
}