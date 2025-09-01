<?php

//Entidad de DB:Webapp Table:ws_persona

class Personas_Ds_Persona extends Fw_Ds_Ds
{
    private $tableName = TBL_PERSONA;
    private $tableId = 'prs_id';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId];
    }

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function insertar($post = [])
    {
        if (count($post) > 0) {
            $fechaRegistro = new DateTime();

            $codigoUnico = $this->generarCodigoUnicoPersona();

            $datos = array(
                'prs_nombres' => $post['NP_iptNombre'],
                'prs_apellido_paterno' => $post['NP_iptApellidoPaterno'],
                'prs_apellido_materno' => $post['NP_iptApellidoMaterno'],
                'prs_doi_id' => $post['NP_iptTipoDocumento'],
                'prs_doi_numero' => $post['NP_iptNroDocumento'],
                'prs_gro_id' => $post['NP_iptGenero'],
                //'prs_fecha_nacimiento' => $post['NP_iptFechaNacimiento'],											 
                'prs_stc_id' => $post['NP_iptEstadoCivil'],
                'prs_estado' => 0,
                'prs_fecha_registro' => $fechaRegistro->format('Y-m-d'),
                'prs_hora_registro' => $fechaRegistro->format('H:i:s'),
                'prs_usu_id_creador' => $_SESSION[FE_USER_SESSION]['usu_id'],
                'prs_codigo_unico' => $codigoUnico
            );

            if ($_POST['NP_iptFechaNacimiento'] != '') {
                $fechaNacimiento = DateTime::createFromFormat('d/m/Y', $post['NP_iptFechaNacimiento']);

                $datos['prs_fecha_nacimiento'] = $fechaNacimiento->format('Y-m-d');
            }

            if ($_POST['NP_iptEmailTrabajo'] != '') {
                $datos['prs_email_3'] = $post['NP_iptEmailTrabajo'];
            }

            return $this->insert($datos);
        }

        return FALSE;
    }

    public function actualizar($post = [])
    {
        if (count($post) > 0) {
            $fechaNacimiento = DateTime::createFromFormat('d/m/Y', $post['NP_iptFechaNacimiento']);

            $datos = array(
                'prs_nombres' => $post['NP_iptNombre'],
                'prs_apellido_paterno' => $post['NP_iptApellidoPaterno'],
                'prs_apellido_materno' => $post['NP_iptApellidoMaterno'],
                'prs_doi_id' => $post['NP_iptTipoDocumento'],
                'prs_doi_numero' => $post['NP_iptNroDocumento'],
                'prs_gro_id' => $post['NP_iptGenero'],
                //'prs_fecha_nacimiento' => $post['NP_iptFechaNacimiento'],											 
                'prs_stc_id' => $post['NP_iptEstadoCivil']
            );

            if ($_POST['NP_iptFechaNacimiento'] != '') {
                $fechaNacimiento = DateTime::createFromFormat('d/m/Y', $post['NP_iptFechaNacimiento']);

                $datos['prs_fecha_nacimiento'] = $fechaNacimiento->format('Y-m-d');
            }

            if ($_POST['NP_iptEmailTrabajo'] != '') {
                $datos['prs_email_3'] = $post['NP_iptEmailTrabajo'];
            }

            return $this->update($datos, array('conditions' => 'prs_id = ?', 'bind' => array($post['NP_iptIdPersona'])));
        }
    }

    public function actualizarEstado($idPersona = '', $estado = '')
    {
        if ($idPersona != '' && $estado != '') {
            $this->update(array('prs_estado' => $estado), array('conditions' => 'prs_id = ?', 'bind' => array($idPersona)));
        }
    }

    public function eliminar($idPersona = '')
    {
        if ($idPersona != '') {
            $this->update(array('prs_invisible' => 1), array('conditions' => 'prs_id = ?', 'bind' => array($idPersona)));
        }
    }

    public function getPersona()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from($this->tableName)
            ->where('prs_id = ?', $_SESSION[FE_USER_SESSION]['usu_prs_id']);

        $sql->prepare();

        return $sql->fetchRow();
    }

    public function setConfigPersona()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from($this->tableName)
            ->where('prs_id = ?', $_SESSION[FE_USER_SESSION]['usu_prs_id']);

        $sql->prepare();

        $rsPersona = $sql->fetchRow();

        if ($rsPersona !== FALSE) {
            $_SESSION[FE_USER_SESSION]['__persona'] = $rsPersona;
        }
    }

    public function getDatosPersonaById($idPersona = '')
    {
        if ($idPersona != '') {
            $rsPersona = $this->getRow(array('prs_id' => $idPersona));

            return $rsPersona;
        }

        return false;
    }

    public function getPersonaById($idPersona = '', $idLocalidad = '')
    {
        if ($idPersona != '') {

            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('ps' => TBL_PERSONA))
                ->joinLeft(array('pl' => TBL_PERSONA_LOCALIDAD), 'ps.prs_id = pl.prl_prs_id')
                ->where('ps.prs_id = ?', $idPersona);

            /*if($_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'] != '')
				{
					$sql->where('pl.prl_loc_id = ?', $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']);
				}*/

            if ($idLocalidad != '') {
                $sql->where('pl.prl_loc_id = ?', $idLocalidad);
            }

            $sql->prepare();

            $rsPersona = $this->getRow(array('prs_id' => $idPersona));
            //$rsPersona = $sql->fetchRow();

            $rsPersonaFormated = false;

            if ($rsPersona) {
                if ($idLocalidad != '') {
                    $rsPersonaFormated = array(
                        'prs_nombres' => ucwords(mb_strtolower($rsPersona['prs_nombres'])),
                        'prs_apellido_paterno' => ucwords(mb_strtolower($rsPersona['prs_apellido_paterno'])),
                        'prs_apellido_materno' => ucwords(mb_strtolower($rsPersona['prs_apellido_materno'])),
                        'prs_doi_numero' => $rsPersona['prs_doi_numero'],
                        'prs_estado' => $rsPersona['prl_estado'],
                        'prs_situacion' => $rsPersona['prl_situacion']
                    );
                } else {
                    $rsPersonaFormated = array(
                        'prs_nombres' => ucwords(mb_strtolower($rsPersona['prs_nombres'])),
                        'prs_apellido_paterno' => ucwords(mb_strtolower($rsPersona['prs_apellido_paterno'])),
                        'prs_apellido_materno' => ucwords(mb_strtolower($rsPersona['prs_apellido_materno'])),
                        'prs_doi_numero' => $rsPersona['prs_doi_numero'],
                        'prs_estado' => $rsPersona['prs_estado'],
                        'prs_situacion' => $rsPersona['prs_situacion']
                    );
                }
            }

            return $rsPersonaFormated;
        }

        return false;
    }

    public function getPersonaDatosGeneral($datoValor = [])
    {
        $rsFormated = array();

        if (is_array($datoValor)) {
            $sql = new Fw_Ds_Select();

            $nuevoDatoValor = array();

            $sql->select()
                ->from(array('p' => $this->tableName))
                ->joinLeft(array('ps' => TBL_PERSONA_ESTADO_CIVIL), 'p.prs_stc_id = ps.stc_id', array('stc_nombre'))
                ->joinLeft(array('pg' => TBL_PERSONA_GENERO), 'p.prs_gro_id = pg.gro_id', array('gro_nombre'))
                ->joinLeft(array('td' => TBL_TIPO_DOCUMENTO_IDENTIDAD), 'p.prs_doi_id = td.tdi_id', array('tdi_nombre'));

            if (key($datoValor) == 'id') {
                //$nuevoDatoValor = array('prs_id' => $datoValor[key($datoValor)]);
                $sql->where('prs_id = ?', $datoValor[key($datoValor)]);
            }
            //echo $sql->query();
            $sql->prepare();

            $rsPersona = $sql->fetchRow();

            if ($rsPersona) {
                $fechaNacimiento = new DateTime($rsPersona['prs_fecha_nacimiento']);

                $rsFormated = array(
                    'id' => $rsPersona['prs_id'],
                    'codigo' => $rsPersona['prs_codigo'],
                    'nombres' => ucwords(mb_strtolower($rsPersona['prs_nombres'])),
                    'apellido_paterno' => ucwords(mb_strtolower($rsPersona['prs_apellido_paterno'])),
                    'apellido_materno' => ucwords(mb_strtolower($rsPersona['prs_apellido_materno'])),
                    'genero' => ucwords(mb_strtolower($rsPersona['gro_nombre'])),
                    'tipo_di' => ucwords(mb_strtolower($rsPersona['tdi_nombre'])),
                    'nro_di' => $rsPersona['prs_doi_numero'],
                    'estado_civil' => ucwords(mb_strtolower($rsPersona['stc_nombre'])),
                    'fecha_nacimiento' => $fechaNacimiento->format('d/m/Y'),
                    'foto_perfil' => $rsPersona['prs_foto_perfil']
                );
            }
        }

        return $rsFormated;
    }

    public function getPersonas($valor = '')
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('p' => $this->tableName), array('prs_id', 'prs_codigo', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero', 'prs_foto_perfil'))
            ->where('prs_estado = :estado', array('estado' => 1), TRUE)
            ->where('prs_invisible = :invisible', array('invisible' => 0), TRUE);

        if ($valor != '') {
            $sql->where("CONCAT_WS(' ',prs_nombres,prs_apellido_paterno,prs_apellido_materno,prs_doi_numero) LIKE :valor", array('valor' => '%' . $valor . '%'), TRUE);
        }
        //echo $sql->query();
        $sql->prepare();

        $rsPersonas = $sql->fetchall();

        $rsFormated = array();

        if ($rsPersonas !== FALSE) {
            foreach ($rsPersonas as $item) {
                if ($item['prs_foto_perfil'] == 1) {
                    $foto_perfil_xs = 'background: url(/svc/img/x40/fotoperfil_foto-' . $item['prs_id'] . '.png) center center;';
                    $foto_perfil_sm = 'background: url(/svc/img/x80/fotoperfil_foto-' . $item['prs_id'] . '.png) center center;';
                    $foto_perfil_md = 'background: url(/svc/img/x120/fotoperfil_foto-' . $item['prs_id'] . '.png) center center;';
                    $foto_perfil_lg = 'background: url(/svc/img/x160/fotoperfil_foto-' . $item['prs_id'] . '.png) center center;';
                    /*$foto_perfil_xs = '/svc/img/x40/fotoperfil_foto-'.$item['prs_id'].'.png';
						$foto_perfil_sm = '/svc/img/x80/fotoperfil_foto-'.$item['prs_id'].'.png';
						$foto_perfil_md = '/svc/img/x120/fotoperfil_foto-'.$item['prs_id'].'.png';
						$foto_perfil_lg = '/svc/img/x160/fotoperfil_foto-'.$item['prs_id'].'.png';*/
                    $foto_perfil_icon = '';
                } else {
                    /*$foto_perfil_xs = '<i class="material-icons mdl-list__item-avatar">person</i></span>';
						$foto_perfil_sm = '<i class="material-icons mdl-list__item-avatar">person</i></span>';
						$foto_perfil_md = '<i class="material-icons mdl-list__item-avatar">person</i></span>';
						$foto_perfil_lg = '<i class="material-icons mdl-list__item-avatar">person</i></span>';*/
                    $foto_perfil_xs = '';
                    $foto_perfil_sm = '';
                    $foto_perfil_md = '';
                    $foto_perfil_lg = '';
                    $foto_perfil_icon = 'person';
                }

                $rsFormated[] = array(
                    'id' => $item['prs_id'],
                    'codigo' => $item['prs_codigo'],
                    'dni' => $item['prs_doi_numero'],
                    'nombre' => ucwords(mb_strtolower($item['prs_nombres'])) . ' ' . ucwords(mb_strtolower($item['prs_apellido_paterno'])) . ' ' . ucwords(mb_strtolower($item['prs_apellido_materno'])),
                    'a_paterno' => $item['prs_apellido_paterno'],
                    'a_materno' => $item['prs_apellido_materno'],
                    'foto_perfil_xs' => $foto_perfil_xs,
                    'foto_perfil_sm' => $foto_perfil_sm,
                    'foto_perfil_md' => $foto_perfil_md,
                    'foto_perfil_lg' => $foto_perfil_lg,
                    'foto_perfil_icon' => $foto_perfil_icon,
                );
            }
        }

        return $rsFormated;
    }

    public function getListaPersonas($idEmpresa = '')
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('p' => $this->tableName))
            ->where('prs_invisible = ?', 0);

        $sql->prepare();

        $rsPersonas = $sql->fetchall();

        $rsFormated = array();

        if ($rsPersonas !== FALSE) {
            return $rsPersonas;
        }

        return $rsFormated;
    }

    public function getListaPersonasPaginador($params = '')
    {
        $listaCampos = [
            'nombres'               => 'p.prs_nombres',
            'apellido_paterno'      => 'p.prs_apellido_paterno',
            'apellido_materno'      => 'p.prs_apellido_materno',
            'estado'                => 'p.prs_estado',
            'documento_identidad'   => 'p.prs_doi_numero',
            'h_registro'            => 'p.prs_fecha_nacimiento',
            'f_registro'            => 'p.prs_fecha_registro',
            'empresa'               => 'em.emp_id',
            'localidad'             => 'lo.loc_id',
            'cargo'                 => 'ca.emc_id',
            'tipo_personal'         => 'er.etr_id'
        ];

        $listaOperadores =    [
            'eq'             => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'            => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'         => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'      => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'             => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'            => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'             => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'            => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'     => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'       => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'       => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain' => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'        => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'     => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];

        $sql = new Fw_Ds_Select();

        /*
            select * from ws_persona as p
            left join ws_persona_ws_empresa as pe on p.prs_id = pe.phe_prs_id
            left join ws_empresa as em on pe.phe_emp_id = em.emp_id
            left join ws_persona_ws_localidad as pl on p.prs_id = pl.prl_prs_id
            left join ws_localidad as lo on lo.loc_id = pl.prl_loc_id
            left join ws_empresa_tipo_trabajador as er on pe.phe_etr_id = er.etr_id
            left join ws_empresa_cargo as ca on pe.phe_emc_id = ca.emc_id
            where p.prs_invisible=0 and pe.phe_principal=1 and pl.prl_estado=1 and pe.phe_emp_id=$idEmpresa and lo.loc_id=$idLocalidad and phe_estado=1
        */
        $sql->select()
            ->from(array('p' => $this->tableName))
            ->joinLeft(['pe' => TBL_PERSONA_EMPRESA], 'p.prs_id = pe.phe_prs_id', ['phe_etr_id'])
            ->joinLeft(['em' => TBL_EMPRESA], 'pe.phe_emp_id = em.emp_id', ['emp_id', 'emp_nombre', 'emp_razon_social', 'emp_abreviatura'])
            ->joinLeft(['pl' => TBL_PERSONA_LOCALIDAD], 'p.prs_id = pl.prl_prs_id', ['prl_id'])
            ->joinLeft(['lo' => TBL_LOCALIDAD], 'lo.loc_id = pl.prl_loc_id', ['loc_id', 'loc_nombre'])
            ->joinLeft(['er' => TBL_EMPRESA_TIPO_TRABAJADOR], 'pe.phe_etr_id = er.etr_id', ['etr_id', 'etr_descripcion'])
            ->joinLeft(['ca' => TBL_EMPRESA_CARGO], 'pe.phe_emc_id = ca.emc_id', ['emc_id', 'emc_cargo'])
            ->where('p.prs_invisible = :invisible', array('invisible' => 0), TRUE)
            ->where('pe.phe_principal = :principal', ['principal' => 1], TRUE)
            ->where('pe.phe_estado = :activo', ['activo' => 1], TRUE)
            ->where("pl.prl_estado = :estado", ["estado" => 1], TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('pe.phe_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('lo.loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'p.prs_id DESC';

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

        if ($params != '' && is_array($params)) {
            if (is_object($params[0])) {
                $sql->limit($params[0]->skip, $params[0]->pageSize);
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function existeDni($dni = '')
    {
        if ($dni != '') {
            return $this->rowExists(array('prs_doi_numero' => $dni));
        }

        return FALSE;
    }

    public function getPersonaOrganizacionAreaCargo($idPersona = '')
    {
        if ($idPersona != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('pe' => TBL_PERSONA), array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero', 'prs_foto_perfil'))
                ->joinLeft(array('us' => TBL_USUARIO), 'pe.prs_id = us.usu_prs_id', array('usu_id'))
                ->where('prs_id = ?', $idPersona);

            $sql->prepare();

            $rsPersona = $sql->fetchRow();

            if ($rsPersona !== FALSE) {

                $sql->select()
                    ->from(array('pe' => TBL_PERSONA_EMPRESA), array('phe_emc_id'))
                    ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pe.phe_ema_id = ea.ema_id', array('ema_area'))
                    ->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'pe.phe_emc_id = ec.emc_id', array('emc_cargo'))
                    ->where('phe_prs_id = ?', $rsPersona['prs_id'])
                    ->where('phe_principal = ?', 1);

                $sql->prepare();

                $rsCargo = $sql->fetchRow();

                if ($rsCargo === FALSE) {
                    $rsCargo = array();
                }
            }

            return array_merge($rsPersona, $rsCargo);
        }
    }

    public function getPersonaOrganizacionCargo($idPersona = '')
    {
        if ($idPersona != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('pe' => TBL_PERSONA), array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno'))
                ->where('prs_id = ?', $idPersona);

            $sql->prepare();

            $rsPersona = $sql->fetchRow();

            if ($rsPersona !== FALSE) {
                $sql->select()
                    ->from(array('po' => TBL_PERSONA_EMPRESA_ORGANIZACION), array('peo_id'))
                    ->joinLeft(array('eo' => TBL_EMPRESA_ORGANIZACION), 'po.peo_emo_id = eo.emo_id', array('emo_organizacion'))
                    ->where('po.peo_prs_id = ?', $rsPersona['prs_id'])
                    ->where('po.peo_principal = ?', 1);

                $sql->prepare();

                $rsOrganizacion = $sql->fetchRow();

                if ($rsOrganizacion === FALSE) {
                    $rsOrganizacion = array();
                }

                $sql->select()
                    ->from(array('pe' => TBL_PERSONA_EMPRESA), array('phe_emc_id'))
                    ->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'pe.phe_emc_id = ec.emc_id', array('emc_cargo'))
                    ->where('phe_prs_id = ?', $rsPersona['prs_id'])
                    ->where('phe_principal = ?', 1);

                $sql->prepare();

                $rsCargo = $sql->fetchRow();

                if ($rsCargo === FALSE) {
                    $rsCargo = array();
                }
            }

            return array_merge($rsPersona, $rsOrganizacion, $rsCargo);
        }
    }

    public function generarFotoCheck($idPersona = '')
    {
        if ($idPersona != '') {
            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

            $rsPersona = $this->getRow(['prs_id' => $idPersona]);
            $rsEmpresaPrincipal = $tblPersonaEmpresa->getEmpresaPrincipal($idPersona);

            if ($rsPersona !== FALSE) {
                $imagine = new Imagine\Gd\Imagine();
                $palette = new Imagine\Image\Palette\RGB();
                $size = new Imagine\Image\Box(325, 204);

                $color = $palette->color('#FFF', 100);
                $image = $imagine->create($size, $color);

                $image->draw()->polygon(
                    [
                        new Imagine\Image\Point(113, 0),
                        new Imagine\Image\Point(325, 0),
                        new Imagine\Image\Point(325, 204),
                        new Imagine\Image\Point(113, 204)
                    ],
                    //$image->palette()->color('#f9f9f9'),
                    $image->palette()->color('#ffffff'),
                    true
                );

                if ($rsEmpresaPrincipal !== FALSE) {
                    $logo = $imagine->open(DATA_DIR . DS . 'img' . DS . 'empresa_logo' . DS . $rsEmpresaPrincipal['id'] . '.png');

                    $sizeLogo = $logo->getSize();

                    $newLogoHeight = ceil((105 * $sizeLogo->getHeight()) / $sizeLogo->getWidth());

                    $logo->resize(new Imagine\Image\Box(105, $newLogoHeight), Imagine\Image\ImageInterface::FILTER_UNDEFINED);

                    $image->paste($logo, new Imagine\Image\Point(3, (102 - ceil($newLogoHeight / 2))));
                }

                $image->draw()->text(
                    "Apellidos",
                    new Imagine\Gd\Font(DATA_DIR . DS . 'fonts' . DS . 'pt_sans' . DS . 'PT_Sans-Web-Bold.ttf', 7, $image->palette()->color('#1972ae')),
                    new Imagine\Image\Point(200, 23)
                    //new Imagine\Image\Point(219, 34)
                );

                $image->draw()->text(
                    "Nombres",
                    new Imagine\Gd\Font(DATA_DIR . DS . 'fonts' . DS . 'pt_sans' . DS . 'PT_Sans-Web-Bold.ttf', 7, $image->palette()->color('#1972ae')),
                    new Imagine\Image\Point(201, 67)
                    //new Imagine\Image\Point(219, 34)
                );

                $image->draw()->text(
                    "DNI",
                    new Imagine\Gd\Font(DATA_DIR . DS . 'fonts' . DS . 'pt_sans' . DS . 'PT_Sans-Web-Bold.ttf', 7, $image->palette()->color('#1972ae')),
                    new Imagine\Image\Point(211, 108)
                    //new Imagine\Image\Point(219, 34)
                );


                //Datos del personal

                $personaApellidos = trim($rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno']);

                if (strlen($personaApellidos) > 18) {
                    $personaApellidos = trim($rsPersona['prs_apellido_paterno']);

                    if ($rsPersona['prs_apellido_materno'] != '') {
                        $personaApellidos .= ' ' . $rsPersona['prs_apellido_materno']{
                            0} . '.';
                    }
                }

                $xPosicionPersonaApellidos = 218 - ceil((strlen($personaApellidos) * 10) / 2);

                // caracter 10px
                $image->draw()->text(
                    mb_strtoupper($personaApellidos, 'UTF-8'),
                    new Imagine\Gd\Font(DATA_DIR . DS . 'fonts' . DS . 'pt_sans' . DS . 'PT_Sans-Web-Regular.ttf', 14, $image->palette()->color('#000')),
                    new Imagine\Image\Point($xPosicionPersonaApellidos, 38)
                    //new Imagine\Image\Point(219, 34)
                );

                $personaNombres = trim($rsPersona['prs_nombres']);

                if (strlen($personaNombres) > 18) {
                    $arrayPersonaNombre = bmgEliminarArticulos(strtolower($personaNombres));

                    $personaNombres = mb_strtoupper($arrayPersonaNombre[0], 'UTF-8');

                    if ($arrayPersonaNombre[1] != '') {
                        $personaNombres .= ' ' . mb_strtoupper($arrayPersonaNombre[1]{
                            0}, 'UTF-8') . '.';
                    }
                }

                $xPosicionPersonaNombres = 218 - ceil((strlen($personaNombres) * 8) / 2);

                //caracter 8px
                $image->draw()->text(
                    mb_strtoupper($personaNombres, 'UTF-8'),
                    new Imagine\Gd\Font(DATA_DIR . DS . 'fonts' . DS . 'pt_sans' . DS . 'PT_Sans-Web-Regular.ttf', 12, $image->palette()->color('#000')),
                    new Imagine\Image\Point($xPosicionPersonaNombres, 82)
                    //new Imagine\Image\Point(218, 34)
                );

                $xPersonaDni = 218 - ceil((strlen($rsPersona['prs_doi_numero']) * 7) / 2);

                //caracter 7px
                $image->draw()->text(
                    $rsPersona['prs_doi_numero'],
                    new Imagine\Gd\Font(DATA_DIR . DS . 'fonts' . DS . 'pt_sans' . DS . 'PT_Sans-Web-Regular.ttf', 10, $image->palette()->color('#000')),
                    new Imagine\Image\Point($xPersonaDni, 122)
                    //new Imagine\Image\Point(218, 34)
                );

                $xPersonaBarCode = 218 - ceil((strlen($rsPersona['prs_codigo_unico']) * 9) / 2);

                //caracter 11px
                $image->draw()->text(
                    $rsPersona['prs_codigo_unico'],
                    new Imagine\Gd\Font(DATA_DIR . DS . 'fonts' . DS . 'code_128' . DS . 'code128.ttf', 24, $image->palette()->color('#000')),
                    new Imagine\Image\Point($xPersonaBarCode, 150)
                    //new Imagine\Image\Point(218, 34)
                );

                $image->save(DATA_DIR . DS . 'img' . DS . 'fotocheck' . DS . 'fc-' . $rsPersona['prs_id'] . '.png');
            }
        }
    }

    public function generarFotoCheckHtml($idPersona = '')
    {
        $html = '';

        if ($idPersona != '') {
            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();

            $rsPersona = $this->getRow(['prs_id' => $idPersona]);

            if ($rsPersona !== FALSE) {

                $rsEmpresaPrincipal = $tblPersonaEmpresa->getEmpresaPrincipal($idPersona);

                $personaApellidos = trim($rsPersona['prs_apellido_paterno'] . ' ' . $rsPersona['prs_apellido_materno']);

                if (strlen($personaApellidos) > 18) {
                    $personaApellidos = trim($rsPersona['prs_apellido_paterno']);

                    if ($rsPersona['prs_apellido_materno'] != '') {
                        $personaApellidos .= ' ' . $rsPersona['prs_apellido_materno']{
                            0} . '.';
                    }
                }

                $personaNombres = trim($rsPersona['prs_nombres']);

                if (strlen($personaNombres) > 18) {
                    $arrayPersonaNombre = bmgEliminarArticulos(strtolower($personaNombres));

                    $personaNombres = mb_strtoupper($arrayPersonaNombre[0], 'UTF-8');

                    if ($arrayPersonaNombre[1] != '') {
                        $personaNombres .= ' ' . mb_strtoupper($arrayPersonaNombre[1]{
                            0}, 'UTF-8') . '.';
                    }
                }

                $generator = new Picqer\Barcode\BarcodeGeneratorSVG();

                $barcode = $generator->getBarcode($rsPersona['prs_codigo_unico'], $generator::TYPE_CODE_128, 0.76, 45);
                //$barcode = $generator->getBarcode($rsPersona['prs_codigo_unico'], $generator::TYPE_CODE_128, 1, 35);

                $html = '<div class="cnt-FT">										
                            <div class="cnt-logo"><img src="/fotocheck/empresas/' . $rsEmpresaPrincipal['id'] . '.png" width="105" class="emp' . $rsEmpresaPrincipal['id'] . '"></div>
                            <div class="cnt-info">
                                <p class="lblApl">Apellidos</p>
                                <p class="infApl">' . mb_strtoupper($personaApellidos) . '</p>
                                <p class="lblNmb">Nombres</p>
                                <p class="infNmb">' . mb_strtoupper($personaNombres) . '</p>
                                <p class="lblDni">DNI</p>
                                <p class="infDni">' . mb_strtoupper($rsPersona['prs_doi_numero']) . '</p>
                                <p class="codeBar">' . $barcode . '</p>
                            </div>
                        </div>';
            }
        }

        return $html;
    }

    public function generarCodigoUnicoPersona()
    {
        $longitud = 20; //cambiado de 20 //cambiado de 10 se retorno a 20

        $codigoUnico = bmgRandomString($longitud);

        $noEsUnico = true;

        while ($noEsUnico) {
            $rsPersona = $this->rowExists(['prs_codigo_unico' => $codigoUnico]);

            if ($rsPersona) {
                $codigoUnico = bmgRandomString($longitud);
            } else {
                $noEsUnico = false;
            }
        }

        return $codigoUnico;
    }

    public function getPersonaUsuario($idPersona = '')
    {
        if ($idPersona != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['ps' => TBL_PERSONA], ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno'])
                ->joinLeft(['us' => TBL_USUARIO], 'ps.prs_id = us.usu_prs_id', ['usu_id', 'usu_usuario'])
                ->where('ps.prs_id = ?', $idPersona);

            $sql->prepare();

            return $sql->fetchRow();
        }
    }

    //funciones para Asistencia

    public function getPersonaIdToDni($valor = '', $tipo = 1, $valorValidacion = '') // $tipo = 1: DNI y 2: ID 
    {
        if ($valor != '') {
            if ($tipo == 1) {
                /*$valorValidacion = Fw_Ds_Registry::getCampoValidacionAsistenciaEmpleado();

					if($valorValidacion == 'CODIGO')
					{
						$campoNombre = 'prs_codigo_unico';
					}
					else
					{
						$campoNombre = 'prs_doi_numero';
					}*/

                if ($valorValidacion != '') {
                    if ($valorValidacion == 'CODIGO') {
                        $campoNombre = 'prs_codigo_unico';
                    } else {
                        $campoNombre = 'prs_doi_numero';
                    }
                } else {
                    if (strlen($valor) == 20) {
                        $campoNombre = 'prs_codigo_unico';
                    } else {
                        $campoNombre = 'prs_doi_numero';
                    }
                }
            } else {
                $campoNombre = 'prs_id';
            }

            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['pe' => TBL_PERSONA])
                ->where('prs_invisible = ?', 0)
                ->where($campoNombre . ' = ?', $valor);

            $sql->prepare();

            $rsPersona = $sql->fetchRow();

            //$rsPersona = $this->getRow([$campoNombre => $valor]);

            if ($rsPersona !== FALSE) {
                if ($rsPersona['prs_estado'] == 1) {
                    $estado = 'Activo';
                    $estadoClass = 'mdl-bg-color-activo-_ext';
                } elseif ($rsPersona['prs_estado'] == 2) {
                    $estado = 'Bloqueado';
                    $estadoClass = 'mdl-bg-color-baja-_ext';
                } else {
                    $estado = 'Inactivo';
                    $estadoClass = 'mdl-bg-color-inactivo-_ext';
                }

                if ($rsPersona['prs_foto_perfil'] == 1) {
                    $htmlImgFotoPerfil = '<img src="' . PRINCIPAL_WEB_ROOT . '/svc/img/x260/fotoperfil_foto-' . $rsPersona['prs_id'] . '.png" alt="" style="width: 100%; height: auto;" />';
                } else {
                    $htmlImgFotoPerfil = 'person';
                }

                $datosPersona = [
                    'persona_id' => $rsPersona['prs_id'],
                    'persona_codigo' => $rsPersona['prs_codigo_unico'],
                    'persona_nombre' => $rsPersona['prs_nombres'],
                    'persona_apellido_paterno' => $rsPersona['prs_apellido_paterno'],
                    'persona_apellido_materno' => $rsPersona['prs_apellido_materno'],
                    'persona_dni' => $rsPersona['prs_doi_numero'],
                    'persona_estado' => $rsPersona['prs_estado'],
                    'persona_estado_texto' => $estado,
                    'persona_estado_class' => $estadoClass,
                    'persona_foto' => $rsPersona['prs_foto_perfil'],
                    'persona_ingreso' => $rsPersona['prs_ingreso'],
                    'persona_html_img_foto_perfil' => $htmlImgFotoPerfil
                ];

                $sql = new Fw_Ds_Select();

                $sql->select()
                    ->from(array('pe' => TBL_PERSONA_EMPRESA), array('phe_emc_id'))
                    ->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'pe.phe_emc_id = ec.emc_id', array('emc_cargo'))
                    ->joinLeft(array('et' => TBL_EMPRESA_TIPO_TRABAJADOR), 'pe.phe_etr_id = et.etr_id', array('etr_id', 'etr_codigo', 'etr_descripcion'))
                    ->joinLeft(array('pl' => TBL_PERSONA_LOCALIDAD), 'pe.phe_prs_id = pl.prl_prs_id', array('prl_estado', 'prl_situacion', 'prl_presente', 'prl_loc_id', 'prl_db_origen'))
                    ->where('phe_prs_id = ?', $rsPersona['prs_id'])
                    ->where('phe_principal = ?', 1);

                $sql->prepare();
                //echo $sql->query();

                $rsCargoTipoTrabajador = $sql->fetchRow();

                if ($rsCargoTipoTrabajador !== FALSE) {
                    $datosPersona['persona_cargo'] = $rsCargoTipoTrabajador['emc_cargo'];
                    $datosPersona['persona_tipo_trabajador_id'] = $rsCargoTipoTrabajador['etr_id'];
                    $datosPersona['persona_tipo_trabajador'] = $rsCargoTipoTrabajador['etr_descripcion'];
                }

                return $datosPersona;
            }
        }

        return FALSE;
    }

    public function asignarIngresado($idPersona = '')
    {
        if ($idPersona != '') {
            $datosPersona = ['prs_ingreso' => 1];

            return $this->update($datosPersona, ['conditions' => 'prs_id = ?', 'bind' => [$idPersona]]);
        }
    }

    public function asignarSalida($idPersona = '')
    {
        if ($idPersona != '') {
            $datosPersona = ['prs_ingreso' => 0];

            return $this->update($datosPersona, ['conditions' => 'prs_id = ?', 'bind' => [$idPersona]]);
        }
    }


    /* Funcion de Listado Generico */

    public function Listado($datos, $q){

        $listaCampos = [
            'prs_nombre_completo' => 'CONCAT_WS(" ", _p.prs_nombres, _p.prs_apellido_paterno, _p.prs_apellido_materno)'
        ];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_p' => $this->tableName], ['prs_id', 'prs_nombre_completo' => 'CONCAT_WS(" ", _p.prs_nombres, _p.prs_apellido_paterno, _p.prs_apellido_materno)', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno' ,'prs_doi_numero', 'prs_estado', 'prs_gro_id'])
            ->joinLeft(['_pe' => TBL_PERSONA_EMPRESA], '_p.prs_id = _pe.phe_prs_id', ['phe_etr_id', 'phe_id'])
            ->where('_pe.phe_principal = :principal', ['principal' => 1], true)
            ->joinLeft(['_ema' => TBL_EMPRESA_AREA], '_pe.phe_ema_id = _ema.ema_id', ['ema_area'])
            ->where('_p.prs_estado = :activo', ['activo' => 1], true);

        if($q){

            $sql->where('_p.prs_nombres like "%'. $q .'%" or _p.prs_apellido_paterno like "%'. $q .'%" or _p.prs_apellido_materno like "%'. $q .'%" or _p.prs_doi_numero like "%'. $q .'%"', [], false);

        }
        
        return $this->params('_p.prs_id desc', $sql , json_decode($datos['params']) , $listaCampos);

    }
}
