<?php

// Entidad de DB:Webapp Table: ws_componente_activo

class Helpdesk_Ds_ActivosHistorial extends Fw_Ds_Ds
{
    private $tableName = TBL_COMPONENTE_ACTIVO_HISTORIAL;

    function __construct()
    {
        $this->table = $this->tableName;
    }
    
}