<?php

//Entidad de DB:Webapp Table:ws_articulo_categoria_ws_empresa
//Dependencias: ws_articulo_categoria y ws_empresa

class Articulos_Ds_ArticuloCategoriaEmpresa extends Fw_Ds_Ds
{
    private $tableName = TBL_ARTICULO_CATEGORIA_EMPRESA;
    private $depPrimary = TBL_ARTICULO_CATEGORIA;
    private $depSecondary = TBL_EMPRESA;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    protected function _prepare($type = '', $listDatos = [])
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('ae' => $this->tableName), array('ace_id', 'ace_alias'))
            ->joinInner(array('ac' => $this->depPrimary), 'ae.ace_aca_id = ac.aca_id', array('aca_id', 'aca_codigo', 'aca_nombre'))
            ->joinInner(array('em' => $this->depSecondary), 'ae.ace_emp_id = em.emp_id', array('emp_id', 'emp_nombre'));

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
