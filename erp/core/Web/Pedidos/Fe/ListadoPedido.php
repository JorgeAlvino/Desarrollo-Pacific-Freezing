<?php

class Pedidos_Fe_ListadoPedido
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $volt = new Volt();
        $volt->test_the_if = true;

        $listaTipo = $_SESSION['mod_pedidos']['listado_pedido']['lista_tipo'];

        if ($listaTipo == '') {
            $listaTipo = 1;
        }

        if ($listaTipo == 1) {
            $strParams = $_SESSION['mod_pedidos']['listado_pedido']['filters'];
        } else {
            $strParams = $_SESSION['mod_pedidos']['listado_pedido_item']['filters'];
        }


        if ($strParams != '') {
            $objParams = json_decode($strParams);

            if (is_object($objParams[0])) {

                if ($objParams[0]->page != '') {
                    $params['page'] = $objParams[0]->page;
                }

                if ($objParams[0]->sort != '') {
                    $params['sort'] = json_encode($objParams[0]->sort);
                }

                if ($objParams[0]->filter != '') {
                    $params['filter'] = json_encode($objParams[0]->filter);
                }
            }
        }

        $volt->listaTipo = $listaTipo;

        $volt->params = $params;

        //Agregado para inhabilitar el registro en marcampo y farms antiguo
        if ($_SESSION['app']['__persona_empresa_entorno_trabajo']['emp_id'] == 11 || $_SESSION['app']['__persona_empresa_entorno_trabajo']['emp_id'] == 39) {
            $volt->inhabilitar = true;
        }

        if ($listaTipo == 1) {
            sendJson($volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'listado_pedido.tpl'));
        } else {
            sendJson($volt->render(PEDIDOS_FE_DIR . DS . 'tpl' . DS . 'listado_pedido_items.tpl'));
        }
    }
}
