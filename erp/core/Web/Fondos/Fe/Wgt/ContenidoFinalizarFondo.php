<?php

class Fondos_Fe_Wgt_ContenidoFinalizarFondo
{
    public function render()
    {
        $idFondo = $_POST['idFondo'];
        $entregarDinero = $_POST['entregarDinero'];

        unset($_SESSION['test']['archivo']);

        $volt = new Volt();

        $volt->idFondo = $idFondo;
        $volt->entregarDinero = $entregarDinero;

        return $volt->render(FONDOS_FE_DIR . DS . 'tpl' . DS . 'wgt_finalizar_fondo.tpl');
    }
}
