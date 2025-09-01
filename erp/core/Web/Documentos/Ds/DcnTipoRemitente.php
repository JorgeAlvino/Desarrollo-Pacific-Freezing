<?php
	
	//Entidad de DB:Webapp Table:ws_dcn_documento

	class Documentos_Ds_DcnTipoRemitente extends Fw_Ds_Ds
	{
		private $tableName = 'ws_dcn_tipo_remitente';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}