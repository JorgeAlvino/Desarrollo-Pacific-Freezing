<?php

class Exportaciones_Fe_GestionExportacionesProgramacion
{
    public function render()
    {

        $volt = new Volt();
        
        $volt->idUser = $_SESSION[FE_USER_SESSION]['usu_id'];
        
        sendJson($volt->render(EXPORTACIONES_FE_DIR . DS . 'tpl' . DS . 'gestion_exportaciones_programacion_v2.tpl'));
    }
}
