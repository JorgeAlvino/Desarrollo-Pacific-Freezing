<?php

class Tareas_Fe_GestionTransportes
{
    public function render()
    {

        $volt = new Volt();
        
        sendJson($volt->render(TAREAS_FE_DIR . DS . 'tpl' . DS . 'gestion_transportes.tpl'));
    }
}
