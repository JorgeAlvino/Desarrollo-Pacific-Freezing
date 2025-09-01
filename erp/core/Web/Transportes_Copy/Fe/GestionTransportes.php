<?php

class Transportes_Fe_GestionTransportes
{
    public function render()
    {

        $volt = new Volt();
        
        sendJson($volt->render(TRANSPORTES_FE_DIR . DS . 'tpl' . DS . 'gestion_transportes.tpl'));
    }
}
