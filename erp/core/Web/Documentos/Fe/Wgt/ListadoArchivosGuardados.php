<?php

class Documentos_Fe_Wgt_ListadoArchivosGuardados
{
    public function render($idDocumento = '')
    {
        if ($idDocumento != '') {
            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
            $tblDcnDocumentoArchivo = new Documentos_Ds_DcnDocumentoArchivo();

            $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
            $rsDcnDocumentoArchivo = $tblDcnDocumentoArchivo->getArchivosByDocumento($idDocumento);

            $volt = new Volt();
            $volt->test_the_if = true;

            $volt->rsDcnDocumento = $rsDcnDocumento;
            $volt->rsDcnDocumentoArchivo = $rsDcnDocumentoArchivo;

            $editor = 0;
            $rsdato = (new Select())->from(['dop' => TBL_DCN_DOCUMENTO_ORDEN_PAGO])
                ->where('dop.op_dcu_id = ' . $idDocumento . '')
                ->fetchAll();

            foreach ($rsdato as $item) {
                if (
                    $item->op_estado != DCN_DOCUMENTO_ESTADO_ID_REGISTRADO && $item->op_estado != DCN_DOCUMENTO_ESTADO_ID_INGRESADO
                    //&& $item->op_estado != DCN_DOCUMENTO_ESTADO_ID_ANULADO)
                    && $item->op_estado != DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO && $item->op_estado != DCN_DOCUMENTO_ESTADO_ID_ANULADO
                    && $item->op_estado != DCN_DOCUMENTO_ESTADO_ID_CANCELADO
                ) {
                    if ($item->op_eliminado != 1) {
                        $editor++;
                    }
                }
            }

            if ($editor != 0) {
                $volt->rsCondicionEditor = true;
            }

            return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_listado_archivos_guardados.tpl');
        }
    }
}
