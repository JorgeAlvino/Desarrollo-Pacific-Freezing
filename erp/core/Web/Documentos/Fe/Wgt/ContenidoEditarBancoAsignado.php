<?php

class Documentos_Fe_Wgt_ContenidoEditarBancoAsignado
{
    public function render()
    {
        $idDocumento = $_POST['idDocumento'];

        $tblDcnDocumento = new Documentos_Ds_DcnDocumento;
        $tblDcnDocumentoDcnRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();

        $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
        $rsDocumentoCuentas = $tblDcnDocumentoDcnRemitenteCuenta->getCuentasPorIdDocumento($idDocumento);

        $volt = new Volt();

        $volt->idDocumento = $idDocumento;
        $volt->rsDcnDocumento = $rsDcnDocumento;

        if (count($rsDocumentoCuentas) > 0) {
            $volt->rsDocumentoCuentas = $rsDocumentoCuentas;
        }

        echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_editar_banco_asignado.tpl');
    }
}
