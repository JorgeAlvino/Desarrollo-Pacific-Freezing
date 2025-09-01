<?php

class Documentos_Fe_Wgt_ContenidoExportarDocumentosStarsoft
{
    public function render()
    {
        $volt = new Volt();

        echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_exportar_documentos_starsoft.tpl');
    }
}
