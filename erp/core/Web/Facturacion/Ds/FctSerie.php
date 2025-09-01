<?php
	
	//Entidad de DB:Webapp Table:ws_fct_serie

	class Facturacion_Ds_FctSerie extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_SERIE;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}