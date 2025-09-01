<?php
	
	//Entidad de DB:Webapp Table:ws_tipo_trabajador

	class Main_Ds_TipoTrabajador extends Fw_Ds_Ds
	{
		private $tableName = 'ws_tipo_trabajador';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}