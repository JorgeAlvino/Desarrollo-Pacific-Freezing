<?php
	
	//Entidad de DB:Webapp Table:ws_helpdesk_incidencia_accion

	class Helpdesk_Ds_IncidenciaAccion extends Fw_Ds_Ds
	{
		private $tableName = 'ws_helpdesk_incidencia_accion';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}