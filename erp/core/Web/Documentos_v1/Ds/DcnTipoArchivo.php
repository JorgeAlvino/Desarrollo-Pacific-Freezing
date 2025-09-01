<?php
	
//Entidad de DB:Webapp Table:ws_dcn_tipo_archivo

class Documentos_Ds_DcnTipoArchivo extends Fw_Ds_Ds
{
	private $tableName = TBL_DCN_TIPO_ARCHIVO;

	function __construct()
	{
		$this->table = $this->tableName;
	}
}