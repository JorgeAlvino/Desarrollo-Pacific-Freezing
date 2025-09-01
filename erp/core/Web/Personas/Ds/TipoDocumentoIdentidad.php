<?php
	
	//Entidad de DB:Webapp Table:ws_tipo_documento_identidad

	class Personas_Ds_TipoDocumentoIdentidad extends Fw_Ds_Ds
	{
		private $tableName = TBL_TIPO_DOCUMENTO_IDENTIDAD;

		function __construct()
		{
			$this->table = $this->tableName;
		}

	}