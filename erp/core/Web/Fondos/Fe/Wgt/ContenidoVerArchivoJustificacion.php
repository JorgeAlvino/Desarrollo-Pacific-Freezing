<?php

class Fondos_Fe_Wgt_ContenidoVerArchivoJustificacion
{
    public function render()
    {
        $idArchivo = $_POST['idArchivo'];

        $rsFondoArchivo = (array) (new R())->get(TBL_FONDO_ARCHIVO, 'far_id', $idArchivo);
        $rsFondo = (array) (new R())->get(TBL_FONDO, 'fon_id', $rsFondoArchivo['far_fon_id']);

        $volt = new Volt();

        $volt->rsFondoArchivo = $rsFondoArchivo;
        $volt->rsFondo = $rsFondo;

        echo $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_archivo_justificacion.tpl');
    }
}
