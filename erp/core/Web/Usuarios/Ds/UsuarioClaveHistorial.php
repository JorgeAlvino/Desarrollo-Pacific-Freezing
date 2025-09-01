<?php

//Entidad de DB:Webapp Table: ws_usuario

class Usuarios_Ds_UsuarioClaveHistorial extends Fw_Ds_Ds
{
    private $tableName = TBL_USUARIO_CLAVE_HISTORIAL;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getClaveHistorial($idUsuario, $limit)
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('uch' => $this->tableName), array('uch_clave_historial'))
            ->where('uch_usu_id = ?', $idUsuario)
            ->limit(0, $limit);

        $sql->prepare();

        return $sql->fetchAll();
    }
}
