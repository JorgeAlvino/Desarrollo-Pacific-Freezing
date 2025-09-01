<?php
	
	//Entidad de DB:Webapp Table:ws_tema_app

	class Main_Ds_TemaApp extends Fw_Ds_Ds
	{
		private $tableName = TBL_TEMA_APP;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}