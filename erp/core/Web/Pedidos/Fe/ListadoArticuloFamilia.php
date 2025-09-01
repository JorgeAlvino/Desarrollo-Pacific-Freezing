<?php

class Pedidos_Fe_ListadoArticuloFamilia
{
    public function render()
    {
        $volt = new Volt();

        sendJson($volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'listado_articulo_familia.tpl'));
    }
}
