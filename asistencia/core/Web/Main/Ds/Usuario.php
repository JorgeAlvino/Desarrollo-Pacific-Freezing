<?php

//Entidad de DB:Webapp Table:ws_usuario

class Main_Ds_Usuario extends Fw_Ds_Ds
{
    private $tableName = 'ws_usuario';

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getUsuarioPersona($idUsuario = '')
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('us' => $this->tableName), array('usu_id', 'usu_usuario'))
            ->joinLeft(array('ps' => TBL_PERSONA), 'us.usu_prs_id = ps.prs_id', array('prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero', 'prs_codigo'))
            ->where('usu_id = ?', $idUsuario);

        $sql->prepare();

        return $sql->fetchRow();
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

    public function getUsuario($idUsuario = '')
    {
        $rsFormated = array();

        if ($idUsuario != '') {
            $rsUsuario = $this->getRow(array('usu_id' => $idUsuario));

            if ($rsUsuario !== FALSE) {
                $rsFormated = array(
                    'id' => $rsUsuario['usu_id'],
                    'usuario' => $rsUsuario['usu_usuario']
                );
            }
        }

        return $rsFormated;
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

    public function autoLogin()
    {
        $tblLocalidad = new Main_Ds_Localidad();

        $tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();

        //$ipLocal = bmgIP();
        $ipLocal = $_SESSION['__ip_local'];

        $rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_ip' => $ipLocal, 'loa_estado' => 1]);

        if ($rsLocalidadAcceso !== FALSE) {
            $key = FE_USER_SESSION;

            $data = [
                'usu_codigo' => '00000',
                'usu_usuario' => 'guest',
                'usu_email' => '',
                'usu_estado' => 1,
                'usu_prs_id' => 1,
                'usu_eliminado' => 0,
                'usu_tipo' => 1
            ];

            $data['loginkey'] = 'W6PTO22V897WTZOEZG9SPK2EN2GU7ADU';

            $sesion = new Zend_Session_Namespace($key);

            $_SESSION[$key] = $data;

            $rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsLocalidadAcceso['loa_loc_id']]);

            $_SESSION[FE_USER_SESSION]['__localidad'] = $rsLocalidad;

            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];

            // 24 horas de duración para la Sesión

            $sesion->setExpirationSeconds(2419200);

            if (!isset($sesion->initialized)) {
                Zend_Session::regenerateId();
                $sesion->initialized = true;
            }

            $_SESSION['sessionid'] = session_id();

            return TRUE;
        }

        return FALSE;
    }
}
