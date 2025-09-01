<?php

class Main_Fe_Configuraciones
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $tblTema = new Main_Ds_TemaApp();

        $rsTemas = $tblTema->getAll();

        $volt = new Volt();

        $volt->rsTemas = $rsTemas;

        sendJson($volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'configuraciones.tpl'));
    }
}
