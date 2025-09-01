<?php

class Personas_Fe_ListadoPersona
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $strParams = $_SESSION['mod_personas']['listado_persona']['filters'];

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
        
        $volt->usuario = $_SESSION[FE_USER_SESSION]['usu_id'];

        //Agregado para inhabilitar el registro en marcampo y farms antiguo
        if ($_SESSION['app']['__persona_empresa_entorno_trabajo']['emp_id'] == 11 || $_SESSION['app']['__persona_empresa_entorno_trabajo']['emp_id'] == 39) {
            $volt->inhabilitar = true;
        }

        sendJson($volt->render(PERSONAS_FE_DIR . DS . 'tpl' . DS . 'listado_persona.tpl'));
    }
}
