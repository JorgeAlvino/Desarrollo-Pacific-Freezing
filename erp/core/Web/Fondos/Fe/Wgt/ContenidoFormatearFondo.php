<?php

class Fondos_Fe_Wgt_ContenidoFormatearFondo
{
    public function render()
    {
        $idFondo = $_POST['idFondo'];

        $tblFondo = new Fondos_Ds_Fondo();
        $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();
        $tblFondoRendicion = new Fondos_Ds_FondoRendicion();

        $volt = new Volt();

        $rsFondo = $tblFondo->getRow(['fon_id' => $idFondo, 'fon_eliminado' => 0]);

        $devolverDinero = false;

        if ($rsFondo['fon_fot_id'] != 3) {
        } else {
            if ($rsFondo['fon_estado'] == FONDO_ESTADO_ID_EN_PROCESO) {
                $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_fon_id' => $idFondo]);
                $devolverDinero = (count($tblFondoRendicionArchivo->getArchivosByRendicion($rsFondoRendicion['fre_id'])) > 0) ? true : false;
            }
        }

        $volt->idFondo = $idFondo;
        $volt->devolverDinero = $devolverDinero;

        echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_formatear_fondo.tpl');
    }
}
