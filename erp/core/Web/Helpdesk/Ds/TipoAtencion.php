<?php
	
	//Entidad de DB:Webapp Table:ws_helpdesk_tipo_atencion

	class Helpdesk_Ds_TipoAtencion extends Fw_Ds_Ds
	{
		private $tableName = 'ws_helpdesk_tipo_atencion';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}