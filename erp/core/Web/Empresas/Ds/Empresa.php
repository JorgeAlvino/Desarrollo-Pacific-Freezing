<?php

//Entidad de DB:Webapp Table:ws_empresa

class Empresas_Ds_Empresa extends Fw_Ds_Ds
{
    private $tableName = 'ws_empresa';

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getConfigEmpresa()
    {
        $rsPersonaEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa'];

        if ($rsPersonaEmpresa != '') {
            $rsEmpresa = $this->getRow(array('emp_id' => $rsPersonaEmpresa['emp_id']));

            if ($rsEmpresa !== FALSE) {
                $_SESSION[FE_USER_SESSION]['__empresa'] = $rsEmpresa;
            }
        }
    }

    public function getLista()
    {
        $rsEmpresas = $this->getAll(array('emp_estado' => 1));

        $rsFormated = array();

        if ($rsEmpresas !== FALSE) {
            foreach ($rsEmpresas as $item) {
                $rsFormated[] = array('id' => $item['emp_id'], 'nombre' => $item['emp_nombre']);
            }
        }

        return $rsFormated;
    }

    public function getEmpresasOrganizaciones()
    {
        $rsEmpresas = $this->getAll(array('emp_estado' => 1));

        $rsFormated = array();

        if ($rsEmpresas !== FALSE) {
            $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();


            foreach ($rsEmpresas as $item) {
                $rsEmpresaOrganizaciones = $tblEmpresaOrganizacion->getAll(array('emo_estado' => 1, 'emo_emp_id' => $item['emp_id']/*, 'emo_almacen' => 1*/));

                $rsOrganizacionFormated = array();

                if ($rsEmpresaOrganizaciones !== FALSE) {
                    foreach ($rsEmpresaOrganizaciones as $oItem) {
                        $rsOrganizacionFormated[] = array(
                            'id' => $oItem['emo_id'],
                            'almacen' => ucwords(mb_strtolower($oItem['emo_organizacion']))
                        );
                    }
                }

                $rsFormated[] = array(
                    'id' => $item['emp_id'],
                    'empresa' => ucwords(mb_strtolower($item['emp_nombre'])),
                    'almacenes' => $rsOrganizacionFormated
                );
            }
        }

        return $rsFormated;
    }

    public function getEmpresasFacturacion()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['em' => $this->tableName])
            ->where('emp_estado = :estado', ['estado' => 1], TRUE);

        if (count(EMPRESAS_CPE) > 0) {
            $sql->where('emp_id IN (' . implode(', ', EMPRESAS_CPE) . ')', [], FALSE);
        }

        $sql->prepare();

        return $sql->fetchAll();
    }

    public function validarEmpresaRuc($ruc = '')
    {
        if ($ruc != '') {
            if ($this->getRow(['emp_ruc' => $ruc]) !== FALSE) {
                return TRUE;
            }
        }

        return FALSE;
    }
    
	public function getEmpresaId($id = '')
    {
        if ($id != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['em' => $this->tableName])
                ->where('emp_id = :id', ['id' => $id], TRUE)
                ->where('emp_estado = :estado', ['estado' => 1], TRUE);

            $sql->order('em.emp_id desc');

            $sql->prepare();

            return $sql->fetchRow();
        }

        return FALSE;
    }
    
    public function getEmpresaRuc($ruc = '')
    {
        if ($ruc != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['em' => $this->tableName])
                ->where('emp_ruc = :ruc', ['ruc' => $ruc], TRUE)
                ->where('emp_estado = :estado', ['estado' => 1], TRUE);

            $sql->order('em.emp_id desc');

            $sql->prepare();

            return $sql->fetchRow();
        }

        return FALSE;
    }

    public function getEmpresasComunes()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['em' => $this->tableName])
            ->where('emp_estado = :estado', ['estado' => 1], TRUE);

        if (count(EMPRESAS_COMUNES) > 0) {
            $sql->where('emp_id IN (' . implode(', ', EMPRESAS_COMUNES) . ')', [], FALSE);
        }

        $sql->prepare();

        return $sql->fetchAll();
    }
}
