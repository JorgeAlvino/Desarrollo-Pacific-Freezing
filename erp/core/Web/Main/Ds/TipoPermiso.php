<?php
	
	//Entidad de DB:Webapp Table:ws_tipo_permiso

	class Main_Ds_TipoPermiso extends Fw_Ds_Ds
	{
		private $tableName = 'ws_tipo_permiso';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}