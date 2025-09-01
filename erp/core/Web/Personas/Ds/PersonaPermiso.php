<?php

//Entidad de DB:Webapp Table:ws_persona_permiso

class Personas_Ds_PersonaPermiso extends Fw_Ds_Ds
{
	private $tableName = 'ws_persona_permiso';
	
	function __construct(){
		
		$this->table = $this->tableName;
		
	}
	
	public function ListadoPermisos($datos = ''){
		
		$listaCampos = [
			'tpe_nombre' => '_tpe.tpe_id',
			'pep_fecha_inicio'=> "DATE_FORMAT( CONVERT_TZ(_pep.pep_fecha_inicio, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
			'pep_fecha_fin'=> "DATE_FORMAT( CONVERT_TZ(_pep.pep_fecha_fin, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')",
			'pep_estado' => '_pep.pep_estado'
			];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
        	->from(['_pep' => $this->tableName])
        	->joinLeft(['_prs' => TBL_PERSONA], '_prs.prs_id = _pep.pep_prs_id', ['prs_persona' =>  'CONCAT_WS(" ", prs_nombres, prs_apellido_paterno, prs_apellido_materno)', 'prs_doi_numero'])
        	->joinLeft(['_tpe' => TBL_TIPO_PERMISO], '_tpe.tpe_id = _pep.pep_tpe_id',['tpe_id', 'tpe_nombre'])
        	->where('_pep.pep_prs_id = :persona', ['persona' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], true);
        
        if($datos['pep_id']){
        	
        	$sql->where('_pep.pep_id = :id', ['id' => $datos['pep_id']], true);
        }
        	
        return $this->params('_pep.pep_id DESC', $sql , json_decode($datos['params']) , $listaCampos);
        
	}
	
	public function getListadoPermisosNuevo($datos){
		
		$listaCampos = [
			'permiso_id'		=> 'pp.pep_id',
            'permiso_tipo'      => 'pp.pep_tpe_id',
            'fecha_inicio'      => 'pp.pep_fecha_inicio',
            'hora_inicio'       => 'pp.pep_hora_inicio',
            'fecha_fin'         => 'pp.pep_fecha_fin',
            'hora_fin'          => 'pp.hora_fin',
            'permiso_estado'    => 'pp.pep_estado',
            'f_registro'        => 'pp.pep_fecha_registro',
            'nombre'			=> 'ps.prs_nombres',
            'apellido_paterno'	=> 'ps.prs_apellido_paterno',
            'apellido_materno'	=> 'ps.prs_apellido_materno',
            'dni'				=> 'ps.prs_doi_numero',
            'localidad'			=> 'lc.loc_id'
        ];
        
        $tipoUsuarioModulo = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_PERMISOS);
        
        $sql = new Fw_Ds_Select();
        
        $sql->from(['pp' => $this->tableName])
            ->joinLeft(['ps' => TBL_PERSONA], 'pp.pep_prs_id = ps.prs_id')
            ->joinLeft(['tp' => TBL_TIPO_PERMISO], 'pp.pep_tpe_id = tp.tpe_id')
            ->joinLeft(['pl' => TBL_PERSONA_LOCALIDAD], 'ps.prs_id = pl.prl_prs_id')
            ->joinLeft(['lc' => TBL_LOCALIDAD], 'pl.prl_loc_id = lc.loc_id')
            ->where('ps.prs_invisible = :invisible', ['invisible' => 0], TRUE)
            ->where('pl.prl_presente = :presente', ['presente' => 1], TRUE)
            ->where('pp.pep_eliminado = :noEliminado', ['noEliminado' => 0], true)
            ->where('pp.pep_estado > :estado', ['estado' => 0], true)
            ->where('lc.loc_id = :localidad', ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']],true);
            
        if($tipoUsuarioModulo == 1){
        	
        	$sql->where('pp.pep_prs_id = :persona', ['persona' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], true);
        }
        
        if($tipoUsuarioModulo == 2){
        	
        	$tblPersonaPersonaModulo = new Personas_Ds_PersonaPersonaModulo();
        	$listaItems = $tblPersonaPersonaModulo->getPersonasDependientesModulo($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_ASISTENCIA);
        	
        	if(count($listaItems) > 0){
        		$sql->where('pp.pep_prs_id in ('.implode(',',$listaItems).')', [], false);
        	}
        	
        }
        
        return $this->params('pp.pep_id DESC', $sql , json_decode($datos['params']) , $listaCampos);
        
	}
    
