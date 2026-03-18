<?php

class Documentos_Ds_PadronSunatFile extends Fw_Ds_Ds
{
    private $tableName = TBL_PADRON_SUNAT_FILE;
    private $tableId = 'pad_sunt_file_id';
    private $tableEstado = 'pad_sunt_file_estado';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }
    
    function __construct()
    {
        $this->table = $this->tableName;
    }
    
}