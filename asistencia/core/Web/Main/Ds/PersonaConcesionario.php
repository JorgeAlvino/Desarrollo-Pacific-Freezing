<?php
	
	//Entidad de DB:Webapp Table:ws_persona_concesionario

	class Main_Ds_PersonaConcesionario extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_concesionario';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}