<?php

class Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso extends Fw_Ds_Ds
{
    private $tableName = TBL_UELMP;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getPermisosUsuario($idUsuario, $params = '')
    {
        $listaCampos =    [
            'empresa'   => 'em.emp_id',
            'localidad' => 'lo.loc_id',
            'modulo'    => 'mo.mod_id',
            'permiso'   => 'uelmp.uelmp_permiso',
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
            ->from(array('uelmp' => $this->tableName))
            ->joinLeft(array('us' => TBL_USUARIO), 'uelmp.uelmp_usu_id = us.usu_id')
            ->joinLeft(array('em' => TBL_EMPRESA), 'uelmp.uelmp_emp_id = em.emp_id')
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'uelmp.uelmp_loc_id = lo.loc_id')
            ->joinLeft(array('mo' => TBL_MODULO), 'uelmp.uelmp_mod_id = mo.mod_id')
            ->where('uelmp.uelmp_usu_id = :idUsuario', array('idUsuario' => $idUsuario), true);

        $order = 'uelmp.uelmp_id DESC';

        if ($params != '' && is_array($params)) {
            if (is_object($params[0]->filter)) {
                if (count($params[0]->filter->filters) <= 2) {
                    $where = [];
                    $valWhere = [];

                    foreach ($params[0]->filter->filters as $key => $filter) {
                        if (count($filter->filters) == 2) {
                            $iWhere = [];
                            $iValWhere = [];

                            foreach ($filter->filters as $iKey => $iFilter) {
                                if ($iFilter->field == 'f_registro') {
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
                            if ($filter->field == 'f_registro') {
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
                                if ($iFilter->field == 'f_registro') {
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
                            if ($filter->field == 'f_registro') {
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

    public function getListaUsuarioModulosActivos($idUsuario, $idEmpresa, $idLocalidad)
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('um' => TBL_UELMP))
            ->joinInner(array('mo' => TBL_MODULO), 'mo.mod_id=um.uelmp_mod_id')
            ->joinInner(array('mop' => TBL_MODULO), 'mo.mod_padre_id=mop.mod_id')
            ->where('mop.mod_estado = :estado', array('estado' => 1), true)
            ->where('um.uelmp_usu_id = :usuario', array('usuario' => $idUsuario), true)
            ->where('um.uelmp_emp_id = :empresa', array('empresa' => $idEmpresa), true)
            ->where('um.uelmp_loc_id = :localidad', array('localidad' => $idLocalidad), true)
            ->group('mo.mod_padre_id');

        $sql->prepare();

        $rsModulos = $sql->fetchAll();

        if ($rsModulos !== false) {
            foreach ($rsModulos as $mKey => $mVal) {
                $rsModulos[$mKey]['submodulos'] = $this->getListaUsuarioSubmodulosActivos($idUsuario, $idEmpresa, $idLocalidad, $mVal['mod_id']);
            }
        }

        return $rsModulos;
    }

    public function getListaUsuarioSubmodulosActivos($idUsuario, $idEmpresa, $idLocalidad, $idModuloPadre)
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('um' => TBL_UELMP))
            ->joinInner(array('mo' => TBL_MODULO), 'mo.mod_id=um.uelmp_mod_id')
            ->where('mo.mod_estado = :estado', array('estado' => 1), true)
            ->where('um.uelmp_usu_id = :usuario', array('usuario' => $idUsuario), true)
            ->where('um.uelmp_emp_id = :empresa', array('empresa' => $idEmpresa), true)
            ->where('um.uelmp_loc_id = :localidad', array('localidad' => $idLocalidad), true)
            ->where('mo.mod_padre_id = :moduloPadre', array('moduloPadre' => $idModuloPadre), true);

        $sql->prepare();

        $rsModulos = $sql->fetchAll();

        return $rsModulos;
    }

    public function persimoModulo()
    {
        $keyModulo = bmgPrm(0);

        if ($keyModulo != '') {
            if ($keyModulo == 'main') {
                return true;
            } else {
                $keyModulo = bmgPrm(1);
                $rsModulo = (new Fw_Ds_Modulo())->getRow(['mod_key' => $keyModulo, 'mod_estado' => 1]);

                if ($rsModulo !== false) {
                    $rsUsuarioModulo = $this->getRow([
                        'uelmp_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'uelmp_emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
                        'uelmp_loc_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],
                        'uelmp_mod_id' => $rsModulo['mod_id'],
                    ]);

                    if ($rsUsuarioModulo !== false) {
                        return true;
                    }
                    return false;
                } else {
                    $keyModulo = bmgPrm(0);

                    $rsModulo = (new Fw_Ds_Modulo())->getRow(['mod_key' => $keyModulo, 'mod_estado' => 1]);

                    if ($rsModulo !== false) {
                        $rsUsuarioModulo = $this->getListaUsuarioModulosActivos($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']);

                        foreach ($rsUsuarioModulo as $value) {
                            if ($rsModulo['mod_id'] == $value['mod_id']) {
                                return true;
                            }
                        }

                        return false;
                    }
                    return false;
                }
            }
        }
        return true;
    }

    public function getTipoUsuario($idUsuario, $idEmpresa, $idLocalidad, $idModulo)
    {
    	
    	
        $rsTipoUsuario = $this->getRow([
            'uelmp_usu_id' => $idUsuario,
            'uelmp_emp_id' => $idEmpresa,
            'uelmp_loc_id' => $idLocalidad,
            'uelmp_mod_id' => $idModulo,
            'uelmp_estado' => 1,
        ]);
        

        if ($rsTipoUsuario !== FALSE) {
            return $rsTipoUsuario['uelmp_permiso'];
        }
    }
    
    public function getTipoUsuarioNuevo($idModulo)
    {
    	
        $rsTipoUsuario = $this->getRow([
            'uelmp_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],															//-- ID USUARIO DE LA SESION ACTUAL -- //
            'uelmp_emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],					//-- ID EMPRESA DE LA SESION ACTUAL -- //
            'uelmp_loc_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],	//-- ID LOCALIDAD DE LA SESION ACTUAL -- //
            'uelmp_mod_id' => $idModulo,
            'uelmp_estado' => 1,
        ]);
        

        if ($rsTipoUsuario !== FALSE) {
            return $rsTipoUsuario['uelmp_permiso'];
        }
    }
    
    public function getListadoUsuarioEmpresaLocalidadModuloPermiso($datos = ''){
    	
    	$listaCampos = [];
    	
    	$sql = new Fw_Ds_Select();
    	
    	$sql->select()
			->from(['_uelmp' => $this->tableName])
			->joinLeft(['_usu' => TBL_USUARIO], '_usu.usu_id = _uelmp.uelmp_usu_id', ['usu_id', 'usu_prs_id', 'usu_usuario', 'usu_estado'])
			->joinLeft(['_mod' => TBL_MODULO], '_mod.mod_id = _uelmp.uelmp_mod_id', ['mod_id', 'mod_nombre']);
		
		if($datos['entorno']){
			
			$sql->where('_uelmp.uelmp_emp_id = :empresa', ['empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true);
			$sql->where('_uelmp.uelmp_loc_id = :localidad', ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']], true);
		}
		
		if($datos['permiso']){
			
			$sql->where('_uelmp.uelmp_permiso = :permiso', ['permiso' => $datos['permiso']], true);
		}
		
		if($datos['modulo']){
			
			$sql->where('_uelmp.uelmp_mod_id = :modulo', ['modulo' => $datos['modulo']], true);
		}
			
		return $this->params('_uelmp.uelmp_id desc', $sql , json_decode($datos['params']) , $listaCampos);
			
	}
}
