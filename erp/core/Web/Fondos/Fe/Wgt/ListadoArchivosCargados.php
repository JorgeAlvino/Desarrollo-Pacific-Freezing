<?php

class Fondos_Fe_Wgt_ListadoArchivosCargados
{
    public function render()
    {
        $volt = new Volt();

        $volt->test_the_if = true;

        $archivosDocumento = $_SESSION['_prepareJustificacionFondo']['archivos'];

        foreach ($archivosDocumento as $key => $item) {
            $archivosDocumento[$key]['archivo_size_format'] = $item['archivo_size'] / 1024 / 1024;
            $archivosDocumento[$key]['archivo_size_format'] = number_format($archivosDocumento[$key]['archivo_size_format'], 2, '.', '');
        }

        $volt->archivosDocumento = $archivosDocumento;

        return $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_listado_archivos_cargados.tpl');
    }
}
