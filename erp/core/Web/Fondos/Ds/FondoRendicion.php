<?php

class Fondos_Ds_FondoRendicion extends Fw_Ds_Ds
{
    private $tableName = TBL_FONDO_RENDICION;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getCorrelativo($idEmpresa, $idperiodo)
    {
        if ($idEmpresa != '') {
            $sql = new Fw_Ds_Select();

            $tblPeriodo = new Main_Ds_Periodo();

            $rsPeriodo = $tblPeriodo->getPeriodoActual();

            $sql->select()
                ->from(array('fr' => $this->tableName), array('actual' => 'MAX(fre_correlativo)'))
                ->where('fre_prd_id = ?', $idperiodo)
                ->where('fre_emp_id = ?', $idEmpresa);

            $sql->prepare();

            $rsRecord = $sql->fetchRow();

            if ($rsRecord['actual'] !== NULL) {
                return $rsRecord['actual'];
            } else {
                return 0;
            }
        }

        return FALSE;
    }

    public function getRendicionByItem($idRendicionDetalle)
    {
        if ($idRendicionDetalle != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('rd' => TBL_FONDO_RENDICION_DETALLE), array('frd_id'))
                ->joinLeft(array('re' => TBL_FONDO_RENDICION), 're.fre_id = rd.frd_fre_id')
                ->where('rd.frd_id = :idrendiciondetalle', array('idrendiciondetalle' => $idRendicionDetalle), TRUE);

            $sql->prepare();

            $recorSet = $sql->fetchRow();

            return $recorSet;
        }

