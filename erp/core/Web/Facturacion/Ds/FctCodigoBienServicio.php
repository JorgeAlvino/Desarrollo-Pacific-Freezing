<?php
	
	//Entidad de DB:Webapp Table:ws_fct_codigo_bien_servicio_detraccion

	class Facturacion_Ds_FctCodigoBienServicio extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_CODIGO_BIEN_SERVICIO_DETRACCION;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}