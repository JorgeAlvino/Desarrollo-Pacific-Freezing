<?php

//Entidad de DB:Webapp Table:ws_usuario_ws_modulo

class Usuarios_Ds_UsuarioModulo extends Fw_Ds_Ds
{
    private $tableName = TBL_USUARIO_MODULO;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function persimoModulo()
    {
        $keyModulo = bmgPrm(0);

        if ($keyModulo != '') {
            if ($keyModulo == 'main') {
                return TRUE;
            } else {

                $tblModulo = new Fw_Ds_Modulo();

                $rsModulo = $tblModulo->getRow(['mod_key' => $keyModulo]);

                if ($rsModulo !== FALSE) {
                    $rsUsuarioModulo = $this->getRow(['uhm_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'], 'uhm_mod_id' => $rsModulo['mod_id']]);

                    if ($rsUsuarioModulo !== FALSE) {
                        return TRUE;
                    } else {
                        return FALSE;
                    }
                } else {
                    return FALSE;
                }
            }
        } else {
            return TRUE;
        }
    }

    public function getListaUsuarioModulo($idUsuario = '')
    {
        if ($idUsuario != '') {
            return $this->getAll(array('uhm_usu_id' => $idUsuario));
        }

        return FALSE;
    }

    public function eliminarUsuarioModuloPorIdUsuario($idUsuario = '')
    {
        if ($idUsuario != '') {
            return $this->delete('uhm_usu_id = ' . $idUsuario);
        }

        return FALSE;
    }

    public function nuevoUsuarioModulo($datos = [])
    {
        if (is_array($datos) && count($datos) > 0) {
            $arrayDatos = array(
                'uhm_mod_id' => $datos['modulo'],
                'uhm_usu_id' => $datos['usuario'],
                'uhm_estado' => $datos['estado'],
                'uhm_tipo' =>    $datos['tipo'],
                'uhm_ids_localidad' => $datos['localidad'],
                'uhm_comportamiento' => $datos['comportamiento']
            );

            return $this->insert($arrayDatos);
        }

        return FALSE;
    }

    public function getListaUsuarioModulosActivos($idUsuario = 0, $idPadre = 0)
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('mo' => TBL_MODULO))
            ->joinInner(array('um' => TBL_USUARIO_MODULO), 'mo.mod_id = um.uhm_mod_id')
            ->where('mo.mod_padre_id = :mod_padre', array('mod_padre' => $idPadre), TRUE)
            ->where('mo.mod_estado = :estado', array('estado' => 1), TRUE)
            ->where('um.uhm_usu_id = :usuario', array('usuario' => $idUsuario), TRUE);

        $sql->prepare();

        $rsModulos = $sql->fetchAll();

        if ($rsModulos !== FALSE) {
            foreach ($rsModulos as $mKey => $mVal) {
                $rsModulos[$mKey]['submodulos'] = $this->getListaUsuarioModulosActivos($idUsuario, $mVal['mod_id']);
            }
        }

        return $rsModulos;
    }

    public function getTipoUsuario($idUsuario = '', $idMoludo = 0)
    {
        if ($idUsuario != '' && $idMoludo != '') {
            $rsTipoUsuario = $this->getRow(['uhm_usu_id' => $idUsuario, 'uhm_mod_id' => $idMoludo]);

            if ($rsTipoUsuario !== FALSE) {
                return $rsTipoUsuario['uhm_tipo'];
            }
        }

        return 1;
    }

    public function getUsuarioPersonaModulo($idModulo = '')
    {
        $rsPersonas = [];

        if ($idModulo != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['us' => TBL_USUARIO])
                ->joinLeft(['um' => TBL_USUARIO_MODULO], 'us.usu_id = um.uhm_usu_id')
                ->joinLeft(['pe' => TBL_PERSONA], 'us.usu_prs_id = pe.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero', 'prs_email_3'])
                ->where('um.uhm_mod_id = ?', $idModulo)
                ->where('us.usu_invisible = ?', 0);

            $sql->prepare();

            $rsPersonas = $sql->fetchAll();
        }

        return $rsPersonas;
    }

    public function getUsuarioPersonaTipoModulo($idModulo = '', $tipo = 1)
    {
        $rsPersonas = [];

        if ($idModulo != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['us' => TBL_USUARIO])
                ->joinLeft(['um' => TBL_USUARIO_MODULO], 'us.usu_id = um.uhm_usu_id')
                ->joinLeft(['pe' => TBL_PERSONA], 'us.usu_prs_id = pe.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero', 'prs_email_3'])
                ->where('um.uhm_mod_id = ?', $idModulo)
                ->where('um.uhm_tipo = ?', $tipo)
                ->where('us.usu_estado = ?', 1)
                ->where('us.usu_invisible = ?', 0);

            $sql->prepare();

            $rsPersonas = $sql->fetchAll();
        }

        return $rsPersonas;
    }

    //function que obtiene los usuarios asiganados a un modulo y localidad
    public function getUsuariosPersonaModuloLocalidad($idModulo = '', $idLocalidad = '')
    {
        if ($idModulo != '' && $idLocalidad != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                //->from(['um' => TBL_USUARIO_MODULO], ['uhm_usu_id', 'uhm_mod_id'])
                ->from(['um' => TBL_USUARIO_MODULO])
                ->joinLeft(['us' => TBL_USUARIO], 'um.uhm_usu_id = us.usu_id', ['usu_id'])
                ->joinLeft(['pe' => TBL_PERSONA], 'us.usu_prs_id = pe.prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero', 'prs_email_3'])
                ->where('uhm_mod_id = :modulo', ['modulo' => $idModulo], TRUE)
                //->where('uhm_tipo = :tipo',['tipo' => $idTipo], TRUE)
                ->where('uhm_ids_localidad LIKE :localidad', ['localidad' => '%[' . $idLocalidad . ']%'], TRUE);

            $sql->prepare();

            $rsUsuarios = $sql->fetchAll();

            if (count($rsUsuarios) > 0) {
                return $rsUsuarios;
            }
        }

        return FALSE;
    }

    //funcion que obtiene los usuarios asignados a un modulo de un tipo y de una localidad
    public function getUsuariosModuloTipoLocalidad($idModulo = '', $idTipo = '', $idLocalidad = '')
    {
        if ($idModulo != '' && $idTipo != '' && $idLocalidad != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                //->from(['um' => TBL_USUARIO_MODULO], ['uhm_usu_id', 'uhm_mod_id'])
                ->from(['um' => TBL_USUARIO_MODULO])
                ->joinLeft(['us' => TBL_USUARIO], 'um.uhm_usu_id = us.usu_id', ['usu_id'])
                ->where('uhm_mod_id = :modulo', ['modulo' => $idModulo], TRUE)
                ->where('uhm_tipo = :tipo', ['tipo' => $idTipo], TRUE)
                ->where('uhm_ids_localidad LIKE :localidad', ['localidad' => '%[' . $idLocalidad . ']%'], TRUE);

            $sql->prepare();

            //echo $sql->query();
            //var_dump($sql->debug());

            $rsUsuarios = $sql->fetchAll();

            if (count($rsUsuarios) > 0) {
                return $rsUsuarios;
            }
        }

        return FALSE;
    }

    //funcion que obtiene las localidades de un modulo determinado módulo
    public function getUsuarioModuloLocalidades($idUsuario = '', $idModulo = '')
    {
        $listIds = [];

        if ($idUsuario != '' && $idModulo != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['mu' => TBL_USUARIO_MODULO])
                ->where('mu.uhm_usu_id = ?', $idUsuario)
                ->where('mu.uhm_mod_id = ?', $idModulo);

            $sql->prepare();

            $rsUsuarioModulo = $sql->fetchRow();

            if ($rsUsuarioModulo !== FALSE) {
                if ($rsUsuarioModulo['uhm_ids_localidad'] != '') {
                    $strIds = str_replace(']', '', str_replace('[', '', str_replace('][', '|', $rsUsuarioModulo['uhm_ids_localidad'])));

                    $listIds = explode('|', $strIds);
                }
            }
        }

        return $listIds;
    }

    //function que valida si el usuario esta asignado al modulo  en el tipo y la localidad
    public function validUsuarioModuloTipoLocalidad($idUsuario = '', $idModulo = '', $tipo = '', $idLocalidad = '')
    {
        if ($idUsuario != '' && $idModulo != '' && $tipo != '' && $idLocalidad != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['mu' => TBL_USUARIO_MODULO])
                ->where('mu.uhm_usu_id = :usuario', ['usuario' => $idUsuario], TRUE)
                ->where('mu.uhm_mod_id = :modulo', ['modulo' => $idModulo], TRUE)
                ->where('mu.uhm_tipo = :tipo', ['tipo' => $tipo], TRUE)
                ->where('mu.uhm_ids_localidad LIKE :localidad', ['localidad' => '%[' . $idLocalidad . ']%'], TRUE);

            $sql->prepare();

            $rsUsuarioModulo = $sql->fetchRow();

            if ($rsUsuarioModulo) {
                return TRUE;
            }
        }

        return FALSE;
    }

    //funcion que obtiene el comportamiento del usuario por el módulo
    public function getUsuarioModuloComportamiento($idUsuario = '', $idModulo = '')
    {
        $jsnDecode = [];

        if ($idUsuario != '' && $idModulo != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['mu' => TBL_USUARIO_MODULO])
                ->where('mu.uhm_usu_id = ?', $idUsuario)
                ->where('mu.uhm_mod_id = ?', $idModulo);

            $sql->prepare();

            $rsUsuarioModulo = $sql->fetchRow();

            if ($rsUsuarioModulo !== FALSE) {
                if ($rsUsuarioModulo['uhm_comportamiento'] != '') {
                    $jsnDecode = json_decode($rsUsuarioModulo['uhm_comportamiento']);
                }
            }
        }

        return $jsnDecode;
    }

    //function que obtiene los usuarios que que comparten información con el módulo correspondiente
    public function getUsuarioModuloCompartido($idUsuario = '', $idModulo = '')
    {
        $listIds = [];

        if ($idUsuario  != '' && $idUsuario != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['um' => TBL_USUARIO_MODULO])
                ->where('um.uhm_usu_id = ?', $idUsuario)
                ->where('um.uhm_mod_id = ?', $idModulo);

            $sql->prepare();

            $rsUsuarioModulo = $sql->fetchRow();

            if ($rsUsuarioModulo !== FALSE) {
                if ($rsUsuarioModulo['uhm_usu_id_compartido'] != '') {
                    $strIds = str_replace(']', '', str_replace('[', '', str_replace('][', '|', $rsUsuarioModulo['uhm_usu_id_compartido'])));

                    $listIds = explode('|', $strIds);
                }
            }
        }

        return $listIds;
    }
}
