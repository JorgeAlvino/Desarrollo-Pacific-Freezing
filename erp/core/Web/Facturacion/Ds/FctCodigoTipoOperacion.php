<?php
	
	//Entidad de DB:Webapp Table:ws_fct_codigo_tipo_operacion

	class Facturacion_Ds_FctCodigoTipoOperacion extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_CODIGO_TIPO_OPERACION;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}