<?php

//Entidad de DB:Webapp Table:ws_dcn_destinatario_cuenta

class Documentos_Ds_DcnDestinatarioCuenta extends Fw_Ds_Ds
{
    private $tableName = TBL_DCN_DESTINATARIO_CUENTA;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getCuentasPorEmpresa($empresa = '')
    {
        if ($empresa != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(['dc' => $this->tableName])
                ->joinLeft(['lo' => TBL_LOCALIDAD], 'dc.ddc_loc_id = lo.loc_id')
                ->joinLeft(['ef' => TBL_ENTIDAD_FINANCIERA], 'dc.ddc_efi_id = ef.efi_id')
                ->joinLeft(['ti' => TBL_FCT_TIPO_MONEDA], 'dc.ddc_tim_id = ti.tim_id')
                ->joinLeft(['cu' => TBL_TIPO_CUENTA], 'dc.ddc_tcu_id = cu.tcu_id')
                ->where('dc.ddc_emp_id = :idEmpresa', ['idEmpresa' => $empresa], TRUE);

            $sql->prepare();

            $rsCuentas = $sql->fetchAll();

            return $rsCuentas;
        }

        return FALSE;
    }
}
