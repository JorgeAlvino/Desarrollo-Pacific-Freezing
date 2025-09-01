<?php

//Entidad de DB:Webapp Table:ws_articulo_stock
//Dependencias: ws_empresa y ws_empresa_organizacion

class Articulos_Ds_ArticuloStock extends Fw_Ds_Ds
{
    private $tableName = TBL_ARTICULO_STOCK;
    private $depPrimary = TBL_EMPRESA;
    private $depSecondary = TBL_EMPRESA_ORGANIZACION;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    protected function _prepare($type = '', $listDatos = [])
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('at' => $this->tableName), array('ars_id', 'ars_disponible', 'ars_precio', 'ars_ultimo', 'ars_art_id','ars_precio_venta'))
            ->joinInner(array('em' => $this->depPrimary), 'at.ars_emp_id = em.emp_id', array('emp_id', 'emp_nombre'))
            ->joinInner(array('eo' => $this->depSecondary), 'at.ars_emo_id = eo.emo_id', array('emo_id', 'emo_codigo', 'emo_organizacion'));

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

    //funcion sensible ACTUALIZACION DE STOCK
    function verificarStock($idArticulo = '', $idEmpresa = '', $idOrganizacion = '')
    {
        if ($idArticulo != '' && $idEmpresa != '' && $idOrganizacion != '') {
            $rsArticuloStock = $this->getRow(array('ars_art_id' => $idArticulo, 'ars_emp_id' => $idEmpresa, 'ars_emo_id' => $idOrganizacion));

            if ($rsArticuloStock !== FALSE) {
                return $rsArticuloStock;
            }
        }
        return FALSE;
    }

    function actualizarStock($idArticuloStock = '', $cantidad = '')
    {
        if ($idArticuloStock != '' && $cantidad != '') {
            $rsArticuloStock = $this->getRow(array('ars_id' => $idArticuloStock));

            if ($rsArticuloStock !== FALSE) {
                $stockActualizado = bmgToDecimal(($rsArticuloStock['ars_disponible'] - $cantidad), 6);

                $this->update(array('ars_disponible' => $stockActualizado), array('conditions' => 'ars_id = ?', 'bind' => array($idArticuloStock)));
            }
        }

        return FALSE;
    }
}
