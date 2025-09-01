<?php

//Entidad de DB:Webapp Table:ws_persona_ws_empresa

class Personas_Ds_PersonaEmpresa extends Fw_Ds_Ds
{
    private $tableName = TBL_PERSONA_EMPRESA;
    private $depPrimary = TBL_PERSONA;
    private $depSecondary = TBL_EMPRESA;
    private $depThid = TBL_EMPRESA_AREA;
    private $depFourth = TBL_EMPRESA_CARGO;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    protected function _prepare($type = '', $listDatos = [])
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('ph' => $this->tableName), array('phe_id', 'phe_estado', 'phe_ema_id', 'phe_emc_id', 'phe_invisible', 'phe_principal'))
            ->joinInner(array('pe' => $this->depPrimary), 'ph.phe_prs_id = pe.prs_id', array('prs_id'))
            ->joinInner(array('em' => $this->depSecondary), 'ph.phe_emp_id = em.emp_id', array('emp_id', 'emp_nombre'));

        if (is_array($listDatos)) {
            foreach ($listDatos as $key => $val) {
                $sql->where($key . ' = ?', $val);
            }
        }

        $sql->prepare();

        switch ($type) {
            case 'val':
                if ($sql->fetchRow()) {
                    return true;
                } else {
                    return false;
                }
                break;

            case 'row':
                return $sql->fetchRow();
                break;

            case 'all':
                return $sql->fetchAll();
                break;

            default:
                return false;
                break;
        }
    }

    public function insertar($post = [])
    {
        if (count($post) > 0) {
            $datos = array(
                'phe_prs_id' => $post['NP_iptIdPersona'],
                'phe_emp_id' => $post['NP_iptEmpresa'],
                'phe_ema_id' => $post['NP_iptEmpresaArea'],
                'phe_emc_id' => $post['NP_iptEmpresaCargo'],
                //'phe_etr_id' => $post['NP_iptTipoTrabajador'],
                'phe_estado' => 1,
                'phe_principal' => 1
            );

            if ($_POST['NP_iptTipoTrabajador'] == '' || $_POST['NP_iptTipoTrabajador'] == '0') {
                $datos['phe_etr_id'] = 37; // Tipo trabajador practicante
            } else {
                $datos['phe_etr_id'] = $post['NP_iptTipoTrabajador'];
            }

            return $this->insert($datos);
        }

        return FALSE;
    }

    public function actualizar($post = [])
    {
        if (count($post) > 0) {
            $datos = array(
                'phe_emp_id' => $post['NP_iptEmpresa'],
                'phe_ema_id' => $post['NP_iptEmpresaArea'],
                'phe_emc_id' => $post['NP_iptEmpresaCargo'],
                'phe_etr_id' => $post['NP_iptTipoTrabajador']
            );

            if ($_POST['NP_iptTipoTrabajador'] == '' || $_POST['NP_iptTipoTrabajador'] == '0') {
                $datos['phe_etr_id'] = 37; // Tipo trabajador practicante
            } else {
                $datos['phe_etr_id'] = $post['NP_iptTipoTrabajador'];
            }

            return $this->update($datos, array('conditions' => 'phe_id = ?', 'bind' => $post['NP_iptIdPersonaEmpresa']));
        }

        return FALSE;
    }

    public function insertarSecundario($datos = [])
    {
        if (is_array($datos) && count($datos) > 0) {
            $datosInsertar = array(
                'phe_prs_id' => $datos['idPersona'],
                'phe_emp_id' => $datos['idEmpresa'],
                'phe_estado' => 1,
                'phe_invisible' => 0,
                'phe_principal' => 0
            );

            return $this->insert($datosInsertar);
        }

        return FALSE;
    }

    public function getPersonaEmpresa()
    {
        $tblRegistry = new Fw_Ds_Registry();

        $tblUsuarioRegistry = new Fw_Ds_UsuarioRegistry();

        $rsRegistry = $tblRegistry->getRow(array('reg_clave' => 'EMPRESA_DEFAULT'));

        $listDatos = array('phe_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'phe_estado' => 1);

        if ($rsRegistry !== FALSE) {
            $rsUsuarioRegistry = $tblUsuarioRegistry->getRow(array('ure_reg_id' => $rsRegistry['reg_id'], 'ure_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']));

            if ($rsUsuarioRegistry !== FALSE) {
                $listDatos['phe_emp_id'] = $rsUsuarioRegistry['ure_valor'];
            }
        }

        return $this->_prepare('row', $listDatos);
    }

    /*
		* function que obtiene la empresa donde esta asignado en planilla
		*/
    public function getConfigPersonaEmpresa()
    {
        $listDatos = array('phe_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'phe_estado' => 1, 'phe_principal' => 1);

        $rsPersonaEmpresa = $this->_prepare('row', $listDatos);

        if ($rsPersonaEmpresa !== FALSE) {
            $_SESSION[FE_USER_SESSION]['__persona_empresa'] = $rsPersonaEmpresa;
        }
    }

    /*
		* function que obtiene la empresa donde sera su entorno de trabajo, caso no este asignado sera el mismo que el principal
		* es necesario que se llame a la funcion getConfigPersonaEmpresa en primer lugar.
		*/
    public function getConfigPersonaEmpresaEntornoTrabajo()
    {
        $listDatos = array('phe_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'phe_estado' => 1, 'phe_entorno_trabajo' => 1);

        $rsPersonaEmpresa = $this->_prepare('row', $listDatos);

        if ($rsPersonaEmpresa !== FALSE) {
            $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo'] = $rsPersonaEmpresa;
        } else {
            $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo'] = $_SESSION[FE_USER_SESSION]['__persona_empresa'];
        }
    }

    public function getConfigPersonaEmpresaAreaCargo()
    {
        $rsPersonaEmpresa = $this->_prepare('row', array('phe_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'phe_estado' => 1, 'phe_principal' => 1));

        if ($rsPersonaEmpresa !== FALSE) {
            $tblArea = new Empresas_Ds_EmpresaArea();

            $rsArea = $tblArea->getRow(array('ema_id' => $rsPersonaEmpresa['phe_ema_id']));

            if ($rsArea !== FALSE) {
                $_SESSION[FE_USER_SESSION]['__persona_empresa_area'] = $rsArea;
            }

            $tblCargo = new Empresas_Ds_EmpresaCargo();

            $rsCargo = $tblCargo->getRow(array('emc_id' => $rsPersonaEmpresa['phe_emc_id']));

            if ($rsCargo !== FALSE) {
                $_SESSION[FE_USER_SESSION]['__persona_empresa_cargo'] = $rsCargo;
            }
        }
    }

    /*
		* funcion de asignación del enterno de trabajo
		*/
    public function setConfigPersonaEmpresaEntornoTrabajo($idEmpresa = '')
    {
        if ($idEmpresa != '') {
            $listaDatosUpdate = array('phe_entorno_trabajo' => 0);
            $this->update($listaDatosUpdate, array('conditions' => 'phe_prs_id = ?', 'bind' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']));

            $listaDatosUpdate = array('phe_entorno_trabajo' => 1);
            $this->update($listaDatosUpdate, array('conditions' => 'phe_prs_id = ? AND phe_emp_id = ?', 'bind' => array($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], $idEmpresa)));

            unset($_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']);
            unset($_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']);
        }
    }

    public function getDatosPersonaEmpresaPrincipal($idPersona = '')
    {
        if ($idPersona != '') {
            return $this->getRow(array('phe_prs_id' => $idPersona, 'phe_estado' => 1, 'phe_principal' => 1));
        }

        return false;
    }

    public function getPersonasEmpresaAreaCargo($idEmpresa = '', $empresasAsignadas = FALSE, $filtros = FALSE, $tipoFiltro = '')
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('ph' => TBL_PERSONA_EMPRESA), array('phe_id', 'phe_estado', 'phe_invisible'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'ph.phe_prs_id = pe.prs_id', array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_id', 'prs_doi_numero'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'ph.phe_emp_id = em.emp_id', array('emp_id', 'emp_nombre'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'ph.phe_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'ph.phe_emc_id = ec.emc_id', array('emc_id', 'emc_cargo'))
            ->joinLeft(array('et' => TBL_EMPRESA_TIPO_TRABAJADOR), 'ph.phe_etr_id = et.etr_id', array('etr_id', 'etr_codigo', 'etr_descripcion'))
            ->joinLeft(array('pl' => TBL_PERSONA_LOCALIDAD), 'pe.prs_id = pl.prl_prs_id', array('prl_estado', 'prl_situacion', 'prl_presente', 'prl_loc_id', 'prl_db_origen'))
            ->where('phe_estado = :phe_estado', array('phe_estado' => 1), TRUE)
            //->where('prs_estado = :prs_estado', array('prs_estado' => 1), TRUE)
            ->where('phe_principal = :phe_principal', array('phe_principal' => 1), TRUE);

        if ($idEmpresa == '') {
            $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        }

        if ($idEmpresa != '') {
            $tblUsuarioRegistry = new Fw_Ds_UsuarioRegistry();

            $listaIdsEmpresa[] = $idEmpresa;

            if ($filtros) {
                if ($tipoFiltro != '') {
                    $valFiltroIncluirEmpresas = $tblUsuarioRegistry->getRegistry('CL_' . $tipoFiltro . '_FILTRO_INCLUIR_EMPRESAS');

                    if ($valFiltroIncluirEmpresas == 1) {
                        $tblEmpresa = new Empresas_Ds_Empresa();

                        $rsEmpresas = $tblEmpresa->getAll(array('emp_estado' => 1));

                        if ($rsEmpresas !== FALSE) {
                            foreach ($rsEmpresas as $itemEmpresa) {
                                if ($idEmpresa != $itemEmpresa['emp_id']) {
                                    $listaIdsEmpresa[] = $itemEmpresa['emp_id'];
                                }
                            }
                        }
                    }
                }

                $sql->where('emp_id IN (' . implode(', ', $listaIdsEmpresa) . ')', array(), FALSE);
            } else {
                if ($empresasAsignadas) {
                    $rsEmpresasAsignadas = $this->getPersonaEmpresas($_SESSION[FE_USER_SESSION]['usu_prs_id']);

                    foreach ($rsEmpresasAsignadas as $itemEmpresa) {
                        $idEmpresasAsignadas[] = $itemEmpresa['id_empresa'];
                    }

                    if (count($idEmpresasAsignadas) > 0) {
                        $sql->where('emp_id IN (' . implode(', ', $idEmpresasAsignadas) . ')', array(), FALSE);
                    } else {
                        $sql->where('emp_id = :emp_id', array('emp_id' => $idEmpresa), TRUE);
                    }
                } else {
                    $sql->where('emp_id = :emp_id', array('emp_id' => $idEmpresa), TRUE);
                }
            }

            if ($filtros) {
                if ($tipoFiltro != '') {
                    $valFiltroEstado = $tblUsuarioRegistry->getRegistry('CL_' . $tipoFiltro . '_FILTRO_ESTADO');
                    $valFiltroSituacion = $tblUsuarioRegistry->getRegistry('CL_' . $tipoFiltro . '_FILTRO_SITUACION');
                    $valFiltroTipoTrabajador = $tblUsuarioRegistry->getRegistry('CL_' . $tipoFiltro . '_FILTRO_TIPO_TRABAJADOR');

                    if ($valFiltroEstado !== FALSE) {
                        if ($valFiltroEstado > 0) {
                            //$sql->where('pe.prs_estado = :prs_estado', array('prs_estado' => $valFiltroEstado), TRUE);
                            $sql->where('pl.prl_estado = :prl_estado', array('prl_estado' => $valFiltroEstado), TRUE);
                        }
                    }

                    if ($valFiltroSituacion !== FALSE) {
                        if ($valFiltroSituacion >= 0) {
                            //$sql->where('pe.prs_situacion = :prs_situacion', array('prs_situacion' => $valFiltroSituacion), TRUE);
                            $sql->where('pl.prl_situacion = :prl_situacion', array('prl_situacion' => $valFiltroSituacion), TRUE);
                        }
                    }

                    if ($valFiltroTipoTrabajador !== FALSE) {
                        if ($valFiltroTipoTrabajador != '') {
                            $sql->where('et.etr_id IN (' . $valFiltroTipoTrabajador . ')', array(), FALSE);
                        }
                    }
                }
            }

            //var_dump($_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']);
            if ($_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'] != '') {
                $sql->where('pl.prl_loc_id = :prl_loc_id', array('prl_loc_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']), TRUE);
            }

            $sql->where('phe_invisible = :phe_invisible', array('phe_invisible' => 0), TRUE);

            $sql->prepare();
            //echo $sql->query();
            $rsPersonasEmpresaAreaCargo = $sql->fetchAll();

            if ($rsPersonasEmpresaAreaCargo !== FALSE) {

                foreach ($rsPersonasEmpresaAreaCargo as $item) {
                    $rsFormated[] = array(
                        'phe_id' => $item['phe_id'],
                        'phe_estado' => $item['phe_estado'],
                        'prs_id' => $item['prs_id'],
                        'prs_nombres' => ucwords(mb_strtolower($item['prs_nombres'])),
                        'prs_apellido_paterno' => ucwords(mb_strtolower($item['prs_apellido_paterno'])),
                        'prs_apellido_materno' => ucwords(mb_strtolower($item['prs_apellido_materno'])),
                        'prs_doi_id' => $item['prs_doi_id'],
                        'prs_doi_numero' => $item['prs_doi_numero'],
                        'emp_id' => $item['emp_id'],
                        'emp_nombre' => ucwords(mb_strtolower($item['emp_nombre'])),
                        'ema_id' => $item['ema_id'],
                        'ema_area' => ucfirst(mb_strtolower($item['ema_area'])),
                        'emc_id' => $item['emc_id'],
                        'emc_cargo' => ucfirst(mb_strtolower($item['emc_cargo'])),
                        'etr_id' => $item['etr_id'],
                        'etr_tipo_trabajador' => ucfirst(mb_strtolower($item['etr_descripcion']))
                    );
                }

                return $rsFormated;
            }
        }

        return array();
    }

    public function getEmpleadoEmpresaAreaCargo()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('ph' => TBL_PERSONA_EMPRESA), array('phe_id', 'phe_estado', 'phe_invisible'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'ph.phe_prs_id = pe.prs_id', array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_id', 'prs_doi_numero'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'ph.phe_emp_id = em.emp_id', array('emp_id', 'emp_nombre'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'ph.phe_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'ph.phe_emc_id = ec.emc_id', array('emc_id', 'emc_cargo'))
            ->joinLeft(array('et' => TBL_EMPRESA_TIPO_TRABAJADOR), 'ph.phe_etr_id = et.etr_id', array('etr_id', 'etr_codigo', 'etr_descripcion'))
            ->joinLeft(array('pl' => TBL_PERSONA_LOCALIDAD), 'pe.prs_id = pl.prl_prs_id', array('prl_estado', 'prl_situacion', 'prl_presente', 'prl_loc_id', 'prl_db_origen'))
            ->where('phe_estado = :phe_estado', array('phe_estado' => 1), TRUE)
            ->where('prs_estado = :prs_estado', array('prs_estado' => 1), TRUE)
            ->where('phe_principal = :phe_principal', array('phe_principal' => 1), TRUE)
            ->where('et.etr_id <> :tipo_trabajador', ['tipo_trabajador' => 2], TRUE) //2 id del tipo obrero
            ->where('phe_invisible = :phe_invisible', array('phe_invisible' => 0), TRUE);

        $sql->prepare();

        //echo $sql->query();

        $rsEmpleadosEmpresaAreaCargo = $sql->fetchAll();

        if ($rsEmpleadosEmpresaAreaCargo !== FALSE) {
            foreach ($rsEmpleadosEmpresaAreaCargo as $item) {
                $rsFormated[] = array(
                    'phe_id' => $item['phe_id'],
                    'phe_estado' => $item['phe_estado'],
                    'prs_id' => $item['prs_id'],
                    'prs_nombres' => ucwords(mb_strtolower($item['prs_nombres'])),
                    'prs_apellido_paterno' => ucwords(mb_strtolower($item['prs_apellido_paterno'])),
                    'prs_apellido_materno' => ucwords(mb_strtolower($item['prs_apellido_materno'])),
                    'prs_doi_id' => $item['prs_doi_id'],
                    'prs_doi_numero' => $item['prs_doi_numero'],
                    'emp_id' => $item['emp_id'],
                    'emp_nombre' => ucwords(mb_strtolower($item['emp_nombre'])),
                    'ema_id' => $item['ema_id'],
                    'ema_area' => ucfirst(mb_strtolower($item['ema_area'])),
                    'emc_id' => $item['emc_id'],
                    'emc_cargo' => ucfirst(mb_strtolower($item['emc_cargo'])),
                    'etr_id' => $item['etr_id'],
                    'etr_tipo_trabajador' => ucfirst(mb_strtolower($item['etr_descripcion']))
                );
            }

            return $rsFormated;
        }

        return [];
    }

    public function getPersonaEmpresaArea($idEmpresa = '', $idPersona = '')
    {
        if ($idEmpresa != '' && $idPersona != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('pe' => $this->tableName))
                ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pe.phe_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
                ->where('pe.phe_estado = ?', 1)
                ->where('pe.phe_estado = ?', 1)
                ->where('pe.phe_prs_id = ?', $idPersona);
            $sql->prepare();

            $rsEmpresaArea = $sql->fetchRow();

            if ($rsEmpresaArea !== FALSE) {
                return $rsEmpresaArea;
            }
        }

        return FALSE;
    }

    public function getPersonaEmpresaAreaCargo($idPersona = '')
    {
        if ($idPersona != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('ph' => $this->tableName), array('phe_id', 'phe_estado', 'phe_invisible'))
                ->joinLeft(array('pe' => $this->depPrimary), 'ph.phe_prs_id = pe.prs_id', array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_id', 'prs_doi_numero'))
                ->joinLeft(array('em' => $this->depSecondary), 'ph.phe_emp_id = em.emp_id', array('emp_id', 'emp_nombre'))
                ->joinLeft(array('ea' => $this->depThid), 'ph.phe_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
                ->joinLeft(array('ec' => $this->depFourth), 'ph.phe_emc_id = ec.emc_id', array('emc_id', 'emc_cargo'))
                ->where('phe_estado = ?', 1)
                //->where('prs_estado = ?', 1)
                ->where('phe_principal = ?', 1)
                ->where('phe_prs_id = ?', $idPersona);

            //echo $sql->query();

            $sql->prepare();

            $rsPersona = $sql->fetchRow();

            if ($rsPersona !== FALSE) {
                $rsPersona['prs_nombres'] = ucwords(mb_strtolower($rsPersona['prs_nombres']));
                $rsPersona['prs_apellido_paterno'] = ucwords(mb_strtolower($rsPersona['prs_apellido_paterno']));
                $rsPersona['prs_apellido_materno'] = ucwords(mb_strtolower($rsPersona['prs_apellido_materno']));
                $rsPersona['emp_nombre'] = ucfirst(mb_strtolower($rsPersona['emp_nombre']));
                $rsPersona['ema_area'] = ucfirst(mb_strtolower($rsPersona['ema_area']));
                $rsPersona['emc_cargo'] = ucfirst(mb_strtolower($rsPersona['emc_cargo']));
            }

            return $rsPersona;
        }

        return FALSE;
    }

    public function getEmpresasPersona()
    {
        $listDatos = array('phe_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'phe_estado' => 1);

        $rsEmpresas = $this->_prepare('all', $listDatos);

        return $rsEmpresas;
    }

    public function getEmpresasEntornoTrabajoPersona()
    {
        $listDatos = array('phe_prs_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id'], 'phe_estado' => 1);

        $rsEmpresas = $this->_prepare('all', $listDatos);

        return $rsEmpresas;
    }

    public function getEmpresasAsignadasPersona()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('ph' => $this->tableName), array('phe_id', 'phe_emp_id', 'phe_estado', 'phe_invisible'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'ph.phe_emp_id = em.emp_id', array('emp_id', 'emp_razon_social', 'emp_abreviatura'))
            ->where('ph.phe_estado = ?', 1)
            ->where('ph.phe_prs_id = ?', $_SESSION[FE_USER_SESSION]['usu_prs_id']);

        $sql->prepare();

        $rsEmpresas = $sql->fetchAll();

        if ($rsEmpresas !== FALSE) {
            return $rsEmpresas;
        }

        return FALSE;
    }

    public function getPersonaEmpersas($idPersona = '') //ojo
    {
        $rsFormated = array();

        if ($idPersona != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('pe' => $this->tableName))
                ->joinLeft(array('em' => TBL_EMPRESA), 'pe.phe_emp_id = em.emp_id', array('emp_id', 'emp_codigo', 'emp_nombre'))
                ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'pe.phe_ema_id = ea.ema_id', array('ema_area'))
                ->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'pe.phe_emc_id = ec.emc_id', array('emc_cargo'))
                ->where('pe.phe_prs_id = ?', $idPersona);

            $sql->prepare();

            $rsPersonaEmpresas = $sql->fetchAll();

            if ($rsPersonaEmpresas !== FALSE) {
                foreach ($rsPersonaEmpresas as $item) {
                    $rsFormated[] = array(
                        'id' => $item['emp_id'],
                        'codigo' => $item['emp_codigo'],
                        'empresa' => $item['emp_nombre'],
                        'area' => ucwords(mb_strtolower($item['ema_area'])),
                        'cargo' => ucwords(mb_strtolower($item['emc_cargo']))
                    );
                }
            }
        }

        return $rsFormated;
    }

    public function getEmpresaPrincipal($idPersona = '')
    {
        $rsFormated = array();

        if ($idPersona != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('pe' => $this->tableName))
                ->joinLeft(array('em' => TBL_EMPRESA), 'pe.phe_emp_id = em.emp_id', array('emp_id', 'emp_codigo', 'emp_nombre'))
                ->joinLeft(array('ec' => TBL_EMPRESA_CARGO), 'pe.phe_emc_id = ec.emc_id', array('emc_cargo'))
                ->where('pe.phe_prs_id = ?', $idPersona)
                ->where('pe.phe_principal = ?', 1);

            $sql->prepare();

            $rsPersonaEmpresa = $sql->fetchRow();

            if ($rsPersonaEmpresa !== FALSE) {
                $rsFormated = array(
                    'id' => $rsPersonaEmpresa['emp_id'],
                    'codigo' => $rsPersonaEmpresa['emp_codigo'],
                    'empresa' => $rsPersonaEmpresa['emp_nombre'],
                    'area' => ucwords(mb_strtolower($rsPersonaEmpresa['ema_area'])),
                    'cargo' => ucwords(mb_strtolower($rsPersonaEmpresa['emc_cargo']))
                );
            }
        }

        return $rsFormated;
    }

    public function getPersonaEmpresas($idPersona = '')
    {
        $rsFormated = array();

        if ($idPersona != '') {
            $rsEmpresas = $this->getAll(array('phe_prs_id' => $idPersona, 'phe_estado' => 1, 'phe_invisible' => 0));

            if ($rsEmpresas !== FALSE) {
                foreach ($rsEmpresas as $item) {
                    $rsFormated[] = array(
                        'id' => $item['phe_id'],
                        'id_empresa' => $item['phe_emp_id'],
                        'principal' => $item['phe_principal']
                    );
                }
            }
        }

        return $rsFormated;
    }

    public function eliminarSecundarios($idPersona = '')
    {
        if ($idPersona != '') {
            $this->delete('phe_prs_id = ' . $idPersona . ' AND phe_invisible = 0 AND phe_principal = 0');
        }
    }

    public function getPersonasEmpresaPrincipalEmpleado($idEmpresa = '', $idLocalidad = '', $idsPersonas = '')
    {
        if ($idEmpresa != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['ps' => TBL_PERSONA], ['prs_id'])
                ->joinLeft(['ph' => TBL_PERSONA_EMPRESA], 'ps.prs_id = ph.phe_prs_id', ['phe_id'])
                ->where('ps.prs_estado = :estado', ['estado' => 1], TRUE)
                ->where('ps.prs_invisible = :invisible', ['invisible' => 0], TRUE)
                ->where('ph.phe_principal = :principal', ['principal' => 1], TRUE)
                ->where('ph.phe_emp_id = :empresa', ['empresa' => $idEmpresa], TRUE)
                ->where('ph.phe_estado = :estadoempresa', ['estadoempresa' => 1], true)
                ->where('ph.phe_etr_id in (3, 28, 40, 65, 68, 93, 96, 123, 124, 148, 151, 168, 178, 5, 37, 42, 70, 98, 125, 153, 180)', [], false);

            if ($idLocalidad != '' && $idLocalidad != 0) {
                $sql->joinLeft(['pl' => TBL_PERSONA_LOCALIDAD], 'ps.prs_id = pl.prl_prs_id', ['prl_id']);
                $sql->where('pl.prl_estado = :estado_localidad', ['estado_localidad' => 1], TRUE);
                $sql->where('pl.prl_loc_id = :localidad', ['localidad' => $idLocalidad], TRUE);
            }

            if ($idsPersonas != '') {
                $sql->where('prs_id IN (' . $idsPersonas . ')', [], FALSE);
            }

            $sql->prepare();

            return $sql->fetchAll();
        }

        return [];
    }

    public function getListaPersonasEmpresaPrincipalEmpleado($idEmpresa = '', $idLocalidad = '')
    {
        if ($idEmpresa != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['ps' => TBL_PERSONA], ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero'])
                ->joinLeft(['ph' => TBL_PERSONA_EMPRESA], 'ps.prs_id = ph.phe_prs_id', ['phe_id'])
                ->where('ps.prs_estado = :estado', ['estado' => 1], TRUE)
                ->where('ps.prs_invisible = :invisible', ['invisible' => 0], TRUE)
                ->where('ph.phe_principal = :principal', ['principal' => 1], TRUE)
                ->where('ph.phe_emp_id = :empresa', ['empresa' => $idEmpresa], TRUE)
                ->where('ph.phe_etr_id in (3, 28, 40, 65, 68, 93, 96, 123, 124, 148, 151, 168, 178, 5, 37, 42, 70, 98, 125, 153, 180)', [], false);

            if ($idLocalidad != '' && $idLocalidad != 0) {
                $sql->joinLeft(['pl' => TBL_PERSONA_LOCALIDAD], 'ps.prs_id = pl.prl_prs_id', ['prl_id']);
                $sql->where('pl.prl_estado = :estado_localidad', ['estado_localidad' => 1], TRUE);
                $sql->where('pl.prl_loc_id = :localidad', ['localidad' => $idLocalidad], TRUE);
            }

            $sql->prepare();

            return $sql->fetchAll();
        }

        return [];
    }

    public function validarPersonaEmpresaRuc($ruc = '')
    {
        if ($ruc != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['ph' => TBL_PERSONA_EMPRESA], ['phe_id', 'phe_estado', 'phe_ema_id', 'phe_emc_id', 'phe_invisible', 'phe_principal'])
                ->joinInner(['pe' => TBL_PERSONA], 'ph.phe_prs_id = pe.prs_id', ['prs_id'])
                ->joinInner(['em' => TBL_EMPRESA], 'ph.phe_emp_id = em.emp_id', ['emp_id', 'emp_nombre'])
                ->where('ph.phe_prs_id = :per_id', ['per_id' => $_SESSION[FE_USER_SESSION]['usu_prs_id']], TRUE)
                ->where('ph.phe_estado = :estado', ['estado' => 1], TRUE)
                ->where('em.emp_ruc = :ruc', ['ruc' => $ruc], TRUE);

            $sql->prepare();

            if ($sql->fetchRow() !== FALSE) {
                return TRUE;
            }
        }

        return FALSE;
    }
}
