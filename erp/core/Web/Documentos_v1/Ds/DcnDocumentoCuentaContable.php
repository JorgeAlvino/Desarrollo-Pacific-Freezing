<?php

//Entidad de DB:Webapp Table:ws_dcn_documento_cuenta_contable

class Documentos_Ds_DcnDocumentoCuentaContable extends Fw_Ds_Ds
{
    private $tableName = TBL_DCN_DOCUMENTO_CUENTA_CONTABLE;
    private $tableId = 'doc_cunt_cnt_id';
    private $tableEstado = 'doc_cunt_cnt_estado';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function Listado($datos, $q){

        $listaCampos = [
            'doc_cunt_cnt_descripcion' => 'CONCAT_WS(" - ", _dcc.doc_cunt_cnt_cuenta, _dcc.doc_cunt_cnt_descripcion)'
        ];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_dcc' => $this->tableName], ['doc_cunt_cnt_id', 'doc_cunt_cnt__emp_id', 'doc_cunt_cnt_descripcion' => 'CONCAT_WS(" - ", _dcc.doc_cunt_cnt_cuenta, _dcc.doc_cunt_cnt_descripcion)'])
            ->where('_dcc.doc_cunt_cnt__emp_id = :empresa', ['empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], true)
            ->where('_dcc.doc_cunt_cnt_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

        if($q){

            $sql->where('_dcc.doc_cunt_cnt_cuenta like "%'. $q .'%"', [], false);

        }
        
        return $this->params('_dcc.doc_cunt_cnt_id desc', $sql , json_decode($datos['params']) , $listaCampos);

    }

    
}
