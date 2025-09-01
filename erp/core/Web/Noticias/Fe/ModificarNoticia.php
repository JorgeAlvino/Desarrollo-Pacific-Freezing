<?php

class Noticias_Fe_ModificarNoticia
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $idNoticia = bmgPrm(2);

        $tblNoticia = new Noticias_Ds_Noticia();

        $rsNoticia = $tblNoticia->getRow(['not_id' => $idNoticia]);

        $volt = new Volt();

        $volt->idNoticia = $idNoticia;
        $volt->rsNoticia = $rsNoticia;

        sendJson($volt->render(NOTICIAS_FE_DIR . DS . 'tpl' . DS . 'modificar_noticia.tpl'));
    }
}
