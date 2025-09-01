<?php
	
	//Entidad de DB:Webapp Table:ws_entidad_financiera

	class Main_Ds_EntidadFinanciera extends Fw_Ds_Ds
	{
		private $tableName = TBL_ENTIDAD_FINANCIERA;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}