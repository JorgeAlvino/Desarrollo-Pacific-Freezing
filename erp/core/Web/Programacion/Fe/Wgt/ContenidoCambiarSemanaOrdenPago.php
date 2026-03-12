<?php

class Programacion_Fe_Wgt_ContenidoCambiarSemanaOrdenPago
{
    public function render()
    {
        $idordenpago = $_POST['idordenpago'];

        $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();

        $rsSemanaPosteriores = $tblPeriodoSemanaIso->getPeriodoSemanaActualyPosteriores();

        $volt = new Volt();

        $volt->idordenpago = $idordenpago;
        $volt->rsSemanaPosteriores = $rsSemanaPosteriores;

        echo $volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_cambiar_semana_orden_pago.tpl');
    }
}
