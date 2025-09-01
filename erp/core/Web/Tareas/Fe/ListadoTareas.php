<?php

class Tareas_Fe_ListadoTareas
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $volt = new Volt();
        
        $tblTareaTag = new Tareas_Ds_TareaTag();
        
        $rsTags = $tblTareaTag->getAll(['tart_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'], 'tart_eliminado' => 0]);
        
        $tblUsuario = new Usuarios_Ds_Usuario();
        
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        
        $volt->rsTags = $rsTags;
        $volt->filterstring = $rsUsuario['usu_filter_dashboard'];
        $volt->filters = json_decode($rsUsuario['usu_filter_dashboard'])[0];
        
       
        sendJson($volt->render(TAREAS_FE_DIR . DS . 'tpl' . DS . 'listado_tareas.tpl'));
    }
}
