<?php

//Entidad de DB:Webapp Table:ws_dcn_clase_documento

class Documentos_Ds_DcnClaseDocumento extends Fw_Ds_Ds
{
    private $tableName = TBL_DCN_CLASE_DOCUMENTO;
    private $tableId = 'cdo_id';
    private $tableEstado = 'cdo_estado';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function Listado($datos, $q){

        $listaCampos = [
            'cdo_nombre' => '_dc.cdo_nombre'
        ];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_dc' => $this->tableName])
            ->where('_dc.cdo_estado = :activo', ['activo' => 1], true);
        
        return $this->params('_dc.cdo_id asc', $sql , json_decode($datos['params']) , $listaCampos);

    }

    public function getAllExcept($idClaseDocumento)
    {
        if ($idClaseDocumento != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('cd' => TBL_DCN_CLASE_DOCUMENTO), array('cdo_id', 'cdo_nombre', 'cdo_estado'))
                ->where('cd.cdo_id <> :idclasedocumento', array('idclasedocumento' => $idClaseDocumento), TRUE)
                ->where('cd.cdo_estado = :estado', array('estado' => 1), TRUE); // Activo

            $sql->prepare();

            $recorSet = $sql->fetchAll();

            return $recorSet;
        }

        return 0;
    }
}
