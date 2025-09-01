<?php
	
	//Entidad de DB:Webapp Table:ws_prp_tipo_proceso

	class Programacion_Ds_PrpTipoProceso extends Fw_Ds_Ds
	{
		private $tableName = TBL_PRP_TIPO_PROCESO;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}