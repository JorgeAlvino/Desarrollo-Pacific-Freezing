<?php

class Usuarios_Fe_ConfigurarUsuario
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $idUsuario = bmgPrm(2);

        $tblPersona = new Personas_Ds_Persona();
        $tblUsuario = new Usuarios_Ds_Usuario();

        $rsUsuario = $tblUsuario->getRow(array('usu_id' => $idUsuario));

        $rsPersona = $tblPersona->getPersonaDatosGeneral(array('id' => $rsUsuario['usu_prs_id']));

        $nuevoPermiso = ($rsUsuario['usu_nuevo_permiso'] == 1) ? true : false;

        $volt = new Volt();

        $volt->rsUsuario = $rsUsuario;
        $volt->rsPersona = $rsPersona;
        $volt->nuevoPermiso = $nuevoPermiso;

        sendJson($volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'configurar_usuario.tpl'));
    }
}
