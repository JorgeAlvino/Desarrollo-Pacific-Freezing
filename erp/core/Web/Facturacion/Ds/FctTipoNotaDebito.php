<?php
	
	//Entidad de DB:Webapp Table:ws_fct_tipo_nota_debito

	class Facturacion_Ds_FctTipoNotaDebito extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_TIPO_NOTA_DEBITO;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}