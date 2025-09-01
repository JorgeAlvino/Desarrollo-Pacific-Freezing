<?php

class Fondos_Fe_ListadoFondos
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $tblFondo = new Fondos_Ds_Fondo();

        $listadoFondosPendientes = $tblFondo->getListadoFondosPendientes($_SESSION[FE_USER_SESSION]['usu_id']);

        $strParams = $_SESSION['mod_fondos']['listado_fondos']['filters'];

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

        $volt = new Volt();
        $volt->test_the_if = true;

        $volt->params = $params;
        $volt->listadoFondosPendientes = json_encode($listadoFondosPendientes);

        //Agregado para inhabilitar el registro en marcampo y farms antiguo
        if ($_SESSION['app']['__persona_empresa_entorno_trabajo']['emp_id'] == 11 || $_SESSION['app']['__persona_empresa_entorno_trabajo']['emp_id'] == 39) {
            $volt->inhabilitar = true;
        }

        sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'listado_fondos.tpl'));
    }
}
