<?php

class Tareas_Fe_ListadoReparaciones
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $volt = new Volt();
        
       
        sendJson($volt->render(TAREAS_FE_DIR . DS . 'tpl' . DS . 'listado_reparaciones.tpl'));
    }
}
