<?php

class Fondos_Fe_Wgt_ContenidoListadoArchivosGuardados
{
    public function render($idRendicion = '')
    {
        if ($idRendicion != '') {
            $tblFondo = new Fondos_Ds_Fondo();
            $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
            $tblFondoRendicionArchivo = new Fondos_Ds_FondoRendicionArchivo();


            $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_id' => $idRendicion]);
            $rsFondoRendicionArchivo = $tblFondoRendicionArchivo->getArchivosByRendicion($idRendicion);

            $rsFondo = $tblFondo->getRow(['fon_id' => $rsFondoRendicion['fre_fon_id']]);

            if ($rsFondo['fon_nuevo'] == 1) {
                $moneda = (array) (new R())->get(TBL_FCT_TIPO_MONEDA, 'tim_id', $rsFondo['fon_tim_id']);
                foreach ($rsFondoRendicionArchivo as $key => $archivo) {
                    $rsFondoRendicionArchivo[$key]['rar_importe_entregado'] = $moneda['tim_simbolo'] . ' ' . $archivo['rar_importe_entregado'];
                }
            }

            $volt = new Volt();
            $volt->test_the_if = true;

            $volt->rsFondo = $rsFondo;
            $volt->rsFondoRendicion = $rsFondoRendicion;
            $volt->rsFondoRendicionArchivo = $rsFondoRendicionArchivo;

            return $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_listado_archivos_guardados.tpl');
        }
    }
}