        return 0;
    }

    public function getRendicionCantidadItems($idRendicion)
    {
        if ($idRendicion != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('rd' => TBL_FONDO_RENDICION_DETALLE), array('numero_items' => 'COUNT(rd.frd_id)', 'monto_items' => 'SUM(rd.frd_monto_entregado)'))
                ->where('rd.frd_fre_id = :idrendicion', array('idrendicion' => $idRendicion), TRUE)
                ->where('rd.frd_eliminado = :eliminado', array('eliminado' => 0), TRUE)
                ->group('rd.frd_fre_id');

            $sql->prepare();

            $recorSet = $sql->fetchRow();

            return $recorSet;
        }

        return 0;
    }

    public function getRendicionItemsCompletado($idRendicion)
    {
        if ($idRendicion != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('rd' => TBL_FONDO_RENDICION_DETALLE), array('numero_items' => 'COUNT(rd.frd_id)'))
                ->where('rd.frd_fre_id = :idrendicion', array('idrendicion' => $idRendicion), TRUE)
                ->where('rd.frd_estado = :estado', array('estado' => FONDO_RENDICION_DETALLE_ESTADO_ID_COMPLETADO), TRUE)
                ->where('rd.frd_eliminado = :eliminado', array('eliminado' => 0), TRUE)
                ->group('rd.frd_fre_id');

            $sql->prepare();

            $recorSet = $sql->fetchRow();

            return $recorSet;
        }

        return 0;
    }

    public function getListadoFondoRendicionAdministrador($params = '')
    {
        $listaCampos = [
            'idrendicion'       => 're.fre_id',
            'area'              => 'ea.ema_area',
            'periodo'           => 're.fre_prd_id',
            'semana'            => 're.fre_pdi_id',
            'codigo_rendicion'  => 're.fre_codigo',
            'codigo_fondo'      => 'fo.fon_codigo',
            'f_registro'        => 're.fon_fecha_registro',
            'h_registro'        => 're.fon_hora_registro',
            'estado'            => 're.fre_estado'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('re' => $this->tableName), array('fre_id', 'fre_codigo', 'fre_fecha_registro', 'fre_hora_registro', 'fre_estado', 'fre_usu_id_creador', 'fre_prs_id_creador', 'total_items' => 'CONCAT(LPAD(COUNT(rd.frd_id ),2,"0"), " - ", mo.tim_simbolo, " ", SUM(fd.fod_monto_estimado))', 'total_entregado' => 'IF(SUM(rd.frd_monto_entregado) > 0, CONCAT(mo.tim_simbolo, " ", SUM(rd.frd_monto_entregado)), CONCAT(mo.tim_simbolo, " ", "00.00"))', 'total_restante' => 'IF(SUM(do.dcu_importe) > 0, CONCAT(mo.tim_simbolo, " ", SUM(fd.fod_monto_estimado) - SUM(do.dcu_importe)), CONCAT(mo.tim_simbolo, " ", "00.00"))', 'total_rendido' => 'IF(SUM(do.dcu_importe) > 0, CONCAT(mo.tim_simbolo, " ", SUM(do.dcu_importe)), CONCAT(mo.tim_simbolo, " ", "00.00"))', 'total_devuelto' => 'IF(SUM(rd.frd_monto_devuelto) > 0, CONCAT(mo.tim_simbolo, " ", SUM(rd.frd_monto_devuelto)), CONCAT(mo.tim_simbolo, " ", "00.00"))'))
            ->joinLeft(array('rd' => TBL_FONDO_RENDICION_DETALLE), 're.fre_id = rd.frd_fre_id', array('frd_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fo.fon_id = re.fre_fon_id', array('fon_id', 'fon_codigo', 'fon_fot_id', 'fon_nuevo'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'rd.frd_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'fd.fod_id = do.dcu_fod_id', array('dcu_id'))
            ->joinLeft(array('pr' => TBL_PERIODO), 're.fre_prd_id = pr.prd_id', array('prd_id', 'prd_periodo'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 're.fre_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 're.fre_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'fo.fon_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_descripcion', 'tim_simbolo'))
            ->where('re.fre_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('rd.frd_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->group('re.fre_id');

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('re.fre_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('re.fre_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 're.fre_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y ordenes segun envio del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if ($params != '' && is_array($params)) {
            if (is_object($params[0])) {
                $sql->limit($params[0]->skip, $params[0]->pageSize);
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getListadoFondoRendicionOperador($params = '')
    {
        $listaCampos = [
            'idrendicion'       => 're.fre_id',
            'area'              => 'ea.ema_area',
            'periodo'           => 're.fre_prd_id',
            'semana'            => 're.fre_pdi_id',
            'codigo_rendicion'  => 're.fre_codigo',
            'codigo_fondo'      => 'fo.fon_codigo',
            'f_registro'        => 're.fon_fecha_registro',
            'h_registro'        => 're.fon_hora_registro',
            'estado'            => 're.fre_estado'
        ];

        $listaOperadores = [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('re' => $this->tableName), array('fre_id', 'fre_codigo', 'fre_fecha_registro', 'fre_hora_registro', 'fre_estado', 'fre_usu_id_creador', 'fre_prs_id_creador', 'total_items' => 'CONCAT(LPAD(COUNT(rd.frd_id ),2,"0"), " - ", mo.tim_simbolo, " ", SUM(fd.fod_monto_estimado))', 'total_entregado' => 'IF(SUM(rd.frd_monto_entregado) > 0, CONCAT(mo.tim_simbolo, " ", SUM(rd.frd_monto_entregado)), CONCAT(mo.tim_simbolo, " ", "00.00"))', 'total_restante' => 'IF(SUM(do.dcu_importe) > 0, CONCAT(mo.tim_simbolo, " ", SUM(fd.fod_monto_estimado) - SUM(do.dcu_importe)), CONCAT(mo.tim_simbolo, " ", "00.00"))', 'total_rendido' => 'IF(SUM(do.dcu_importe) > 0, CONCAT(mo.tim_simbolo, " ", SUM(do.dcu_importe)), CONCAT(mo.tim_simbolo, " ", "00.00"))', 'total_devuelto' => 'IF(SUM(rd.frd_monto_devuelto) > 0, CONCAT(mo.tim_simbolo, " ", SUM(rd.frd_monto_devuelto)), CONCAT(mo.tim_simbolo, " ", "00.00"))'))
            ->joinLeft(array('rd' => TBL_FONDO_RENDICION_DETALLE), 're.fre_id = rd.frd_fre_id', array('frd_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fo.fon_id = re.fre_fon_id', array('fon_id', 'fon_codigo', 'fon_fot_id', 'fon_nuevo'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'rd.frd_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'fd.fod_id = do.dcu_fod_id', array('dcu_id'))
            ->joinLeft(array('pr' => TBL_PERIODO), 're.fre_prd_id = pr.prd_id', array('prd_id', 'prd_periodo'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 're.fre_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 're.fre_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'fo.fon_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_descripcion', 'tim_simbolo'))
            ->where('re.fre_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('rd.frd_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('re.fre_usu_id_creador = :creador', array('creador' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE)
            ->group('re.fre_id');

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('re.fre_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('re.fre_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 're.fre_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y ordenes segun envio del kendo
        {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }

                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                } else {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } else {
                                    $iValFilter = $iFilter->value;
                                }

                                $iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
                                $iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
                            }
                            $iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);

                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } else {
                                $valFilter = $filter->value;
                            }

                            $where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
                            $valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
                        }
                    }

                    $expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);

                    $sql->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql->order(implode(', ', $orders));
                } else {
                    $sql->order($order);
                }
            } else {
                $sql->order($order);
            }
        } else {
            $sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if ($params != '' && is_array($params)) {
            if (is_object($params[0])) {
                $sql->limit($params[0]->skip, $params[0]->pageSize);
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getRendicionDatosCrearExcel($idRendicion)
    {
        if ($idRendicion != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('fr' => TBL_FONDO_RENDICION))
                ->joinInner(array('fo' => TBL_FONDO), 'fo.fon_id = fr.fre_fon_id')
                ->joinInner(array('em' => TBL_EMPRESA), 'em.emp_id = fo.fon_emp_id')
                ->joinInner(array('lo' => TBL_LOCALIDAD), 'lo.loc_id = fo.fon_loc_id')
                ->joinInner(array('ea' => TBL_EMPRESA_AREA), 'ea.ema_id = fo.fon_ema_id')
                ->joinInner(array('pe' => TBL_PERSONA), 'pe.prs_id = fo.fon_prs_id_creador')
                ->joinInner(array('psi' => TBL_PERIODO_SEMANA_ISO), 'psi.pdi_id = fo.fon_pdi_id')
                ->joinInner(array('tm' => TBL_FCT_TIPO_MONEDA), 'tm.tim_id = fo.fon_tim_id')
                ->where('fr.fre_id = :idrendicion', array('idrendicion' => $idRendicion), true)
                ->where('fr.fre_eliminado = :eliminadofondorendicion', array('eliminadofondorendicion' => 0), true)
                ->where('fo.fon_eliminado = :eliminadofondo', array('eliminadofondo' => 0), true);

            $sql->prepare();

            $recorSet = $sql->fetchRow();

            return $recorSet;
        }

        return 0;
    }
}
