<?php

//Entidad de DB:Webapp Table:ws_persona_asistencia_comision

class Asistencia_Ds_PersonaAsistenciaComision extends Fw_Ds_Ds
{
    private $tableName = TBL_PERSONA_ASISTENCIA_COMISION;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getAsistenciaComision($idAsistencia = '')
    {
        $rsComisiones = [];
        $TotalRegistros = 0;

        if ($idAsistencia != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['ac' => TBL_PERSONA_ASISTENCIA_COMISION])
                ->where('ac.pac_pra_id = ?', $idAsistencia)
                ->order('ac.pac_id DESC');

            $sql->prepare();

            $rsComisiones = $sql->fetchAll();

            $TotalRegistros = count($rsComisiones);
        }

        return ['rs' => $rsComisiones, 'total' => $TotalRegistros];
    }

    public function getAsistenciaComisionPorDia($idAsistencia = '')
    {
        if ($idAsistencia != '') {
            return $this->getAll(['pac_pra_id' => $idAsistencia]);
        }

        return [];
    }

    public function getListadoComisionOrigen($params = '')
    {
        $listaCampos = [
            'comision_id' => 'ac.pac_id',
            'motivo' => 'ac.pac_motivo',
            'hora_inicio' => 'ac.pac_hora_inicio',
            'hora_fin' => 'ac.pac_hora_fin',
            'estado' => 'ac.pac_estado',
            'f_registro' => 'ac.pac_fecha_registro'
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
            ->from(['ac' => $this->tableName])
            ->where('ac.pac_eliminado = :eliminado', ['eliminado' => 0], TRUE)
            ->where('ac.pac_prs_id = :prs_id', ['prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE)
            ->where('YEAR(ac.pac_fecha_registro) >= (:periodo)', array('periodo' => 2020), TRUE);

        $order = 'ac.pac_id DESC';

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
    
    
     public function getListadoComisionesUsuarioBasico($params = '', $esReporte = false)
    {
        $listaCampos = [
            'comision_id'           => 'ac.pac_id',
            'documento_identidad'   => 'ps.prs_doi_numero',
            'apellido_paterno'      => 'ps.prs_apellido_paterno',
            'apellido_materno'      => 'ps.prs_apellido_materno',
            'nombres'               => 'ps.prs_nombres',
            'motivo'                => 'ac.pac_motivo',
            'hora_inicio'           => 'ac.pac_hora_inicio',
            'hora_fin'              => 'ac.pac_hora_fin',
            'estado'                => 'ac.pac_estado',
            'f_registro'            => 'ac.pac_fecha_registro',
            'localidad'             => 'lc.loc_id'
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
            ->from(['ac' => $this->tableName])
            ->joinLeft(['ps' => TBL_PERSONA], 'ac.pac_prs_id = ps.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'])
            ->joinLeft(['pl' => TBL_PERSONA_LOCALIDAD], 'ps.prs_id = pl.prl_prs_id')
            ->joinLeft(['lc' => TBL_LOCALIDAD], 'pl.prl_loc_id = lc.loc_id')
            ->where('ac.pac_eliminado = :eliminado', ['eliminado' => 0], TRUE)
            ->where('ps.prs_invisible = :invisible', ['invisible' => 0], TRUE)
            ->where('pl.prl_presente = :presente', ['presente' => 1], TRUE);
            
        /*$tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $rsPersonaPersona = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_ASISTENCIA);

        $sqlWhereIdCreador = '';

        if ($rsPersonaPersona !== FALSE) {
            foreach ($rsPersonaPersona as $item) {
                $listaItems[] = $item['prs_id'];
            }
            //$listaItems[] = $_SESSION[FE_USER_SESSION]['usu_prs_id'];				
            $sql->where('pac_prs_id IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
        } else {
            $sql->where('pac_prs_id IN (' . $_SESSION[FE_USER_SESSION]['usu_prs_id'] . ')', array(), FALSE);
        }
        */
        //------------------------------------------------------------------------------------------------------------------------------------
       /* $select = new Fw_Ds_Select();
		
		$select->select()
			   ->from(['pe_em_or' => 'ws_persona_ws_empresa_organizacion'],['peo_prs_id'])
			   ->where('pe_em_or.peo_emp_id = '. $_SESSION[FE_USER_SESSION]['__empresa']['emp_id'])
			   ->where('pe_em_or.peo_emo_id = '.$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id']);
			   
		$select->prepare();
		
		$personas = $select->fetchAll();
		
		$data = '';
		
		foreach($personas as $item){
			
			if($data == ''){
				$data = $data.$item['peo_prs_id'];
			}else{
				$data = $data.','.$item['peo_prs_id'];
			}
		}
		*/
		
		
		$sql->where('pl.prl_loc_id = :localidad', ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']], TRUE);
		$sql->where('ac.pac_prs_id IN (' . $_SESSION[FE_USER_SESSION]['__persona']['prs_id'] . ')', [], FALSE);
		
		//------------------------------------------------------------------------------------------------------------------------------------

        $order = 'ac.pac_id DESC';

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

    public function getListadoComisionesSupervisor($params = '', $esReporte = false)
    {
        $listaCampos = [
            'comision_id'           => 'ac.pac_id',
            'documento_identidad'   => 'ps.prs_doi_numero',
            'apellido_paterno'      => 'ps.prs_apellido_paterno',
            'apellido_materno'      => 'ps.prs_apellido_materno',
            'nombres'               => 'ps.prs_nombres',
            'motivo'                => 'ac.pac_motivo',
            'hora_inicio'           => 'ac.pac_hora_inicio',
            'hora_fin'              => 'ac.pac_hora_fin',
            'estado'                => 'ac.pac_estado',
            'f_registro'            => 'ac.pac_fecha_registro',
            'localidad'             => 'lc.loc_id'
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
            ->from(['ac' => $this->tableName])
            ->joinLeft(['ps' => TBL_PERSONA], 'ac.pac_prs_id = ps.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'])
            ->joinLeft(['pl' => TBL_PERSONA_LOCALIDAD], 'ps.prs_id = pl.prl_prs_id')
            ->joinLeft(['lc' => TBL_LOCALIDAD], 'pl.prl_loc_id = lc.loc_id')
            ->where('ac.pac_eliminado = :eliminado', ['eliminado' => 0], TRUE)
            ->where('ps.prs_invisible = :invisible', ['invisible' => 0], TRUE)
            ->where('pl.prl_presente = :presente', ['presente' => 1], TRUE);
            
        /*$tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $rsPersonaPersona = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_ASISTENCIA);

        $sqlWhereIdCreador = '';

        if ($rsPersonaPersona !== FALSE) {
            foreach ($rsPersonaPersona as $item) {
                $listaItems[] = $item['prs_id'];
            }
            //$listaItems[] = $_SESSION[FE_USER_SESSION]['usu_prs_id'];				
            $sql->where('pac_prs_id IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
        } else {
            $sql->where('pac_prs_id IN (' . $_SESSION[FE_USER_SESSION]['usu_prs_id'] . ')', array(), FALSE);
        }
        */
        //------------------------------------------------------------------------------------------------------------------------------------
        $select = new Fw_Ds_Select();
		
		$select->select()
			   ->from(['pe_em_or' => 'ws_persona_ws_empresa_organizacion'],['peo_prs_id'])
			   ->where('pe_em_or.peo_emp_id = '. $_SESSION[FE_USER_SESSION]['__empresa']['emp_id'])
			   ->where('pe_em_or.peo_emo_id = '.$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_id']);
			   
		$select->prepare();
		
		$personas = $select->fetchAll();
		
		$data = '';
		
		foreach($personas as $item){
			
			if($data == ''){
				$data = $data.$item['peo_prs_id'];
			}else{
				$data = $data.','.$item['peo_prs_id'];
			}
		}
		
		
		
		$sql->where('pl.prl_loc_id = :localidad', ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']], TRUE);
		$sql->where('ac.pac_prs_id IN (' . $data . ')', [], FALSE);
		
		//------------------------------------------------------------------------------------------------------------------------------------

        $order = 'ac.pac_id DESC';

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

    public function getListadoComisionesAdministrador($params = '', $esReporte = false)
    {
        $listaCampos =     [
            'comision_id'           => 'ac.pac_id',
            'documento_identidad'   => 'ps.prs_doi_numero',
            'apellido_paterno'      => 'ps.prs_apellido_paterno',
            'apellido_materno'      => 'ps.prs_apellido_materno',
            'nombres'               => 'ps.prs_nombres',
            'motivo'                => 'ac.pac_motivo',
            'hora_inicio'           => 'ac.pac_hora_inicio',
            'hora_fin'              => 'ac.pac_hora_fin',
            'estado'                => 'ac.pac_estado',
            'f_registro'            => 'ac.pac_fecha_registro',
            'localidad'             => 'lc.loc_id'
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
            ->from(['ac' => $this->tableName])
            ->joinLeft(['ps' => TBL_PERSONA], 'ac.pac_prs_id = ps.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'])
            ->joinLeft(['pl' => TBL_PERSONA_LOCALIDAD], 'ps.prs_id = pl.prl_prs_id')
            ->joinLeft(['lc' => TBL_LOCALIDAD], 'pl.prl_loc_id = lc.loc_id')
            ->where('ac.pac_eliminado = :eliminado', ['eliminado' => 0], TRUE)
            ->where('ps.prs_invisible = :invisible', ['invisible' => 0], TRUE)
            ->where('pl.prl_presente = :presente', ['presente' => 1], TRUE);

        $order = 'ac.pac_id DESC';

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

    //registros
    public function existeComisionDeInicio($idPersonaAsistencia = '')
    {
        if ($idPersonaAsistencia != '') {
            $fechaHoy = new DateTime();

            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['ac' => $this->tableName])
                ->where('pac_pra_id = :pra_id', ['pra_id' => $idPersonaAsistencia], TRUE)
                ->where('pac_fecha_registro = :fecha_registro', ['fecha_registro' => $fechaHoy->format('Y-m-d')], TRUE)
                ->where('pac_eliminado = :eliminado', ['eliminado' => 0], TRUE)
                ->where('pac_hora_fin is null', [], FALSE);

            $sql->prepare();

            $rsComision = $sql->fetchRow();

            if ($rsComision) {
                return TRUE;
            }
        }

        return FALSE;
    }

    //verficar si hay comisión programada
    public function existeComisionDeInicioProgramado($idPersona = '', $fecha = '')
    {
        if ($idPersona != '' && $fecha != '') {
            $fechaProgramado = DateTime::createFromFormat('d/m/Y', $fecha);

            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['ac' => $this->tableName])
                ->where('pac_prs_id = :prs_id', ['prs_id' => $idPersona], TRUE)
                ->where('pac_pra_id = :pra_id', ['pra_id' => 0], TRUE)
                ->where('pac_eliminado = :eliminado', ['eliminado' => 0], TRUE)
                ->where('pac_tipo = :tipo', ['tipo' => 1], TRUE)
                ->where('pac_fecha_registro = :fecha_registro', ['fecha_registro' => $fechaProgramado->format('Y-m-d')], TRUE);

            $sql->prepare();

            $rsComision = $sql->fetchRow();

            if ($rsComision) {
                return TRUE;
            }
        }

        return FALSE;
    }

    public function registrarInicioDeComision($idPersonaAsistencia = '', $idPersona = '', $contenidoComision = '', $retorno = '')
    {
        if ($idPersonaAsistencia != '' && $idPersona != '' && $contenidoComision != '' && $retorno != '') {
            $fechaHoy = new DateTime();

            $datosComision = [
                'pac_pra_id' => $idPersonaAsistencia,
                'pac_prs_id' => $idPersona,
                'pac_fecha_registro' => $fechaHoy->format('Y-m-d'),
                'pac_hora_inicio' => $fechaHoy->format('H:i:s'),
                'pac_retorno' => $retorno,
                'pac_motivo' => $contenidoComision,
                'pac_fecha_peticion' => $fechaHoy->format('Y-m-d'),
                'pac_hora_peticion' => $fechaHoy->format('H:i:s')
            ];

            return $this->insert($datosComision);
        }

        return FALSE;
    }

    //registro de inicio de comisión programado
    public function registrarInicioDeComisionProgramado($idPersona = '', $fechaComision = '', $contenidoComision = '', $retorno = '', $horaRetornoEstimado = '')
    {
        if ($idPersona != '' && $fechaComision != '' && $contenidoComision != '') {
            $objFechaComision = DateTime::createFromFormat('d/m/Y', $fechaComision);

            $fechaHoy = new DateTime();

            $datosComisionProgramado = [
                'pac_prs_id' => $idPersona,
                'pac_pra_id' => 0, //cuando es programado la comisión
                'pac_fecha_registro' => $objFechaComision->format('Y-m-d'),
                'pac_hora_inicio' => '08:00:00',
                //'pac_hora_fin_estimado' => $horaRetornoEstimado,
                'pac_motivo' => $contenidoComision,
                'pac_tipo' => 1,
                'pac_retorno' => $retorno,
                'pac_fecha_peticion' => $fechaHoy->format('Y-m-d'),
                'pac_hora_peticion' => $fechaHoy->format('H:i:s')
            ];

            if ($horaRetornoEstimado != '') {
                $fechaRetornoEstimado = DateTime::createFromFormat('d/m/Y H:i', $fechaComision . ' ' . $horaRetornoEstimado);
                $datosComisionProgramado['pac_hora_fin_estimado'] = $fechaRetornoEstimado->format('H:i:s');
            }

            return $this->insert($datosComisionProgramado);
        }

        return FALSE;
    }

    public function registrarFinDeComision($idPersonaAsistencia = '')
    {
        if ($idPersonaAsistencia != '') {
            $fechaHoy = new DateTime();

            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['ac' => $this->tableName])
                ->where('pac_pra_id = :pra_id', ['pra_id' => $idPersonaAsistencia], TRUE)
                ->where('pac_fecha_registro = :fecha_registro', ['fecha_registro' => $fechaHoy->format('Y-m-d')], TRUE)
                ->where('pac_hora_fin is null', [], FALSE);

            $sql->prepare();

            $rsComision = $sql->fetchRow();

            if ($rsComision) {
                $this->update(['pac_hora_fin' => $fechaHoy->format('H:i:s')], ['conditions' => 'pac_id = ?', 'bind' => [$rsComision['pac_id']]]);

                return TRUE;
            }
        }

        return FALSE;
    }

    public function getInformacionGeneral($idAsistenciaComision = '')
    {
        if ($idAsistenciaComision != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['ac' => $this->table])
                ->joinLeft(['ps' => TBL_PERSONA], 'ac.pac_prs_id = ps.prs_id', ['prs_id', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_nombres'])
                ->where('ac.pac_id = ?', $idAsistenciaComision);

            $sql->prepare();

            return $sql->fetchRow();
        }

        return FALSE;
    }

    public function validarVistaSupervisorComision($idAsistenciaComision = '')
    {
        if ($idAsistenciaComision != '') {
            $rsAsistenciaComision = $this->getRow(['pac_id' => $idAsistenciaComision]);

            if ($rsAsistenciaComision !== FALSE) {
                $tblPersonaPersonaModulo = new Personas_Ds_PersonaPersonaModulo();
                $listaItems = $tblPersonaPersonaModulo->getPersonasDependientesModulo($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_ASISTENCIA);

                if (in_array($rsAsistenciaComision['pac_prs_id'], $listaItems)) {
                    return TRUE;
                }
            }
        }

        return FALSE;
    }

    public function validarVerAsistenciaComision($idAsistenciaComision = '')
    {
        if ($idAsistenciaComision != '') {
            $rsAsistenciaComision = $this->getRow(['pac_id' => $idAsistenciaComision, 'pac_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']]);

            if ($rsAsistenciaComision !== FALSE) {
                return TRUE;
            }
        }

        return FALSE;
    }
}
