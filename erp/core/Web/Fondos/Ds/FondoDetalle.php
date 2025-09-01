<?php

class Fondos_Ds_FondoDetalle extends Fw_Ds_Ds
{
    private $tableName = TBL_FONDO_DETALLE;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getFondoItems($idFondo = '')
    {
        if ($idFondo != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('fd' => $this->tableName), array('fod_id', 'fod_motivo', 'fod_motivo_registro', 'fod_motivo_cancelacion', 'monto_estimado' => 'fod_monto_estimado', 'fod_monto_estimado' => 'CONCAT(tim_simbolo," ",fod_monto_estimado)', 'fod_estado', 'fod_termino_sustentar'))
                ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_pdi_id', 'fon_pfp_id', 'fon_fot_id'))
                ->joinLeft(array('rd' => TBL_FONDO_RENDICION_DETALLE), 'fd.fod_id = rd.frd_fod_id', array('frd_id', 'frd_monto_entregado', 'frd_estado'))
                ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'fd.fod_id = do.dcu_fod_id', array('dcu_id', 'dcu_loc_id', 'dcu_estado', 'dcu_serie', 'dcu_numero', 'dcu_serie_numero' => 'IF(dcu_serie_numero != "", dcu_serie_numero, "- - -")', 'dcu_tdo_id', 'dcu_fecha_recepcion', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_rte_numero' => 'IF(dcu_rte_numero != "", dcu_rte_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_importe_sin_simbolo' => 'dcu_importe', 'dcu_importe_neto', 'dcu_importe' => 'IF(dcu_importe_neto != "", CONCAT(tim_simbolo," ",dcu_importe_neto), "- - -")', 'fecha_registro_format' => 'DATE_FORMAT(do.dcu_fecha_registro, "%d/%m/%Y")', 'dcu_eliminado'))
                ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'do.dcu_id = ds.dcs_dcu_id', array('dcs_id', 'dcs_nombre_archivo_xml'))
                ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre' => 'IF(tdo_nombre != "", tdo_nombre, "- - -")'))
                ->joinLeft(array('em' => TBL_EMPRESA), 'fd.fod_emp_id = em.emp_id', array('emp_id', 'emp_nombre'))
                ->joinLeft(array('lo' => TBL_LOCALIDAD), 'fd.fod_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
                ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'fd.fod_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
                ->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'fd.fod_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
                ->where('fd.fod_fon_id = :fondo', ['fondo' => $idFondo], true)
                ->where('fd.fod_id_padre IS NULL', [], false)
                ->where('fd.fod_eliminado = :eliminado', ['eliminado' => 0], true);

            $sql->prepare();
            return $sql->fetchAll();
        }

        return [];
    }

    public function getSubItemsFondoDetalle($idFondoDetalle = '')
    {
        if ($idFondoDetalle != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('fd' => $this->tableName), array('fod_id', 'fod_motivo', 'fod_motivo_registro', 'fod_motivo_cancelacion', 'fod_monto_estimado' => 'CONCAT(tim_simbolo," ",fod_monto_estimado)', 'fod_estado', 'fod_termino_sustentar'))
                ->joinLeft(array('rd' => TBL_FONDO_RENDICION_DETALLE), 'fd.fod_id = rd.frd_fod_id', array('frd_id', 'frd_monto_entregado', 'frd_estado'))
                ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'fd.fod_id = do.dcu_fod_id', array('dcu_id', 'dcu_serie', 'dcu_numero', 'dcu_serie_numero' => 'IF(dcu_serie_numero != "", dcu_serie_numero, "- - -")', 'dcu_tdo_id', 'dcu_fecha_recepcion', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_rte_numero' => 'IF(dcu_rte_numero != "", dcu_rte_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_importe', 'dcu_importe_neto', 'dcu_importe' => 'IF(dcu_importe_neto != "", CONCAT(tim_simbolo," ",dcu_importe_neto), "- - -")', 'fecha_registro_format' => 'DATE_FORMAT(do.dcu_fecha_registro, "%d/%m/%Y")'))
                ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'do.dcu_id = ds.dcs_dcu_id', array('dcs_id', 'dcs_nombre_archivo_xml'))
                ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre' => 'IF(tdo_nombre != "", tdo_nombre, "- - -")'))
                ->joinLeft(array('em' => TBL_EMPRESA), 'fd.fod_emp_id = em.emp_id', array('emp_id', 'emp_nombre'))
                ->joinLeft(array('lo' => TBL_LOCALIDAD), 'fd.fod_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
                ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'fd.fod_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
                ->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'fd.fod_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
                ->where('fd.fod_id_padre = :idfondodetalle', ['idfondodetalle' => $idFondoDetalle], true)
                ->where('fd.fod_eliminado = :eliminado', ['eliminado' => 0], true);

            $sql->prepare();

            return $sql->fetchAll();
        }

        return [];
    }

    public function getFondoTotalSustentos($idFondo = '')
    {
        if ($idFondo != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('fd' => $this->tableName), array('fod_id'))
                ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'fd.fod_id = do.dcu_fod_id', array('monto_sustentos' => 'SUM(do.dcu_importe)'))
                ->where('fd.fod_fon_id = :fondo', ['fondo' => $idFondo], true)
                ->where('fd.fod_eliminado = :eliminado', ['eliminado' => 0], true)
                ->group('fd.fod_fon_id');

            $sql->prepare();
            return $sql->fetchRow();
        }

        return [];
    }

    public function getFondoTotalSustentosNuevo($idFondo = '')
    {
        if ($idFondo != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('do' => TBL_DCN_DOCUMENTO), array('monto_sustentos' => 'SUM(do.dcu_importe)'))
                ->where('do.dcu_fod_id = :fondo', ['fondo' => $idFondo], true)
                ->where('do.dcu_fondo_nuevo = :fondonuevo', ['fondonuevo' => 1], true)
                ->where('do.dcu_eliminado = :eliminado', ['eliminado' => 0], true)
                ->group('do.dcu_fod_id');

            $sql->prepare();
            return $sql->fetchRow();
        }

        return [];
    }
}
