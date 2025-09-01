<?php
	
	//Entidad de DB:Webapp Table:ws_fct_tipo_documento

	class Facturacion_Ds_FctTipoDocumento extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_TIPO_DOCUMENTO;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}