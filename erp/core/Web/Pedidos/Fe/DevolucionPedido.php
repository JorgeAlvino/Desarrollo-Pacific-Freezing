<?php

class Pedidos_Fe_DevolucionPedido
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }


        $volt = new Volt();
        $volt->test_the_if = true;

       

        sendJson($volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'devolucion_pedido.tpl'));
    }
}
