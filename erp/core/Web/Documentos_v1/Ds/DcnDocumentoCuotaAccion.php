 <?php
	
//Entidad de DB:Webapp Table:ws_dcn_documento_cuota_accion

class Documentos_Ds_DcnDocumentoCuotaAccion extends Fw_Ds_Ds
{
	private $tableName = TBL_DCN_DOCUMENTO_CUOTA_ACCION;

	function __construct()
	{
		$this->table = $this->tableName;
	}
}