<?php

//Entidad de DB:Webapp Table:ws_dcn_documento_accion

class Documentos_Ds_DcnDocumentoAccion extends Fw_Ds_Ds
{
    private $tableName = 'ws_dcn_documento_accion';

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getLastRecord($idDocumento = '', $tipo = '')
    {
        if ($idDocumento != '' && $tipo != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('da' => $this->tableName))
                ->where('da.dca_dcu_id = ?', $idDocumento)
                ->where('da.dca_tipo = ?', $tipo)
                ->order('da.dca_id DESC');

            $sql->prepare();
            $getLastRecord = $sql->fetchRow();

            if (count($getLastRecord) > 0) {
                return $getLastRecord;
            } else {
                return FALSE;
            }
        }
        return FALSE;
    }

    public function getUltimoEstadoExcepto($idDocumento = '', $excepto = DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS)
    {
        if ($idDocumento != '' && $excepto != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('da' => $this->tableName))
                ->where('da.dca_dcu_id = ?', $idDocumento)
                ->where('da.dca_tipo != ?', $excepto)
                ->order('da.dca_id DESC');

            $sql->prepare();
            $getLastRecord = $sql->fetchRow();

            if (count($getLastRecord) > 0) {
                return $getLastRecord;
            } else {
                return FALSE;
            }
        }
        return FALSE;
    }
}
