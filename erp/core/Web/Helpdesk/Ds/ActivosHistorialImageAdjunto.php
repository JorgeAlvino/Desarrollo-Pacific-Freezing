<?php

// Entidad de DB:Webapp Table: ws_componente_activo

class Helpdesk_Ds_ActivosHistorialImageAdjunto extends Fw_Ds_Ds
{
    private $tableName = TBL_COMPONENTE_ACTIVO_HISTORIAL_IMAGE_ADJUNTO;

    function __construct()
    {
        $this->table = $this->tableName;
    }
    
}