<?php

class Fondos_Fe_RegistroFondo
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        //Borramos la sesión para los temporales de reposición porque sino ocurrirá bugs cuando reinicias la página y no guardas el fondo
        unset($_SESSION['_prepareFondoReposicion']);

        $tblLocalidades = new Main_Ds_Localidad();
        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
        $tblPrpTipoPago = new Programacion_Ds_PrpTipoPago();
        $tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();
        $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
        $tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();

        $rsEmpresaAreas = $tblEmpresaArea->getLista();
        $rsPeriodoSemanaPosteriores = $tblPeriodoSemanaIso->getPeriodoSemanaPosteriores(); // getPeriodoSemanaActualyPosteriores();
        $rsPrpTipoPago = $tblPrpTipoPago->getAll(['ptp_id' => 1]);
        $rsPrpFormaPago = $tblPrpFormaPago->getAll();
        $rsFctTipoMoneda = $tblFctTipoMoneda->getAll();

        $idEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $rsEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'];
        $personaEmpresaArea = $_SESSION[FE_USER_SESSION]['__persona_empresa_area'];
        $rsLocalidades = $tblLocalidades->getLocalidadesAsignadas($idEmpresaEntornoTrabajo, $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);
        $idLocalidad = $tblLocalidades->getLocalidadSesion();

        $listadoArchivosCargados = (new Fondos_Fe_Wgt_ListadoArchivosCargados())->render();
        
        $LocalidadActual = [$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],
        					$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_organizacion']];

        $volt = new Volt();
        $volt->tailwind = $_SESSION['tailwind'];
        $volt->base_color = $_SESSION['base_color'];
        
        $volt->LocalidadActual = $LocalidadActual;

        $volt->rsLocalidades = $rsLocalidades;
        $volt->idLocalidad = $idLocalidad;
        $volt->personaEmpresaArea = $personaEmpresaArea;
        $volt->rsEmpresaAreas = $rsEmpresaAreas;
        $volt->rsPeriodoSemanaPosteriores = $rsPeriodoSemanaPosteriores;
        $volt->rsPrpTipoPago = $rsPrpTipoPago;
        $volt->rsPrpFormaPago = $rsPrpFormaPago;
        $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
        $volt->idEmpresaEntornoTrabajo = $idEmpresaEntornoTrabajo;
        $volt->rsEmpresaEntornoTrabajo = $rsEmpresaEntornoTrabajo;
        $volt->listadoArchivosCargados = $listadoArchivosCargados;

        $tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();
        $prsloc = $tblPersonaLocalidad->getRow(['prl_prs_id' => $_SESSION['app']['__persona']['prs_id'], 'prl_presente' => 1]);

        //Agregado para inhabilitar el registro en marcampo y farms antiguo
        if ($_SESSION['app']['__persona_empresa_entorno_trabajo']['emp_id'] == 11 || $_SESSION['app']['__persona_empresa_entorno_trabajo']['emp_id'] == 39) {
            $volt->inhabilitar = true;
        }

        sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'registro_fondo_nuevo.tpl'));

        /* if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
            sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'registro_fondo_nuevo.tpl'));
        } else {
            if ($prsloc['prl_loc_id'] == ID_LOCALIDAD_LIMA) {
                //sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'registro_fondo_nuevo.tpl'));
                if ($_SESSION['app']['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'] == 1) {
                    sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'registro_fondo_nuevo.tpl'));
                } else {
                    sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'registro_fondo.tpl'));
                }
            } else {
                sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'registro_fondo.tpl'));
            }
        } */

        /* if ($_SESSION[FE_USER_SESSION]['usu_id'] == 16) {
            sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'registro_fondo_nuevo.tpl'));
        } else {
            sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'registro_fondo.tpl'));
        } */

        //sendJson($volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'registro_fondo.tpl'));
    }
}
