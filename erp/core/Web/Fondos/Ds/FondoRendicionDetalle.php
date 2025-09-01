<?php

class Fondos_Ds_FondoRendicionDetalle extends Fw_Ds_Ds
{
    private $tableName = TBL_FONDO_RENDICION_DETALLE;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getRendicionItems($idRendicion = '')
    {
        if ($idRendicion != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('rd' => $this->tableName), array('frd_id', 'frd_monto_entregado' => 'IF(frd_monto_entregado != "", CONCAT(tim_simbolo," ",frd_monto_entregado), CONCAT(tim_simbolo," ","00.00"))', 'frd_comentario_entregado', 'frd_monto_devuelto' => 'IF(frd_monto_devuelto != "", CONCAT(tim_simbolo," ",frd_monto_devuelto), CONCAT(tim_simbolo," ","00.00"))', 'frd_comentario_devuelto', 'frd_fecha_registro', 'frd_hora_registro', 'frd_estado'))
                ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'rd.frd_fod_id = fd.fod_id', array('fod_id', 'fod_motivo', 'fod_monto_estimado_2' => 'fod_monto_estimado', 'fod_monto_estimado' => 'CONCAT(tim_simbolo," ",fod_monto_estimado)', 'fod_estado', 'fod_termino_sustentar'))
                ->joinLeft(array('fo' => TBL_FONDO), 'fo.fon_id = fd.fod_fon_id')
                ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'fd.fod_id = do.dcu_fod_id', array('dcu_id', 'dcu_cdo_id', 'dcu_tdo_id', 'dcu_loc_id', 'dcu_serie_numero', 'dcu_rte_nombre', 'dcu_importe' => 'IF(dcu_importe != "", CONCAT(tim_simbolo," ",dcu_importe), CONCAT(tim_simbolo," ","00.00"))', 'dcu_estado', 'fecha_registro_format' => 'DATE_FORMAT(do.dcu_fecha_registro, "%d/%m/%Y")', 'dcu_fecha_recepcion'))
                ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre' => 'IF(tdo_nombre != "", tdo_nombre, "- - -")'))
                ->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'fd.fod_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
                ->where('rd.frd_fre_id = :idrendicion', ['idrendicion' => $idRendicion], true)
                ->where('rd.frd_eliminado = :eliminado', ['eliminado' => 0], true)
                ->where('fd.fod_id_padre IS NULL', [], false)
                ->where('fd.fod_eliminado = :eliminado', ['eliminado' => 0], true);

            $sql->prepare();

            return $sql->fetchAll();
        }

        return [];
    }

    public function getRendicionItemsNuevo($idRendicion = '')
    {
        if ($idRendicion != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('fr' => TBL_FONDO_RENDICION))
                ->joinInner(array('fo' => TBL_FONDO), 'fo.fon_id = fr.fre_fon_id')
                ->joinInner(array('do' => TBL_DCN_DOCUMENTO), 'do.dcu_fod_id = fo.fon_id')
                ->joinInner(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id')
                ->joinInner(array('mo' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = mo.tim_id')
                ->where('do.dcu_fondo_nuevo = :fondonuevo', array('fondonuevo' => 1), true)
                ->where('fr.fre_id = :idrendicion', array('idrendicion' => $idRendicion), true)
                //->from(array('rd' => $this->tableName), array('frd_id', 'frd_monto_entregado' => 'IF(frd_monto_entregado != "", CONCAT(tim_simbolo," ",frd_monto_entregado), CONCAT(tim_simbolo," ","00.00"))', 'frd_comentario_entregado', 'frd_monto_devuelto' => 'IF(frd_monto_devuelto != "", CONCAT(tim_simbolo," ",frd_monto_devuelto), CONCAT(tim_simbolo," ","00.00"))', 'frd_comentario_devuelto', 'frd_fecha_registro', 'frd_hora_registro', 'frd_estado'))
                //->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'rd.frd_fod_id = fd.fod_id', array('fod_id', 'fod_motivo', 'fod_monto_estimado_2' => 'fod_monto_estimado', 'fod_monto_estimado' => 'CONCAT(tim_simbolo," ",fod_monto_estimado)', 'fod_estado', 'fod_termino_sustentar'))
                //->joinLeft(array('fo' => TBL_FONDO), 'fo.fon_id = fd.fod_fon_id')
                //->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'fd.fod_id = do.dcu_fod_id', array('dcu_id', 'dcu_cdo_id', 'dcu_tdo_id', 'dcu_loc_id', 'dcu_serie_numero', 'dcu_rte_nombre', 'dcu_importe' => 'IF(dcu_importe != "", CONCAT(tim_simbolo," ",dcu_importe), CONCAT(tim_simbolo," ","00.00"))', 'dcu_estado', 'fecha_registro_format' => 'DATE_FORMAT(do.dcu_fecha_registro, "%d/%m/%Y")'))
                //->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre' => 'IF(tdo_nombre != "", tdo_nombre, "- - -")'))
                //->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'fd.fod_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
                //->where('rd.frd_fre_id = :idrendicion', ['idrendicion' => $idRendicion], true)
                //->where('rd.frd_eliminado = :eliminado', ['eliminado' => 0], true)
                //->where('fd.fod_id_padre IS NULL', [], false)
                //->where('fd.fod_eliminado = :eliminado', ['eliminado' => 0], true);
            ;

            $sql->prepare();

            return $sql->fetchAll();
        }

        return [];
    }

    public function getSubItemsFondoRendicionDetalle($idFondoDetalle = '')
    {
        if ($idFondoDetalle != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('rd' => $this->tableName), array('frd_id', 'frd_monto_entregado' => 'IF(frd_monto_entregado != "", CONCAT(tim_simbolo," ",frd_monto_entregado), CONCAT(tim_simbolo," ","00.00"))', 'frd_comentario_entregado', 'frd_monto_devuelto' => 'IF(frd_monto_devuelto != "", CONCAT(tim_simbolo," ",frd_monto_devuelto), CONCAT(tim_simbolo," ","00.00"))', 'frd_comentario_devuelto', 'frd_fecha_registro', 'frd_hora_registro', 'frd_estado'))
                ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'fd.fod_id = rd.frd_fod_id', array('fod_id', 'fod_motivo', 'fod_monto_estimado_2' => 'fod_monto_estimado', 'fod_monto_estimado' => 'CONCAT(tim_simbolo," ",fod_monto_estimado)', 'fod_estado', 'fod_termino_sustentar'))
                ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'fd.fod_id = do.dcu_fod_id', array('dcu_id', 'dcu_cdo_id', 'dcu_tdo_id', 'dcu_loc_id', 'dcu_serie_numero', 'dcu_rte_nombre', 'dcu_importe' => 'IF(dcu_importe != "", CONCAT(tim_simbolo," ",dcu_importe), CONCAT(tim_simbolo," ","00.00"))', 'dcu_estado', 'fecha_registro_format' => 'DATE_FORMAT(do.dcu_fecha_registro, "%d/%m/%Y")'))
                ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'do.dcu_id = ds.dcs_dcu_id', array('dcs_id', 'dcs_nombre_archivo_xml'))
                ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre' => 'IF(tdo_nombre != "", tdo_nombre, "- - -")'))
                ->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'fd.fod_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
                ->where('fd.fod_id_padre = :idfondodetalle', ['idfondodetalle' => $idFondoDetalle], true)
                ->where('fd.fod_eliminado = :eliminado', ['eliminado' => 0], true)
                ->where('rd.frd_eliminado = :eliminado', ['eliminado' => 0], true);

            $sql->prepare();

            return $sql->fetchAll();
        }

        return [];
    }
}
