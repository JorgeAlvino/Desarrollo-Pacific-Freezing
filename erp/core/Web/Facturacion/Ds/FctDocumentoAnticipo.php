<?php
	
	//Entidad de DB:Webapp Table:ws_fct_documento_anticipo

	class Facturacion_Ds_FctDocumentoAnticipo extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_DOCUMENTO_ANTICIPO;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}