<?php

//Entidad de DB:Webapp Table:ws_dcn_documento_temporal

class Documentos_Ds_DcnDocumentoTemporal extends Fw_Ds_Ds
{
    private $tableName = TBL_DCN_DOCUMENTO_TEMPORAL;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function verificarExistenciaDocumento($rucEmisor = '', $serie = '', $correlativo = '', $tipoDocumento = '')
    {
        if ($tipoDocumento == '') {
            if ($rucEmisor != '' && $serie != '' && $correlativo != '') {
                $sql = new Fw_Ds_Select();

                $sql->select()
                    ->from(['do' => $this->tableName])
                    ->where('do.dcu_rte_numero = :ruc', ['ruc' => $rucEmisor], TRUE)
                    ->where('do.dcu_serie = :serie', ['serie' => $serie], TRUE)
                    ->where('do.dcu_numero = :numero', ['numero' => $correlativo], TRUE)
                    ->where('do.dcu_eliminado = :eliminado', ['eliminado' => 0], TRUE);

                $sql->prepare();
                $rsDocumento = $sql->fetchRow();

                if (count($rsDocumento) > 0) {
                    return $rsDocumento;
                }
            }
        } else {
            if ($rucEmisor != '' && $serie != '' && $correlativo != '') {
                $sql = new Fw_Ds_Select();

                $sql->select()
                    ->from(['do' => $this->tableName])
                    ->where('do.dcu_rte_numero = :ruc', ['ruc' => $rucEmisor], TRUE)
                    ->where('do.dcu_serie = :serie', ['serie' => $serie], TRUE)
                    ->where('do.dcu_numero = :numero', ['numero' => $correlativo], TRUE)
                    ->where('do.dcu_tdo_id = :tipo', ['tipo' => $tipoDocumento], TRUE)
                    ->where('do.dcu_eliminado = :eliminado', ['eliminado' => 0], TRUE);

                $sql->prepare();
                $rsDocumento = $sql->fetchRow();

                if (count($rsDocumento) > 0) {
                    return $rsDocumento;
                }
            }
        }

        return FALSE;
    }
}
