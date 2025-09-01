<?php

class Fondos_Ds_FondoRendicionArchivo extends Fw_Ds_Ds
{
    private $tableName = TBL_FONDO_RENDICION_ARCHIVO;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    function getArchivosByRendicion($idRendicion)
    {
        if ($idRendicion != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('ra' => $this->tableName))
                ->joinLeft(array('ta' => TBL_DCN_TIPO_ARCHIVO), 'ta.tia_id = ra.rar_tia_id')
                ->where('ra.rar_tia_id != :tipoarchivo', array('tipoarchivo' => 32), TRUE)
                ->where('ra.rar_fre_id = :idrendicion', ['idrendicion' => $idRendicion], true)
                ->where('ra.rar_estado = :estado', ['estado' => 1], true)
                ->where('ra.rar_eliminado = :eliminado', ['eliminado' => 0], true);

            $sql->prepare();

            return $sql->fetchAll();
        }
    }

    public function getTotalArchivosAdjuntos($idRendicion)
    {
        if ($idRendicion != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('ra' => $this->tableName), array('numero_items' => 'COUNT(ra.rar_id)'))
                ->where('ra.rar_tia_id != :tipoarchivo', array('tipoarchivo' => 32), TRUE)
                ->where('ra.rar_fre_id = :idrendicion', array('idrendicion' => $idRendicion), TRUE)
                ->where('ra.rar_eliminado = :eliminado', array('eliminado' => 0), TRUE)
                ->group('ra.rar_fre_id');

            $sql->prepare();
            $recorSet = $sql->fetchRow();

            return $recorSet;
        }

        return 0;
    }

    public function getSumatoriaArchivosAdjuntos($idRendicion)
    {
        if ($idRendicion != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('ra' => $this->tableName), array('monto_total' => 'SUM(rar_importe_entregado)', 'monto_total_simbolo' => 'CONCAT(tim_simbolo," ",SUM(rar_importe_entregado))'))
                ->joinInner(array('fr' => TBL_FONDO_RENDICION), 'fr.fre_id = ra.rar_fre_id')
                ->joinInner(array('fo' => TBL_FONDO), 'fo.fon_id = fr.fre_fon_id')
                ->joinInner(array('mo' => TBL_FCT_TIPO_MONEDA), 'mo.tim_id = fo.fon_tim_id')
                ->where('ra.rar_fre_id = :idrendicion', array('idrendicion' => $idRendicion), true)
                ->where('ra.rar_eliminado = :eliminado', array('eliminado' => 0), true)
                ->where('ra.rar_estado = :estado', array('estado' => 1), true)
                ->group('ra.rar_fre_id');

            $sql->prepare();
            $recorSet = $sql->fetchRow();

            if ($recorSet !== false) {
                return $recorSet;
            }

            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('fr' => TBL_FONDO_RENDICION))
                ->joinInner(array('fo' => TBL_FONDO), 'fo.fon_id = fr.fre_fon_id')
                ->joinInner(array('mo' => TBL_FCT_TIPO_MONEDA), 'mo.tim_id = fo.fon_tim_id')
                ->where('fr.fre_id = :idrendicion', array('idrendicion' => $idRendicion), TRUE);

            $sql->prepare();
            $simbolo = $sql->fetchRow();

            return [
                'monto_total'           => 0,
                'monto_total_simbolo'   => $simbolo['tim_simbolo'] . ' ' . number_format(0, 2, '.', ',')
            ];
        }

        return 0;
    }
}
