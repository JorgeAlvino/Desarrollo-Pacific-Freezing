<?php

//Entidad de DB:Webapp Table:ws_articulo_linea_ws_empresa
//Dependencias: ws_articulo_linea y ws_empresa

class Articulos_Ds_ArticuloLineaEmpresa extends Fw_Ds_Ds
{
    private $tableName = TBL_ARTICULO_LINEA_EMPRESA;
    private $depPrimary = TBL_ARTICULO_LINEA;
    private $depSecondary = TBL_EMPRESA;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    protected function _prepare($type = '', $lisDatos = [])
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('ae' => $this->tableName), array('ale_id', 'ale_alias'))
            ->joinInner(array('al' => $this->depPrimary), 'ae.ale_ali_id = al.ali_id', array('ali_id', 'ali_codigo', 'ali_nombre'))
            ->joinInner(array('em' => $this->depSecondary), 'ae.ale_emp_id = em.emp_id', array('emp_id', 'emp_nombre'));

        if (is_array($lisDatos)) {
            foreach ($lisDatos as $key => $val) {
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
