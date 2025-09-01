<?php
	
	//Entidad de DB:Webapp Table:ws_dcn_documento_actividad

	class Documentos_Ds_DcnDocumentoActividad extends Fw_Ds_Ds
	{
		private $tableName = 'ws_dcn_documento_actividad';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}