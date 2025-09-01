<?php
	
//Entidad de DB:Webapp Table:ws_dcn_tipo_archivo

class Documentos_Ds_DcnDocumentoPdfArchivo extends Fw_Ds_Ds
{
	private $tableName = TBL_DCN_DOCUMENTO_PDF_ARCHIVO;

	function __construct()
	{
		$this->table = $this->tableName;
	}
}