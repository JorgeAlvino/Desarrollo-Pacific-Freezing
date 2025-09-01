<?php

//Entidad de DB:Webapp Table:ws_articulo_grupo_ws_empresa
//Dependencias: ws_articulo_grupo y ws_empresa

class Articulos_Ds_ArticuloGrupoEmpresa extends Fw_Ds_Ds
{
    private $tableName = TBL_ARTICULO_GRUPO_EMPRESA;
    private $depPrimary = TBL_ARTICULO_GRUPO;
    private $depSecondary = TBL_EMPRESA;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    protected function _prepare($type = '', $listDatos = [])
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('ae' => $this->tableName), array('age_id', 'age_alias'))
            ->joinInner(array('ag' => $this->depPrimary), 'ae.age_agr_id = ag.agr_id', array('agr_id', 'agr_codigo', 'agr_nombre'))
            ->joinInner(array('em' => $this->depSecondary), 'ae.age_emp_id = em.emp_id', array('emp_id', 'emp_nombre'));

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

    public function rowExists($lisDatos = [])
    {
        return $this->_prepare('val', $lisDatos);
    }

    public function getRow($lisDatos = [])
    {
        return $this->_prepare('row', $lisDatos);
    }
    
    public function getAll($lisDatos = [])
    {
        return $this->_prepare('all', $lisDatos);
    }
}
