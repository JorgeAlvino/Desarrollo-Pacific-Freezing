<?php

//Entidad de DB:Webapp Table: ws_usuario

class Usuarios_Ds_Usuario extends Fw_Ds_Ds
{
    private $tableName = TBL_USUARIO;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getUsuarioPersona($idUsuario = '')
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('us' => $this->tableName), array('usu_id', 'usu_usuario'))
            ->joinLeft(array('ps' => TBL_PERSONA), 'us.usu_prs_id = ps.prs_id', array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero', 'prs_codigo', 'prs_email_3', 'prs_foto_perfil'))
            ->joinLeft(array('pe' => TBL_PERSONA_EMPRESA), 'pe.phe_prs_id = ps.prs_id', array('phe_id'))
            ->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'pe.phe_emc_id = ec.emc_id', array('emc_cargo'))
            ->where('usu_id = ?', $idUsuario);

        $sql->prepare();

        return $sql->fetchRow();
    }

    public function getUsuariosPersonas($params = '')
    {
        $listaCampos =    [
            'usuario'               => 'us.usu_usuario',
            'documento_identidad'   => 'ps.prs_doi_numero',
            'nombres'               => 'ps.prs_nombres',
            'apellido_paterno'      => 'ps.prs_apellido_paterno',
            'apellido_materno'      => 'ps.prs_apellido_materno',
            'estado'                => 'us.usu_estado',
            'f_registro'            => 'us.usu_fecha_registro',
            'h_registro'            => 'us.usu_hora_registro',
            'empresas'              => 'ue.ue_emp_ids',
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
            ->from(array('us' => $this->tableName), array('usu_id', 'usu_usuario', 'usu_fecha_registro', 'usu_hora_registro', 'usu_estado'))
            ->joinLeft(array('ps' => TBL_PERSONA), 'us.usu_prs_id = ps.prs_id', array('prs_id', 'prs_doi_numero', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno'))
            ->joinLeft(array('ue' => VIEW_USUARIO_EMPRESA), 'us.usu_id = ue.ue_usu_id')
            ->where('usu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('usu_invisible = :invisible', array('invisible' => 0), TRUE);

        $order = 'us.usu_id DESC';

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

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function usuarioExiste($usuario = '')
    {
        if ($usuario != '') {
            return $this->rowExists(array('usu_usuario' => $usuario));
        }

        return FALSE;
    }

    public function usuarioPersonaExiste($idPersona = '')
    {
        if ($idPersona != '') {
            return $this->rowExists(array('usu_prs_id' => $idPersona));
        }

        return FALSE;
    }

    public function insertUsuario($datos = [])
    {
        if (is_array($datos) && count($datos) > 0) {
            $fechaRegistro = new DateTime();

            $datosInsert =    [
                'usu_usuario' => $datos['usuario'],
                //'usu_clave' => bmgEncrypt($datos['password']),
                'usu_clave_' => ftnEncrypt($datos['password']),
                'usu_prs_id' => $datos['idPersona'],
                'usu_estado' => 0,
                'usu_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                'usu_hora_registro' => $fechaRegistro->format('H:i:s')
            ];

            return $this->insert($datosInsert);
        }
    }

    public function usuarioActivo($usuario = '')
    {
        if ($usuario != '') {
            $rsUsuario = $this->getRow(array('usu_usuario' => $usuario));
            if ($rsUsuario !== FALSE) {
                if ($rsUsuario['usu_estado'] == 1) {
                    return TRUE;
                }
            }
        }

        return FALSE;
    }

    public function actualizarEstado($idUsuario = '', $estado = '')
    {
        if ($idUsuario != '' && $estado != '') {
            $this->update(array('usu_estado' => $estado), array('conditions' => 'usu_id = ?', 'bind' => array($idUsuario)));
        }
    }

    public function getUsuario($idUsuario = '')
    {
        $rsFormated = array();

        if ($idUsuario != '') {
            $rsUsuario = $this->getRow(array('usu_id' => $idUsuario));

            if ($rsUsuario !== FALSE) {
                $rsFormated = ['id' => $rsUsuario['usu_id'], 'usuario' => $rsUsuario['usu_usuario']];
            }
        }

        return $rsFormated;
    }

    public function updateClave($datos = [])
    {
        if (is_array($datos) && count($datos) > 0) {
            //$this->update(array('usu_clave' => bmgEncrypt($datos['clave'])), array('conditions' => 'usu_id = ?', 'bind' => array($datos['id'])));
            $this->update(array('usu_clave_' => ftnEncrypt($datos['clave'])), array('conditions' => 'usu_id = ?', 'bind' => array($datos['id'])));
        }
    }

    public function getIdPersonaByIdUsuario($idUsuario = '')
    {
        if ($idUsuario != '') {
            $rsUsuario = $this->getRow(array('usu_id' => $idUsuario));

            if ($rsUsuario !== FALSE) {
                return $rsUsuario['usu_prs_id'];
            }
        }

        return FALSE;
    }

    public function getListaUsuariosPersonasActivas($idUsuario = '')
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['us' => $this->tableName])
            ->joinLeft(['ps' => TBL_PERSONA], 'us.usu_prs_id = ps.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_foto_perfil', 'prs_email_3'])
            ->joinLeft(['ph' => TBL_PERSONA_EMPRESA], 'ph.phe_prs_id = ps.prs_id', ['phe_id', 'phe_estado', 'phe_invisible'])
            //->joinLeft(['ea' => TBL_EMPRESA_AREA], 'ph.phe_ema_id = ea.ema_id', ['ema_id', 'ema_area'])
            ->joinLeft(['ec' => TBL_EMPRESA_CARGO], 'ph.phe_emc_id = ec.emc_id', ['emc_id', 'emc_cargo'])
            ->where('usu_eliminado = :eliminado', ['eliminado' => 0], TRUE)
            ->where('usu_invisible = :invisible', ['invisible' => 0], TRUE)
            ->where('phe_estado = :phe_estado', ['phe_estado' => 1], TRUE)
            ->where('phe_principal = :phe_principal', ['phe_principal' => 1], TRUE);

        if ($idUsuario != '') {
            $sql->where('usu_id <> :id', ['id' => $idUsuario], TRUE);
        }

        $sql->prepare();
        $TotalRegistros = count($sql->fetchAll());

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    // Métodos para las conexiones ws

    public function getToken($idUsuario = '')
    {
        if ($idUsuario != '') {
            if (bmgLogged(FE_USER_SESSION)) {
                $token =    [
                    'key'        => $_SESSION[FE_USER_SESSION]['usu_session_key'],
                    'id'        => $_SESSION[FE_USER_SESSION]['usu_id'],
                    'usuario'    => $_SESSION[FE_USER_SESSION]['usu_usuario']
                ];

                $jtoken = json_encode($token);

                return ftnEncrypt($jtoken, APP_ENCRYPT_KEY_TOKEN);
            }
        }

        return FALSE;
    }

    public function getTokenRoot()
    {
        $token = ['key' => APP_KEY_ROOT, 'id' => 1, 'usuario' => 'root'];
        $jtoken = json_encode($token);

        return ftnEncrypt($jtoken, APP_ENCRYPT_KEY_TOKEN);
    }

    public function validateToken($token = '')
    {
        if ($token != '') {
            $jsn = ftnDecrypt($token, APP_ENCRYPT_KEY_TOKEN);
            $infoToken = json_decode($jsn);

            if (is_object($infoToken)) {
                if ($infoToken->id == 1) {
                    $datosConsulta = ['usu_id' => $infoToken->id, 'usu_usuario' => $infoToken->usuario];
                } else {
                    $datosConsulta = ['usu_id' => $infoToken->id, 'usu_usuario' => $infoToken->usuario, 'usu_session_key' => $infoToken->key];
                }

                if ($this->rowExists($datosConsulta)) {
                    return $infoToken->id;
                }
            }
        }

        return FALSE;
    }

    public function registerWsConexion($id = '', $fd = '', $token = '')
    {
        if ($id != '' && $fd != '' && $token != '') {
            $tblUsuarioWsConexion = new Usuarios_Ds_UsuarioWsConexion();

            $datos = ['uws_usu_id' => $id, 'uws_fd' => $fd, 'uws_token' => $token];

            $rowExists = $tblUsuarioWsConexion->rowExists(['uws_usu_id' => $id]);

            if ($rowExists) {

                $idWsConexion = $rowExists['uws_id'];
                $tblUsuarioWsConexion->update($datos, ['uws_usu_id' => $id]);
            } else {
                $idWsConexion = $tblUsuarioWsConexion->insert($datos);
            }



            return $idWsConexion;
        }

        return FALSE;
    }



    public function getUsuarioPersonaDependientes($idUsuario)
    {
        if ($idUsuario != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('us' => $this->tableName), array(
                    'usu_id_sup' => 'us.usu_id'
                ))
                ->joinInner(array('ppm' => TBL_PERSONA_PERSONA_MODULO), 'ppm.ppm_php_prs_id_sup = us.usu_prs_id', array(
                    'ppm_php_prs_id_dep'
                ))
                ->joinInner(array('pe' => TBL_PERSONA), 'pe.prs_id = ppm.ppm_php_prs_id_dep', array(
                    'prs_doi_numero',
                    'persona' => 'concat_ws(\' \', prs_nombres, prs_apellido_paterno, prs_apellido_materno)',
                ))
                ->joinInner(array('mo' => TBL_MODULO), 'mo.mod_id = ppm.ppm_mod_id', array(
                    'modulos' => 'group_concat(mo.mod_nombre order by mo.mod_nombre asc separator \', \')'
                ))
                ->joinInner(array('usd' => TBL_USUARIO), 'usd.usu_prs_id = ppm.ppm_php_prs_id_dep', array(
                    'usu_id',
                    'usu_usuario',
                    'usu_estado'
                ))
                ->where('us.usu_id = :idUsuario', array('idUsuario' => $idUsuario), true)
                ->group('ppm.ppm_php_prs_id_dep');

            $sql->order('persona asc');

            $sql->prepare();

            $rsRegistros = $sql->fetchAll();

            return ['rs' => $rsRegistros, 'total' => count($rsRegistros)];
        }

        return array();
    }
}