    public function getListadoPermisos($params = '', $permiso = ''){
    	

    	$listaCampos = [
    		'permiso_id'		=> 'pp.pep_id',
            'permiso_tipo'      => 'pp.pep_tpe_id',
            'fecha_inicio'      => 'pp.pep_fecha_inicio',
            'hora_inicio'       => 'pp.pep_hora_inicio',
            'fecha_fin'         => 'pp.pep_fecha_fin',
            'hora_fin'          => 'pp.hora_fin',
            'permiso_estado'    => 'pp.pep_estado',
            'f_registro'        => 'pp.pep_fecha_registro',
            'nombre'			=> 'ps.prs_nombres',
            'apellido_paterno'	=> 'ps.prs_apellido_paterno',
            'apellido_materno'	=> 'ps.prs_apellido_materno',
            'dni'				=> 'ps.prs_doi_numero'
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

        $sql->from(['pp' => $this->tableName])
            ->joinLeft(['ps' => TBL_PERSONA], 'pp.pep_prs_id = ps.prs_id')
            ->joinLeft(['tp' => TBL_TIPO_PERMISO], 'pp.pep_tpe_id = tp.tpe_id')
            ->joinLeft(['pl' => TBL_PERSONA_LOCALIDAD], 'ps.prs_id = pl.prl_prs_id')
            ->joinLeft(['lc' => TBL_LOCALIDAD], 'pl.prl_loc_id = lc.loc_id')
            ->where('ps.prs_invisible = :invisible', ['invisible' => 0], TRUE)
            ->where('pl.prl_presente = :presente', ['presente' => 1], TRUE)
            ->where('pp.pep_eliminado = :noEliminado', ['noEliminado' => 0], true)
            ->where('pp.pep_estado > :estado', ['estado' => 0], true)
            ->where('lc.loc_id = :localidad', ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']],true);
            
        if($permiso == 1){
        	
        	$sql->where('pp.pep_prs_id = :persona', ['persona' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], true);
        }
        
        if($permiso == 2){
        	
        	$tblPersonaPersonaModulo = new Personas_Ds_PersonaPersonaModulo();
        	$listaItems = $tblPersonaPersonaModulo->getPersonasDependientesModulo($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_ASISTENCIA);
        
        	$sql->where('pp.pep_prs_id in ('.implode(',',$listaItems).')', [], false);
        	
        }

        $order = 'pp.pep_id DESC';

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
                                if ($iFilter->field == 'f_registro' || $iFilter->field == 'fecha_inicio' || $iFilter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro' || $filter->field == 'fecha_inicio' || $filter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                                if ($iFilter->field == 'f_registro' || $iFilter->field == 'fecha_inicio' || $iFilter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro' || $filter->field == 'fecha_inicio' || $filter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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

    public function getListadoPermisosOrigen($params = '', $esReporte = false)
    {
        $listaCampos = [
            'permiso_tipo'      => 'pp.pep_tpe_id',
            'fecha_inicio'      => 'pp.pep_fecha_inicio',
            'hora_inicio'       => 'pp.pep_hora_inicio',
            'fecha_fin'         => 'pp.pep_fecha_fin',
            'hora_fin'          => 'pp.hora_fin',
            'permiso_estado'    => 'pp.pep_estado',
            'f_registro'        => 'pp.pep_fecha_registro'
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
            ->from(['pp' => $this->tableName])
            ->joinLeft(['tp' => TBL_TIPO_PERMISO], 'pp.pep_tpe_id = tp.tpe_id')
            ->where('pp.pep_prs_id = :prs_id', ['prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE)
            ->where('YEAR(pp.pep_fecha_registro) >= (:periodo)', array('periodo' => 2020), TRUE);

        $order = 'pp.pep_id DESC';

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
                                if ($iFilter->field == 'f_registro' || $iFilter->field == 'fecha_inicio' || $iFilter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro' || $filter->field == 'fecha_inicio' || $filter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                                if ($iFilter->field == 'f_registro' || $iFilter->field == 'fecha_inicio' || $iFilter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro' || $filter->field == 'fecha_inicio' || $filter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
    
    public function getListadoPermisosUsuarioBasico($params = '', $esReporte = false)
    {
        $listaCampos = [
            'permiso_tipo'      => 'pp.pep_tpe_id',
            'fecha_inicio'      => 'pp.pep_fecha_inicio',
            'hora_inicio'       => 'pp.pep_hora_inicio',
            'fecha_fin'         => 'pp.pep_fecha_fin',
            'hora_fin'          => 'pp.hora_fin',
            'permiso_estado'    => 'pp.pep_estado',
            'f_registro'        => 'pp.pep_fecha_registro',
            'nombre'            => 'ps.prs_nombres',
            'apellido_paterno'  => 'ps.prs_apellido_paterno',
            'apellido_materno'  => 'ps.prs_apellido_materno',
            'dni'               => 'ps.prs_doi_numero',
            'localidad'         => 'lc.loc_id'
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
            ->from(['pp' => $this->tableName])
            ->joinLeft(['ps' => TBL_PERSONA], 'pp.pep_prs_id = ps.prs_id')
            ->joinLeft(['tp' => TBL_TIPO_PERMISO], 'pp.pep_tpe_id = tp.tpe_id')
            ->joinLeft(['pl' => TBL_PERSONA_LOCALIDAD], 'ps.prs_id = pl.prl_prs_id')
            ->joinLeft(['lc' => TBL_LOCALIDAD], 'pl.prl_loc_id = lc.loc_id')
            ->where('ps.prs_invisible = :invisible', ['invisible' => 0], TRUE)
            ->where('pl.prl_presente = :presente', ['presente' => 1], TRUE);

       /* $tblPersonaPersonaModulo = new Personas_Ds_PersonaPersonaModulo();
        $listaItems = $tblPersonaPersonaModulo->getPersonasDependientesModulo($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_ASISTENCIA);

        // solo localidades asignadas
        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

        $idLocalidades = $tblUsuarioModulo->getUsuarioModuloLocalidades($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_PERMISOS);

        if (count($idLocalidades) > 0) {
            $sql->where('lc.loc_id IN (' . implode(', ', $idLocalidades) . ')', [], FALSE);
        } else {
            if (count($listaItems) > 0) {
                $sql->where('pp.pep_prs_id IN (' . implode(', ', $listaItems) . ')', [], FALSE);
            } else {
                $sql->where('pp.pep_prs_id = :prs_id', ['prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE);
            }
        }*/
        
	/*	$select = new Fw_Ds_Select();
		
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
		}*/
		
		 
		 $sql->where('pl.prl_loc_id = :localidad',  ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']], TRUE);
		 $sql->where('pp.pep_prs_id IN (' . $_SESSION[FE_USER_SESSION]['__persona']['prs_id'] . ')', [], FALSE);
		
        $order = 'pp.pep_id DESC';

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
                                if ($iFilter->field == 'f_registro' || $iFilter->field == 'fecha_inicio' || $iFilter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro' || $filter->field == 'fecha_inicio' || $filter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                                if ($iFilter->field == 'f_registro' || $iFilter->field == 'fecha_inicio' || $iFilter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro' || $filter->field == 'fecha_inicio' || $filter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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

    public function getListadoPermisosSupervisor($params = '', $esReporte = false)
    {
        $listaCampos = [
            'permiso_tipo'      => 'pp.pep_tpe_id',
            'fecha_inicio'      => 'pp.pep_fecha_inicio',
            'hora_inicio'       => 'pp.pep_hora_inicio',
            'fecha_fin'         => 'pp.pep_fecha_fin',
            'hora_fin'          => 'pp.hora_fin',
            'permiso_estado'    => 'pp.pep_estado',
            'f_registro'        => 'pp.pep_fecha_registro',
            'nombre'            => 'ps.prs_nombres',
            'apellido_paterno'  => 'ps.prs_apellido_paterno',
            'apellido_materno'  => 'ps.prs_apellido_materno',
            'dni'               => 'ps.prs_doi_numero',
            'localidad'         => 'lc.loc_id'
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
            ->from(['pp' => $this->tableName])
            ->joinLeft(['ps' => TBL_PERSONA], 'pp.pep_prs_id = ps.prs_id')
            ->joinLeft(['tp' => TBL_TIPO_PERMISO], 'pp.pep_tpe_id = tp.tpe_id')
            ->joinLeft(['pl' => TBL_PERSONA_LOCALIDAD], 'ps.prs_id = pl.prl_prs_id')
            ->joinLeft(['lc' => TBL_LOCALIDAD], 'pl.prl_loc_id = lc.loc_id')
            ->where('ps.prs_invisible = :invisible', ['invisible' => 0], TRUE)
            ->where('pl.prl_presente = :presente', ['presente' => 1], TRUE);

       /* $tblPersonaPersonaModulo = new Personas_Ds_PersonaPersonaModulo();
        $listaItems = $tblPersonaPersonaModulo->getPersonasDependientesModulo($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_ASISTENCIA);

        // solo localidades asignadas
        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

        $idLocalidades = $tblUsuarioModulo->getUsuarioModuloLocalidades($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_PERMISOS);

        if (count($idLocalidades) > 0) {
            $sql->where('lc.loc_id IN (' . implode(', ', $idLocalidades) . ')', [], FALSE);
        } else {
            if (count($listaItems) > 0) {
                $sql->where('pp.pep_prs_id IN (' . implode(', ', $listaItems) . ')', [], FALSE);
            } else {
                $sql->where('pp.pep_prs_id = :prs_id', ['prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE);
            }
        }*/
        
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
		 $sql->where('pp.pep_prs_id IN (' . $data . ')', [], FALSE);
		
        $order = 'pp.pep_id DESC';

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
                                if ($iFilter->field == 'f_registro' || $iFilter->field == 'fecha_inicio' || $iFilter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro' || $filter->field == 'fecha_inicio' || $filter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                                if ($iFilter->field == 'f_registro' || $iFilter->field == 'fecha_inicio' || $iFilter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro' || $filter->field == 'fecha_inicio' || $filter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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

    public function getListadoPermisosSupervisorAdministrador($params = '', $esReporte = false)
    {
        $listaCampos = [
            'permiso_tipo'      => 'pp.pep_tpe_id',
            'fecha_inicio'      => 'pp.pep_fecha_inicio',
            'hora_inicio'       => 'pp.pep_hora_inicio',
            'fecha_fin'         => 'pp.pep_fecha_fin',
            'hora_fin'          => 'pp.hora_fin',
            'permiso_estado'    => 'pp.pep_estado',
            'f_registro'        => 'pp.pep_fecha_registro',
            'nombre'            => 'ps.prs_nombres',
            'apellido_paterno'  => 'ps.prs_apellido_paterno',
            'apellido_materno'  => 'ps.prs_apellido_materno',
            'dni'               => 'ps.prs_doi_numero',
            'localidad'         => 'lc.loc_id'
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
            ->from(['pp' => $this->tableName])
            ->joinLeft(['ps' => TBL_PERSONA], 'pp.pep_prs_id = ps.prs_id')
            ->joinLeft(['tp' => TBL_TIPO_PERMISO], 'pp.pep_tpe_id = tp.tpe_id')
            ->joinLeft(['pl' => TBL_PERSONA_LOCALIDAD], 'ps.prs_id = pl.prl_prs_id')
            ->joinLeft(['lc' => TBL_LOCALIDAD], 'pl.prl_loc_id = lc.loc_id')
            ->where('ps.prs_invisible = :invisible', ['invisible' => 0], TRUE)
            ->where('pl.prl_presente = :presente', ['presente' => 1], TRUE);

       /* $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

        $idLocalidades = $tblUsuarioModulo->getUsuarioModuloLocalidades($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_PERMISOS);

        if (count($idLocalidades) > 0) {
            $sql->where('lc.loc_id IN (' . implode(', ', $idLocalidades) . ')', [], FALSE);
        } else {
            $sql->where('lc.loc_id = :loc_id', ['loc_id' => 0], TRUE);
        }*/

        $order = 'pp.pep_id DESC';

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
                                if ($iFilter->field == 'f_registro' || $iFilter->field == 'fecha_inicio' || $iFilter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro' || $filter->field == 'fecha_inicio' || $filter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                                if ($iFilter->field == 'f_registro' || $iFilter->field == 'fecha_inicio' || $iFilter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro' || $filter->field == 'fecha_inicio' || $filter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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

    public function getListadoPermisosAdministrador($params = '', $esReporte = false)
    {
        $listaCampos = [
            'permiso_tipo'      => 'pp.pep_tpe_id',
            'fecha_inicio'      => 'pp.pep_fecha_inicio',
            'hora_inicio'       => 'pp.pep_hora_inicio',
            'fecha_fin'         => 'pp.pep_fecha_fin',
            'hora_fin'          => 'pp.hora_fin',
            'permiso_estado'    => 'pp.pep_estado',
            'f_registro'        => 'pp.pep_fecha_registro',
            'nombre'            => 'ps.prs_nombres',
            'apellido_paterno'  => 'ps.prs_apellido_paterno',
            'apellido_materno'  => 'ps.prs_apellido_materno',
            'dni'               => 'ps.prs_doi_numero',
            'localidad'         => 'lc.loc_id'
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
            ->from(['pp' => $this->tableName])
            ->joinLeft(['ps' => TBL_PERSONA], 'pp.pep_prs_id = ps.prs_id')
            ->joinLeft(['tp' => TBL_TIPO_PERMISO], 'pp.pep_tpe_id = tp.tpe_id')
            ->joinLeft(['pl' => TBL_PERSONA_LOCALIDAD], 'ps.prs_id = pl.prl_prs_id')
            ->joinLeft(['lc' => TBL_LOCALIDAD], 'pl.prl_loc_id = lc.loc_id')
            ->where('ps.prs_invisible = :invisible', ['invisible' => 0], TRUE)
            ->where('pl.prl_presente = :presente', ['presente' => 1], TRUE);

        $order = 'pp.pep_id DESC';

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
                                if ($iFilter->field == 'f_registro' || $iFilter->field == 'fecha_inicio' || $iFilter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro' || $filter->field == 'fecha_inicio' || $filter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                                if ($iFilter->field == 'f_registro' || $iFilter->field == 'fecha_inicio' || $iFilter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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
                            if ($filter->field == 'f_registro' || $filter->field == 'fecha_inicio' || $filter->field == 'fecha_fin') // excepcion para campo del tipo fecha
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

    public function getInformacionGeneral($idPermiso = '')
    {
        if ($idPermiso != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['p' => $this->tableName])
                ->joinLeft(['t' => TBL_TIPO_PERMISO], 'p.pep_tpe_id = t.tpe_id')
                ->where('p.pep_id = ?', $idPermiso, FALSE);

            $sql->prepare();

            $rsPermiso = $sql->fetchRow();

            return $rsPermiso;
        }

        return FALSE;
    }

    public function getInformacionGeneralAdministrador($idPermiso = '')
    {
        if ($idPermiso != '') {
            $estados = [1 => 'Ingresado', 2 => 'Aprobado', 3 => 'Rechazado', 4 => 'Anulado'];

            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['p' => $this->tableName])
                ->joinLeft(['t' => TBL_TIPO_PERMISO], 'p.pep_tpe_id = t.tpe_id')
                ->joinLeft(['pe' => TBL_PERSONA], 'p.pep_prs_id = pe.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_materno', 'prs_apellido_paterno', 'prs_doi_numero', 'prs_email_3'])
                ->where('p.pep_id = ?', $idPermiso, FALSE);

            $sql->prepare();

            $rsPermiso = $sql->fetchRow();

            if ($rsPermiso !== FALSE) {
                $fechaInicio = new DateTime($rsPermiso['pep_fecha_inicio'] . ' ' . $rsPermiso['pep_hora_inicio']);
                $fechaFin = new DateTime($rsPermiso['pep_fecha_fin'] . ' ' . $rsPermiso['pep_hora_fin']);
                $fechaRegistro = new DateTime($rsPermiso['pep_fecha_registro'] . ' ' . $rsPermiso['pep_hora_registro']);

                $rsPermiso['pep_fecha_inicio_format'] = $fechaInicio->format('d/m/Y');
                $rsPermiso['pep_hora_inicio_format'] = $fechaInicio->format('H:i:s');
                $rsPermiso['pep_fecha_fin_format'] = $fechaFin->format('d/m/Y');
                $rsPermiso['pep_hora_fin_format'] = $fechaFin->format('H:i:s');
                $rsPermiso['pep_fecha_registro_format'] = $fechaRegistro->format('d/m/Y');
                $rsPermiso['pep_hora_registro_format'] = $fechaRegistro->format('H:i:s');

                $rsPermiso['pep_estado_format'] = $estados[$rsPermiso['pep_estado']];
            }

            return $rsPermiso;
        }

        return FALSE;
    }

    public function validarCruceFechasPermiso($fechaInicio = '', $fechaFin = '', $idPermiso = '')
    {
        if ($fechaInicio != '' && $fechaFin != '') {

            $fechaInicio = DateTime::createFromFormat('d/m/Y H:i', $fechaInicio);
            $fechaFin = DateTime::createFromFormat('d/m/Y H:i', $fechaFin);

            $sql = new Fw_Ds_Select();

            //fecha Inicio
            $sql->from(['p' => TBL_PERSONA_PERMISO])
                ->where('pep_fecha_inicio <= :fechaInicio', ['fechaInicio' => $fechaInicio->format('Y-m-d')], TRUE)
                ->where('pep_fecha_fin >= :fechaFin', ['fechaFin' => $fechaInicio->format('Y-m-d')], TRUE)
                ->where('pep_prs_id = :persona', ['persona' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE)
                ->where('pep_estado <= :estado', ['estado' => 2], TRUE);

            $sql->prepare();

            $rsDeFechaInicio = $sql->fetchRow();

            if ($rsDeFechaInicio !== FALSE) {
                return TRUE;
            }

            //fecha fin
            $sql->from(['p' => TBL_PERSONA_PERMISO])
                ->where('pep_fecha_inicio <= :fechaInicio', ['fechaInicio' => $fechaFin->format('Y-m-d')], TRUE)
                ->where('pep_fecha_fin >= :fechaFin', ['fechaFin' => $fechaFin->format('Y-m-d')], TRUE)
                ->where('pep_prs_id = :persona', ['persona' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE)
                ->where('pep_estado <= :estado', ['estado' => 2], TRUE);

            $sql->prepare();

            $rsDeFechaFin = $sql->fetchRow();

            if ($rsDeFechaFin !== FALSE) {
                return TRUE;
            }
        }

        return FALSE;
    }

    public function validarAccionPersonaPermiso($idPermiso = '')
    {
        if ($idPermiso != '') {
            $rsPersonaPermiso = $this->getRow(['pep_id' => $idPermiso]);

            if ($rsPersonaPermiso !== FALSE) {
                if ($rsPersonaPermiso['pep_estado'] == 1) {
                    $tblPersonaPersonaModulo = new Personas_Ds_PersonaPersonaModulo();
                    $listaItems = $tblPersonaPersonaModulo->getPersonasDependientesModulo($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], MOD_ASISTENCIA);

                    if (in_array($rsPersonaPermiso['pep_prs_id'], $listaItems)) {
                        return TRUE;
                    }
                }
            }
        }

        return FALSE;
    }

    public function validarVerPersonaPermiso($idPermiso = '')
    {
        if ($idPermiso != '') {
            $rsPersonaPermiso = $this->getRow(['pep_id' => $idPermiso]);

            if ($rsPersonaPermiso !== FALSE) {
                if ($rsPersonaPermiso['pep_prs_id'] == $_SESSION[FE_USER_SESSION]['__persona']['prs_id']) {
                    return TRUE;
                }
            }
        }

        return FALSE;
    }

    public function getPermisosPorRangoFecha($fechaInicio = '', $fechaFin = '')
    {
        if (is_object($fechaInicio) && is_object($fechaFin)) {
            $fechaInicio->sub(new DateInterval('P1M'));
            $fechaFin->add(new DateInterval('P1M'));

            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['pp' => TBL_PERSONA_PERMISO])
                ->joinLeft(['tp' => TBL_TIPO_PERMISO], 'pp.pep_tpe_id = tp.tpe_id')
                ->where('pp.pep_fecha_inicio >= :fechaInicio AND pp.pep_fecha_fin <= :fechaFin', ['fechaInicio' => $fechaInicio->format('Y-m-d'), 'fechaFin' => $fechaFin->format('Y-m-d')], TRUE)
                ->where('pp.pep_prs_id = :persona', ['persona' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE)
                ->where('pp.pep_estado = :estado', ['estado' => 2], TRUE);

            $sql->prepare();

            //echo $sql->query();
            //print_r($sql->debug());

            return $sql->fetchAll();
        }

        return [];
    }

    public function getPermisoFechaIdPersona($fecha = '', $idPersona = '')
    {
        if ($fecha != '' && $idPersona != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['p' => TBL_PERSONA_PERMISO])
                ->joinLeft(['t' => TBL_TIPO_PERMISO], 'p.pep_tpe_id = t.tpe_id')
                ->where('p.pep_prs_id = :prs_id', ['prs_id' => $idPersona], TRUE)
                ->where('p.pep_estado = :estado', ['estado' => 2], TRUE)
                ->where('p.pep_fecha_inicio <= :fecha1', ['fecha1' => $fecha], TRUE)
                ->where('p.pep_fecha_fin >= :fecha2', ['fecha2' => $fecha], TRUE);

            $sql->prepare();

            return $sql->fetchRow();
        }

        return FALSE;
    }
}
