<?php
	
	//Entidad de DB:Webapp Table:ws_fct_tipo_nota_credito

	class Facturacion_Ds_FctTipoNotaCredito extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_TIPO_NOTA_CREDITO;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}