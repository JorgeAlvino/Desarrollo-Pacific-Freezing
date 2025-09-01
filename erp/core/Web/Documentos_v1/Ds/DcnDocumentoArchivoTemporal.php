<?php
	
//Entidad de DB:Webapp Table:ws_dcn_documento_archivo_temporal

class Documentos_Ds_DcnDocumentoArchivoTemporal extends Fw_Ds_Ds
{
	private $tableName = TBL_DCN_DOCUMENTO_ARCHIVO_TEMPORAL;

	function __construct()
	{
		$this->table = $this->tableName;
	}

}