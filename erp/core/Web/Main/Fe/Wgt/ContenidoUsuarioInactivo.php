<?php

class Main_Fe_Wgt_ContenidoUsuarioInactivo
{
    public function render()
    {
        $volt = new Volt();

        echo $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_usuario_inactivo.tpl');
    }
}
