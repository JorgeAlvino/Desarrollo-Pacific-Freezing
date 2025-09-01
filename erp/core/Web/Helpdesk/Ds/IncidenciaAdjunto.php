<?php
	
	//Entidad de DB:Webapp Table:ws_helpdesk_incidencia_adjutno

	class Helpdesk_Ds_IncidenciaAdjunto extends Fw_Ds_Ds
	{
		private $tableName = 'ws_helpdesk_incidencia_adjunto';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}