<?php
	
	//Entidad de DB:Webapp Table: ws_dcn_tipo_motivo

	class Documentos_Ds_DcnTipoMotivo extends Fw_Ds_Ds
	{
		private $tableName = 'ws_dcn_tipo_motivo';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}