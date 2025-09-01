<?php

//Entidad de DB:Webapp Table:ws_articulo_tipo_ws_empresa
//Dependencias: ws_articulo y ws_empresa

class Articulos_Ds_ArticuloTipoEmpresa extends Fw_Ds_Ds
{
    protected $tableName = TBL_ARTICULO_TIPO_EMPRESA;
    protected $depPrimary = TBL_ARTICULO_TIPO;
    protected $depSecondary = TBL_EMPRESA;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    protected function _prepare($type = '', $lisDatos = [])
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('ae' => $this->tableName), array('ate_id', 'ate_alias'))
            ->joinInner(array('ar' => $this->depPrimary), 'ae.ate_ati_id = ar.ati_id', array('ati_id', 'ati_codigo', 'ati_nombre'))
            ->joinInner(array('em' => $this->depSecondary), 'ae.ate_emp_id = em.emp_id', array('emp_id', 'emp_nombre'));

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
