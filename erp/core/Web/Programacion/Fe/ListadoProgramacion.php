<?php

class Programacion_Fe_ListadoProgramacion
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
        $tblPrpProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();

        $listadoProgramacionesPendientes = $tblPrpProgramacion->getListadoProgramacionesPendientes($_SESSION[FE_USER_SESSION]['usu_id']);

        $strParams = $_SESSION['mod_programacion']['listado_programacion']['filters'];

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

        //Colocar las programaciones fuera de fecha en un contenedor común
        $rsPrpProgramacionDetalleFueraFecha = $tblPrpProgramacionDetalle->getProgramacionPendienteFueraFecha();
        global $db;
        $db->begin();
        foreach ($rsPrpProgramacionDetalleFueraFecha as $key => $programacionFueraFecha) {
            $rsProgramacion = $tblPrpProgramacion->getRow(['prg_id' => $programacionFueraFecha['pgd_prg_id']]);

            $rsContenedorProgramacionFueraFecha = $tblPrpProgramacion->getContenedorProgramacionFueraFecha($rsProgramacion['prg_emp_id'], $rsProgramacion['prg_loc_id']);

            $tblPrpProgramacionDetalle->update([
                'pgd_prg_id' => $rsContenedorProgramacionFueraFecha['prg_id']
            ], ['conditions' => 'pgd_id = ?', 'bind' => [$programacionFueraFecha['pgd_id']]]);

            /* if (count($tblPrpProgramacionDetalle->getAll(['pgd_prg_id' => $rsProgramacion['prg_id'], 'pgd_eliminado' => 0])) == 0) {
                $tblPrpProgramacion->update([
                    'prg_eliminado' => 1
                ], ['conditions' => 'prg_id = ?', 'bind' => [$rsProgramacion['prg_id']]]);
            } */
        }
        $db->commit();

        $volt = new Volt();

        $volt->params = $params;
        $volt->listadoProgramacionesPendientes = json_encode($listadoProgramacionesPendientes);

        sendJson($volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'listado_programacion.tpl'));
    }
}
