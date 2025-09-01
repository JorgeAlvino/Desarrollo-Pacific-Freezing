<?php
	
	//Entidad de DB:Webapp Table:ws_fct_tipo_documento_identidad

	class Facturacion_Ds_FctTipoDocumentoIdentidad extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_TIPO_DOCUMENTO_IDENTIDAD;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}