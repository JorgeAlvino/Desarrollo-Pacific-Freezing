<?php
	
	//Entidad de DB:Webapp Table:ws_empresa_ws_localidad

	class Empresas_Ds_EmpresaLocalidad extends Fw_Ds_Ds
	{
		private $tableName = 'ws_empresa_ws_localidad';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}