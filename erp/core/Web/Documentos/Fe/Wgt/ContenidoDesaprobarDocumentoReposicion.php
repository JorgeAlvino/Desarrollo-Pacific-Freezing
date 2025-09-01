<?php

class Documentos_Fe_Wgt_ContenidoDesaprobarDocumentoReposicion
{
    public function render()
    {
        $idDocumento = $_POST['idDocumento'];

        $volt = new Volt();
        $volt->idDocumento = $idDocumento;

        echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_desaprobar_documento_reposicion.tpl');
    }
}
