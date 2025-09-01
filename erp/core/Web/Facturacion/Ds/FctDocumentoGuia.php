<?php
	
	//Entidad de DB:Webapp Table:ws_fct_documento_guia

	class Facturacion_Ds_FctDocumentoGuia extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_DOCUMENTO_GUIA;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}