<?php

// Entidad de DB:Webapp Table: ws_tarea

class Helpdesk_Ds_Componente extends Fw_Ds_Ds
{
    private $tableName = TBL_COMPONENTE;

    function __construct()
    {
        $this->table = $this->tableName;
    }
    
}