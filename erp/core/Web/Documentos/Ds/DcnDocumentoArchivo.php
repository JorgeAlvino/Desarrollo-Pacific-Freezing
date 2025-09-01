<?php
	
//Entidad de DB:Webapp Table:ws_dcn_documento_archivo

class Documentos_Ds_DcnDocumentoArchivo extends Fw_Ds_Ds
{
	private $tableName = TBL_DCN_DOCUMENTO_ARCHIVO;

	function __construct()
	{
		$this->table = $this->tableName;
	}

	function getArchivosByDocumento($idDocumento)
	{
		if($idDocumento != '')
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(array('da' => $this->tableName))
					->joinLeft(array('ta' => TBL_DCN_TIPO_ARCHIVO), 'ta.tia_id = da.dca_tia_id')
					->where('da.dca_dcu_id = :documento', ['documento' => $idDocumento], true)
					->where('da.dca_eliminado = :eliminado', ['eliminado' => 0], true);

			$sql->prepare();

			return $sql->fetchAll();
		}
	}
}