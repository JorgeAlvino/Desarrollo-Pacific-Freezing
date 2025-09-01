<?php

//Entidad de DB:Webapp Table:ws_localidad

class Main_Ds_Localidad extends Fw_Ds_Ds
{
    private $tableName = TBL_LOCALIDAD;
    private $tableId = 'loc_id';
	private $tableEstado = 'loc_estado';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function Listado($datos, $q){

        $listaCampos = [
            'loc_nombre' => '_loc.loc_nombre'
        ];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_loc' => $this->tableName])
            ->where('_loc.loc_estado = :activo', ['activo' => 1], true);

        ($datos['id']) ? $sql->where('_loc.loc_id = :id', ['id' =>  $datos['id']], true) : '';

        return $this->paramsNuevo('_loc.loc_id asc', $sql , json_decode($datos['params']) , $listaCampos);

    }

    public function getLocalidadesAsignadas($idEmpresa = '', $idPersona = '')
    {
        if ($idEmpresa != '' && $idPersona != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('lo' => $this->tableName), array('loc_id', 'loc_nombre'))
                ->joinLeft(array('eo' => TBL_EMPRESA_ORGANIZACION), 'eo.emo_loc_id = lo.loc_id', array('emo_id'))
                ->joinLeft(array('po' => TBL_PERSONA_EMPRESA_ORGANIZACION), 'po.peo_emo_id = eo.emo_id')
                ->where('po.peo_emp_id = :idempresa', array('idempresa' => $idEmpresa), TRUE)
                ->where('po.peo_prs_id = :idpersona', array('idpersona' => $idPersona), TRUE)
                ->where('po.peo_estado = :estado', array('estado' => 1), TRUE);

            $sql->group('po.peo_emo_id');

            $sql->prepare();

            $recorSet = $sql->fetchAll();

            return $recorSet;
        }

        return FALSE;
    }

    public function getLocalidadPorIp($ip = '')
    {
        if ($ip != '') {
            $listIp = explode('.', $ip);

            if (count($listIp) > 0) {
                $ipGenerica = $listIp[0] . '.' . $listIp[1] . '.' . $listIp[2] . '.0';

                $rsLocalidad = $this->getRow(['loc_ip' => $ipGenerica]);

                if ($rsLocalidad !== FALSE) {
                    return $rsLocalidad['loc_id'];
                }
            }
        }

        return 0;
    }

    public function getLocalidadSesion()
    {
        if ($_SESSION[FE_USER_SESSION]['__ip_local'] != '') {
            $listIp = explode('.', $_SESSION[FE_USER_SESSION]['__ip_local']);

            if (count($listIp) > 0) {
                $ipGenerica = $listIp[0] . '.' . $listIp[1] . '.' . $listIp[2] . '.0';

                $rsLocalidad = $this->getRow(['loc_ip' => $ipGenerica]);

                if ($rsLocalidad !== FALSE) {
                    return $rsLocalidad['loc_id'];
                }
            }
        }

        return 0;
    }

    public function getLista()
    {
        $rsLocalidades = $this->getAll(array('loc_estado' => 1));

        $rsFormated = [];

        if ($rsLocalidades !== FALSE) {
            foreach ($rsLocalidades as $item) {
                $rsFormated[] = ['id' => $item['loc_id'], 'nombre' => $item['loc_nombre']];
            }
        }

        return $rsFormated;
    }
}
