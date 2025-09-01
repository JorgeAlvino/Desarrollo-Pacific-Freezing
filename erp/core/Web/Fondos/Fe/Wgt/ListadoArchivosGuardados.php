<?php

class Fondos_Fe_Wgt_ListadoArchivosGuardados
{
    public function render($idFondo = '')
    {
        if ($idFondo != '') {

            $tblFondoArchivo = new Fondos_Ds_FondoArchivo();

            $rsFondo = (array) (new R())->get(TBL_FONDO, 'fon_id', $idFondo);
            $rsFondoArchivo = $tblFondoArchivo->getAll(['far_fon_id' => $idFondo, 'far_estado' => 1]);
            //$rsFondoArchivo = (array) (new R())->getAll(TBL_FONDO_ARCHIVO, 'far_fon_id', $idFondo);

            foreach ($rsFondoArchivo as $key => $item) {
                $item = (array) $item;
                $rsFondoArchivo[$key] = $item;
                $rsFondoArchivo[$key]['archivo_size_format'] = $item['far_size'] / 1024 / 1024;
                $rsFondoArchivo[$key]['archivo_size_format'] = number_format($rsFondoArchivo[$key]['archivo_size_format'], 2, '.', '');
            }

            $volt = new Volt();

            $volt->rsFondo = $rsFondo;
            $volt->rsFondoArchivo = $rsFondoArchivo;

            return $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_listado_archivos_guardados.tpl');
        }
    }
}
