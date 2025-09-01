<?php

class Produccion_Fe_GestionProduccionProgramacion
{
    public function render()
    {

        $volt = new Volt();
        
        $volt->idUser = $_SESSION[FE_USER_SESSION]['usu_id'];
        
        sendJson($volt->render(PRODUCCION_FE_DIR . DS . 'tpl' . DS . 'gestion_produccion_programacion.tpl'));
    }
}
