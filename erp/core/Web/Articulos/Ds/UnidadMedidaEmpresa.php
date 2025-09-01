<?php

//Entidad de DB:Webapp Table:ws_unidad_medida_ws_empresa
//Dependencias: ws_unidad_medida y ws_empresa

class Articulos_Ds_UnidadMedidaEmpresa extends Fw_Ds_Ds
{
    protected $tableName = TBL_UNIDAD_MEDIDA_EMPRESA;
    protected $depPrimary = TBL_UNIDAD_MEDIDA;
    protected $depSecondary = TBL_EMPRESA;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    protected function _prepare($type = '', $lisDatos = [])
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('ue' => $this->tableName), array('une_id', 'une_alias'))
            ->joinInner(array('un' => $this->depPrimary), 'ue.une_unm_id = un.unm_id', array('unm_id', 'unm_codigo', 'unm_nombre'))
            ->joinInner(array('em' => $this->depSecondary), 'ue.une_emp_id = em.emp_id', array('emp_id', 'emp_nombre'));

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
