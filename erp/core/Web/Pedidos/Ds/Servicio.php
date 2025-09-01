<?php

//Entidad de DB:Webapp Table:ws_servicio

class Pedidos_Ds_Servicio extends Fw_Ds_Ds
{
    private $tableName = 'ws_servicio';

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getCorrelativo($idEmpresa)
    {
        if ($idEmpresa != '') {
            $sql = new Fw_Ds_Select();

            $tblPeriodo = new Main_Ds_Periodo();

            $rsPeriodo = $tblPeriodo->getPeriodoActual();

            $sql->select()
                ->from(array('s' => TBL_SERVICIO), array('actual' => 'MAX(ser_correlativo)'))
                ->where('ser_periodo = ?', $rsPeriodo['prd_periodo'])
                ->where('ser_emp_id_origen = ?', $idEmpresa);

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

    public function getServiciosEmpresaOrganizacionAdministrador($params = '', $esReporte = false)
    {
        $listaCampos = [
            'codigo'        => 'se.ser_codigo',
            'empresa'       => 'em.emp_id',
            'localidad'     => 'lo.loc_nombre',
            'area'          => 'ea.ema_area',
            'creador'       => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)',
            'estado'        => 'se.ser_estado',
            'semana'        => 'pr.pds_numero',
            'f_registro'    => 'se.ser_fecha_registro',
            'h_registro'    => 'se.ser_hora_registro'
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
            ->from(array('se' => $this->tableName), array('ser_id', 'ser_codigo', 'ser_estado', 'ser_fecha_registro', 'ser_hora_registro', 'ser_usu_id_creador'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'se.ser_emp_id_origen = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'se.ser_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'se.ser_ema_id_origen = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('ur' => TBL_USUARIO), 'se.ser_usu_id_creador = ur.usu_id', array('usu_id'))
            ->joinLeft(array('pr' => TBL_PERIODO_SEMANA), 'se.ser_pds_id = pr.pds_id', array('pds_numero'))
            ->joinLeft(array('ps' => TBL_PERSONA), 'ur.usu_prs_id = ps.prs_id', array('creador' => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)'))
            ->where('ser_eliminado = :eliminado', array('eliminado' => 0), TRUE);

        $idEmpresaDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idEmpresaOrganizacionDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];

        $sql->where('ser_emp_id_destino = :empresa', array('empresa' => $idEmpresaDestino), TRUE);
        $sql->where('ser_emo_id_destino = :organizacion', array('organizacion' => $idEmpresaOrganizacionDestino), TRUE);

        $order = 'se.ser_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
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
                                if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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
                                if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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

    public function getServiciosEmpresaOrganizacionEncargado($params = '', $esReporte = false)
    {
        $listaCampos = [
            'codigo'        => 'se.ser_codigo',
            'empresa'       => 'em.emp_id',
            'localidad'     => 'lo.loc_nombre',
            'area'          => 'ea.ema_area',
            'creador'       => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)',
            'estado'        => 'se.ser_estado',
            'semana'        => 'pr.pds_numero',
            'f_registro'    => 'se.ser_fecha_registro',
            'h_registro'    => 'se.ser_hora_registro'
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
            ->from(array('se' => $this->tableName), array('ser_id', 'ser_codigo', 'ser_estado', 'ser_fecha_registro', 'ser_hora_registro', 'ser_usu_id_creador'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'se.ser_emp_id_origen = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'se.ser_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'se.ser_ema_id_origen = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('ur' => TBL_USUARIO), 'se.ser_usu_id_creador = ur.usu_id', array('usu_id'))
            ->joinLeft(array('pr' => TBL_PERIODO_SEMANA), 'se.ser_pds_id = pr.pds_id', array('pds_numero'))
            ->joinLeft(array('ps' => TBL_PERSONA), 'ur.usu_prs_id = ps.prs_id', array('creador' => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)'))
            ->where('ser_eliminado = :eliminado', array('eliminado' => 0), TRUE);

        $idEmpresaDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idEmpresaOrganizacionDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];

        $sql->where('ser_emp_id_destino = :empresa', array('empresa' => $idEmpresaDestino), TRUE);
        $sql->where('ser_emo_id_destino = :organizacion', array('organizacion' => $idEmpresaOrganizacionDestino), TRUE);

        $order = 'se.ser_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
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
                                if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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
                                if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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

    public function getServiciosEmpresaOrganizacionOrigen($params = '', $esReporte = false)
    {
        $listaCampos = [
            'codigo'        => 'se.ser_codigo',
            'empresa'       => 'em.emp_id',
            'localidad'     => 'lo.loc_nombre',
            'area'          => 'ea.ema_area',
            'creador'       => "CONCAT_WS(' ',prs_nombres,prs_apellido_paterno,prs_apellido_materno)",
            'estado'        => 'se.ser_estado',
            'semana'        => 'pr.pds_numero',
            'f_registro'    => 'se.ser_fecha_registro',
            'h_registro'    => 'se.ser_hora_registro'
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

        /*
            select *
            from ws_servicio as se
            left join ws_empresa as em on se.ser_emp_id_origen = em.emp_id
            left join ws_localidad as lo on se.ser_loc_id = lo.loc_id
            left join ws_empresa_area as ea on se.ser_ema_id_origen = ea.ema_id
            left join ws_usuario as ur on se.ser_usu_id_creador = ur.usu_id
            left join ws_persona as ps on ur.usu_prs_id = ps.prs_id
            left join ws_periodo_semana as pr on se.ser_pds_id = pds_id
            where ser_eliminado=0
        */
        $sql->select()
            ->from(array('se' => $this->tableName), array('ser_id', 'ser_codigo', 'ser_estado', 'ser_fecha_registro', 'ser_hora_registro', 'ser_usu_id_creador'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'se.ser_emp_id_origen = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'se.ser_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'se.ser_ema_id_origen = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('ur' => TBL_USUARIO), 'se.ser_usu_id_creador = ur.usu_id', array('usu_id'))
            ->joinLeft(array('ps' => TBL_PERSONA), 'ur.usu_prs_id = ps.prs_id', array('creador' => "CONCAT_WS(' ', prs_nombres, prs_apellido_paterno, prs_apellido_materno)"))
            ->joinLeft(array('pr' => TBL_PERIODO_SEMANA), 'se.ser_pds_id = pds_id', array('pds_numero'))
            ->where('ser_eliminado = :eliminado', array('eliminado' => 0), TRUE);

		 $idEmpresaDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idEmpresaOrganizacionDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];

        $sql->where('ser_emp_id_destino = :empresa', array('empresa' => $idEmpresaDestino), TRUE);
        $sql->where('ser_emo_id_destino = :organizacion', array('organizacion' => $idEmpresaOrganizacionDestino), TRUE);


        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_PEDIDOS);

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                if ($item["usu_id"] != null) {
                    $listaItems[] = $item['usu_id'];
                }
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('ser_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('ser_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('ser_usu_id_creador = :idcreador', array('idcreador' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'se.ser_id desc';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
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
                                if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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
                                if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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

    public function getServiciosEmpresaOrganizacionContador($params = '')
    {
        $listaCampos = [
            'codigo'        => 'se.ser_codigo',
            'empresa'       => 'em.emp_id',
            'localidad'     => 'lo.loc_nombre',
            'area'          => 'ea.ema_area',
            'creador'       => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)',
            'estado'        => 'se.ser_estado',
            'semana'        => 'pr.pds_id',
            'f_registro'    => 'se.ser_fecha_registro',
            'h_registro'    => 'se.ser_hora_registro'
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
            ->from(['se' => $this->tableName], array('ser_id', 'ser_codigo', 'ser_estado', 'ser_fecha_registro', 'ser_hora_registro', 'ser_usu_id_creador'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'se.ser_emp_id_origen = em.emp_id', array('emp_id', 'emp_nombre'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'se.ser_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'se.ser_ema_id_origen = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('ur' => TBL_USUARIO), 'se.ser_usu_id_creador = ur.usu_id', array('usu_id'))
            ->joinLeft(array('ps' => TBL_PERSONA), 'ur.usu_prs_id = ps.prs_id', array('creador' => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)'))
            ->joinLeft(array('pr' => TBL_PERIODO_SEMANA), 'se.ser_pds_id = pds_id', array('pds_numero'))
            //->where('ser_estado = :estado', array('estado' => 4), TRUE) // Solo servicios en estado conforme
            ->where('ser_eliminado = :eliminado', array('eliminado' => 0), TRUE);



        // Solo localidades asignadas
        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

        $idLocalidades = $tblUsuarioModulo->getUsuarioModuloLocalidades($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_SERVICIOS);

        if (count($idLocalidades) > 0) {
            $sql->where('ser_loc_id IN (' . implode(', ', $idLocalidades) . ')', [], FALSE);
        }

        $sql->where('ser_emp_id_destino = :empresa', array('empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']), TRUE);
        $sql->where('ser_emo_id_destino = :organizacion', array('organizacion' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id']), TRUE);

        $order = 'se.ser_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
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
                                if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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
                                if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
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
    /*
		public function getServiciosOrigen($params = '')
		{
			$listaCampos = ['codigo'    	=> 'se.ser_codigo',											
											'empresa'     => 'em.emp_id',
											'area'        => 'ea.ema_area',
											'persona' 		=> "CONCAT_WS(' ',prs_nombres,prs_apellido_paterno,prs_apellido_materno)",
											'estado'      => 'se.ser_estado',
											'semana'      => 'pr.pds_id',
											'f_registro'  => 'se.ser_fecha_registro'];

			$listaOperadores = ['eq' 							=> ['expr' => '%s = :%s', 						'val' => '%s'],
													'neq' 						=> ['expr' => '%s != :%s',						'val' => '%s'],
													'isnull' 					=> ['expr' =>	'%s IS NULL', 					'val' => '%s'],
													'isnotnull' 			=> ['expr' =>	'%s IS NOT NULL', 			'val' => '%s'],
													'lt' 							=> ['expr' =>	'%s < :%s', 						'val' => '%s'],
													'lte' 						=> ['expr' =>	'%s <= :%s', 						'val' => '%s'],
													'gt' 							=> ['expr' =>	'%s > :%s', 						'val' => '%s'],
													'gte' 						=> ['expr' =>	'%s >= :%s', 						'val' => '%s'],
													'startswith' 			=> ['expr' =>	'%s LIKE :%s', 					'val' => '%s%%'],
													'endswith' 				=> ['expr' =>	'%s LIKE :%s', 					'val' => '%%%s'],
													'contains' 				=> ['expr' =>	'%s LIKE :%s', 						'val' => '%%%s%%'],
													'doesnotcontain'  => ['expr' =>	'%s NOT LIKE :%s', 			'val' => '%%%s%%'],
													'isempty' 				=> ['expr' =>	'TRIM(%s) IS NULL', 		'val' => ''],
													'isnotempty' 			=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']];

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('se' => $this->tableName), array('ser_id','ser_codigo', 'ser_estado', 'ser_fecha_registro', 'ser_hora_registro', 'ser_usu_id_creador'))
					->joinLeft(array('em' => TBL_EMPRESA), 'se.ser_emp_id_origen = em.emp_id', array('emp_id', 'emp_nombre'))
					->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'se.ser_ema_id_origen = ea.ema_id', array('ema_id', 'ema_area'))
					->joinLeft(['ur' => TBL_USUARIO], 'se.ser_usu_id_creador = ur.usu_id', ['usu_id'])
					->joinLeft(['ps' => TBL_PERSONA], 'ur.usu_prs_id = ps.prs_id', ['persona_creador' => "CONCAT_WS(' ', prs_nombres, prs_apellido_paterno, prs_apellido_materno)"])
					->joinLeft(['pr' => TBL_PERIODO_SEMANA], 'se.ser_pds_id = pds_id', ['pds_numero'])
					->where('ser_eliminado = :eliminado', array('eliminado' => 0), TRUE);
		
			$tblPersonaPersona = new Personas_Ds_PersonaPersona();
			$rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_PEDIDOS);

			if($rsPersonaUsuario !== FALSE)
			{
				foreach($rsPersonaUsuario as $item)
				{
					$listaItems[] = $item['usu_id'];
				}

				$listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

				if($whereOrCreator)
				{
					$sql->whereOr('ser_usu_id_creador IN ('.implode(', ', $listaItems).')', array(), FALSE);
				}
				else
				{
					$sql->where('ser_usu_id_creador IN ('.implode(', ', $listaItems).')', array(), FALSE);
				}
			}
			else
			{
				$sql->where('ser_usu_id_creador = :idcreador', array('idcreador' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
			}
			
			$order = 'se.ser_id DESC';

			if($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
			{
				if(is_object($params[0]->filter))
				{
					if(count($params[0]->filter->filters) <= 2)
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'f_registro')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}

								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'f_registro')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);

							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
					else
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'f_registro')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}
								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								//var_dump($iValWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'f_registro')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
				}

				if(is_array($params[0]->sort))
				{
					$orders = [];

					foreach ($params[0]->sort as $sort)
					{
						$orders[] = $listaCampos[$sort->field].' '.$sort->dir;
					}

					if(count($orders) > 0)
					{
						$sql->order(implode(', ', $orders));
					}
					else
					{
						$sql->order($order);
					}
				}
				else
				{						
					$sql->order($order);
				}
			}
			else
			{
				$sql->order($order);
			}
			
			$sql->prepare();

			$TotalRegistros = count($sql->fetchAll());

			if($params != '' && is_array($params))
			{
				if(is_object($params[0]))
				{
					$sql->limit($params[0]->skip, $params[0]->pageSize);
				}
			}
			
			$sql->prepare();

			return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
		}

		public function getServiciosAdministrador($params = '')
		{
			$listaCampos = ['codigo'    	=> 'se.ser_codigo',											
											'empresa'     => 'em.emp_id',
											'area'        => 'ea.ema_area',
											'persona' 		=> "CONCAT_WS(' ',prs_nombres,prs_apellido_paterno,prs_apellido_materno)",
											'estado'      => 'se.ser_estado',
											'semana'      => 'pr.pds_id',
											'f_registro'  => 'se.ser_fecha_registro'];

			$listaOperadores = ['eq' 							=> ['expr' => '%s = :%s', 						'val' => '%s'],
													'neq' 						=> ['expr' => '%s != :%s',						'val' => '%s'],
													'isnull' 					=> ['expr' =>	'%s IS NULL', 					'val' => '%s'],
													'isnotnull' 			=> ['expr' =>	'%s IS NOT NULL', 			'val' => '%s'],
													'lt' 							=> ['expr' =>	'%s < :%s', 						'val' => '%s'],
													'lte' 						=> ['expr' =>	'%s <= :%s', 						'val' => '%s'],
													'gt' 							=> ['expr' =>	'%s > :%s', 						'val' => '%s'],
													'gte' 						=> ['expr' =>	'%s >= :%s', 						'val' => '%s'],
													'startswith' 			=> ['expr' =>	'%s LIKE :%s', 					'val' => '%s%%'],
													'endswith' 				=> ['expr' =>	'%s LIKE :%s', 					'val' => '%%%s'],
													'contains' 				=> ['expr' =>	'%s LIKE :%s', 						'val' => '%%%s%%'],
													'doesnotcontain'  => ['expr' =>	'%s NOT LIKE :%s', 			'val' => '%%%s%%'],
													'isempty' 				=> ['expr' =>	'TRIM(%s) IS NULL', 		'val' => ''],
													'isnotempty' 			=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']];

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('se' => $this->tableName), array('ser_id','ser_codigo', 'ser_estado', 'ser_fecha_registro', 'ser_hora_registro', 'ser_usu_id_creador'))
					->joinLeft(array('em' => TBL_EMPRESA), 'se.ser_emp_id_origen = em.emp_id', array('emp_id', 'emp_nombre'))
					->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'se.ser_ema_id_origen = ea.ema_id', array('ema_id', 'ema_area'))
					->joinLeft(['ur' => TBL_USUARIO], 'se.ser_usu_id_creador = ur.usu_id', ['usu_id'])
					->joinLeft(['ps' => TBL_PERSONA], 'ur.usu_prs_id = ps.prs_id', ['persona_creador' => "CONCAT_WS(' ', prs_nombres, prs_apellido_paterno, prs_apellido_materno)"])
					->joinLeft(['pr' => TBL_PERIODO_SEMANA], 'se.ser_pds_id = pds_id', ['pds_numero'])
					->where('ser_eliminado = :eliminado', array('eliminado' => 0), TRUE);
		
			$order = 'se.ser_id DESC';

			if($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
			{
				if(is_object($params[0]->filter))
				{
					if(count($params[0]->filter->filters) <= 2)
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'f_registro')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}

								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'f_registro')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);

							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
					else
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'f_registro')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}
								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								//var_dump($iValWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'f_registro')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
				}

				if(is_array($params[0]->sort))
				{
					$orders = [];

					foreach ($params[0]->sort as $sort)
					{
						$orders[] = $listaCampos[$sort->field].' '.$sort->dir;
					}

					if(count($orders) > 0)
					{
						$sql->order(implode(', ', $orders));
					}
					else
					{
						$sql->order($order);
					}
				}
				else
				{						
					$sql->order($order);
				}
			}
			else
			{
				$sql->order($order);
			}
			
			$sql->prepare();

			$TotalRegistros = count($sql->fetchAll());

			if($params != '' && is_array($params))
			{
				if(is_object($params[0]))
				{
					$sql->limit($params[0]->skip, $params[0]->pageSize);
				}
			}
			
			$sql->prepare();

			return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
		}

		public function getServiciosEncargado($params = '')
		{
			$listaCampos = ['codigo'    	=> 'se.ser_codigo',											
											'empresa'     => 'em.emp_id',
											'area'        => 'ea.ema_area',
											'persona' 		=> "CONCAT_WS(' ',prs_nombres,prs_apellido_paterno,prs_apellido_materno)",
											'estado'      => 'se.ser_estado',
											'semana'      => 'pr.pds_id',
											'f_registro'  => 'se.ser_fecha_registro'];

			$listaOperadores = ['eq' 							=> ['expr' => '%s = :%s', 						'val' => '%s'],
													'neq' 						=> ['expr' => '%s != :%s',						'val' => '%s'],
													'isnull' 					=> ['expr' =>	'%s IS NULL', 					'val' => '%s'],
													'isnotnull' 			=> ['expr' =>	'%s IS NOT NULL', 			'val' => '%s'],
													'lt' 							=> ['expr' =>	'%s < :%s', 						'val' => '%s'],
													'lte' 						=> ['expr' =>	'%s <= :%s', 						'val' => '%s'],
													'gt' 							=> ['expr' =>	'%s > :%s', 						'val' => '%s'],
													'gte' 						=> ['expr' =>	'%s >= :%s', 						'val' => '%s'],
													'startswith' 			=> ['expr' =>	'%s LIKE :%s', 					'val' => '%s%%'],
													'endswith' 				=> ['expr' =>	'%s LIKE :%s', 					'val' => '%%%s'],
													'contains' 				=> ['expr' =>	'%s LIKE :%s', 						'val' => '%%%s%%'],
													'doesnotcontain'  => ['expr' =>	'%s NOT LIKE :%s', 			'val' => '%%%s%%'],
													'isempty' 				=> ['expr' =>	'TRIM(%s) IS NULL', 		'val' => ''],
													'isnotempty' 			=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']];

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['se' => $this->tableName], ['ser_id','ser_codigo', 'ser_estado', 'ser_fecha_registro', 'ser_hora_registro', 'ser_usu_id_creador'])
					->joinLeft(['em' => TBL_EMPRESA], 'se.ser_emp_id_origen = em.emp_id', ['emp_id', 'emp_nombre'])
					->joinLeft(['ea' => TBL_EMPRESA_AREA], 'se.ser_ema_id_origen = ea.ema_id', ['ema_id', 'ema_area'])
					->joinLeft(['ur' => TBL_USUARIO], 'se.ser_usu_id_creador = ur.usu_id', ['usu_id'])
					->joinLeft(['ps' => TBL_PERSONA], 'ur.usu_prs_id = ps.prs_id', ['persona_creador' => "CONCAT_WS(' ', prs_nombres, prs_apellido_paterno, prs_apellido_materno)"])
					->joinLeft(['pr' => TBL_PERIODO_SEMANA], 'se.ser_pds_id = pds_id', ['pds_numero'])
					//->where('ser_estado > :estado', ['estado' => 0], TRUE)
					->where('ser_eliminado = :eliminado', ['eliminado' => 0], TRUE);
						
			// Solo localidades asignadas
			$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
			
			$idLocalidades = $tblUsuarioModulo->getUsuarioModuloLocalidades($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_SERVICIOS);

			if(count($idLocalidades) > 0)
			{
				$sql->where('ser_loc_id IN ('.implode(', ', $idLocalidades).')', [], FALSE);
			}
			
			$order = 'se.ser_id DESC';

			if($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
			{
				if(is_object($params[0]->filter))
				{
					if(count($params[0]->filter->filters) <= 2)
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'f_registro')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}

								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'f_registro')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);

							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
					else
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'f_registro')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}
								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								//var_dump($iValWhere);
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'f_registro')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
				}

				if(is_array($params[0]->sort))
				{
					$orders = [];

					foreach ($params[0]->sort as $sort)
					{
						$orders[] = $listaCampos[$sort->field].' '.$sort->dir;
					}

					if(count($orders) > 0)
					{
						$sql->order(implode(', ', $orders));
					}
					else
					{
						$sql->order($order);
					}
				}
				else
				{						
					$sql->order($order);
				}
			}
			else
			{
				$sql->order($order);
			}
			
			$sql->prepare();

			$TotalRegistros = count($sql->fetchAll());

			if($params != '' && is_array($params))
			{
				if(is_object($params[0]))
				{
					$sql->limit($params[0]->skip, $params[0]->pageSize);
				}
			}
			
			$sql->prepare();

			return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
		}

		public function getServiciosContador($params = '')
		{
			$listaCampos = ['codigo'    	=> 'se.ser_codigo',											
											'empresa'     => 'em.emp_id',
											'area'        => 'ea.ema_area',
											'persona' 		=> "CONCAT_WS(' ',prs_nombres,prs_apellido_paterno,prs_apellido_materno)",
											'estado'      => 'se.ser_estado',
											'semana'      => 'pr.pds_id',
											'f_registro'  => 'se.ser_fecha_registro'];

			$listaOperadores = ['eq' 							=> ['expr' => '%s = :%s', 						'val' => '%s'],
													'neq' 						=> ['expr' => '%s != :%s',						'val' => '%s'],
													'isnull' 					=> ['expr' =>	'%s IS NULL', 					'val' => '%s'],
													'isnotnull' 			=> ['expr' =>	'%s IS NOT NULL', 			'val' => '%s'],
													'lt' 							=> ['expr' =>	'%s < :%s', 						'val' => '%s'],
													'lte' 						=> ['expr' =>	'%s <= :%s', 						'val' => '%s'],
													'gt' 							=> ['expr' =>	'%s > :%s', 						'val' => '%s'],
													'gte' 						=> ['expr' =>	'%s >= :%s', 						'val' => '%s'],
													'startswith' 			=> ['expr' =>	'%s LIKE :%s', 					'val' => '%s%%'],
													'endswith' 				=> ['expr' =>	'%s LIKE :%s', 					'val' => '%%%s'],
													'contains' 				=> ['expr' =>	'%s LIKE :%s', 						'val' => '%%%s%%'],
													'doesnotcontain'  => ['expr' =>	'%s NOT LIKE :%s', 			'val' => '%%%s%%'],
													'isempty' 				=> ['expr' =>	'TRIM(%s) IS NULL', 		'val' => ''],
													'isnotempty' 			=> ['expr' =>	'TRIM(%s) IS NOT NULL', 'val' => '']];

			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['se' => $this->tableName], ['ser_id','ser_codigo', 'ser_estado', 'ser_fecha_registro', 'ser_hora_registro', 'ser_usu_id_creador'])
					->joinLeft(['em' => TBL_EMPRESA], 'se.ser_emp_id_origen = em.emp_id', ['emp_id', 'emp_nombre'])
					->joinLeft(['ea' => TBL_EMPRESA_AREA], 'se.ser_ema_id_origen = ea.ema_id', ['ema_id', 'ema_area'])
					->joinLeft(['ur' => TBL_USUARIO], 'se.ser_usu_id_creador = ur.usu_id', ['usu_id'])
					->joinLeft(['ps' => TBL_PERSONA], 'ur.usu_prs_id = ps.prs_id', ['persona_creador' => "CONCAT_WS(' ', prs_nombres, prs_apellido_paterno, prs_apellido_materno)"])
					->joinLeft(['pr' => TBL_PERIODO_SEMANA], 'se.ser_pds_id = pds_id', ['pds_numero'])
					//->where('ser_estado > :estado', ['estado' => 0], TRUE)
					->where('ser_eliminado = :eliminado', ['eliminado' => 0], TRUE);
						
			// Solo localidades asignadas
			$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
			
			$idLocalidades = $tblUsuarioModulo->getUsuarioModuloLocalidades($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_SERVICIOS);

			if(count($idLocalidades) > 0)
			{
				$sql->where('ser_loc_id IN ('.implode(', ', $idLocalidades).')', [], FALSE);
			}

			$sql->where('ser_emp_id_origen = :empresa', ['empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], TRUE);
			
			$order = 'se.ser_id DESC';

			if($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
			{
				if(is_object($params[0]->filter))
				{//echo count($params[0]->filter->filters);

					if(count($params[0]->filter->filters) <= 2)
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'f_registro')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}

								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);
								
								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'f_registro')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);

							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
					else
					{
						$where = [];
						$valWhere = [];

						foreach($params[0]->filter->filters as $key => $filter)
						{
							if(count($filter->filters) == 2)
							{
								$iWhere = [];
								$iValWhere = [];

								foreach($filter->filters as $iKey => $iFilter)
								{
									if($iFilter->field == 'f_registro')// excepcion para campo del tipo fecha
									{
										if($iFilter->value != '')
										{
											$fechaFiltro = new DateTime($iFilter->value);
											$iValFilter = $fechaFiltro->format('Y-m-d');
										}
										else
										{
											$iValFilter = $iFilter->value;
										}
									}
									else
									{
										$iValFilter = $iFilter->value;
									}

									$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field.$iKey);
									$iValWhere[$iFilter->field.$iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
								}
								$iExpWhere = implode(' '.$filter->logic.' ', $iWhere);

								$sql->where($iExpWhere, $iValWhere, TRUE);
							}
							else
							{
								if($filter->field == 'f_registro')// excepcion para campo del tipo fecha
								{
									if($filter->value != '')
									{
										$fechaFiltro = new DateTime($filter->value);
										$valFilter = $fechaFiltro->format('Y-m-d');
									}
									else
									{
										$valFilter = $filter->value;
									}
								}
								else
								{
									$valFilter = $filter->value;
								}

								$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field.$key);
								$valWhere[$filter->field.$key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
							}
						}

						$expWhere = implode(' '.$params[0]->filter->logic.' ', $where);
						
						$sql->where($expWhere, $valWhere, TRUE);
					}
				}

				if(is_array($params[0]->sort))
				{
					$orders = [];

					foreach ($params[0]->sort as $sort)
					{
						$orders[] = $listaCampos[$sort->field].' '.$sort->dir;
					}

					if(count($orders) > 0)
					{
						$sql->order(implode(', ', $orders));
					}
					else
					{
						$sql->order($order);
					}
				}
				else
				{						
					$sql->order($order);
				}
			}
			else
			{
				$sql->order($order);
			}
			
			$sql->prepare();

			$TotalRegistros = count($sql->fetchAll());

			if($params != '' && is_array($params))
			{
				if(is_object($params[0]))
				{
					$sql->limit($params[0]->skip, $params[0]->pageSize);
				}
			}
			
			$sql->prepare();

			return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
		}
		*/

    // Cambio de estados
    public function actualizarEstado($idServicio = '', $estado = '')
    {
        if ($idServicio != '' && $estado != '') {
            //registro sucesos
            global $scs;

            //registro notificacion
            global $ntf;

            $listaEstadoServicio = [
                1 => HITO_SERVICIO_INGRESADO,
                2 => HITO_SERVICIO_APROBADO,
                3 => HITO_SERVICIO_PROCESADO,
                4 => HITO_SERVICIO_CONFORME
            ];

            $listaEstadoServicioDetalle = [
                1 => HITO_SERVICIO_ITEM_INGRESADO,
                2 => HITO_SERVICIO_ITEM_APROBADO,
                3 => HITO_SERVICIO_ITEM_PROCESADO,
                4 => HITO_SERVICIO_ITEM_CONFORME
            ];

            $this->update(['ser_estado' => $estado], ['conditions' => 'ser_id = ?', 'bind' => [$idServicio]]);

            /*registrar suceso*/ // Ojo con los datos de empresa y almacén
            $idSuceso = $scs->registrarSuceso(PROC_SERVICIO, $idServicio, $listaEstadoServicio[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

            if ($idSuceso !== FALSE) {
                if ($estado == 1) // Servicio Ingresado
                {
                    // Registrar la acción
                    $tblServicioAccion = new Pedidos_Ds_ServicioAccion();

                    $fechaRegistro = new DateTime();

                    $datosServicioAccion = [
                        'sea_ser_id'            => $idServicio,
                        'sea_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'sea_tipo'              => 1, // Cuando esta ingresado
                        'sea_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'sea_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    $tblServicioAccion->insert($datosServicioAccion);

                    // Notificar el ingreso del servicio al creador
                    $ntf->notificarIngresoServicio($idSuceso, $idServicio);

                    // Notificar el ingreso del servicio al encargado
                    $ntf->notificarIngresoServicioEncargado($idSuceso, $idServicio);
                }

                if ($estado == 2) // Servicio aprobado
                {
                    // Registrar la acción
                    $tblServicioAccion = new Pedidos_Ds_ServicioAccion();

                    $fechaRegistro = new DateTime();

                    $datosServicioAccion = [
                        'sea_ser_id'            => $idServicio,
                        'sea_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'sea_tipo'              => 2, // Cuando esta aprobado
                        'sea_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'sea_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    $tblServicioAccion->insert($datosServicioAccion);

                    // Notifica al creador del servicio
                    $ntf->notificarAprobacionServicioCreador($idSuceso, $idServicio);
                }

                if ($estado == 3) // Servicio procesado
                {
                    // Registrar la acción
                    $tblServicioAccion = new Pedidos_Ds_ServicioAccion();

                    $fechaRegistro = new DateTime();

                    $datosServicioAccion = [
                        'sea_ser_id'            => $idServicio,
                        'sea_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'sea_tipo'              => 3, // Cuando está procesado
                        'sea_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'sea_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    $tblServicioAccion->insert($datosServicioAccion);

                    // Notifica al creador del servicio
                    $ntf->notificarProcesamientoServicio($idSuceso, $idServicio);
                }

                if ($estado == 4) // Servicio conforme
                {
                    // Registrar la acción
                    $tblServicioAccion = new Pedidos_Ds_ServicioAccion();

                    $fechaRegistro = new DateTime();

                    $datosServicioAccion = [
                        'sea_ser_id'            => $idServicio,
                        'sea_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'sea_tipo'              => 4, // Cuando esta conforme
                        'sea_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'sea_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    $tblServicioAccion->insert($datosServicioAccion);

                    // Notifica al supervisor del creador del servicio
                    $ntf->notificarConformidadServicioSupervisor($idSuceso, $idServicio);
                }
            }

            $tblServicioDetalle = new Pedidos_Ds_ServicioDetalle();

            $tblServicioDetalle->update(['sed_estado' => $estado], ['conditions' => 'sed_ser_id = ?', 'bind' => [$idServicio]]);

            $rsServicioDetalle = $tblServicioDetalle->getAll(['sed_ser_id' => $idServicio]);

            if ($rsServicioDetalle !== FALSE) {
                foreach ($rsServicioDetalle  as $item) {
                    /*registrar suceso*/ //ojo con los datos de empresa y almacen
                    $scs->registrarSuceso(PROC_SERVICIO_ITEM, $item['ser_id'], $listaEstadoServicioDetalle[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                }
            }
        }
    }

    /****
		FUNCIONES DE ACCESO
     ****/
    public function verificarVerServicio($idServicio = '')
    {
        if ($idServicio != '') {
            $rsServicio = $this->getRow(['ser_id' => $idServicio]);

            if ($rsServicio !== FALSE) {
                //cuando es root
                if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
                    return TRUE;
                }

                //cuando es el creador del registro
                if ($_SESSION[FE_USER_SESSION]['usu_id'] == $rsServicio['ser_usu_id_creador']) {
                    return TRUE;
                }

                // cuando es usuario administrador
                if ($_SESSION[FE_USER_SESSION]['usu_tipo'] == 4) // administrador
                {
                    return TRUE;
                }

                //cuando es el encargado
                $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

                if ($tblUsuarioModulo->validUsuarioModuloTipoLocalidad($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_SERVICIOS, 3, $rsServicio['ser_loc_id'])) {
                    return TRUE;
                }

                //cuando es el encargado
                $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

                if ($tblUsuarioModulo->validUsuarioModuloTipoLocalidad($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_SERVICIOS, 2, $rsServicio['ser_loc_id'])) {
                    return TRUE;
                }

                //cuando el creador es su dependiente en este modulo
                $tblPersonaPersona = new Personas_Ds_PersonaPersona();
                $tblUsuario = new Usuarios_Ds_Usuario();

                $idPersonaServicio = $tblUsuario->getIdPersonaByIdUsuario($rsServicio['ser_usu_id_creador']);

                if ($idPersonaServicio) {
                    if ($tblPersonaPersona->existeDependencia($_SESSION[FE_USER_SESSION]['usu_prs_id'], $idPersonaServicio, MOD_SUB_SERVICIOS)) {
                        return TRUE;
                    }
                }
            }
        }

        return FALSE;
    }
}
