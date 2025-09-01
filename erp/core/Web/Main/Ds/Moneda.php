<?php
	
	//Entidad de DB:Webapp Table:ws_moneda

	class Main_Ds_Moneda extends Fw_Ds_Ds
	{
		private $tableName = 'ws_moneda';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}