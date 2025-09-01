<?php

class Tareas_Fe_Dashboard
{
    public function render()
    {
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        header('Content-Type: application/json');

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        $tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
        $tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
        $tblFondo = new Fondos_Ds_Fondo();

        $documentosPendientes = $tblDcnDocumento->getDocumentoPendientesGerencia();
        $programacionesPendientes = $tblPrpProgramacion->getProgramacionesPendientesGerencia();
        $ordenesPagoPendientes = $tblPrpOrdenPago->getOrdenesPagoPendientesGerencia();
        $fondosPendientes = $tblFondo->getFondosPendientesGerencia();

        $volt = new Volt();

        $volt->documentosPendientes = json_encode($documentosPendientes);
        $volt->programacionesPendientes = json_encode($programacionesPendientes);
        $volt->ordenesPagoPendientes = json_encode($ordenesPagoPendientes);
        $volt->fondosPendientes = json_encode($fondosPendientes);

        sendJson($volt->render(TAREAS_FE_DIR . DS . 'tpl' . DS . 'dashboard_gerencia.tpl'));
    }
}
