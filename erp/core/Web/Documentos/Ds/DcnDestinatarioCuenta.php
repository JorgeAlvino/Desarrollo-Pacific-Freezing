<?php

//Entidad de DB:Webapp Table:ws_dcn_destinatario_cuenta

class Documentos_Ds_DcnDestinatarioCuenta extends Fw_Ds_Ds
{
    private $tableName = TBL_DCN_DESTINATARIO_CUENTA;
    private $tableId = 'ddc_id';
	private $tableEstado = 'dcc_estado';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }  

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function Listado($datos){

        $listaCampos = [
            'ddc_id' => '_ddc.ddc_id',
            'ddc_emp_id' => '_ddc.ddc_emp_id',
            'ddc_loc_id' => '_ddc.ddc_loc_id',
            'ddc_efi_id' => '_ddc.ddc_efi_id',
            'ddc_tcu_id' => '_ddc.ddc_tcu_id',
            'ddc_tim_id' => '_ddc.ddc_tim_id',
            'ddc_numero_cuenta' => '_ddc.ddc_numero_cuenta'
        ];
    
        $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

        $joins = [
            'localidad' => $jsonJoin->localidad ?? false,
            'empresa' => $jsonJoin->empresa ?? false,
            'entidad_financiera' => $jsonJoin->entidad_financiera ?? false,
            'tipo_moneda' => $jsonJoin->tipo_moneda ?? false,
            'tipo_cuenta' => $jsonJoin->tipo_cuenta ?? false,
            'estado' => $jsonJoin->estado ?? true
        ];


        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_ddc' => $this->tableName]);

        if($joins['localidad']){ $sql->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _ddc.ddc_loc_id', ['loc_id', 'loc_nombre', 'loc_abreviatura']); }

        if($joins['empresa']){ $sql->joinLeft(['_emp' => TBL_EMPRESA], '_emp.emp_id = _ddc.ddc_emp_id', ['emp_id', 'emp_nombre']); }

        if($joins['entidad_financiera']){ $sql->joinLeft(['_efi' => TBL_ENTIDAD_FINANCIERA], '_efi.efi_id = _ddc.ddc_efi_id'); }

        if($joins['tipo_moneda']){ $sql->joinLeft(['_tim' => TBL_FCT_TIPO_MONEDA], '_tim.tim_id = _ddc.ddc_tim_id'); }

        if($joins['tipo_cuenta']){ $sql->joinLeft(['_tcu' => TBL_TIPO_CUENTA], '_tcu.tcu_id = _ddc.ddc_tcu_id'); }

        ($datos['id']) ? $sql->where('_ddc.ddc_id = :id', ['id' =>  $datos['id']], true) : '';

        return $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);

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
