<?php
	
	//Entidad de DB:Webapp Table:ws_localidad

	class Main_Ds_Localidad extends Fw_Ds_Ds
	{
		private $tableName = 'ws_localidad';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function setLocalidad()
		{

			$localidad = ['loc_id' => 1, 
									  'loc_ubigeo' => '140101',
									  'loc_nombre' => 'Lima',
									  'loc_estado' => 1];

			$_SESSION[FE_USER_SESSION]['__localidad'] = $localidad;
		}
	}