<?php

class Pedidos_Ds_Pedido extends Fw_Ds_Ds
{
    private $tableName = 'ws_pedido';

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getCorrelativo($idEmpresa = '')
    {
        if ($idEmpresa != '') {
            $sql = new Fw_Ds_Select();

            $tblPeriodo = new Main_Ds_Periodo();

            $rsPeriodo = $tblPeriodo->getPeriodoActual();

            $sql->select()
                ->from(array('p' => TBL_PEDIDO), array('actual' => 'MAX(ped_correlativo)'))
                ->where('ped_periodo = ?', $rsPeriodo['prd_periodo'])
                ->where('ped_emp_id_origen = ?', $idEmpresa);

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

    public function getPedidosEmpresaAreaOrigen()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('pe' => $this->tableName), array('ped_id', 'ped_codigo', 'ped_estado', 'ped_fecha_registro', 'ped_hora_registro', 'ped_tipo', 'ped_usu_id_creador'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'pe.ped_emp_id_origen = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_ORGANIZACION), 'pe.ped_emo_id_origen = ea.emo_id', array('emo_id', 'emo_organizacion'))
            ->where('ped_eliminado = :eliminado', array('eliminado' => 0), TRUE);

        if ($_SESSION[FE_USER_SESSION]['usu_id'] != 1) {
            $whereOrCreator = FALSE;

            if ($_SESSION[FE_USER_SESSION]['usu_almacen'] == 1) {
                $tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();
                $rsPersonaEmpresaOrganizaciones = $tblPersonaEmpresaOrganizacion->getEmpresaOrganizacionesEntornoTrabajoPersona($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['usu_prs_id']);

                if ($rsPersonaEmpresaOrganizaciones !== FALSE) {
                    foreach ($rsPersonaEmpresaOrganizaciones as $itemPEO) {
                        $listaItemsPEO[] = $itemPEO['emo_id'];
                    }

                    if (count($listaItemsPEO) > 0) {
                        $sql->where('(ped_emp_id_origen = :idemporigen) AND (ped_emo_id_origen IN (:idemoorigen))', array('idemporigen' => $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], 'idemoorigen' => implode(',', $listaItemsPEO)), TRUE);
                        $sql->whereOr('(ped_emp_id_destino = :idempdestino) AND (ped_emo_id_destino IN (:idemodestino))', array('idempdestino' => $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], 'idemodestino' => implode(',', $listaItemsPEO)), TRUE);

                        $whereOrCreator = TRUE;
                    }
                }
            }

            $tblPersonaPersona = new Personas_Ds_PersonaPersona();

            $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuario($_SESSION[FE_USER_SESSION]['usu_prs_id']);

            if ($rsPersonaUsuario !== FALSE) {
                foreach ($rsPersonaUsuario as $item) {
                    $listaItems[] = $item['usu_id'];
                }

                $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

                if ($whereOrCreator) {
                    $sql->whereOr('ped_usu_id_creador IN (:idscreador)', array('idscreador' => implode(',', $listaItems)), TRUE);
                } else {
                    $sql->where('ped_usu_id_creador IN (:idscreador)', array('idscreador' => implode(',', $listaItems)), TRUE);
                }
            } else {
                if ($whereOrCreator) {
                    $sql->whereOr('ped_usu_id_creador = :idcreador', array('idcreador' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
                } else {
                    $sql->where('ped_usu_id_creador = :idcreador', array('idcreador' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
                }
            }
        }

        $sql->order('pe.ped_id DESC');

        $sql->prepare();

        return $sql->fetchAll();
    }

    // Cuando es administrador
    public function getPedidosEmpresaOrganizacionAdministrador($params = '', $esReporte = false)
    {
        $listaCampos = [
            'codigo'        => 'pe.ped_codigo',
            'tipo'          => 'pe.ped_tipo',
            'empresa'       => 'em.emp_id',
            'area'          => 'ea.ema_area',
            'persona'       => "CONCAT_WS(' ',ps.prs_nombres,ps.prs_apellido_paterno,ps.prs_apellido_materno)",
            'estado'        => 'pe.ped_estado',
            'f_registro'    => 'pe.ped_fecha_registro',
            'h_registro'    => 'pe.ped_hora_registro',
            'aprobado'      => "CONCAT_WS(' ',pss.prs_nombres,pss.prs_apellido_paterno,pss.prs_apellido_materno)",
            'f_aprobado'    => 'pa.ped_fecha_registro',
            'h_aprobado'    => 'pa.ped_hora_registro',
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
            ->from(array('pe' => $this->tableName), array('ped_id', 'ped_codigo', 'ped_estado', 'ped_fecha_registro', 'ped_hora_registro', 'ped_tipo', 'ped_usu_id_creador'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'pe.ped_emp_id_origen = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pe.ped_ema_id_origen = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(['ur' => TBL_USUARIO], 'pe.ped_usu_id_creador = ur.usu_id', ['usu_id'])
            ->joinLeft(['ps' => TBL_PERSONA], 'ur.usu_prs_id = ps.prs_id', ['persona_creador' => "CONCAT_WS(' ',ps.prs_nombres, ps.prs_apellido_paterno, ps.prs_apellido_materno)"])
            ->joinLeft(['pl' => TBL_PERIODO_SEMANA], 'pe.ped_pds_id = pl.pds_id')
            ->joinLeft(['pa' => TBL_PEDIDO_APROBACION], 'pa.peb_ped_id = pe.ped_id')
            ->joinLeft(['urs' => TBL_USUARIO], 'pa.peb_usu_id = urs.usu_id', ['usu_id'])
            ->joinLeft(['pss' => TBL_PERSONA], 'urs.usu_prs_id = pss.prs_id', ['persona_aprobado' => "CONCAT_WS(' ',pss.prs_nombres, pss.prs_apellido_paterno, pss.prs_apellido_materno)"])
            ->where('ped_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('YEAR(pe.ped_fecha_registro) >= :periodo', ['periodo' => 2020], TRUE);

        $idEmpresaDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idEmpresaOrganizacionDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];

        $sql->where('ped_emp_id_destino = :empresa', array('empresa' => $idEmpresaDestino), TRUE);
        $sql->where('ped_emo_id_destino = :organizacion', array('organizacion' => $idEmpresaOrganizacionDestino), TRUE);

        $order = 'pe.ped_id DESC';

        if ($params != '' && is_array($params)) // Para aplicacion de filtros y ordenes segun envio del kendo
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
                            //var_dump($iValWhere);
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

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    // Cuando es usuario operador y supervisor
    public function getPedidosEmpresaOrganizacionOrigen($params = '', $esReporte = false)
    {
        $listaCampos = [
            'estado'        => 'pe.ped_estado',
            'codigo'        => 'pe.ped_codigo',
            'tipo'          => 'pe.ped_tipo',
            'empresa'       => 'em.emp_id',
            'area'          => 'ea.ema_area',
            'persona'       => "CONCAT_WS(' ',prs_nombres,prs_apellido_paterno,prs_apellido_materno)",
            'f_registro'    => 'pe.ped_fecha_registro',
            'h_registro'    => 'pe.ped_hora_registro',
            'aprobado'      => "CONCAT_WS(' ',pss.prs_nombres,pss.prs_apellido_paterno,pss.prs_apellido_materno)",
            'f_aprobado'    => 'pa.ped_fecha_registro',
            'h_aprobado'    => 'pa.ped_hora_registro',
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
            ->from(array('pe' => $this->tableName), array('ped_id', 'ped_codigo', 'ped_estado', 'ped_fecha_registro', 'ped_hora_registro', 'ped_tipo', 'ped_usu_id_creador'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'pe.ped_emp_id_origen = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pe.ped_ema_id_origen = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(['ur' => TBL_USUARIO], 'pe.ped_usu_id_creador = ur.usu_id', ['usu_id'])
            ->joinLeft(['ps' => TBL_PERSONA], 'ur.usu_prs_id = ps.prs_id', ['persona_creador' => "CONCAT_WS(' ',ps.prs_nombres, ps.prs_apellido_paterno, ps.prs_apellido_materno)"])
            ->joinLeft(['pl' => TBL_PERIODO_SEMANA], 'pe.ped_pds_id = pl.pds_id')
            ->joinLeft(['pa' => TBL_PEDIDO_APROBACION], 'pa.peb_ped_id = pe.ped_id')
            ->joinLeft(['urs' => TBL_USUARIO], 'pa.peb_usu_id = urs.usu_id', ['usu_id'])
            ->joinLeft(['pss' => TBL_PERSONA], 'urs.usu_prs_id = pss.prs_id', ['persona_aprobado' => "CONCAT_WS(' ',pss.prs_nombres, pss.prs_apellido_paterno, pss.prs_apellido_materno)"])
            ->where('ped_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('YEAR(pe.ped_fecha_registro) >= :periodo', ['periodo' => 2020], TRUE);

        // Solo colaboradores que se tiene a cargo
        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuario($_SESSION[FE_USER_SESSION]['usu_prs_id']);

        // Para compartir información
        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
        $listaIdsCompartidos = $tblUsuarioModulo->getUsuarioModuloCompartido($_SESSION[FE_USER_SESSION]['usu_id'], MOD_PEDIDOS);
        $idEmpresaDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            if (count($listaIdsCompartidos) > 0) {
                $listaItems[] = implode(', ', $listaIdsCompartidos);
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            $sql->where('ped_emp_id_destino = :empresa', array('empresa' => $idEmpresaDestino), TRUE);
            $sql->where('ped_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
        } else {
            $sql->where('ped_emp_id_destino = :empresa', array('empresa' => $idEmpresaDestino), TRUE);
            $sql->where('ped_usu_id_creador = :idcreador', array('idcreador' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'pe.ped_id DESC';

        if ($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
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
                            //var_dump($iValWhere);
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

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    // Cuando es almacenero
    public function getPedidosEmpresaOrganizacionAlmacen($params = '', $esReporte = false)
    {
        $listaCampos = [
            'estado'        => 'pe.ped_estado',
            'codigo'        => 'pe.ped_codigo',
            'tipo'          => 'pe.ped_tipo',
            'empresa'       => 'em.emp_id',
            'area'          => 'ea.ema_area',
            'persona'       => "CONCAT_WS(' ',prs_nombres,prs_apellido_paterno,prs_apellido_materno)",
            'f_registro'    => 'pe.ped_fecha_registro',
            'h_registro'    => 'pe.ped_hora_registro',
            'aprobado'      => "CONCAT_WS(' ',pss.prs_nombres,pss.prs_apellido_paterno,pss.prs_apellido_materno)",
            'f_aprobado'    => 'pa.ped_fecha_registro',
            'h_aprobado'    => 'pa.ped_hora_registro',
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
            ->from(array('pe' => $this->tableName), array('ped_id', 'ped_codigo', 'ped_estado', 'ped_fecha_registro', 'ped_hora_registro', 'ped_tipo', 'ped_usu_id_creador'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'pe.ped_emp_id_origen = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pe.ped_ema_id_origen = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(['ur' => TBL_USUARIO], 'pe.ped_usu_id_creador = ur.usu_id', ['usu_id'])
            ->joinLeft(['ps' => TBL_PERSONA], 'ur.usu_prs_id = ps.prs_id', ['persona_creador' => "CONCAT_WS(' ',ps.prs_nombres, ps.prs_apellido_paterno, ps.prs_apellido_materno)"])
            ->joinLeft(['pl' => TBL_PERIODO_SEMANA], 'pe.ped_pds_id = pl.pds_id')
            ->joinLeft(['pa' => TBL_PEDIDO_APROBACION], 'pa.peb_ped_id = pe.ped_id')
            ->joinLeft(['urs' => TBL_USUARIO], 'pa.peb_usu_id = urs.usu_id', ['usu_id'])
            ->joinLeft(['pss' => TBL_PERSONA], 'urs.usu_prs_id = pss.prs_id', ['persona_aprobado' => "CONCAT_WS(' ',pss.prs_nombres, pss.prs_apellido_paterno, pss.prs_apellido_materno)"])
            ->where('ped_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('ped_emo_id_destino = :organizacion',array('organizacion'=>$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id']),TRUE)
            ->where('YEAR(pe.ped_fecha_registro) >= :periodo', ['periodo' => 2020], TRUE);
            
            
			
        
        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuario($_SESSION[FE_USER_SESSION]['usu_prs_id']);

        $sqlWhereIdCreador = '';
        $sqlWhereIdDestino = '';

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            $sqlWhereIdCreador = 'ped_usu_id_creador IN (' . implode(', ', $listaItems) . ')';
        } else {
            $sqlWhereIdCreador = 'ped_usu_id_creador IN (' . $_SESSION[FE_USER_SESSION]['usu_id'] . ')';
        }
        
        //$tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();

        /*$rsPersonasEmpresaOrganizaciones = $tblPersonaEmpresaOrganizacion->getListaEmpresaOrganizaciones($_SESSION[FE_USER_SESSION]['usu_prs_id']);

        if ($rsPersonasEmpresaOrganizaciones !== FALSE) {
            foreach ($rsPersonasEmpresaOrganizaciones as $itemOrganizacion) {
                $listaItemOrganizacion[] = $itemOrganizacion['peo_emo_id'];
            }

            if (count($listaItemOrganizacion) > 0) {
                */
                
            /*}
        }*/

        //if ($sqlWhereIdCreador != '' /*and $sqlWhereIdDestino != ''*/) {
           // $sql->where($sqlWhereIdCreador /*. ' OR ' . $sqlWhereIdDestino*/, array(), FALSE);
        //}
        /*else {
            if ($sqlWhereIdCreador != '') {
                $sql->where($sqlWhereIdCreador, array(), FALSE);
            }
            if ($sqlWhereIdDestino != '') {
                $sql->where($sqlWhereIdDestino, array(), FALSE);
            }
        }*/

        $order = 'pe.ped_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y ordenes según envío del kendo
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
                            //var_dump($iValWhere);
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

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();
        
        

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function updateTipoPedido($idPedido = '', $idTipo = '')
    {
        if ($idPedido != '' && $idTipo != '') {
            $respuesta = $this->update(array('ped_tipo' => $idTipo), array('conditions' => 'ped_id = ?', 'bind' => array($idPedido)));

            if ($respuesta) {
                //registro sucesos
                global $scs;
                /*registrar suceso*/ //ojo con los datos de empresa y almacen
                $scs->registrarSuceso(PROC_PEDIDO, $idPedido, HITO_PEDIDO_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], array('ped_tipo' => $idTipo));
            }

            return $respuesta;
        }

        return false;
    }

    public function updateMotivoPedido($idPedido = '', $motivo = '')
    {
        if ($idPedido != '' && $motivo != '') {
            $respuesta = $this->update(array('ped_motivo' => $motivo), array('conditions' => 'ped_id = ?', 'bind' => array($idPedido)));

            if ($respuesta) {
                //registro sucesos
                global $scs;
                /*registrar suceso*/ //ojo con los datos de empresa y almacen
                $scs->registrarSuceso(PROC_PEDIDO, $idPedido, HITO_PEDIDO_MODIFICADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id'], array('ped_motivo' => $motivo));
            }

            return $respuesta;
        }

        return false;
    }

    public function deletePedido($idPedido = '')
    {
        if ($idPedido != '') {
            //registro sucesos
            global $scs;
            global $ntf;

            $this->update(array('ped_eliminado' => 1), array('conditions' => 'ped_id = ?', 'bind' => array($idPedido)));

            /*registrar suceso*/ //ojo con los datos de empresa y almacen
            $scs->registrarSuceso(PROC_PEDIDO, $idPedido, HITO_PEDIDO_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

            /*actualizar notificaciones*/
            $ntf->actualizarNotificacionPorIdPedido($idPedido);

            $tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
            $tblPedidoDetallePersonaDescuento = new Pedidos_Ds_PedidoDetallePersonaDescuento();
            $tblRequerimientoDetallePedidoDetalle = new Requerimientos_Ds_RequerimientoDetallePedidoDetalle();

            $tblPedidoDetalle->update(array('pdd_eliminado' => 1), array('conditions' => 'pdd_ped_id = ?', 'bind' => array($idPedido)));

            $rsPedidoDetalle = $tblPedidoDetalle->getAll(array('pdd_ped_id' => $idPedido));

            if ($rsPedidoDetalle !== FALSE) {
                foreach ($rsPedidoDetalle as $item) {
                    /*registrar suceso*/ //ojo con los datos de empresa y almacen
                    $scs->registrarSuceso(PROC_PEDIDO_ITEM, $item['pdd_id'], HITO_PEDIDO_ITEM_ELIMINADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                    //anular descuentos en caso aya listado de dscto
                    $tblPedidoDetallePersonaDescuento->update(array('pdc_estado' => 3), array('conditions' => 'pdc_ped_id = ? AND pdc_pdd_id = ?', 'bind' => array($idPedido, $item['pdd_id'])));
                    
                    $tblRequerimientoDetallePedidoDetalle->update(['rdp_eliminado' => 1],['conditions' => 'rdp_pdd_id = ?', 'bind' => [$item['pdd_id']]]);
                    
                }
            }
            
            
            
        }
    }

    public function aprobarPedido($idPedido = '') //descontinuado
    {
        if ($idPedido != '') {
            $this->update(array('ped_estado' => 1), array('conditions' => 'ped_id = ?', 'bind' => array($idPedido)));

            $tblPedideDetalle = new Pedidos_Ds_PedidoDetalle();

            $tblPedideDetalle->update(array('pdd_estado' => 1), array('conditions' => 'pdd_ped_id = ?', 'bind' => array($idPedido)));
        }
    }

    // Listado por items cuando es administrador
    public function getPedidosItemsEmpresaOrganizacionAdministrador($params = '')
    {
        $listaCampos = [
            'codigo'        => 'ar.art_codigo',
            'nombre'        => "CONCAT_WS(' ', art_nombre, pdd_art_nombre)",
            'ecc_codigo'    => 'pd.pdd_ecc_codigo',
            'cantidad'      => 'pd.pdd_cantidad',
            'reposicion'    => "pd.pdd_es_reposicion",
            'estado'        => 'pd.pdd_estado',
            'pedido_codigo' => 'pe.ped_codigo',
            'pedido_estado' => 'pe.ped_estado',
            'empresa'       => 'em.emp_id',
            'area'          => 'ea.ema_area',
            'persona'       => "CONCAT_WS(' ',prs_nombres,prs_apellido_paterno,prs_apellido_materno)",
            'f_registro'    => 'pd.pdd_fecha_registro'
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

        //Articulos normales
        $sql->select()
            ->from(['pd' => TBL_PEDIDO_DETALLE])
            ->joinLeft(['pe' => TBL_PEDIDO], 'pd.pdd_ped_id = pe.ped_id', ['ped_id', 'ped_codigo', 'ped_estado', 'ped_emp_id_origen', 'ped_usu_id_creador'])
            ->joinLeft(['ar' => TBL_ARTICULO], 'pd.pdd_art_id = ar.art_id', ['art_id', 'art_codigo', 'art_nombre' => "CONCAT_WS(' ', art_nombre, pdd_art_nombre)"])
            ->joinLeft(array('em' => TBL_EMPRESA), 'pe.ped_emp_id_origen = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pe.ped_ema_id_origen = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(['ur' => TBL_USUARIO], 'pe.ped_usu_id_creador = ur.usu_id', ['usu_id'])
            ->joinLeft(['ps' => TBL_PERSONA], 'ur.usu_prs_id = ps.prs_id', ['persona_creador' => "CONCAT_WS(' ',prs_nombres, prs_apellido_paterno, prs_apellido_materno)"])
            ->where('pdd_eliminado = :eliminado_item', ['eliminado_item' => 0], TRUE)
            ->where('ped_eliminado = :eliminado', ['eliminado' => 0], TRUE)
            ->where('pd.pdd_art_id <> :nuevo', ['nuevo' => 0], TRUE);

        $idEmpresaDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idEmpresaOrganizacionDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];

        $sql->where('ped_emp_id_destino = :empresa', array('empresa' => $idEmpresaDestino), TRUE);
        $sql->where('ped_emo_id_destino = :organizacion', array('organizacion' => $idEmpresaOrganizacionDestino), TRUE);

        $order = 'pd.pdd_id DESC';

        if ($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
        {
            if (is_object($params[0]->filter)) { //echo count($params[0]->filter->filters);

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
                            //var_dump($iValWhere);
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


        $sql2 = new Fw_Ds_Select();

        //Articulos nuevos
        $sql2->select()
            ->from(['pd' => TBL_PEDIDO_DETALLE])
            ->joinLeft(['pe' => TBL_PEDIDO], 'pd.pdd_ped_id = pe.ped_id', ['ped_id', 'ped_codigo', 'ped_estado', 'ped_emp_id_origen', 'ped_usu_id_creador'])
            ->joinLeft(['ar' => TBL_ARTICULO], 'pd.pdd_art_id_asignado = ar.art_id', ['art_id', 'art_codigo', 'art_nombre' => "CONCAT_WS(' ', art_nombre, pdd_art_nombre)"])
            ->joinLeft(array('em' => TBL_EMPRESA), 'pe.ped_emp_id_origen = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pe.ped_ema_id_origen = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(['ur' => TBL_USUARIO], 'pe.ped_usu_id_creador = ur.usu_id', ['usu_id'])
            ->joinLeft(['ps' => TBL_PERSONA], 'ur.usu_prs_id = ps.prs_id', ['persona_creador' => "CONCAT_WS(' ',prs_nombres, prs_apellido_paterno, prs_apellido_materno)"])
            ->where('pdd_eliminado = :eliminado_item', ['eliminado_item' => 0], TRUE)
            ->where('ped_eliminado = :eliminado', ['eliminado' => 0], TRUE)
            ->where('pd.pdd_art_id = :nuevo', ['nuevo' => 0], TRUE);

        $idEmpresaDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idEmpresaOrganizacionDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];

        $sql2->where('ped_emp_id_destino = :empresa', array('empresa' => $idEmpresaDestino), TRUE);
        $sql2->where('ped_emo_id_destino = :organizacion', array('organizacion' => $idEmpresaOrganizacionDestino), TRUE);

        $order = 'pd.pdd_id DESC';

        if ($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
        {
            if (is_object($params[0]->filter)) { //echo count($params[0]->filter->filters);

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

                            $sql2->where($iExpWhere, $iValWhere, TRUE);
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

                    $sql2->where($expWhere, $valWhere, TRUE);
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
                            //var_dump($iValWhere);
                            $sql2->where($iExpWhere, $iValWhere, TRUE);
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

                    $sql2->where($expWhere, $valWhere, TRUE);
                }
            }

            if (is_array($params[0]->sort)) {
                $orders = [];

                foreach ($params[0]->sort as $sort) {
                    $orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
                }

                if (count($orders) > 0) {
                    $sql2->order(implode(', ', $orders));
                } else {
                    $sql2->order($order);
                }
            } else {
                $sql2->order($order);
            }
        } else {
            $sql2->order($order);
        }

        $sql2->prepare();

        $TotalRegistros2 = count($sql2->fetchAll());

        if ($params != '' && is_array($params)) {
            if (is_object($params[0])) {
                $sql2->limit($params[0]->skip, $params[0]->pageSize);
            }
        }

        $sql2->prepare();

        $sql = $sql->fetchAll();
        $sql2 = $sql2->fetchAll();

        $resultado = array_merge($sql, $sql2);

        return ['rs' => $resultado, 'total' => $TotalRegistros + $TotalRegistros2];
    }

    // Por items cuando es usuario operador y supervisor
    public function getPedidosItemsEmpresaOrganizacionOrigen($params = '')
    {
        $listaCampos = [
            'codigo'        => 'ar.art_codigo',
            'nombre'      => "CONCAT_WS(' ', art_nombre, pdd_art_nombre)",
            'ecc_codigo'  => 'pd.pdd_ecc_codigo',
            'cantidad'    => 'pd.pdd_cantidad',
            'reposicion'    => "pd.pdd_es_reposicion",
            'estado'      => 'pd.pdd_estado',
            'pedido_codigo' => 'pe.ped_codigo',
            'pedido_estado' => 'pe.ped_estado',
            'empresa'     => 'em.emp_id',
            'area'        => 'ea.ema_area',
            'persona'         => "CONCAT_WS(' ',prs_nombres,prs_apellido_paterno,prs_apellido_materno)",
            'f_registro'    => 'pd.pdd_fecha_registro'
        ];

        $listaOperadores = [
            'eq'                             => ['expr' => '%s = :%s',                         'val' => '%s'],
            'neq'                         => ['expr' => '%s != :%s',                        'val' => '%s'],
            'isnull'                     => ['expr' =>    '%s IS NULL',                     'val' => '%s'],
            'isnotnull'             => ['expr' =>    '%s IS NOT NULL',             'val' => '%s'],
            'lt'                             => ['expr' =>    '%s < :%s',                         'val' => '%s'],
            'lte'                         => ['expr' =>    '%s <= :%s',                         'val' => '%s'],
            'gt'                             => ['expr' =>    '%s > :%s',                         'val' => '%s'],
            'gte'                         => ['expr' =>    '%s >= :%s',                         'val' => '%s'],
            'startswith'             => ['expr' =>    '%s LIKE :%s',                     'val' => '%s%%'],
            'endswith'                 => ['expr' =>    '%s LIKE :%s',                     'val' => '%%%s'],
            'contains'                 => ['expr' =>    '%s LIKE :%s',                         'val' => '%%%s%%'],
            'doesnotcontain'  => ['expr' =>    '%s NOT LIKE :%s',             'val' => '%%%s%%'],
            'isempty'                 => ['expr' =>    'TRIM(%s) IS NULL',         'val' => ''],
            'isnotempty'             => ['expr' =>    'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['pd' => TBL_PEDIDO_DETALLE])
            ->joinLeft(['pe' => TBL_PEDIDO], 'pd.pdd_ped_id = pe.ped_id', ['ped_id', 'ped_codigo', 'ped_estado', 'ped_emp_id_origen', 'ped_usu_id_creador'])
            ->joinLeft(['ar' => TBL_ARTICULO], 'pd.pdd_art_id = ar.art_id', ['art_id', 'art_codigo', 'art_nombre' => "CONCAT_WS(' ', art_nombre, pdd_art_nombre)"])
            ->joinLeft(array('em' => TBL_EMPRESA), 'pe.ped_emp_id_origen = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pe.ped_ema_id_origen = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(['ur' => TBL_USUARIO], 'pe.ped_usu_id_creador = ur.usu_id', ['usu_id'])
            ->joinLeft(['ps' => TBL_PERSONA], 'ur.usu_prs_id = ps.prs_id', ['persona_creador' => "CONCAT_WS(' ',prs_nombres, prs_apellido_paterno, prs_apellido_materno)"])
            ->where('pdd_eliminado = :eliminado_item', ['eliminado_item' => 0], TRUE)
            ->where('ped_eliminado = :eliminado', ['eliminado' => 0], TRUE);

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuario($_SESSION[FE_USER_SESSION]['usu_prs_id']);

        $sqlWhereIdCreador = '';
        $sqlWhereIdDestino = '';
        $idEmpresaDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            $sql->where('ped_emp_id_destino = :empresa', array('empresa' => $idEmpresaDestino), TRUE);
            $sql->where('ped_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
        } else {
            $sql->where('ped_emp_id_destino = :empresa', array('empresa' => $idEmpresaDestino), TRUE);
            $sql->where('ped_usu_id_creador = :idcreador', array('idcreador' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'pd.pdd_id DESC';

        if ($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
        {
            if (is_object($params[0]->filter)) { //echo count($params[0]->filter->filters);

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
                            //var_dump($iValWhere);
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

        //echo $sql->query();
        //var_dump($sql->debug());

        $TotalRegistros = count($sql->fetchAll());

        if ($params != '' && is_array($params)) {
            if (is_object($params[0])) {
                $sql->limit($params[0]->skip, $params[0]->pageSize);
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    //por items cuando es usuario del almacen tratamiento especial
    public function getPedidosItemsEmpresaOrganizacionAlmacen($params = '')
    {
        $listaCampos = [
            'codigo'        => 'ar.art_codigo',
            'nombre'      => "CONCAT_WS(' ', art_nombre, pdd_art_nombre)",
            'ecc_codigo'  => 'pd.pdd_ecc_codigo',
            'cantidad'    => 'pd.pdd_cantidad',
            'reposicion'    => "pd.pdd_es_reposicion",
            'estado'      => 'pd.pdd_estado',
            'pedido_codigo' => 'pe.ped_codigo',
            'pedido_estado' => 'pe.ped_estado',
            'empresa'     => 'em.emp_id',
            'area'        => 'ea.ema_area',
            'persona'         => "CONCAT_WS(' ',prs_nombres,prs_apellido_paterno,prs_apellido_materno)",
            'f_registro'    => 'pd.pdd_fecha_registro'
        ];

        $listaOperadores = [
            'eq'                             => ['expr' => '%s = :%s',                         'val' => '%s'],
            'neq'                         => ['expr' => '%s != :%s',                        'val' => '%s'],
            'isnull'                     => ['expr' =>    '%s IS NULL',                     'val' => '%s'],
            'isnotnull'             => ['expr' =>    '%s IS NOT NULL',             'val' => '%s'],
            'lt'                             => ['expr' =>    '%s < :%s',                         'val' => '%s'],
            'lte'                         => ['expr' =>    '%s <= :%s',                         'val' => '%s'],
            'gt'                             => ['expr' =>    '%s > :%s',                         'val' => '%s'],
            'gte'                         => ['expr' =>    '%s >= :%s',                         'val' => '%s'],
            'startswith'             => ['expr' =>    '%s LIKE :%s',                     'val' => '%s%%'],
            'endswith'                 => ['expr' =>    '%s LIKE :%s',                     'val' => '%%%s'],
            'contains'                 => ['expr' =>    '%s LIKE :%s',                         'val' => '%%%s%%'],
            'doesnotcontain'  => ['expr' =>    '%s NOT LIKE :%s',             'val' => '%%%s%%'],
            'isempty'                 => ['expr' =>    'TRIM(%s) IS NULL',         'val' => ''],
            'isnotempty'             => ['expr' =>    'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['pd' => TBL_PEDIDO_DETALLE])
            ->joinLeft(['pe' => TBL_PEDIDO], 'pd.pdd_ped_id = pe.ped_id', ['ped_id', 'ped_codigo', 'ped_estado', 'ped_emp_id_origen', 'ped_usu_id_creador'])
            ->joinLeft(['ar' => TBL_ARTICULO], 'pd.pdd_art_id = ar.art_id', ['art_id', 'art_codigo', 'art_nombre' => "CONCAT_WS(' ', art_nombre, pdd_art_nombre)"])
            ->joinLeft(array('em' => TBL_EMPRESA), 'pe.ped_emp_id_origen = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pe.ped_ema_id_origen = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(['ur' => TBL_USUARIO], 'pe.ped_usu_id_creador = ur.usu_id', ['usu_id'])
            ->joinLeft(['ps' => TBL_PERSONA], 'ur.usu_prs_id = ps.prs_id', ['persona_creador' => "CONCAT_WS(' ',prs_nombres, prs_apellido_paterno, prs_apellido_materno)"])
            ->where('pdd_eliminado = :eliminado_item', ['eliminado_item' => 0], TRUE)
            ->where('ped_eliminado = :eliminado', ['eliminado' => 0], TRUE);

        $idEmpresaDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idEmpresaOrganizacionDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];

        $sql->where('ped_emp_id_destino = :empresa', array('empresa' => $idEmpresaDestino), TRUE);
        $sql->where('ped_emo_id_destino = :organizacion', array('organizacion' => $idEmpresaOrganizacionDestino), TRUE);

        $order = 'pd.pdd_id DESC';

        if ($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
        {
            if (is_object($params[0]->filter)) { //echo count($params[0]->filter->filters);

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
                            //var_dump($iValWhere);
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

    public function actualizarEstado($idPedido = '', $estado = '')
    {
        if ($idPedido != '' && $estado != '') {
            //registro sucesos
            global $scs;

            //registro notificacion
            global $ntf;

            $listaEstadoPedido = array(
                1 => HITO_PEDIDO_INGRESADO,
                2 => HITO_PEDIDO_APROBADO,
                3 => HITO_PEDIDO_ATENDIENDO,
                4 => HITO_PEDIDO_ATENDIDO
            );

            $listaEstadoPedidoDetalle = array(
                1 => HITO_PEDIDO_ITEM_INGRESADO,
                2 => HITO_PEDIDO_ITEM_APROBADO,
                3 => HITO_PEDIDO_ITEM_ATENDIENDO,
                4 => HITO_PEDIDO_ITEM_ATENDIDO
            );

            $this->update(array('ped_estado' => $estado), array('conditions' => 'ped_id = ?', 'bind' => array($idPedido)));

            /*registrar suceso*/ //ojo con los datos de empresa y almacen
            $idSuceso = $scs->registrarSuceso(PROC_PEDIDO, $idPedido, $listaEstadoPedido[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

            if ($idSuceso !== FALSE) {

                $tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();

                $tblPedidoDetalle->update(array('pdd_estado' => $estado), array('conditions' => 'pdd_ped_id = ?', 'bind' => array($idPedido)));

                $rsPedidoDetalle = $tblPedidoDetalle->getAll(array('pdd_ped_id' => $idPedido));

                $tblPedidoDetallePersonaDescuento = new Pedidos_Ds_PedidoDetallePersonaDescuento();

                if ($rsPedidoDetalle !== FALSE) {
                    foreach ($rsPedidoDetalle as $item) {
                        if ($estado == 1) //pedido Ingresado
                        {
                            $tblPedidoDetallePersonaDescuento->generarListaDescuentos($idPedido, $item['pdd_id'], $item['pdd_prs_id']);
                        }

                        /*registrar suceso*/ //ojo con los datos de empresa y almacen
                        $scs->registrarSuceso(PROC_PEDIDO_ITEM, $item['pdd_id'], $listaEstadoPedidoDetalle[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                    }
                }

                if ($estado == 1) // Pedido Ingresado
                {
                    $ntf->notificarIngresoPedido($idSuceso, $idPedido);
                }

                if ($estado == 2) // pedido aprobado
                {
                    /*registar accion del pedido*/
                    $tblPedidoAprobacion = new Pedidos_Ds_PedidoAprobacion();

                    $fechaRegistro = new DateTime();

                    $datosPedidoAprobacion = array(
                        'peb_ped_id' => $idPedido,
                        'peb_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'peb_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                        'peb_hora_registro' => $fechaRegistro->format('H:i:s')
                    );

                    $tblPedidoAprobacion->insert($datosPedidoAprobacion);

                    //notificar al almacen
                    $ntf->notificarAprobacionPedidoAlmacen($idSuceso, $idPedido);

                    //notifica al creador del pedido
                    $ntf->notificarAprobacionPedidoCreador($idSuceso, $idPedido);
                }
                
                try {
                	//Completar tarea de registrado
					$tblTarea = new Tareas_Ds_Tarea();
					$tblTarea->crearTarea($idPedido,'', $listaEstadoPedido[$estado], MOD_SUB_PEDIDO);
        
				} catch (\Throwable $th) {
					$fd = fopen(DOC_ROOT . DS . 'tarea.log', "a");
					$str = $th->getMessage();
					fwrite($fd, $th->getMessage() . "\n\n");
					fclose($fd);
				}
            }

            exit();
        }
    }

    public function validarAcceso($idPedido = '')
    {
        if ($idPedido != '') {
            $rsPedido = $this->getRow(array('ped_id' => $idPedido));

            if ($rsPedido !== FALSE) {
                //validar si ya se puede atender
                if ($rsPedido['ped_estado'] == 2 || $rsPedido['ped_estado'] == 3) //cuando el pedido esta aprobado y en atencion 2 y 3
                {
                    return TRUE;
                }
            }
        }

        return FALSE;
    }

    public function getPedidoPorCodigoAtencion($codigoPedido = '', $idEmpresaDestino = '', $idEmpresaOrganizacionDestino = '') //ojo esta funcion
    {
        if ($codigoPedido != '') {
            if ($idEmpresaDestino == '') {
                $idEmpresaDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            }

            if ($idEmpresaOrganizacionDestino == '') {
                $idEmpresaOrganizacionDestino = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id'];
            }

            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('p' => TBL_PEDIDO))
                ->where('ped_codigo = :codigo', array('codigo' => $codigoPedido), TRUE)
                ->where('ped_emp_id_destino = :emp_destino', array('emp_destino' => $idEmpresaDestino), TRUE)
                ->where('ped_emo_id_destino = :emo_destino', array('emo_destino' => $idEmpresaOrganizacionDestino), TRUE)
                ->where('ped_eliminado = :eliminado', array('eliminado' => 0), TRUE);
            //echo $sql->query();
            $sql->prepare();

            $rsPedido = $sql->fetchRow();

            return $rsPedido;
        }

        return FALSE;
    }

    public function getPedidoPorIdAtencion($idPedido = '') //ojo esta funcion
    {
        if ($idPedido != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('p' => TBL_PEDIDO))
                ->where('ped_id = :id', array('id' => $idPedido), TRUE)
                //->where('ped_emp_id_destino = :emp_destino', array('emp_destino' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']), TRUE)
                //->where('ped_emo_id_destino = :emo_destino', array('emo_destino' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id']), TRUE)
                ->where('ped_eliminado = :eliminado', array('eliminado' => 0), TRUE);

            $sql->prepare();

            $rsPedido = $sql->fetchRow();

            return $rsPedido;
        }

        return FALSE;
    }


    /****
		FUNCTION PARA EL DASHBOARD
     ****/

    //USUARIO: OPERADOR
    public function getResumenPedidoEstadosEmpresa($idEmpresa = '', $idUsuario = '')
    {
        if ($idEmpresa != '' && $idUsuario != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('pe' => TBL_PEDIDO), array('ped_estado', 'ped_total' => 'COUNT(ped_estado)'))
                ->where('ped_usu_id_creador = ?', $idUsuario)
                ->where('ped_emp_id_destino = ?', $idEmpresa)
                ->where('ped_eliminado = ?', 0)
                ->group('ped_estado')
                ->order('ped_estado ASC');

            $sql->prepare();

            $rsPedidoEstados = $sql->fetchAll();

            if ($rsPedidoEstados !== FALSE) {
                $totalPedidos = 0;

                foreach ($rsPedidoEstados as $item) {
                    $totalPedidos = $totalPedidos + $item['ped_total'];
                }

                return ['rsPedidosEstados' => $rsPedidoEstados, 'totalPedidos' => $totalPedidos];
            }
        }

        return FALSE;
    }

    public function getResumenPedidoEstadosTiposEmpresa($idEmpresa = '', $idUsuario = '')
    {
        if ($idEmpresa != '' && $idUsuario != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('pe' => TBL_PEDIDO), array('ped_tipo', 'ped_total_registrado' => 'SUM(IF(ped_estado = 0, 1, 0))', 'ped_total_ingresado' => 'SUM(IF(ped_estado = 1, 1, 0))', 'ped_total_aprobado' => 'SUM(IF(ped_estado = 2, 1, 0))', 'ped_total_parcial' => 'SUM(IF(ped_estado = 3, 1, 0))', 'ped_total_atendido' => 'SUM(IF(ped_estado = 4, 1, 0))'))
                ->where('ped_usu_id_creador = ?', $idUsuario)
                ->where('ped_emp_id_destino = ?', $idEmpresa)
                ->where('ped_eliminado = ?', 0)
                ->group('ped_tipo')
                ->order('ped_tipo ASC');

            $sql->prepare();

            $rsPedidoEstadosTipos = $sql->fetchAll();

            if ($rsPedidoEstadosTipos !== FALSE) {
                $totalPedidos = 0;

                foreach ($rsPedidoEstadosTipos as $item) {
                    $totalPedidos = $totalPedidos + (array_sum($item) - $item['ped_tipo']);
                }

                return ['rsPedidoEstadosTipos' => $rsPedidoEstadosTipos, 'totalPedidos' => $totalPedidos];
            }
        }

        return FALSE;
    }

    //USUARIO: ALMACENERO
    public function getResumenPedidoEstadosEmpresaAlmacen($idEmpresa = '', $idOrganizacion = '')
    {
        if ($idEmpresa != '' && $idOrganizacion != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('pe' => TBL_PEDIDO), array('ped_estado', 'ped_total' => 'COUNT(ped_estado)'))
                ->where('ped_emp_id_destino = ?', $idEmpresa)
                ->where('ped_emo_id_destino = ?', $idOrganizacion)
                ->where('ped_eliminado = ?', 0)
                ->where('ped_estado >= ?', 2)
                ->group('ped_estado')
                ->order('ped_estado ASC');

            $sql->prepare();

            $rsPedidosEstados = $sql->fetchAll();

            if ($rsPedidosEstados !== FALSE) {
                $totalPedidos  = 0;

                foreach ($rsPedidosEstados as $itemPedidoEstado) {
                    $totalPedidos = $totalPedidos + $itemPedidoEstado['ped_total'];
                }

                return ['rsPedidosEstados' => $rsPedidosEstados, 'totalPedidos' => $totalPedidos];
            }
        }

        return FALSE;
    }

    public function getResumenPedidoEstadosTiposEmpresaAlmacen($idEmpresa = '', $idOrganizacion = '')
    {
        if ($idEmpresa != '' && $idOrganizacion != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('pe' => TBL_PEDIDO), array('ped_tipo', 'ped_total_registrado' => 'SUM(IF(ped_estado = 0, 1, 0))', 'ped_total_ingresado' => 'SUM(IF(ped_estado = 1, 1, 0))', 'ped_total_aprobado' => 'SUM(IF(ped_estado = 2, 1, 0))', 'ped_total_parcial' => 'SUM(IF(ped_estado = 3, 1, 0))', 'ped_total_atendido' => 'SUM(IF(ped_estado = 4, 1, 0))'))
                ->where('ped_emp_id_destino = ?', $idEmpresa)
                ->where('ped_emo_id_destino = ?', $idOrganizacion)
                ->where('ped_eliminado = ?', 0)
                ->where('ped_estado >= ?', 2)
                ->group('ped_tipo')
                ->order('ped_tipo ASC');

            $sql->prepare();

            $rsPedidoEstadosTipos = $sql->fetchAll();

            if ($rsPedidoEstadosTipos !== FALSE) {
                $totalPedidos = 0;

                foreach ($rsPedidoEstadosTipos as $item) {
                    $totalPedidos = $totalPedidos + (array_sum($item) - $item['ped_tipo']);
                }

                return ['rsPedidoEstadosTipos' => $rsPedidoEstadosTipos, 'totalPedidos' => $totalPedidos];
            }
        }

        return FALSE;
    }

    //USUARIO: SUPER USUARIO
    public function getResumenPedidoEstadosEmpresaGeneral($idEmpresa = '', $idOrganizacion = '')
    {
        if ($idEmpresa != '' && $idOrganizacion != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('pe' => TBL_PEDIDO), array('ped_estado', 'ped_total' => 'COUNT(ped_estado)'))
                ->where('ped_emp_id_destino = ?', $idEmpresa)
                ->where('ped_emo_id_destino = ?', $idOrganizacion)
                ->where('ped_eliminado = ?', 0)
                ->group('ped_estado')
                ->order('ped_estado ASC');

            $sql->prepare();

            $rsPedidosEstados = $sql->fetchAll();

            if ($rsPedidosEstados !== FALSE) {
                $totalPedidos  = 0;

                foreach ($rsPedidosEstados as $itemPedidoEstado) {
                    $totalPedidos = $totalPedidos + $itemPedidoEstado['ped_total'];
                }

                return ['rsPedidosEstados' => $rsPedidosEstados, 'totalPedidos' => $totalPedidos];
            }
        }

        return FALSE;
    }

    public function getResumenPedidoEstadosTiposEmpresaGeneral($idEmpresa = '', $idOrganizacion = '')
    {
        if ($idEmpresa != '' && $idOrganizacion != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('pe' => TBL_PEDIDO), array('ped_tipo', 'ped_total_registrado' => 'SUM(IF(ped_estado = 0, 1, 0))', 'ped_total_ingresado' => 'SUM(IF(ped_estado = 1, 1, 0))', 'ped_total_aprobado' => 'SUM(IF(ped_estado = 2, 1, 0))', 'ped_total_parcial' => 'SUM(IF(ped_estado = 3, 1, 0))', 'ped_total_atendido' => 'SUM(IF(ped_estado = 4, 1, 0))'))
                ->where('ped_emp_id_destino = ?', $idEmpresa)
                ->where('ped_emo_id_destino = ?', $idOrganizacion)
                ->where('ped_eliminado = ?', 0)
                ->group('ped_tipo')
                ->order('ped_tipo ASC');

            $sql->prepare();

            $rsPedidoEstadosTipos = $sql->fetchAll();

            if ($rsPedidoEstadosTipos !== FALSE) {
                $totalPedidos = 0;

                foreach ($rsPedidoEstadosTipos as $item) {
                    $totalPedidos = $totalPedidos + (array_sum($item) - $item['ped_tipo']);
                }

                return ['rsPedidoEstadosTipos' => $rsPedidoEstadosTipos, 'totalPedidos' => $totalPedidos];
            }
        }

        return FALSE;
    }


    /****
		FUNCIONES DE ACCESO
     ****/
    public function verificarVerPedido($idPedido = '')
    {
        if ($idPedido != '') {
            $rsPedido = $this->getRow(['ped_id' => $idPedido]);

            if ($rsPedido !== FALSE) {
                if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
                    return TRUE;
                }

                $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

                $rsEmpresas = $tblPersonaEmpresa->getPersonaEmpresas($_SESSION[FE_USER_SESSION]['usu_prs_id']);

                if (count($rsEmpresas) > 0) {
                    foreach ($rsEmpresas as $itemEmpresa) {
                        if ($itemEmpresa['id_empresa'] == $rsPedido['ped_emp_id_origen']) {
                            return TRUE;
                        }
                    }
                }
            }
        }

        return FALSE;
    }
}
