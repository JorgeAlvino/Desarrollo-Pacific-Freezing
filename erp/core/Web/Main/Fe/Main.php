<?php

class Main_Fe_Main
{

    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $tblNoticia = new Noticias_Ds_Noticia();
        $tblNoticiaDetalle = new Noticias_Ds_NoticiaDetalle();
        $rsNoticia = $tblNoticia->getRow(['not_estado' => 1, 'not_eliminado' => 0]);
        $rsNoticiaDetalle = $tblNoticiaDetalle->getAll(['nod_not_id' => $rsNoticia['not_id'], 'nod_estado' => 1, 'nod_eliminado' => 0]);

        $listaEmpresaTheme = [11, 19, 42, 43];

        if (in_array($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $listaEmpresaTheme)) {
            $dirTheme = 'emp' . $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        } else {
            $dirTheme = 'windows';
        }

        //Agregando Tailwind
        $_SESSION['tailwind'] = false;

        $tblUsuario = new Usuarios_Ds_Usuario();

        $volt = new Volt();
        $volt->dirTheme = $dirTheme;
        $volt->titulo = APP_TITLE;
        $volt->BASE_WEB_ROOT = BASE_WEB_ROOT;
        $volt->BEUI_ROOT = BEUI_ROOT;
        //$volt->JBBRD_CERT = base64_encode($_SESSION['sessionid']);
        //$volt->USER_ID = md5($_SESSION[FE_USER_SESSION]['usu_id']);
        $volt->rsNoticia = $rsNoticia;
        $volt->rsNoticiaDetalle = $rsNoticiaDetalle;

        $volt->WS_URL_PORT = WS_URL_PORT;
        $volt->WS_TOKEN_USER = $tblUsuario->getToken($_SESSION['app']['usu_id']);

        $volt->keyStringRand = bmgRandomString(7);

        $volt->menuPrincipal = (new Main_Fe_Wgt_MenuPrincipal())->render();

        $volt->tailwind = $_SESSION['tailwind'];
        $volt->opcionNoticia = true;
        
        $volt->Empresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'];
        $volt->Localidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_organizacion'];
        
        
        // Session //

        $volt->SessionUser = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres']. ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_materno'];
        $volt->SessionEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'];
        $volt->SessionLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_organizacion'];

        echo $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'base_page.tpl');
    }
}
