<?php

class Documentos_Ds_PadronSunatFile extends Fw_Ds_Ds
{
    private $tableName = TBL_PADRON_SUNAT_FILE;
    
    function __construct()
    {
        $this->table = $this->tableName;
    }
    
}