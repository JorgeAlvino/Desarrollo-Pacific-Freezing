<?php

class Fondos_Fe_Svc_ProcesosVerFondo
{
    public function contenidoVerArchivo()
    {
        echo (new Fondos_Fe_Wgt_ContenidoVerArchivoJustificacion())->render();
    }

    public function contenidoFinalizarFondo()
    {
        echo (new Fondos_Fe_Wgt_ContenidoFinalizarFondo())->render();
    }
}
