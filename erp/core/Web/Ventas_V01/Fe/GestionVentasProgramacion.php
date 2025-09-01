<?php

class Ventas_Fe_GestionVentasProgramacion
{
    public function render()
    {

        $volt = new Volt();
        
        $volt->idUser = $_SESSION[FE_USER_SESSION]['usu_id'];
        
        sendJson($volt->render(VENTAS_FE_DIR . DS . 'tpl' . DS . 'gestion_ventas_programacion.tpl'));
        //sendJson($volt->render(VENTAS_FE_DIR . DS . 'tpl' . DS . 'gestion_programacion.tpl'));
    }
}
